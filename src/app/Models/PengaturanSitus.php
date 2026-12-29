<?php

namespace App\Models;

use App\Support\PenyimpananPublik;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Throwable;

class PengaturanSitus extends Model
{
    use LogsActivity;

    protected $table = 'pengaturan_situs';

    protected $fillable = [
        'nama_situs', 'tagline', 'logo', 'favicon', 'foto_beranda',
        'nama_instansi', 'alamat_kantor', 'kode_pos', 'telepon', 'whatsapp', 'email', 'jam_layanan',
        'google_maps_embed', 'google_maps_url',
        'judul_hero', 'deskripsi_hero', 'pengumuman', 'judul_informasi', 'isi_informasi',
        'struktur_organisasi', 'langkah_alur', 'catatan_pengambilan', 'teks_footer',
    ];

    protected $casts = [
        'langkah_alur' => 'array',
        'struktur_organisasi' => 'array',
    ];

    private static ?self $memo = null;

    /** Pengaturan hanya satu baris. Ambil barisnya, atau objek kosong bila belum ada. */
    public static function ambil(): self
    {
        if (static::$memo !== null) {
            return static::$memo;
        }

        try {
            return static::$memo = static::query()->first() ?? new static;
        } catch (Throwable) {
            // Tabel belum ada (misalnya sebelum migrate): jangan sampai memutus halaman.
            return new static;
        }
    }

    public static function lupakan(): void
    {
        static::$memo = null;
    }

    /** URL logo unggahan; dipakai header publik, favicon, panel admin, dan semua halaman login. */
    public function logoUrl(): ?string
    {
        return PenyimpananPublik::url($this->logo);
    }

    /** URL favicon khusus; bila belum diunggah, logo dipakai sebagai ikon tab. */
    public function faviconUrl(): ?string
    {
        $jalur = filled($this->favicon) ? $this->favicon : $this->logo;
        $url = PenyimpananPublik::url($jalur);

        if ($url === null) {
            return null;
        }

        // Versi berubah saat berkas diganti agar favicon lama tidak tersangkut di cache peramban.
        return $url.'?v='.substr(md5((string) $jalur), 0, 8);
    }

    /** URL foto kantor unggahan; jatuh ke ilustrasi bawaan bila kosong. */
    public function fotoUrl(): ?string
    {
        return PenyimpananPublik::url($this->foto_beranda);
    }

    /**
     * Ambil URL semat Google Maps dari kode iframe yang ditempel Administrator.
     * Hanya iframe Google Maps yang diterima agar halaman publik tidak dapat
     * dipakai menyematkan situs sembarang.
     */
    public function petaEmbedUrl(): ?string
    {
        $nilai = trim((string) $this->google_maps_embed);

        if ($nilai === '') {
            return null;
        }

        if (preg_match('/<iframe\b[^>]*\bsrc\s*=\s*["\']([^"\']+)["\']/i', $nilai, $cocok)) {
            $nilai = html_entity_decode($cocok[1], ENT_QUOTES | ENT_HTML5);
        }

        $nilai = trim(html_entity_decode($nilai, ENT_QUOTES | ENT_HTML5));

        if (! preg_match('#^https://#i', $nilai)) {
            return null;
        }

        $bagian = parse_url($nilai);
        $host = strtolower((string) ($bagian['host'] ?? ''));
        $jalur = (string) ($bagian['path'] ?? '');

        if (! in_array($host, ['www.google.com', 'google.com', 'maps.google.com', 'www.google.co.id', 'maps.google.co.id'], true)) {
            return null;
        }

        if (! str_contains($jalur, '/maps')) {
            return null;
        }

        return $nilai;
    }

    /** Tautan "Buka di Google Maps"; memakai tautan khusus bila ada, atau pencarian alamat. */
    public function petaUrl(): string
    {
        $tautan = trim((string) $this->google_maps_url);

        if ($tautan !== '' && preg_match('#^https?://#i', $tautan)) {
            return $tautan;
        }

        // Bila hanya kode semat yang diisi, arahkan tombol ke koordinat kantor
        // yang tercantum pada sematan agar tidak jatuh ke alamat umum.
        $semat = $this->petaEmbedUrl();

        if ($semat !== null
            && preg_match('/!3d(-?\d+(?:\.\d+)?)/', $semat, $lintang)
            && preg_match('/!2d(-?\d+(?:\.\d+)?)/', $semat, $bujur)) {
            return 'https://www.google.com/maps/search/?api=1&query='
                .rawurlencode($lintang[1].','.$bujur[1]);
        }

        $alamat = trim(implode(' ', array_filter([
            $this->alamat_kantor,
            $this->kode_pos ? 'Kode Pos '.$this->kode_pos : null,
        ])));

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($alamat !== '' ? $alamat : 'Balai Desa Bojong, Cikupa, Tangerang');
    }

