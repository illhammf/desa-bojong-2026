<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persyaratan', function (Blueprint $table) {
            // Kelompok/pihak membuat persyaratan berpasangan (misalnya calon
            // mempelai laki-laki dan perempuan) tampil jelas dan tidak tertukar.
            $table->string('kelompok', 80)->nullable()->after('nama_persyaratan');
        });
    }

    public function down(): void
    {
        Schema::table('persyaratan', function (Blueprint $table) {
            $table->dropColumn('kelompok');
        });
    }
};
