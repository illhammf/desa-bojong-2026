<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusPermohonan;
use App\Enums\TipePersyaratan;
use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Models\Permohonan;
use App\Models\User;
use App\Services\PengajuanService;
use App\Support\TampilanSitus;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $permohonan = (clone $dasar)->with('layanan')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_permohonan', 'like', "%{$cari}%")
                        ->orWhereHas('layanan', fn ($layanan) => $layanan->where('nama_layanan', 'like', "%{$cari}%"));
                });
            })
            ->orderByDesc('tanggal_pengajuan')->orderByDesc('id')->paginate(8)->withQueryString();
        $tampilan = TampilanSitus::saatIni();

        return view('publik.permohonan.index', compact('warga', 'permohonan', 'jumlahPerStatus', 'status', 'tampilan', 'cari'));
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

        return view('publik.permohonan.buat', compact('warga', 'layanan', 'tampilan', 'token', 'tipeIsian'));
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

        return view('publik.permohonan.perbaiki', compact('permohonan', 'layanan', 'tampilan', 'nilaiIsian', 'dokumenTersimpan', 'tipeIsian'));
    }

    private function pastikanWarga(User $warga): void
    {
        abort_unless($warga->isAktif() && $warga->hasRole('masyarakat') && $warga->masyarakat()->exists(), 403);
    }
}
