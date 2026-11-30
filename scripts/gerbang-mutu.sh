#!/usr/bin/env bash
# Gerbang mutu: jalankan sebelum commit penting. Berhenti pada kegagalan pertama.
#
# Pemakaian : scripts/gerbang-mutu.sh            mode lengkap (sekitar 5 menit)
#             scripts/gerbang-mutu.sh --cepat    tanpa restart kontainer dan uji pemulihan
#
# Yang diperiksa dan tidak terlihat oleh tes di memori: rahasia terlacak Git, kerentanan dependensi,
# kondisi basis data asli setelah kontainer dihidupkan ulang (generator Shield berjalan saat startup),
# serta pemulihan cadangan.
set -uo pipefail

cd "$(dirname "$0")/.."

CEPAT=0
[ "${1:-}" = "--cepat" ] && CEPAT=1

LOG="$(mktemp -d)"
trap 'rm -rf "$LOG"' EXIT

NOMOR=0
MULAI=$SECONDS
MULAI_TOTAL=$SECONDS

# docker compose exec meneruskan stdin; </dev/null mencegahnya menelan masukan skrip ini.
dk() { docker compose exec -T -w /var/www/html php "$@" </dev/null; }

langkah() { NOMOR=$((NOMOR + 1)); MULAI=$SECONDS; echo "[$NOMOR] $*"; }
ok() { echo "    [OK]        $* ($((SECONDS - MULAI)) dtk)"; }
perhatian() { echo "    [PERHATIAN] $*"; }
berhenti() {
  echo "    [GAGAL]     $*"
  echo
  echo "GERBANG MUTU GAGAL pada langkah $NOMOR. Perbaiki dulu sebelum commit."
  exit 1
}

echo "GERBANG MUTU ($([ "$CEPAT" -eq 1 ] && echo cepat || echo lengkap))"
echo

# ---------------------------------------------------------------------------
langkah "Kontainer php dan db berjalan"
SEDANG="$(docker compose ps --status running --services 2>/dev/null || true)"
for s in php db; do
  printf '%s\n' "$SEDANG" | grep -x "$s" >/dev/null || berhenti "kontainer $s tidak berjalan (jalankan: dcu)"
done
ok "php dan db aktif"

# ---------------------------------------------------------------------------
langkah "Tidak ada rahasia atau data pribadi yang terlacak Git"
TERLACAK="$(git ls-files | grep -E '(^|/)\.env$|^cadangan/|\.sql(\.gz)?$|^nginx/ssl/|\.(pem|key)$' || true)"
if [ -n "$TERLACAK" ]; then
  printf '%s\n' "$TERLACAK" | head -n 10 | sed 's/^/                /'
  berhenti "berkas di atas terlacak Git (hapus dari indeks: git rm --cached, tambahkan ke .gitignore)"
fi
ok ".env, cadangan, dump, dan sertifikat tidak terlacak"

# ---------------------------------------------------------------------------
langkah "Entrypoint tidak menghapus data saat kontainer menyala"
if [ -f php/docker-entrypoint.sh ]; then
  PELANGGARAN="$(awk '
    /APP_ENV_NILAI" = "local"/ && /JUMLAH_AKUN" = "0"/ { penjaga = NR }
    /^[[:space:]]*php artisan project:init/ { if (penjaga == 0 || NR - penjaga > 6) print NR ": " $0 }
  ' php/docker-entrypoint.sh)"
  if [ -n "$PELANGGARAN" ]; then
    printf '%s\n' "$PELANGGARAN" | sed 's/^/                baris /'
    berhenti "project:init (migrate:fresh) dipanggil tanpa penjaga APP_ENV=local dan akun=0: setiap start akan menghapus seluruh data"
  fi
  ok "project:init hanya berjalan di lokal saat basis data kosong"
else
  perhatian "php/docker-entrypoint.sh tidak ditemukan, pemeriksaan dilewati"
fi

# ---------------------------------------------------------------------------
langkah "Sintaks seluruh berkas PHP"
dk sh -c 'out=$(find app database routes config tests -name "*.php" -print0 | xargs -0 -n1 php -l 2>&1 | grep -v "^No syntax errors"); if [ -z "$out" ]; then echo "sintaks OK"; else echo "$out"; exit 1; fi' > "$LOG/lint.log" 2>&1 \
  || { head -n 10 "$LOG/lint.log" | sed 's/^/                /'; berhenti "ada galat sintaks PHP"; }
ok "tidak ada galat sintaks"

# ---------------------------------------------------------------------------
langkah "Kerentanan dependensi (composer audit)"
if dk composer audit --abandoned=report > "$LOG/audit.log" 2>&1; then
  ok "tidak ada advisori keamanan"
  if grep -i "abandoned" "$LOG/audit.log" >/dev/null; then
    perhatian "ada paket abandoned: $(grep -A3 'Abandoned Package' "$LOG/audit.log" | grep '|' | grep -v 'Abandoned Package' | sed 's/|//g' | tr -s ' ' | head -n 3 | tr '\n' ';')"
  fi
