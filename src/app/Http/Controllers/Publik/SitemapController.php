<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\JenisLayanan;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $sekarang = now()->toAtomString();

        $halaman = collect([
            ['loc' => route('beranda.publik'), 'lastmod' => $sekarang, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('layanan.daftar'), 'lastmod' => $sekarang, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('berita.index'), 'lastmod' => $sekarang, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('profil'), 'lastmod' => $sekarang, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('daftar'), 'lastmod' => $sekarang, 'changefreq' => 'monthly', 'priority' => '0.4'],
            ['loc' => route('login'), 'lastmod' => $sekarang, 'changefreq' => 'monthly', 'priority' => '0.3'],
        ]);

        $layanan = JenisLayanan::aktif()
            ->orderBy('id')
            ->get()
            ->map(fn (JenisLayanan $item): array => [
                'loc' => route('layanan.detail', JenisLayananController::slug($item)),
                'lastmod' => $item->updated_at?->toAtomString() ?: $sekarang,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]);

        $berita = Berita::terbit()
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Berita $item): array => [
                'loc' => route('berita.tampil', $item->slug),
                'lastmod' => $item->updated_at?->toAtomString() ?: $sekarang,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ]);

        return response()
            ->view('publik.sitemap', ['urls' => $halaman->concat($layanan)->concat($berita)])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
