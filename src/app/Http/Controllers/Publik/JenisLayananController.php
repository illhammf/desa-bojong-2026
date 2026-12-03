<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class JenisLayananController extends Controller
{
    public function daftar(): View
    {
        $tampilan = TampilanSitus::saatIni();
        $layanan = JenisLayanan::aktif()->with(['persyaratan' => fn ($q) => $q->aktif()])
            ->orderBy('kategori')->orderBy('id')->get()->groupBy(fn ($item) => $item->kategori ?: 'Layanan Umum');

        return view('publik.layanan.daftar', compact('tampilan', 'layanan'));
    }

    public function detail(string $slug): View
    {
        $layanan = JenisLayanan::aktif()->with(['persyaratan' => fn ($q) => $q->aktif()])->get()
            ->first(fn ($item) => $this->slug($item) === $slug);

        abort_if($layanan === null, 404);
        $tampilan = TampilanSitus::saatIni();

        return view('publik.layanan.detail', compact('tampilan', 'layanan'));
    }

    public static function slug(JenisLayanan $layanan): string
    {
        return Str::slug($layanan->nama_layanan . '-' . $layanan->kode);
    }
}
