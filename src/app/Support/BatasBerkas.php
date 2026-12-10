<?php

namespace App\Support;

/**
 * Batas ukuran berkas unggahan warga di seluruh lapisan aplikasi.
 * Nilai ini harus selaras dengan batas PHP (upload_max_filesize/post_max_size)
 * dan nginx (client_max_body_size).
 */
final class BatasBerkas
{
    public const MAKS_KB = 20480; // 20 MB per berkas

    public const MAKS_MB = 20;

    public static function label(): string
    {
        return self::MAKS_MB.' MB';
    }
}
