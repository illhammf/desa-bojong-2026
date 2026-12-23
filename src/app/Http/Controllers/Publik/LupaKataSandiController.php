<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PemulihanAkunService;
use App\Support\TampilanSitus;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Pemulihan akun portal publik.
 * Alur utama: email -> kode OTP 6 digit ke email -> verifikasi + kata sandi baru.
 * Alur tautan lama tetap tersedia untuk kompatibilitas (misalnya tautan admin).
 * Pesan permintaan selalu sama agar keberadaan sebuah alamat email tidak bocor.
 */
class LupaKataSandiController extends Controller
{
    private const KUNCI_SESI_EMAIL = 'pemulihan_email';

    public function __construct(private PemulihanAkunService $pemulihan) {}

    public function tampilPermintaan(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        if ($request->boolean('ganti')) {
            $request->session()->forget(self::KUNCI_SESI_EMAIL);
        }

        return view('publik.lupa-kata-sandi', ['situs' => TampilanSitus::saatIni()]);
    }

    public function kirimTautan(Request $request): RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
        ]);

        $email = Str::lower(trim($data['email']));

        if ($jeda = $this->jedaKirim($email, $request)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $jeda]);
        }

        $this->pemulihan->mintaKode($email, $request->ip());

        $request->session()->put(self::KUNCI_SESI_EMAIL, $email);

        return redirect()
            ->route('lupa-kata-sandi.verifikasi')
            ->with('status', PemulihanAkunService::PESAN_DIKIRIM);
    }

    public function tampilVerifikasi(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        $email = (string) $request->session()->get(self::KUNCI_SESI_EMAIL, '');

        if ($email === '') {
            return redirect()
                ->route('lupa-kata-sandi')
                ->withErrors(['email' => 'Masukkan alamat email Anda terlebih dahulu untuk menerima kode OTP.']);
        }

        return view('publik.verifikasi-otp', [
            'situs' => TampilanSitus::saatIni(),
            'email' => $email,
            'berlakuMenit' => PemulihanAkunService::BERLAKU_MENIT,
        ]);
    }

    public function verifikasiKode(Request $request): RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        $email = (string) $request->session()->get(self::KUNCI_SESI_EMAIL, '');

        if ($email === '') {
            return redirect()
                ->route('lupa-kata-sandi')
                ->withErrors(['email' => 'Sesi pemulihan berakhir. Masukkan kembali alamat email Anda.']);
        }

        $data = $request->validate([
            'kode' => ['required', 'string', 'digits:'.PemulihanAkunService::PANJANG_KODE],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'kode.required' => 'Kode OTP wajib diisi.',
            'kode.string' => 'Kode OTP harus berupa angka.',
            'kode.digits' => 'Kode OTP harus terdiri dari 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.string' => 'Kata sandi baru harus berupa teks.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.max' => 'Kata sandi baru maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        try {
            $this->pemulihan->verifikasi($email, $data['kode'], $data['password']);
        } catch (ValidationException $galat) {
            // Jangan pernah mengembalikan kode OTP maupun kata sandi ke formulir.
            return back()->withErrors($galat->errors());
        }

        $request->session()->forget(self::KUNCI_SESI_EMAIL);

        return redirect()
            ->route('login')
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }

    public function kirimUlang(Request $request): RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        $email = (string) $request->session()->get(self::KUNCI_SESI_EMAIL, '');

        if ($email === '') {
            return redirect()
                ->route('lupa-kata-sandi')
                ->withErrors(['email' => 'Masukkan kembali alamat email Anda untuk menerima kode OTP.']);
        }

        if ($jeda = $this->jedaKirim($email, $request)) {
            return redirect()
                ->route('lupa-kata-sandi.verifikasi')
                ->withErrors(['email' => $jeda]);
        }

        $this->pemulihan->mintaKode($email, $request->ip());

        return redirect()
            ->route('lupa-kata-sandi.verifikasi')
            ->with('status', PemulihanAkunService::PESAN_DIKIRIM);
    }

    /** Tautan reset lama (token Laravel). Dipertahankan untuk tautan yang sudah terlanjur dikirim. */
    public function tampilReset(Request $request, string $token): View
    {
        return view('publik.reset-kata-sandi', [
            'situs' => TampilanSitus::saatIni(),
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function simpanReset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'token.required' => 'Tautan pengaturan ulang tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ])->redirectTo(route('lupa-kata-sandi'));
    }

    /** Batasi satu permintaan OTP per email+IP setiap 60 detik. */
    private function jedaKirim(string $email, Request $request): ?string
    {
        $kunci = 'otp-kirim:'.sha1($email.'|'.($request->ip() ?? 'tidak-diketahui'));

        if (RateLimiter::tooManyAttempts($kunci, 1)) {
            $detik = max(1, RateLimiter::availableIn($kunci));

            return "Kode OTP baru dapat diminta lagi dalam {$detik} detik.";
        }

        RateLimiter::hit($kunci, 60);

        return null;
    }
}
