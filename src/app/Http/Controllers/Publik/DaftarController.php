<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\AutentikasiService;
use App\Services\RegistrasiService;
use App\Support\TampilanSitus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('publik.daftar', ['situs' => TampilanSitus::saatIni()]);
    }

    public function proses(Request $request, RegistrasiService $registrasi): RedirectResponse
    {
        try {
            $user = $registrasi->daftar($request->only([
                'nama', 'nik', 'alamat', 'email', 'no_hp', 'password', 'password_confirmation', 'pernyataan',
            ]));
        } catch (ValidationException $e) {
            // Kata sandi tidak pernah dikembalikan ke formulir.
            return back()->withErrors($e->errors())->withInput($request->except(['password', 'password_confirmation']));
        }

        return redirect()->route('daftar')->with('akun_dibuat', $user->email);
    }
}
