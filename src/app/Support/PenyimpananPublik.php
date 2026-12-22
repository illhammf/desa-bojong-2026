<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Pembungkus aman untuk disk publik.
 *
 * Di produksi disk publik memakai S3 dengan throw => true. Kegagalan membaca
 * URL, memeriksa keberadaan, atau menghapus berkas tidak boleh membuat halaman
 * publik maupun panel pengelola gagal dimuat.
 */
class PenyimpananPublik
{
    public static function url(?string $jalur): ?string
    {
        if (blank($jalur)) {
            return null;
        }

        try {
            return Storage::disk('public')->url($jalur);
        } catch (Throwable) {
            return null;
        }
    }

    public static function ada(?string $jalur): bool
    {
        if (blank($jalur)) {
            return false;
        }

        try {
            return Storage::disk('public')->exists($jalur);
        } catch (Throwable) {
            return false;
        }
    }

    /** @param string|list<string|null>|null $jalur */
    public static function hapus(string|array|null $jalur): void
    {
        $daftar = collect(is_array($jalur) ? $jalur : [$jalur])
            ->filter(fn ($item): bool => is_string($item) && trim($item) !== '')
            ->values()
            ->all();

        if ($daftar === []) {
            return;
        }

        try {
            Storage::disk('public')->delete($daftar);
        } catch (Throwable $galat) {
            report($galat);
        }
    }
}
