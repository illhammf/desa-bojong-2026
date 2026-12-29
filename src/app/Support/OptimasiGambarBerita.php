<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;
use Throwable;

/**
 * Menyimpan gambar berita sebagai WebP berukuran wajar.
 *
 * Gambar dari kamera ponsel sering 4–8 MB dan 4000 px lebih. Menyimpannya apa
 * adanya membuat halaman lambat dan storage cepat penuh, jadi gambar diperkecil
 * ke maksimal 1600 px (sisi terpanjang, lanskap maupun potret) sambil mempertahankan rasio dan transparansi. Versi kartu
 * 720 px ikut dibuat agar halaman beranda tidak perlu mengunduh gambar penuh.
 */
class OptimasiGambarBerita
{
    public const LEBAR_MAKSIMAL = 1600;

    public const LEBAR_KARTU = 720;

    public const KUALITAS = 82;

    public const KUALITAS_KARTU = 78;

    public static function simpan(UploadedFile $berkas): string
    {
        $tujuan = 'berita/'.Str::uuid().'.webp';

        try {
            $gambar = BerkasLokal::pakai($berkas, fn (string $jalur) => Image::make($jalur)->orientate());

            // Dibatasi di kedua sisi agar foto potret tidak menjadi jauh lebih besar daripada foto lanskap.
            $gambar->resize(self::LEBAR_MAKSIMAL, self::LEBAR_MAKSIMAL, function ($batas): void {
                $batas->aspectRatio();
                $batas->upsize();
            });

            Storage::disk('public')->put(
                $tujuan,
                (string) $gambar->encode('webp', self::KUALITAS),
            );

            // Thumbnail tidak boleh menggagalkan unggahan utama. Bila konversi
            // kartu bermasalah, halaman tetap memakai gambar ukuran penuh.
            try {
                $gambar->resize(self::LEBAR_KARTU, null, function ($batas): void {
                    $batas->aspectRatio();
                    $batas->upsize();
                });

                Storage::disk('public')->put(
                    self::jalurKartu($tujuan),
                    (string) $gambar->encode('webp', self::KUALITAS_KARTU),
                );
            } catch (Throwable $galat) {
                report($galat);
            }

            return $tujuan;
        } catch (Throwable $galat) {
            report($galat);

            // Jangan gagalkan unggahan hanya karena konversi gambar bermasalah;
            // simpan berkas asli agar petugas tetap bisa menerbitkan berita.
            return $berkas->storePublicly('berita', 'public');
        }
    }

    /** Jalur thumbnail untuk gambar utama, misalnya berita/abc.webp -> berita/abc-kartu.webp. */
    public static function jalurKartu(string $jalur): string
    {
        return preg_replace('/\.webp$/i', '-kartu.webp', $jalur) ?: $jalur;
    }
}
