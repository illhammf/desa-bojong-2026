<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusPermohonan;
use App\Enums\TipePersyaratan;
use App\Http\Controllers\Controller;
use App\Models\DokumenWarga;
use App\Models\JenisLayanan;
use App\Models\Permohonan;
use App\Models\Persyaratan;
use App\Models\User;
use App\Services\PengajuanService;
use App\Support\KabarPermohonan;
use App\Support\TampilanSitus;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PermohonanWargaController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Permohonan::class);
        $warga = $request->user();
        $this->pastikanWarga($warga);
        $status = $request->query('status');
        validator(['status' => $status], ['status' => ['nullable', 'string', Rule::in(array_column(StatusPermohonan::cases(), 'value'))]])->validate();

        $cari = $request->query('q');
        $cari = is_string($cari) ? mb_substr(trim($cari), 0, 80) : '';

        $dasar = Permohonan::milik($warga);
        $jumlahPerStatus = (clone $dasar)->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        // Permohonan yang disorot tampil sebagai kartu besar di atas, jadi tidak diulang di dalam daftar.
        $sorotan = ! $status && $cari === '' ? KabarPermohonan::sorotan($warga) : null;

        $permohonan = (clone $dasar)->with('layanan')
            ->when($sorotan, fn ($q) => $q->whereKeyNot($sorotan->id))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_permohonan', 'like', "%{$cari}%")
                        ->orWhereHas('layanan', fn ($layanan) => $layanan->where('nama_layanan', 'like', "%{$cari}%"));
                });
            })
            ->orderByDesc('tanggal_pengajuan')->orderByDesc('id')->paginate(8)->withQueryString();
        $tampilan = TampilanSitus::saatIni();

        return view('publik.permohonan.index', compact('warga', 'permohonan', 'jumlahPerStatus', 'status', 'tampilan', 'cari', 'sorotan'));
    }

    public function buat(JenisLayanan $layanan, Request $request, PengajuanService $pengajuan): View|RedirectResponse
    {
        $warga = $request->user();
        Gate::authorize('create', Permohonan::class);
        $this->pastikanWarga($warga);
        abort_unless($layanan->aktif, 404);
        $layanan->load(['persyaratan' => fn ($q) => $q->where('aktif', true)]);

        if ($request->isMethod('post')) {
            $request->validate(['token_pengajuan' => ['required', 'uuid']]);

            try {
                $permohonan = $pengajuan->ajukan(
                    $request->user(),
                    $layanan,
                    $request->input('alasan_pengajuan'),
                    (array) $request->input('isian', []),
                    (array) $request->file('berkas', []),
                    $request->string('token_pengajuan')->toString(),
                    (array) $request->input('dokumen_warga', []),
                );
            } catch (DomainException $e) {
                throw ValidationException::withMessages(['form' => $e->getMessage()]);
            }

            return redirect()->route('permohonan.berhasil', $permohonan)
                ->with('pengajuan_baru', true);
        }

        $tampilan = TampilanSitus::saatIni();
        $token = (string) Str::uuid();
        $tipeIsian = TipePersyaratan::Isian;
        $nilaiIsian = $this->isianAwal($warga, $layanan->persyaratan);
        $pilihanDokumen = $this->pilihanDokumenOtomatis($warga, $layanan->persyaratan);
        $dokumenWargaTersedia = $this->dokumenTersedia($warga, $layanan->persyaratan, $pilihanDokumen);

        return view('publik.permohonan.buat', compact(
            'warga', 'layanan', 'tampilan', 'token', 'tipeIsian', 'nilaiIsian', 'pilihanDokumen', 'dokumenWargaTersedia'
        ));
    }

    public function berhasil(Permohonan $permohonan, Request $request): View
    {
        $this->pastikanWarga($request->user());
        Gate::authorize('view', $permohonan);
        $permohonan->load(['layanan', 'dokumen']);
        $tampilan = TampilanSitus::saatIni();

        return view('publik.permohonan.berhasil', compact('permohonan', 'tampilan'));
    }

    public function tampil(Permohonan $permohonan, Request $request): View
    {
        $this->pastikanWarga($request->user());
        Gate::authorize('view', $permohonan);
        $permohonan->load([
            'layanan', 'isian.persyaratan', 'dokumen.persyaratan',
            'riwayat.petugas.user',
        ]);
        $tampilan = TampilanSitus::saatIni();
        $perluPerbaikan = $permohonan->status === StatusPermohonan::PerluPerbaikan;

        return view('publik.permohonan.tampil', compact('permohonan', 'tampilan', 'perluPerbaikan'));
    }

    public function perbaiki(Permohonan $permohonan, Request $request, PengajuanService $pengajuan): View|RedirectResponse
    {
        $this->pastikanWarga($request->user());
        Gate::authorize('view', $permohonan);
        abort_unless($permohonan->status === StatusPermohonan::PerluPerbaikan, 404);

        if ($request->isMethod('post')) {
            try {
                $pengajuan->perbaiki(
                    $request->user(),
                    $permohonan,
                    $request->input('keterangan'),
                    (array) $request->input('isian', []),
                    (array) $request->file('berkas', []),
                    (array) $request->input('dokumen_warga', []),
                );
            } catch (DomainException $e) {
                throw ValidationException::withMessages(['form' => $e->getMessage()]);
            }

            return redirect()->route('permohonan.tampil', $permohonan)
                ->with('status', 'Perbaikan berhasil dikirim kembali kepada petugas. Nomor pengajuan Anda tetap sama.');
        }

        $permohonan->load(['layanan', 'isian.persyaratan', 'dokumen.persyaratan']);
        $layanan = $permohonan->layanan;
        $layanan->load(['persyaratan' => fn ($q) => $q->where('aktif', true)]);
        $tampilan = TampilanSitus::saatIni();
        $nilaiIsian = $permohonan->isian->pluck('nilai_isian', 'persyaratan_id');
        $dokumenTersimpan = $permohonan->dokumen->keyBy('persyaratan_id');
        $tipeIsian = TipePersyaratan::Isian;
        $pilihanDokumen = $this->pilihanDokumenOtomatis(
            $request->user(),
            $layanan->persyaratan,
            $dokumenTersimpan->keys()->all()
        );
        $dokumenWargaTersedia = $this->dokumenTersedia($request->user(), $layanan->persyaratan, $pilihanDokumen);

        return view('publik.permohonan.perbaiki', compact(
            'permohonan', 'layanan', 'tampilan', 'nilaiIsian', 'dokumenTersimpan', 'tipeIsian', 'pilihanDokumen', 'dokumenWargaTersedia'
        ));
    }

    /**
     * Isian yang sudah diketahui dari profil warga, agar formulir tidak meminta
     * NIK, nama, alamat, atau nomor HP yang sama berulang kali.
     *
     * @param  Collection<int, Persyaratan>  $persyaratan
     * @return array<int, string>
     */
    private function isianAwal(User $warga, Collection $persyaratan): array
    {
        $masyarakat = $warga->masyarakat;
        $hasil = [];

        foreach ($persyaratan as $syarat) {
            if ($syarat->tipe_persyaratan !== TipePersyaratan::Isian) {
                continue;
            }

            $nama = mb_strtolower($syarat->nama_persyaratan);
            $nilai = match (true) {
                str_contains($nama, 'nik'),
                str_contains($nama, 'nomor ktp'),
                str_contains($nama, 'nomor kartu tanda penduduk') => $masyarakat?->nik,
                str_contains($nama, 'nama lengkap'),
                trim($nama) === 'nama' => $warga->name,
                str_contains($nama, 'alamat')
                && ! str_contains($nama, 'usaha')
                && ! str_contains($nama, 'kantor')
                && ! str_contains($nama, 'sekolah')
                && ! str_contains($nama, 'acara') => $masyarakat?->alamat,
                str_contains($nama, 'email') => $warga->email,
                str_contains($nama, 'nomor hp'),
                str_contains($nama, 'no. hp'),
                str_contains($nama, 'no hp'),
                str_contains($nama, 'telepon'),
                str_contains($nama, 'whatsapp') => $warga->no_hp,
                default => null,
            };

            if (filled($nilai)) {
                $hasil[$syarat->id] = (string) $nilai;
            }
        }

        return $hasil;
    }

    /**
     * Pilih otomatis dokumen Berkas Saya untuk tiap slot. Setiap berkas hanya
     * dipakai satu kali agar KTP/KK kedua mempelai tidak tertukar.
     *
     * @param  array<int, int>  $dokumenAda  id persyaratan yang sudah punya dokumen terkirim
     * @return array<int, int> [persyaratan_id => dokumen_warga_id]
     */
    private function pilihanDokumenOtomatis(User $warga, Collection $persyaratan, array $dokumenAda = []): array
    {
        $tersedia = $warga->dokumenWarga()->get();
        $terpakai = [];
        $hasil = [];

        foreach ($persyaratan as $syarat) {
            if (
                $syarat->tipe_persyaratan !== TipePersyaratan::Dokumen
                || in_array($syarat->id, $dokumenAda, true)
                || ! $syarat->jenis_dokumen_warga
            ) {
                continue;
            }

            $kandidat = $tersedia
                ->filter(fn (DokumenWarga $dokumen): bool => $dokumen->jenis() === $syarat->jenis_dokumen_warga
                    && ! in_array($dokumen->id, $terpakai, true))
                ->values();

            $pilih = $this->pilihDokumenCocok($kandidat, $syarat);

            if ($pilih) {
                $hasil[$syarat->id] = $pilih->id;
                $terpakai[] = $pilih->id;
            }
        }

        return $hasil;
    }

    /** @param  Collection<int, DokumenWarga>  $kandidat */
    private function pilihDokumenCocok(Collection $kandidat, Persyaratan $syarat): ?DokumenWarga
    {
        if ($kandidat->isEmpty()) {
            return null;
        }

        $petunjuk = mb_strtolower(trim($syarat->nama_persyaratan.' '.($syarat->kelompok ?? '')));
        $kata = [];

        if (str_contains($petunjuk, 'orang tua')) {
            $kata = ['orang tua', 'ayah', 'bapak', 'ibu', 'mama'];
        }

        if (str_contains($petunjuk, 'laki') || str_contains($petunjuk, 'pria')) {
            $kata = array_merge($kata, ['laki-laki', 'laki', 'pria', 'suami', 'ayah', 'bapak']);
        }

        if (str_contains($petunjuk, 'perempuan') || str_contains($petunjuk, 'wanita')) {
            $kata = array_merge($kata, ['perempuan', 'wanita', 'istri', 'ibu', 'mama']);
        }

        foreach (array_unique($kata) as $kunci) {
            foreach ($kandidat as $dokumen) {
                $label = mb_strtolower(($dokumen->label ?? '').' '.$dokumen->nama_file);

                if (str_contains($label, $kunci)) {
                    return $dokumen;
                }
            }
        }

        return $kandidat->first();
    }

    /**
     * Dokumen Berkas Saya yang cocok untuk tiap persyaratan dokumen.
     * Persyaratan tanpa pemetaan jenis menampilkan semua dokumen warga.
     * Dokumen yang sudah dipakai otomatis pada slot lain tidak ditawarkan lagi.
     *
     * @param  Collection<int, Persyaratan>  $persyaratan
     * @param  array<int, int>  $pilihanDokumen
     * @return array<int, Collection<int, DokumenWarga>>
     */
    private function dokumenTersedia(User $warga, Collection $persyaratan, array $pilihanDokumen = []): array
    {
        $semua = $warga->dokumenWarga()->get();
        $perJenis = $semua->groupBy(fn ($dokumen): string => $dokumen->jenis()->value);
        $hasil = [];

        foreach ($persyaratan as $syarat) {
            if ($syarat->tipe_persyaratan !== TipePersyaratan::Dokumen) {
                continue;
            }

            $jenis = $syarat->jenis_dokumen_warga;
            $dipakaiLain = collect($pilihanDokumen)->except($syarat->id)->values();
            $daftar = $jenis
                ? ($perJenis->get($jenis->value) ?? collect())
                : $semua;

            $hasil[$syarat->id] = $daftar
                ->reject(fn (DokumenWarga $dokumen): bool => $dipakaiLain->contains($dokumen->id))
                ->values();
        }

        return $hasil;
    }

    private function pastikanWarga(User $warga): void
    {
        abort_unless($warga->isAktif() && $warga->hasRole('masyarakat') && $warga->masyarakat()->exists(), 403);
    }
}
