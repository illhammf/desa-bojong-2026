<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use Illuminate\Database\Seeder;

class JenisLayananSeeder extends Seeder
{
    /**
     * 20 layanan administrasi Balai Desa Bojong (SRS 6.4.1): [kode, nama, kategori awal].
     * Kategori mengikuti revisi pihak desa: KK/KTP masuk Keluarga, domisili
     * (termasuk domisili yayasan) masuk Domisili, dan layanan usaha memakai
     * nama Surat Keterangan Usaha.
     * firstOrCreate: perubahan yang dibuat Admin lewat Filament tidak tertimpa.
     */
    public const DAFTAR = [
        ['DOMY', 'Surat Keterangan Domisili Yayasan', 'Domisili'],
        ['DOMU', 'Surat Keterangan Domisili Usaha', 'Usaha & Ekonomi'],
        ['KK',   'Surat Pembuatan KK', 'Keluarga'],
        ['KTP',  'Surat Pembuatan KTP', 'Keluarga'],
        ['PND',  'Surat Keterangan Pindah', 'Kependudukan'],
        ['SKTM', 'Surat Keterangan Tidak Mampu', 'Keterangan Umum'],
        ['BDN',  'Surat Keterangan Beda Nama KTP/KK', 'Kependudukan'],
        ['MNS',  'Surat Keterangan Menikah Secara Negeri', 'Keluarga'],
        ['MNB',  'Surat Keterangan Menikah (Buku Nikah)', 'Keluarga'],
        ['WLI',  'Surat Keterangan Wali Nikah', 'Keluarga'],
        ['BMN',  'Surat Keterangan Belum Pernah Menikah', 'Keluarga'],
        ['AKT',  'Surat Pembuatan Akta Kelahiran', 'Keluarga'],
        ['KLR',  'Surat Keterangan Kelahiran', 'Keluarga'],
        ['KMT',  'Surat Keterangan Kematian', 'Keluarga'],
        ['WRS',  'Surat Keterangan Ahli Waris', 'Keluarga'],
        ['BMR',  'Surat Keterangan Belum Memiliki Rumah', 'Keterangan Umum'],
        ['KRM',  'Surat Keterangan Ijin Keramaian', 'Keterangan Umum'],
        ['DOM',  'Surat Keterangan Domisili', 'Domisili'],
        ['SIU',  'Surat Keterangan Usaha', 'Usaha & Ekonomi'],
        ['UMM',  'Surat Keterangan Umum', 'Keterangan Umum'],
    ];

    public function run(): void
    {
        foreach (self::DAFTAR as [$kode, $nama, $kategori]) {
            JenisLayanan::firstOrCreate(
                ['kode' => $kode],
                [
                    'nama_layanan' => $nama,
                    'kategori' => $kategori,
                    'deskripsi' => "Permohonan {$nama} di Balai Desa Bojong.",
                    'estimasi_waktu' => null,
                    'aktif' => true,
                ]
            );

            // Basis data lama: isi hanya kategori yang masih kosong, perubahan Admin tidak ditimpa.
            // Memakai query builder agar tidak memicu pencatatan log (ini data awal, bukan tindakan pengguna).
            JenisLayanan::query()->where('kode', $kode)->whereNull('kategori')->update(['kategori' => $kategori]);
        }
    }
}
