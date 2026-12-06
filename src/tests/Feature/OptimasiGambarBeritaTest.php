<?php

use App\Support\OptimasiGambarBerita;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('mengubah gambar unggahan menjadi WebP dengan lebar maksimal 1600 piksel', function () {
    Storage::fake('public');

    $berkas = UploadedFile::fake()->image('kabar.jpg', 2400, 1350);
    $jalur = OptimasiGambarBerita::simpan($berkas);

    expect($jalur)
        ->toStartWith('berita/')
        ->toEndWith('.webp');

    Storage::disk('public')->assertExists($jalur);

    [$lebar, $tinggi] = getimagesize(Storage::disk('public')->path($jalur));

    expect($lebar)->toBeLessThanOrEqual(OptimasiGambarBerita::LEBAR_MAKSIMAL)
        ->and($tinggi)->toBeLessThanOrEqual(OptimasiGambarBerita::LEBAR_MAKSIMAL)
        ->and($lebar)->toBe(1600);

    $kartu = OptimasiGambarBerita::jalurKartu($jalur);

    Storage::disk('public')->assertExists($kartu);

    [$lebarKartu, $tinggiKartu] = getimagesize(Storage::disk('public')->path($kartu));

    expect($lebarKartu)->toBe(OptimasiGambarBerita::LEBAR_KARTU)
        ->and($tinggiKartu)->toBe(405);
});

it('tidak memperbesar gambar yang sudah kecil', function () {
    Storage::fake('public');

    $berkas = UploadedFile::fake()->image('kecil.png', 640, 360);
    $jalur = OptimasiGambarBerita::simpan($berkas);

    [$lebar, $tinggi] = getimagesize(Storage::disk('public')->path($jalur));

    expect($lebar)->toBe(640)
        ->and($tinggi)->toBe(360);

    Storage::disk('public')->assertExists(OptimasiGambarBerita::jalurKartu($jalur));
});
