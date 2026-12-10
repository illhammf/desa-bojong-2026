<?php

namespace App\Http\Controllers\Publik;

use App\Enums\JenisDokumenWarga;
use App\Http\Controllers\Controller;
use App\Models\DokumenWarga;
use App\Models\User;
use App\Support\BatasBerkas;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Repositori dokumen pribadi warga. Berkas disimpan di disk privat dan hanya
 * dapat dibuka pemiliknya. Dokumen yang sama dapat dipakai ulang saat
 * mengajukan layanan sehingga warga tidak perlu mengunggah KTP/KK berulang.
 */
class BerkasWargaController extends Controller
{
    private const MAKS_DOKUMEN = 40;

    /** @var array<string, string> */
    private const MIME_EKSTENSI = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function index(Request $request): View
    {
        $warga = $this->warga($request);
        $dokumen = $warga->dokumenWarga()->get();
        $tampilan = TampilanSitus::saatIni();

        $jenisTerpakai = $dokumen
            ->groupBy(fn (DokumenWarga $item): string => $item->jenis()->value)
            ->map(fn ($items) => $items->count());

        $jenisAwal = $request->query('jenis');
        $jenisAwal = is_string($jenisAwal) && JenisDokumenWarga::tryFrom($jenisAwal) ? $jenisAwal : '';

        return view('publik.berkas.index', [
            'warga' => $warga,
            'dokumen' => $dokumen,
            'jenisTerpakai' => $jenisTerpakai,
            'tampilan' => $tampilan,
            'maksDokumen' => self::MAKS_DOKUMEN,
            'jenisAwal' => $jenisAwal,
        ]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $warga = $this->warga($request);

        if ($warga->dokumenWarga()->count() >= self::MAKS_DOKUMEN) {
            throw ValidationException::withMessages([
                'berkas' => 'Batas '.self::MAKS_DOKUMEN.' dokumen tercapai. Hapus dokumen yang tidak dipakai sebelum mengunggah yang baru.',
            ]);
        }

        $data = $request->validate([
            'jenis_dokumen' => ['required', Rule::enum(JenisDokumenWarga::class)],
            'label' => ['nullable', 'string', 'max:120'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tanggal_berakhir' => ['nullable', 'date'],
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:'.BatasBerkas::MAKS_KB],
        ], [
            'jenis_dokumen.required' => 'Pilih jenis dokumen.',
            'jenis_dokumen.enum' => 'Jenis dokumen tidak dikenal.',
            'label.max' => 'Nama dokumen maksimal 120 karakter.',
            'nomor_dokumen.max' => 'Nomor dokumen maksimal 100 karakter.',
            'tanggal_berakhir.date' => 'Tanggal berakhir tidak valid.',
            'berkas.required' => 'Pilih berkas yang akan disimpan.',
            'berkas.file' => 'Berkas gagal diunggah. Periksa ukuran dan koneksi, lalu coba lagi.',
            'berkas.mimes' => 'Berkas harus berformat PDF, JPG, JPEG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal '.BatasBerkas::label().'.',
        ]);

        /** @var UploadedFile $berkas */
        $berkas = $data['berkas'];
        $jenis = JenisDokumenWarga::from($data['jenis_dokumen']);
        $mime = (string) $berkas->getMimeType();
        $ekstensi = self::MIME_EKSTENSI[$mime] ?? null;

        if (! $ekstensi) {
            throw ValidationException::withMessages([
                'berkas' => 'Format isi berkas tidak didukung. Gunakan PDF, JPG, atau PNG asli.',
            ]);
        }

        $hash = hash_file('sha256', (string) $berkas->getRealPath());
        $hash = $hash !== false ? $hash : null;

        if ($hash !== null && $warga->dokumenWarga()->where('hash_berkas', $hash)->exists()) {
            throw ValidationException::withMessages([
                'berkas' => 'Berkas ini sudah tersimpan di Berkas Saya. Pilih berkas lain atau hapus dokumen lama terlebih dahulu.',
            ]);
        }

        $lokasi = $berkas->storeAs(
            'berkas-warga/'.$warga->id,
            Str::uuid().'.'.$ekstensi,
            'local'
        );

        if (! is_string($lokasi) || $lokasi === '') {
            throw ValidationException::withMessages([
                'berkas' => 'Berkas gagal disimpan. Silakan coba lagi.',
            ]);
        }

        $label = trim((string) ($data['label'] ?? ''));
        $asal = pathinfo($berkas->getClientOriginalName(), PATHINFO_FILENAME);
        $namaFile = ($asal !== '' ? Str::limit($asal, 80, '') : $jenis->label()).'.'.$ekstensi;

        try {
            $warga->dokumenWarga()->create([
                'jenis_dokumen' => $jenis,
                'label' => $label !== '' ? $label : null,
                'nomor_dokumen' => filled($data['nomor_dokumen'] ?? null) ? trim((string) $data['nomor_dokumen']) : null,
                'nama_file' => $namaFile,
                'lokasi_file' => $lokasi,
                'tipe_file' => $mime,
                'ukuran_file' => (int) $berkas->getSize(),
                'hash_berkas' => $hash,
                'tanggal_berakhir' => $data['tanggal_berakhir'] ?? null,
            ]);
        } catch (UniqueConstraintViolationException) {
            Storage::disk('local')->delete($lokasi);

            throw ValidationException::withMessages([
                'berkas' => 'Berkas ini sudah tersimpan di Berkas Saya. Pilih berkas lain atau hapus dokumen lama terlebih dahulu.',
            ]);
        }

        return redirect()
            ->route('berkas.index')
            ->with('status', $jenis->label().' berhasil disimpan. Dokumen ini akan otomatis ditawarkan saat mengajukan layanan yang membutuhkannya.');
    }

    public function tampil(Request $request, DokumenWarga $dokumenWarga): StreamedResponse
    {
        $this->pastikanPemilik($request, $dokumenWarga);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($dokumenWarga->lokasi_file), 404, 'Berkas tidak ditemukan.');

        return $disk->response($dokumenWarga->lokasi_file, $dokumenWarga->nama_file, [
            'Content-Type' => $dokumenWarga->tipe_file ?: 'application/octet-stream',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function hapus(Request $request, DokumenWarga $dokumenWarga): RedirectResponse
    {
        $this->pastikanPemilik($request, $dokumenWarga);

        Storage::disk('local')->delete($dokumenWarga->lokasi_file);
        $jenis = $dokumenWarga->jenis()->label();
        $dokumenWarga->delete();

        return redirect()
            ->route('berkas.index')
            ->with('status', $jenis.' dihapus dari Berkas Saya. Dokumen yang sudah dikirim bersama permohonan tetap tersimpan sebagai arsip.');
    }

    private function warga(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        abort_unless($user->isAktif() && $user->hasRole('masyarakat') && $user->masyarakat()->exists(), 403);

        return $user;
    }

    private function pastikanPemilik(Request $request, DokumenWarga $dokumenWarga): void
    {
        $this->warga($request);
        abort_unless($dokumenWarga->user_id === $request->user()->id, 403);
    }
}
