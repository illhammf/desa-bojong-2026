<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\AutentikasiService;
use App\Services\RegistrasiService;
use App\Support\TampilanSitus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Halaman Daftar Akun Masyarakat (FR-01). Seluruh aturan ada di RegistrasiService; tidak ada login otomatis. */
class DaftarController extends Controller
{
    public function tampil(Request $request, AutentikasiService $autentikasi): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect($autentikasi->tujuan($request->user()));
        }

        return view('publik.daftar', [
            'situs' => TampilanSitus::saatIni(),
            'google' => $request->session()->get('pendaftaran_google'),
        ]);
    }

    public function proses(Request $request, RegistrasiService $registrasi): RedirectResponse
    {
        $google = $request->session()->get('pendaftaran_google');
        $google = is_array($google) ? $google : null;

        $masukan = $request->only([
            'nama', 'nik', 'alamat', 'email', 'no_hp', 'password', 'password_confirmation', 'pernyataan',
        ]);

        if ($google) {
            // Email berasal dari Google dan tidak boleh diganti lewat formulir.
            $masukan['email'] = $google['email'] ?? '';
            $masukan['password'] = '';
            $masukan['password_confirmation'] = '';
        }

        try {
            $googleId = is_array($google) && is_string($google['google_id'] ?? null)
                ? $google['google_id']
                : null;
            $user = $registrasi->daftar($masukan, $googleId);
        } catch (ValidationException $e) {
            // Kata sandi tidak pernah dikembalikan ke formulir.
            return back()->withErrors($e->errors())->withInput($request->except(['password', 'password_confirmation']));
        }

        if ($google) {
            $request->session()->forget('pendaftaran_google');
            Auth::guard('web')->login($user, true);
            $request->session()->regenerate();

            return redirect()
                ->route('beranda')
                ->with('status', 'Akun Google berhasil dihubungkan. Lengkapi biodata Anda agar dapat mengajukan layanan.');
        }

        return redirect()->route('daftar')->with('akun_dibuat', $user->email);
    }
}
