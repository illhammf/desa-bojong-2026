<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_warga', function (Blueprint $table) {
            // Sidik jari isi berkas mencegah dokumen yang sama tersimpan dua kali.
            $table->string('hash_berkas', 64)->nullable()->after('ukuran_file');
            $table->unique(['user_id', 'hash_berkas']);
        });
    }

    public function down(): void
    {
        Schema::table('dokumen_warga', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'hash_berkas']);
            $table->dropColumn('hash_berkas');
        });
    }
};
