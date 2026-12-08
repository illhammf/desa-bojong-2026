<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->string('favicon')->nullable()->after('logo');
            $table->text('google_maps_embed')->nullable()->after('jam_layanan');
            $table->text('google_maps_url')->nullable()->after('google_maps_embed');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_situs', function (Blueprint $table) {
            $table->dropColumn(['favicon', 'google_maps_embed', 'google_maps_url']);
        });
    }
};