else
  head -n 25 "$LOG/audit.log" | sed 's/^/                /'
  berhenti "composer audit menemukan advisori atau tidak dapat dijalankan"
fi

# ---------------------------------------------------------------------------
langkah "Tes penuh"
dk php artisan optimize:clear > /dev/null 2>&1
if dk php artisan test > "$LOG/tes.log" 2>&1; then
  RINGKAS="$(grep -E '^ +Tests:' "$LOG/tes.log" | tail -n 1 | sed 's/^ *//')"
  ok "${RINGKAS:-lulus}"
else
  sed -n '/FAILED/,$p' "$LOG/tes.log" | head -n 60 | sed 's/^/                /'
  grep -E '^ +Tests:' "$LOG/tes.log" | tail -n 1 | sed 's/^/                /'
  berhenti "ada tes yang gagal"
fi

if [ "$CEPAT" -eq 0 ]; then
  # -------------------------------------------------------------------------
  langkah "Hidupkan ulang kontainer php (generator Shield berjalan saat startup)"
  ANTES="$(git status --porcelain -- src/app/Policies src/config 2>/dev/null || true)"
  DARI="$(date -u +%Y-%m-%dT%H:%M:%SZ)"
  docker compose restart php > /dev/null 2>&1 || berhenti "restart kontainer php gagal"
  SIAP=0
  for _ in $(seq 1 "${GERBANG_PERCOBAAN:-60}"); do
    if docker compose logs --since "$DARI" php 2>/dev/null | grep "Ready to serve" >/dev/null; then SIAP=1; break; fi
    sleep "${GERBANG_JEDA:-3}"
  done
  [ "$SIAP" -eq 1 ] || berhenti "kontainer php tidak melaporkan siap dalam batas waktu"
  ok "kontainer siap kembali"

  # -------------------------------------------------------------------------
  langkah "Kondisi basis data asli setelah startup"
  HASIL="$(dk php artisan tinker --execute='$p = Spatie\Permission\Models\Permission::pluck("name"); $buruk = $p->filter(fn ($n) => preg_match("/^(page|widget)_|_(activity|permohonan|jenis::layanan)$/", $n))->values()->all(); $sa = App\Models\User::role("super_admin")->first(); $log = new Spatie\Activitylog\Models\Activity; $gagal = []; if ($buruk) { $gagal[] = "izin tak diharapkan: " . implode(",", $buruk); } if (! $sa) { $gagal[] = "tidak ada super admin"; } elseif ($sa->can("update", $log) || $sa->can("delete", $log)) { $gagal[] = "super admin dapat mengubah atau menghapus log"; } echo $gagal ? "GAGAL: " . implode("; ", $gagal) : "OK";' 2>/dev/null | tr -d '\r\n')"
  [ "$HASIL" = "OK" ] || berhenti "${HASIL:-tinker tidak menghasilkan keluaran}"
  ok "tidak ada izin halaman/widget/log liar; Super Admin tidak dapat mengubah log"

  SESUDAH="$(git status --porcelain -- src/app/Policies src/config 2>/dev/null || true)"
  if [ "$ANTES" != "$SESUDAH" ]; then
    perhatian "startup mengubah berkas kebijakan/konfigurasi yang terlacak (periksa: git diff src/app/Policies src/config)"
  fi

  # -------------------------------------------------------------------------
  langkah "Tes keamanan ulang setelah startup"
  if dk php artisan test --filter='ShieldAmanTest|KondisiStartupTest|KebijakanAkunTest|PeranIntiTest|HakAksesTest' > "$LOG/aman.log" 2>&1; then
    ok "$(grep -E '^ +Tests:' "$LOG/aman.log" | tail -n 1 | sed 's/^ *//')"
  else
    sed -n '/FAILED/,$p' "$LOG/aman.log" | head -n 40 | sed 's/^/                /'
    berhenti "tes keamanan gagal setelah startup"
  fi
fi

# ---------------------------------------------------------------------------
langkah "Konsistensi status dan riwayat pada data asli"
if dk php artisan app:periksa-konsistensi > "$LOG/konsisten.log" 2>&1; then
  ok "$(tail -n 1 "$LOG/konsisten.log")"
else
  head -n 15 "$LOG/konsisten.log" | sed 's/^/                /'
  berhenti "data asli tidak konsisten"
fi

if [ "$CEPAT" -eq 0 ]; then
  # -------------------------------------------------------------------------
  langkah "Uji pemulihan cadangan (basis data dan berkas)"
  if scripts/uji-pemulihan.sh > "$LOG/pulih.log" 2>&1; then
    ok "$(grep 'UJI PEMULIHAN LULUS' "$LOG/pulih.log" | head -n 1)"
  else
    tail -n 15 "$LOG/pulih.log" | sed 's/^/                /'
    berhenti "uji pemulihan gagal"
  fi
fi

echo
echo "GERBANG MUTU LULUS ($((SECONDS - MULAI_TOTAL)) dtk). Aman untuk commit."
