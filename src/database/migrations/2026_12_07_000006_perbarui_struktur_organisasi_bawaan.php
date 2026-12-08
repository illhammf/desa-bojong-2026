<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Bagan lama belum mengenal tingkat dan foto. Isi kunci baru hanya pada baris
     * yang masih memakai susunan bawaan, agar perubahan Administrator tidak tertimpa.
     */
    public function up(): void
    {
        foreach (DB::table('pengaturan_situs')->get() as $baris) {
            $struktur = json_decode((string) $baris->struktur_organisasi, true);

            if (! is_array($struktur) || $struktur === []) {
                continue;
            }

            $bawaan = ['Kepala Desa', 'Sekretariat Desa', 'Seksi Pelayanan', 'Petugas Loket'];
            $jabatan = array_map(fn ($item) => is_array($item) ? ($item['jabatan'] ?? '') : '', $struktur);
            $masihBawaan = $jabatan === $bawaan
                && collect($struktur)->every(fn ($item) => empty($item['foto']) && empty($item['tingkat']));

            if (! $masihBawaan) {
                continue;
            }

            $wakil = [
                'jabatan' => 'Wakil Kepala Desa',
                'nama' => null,
                'tingkat' => 'wakil',
                'ikon' => 'pengguna',
                'foto' => null,
                'deskripsi' => 'Membantu Kepala Desa dalam koordinasi pelayanan, pembinaan, dan penyelenggaraan pemerintahan desa.',
            ];

            array_splice($struktur, 1, 0, [$wakil]);

            foreach ($struktur as $indeks => &$item) {
                $item['tingkat'] = $indeks === 0 ? 'puncak' : ($item['jabatan'] === 'Wakil Kepala Desa' ? 'wakil' : 'unit');
                $item['foto'] = $item['foto'] ?? null;
            }
            unset($item);

            DB::table('pengaturan_situs')->where('id', $baris->id)->update([
                'struktur_organisasi' => json_encode($struktur, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    public function down(): void
    {
        // Perubahan data tidak dibalik agar susunan Administrator tidak hilang.
    }
};
