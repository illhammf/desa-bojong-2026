<?php

use App\Http\Controllers\DokumenController;
use App\Http\Controllers\Publik\BerandaPublikController;
use App\Http\Controllers\Publik\BerandaWargaController;
use App\Http\Controllers\Publik\BeritaPublikController;
use App\Http\Controllers\Publik\BerkasWargaController;
use App\Http\Controllers\Publik\BiodataController;
use App\Http\Controllers\Publik\DaftarController;
use App\Http\Controllers\Publik\GoogleController;
use App\Http\Controllers\Publik\JenisLayananController;
use App\Http\Controllers\Publik\LupaKataSandiController;
use App\Http\Controllers\Publik\MasukController;
use App\Http\Controllers\Publik\PermohonanWargaController;
use App\Http\Controllers\Publik\ProfilDesaController;
use App\Http\Controllers\Publik\SitemapController;
use App\Http\Middleware\PastikanAkunAktif;
use App\Models\PengaturanSitus;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix').'/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix').'/livewire/livewire.js', $handle);
});
/*
/ END
*/
Route::get('/', [BerandaPublikController::class, 'tampilkan'])->name('beranda.publik');

// Sebagian peramban tetap meminta /favicon.ico langsung, termasuk saat masuk lewat
// penanda buku. Sajikan logo/favicon unggahan, bukan berkas statis kosong.
Route::get('/favicon.ico', function () {
    $situs = PengaturanSitus::ambil();
    $jalur = filled($situs->favicon) ? $situs->favicon : $situs->logo;

    if (filled($jalur) && Storage::disk('public')->exists($jalur)) {
        // Berkas di S3 tidak punya jalur lokal, jadi peramban diarahkan ke URL publiknya.
        if (config('filesystems.disks.public.driver') === 's3') {
            return redirect($situs->faviconUrl());
        }

        return response()->file(
            Storage::disk('public')->path($jalur),
            ['Cache-Control' => 'public, max-age=86400'],
        );
    }

    return redirect(asset('img/lambang-desa.svg'));
})->name('favicon');

Route::get('/profil', ProfilDesaController::class)->name('profil');
Route::get('/layanan', [JenisLayananController::class, 'daftar'])->name('layanan.daftar');
Route::get('/layanan/{slug}', [JenisLayananController::class, 'detail'])->name('layanan.detail');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/feed.xml', [BeritaPublikController::class, 'feed'])->name('berita.feed');
Route::get('/berita/{slug}', [BeritaPublikController::class, 'tampil'])->name('berita.tampil');

// SEO: peta situs, robots, dan beranda mesin pencari.
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', fn () => response(
    "User-agent: *\n"
    ."Allow: /\n"
    ."Disallow: /admin\n"
    ."Disallow: /permohonan\n"
    ."Disallow: /dokumen\n"
    ."Disallow: /berkas\n"
    ."Disallow: /biodata\n"
    ."Disallow: /auth\n"
    ."Disallow: /status\n\n"
    .'Sitemap: '.route('sitemap')."\n",
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8'],
))->name('robots');

// Akses dokumen privat: pemilik permohonan atau petugas (PRD 7.16)
Route::get('/dokumen/{dokumen}', [DokumenController::class, 'tampil'])
    ->middleware(['auth', PastikanAkunAktif::class])
    ->name('dokumen.tampil');

// Halaman publik masyarakat, irisan 1: masuk, daftar, keluar, dan beranda warga (sementara).
// Nama rute 'login' dipakai middleware auth dan PastikanAkunAktif untuk mengarahkan pengunjung.
Route::get('/masuk', [MasukController::class, 'tampil'])->name('login');
Route::post('/masuk', [MasukController::class, 'proses'])
    ->middleware('throttle:30,1')
    ->name('masuk.proses');
Route::redirect('/login', '/masuk');
Route::get('/daftar', [DaftarController::class, 'tampil'])->name('daftar');
Route::post('/daftar', [DaftarController::class, 'proses'])
    ->middleware('throttle:10,1')
    ->name('daftar.proses');

