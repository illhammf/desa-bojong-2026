<?php

namespace App\Support;

use App\Enums\StatusPermohonan;
use App\Models\Permohonan;
use App\Models\User;

/**
 * Menerjemahkan status permohonan menjadi kalimat yang langsung dimengerti warga: apa yang terjadi, dan apakah ada yang
 * harus dikerjakan. Dipakai di beranda warga, daftar, dan halaman rincian supaya bunyinya selalu sama.
 */
final class KabarPermohonan
{
    /** Nama tahap singkat, berurutan sesuai nilai "tahap". */
    public const TAHAP = ['Dikirim', 'Diperiksa', 'Dibuat', 'Siap'];

    /**
     * "Siap Diambil" adalah status terakhir dan tidak berubah lagi setelah suratnya diambil, jadi hanya disorot selama
     * beberapa hari pertama. Tanpa batas ini, surat lama akan terus menutupi permohonan yang sedang berjalan.
     */
    private const HARI_SOROT_SIAP = 14;

    /** @return array{adegan: string, kelas: string, tahap: int, judul: string, penjelasan: string} */
    public static function untuk(StatusPermohonan $status): array
    {
        return match ($status) {
            StatusPermohonan::Diajukan => [
                'adegan' => 'kirim', 'kelas' => 'diajukan', 'tahap' => 1,
                'judul' => 'Permohonan Anda sudah diterima',
                'penjelasan' => 'Menunggu diperiksa petugas. Belum ada yang perlu Anda lakukan.',
            ],
            StatusPermohonan::DalamPemeriksaan => [
                'adegan' => 'periksa', 'kelas' => 'diperiksa', 'tahap' => 2,
                'judul' => 'Petugas sedang memeriksa berkas Anda',
                'penjelasan' => 'Bila ada yang kurang, catatan petugas akan muncul di sini.',
            ],
            StatusPermohonan::PerluPerbaikan => [
                'adegan' => 'perbaiki', 'kelas' => 'perbaikan', 'tahap' => 2,
                'judul' => 'Ada yang perlu Anda perbaiki',
                'penjelasan' => 'Permohonan dilanjutkan setelah bagian ini Anda perbaiki.',
            ],
            StatusPermohonan::Diproses => [
                'adegan' => 'proses', 'kelas' => 'diproses', 'tahap' => 3,
                'judul' => 'Surat Anda sedang dibuat',
                'penjelasan' => 'Data Anda sudah sesuai. Surat sedang disiapkan di Balai Desa.',
            ],
            StatusPermohonan::SiapDiambil => [
                'adegan' => 'siap', 'kelas' => 'siap', 'tahap' => 4,
                'judul' => 'Surat Anda sudah bisa diambil',
                'penjelasan' => 'Datang ke Balai Desa pada jam layanan dan bawa dokumen asli.',
            ],
        };
    }

    /** Permohonan yang paling penting dilihat warga lebih dulu, atau null bila tidak ada yang berjalan. */
    public static function sorotan(User $warga): ?Permohonan
    {
        $batas = now()->subDays(self::HARI_SOROT_SIAP);

        return Permohonan::milik($warga)
            ->with('layanan')
            ->where(fn ($q) => $q
                ->where('status', '!=', StatusPermohonan::SiapDiambil->value)
                ->orWhere('updated_at', '>=', $batas))
            ->orderByRaw('case status when ? then 0 when ? then 1 else 2 end', [
                StatusPermohonan::PerluPerbaikan->value,
                StatusPermohonan::SiapDiambil->value,
            ])
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id')
            ->first();
    }
}
