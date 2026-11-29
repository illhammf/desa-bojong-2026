<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use Illuminate\Database\Seeder;

class JenisLayananSeeder extends Seeder
{
    /**
     * 20 layanan administrasi Balai Desa Bojong (SRS 6.4.1): [kode, nama, kategori awal].
     * Kategori mengikuti empat kelompok pada halaman publik desain; Admin dapat mengubahnya lewat Filament.
     * firstOrCreate: perubahan yang dibuat Admin lewat Filament tidak tertimpa.
     */
    public const DAFTAR = [
        ['DOMY', 'Surat Keterangan Domisili Yayasan', 'Kependudukan & Domisili'],
        ['DOMU', 'Surat Keterangan Domisili Usaha', 'Keterangan Usaha & Ekonomi'],
        ['KK',   'Surat Pembuatan KK', 'Kependudukan & Domisili'],
        ['KTP',  'Surat Pembuatan KTP', 'Kependudukan & Domisili'],
        ['PND',  'Surat Keterangan Pindah', 'Kependudukan & Domisili'],
        ['SKTM', 'Surat Keterangan Tidak Mampu', 'Keterangan Umum'],
        ['BDN',  'Surat Keterangan Beda Nama KTP/KK', 'Kependudukan & Domisili'],
        ['MNS',  'Surat Keterangan Menikah Secara Negeri', 'Keluarga & Catatan Sipil'],
        ['MNB',  'Surat Keterangan Menikah (Buku Nikah)', 'Keluarga & Catatan Sipil'],
        ['WLI',  'Surat Keterangan Wali Nikah', 'Keluarga & Catatan Sipil'],
        ['BMN',  'Surat Keterangan Belum Pernah Menikah', 'Keterangan Umum'],
        ['AKT',  'Surat Pembuatan Akte Kelahiran', 'Keluarga & Catatan Sipil'],
        ['KLR',  'Surat Keterangan Kelahiran', 'Keluarga & Catatan Sipil'],
        ['KMT',  'Surat Keterangan Kematian', 'Keluarga & Catatan Sipil'],
        ['WRS',  'Surat Keterangan Ahli Waris', 'Keluarga & Catatan Sipil'],
        ['BMR',  'Surat Keterangan Belum Memiliki Rumah', 'Keterangan Umum'],
        ['KRM',  'Surat Keterangan Ijin Keramaian', 'Keterangan Umum'],
        ['DOM',  'Surat Keterangan Domisili', 'Kependudukan & Domisili'],
        ['SIU',  'Surat Ijin Usaha', 'Keterangan Usaha & Ekonomi'],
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
