<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BeritaPublikController extends Controller
{
    public function index(Request $request): View
    {
        $tampilan = TampilanSitus::saatIni();
        $cari = $request->query('q');
        $cari = is_string($cari) ? mb_substr(trim($cari), 0, 100) : '';
        $kategori = $request->query('kategori');
        $kategori = is_string($kategori) ? mb_substr(trim($kategori), 0, 100) : '';

        $semuaKategori = Berita::terbit()
            ->select('kategori')
            ->orderBy('kategori')
            ->get()
            ->groupBy(fn ($item) => $item->kategoriTampil())
            ->map(fn ($items) => $items->count());

        $berita = Berita::terbit()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                        ->orWhere('ringkasan', 'like', "%{$cari}%")
                        ->orWhere('isi', 'like', "%{$cari}%")
                        ->orWhere('kategori', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('unggulan')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $unggulan = $kategori === '' && $cari === ''
            ? ($berita->firstWhere('unggulan', true) ?? $berita->first())
            : null;
        $lainnya = $unggulan ? $berita->reject(fn (Berita $item) => $item->is($unggulan)) : $berita;

        return view('publik.berita.index', compact(
            'tampilan', 'berita', 'unggulan', 'lainnya', 'semuaKategori', 'cari', 'kategori'
        ));
    }

    public function tampil(string $slug): View
    {
        $berita = Berita::terbit()->where('slug', $slug)->firstOrFail();
        $tampilan = TampilanSitus::saatIni();
        $lainnya = Berita::terbit()
            ->whereKeyNot($berita->getKey())
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('publik.berita.tampil', compact('tampilan', 'berita', 'lainnya'));
    }
}
