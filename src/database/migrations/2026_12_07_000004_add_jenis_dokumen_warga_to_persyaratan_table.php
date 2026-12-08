<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persyaratan', function (Blueprint $table) {
            $table->string('jenis_dokumen_warga', 30)->nullable()->after('tipe_persyaratan');
        });
    }

    public function down(): void
    {
        Schema::table('persyaratan', function (Blueprint $table) {
            $table->dropColumn('jenis_dokumen_warga');
        });
    }
};
