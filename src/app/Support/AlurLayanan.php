<?php

namespace App\Support;

/**
 * Langkah pengajuan untuk bagian "Cara Mengajukan Permohonan" di beranda.
 *
 * Judul dan deskripsi berasal dari Pengaturan Situs dan jumlahnya bebas (1 sampai 6), sehingga gambar dan pelaku tiap
 * langkah ditebak dari kata kuncinya. Bila tidak ada yang cocok, gambar mengikuti urutan dan pelaku tidak ditulis.
 */
final class AlurLayanan
{
    /** Urutan pemeriksaan penting: "Pantau & Ambil Fisik" harus terbaca sebagai pengambilan, bukan pemantauan. */
    private const KATA_KUNCI = [
        'siap' => ['ambil', 'selesai'],
        'periksa' => ['periksa', 'verifikasi', 'tinjau'],
        'proses' => ['proses', 'cetak', 'tanda tangan', 'ditandatangani'],
        'isi' => ['isi ', 'formulir', 'unggah', 'lengkapi', 'syarat', 'berkas'],
        'kirim' => ['kirim', 'ajukan'],
        'pilih' => ['pilih', 'cari', 'tentukan'],
    ];

    private const PELAKU = [
        'pilih' => ['ikon' => 'ponsel', 'teks' => 'Anda, dari HP'],
        'isi' => ['ikon' => 'ponsel', 'teks' => 'Anda, dari HP'],
        'kirim' => ['ikon' => 'ponsel', 'teks' => 'Anda, dari HP'],
        'periksa' => ['ikon' => 'perisai', 'teks' => 'Petugas desa'],
        'proses' => ['ikon' => 'perisai', 'teks' => 'Petugas desa'],
        'siap' => ['ikon' => 'lokasi', 'teks' => 'Anda, di Balai Desa'],
    ];

    private const URUTAN = [
        1 => ['pilih'],
        2 => ['pilih', 'siap'],
        3 => ['pilih', 'periksa', 'siap'],
        4 => ['pilih', 'isi', 'periksa', 'siap'],
        5 => ['pilih', 'isi', 'periksa', 'proses', 'siap'],
        6 => ['pilih', 'isi', 'kirim', 'periksa', 'proses', 'siap'],
    ];

    private const BAWAAN = [
        ['judul' => 'Pilih Layanan', 'deskripsi' => 'Cari surat yang Anda butuhkan, lalu baca persyaratannya.'],
        ['judul' => 'Isi Formulir dan Unggah Berkas', 'deskripsi' => 'Lengkapi isian dan foto dokumen langsung dari HP.'],
        ['judul' => 'Tunggu Pemeriksaan Petugas', 'deskripsi' => 'Petugas memeriksa data dan berkas Anda. Statusnya dapat dipantau kapan saja.'],
        ['judul' => 'Ambil Surat di Balai Desa', 'deskripsi' => 'Setelah siap, ambil surat bertanda tangan basah dan berstempel desa.'],
    ];

    /** @return list<array{judul: string, deskripsi: string, adegan: string, pelaku: array{ikon: string, teks: string}|null}> */
    public static function langkah(mixed $tersimpan): array
    {
        $langkah = collect(is_array($tersimpan) ? $tersimpan : [])
            ->filter(fn ($item): bool => is_array($item) && trim((string) ($item['judul'] ?? '')) !== '')
            ->values()
            ->take(6);

        if ($langkah->isEmpty()) {
            $langkah = collect(self::BAWAAN);
        }

        $urutan = self::URUTAN[$langkah->count()];

        return $langkah->map(function (array $item, int $indeks) use ($urutan): array {
            $adegan = self::tebakAdegan((string) $item['judul']);

            return [
                'judul' => trim((string) $item['judul']),
                'deskripsi' => trim((string) ($item['deskripsi'] ?? '')),
                'adegan' => $adegan ?? $urutan[$indeks],
                'pelaku' => $adegan === null ? null : self::PELAKU[$adegan],
            ];
        })->all();
    }

    /** Jumlah langkah dalam kata, misalnya "Empat". */
    public static function sebutan(int $jumlah): string
    {
        return ['Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam'][$jumlah - 1] ?? (string) $jumlah;
    }

    private static function tebakAdegan(string $judul): ?string
    {
        $judul = mb_strtolower($judul).' ';

        foreach (self::KATA_KUNCI as $adegan => $kata) {
            if (str($judul)->contains($kata)) {
                return $adegan;
            }
        }

        return null;
    }
}
