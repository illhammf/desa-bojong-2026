<?php

/*
 * Kode aplikasi memakai paket-paket ini secara langsung (trait, model, plugin). Paket yang hanya terpasang sebagai
 * dependensi paket lain ikut hilang bila paket induknya dicabut (terbukti: mencabut filament-logger ikut menghapus
 * spatie/laravel-activitylog dan mematikan seluruh aplikasi).
 */
it('paket yang dipakai langsung oleh kode terdaftar sebagai dependensi langsung', function (string $paket) {
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);

    expect($composer['require'])->toHaveKey($paket);
})->with([
    'laravel/framework',
    'filament/filament',
    'spatie/laravel-permission',
    'spatie/laravel-activitylog',
    'bezhansalleh/filament-shield',
]);
