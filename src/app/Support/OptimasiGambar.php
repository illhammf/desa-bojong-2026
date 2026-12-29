<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;
use Throwable;

/**
 * Menyimpan gambar unggahan sebagai WebP berukuran wajar. Dipakai foto layanan
 * dan foto profil agar unggahan kamera ponsel tidak memenuhi penyimpanan.
 */
class OptimasiGambar
{
    public static function simpan(UploadedFile $berkas, string $direktori, int $lebarMaksimal = 1600, int $kualitas = 82): string
    {
        $direktori = trim($direktori, '/');
        $tujuan = $direktori.'/'.Str::uuid().'.webp';

        try {
            $gambar = BerkasLokal::pakai($berkas, fn (string $jalur) => Image::make($jalur)->orientate());

            if ($gambar->width() > $lebarMaksimal) {
                $gambar->resize($lebarMaksimal, null, function ($batas): void {
                    $batas->aspectRatio();
                    $batas->upsize();
                });
            }

            Storage::disk('public')->put($tujuan, (string) $gambar->encode('webp', $kualitas));

            return $tujuan;
        } catch (Throwable $galat) {
            report($galat);

            // Tetap simpan berkas asli bila konversi gagal.
            return $berkas->storePublicly($direktori, 'public');
        }
    }

    public static function simpanPersegi(UploadedFile $berkas, string $direktori, int $sisi = 600, int $kualitas = 84): string
    {
        $direktori = trim($direktori, '/');
        $tujuan = $direktori.'/'.Str::uuid().'.webp';

        try {
            $gambar = BerkasLokal::pakai($berkas, fn (string $jalur) => Image::make($jalur)->orientate());
            $gambar->fit($sisi, $sisi, function ($batas): void {
                $batas->upsize();
            });

            Storage::disk('public')->put($tujuan, (string) $gambar->encode('webp', $kualitas));

            return $tujuan;
        } catch (Throwable $galat) {
            report($galat);

            return $berkas->storePublicly($direktori, 'public');
        }
    }
}
