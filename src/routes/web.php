<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Illuminate\Support\Facades\Response;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/
Route::get('/', [\App\Http\Controllers\Publik\BerandaPublikController::class, 'tampilkan'])->name('beranda.publik');
Route::get('/profil', \App\Http\Controllers\Publik\ProfilDesaController::class)->name('profil');
Route::get('/layanan', [\App\Http\Controllers\Publik\JenisLayananController::class, 'daftar'])->name('layanan.daftar');
Route::get('/layanan/{slug}', [\App\Http\Controllers\Publik\JenisLayananController::class, 'detail'])->name('layanan.detail');
Route::get('/berita', [\App\Http\Controllers\Publik\BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [\App\Http\Controllers\Publik\BeritaPublikController::class, 'tampil'])->name('berita.tampil');

// Akses dokumen privat: pemilik permohonan atau petugas (PRD 7.16)
\Illuminate\Support\Facades\Route::get('/dokumen/{dokumen}', [\App\Http\Controllers\DokumenController::class, 'tampil'])
    ->middleware(['auth', \App\Http\Middleware\PastikanAkunAktif::class])
    ->name('dokumen.tampil');

// Halaman publik masyarakat, irisan 1: masuk, daftar, keluar, dan beranda warga (sementara).
// Nama rute 'login' dipakai middleware auth dan PastikanAkunAktif untuk mengarahkan pengunjung.
\Illuminate\Support\Facades\Route::get('/masuk', [\App\Http\Controllers\Publik\MasukController::class, 'tampil'])->name('login');
\Illuminate\Support\Facades\Route::post('/masuk', [\App\Http\Controllers\Publik\MasukController::class, 'proses'])
    ->middleware('throttle:30,1')
    ->name('masuk.proses');
\Illuminate\Support\Facades\Route::redirect('/login', '/masuk');
\Illuminate\Support\Facades\Route::get('/daftar', [\App\Http\Controllers\Publik\DaftarController::class, 'tampil'])->name('daftar');
\Illuminate\Support\Facades\Route::post('/daftar', [\App\Http\Controllers\Publik\DaftarController::class, 'proses'])
    ->middleware('throttle:10,1')
    ->name('daftar.proses');
\Illuminate\Support\Facades\Route::post('/keluar', [\App\Http\Controllers\Publik\MasukController::class, 'keluar'])
    ->middleware('auth')
    ->name('keluar');
\Illuminate\Support\Facades\Route::get('/beranda', \App\Http\Controllers\Publik\BerandaWargaController::class)
    ->middleware(['auth', \App\Http\Middleware\PastikanAkunAktif::class])
    ->name('beranda');

Route::middleware(['auth', \App\Http\Middleware\PastikanAkunAktif::class])->group(function () {
    Route::get('/permohonan', [\App\Http\Controllers\Publik\PermohonanWargaController::class, 'index'])->name('permohonan.index');
    Route::match(['get', 'post'], '/permohonan/buat/{layanan}', [\App\Http\Controllers\Publik\PermohonanWargaController::class, 'buat'])->name('permohonan.buat');
    Route::get('/permohonan/{permohonan}/berhasil', [\App\Http\Controllers\Publik\PermohonanWargaController::class, 'berhasil'])->name('permohonan.berhasil');
    Route::get('/permohonan/{permohonan}', [\App\Http\Controllers\Publik\PermohonanWargaController::class, 'tampil'])->name('permohonan.tampil');
    Route::match(['get', 'post'], '/permohonan/{permohonan}/perbaiki', [\App\Http\Controllers\Publik\PermohonanWargaController::class, 'perbaiki'])->name('permohonan.perbaiki');
});

Route::get('/status', fn () => auth()->check() && auth()->user()->hasRole('masyarakat')
    ? redirect()->route('permohonan.index')
    : (auth()->check() ? redirect()->route('beranda') : redirect()->route('login')))
    ->name('status');
