<?php

use App\Models\Berita;
use App\Models\PengaturanSitus;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    PengaturanSitus::lupakan();
});

it('mengirim header keamanan dasar pada halaman publik', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
});

it('menulis metadata Open Graph, canonical, dan data terstruktur di beranda', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('property="og:description"', false)
        ->assertSee('property="og:image"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('GovernmentOrganization', false)
        ->assertSee('WebSite', false)
        ->assertSee('rel="alternate" type="application/rss+xml"', false);
});

it('menulis metadata artikel dan NewsArticle pada detail berita', function () {
    $berita = Berita::where('status', 'terbit')->firstOrFail();

    $this->get('/berita/'.$berita->slug)
        ->assertOk()
        ->assertSee('property="og:type" content="article"', false)
        ->assertSee('property="article:published_time"', false)
        ->assertSee('NewsArticle', false)
        ->assertSee('BreadcrumbList', false)
        ->assertSee(route('berita.tampil', $berita->slug), false);
});

it('menyajikan sitemap XML berisi halaman, layanan, dan berita terbit', function () {
    $berita = Berita::where('status', 'terbit')->firstOrFail();

    $respons = $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset', false)
        ->assertSee(route('beranda.publik'), false)
        ->assertSee(route('layanan.daftar'), false)
        ->assertSee(route('berita.tampil', $berita->slug), false);

    expect($respons->getContent())->toContain('<loc>');
});

it('menyajikan robots.txt dengan alamat sitemap', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('User-agent: *')
        ->assertSee('Allow: /')
        ->assertSee(route('sitemap'));
});

it('menyajikan feed RSS berita terbit', function () {
    $berita = Berita::where('status', 'terbit')->firstOrFail();

    $this->get('/berita/feed.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
        ->assertSee('<rss', false)
        ->assertSee($berita->judul)
        ->assertSee(route('berita.tampil', $berita->slug), false);
});
