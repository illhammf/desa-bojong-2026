<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\TampilanSitus;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Permintaan tautan dan pengaturan ulang kata sandi untuk halaman publik.
 * Pesan permintaan selalu sama agar keberadaan sebuah alamat email tidak bocor.
 */
class LupaKataSandiController extends Controller
{
    public function tampilPermintaan(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('beranda');
        }

        return view('publik.lupa-kata-sandi', ['situs' => TampilanSitus::saatIni()]);
    }

    public function kirimTautan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(['email' => Str::lower(trim($data['email']))]);

        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            return back()->with(
                'status',
                'Jika alamat email tersebut terdaftar, tautan pengaturan ulang kata sandi sudah dikirim. Periksa kotak masuk dan folder spam.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }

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
}