    /**
     * Bagan siap tampil: urutan dipertahankan dari repeater, tingkat lama ditebak
     * dari jabatan, dan foto diubah menjadi URL publik.
     *
     * @return list<array{jabatan: string, nama: string|null, ikon: string, deskripsi: string, foto: string|null, foto_url: string|null, tingkat: string, inisial: string}>
     */
    public function strukturTampil(): array
    {
        $mentah = $this->struktur_organisasi;

        if (! is_array($mentah)) {
            return [];
        }

        $hasil = [];

        foreach (array_values($mentah) as $indeks => $item) {
            if (! is_array($item) || blank($item['jabatan'] ?? null)) {
                continue;
            }

            $jabatan = trim((string) $item['jabatan']);
            $nama = filled($item['nama'] ?? null) ? trim((string) $item['nama']) : null;
            $tingkat = (string) ($item['tingkat'] ?? '');

            if (! in_array($tingkat, ['puncak', 'wakil', 'unit'], true)) {
                $tingkat = $indeks === 0
                    ? 'puncak'
                    : (str_contains(mb_strtolower($jabatan), 'wakil') ? 'wakil' : 'unit');
            }

            $foto = filled($item['foto'] ?? null) ? trim((string) $item['foto']) : null;

            $hasil[] = [
                'jabatan' => $jabatan,
                'nama' => $nama,
                'ikon' => (string) ($item['ikon'] ?? 'dokumen'),
                'deskripsi' => trim((string) ($item['deskripsi'] ?? '')),
                'foto' => $foto,
                'foto_url' => PenyimpananPublik::url($foto),
                'tingkat' => $tingkat,
                'inisial' => $this->inisialDari($nama ?: $jabatan),
            ];
        }

        // Hanya satu puncak. Bila Administrator lupa menandainya, unit pertama menjadi puncak.
        $sudahAdaPuncak = false;
        foreach ($hasil as $indeks => &$item) {
            if ($item['tingkat'] === 'puncak') {
                if ($sudahAdaPuncak) {
                    $item['tingkat'] = 'unit';
                }
                $sudahAdaPuncak = true;
            }
        }
        unset($item);

        if (! $sudahAdaPuncak && $hasil !== []) {
            $hasil[0]['tingkat'] = 'puncak';
        }

        return $hasil;
    }

    private function inisialDari(string $teks): string
    {
        $kata = preg_split('/\s+/u', trim($teks)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $potongan) {
            $inisial .= mb_strtoupper(mb_substr($potongan, 0, 1));
        }

        return $inisial !== '' ? $inisial : '?';
    }

    /**
     * Pengumuman beranda. Disimpan satu info per baris di kolom teks yang sama.
     *
     * @return list<string>
     */
    public function daftarPengumuman(): array
    {
        $baris = array_map('trim', preg_split('/\R/u', (string) $this->pengumuman) ?: []);

        return array_values(array_filter($baris, fn (string $isi): bool => $isi !== ''));
    }

    /** Satu-satunya baris hak cipta di footer. Tahun berjalan ditambahkan bila isian admin tidak memuat tahun. */
    public function hakCipta(): string
    {
        $teks = trim((string) $this->teks_footer);

        if ($teks === '') {
            $teks = ($this->nama_instansi ?: 'Pemerintah Desa Bojong').'. Hak cipta dilindungi undang-undang.';
        }

        if (preg_match('/\b20\d{2}\b/', $teks)) {
            return $teks;
        }

        return '© '.now()->year.' '.trim(preg_replace('/^(©|\(c\))\s*/iu', '', $teks) ?? $teks);
    }

    /** Tautan wa.me dengan nomor Indonesia yang sudah dinormalkan. */
    public function whatsappUrl(): ?string
    {
        $nomor = preg_replace('/\D/', '', (string) $this->whatsapp);

        if ($nomor === '') {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        } elseif (! str_starts_with($nomor, '62')) {
            $nomor = '62'.$nomor;
        }

        return 'https://wa.me/'.$nomor;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Pengaturan')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $e): string => match ($e) {
                'created' => 'Pengaturan situs dibuat',
                'updated' => 'Pengaturan situs diperbarui',
                'deleted' => 'Pengaturan situs dihapus',
                default => $e,
            });
    }
}
