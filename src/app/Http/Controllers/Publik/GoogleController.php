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
            return redirect()
                ->route('login')
                ->withInput()
                ->withErrors(['google' => 'Login Google belum diaktifkan. Hubungi pengelola desa untuk mengatur kredensial Google.']);
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request, AutentikasiService $autentikasi): RedirectResponse
    {
        if (! $this->terkonfigurasi()) {
            return redirect()->route('login')->withErrors(['google' => 'Login Google belum diaktifkan oleh pengelola desa.']);
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $galat) {
            report($galat);

            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Login Google gagal atau dibatalkan. Silakan coba lagi, atau masuk dengan email dan kata sandi.']);
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        $googleId = trim((string) $google->getId());

        if ($email === '' || $googleId === '') {
            return redirect()->route('login')->withErrors(['google' => 'Akun Google tidak memberikan alamat email yang dapat dipakai.']);
        }

        $user = User::where('google_id', $googleId)->first();

        if (! $user) {
            $user = User::where('email', $email)->first();

            if ($user) {
                if (! $user->isAktif()) {
                    return redirect()->route('login')->withErrors(['google' => 'Akun ini sedang tidak aktif. Hubungi petugas desa.']);
                }

                if (filled($user->google_id) && $user->google_id !== $googleId) {
                    return redirect()->route('login')->withErrors(['google' => 'Email ini sudah terhubung ke akun Google lain. Masuk dengan kata sandi atau hubungi petugas.']);
                }

                if (! $user->hasAnyRole(array_keys(PenggunaService::LABEL))) {
                    return redirect()->route('login')->withErrors(['google' => 'Akun ini belum memiliki peran yang dikenal. Hubungi petugas desa.']);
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
            $request->session()->put('pendaftaran_google', [
                'google_id' => $googleId,
                'nama' => trim((string) $google->getName()) ?: Str::before($email, '@'),
                'email' => $email,
            ]);

            return redirect()
                ->route('daftar')
                ->with('google_baru', true);
        }

        if (! $user->isAktif() || ! $user->hasAnyRole(array_keys(PenggunaService::LABEL))) {
            return redirect()->route('login')->withErrors(['google' => 'Akun ini tidak dapat masuk. Hubungi petugas desa.']);
        }

        Auth::guard('web')->login($user, true);
        $request->session()->regenerate();
        $request->session()->forget('pendaftaran_google');

        return redirect()->intended($autentikasi->tujuan($user));
    }

    private function terkonfigurasi(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }
}
