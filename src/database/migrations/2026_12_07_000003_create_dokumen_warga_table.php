<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis_dokumen', 30);
            $table->string('label', 120)->nullable();
            $table->string('nomor_dokumen', 100)->nullable();
            $table->string('nama_file', 255);
            $table->string('lokasi_file', 255);
            $table->string('tipe_file', 50);
            $table->unsignedInteger('ukuran_file');
            $table->date('tanggal_berakhir')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'jenis_dokumen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_warga');
    }
};
