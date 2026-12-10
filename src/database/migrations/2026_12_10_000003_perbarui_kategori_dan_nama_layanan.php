<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Penyesuaian kategori mengikuti revisi pihak desa:
     * - pembuatan KK dan KTP masuk kelompok Keluarga;
     * - domisili (termasuk domisili yayasan) memakai kelompok Domisili;
     * - surat usaha tegas bernama Surat Keterangan Usaha, bukan surat izin.
     * Perubahan ini hanya dijalankan sekali agar pengaturan Admin setelahnya
     * tidak tertimpa ketika seeder dijalankan ulang.
     */
    public function up(): void
    {
        $kategori = [
            'KK' => 'Keluarga',
            'KTP' => 'Keluarga',
            'MNS' => 'Keluarga',
            'MNB' => 'Keluarga',
            'WLI' => 'Keluarga',
            'BMN' => 'Keluarga',
            'AKT' => 'Keluarga',
            'KLR' => 'Keluarga',
            'KMT' => 'Keluarga',
            'WRS' => 'Keluarga',
            'DOM' => 'Domisili',
            'DOMY' => 'Domisili',
            'PND' => 'Kependudukan',
            'BDN' => 'Kependudukan',
            'SKTM' => 'Keterangan Umum',
            'BMR' => 'Keterangan Umum',
            'KRM' => 'Keterangan Umum',
            'UMM' => 'Keterangan Umum',
            'DOMU' => 'Usaha & Ekonomi',
            'SIU' => 'Usaha & Ekonomi',
        ];

        foreach ($kategori as $kode => $nama) {
            DB::table('jenis_layanan')->where('kode', $kode)->update(['kategori' => $nama]);
        }

        DB::table('jenis_layanan')
            ->where('kode', 'SIU')
            ->whereIn('nama_layanan', ['Surat Ijin Usaha', 'Surat Izin Usaha'])
            ->update(['nama_layanan' => 'Surat Keterangan Usaha']);
    }

    public function down(): void
    {
        // Perubahan nama dan kategori adalah keputusan bisnis; tidak dikembalikan
        // otomatis agar perubahan Admin setelah migrasi tidak hilang.
    }
};
