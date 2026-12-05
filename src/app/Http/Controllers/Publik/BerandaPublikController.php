<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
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
        $kategoriLayanan = JenisLayanan::aktif()->select('kategori')->orderBy('kategori')->get()
            ->groupBy(fn ($item) => $item->kategori ?: 'Layanan Umum')
            ->map(fn ($items) => $items->count());
        $jumlahLayanan = $kategoriLayanan->sum();
        $beritaTerbaru = Berita::terbit()
            ->orderByDesc('unggulan')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('publik.beranda', compact(
            'tampilan', 'layananUnggulan', 'kategoriLayanan', 'jumlahLayanan', 'beritaTerbaru'
        ));
    }
}
