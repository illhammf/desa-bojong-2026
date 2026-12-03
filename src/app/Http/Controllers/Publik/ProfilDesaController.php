<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;

class ProfilDesaController extends Controller
{
    public function __invoke(): View
    {
        $tampilan = TampilanSitus::saatIni();
        $jumlahLayanan = JenisLayanan::aktif()->count();

        return view('publik.profil', compact('tampilan', 'jumlahLayanan'));
    }
}