// Pemulihan kata sandi (kode OTP email + tautan lama) dan login Google.
Route::get('/lupa-kata-sandi', [LupaKataSandiController::class, 'tampilPermintaan'])->name('lupa-kata-sandi');
Route::post('/lupa-kata-sandi', [LupaKataSandiController::class, 'kirimTautan'])
    ->middleware('throttle:6,1')
    ->name('lupa-kata-sandi.kirim');
Route::get('/lupa-kata-sandi/verifikasi', [LupaKataSandiController::class, 'tampilVerifikasi'])
    ->name('lupa-kata-sandi.verifikasi');
Route::post('/lupa-kata-sandi/verifikasi', [LupaKataSandiController::class, 'verifikasiKode'])
    ->middleware('throttle:10,1')
    ->name('lupa-kata-sandi.verifikasi.simpan');
Route::post('/lupa-kata-sandi/kirim-ulang', [LupaKataSandiController::class, 'kirimUlang'])
    ->middleware('throttle:6,1')
    ->name('lupa-kata-sandi.kirim-ulang');
Route::get('/reset-kata-sandi/{token}', [LupaKataSandiController::class, 'tampilReset'])->name('reset-kata-sandi');
Route::post('/reset-kata-sandi', [LupaKataSandiController::class, 'simpanReset'])
    ->middleware('throttle:6,1')
    ->name('reset-kata-sandi.simpan');
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->middleware('throttle:20,1')
    ->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->middleware('throttle:20,1')
    ->name('google.callback');
Route::post('/keluar', [MasukController::class, 'keluar'])
    ->middleware('auth')
    ->name('keluar');
Route::get('/beranda', BerandaWargaController::class)
    ->middleware(['auth', PastikanAkunAktif::class])
    ->name('beranda');

Route::middleware(['auth', PastikanAkunAktif::class])->group(function () {
    Route::get('/berkas', [BerkasWargaController::class, 'index'])->name('berkas.index');
    Route::post('/berkas', [BerkasWargaController::class, 'simpan'])
        ->middleware('throttle:20,1')
        ->name('berkas.simpan');
    Route::get('/berkas/{dokumenWarga}', [BerkasWargaController::class, 'tampil'])->name('berkas.tampil');
    Route::delete('/berkas/{dokumenWarga}', [BerkasWargaController::class, 'hapus'])->name('berkas.hapus');

    Route::get('/biodata', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('/biodata', [BiodataController::class, 'perbarui'])->name('biodata.perbarui');
    Route::post('/biodata/avatar', [BiodataController::class, 'avatar'])
        ->middleware('throttle:10,1')
        ->name('biodata.avatar');
    Route::put('/biodata/kata-sandi', [BiodataController::class, 'kataSandi'])
        ->middleware('throttle:10,1')
        ->name('biodata.kata-sandi');

    Route::get('/permohonan', [PermohonanWargaController::class, 'index'])->name('permohonan.index');
    Route::match(['get', 'post'], '/permohonan/buat/{layanan}', [PermohonanWargaController::class, 'buat'])->name('permohonan.buat');
    Route::get('/permohonan/{permohonan}/berhasil', [PermohonanWargaController::class, 'berhasil'])->name('permohonan.berhasil');
    Route::get('/permohonan/{permohonan}', [PermohonanWargaController::class, 'tampil'])->name('permohonan.tampil');
    Route::match(['get', 'post'], '/permohonan/{permohonan}/perbaiki', [PermohonanWargaController::class, 'perbaiki'])->name('permohonan.perbaiki');
});

Route::get('/status', fn () => auth()->check() && auth()->user()->hasRole('masyarakat')
    ? redirect()->route('permohonan.index')
    : (auth()->check() ? redirect()->route('beranda') : redirect()->route('login')))
    ->name('status');
