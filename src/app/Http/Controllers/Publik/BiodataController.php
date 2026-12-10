<?php

namespace App\Http\Controllers\Publik;

use App\Enums\JenisDokumenWarga;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\OptimasiGambar;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Biodata dan keamanan akun warga: data kontak, alamat, foto profil, dan kata sandi. */
class BiodataController extends Controller
{
    public function edit(Request $request): View
    {
        $warga = $this->warga($request);
        $dokumen = $warga->dokumenWarga()->get();

        $identitasDokumen = collect([
            JenisDokumenWarga::Ktp,
            JenisDokumenWarga::KartuKeluarga,
            JenisDokumenWarga::AktaKelahiran,
            JenisDokumenWarga::AktaPerkawinan,
            JenisDokumenWarga::Npwp,
            JenisDokumenWarga::Ijazah,
            JenisDokumenWarga::PasFoto,
            JenisDokumenWarga::SuratPengantarRt,
            JenisDokumenWarga::Lainnya,
        ])->map(function (JenisDokumenWarga $jenis) use ($dokumen): array {
            $milik = $dokumen->filter(fn ($item): bool => $item->jenis() === $jenis);

            return [
                'jenis' => $jenis,
                'jumlah' => $milik->count(),
                'terakhir' => $milik->sortByDesc('id')->first(),
            ];
        });

        return view('publik.biodata', [
            'warga' => $warga,
            'masyarakat' => $warga->masyarakat()->firstOrFail(),
            'tampilan' => TampilanSitus::saatIni(),
            'identitasDokumen' => $identitasDokumen,
        ]);
    }

    public function perbarui(Request $request): RedirectResponse
    {
        $warga = $this->warga($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($warga->id)],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,11}$/'],
            'alamat' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus diawali 08, 628, atau +628.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.min' => 'Alamat minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($warga, $data): void {
            $warga->forceFill([
                'name' => trim($data['name']),
                'email' => Str::lower(trim($data['email'])),
                'no_hp' => trim($data['no_hp']),
            ])->save();

            $warga->masyarakat()->update(['alamat' => trim($data['alamat'])]);
        });

        return redirect()
            ->route('biodata.edit')
            ->with('status', 'Biodata berhasil diperbarui. Data baru otomatis dipakai saat mengisi formulir layanan.');
    }

    public function avatar(Request $request): RedirectResponse
    {
        $warga = $this->warga($request);

        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'avatar.required' => 'Pilih foto profil terlebih dahulu.',
            'avatar.image' => 'Foto profil harus berupa gambar.',
            'avatar.mimes' => 'Foto profil harus berformat JPG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto profil maksimal 4 MB.',
        ]);

        $lama = $warga->avatar_url;
        $path = OptimasiGambar::simpanPersegi($request->file('avatar'), 'avatar-warga', 480, 84);

        $warga->forceFill(['avatar_url' => $path])->save();

        if (filled($lama) && $lama !== $path) {
            Storage::disk('public')->delete($lama);
        }

        return redirect()
            ->route('biodata.edit')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function kataSandi(Request $request): RedirectResponse
    {
        $warga = $this->warga($request);

        $data = $request->validate([
            'kata_sandi_lama' => ['required', 'string'],
            'kata_sandi' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'kata_sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'kata_sandi.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi.min' => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        if (! Hash::check($data['kata_sandi_lama'], $warga->password)) {
            throw ValidationException::withMessages([
                'kata_sandi_lama' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $warga->forceFill([
            'password' => Hash::make($data['kata_sandi']),
            'remember_token' => Str::random(60),
        ])->save();

        return redirect()
            ->route('biodata.edit')
            ->with('status', 'Kata sandi berhasil diganti. Gunakan kata sandi baru pada masuk berikutnya.');
    }

    private function warga(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);
        abort_unless($user->isAktif() && $user->hasRole('masyarakat') && $user->masyarakat()->exists(), 403);

        return $user;
    }
}
