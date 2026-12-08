<?php

use App\Enums\JenisDokumenWarga;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Persyaratan dokumen yang sudah ada diberi jenis Berkas Saya agar warga
     * dapat memakai ulang KTP/KK tanpa mengunggah ulang.
     */
    public function up(): void
    {
        foreach (DB::table('persyaratan')->where('tipe_persyaratan', 'dokumen')->whereNull('jenis_dokumen_warga')->get() as $baris) {
            $jenis = JenisDokumenWarga::dariNama((string) $baris->nama_persyaratan);

            if ($jenis !== null) {
                DB::table('persyaratan')->where('id', $baris->id)->update(['jenis_dokumen_warga' => $jenis->value]);
            }
        }
    }

    public function down(): void
    {
        // Pemetaan ini membantu pengguna; tidak dihapus saat rollback.
    }
};
