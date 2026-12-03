<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JenisLayananController extends Controller
{
    public function daftar(Request $request): View
    {
        $tampilan = TampilanSitus::saatIni();
        $cari = $request->query('q');
        $cari = is_string($cari) ? mb_substr(trim($cari), 0, 100) : '';
        $layanan = JenisLayanan::aktif()->with(['persyaratan' => fn ($q) => $q->aktif()])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_layanan', 'like', "%{$cari}%")
                        ->orWhere('kategori', 'like', "%{$cari}%")
                        ->orWhere('deskripsi', 'like', "%{$cari}%");
                });
            })
            ->orderBy('kategori')->orderBy('id')->get()->groupBy(fn ($item) => $item->kategori ?: 'Layanan Umum');

        return view('publik.layanan.daftar', compact('tampilan', 'layanan', 'cari'));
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
