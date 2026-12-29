<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * Menyediakan jalur lokal untuk berkas unggahan.
 *
 * Unggahan sementara Livewire di Vercel berada di S3, sehingga getRealPath() bukan jalur berkas yang bisa
 * dibuka. Pustaka gambar tetap membutuhkan berkas sungguhan agar orientasi EXIF foto ponsel ikut terbaca.
 */
class BerkasLokal
{
    /**
     * @template T
     *
     * @param  callable(string): T  $aksi
     * @return T
     */
    public static function pakai(UploadedFile $berkas, callable $aksi): mixed
    {
        $jalur = $berkas->getRealPath();

        if (is_string($jalur) && is_file($jalur)) {
            return $aksi($jalur);
        }

        $sementara = tempnam(sys_get_temp_dir(), 'unggahan-');

        if ($sementara === false) {
            throw new RuntimeException('Berkas sementara untuk memproses unggahan tidak dapat dibuat.');
        }

        try {
            file_put_contents($sementara, $berkas->get());

            return $aksi($sementara);
        } finally {
            @unlink($sementara);
        }
    }
}
