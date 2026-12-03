<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\AutentikasiService;
use App\Support\TampilanSitus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** SEMENTARA: tujuan masyarakat setelah masuk. Akan diganti beranda warga lengkap (Figma hal 18). */
class BerandaWargaController extends Controller
{
    public function __invoke(Request $request, AutentikasiService $autentikasi): View|RedirectResponse
    {
        $user = $request->user();

        // Pengelola yang membuka alamat ini diarahkan ke panelnya.
        if (! $user->hasRole('masyarakat')) {
            return redirect($autentikasi->tujuan($user));
        }

        return view('publik.beranda-warga', ['situs' => TampilanSitus::saatIni(), 'warga' => $user]);
    }
}
