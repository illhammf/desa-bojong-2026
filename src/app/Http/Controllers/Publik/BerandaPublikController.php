<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;

class BerandaPublikController extends Controller
{
    public function tampilkan(): View
    {
        $tampilan = TampilanSitus::saatIni();
        $layananUnggulan = JenisLayanan::aktif()->with(['persyaratan' => fn ($q) => $q->aktif()])
            ->orderBy('id')->limit(6)->get();

        return view('publik.beranda', compact('tampilan', 'layananUnggulan'));
    }
}
