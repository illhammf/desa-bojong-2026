<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AutentikasiService;
use App\Services\PenggunaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as RedirectHttp;
use Throwable;

/**
 * Login dengan Google. Akun yang sudah ada dihubungkan berdasarkan email;
 * email baru diarahkan ke formulir pendaftaran agar NIK dan alamat tetap
 * diverifikasi sesuai aturan desa.
 */
class GoogleController extends Controller
{
    public function redirect(): RedirectHttp|RedirectResponse
    {
        if (! $this->terkonfigurasi()) {
            return $this->gagal('Login Google belum diaktifkan. Hubungi pengelola desa untuk mengatur kredensial Google.');
        }

        try {
            return Socialite::driver('google')
                ->with(['prompt' => 'select_account'])
                ->redirect();
        } catch (Throwable $galat) {
            report($galat);

            return $this->gagal('Login Google gagal dimulai. Silakan coba lagi atau masuk dengan email dan kata sandi.');
        }
    }

    public function callback(Request $request, AutentikasiService $autentikasi): RedirectResponse
    {
        if (! $this->terkonfigurasi()) {
            return $this->gagal('Login Google belum diaktifkan oleh pengelola desa.');
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $galat) {
            report($galat);

            return $this->gagal('Login Google gagal atau dibatalkan. Silakan coba lagi, atau masuk dengan email dan kata sandi.');
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        $googleId = trim((string) $google->getId());

        if ($email === '' || $googleId === '' || Str::length($googleId) > 255) {
            return $this->gagal('Akun Google tidak memberikan data identitas yang lengkap. Coba akun Google lain atau masuk dengan email dan kata sandi.');
        }

        if (! $this->emailTerverifikasi($google)) {
            return $this->gagal('Email akun Google Anda belum diverifikasi. Verifikasi email Google terlebih dahulu atau masuk dengan email dan kata sandi.');
        }

        $user = User::where('google_id', $googleId)->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                if (! $user->isAktif()) {
                    return $this->gagal('Akun ini sedang tidak aktif. Hubungi petugas desa.');
                }

                if (filled($user->google_id) && $user->google_id !== $googleId) {
                    return $this->gagal('Email ini sudah terhubung ke akun Google lain. Masuk dengan kata sandi atau hubungi petugas.');
                }

                if (! $user->hasAnyRole(array_keys(PenggunaService::LABEL))) {
                    return $this->gagal('Akun ini belum memiliki peran yang dikenal. Hubungi petugas desa.');
                }

                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }
        }

        if (! $user) {
            // Data Google disimpan di sesi server, bukan di input tersembunyi,
            // agar google_id tidak dapat dipalsukan dari formulir.
            $request->session()->regenerate();
            $request->session()->put('pendaftaran_google', [
                'google_id' => $googleId,
                'nama' => trim((string) $google->getName()) ?: Str::before($email, '@'),
                'email' => $email,
            ]);

            return redirect()
                ->route('daftar')
                ->with('google_baru', true);
        }

        if (! $user->isAktif()) {
            return $this->gagal('Akun ini sedang tidak aktif. Hubungi petugas desa.');
        }

        if (! $user->hasAnyRole(array_keys(PenggunaService::LABEL))) {
            return $this->gagal('Akun ini belum memiliki peran yang dikenal. Hubungi petugas desa.');
        }

        Auth::guard('web')->login($user, true);
        $request->session()->regenerate();
        $request->session()->forget('pendaftaran_google');

        return redirect()->intended($autentikasi->tujuan($user));
    }

    /** Tolak email Google yang belum diverifikasi oleh Google. */
    private function emailTerverifikasi(SocialiteUser $google): bool
    {
        $raw = method_exists($google, 'getRaw') ? (array) $google->getRaw() : [];
        $nilai = $raw['email_verified'] ?? $raw['verified_email'] ?? null;

        return filter_var($nilai, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === true;
    }

    private function gagal(string $pesan): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['google' => $pesan]);
    }

    private function terkonfigurasi(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }
}
