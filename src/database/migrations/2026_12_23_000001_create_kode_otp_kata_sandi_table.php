<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_otp_kata_sandi', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('kode_hash');
            $table->timestamp('kedaluwarsa_pada');
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->timestamp('dipakai_pada')->nullable();
            $table->string('ip_permintaan', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_otp_kata_sandi');
    }
};
