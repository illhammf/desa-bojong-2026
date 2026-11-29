<?php

/*
 * src/.env.example hanya acuan (src/.env dibuat php/docker-entrypoint.sh), tetapi harus konsisten dengan proyek:
 * berbahasa Indonesia (NFR-11), zona waktu WIB, dan tanpa sisa nama boilerplate.
 */
it('.env.example berbahasa Indonesia dan tanpa sisa nama boilerplate', function () {
    $isi = file_get_contents(base_path('.env.example'));

    expect($isi)
        ->toContain('APP_LOCALE=id')
        ->toContain('APP_FAKER_LOCALE=id_ID')
        ->toContain('APP_TIMEZONE=Asia/Jakarta')
        ->toContain('APP_NAME="desa-bojong"')
        ->not->toContain('illhammf')
        ->not->toContain('djambred');
});

it('.env.example tidak berisi kunci aplikasi', function () {
    expect(file_get_contents(base_path('.env.example')))->toContain("APP_KEY=\n");
});
