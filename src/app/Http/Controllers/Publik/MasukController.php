<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\AutentikasiService;
use App\Support\TampilanSitus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Halaman Masuk dan Keluar untuk semua peran (FR-02, FR-03, FR-32). Seluruh aturan ada di AutentikasiService. */
class MasukController extends Controller
{
    public function __construct(private AutentikasiService $autentikasi) {}

    public function tampil(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect($this->autentikasi->tujuan($request->user()));
        }

        return view('publik.masuk', ['situs' => TampilanSitus::saatIni()]);
    }

    public function proses(Request $request): RedirectResponse
    {
        try {
            $user = $this->autentikasi->masuk(
                $this->teks($request, 'email'),
                $this->teks($request, 'password'),
                $request->boolean('ingat'),
                $request->ip(),
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->onlyInput('email', 'ingat');
        }

        return redirect($this->autentikasi->tujuan($user));
    }

    public function keluar(): RedirectResponse
    {
        $this->autentikasi->keluar();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari akun.');
    }

    /** Masukan bukan teks (misalnya larik dari permintaan yang dimanipulasi) dianggap kosong. */
    private function teks(Request $request, string $kunci): string
    {
        $nilai = $request->input($kunci);

        return is_string($nilai) ? $nilai : '';
    }
}
