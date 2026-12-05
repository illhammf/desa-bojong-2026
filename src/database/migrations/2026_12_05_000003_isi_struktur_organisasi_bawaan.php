<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Baris pengaturan yang sudah ada sebelum kolom struktur ditambahkan tetap mendapat
     * bagan awal, tanpa menimpa susunan yang sudah diubah administrator.
     */
    public function up(): void
    {
        $struktur = [
            ['jabatan' => 'Kepala Desa', 'nama' => null, 'ikon' => 'pengguna', 'deskripsi' => 'Penanggung jawab kebijakan, pelayanan, dan keterbukaan informasi desa.'],
            ['jabatan' => 'Sekretariat Desa', 'nama' => null, 'ikon' => 'dokumen', 'deskripsi' => 'Mengoordinasikan administrasi, data kependudukan, dan keuangan desa.'],
            ['jabatan' => 'Seksi Pelayanan', 'nama' => null, 'ikon' => 'perisai', 'deskripsi' => 'Memeriksa kelengkapan permohonan dan menyiapkan surat resmi.'],
            ['jabatan' => 'Petugas Loket', 'nama' => null, 'ikon' => 'bantuan', 'deskripsi' => 'Mendampingi warga, menerima berkas, dan menyerahkan surat siap diambil.'],
        ];

        DB::table('pengaturan_situs')
            ->whereNull('struktur_organisasi')
            ->update(['struktur_organisasi' => json_encode($struktur)]);
    }

    public function down(): void
    {
        // Data isian administrator tidak dihapus saat rollback.
    }
};
