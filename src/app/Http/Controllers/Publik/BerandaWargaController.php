<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\AutentikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Mengarahkan peran pengelola ke panel dan menampilkan ruang layanan bagi masyarakat. */
class BerandaWargaController extends Controller
{
    public function __invoke(Request $request, AutentikasiService $autentikasi): View|RedirectResponse
    {
        $user = $request->user();

        // Pengelola yang membuka alamat ini diarahkan ke panelnya.
        if (! $user->hasRole('masyarakat')) {
            return redirect($autentikasi->tujuan($user));
        }

        return app(PermohonanWargaController::class)->index($request);
    }
}
