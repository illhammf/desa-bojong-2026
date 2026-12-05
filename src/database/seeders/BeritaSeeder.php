<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    /**
     * Kabar awal agar halaman berita tidak kosong. firstOrCreate: perubahan Admin tidak tertimpa.
     */
    public function run(): void
    {
        $daftar = [
            [
                'judul' => 'Pelayanan Administrasi Desa Bojong Kini Bisa Diajukan Secara Daring',
                'kategori' => 'Pengumuman',
                'penulis' => 'Admin Desa',
                'unggulan' => true,
                'tanggal_terbit' => now()->subDays(2)->toDateString(),
                'ringkasan' => 'Warga tidak perlu lagi mengantre untuk menyerahkan berkas awal. Permohonan dapat dimulai dari rumah, lalu dipantau sampai surat siap diambil di balai desa.',
                'isi' => "Pemerintah Desa Bojong menghadirkan portal pelayanan administrasi yang dapat diakses kapan saja. Warga dapat melihat persyaratan, mengisi formulir, dan mengunggah dokumen melalui satu halaman yang sama.\n\nSeluruh permohonan tetap diverifikasi oleh petugas. Surat resmi diberikan dalam bentuk fisik dengan tanda tangan basah dan stempel desa, sehingga warga hanya perlu datang untuk pengambilan setelah status permohonan dinyatakan siap.",
            ],
            [
                'judul' => 'Jadwal Layanan Balai Desa Bojong pada Bulan Desember',
                'kategori' => 'Pelayanan',
                'penulis' => 'Sekretariat Desa',
                'unggulan' => false,
                'tanggal_terbit' => now()->subDays(5)->toDateString(),
                'ringkasan' => 'Layanan tatap muka tetap dibuka pada hari kerja. Pengajuan daring dapat dilakukan kapan saja, termasuk di luar jam layanan kantor.',
                'isi' => "Balai Desa Bojong melayani warga pada Senin sampai Kamis pukul 08.00 sampai 15.00 WIB. Pada hari Jumat, layanan dibuka pukul 08.00 sampai 11.30 WIB dan dilanjutkan pukul 13.00 sampai 15.00 WIB.\n\nSabtu, Minggu, dan hari libur nasional kantor desa tutup. Warga tetap dapat memulai pengajuan melalui portal dan akan mendapat pembaruan status setelah petugas memeriksa berkas pada hari kerja berikutnya.",
            ],
            [
                'judul' => 'Panduan Mengurus Surat Keterangan Domisili untuk Warga Baru',
                'kategori' => 'Panduan',
                'penulis' => 'Petugas Loket',
                'unggulan' => false,
                'tanggal_terbit' => now()->subDays(9)->toDateString(),
                'ringkasan' => 'Siapkan KTP, KK, dan keterangan alamat sebelum mengajukan. Persyaratan yang lengkap membuat proses verifikasi lebih cepat.',
                'isi' => "Surat Keterangan Domisili diperlukan untuk berbagai keperluan administrasi, termasuk pendaftaran sekolah, pembukaan rekening, dan pengurusan dokumen kependudukan. Sebelum mengajukan, pastikan KTP dan Kartu Keluarga sudah sesuai dengan alamat yang digunakan.\n\nUnggah dokumen dalam format yang jelas dan mudah dibaca. Jika petugas menemukan data yang belum sesuai, permohonan dapat dikembalikan dengan catatan perbaikan. Warga dapat memperbaiki berkas melalui halaman status tanpa perlu membuat permohonan baru.",
            ],
            [
                'judul' => 'Desa Bojong Perkuat Pendampingan Warga di Setiap Loket Pelayanan',
                'kategori' => 'Kegiatan',
                'penulis' => 'Admin Desa',
                'unggulan' => false,
                'tanggal_terbit' => now()->subDays(14)->toDateString(),
                'ringkasan' => 'Petugas loket membantu warga yang belum terbiasa menggunakan layanan daring, mulai dari pendaftaran akun sampai pengecekan status permohonan.',
                'isi' => "Pemerintah Desa Bojong menempatkan petugas pendamping di loket pelayanan untuk membantu warga yang membutuhkan arahan. Pendampingan mencakup pembuatan akun, pemilihan layanan, dan pengecekan kelengkapan dokumen.\n\nWarga yang datang langsung tetap dilayani dengan tertib. Untuk pengambilan surat, mohon membawa dokumen asli sesuai persyaratan agar verifikasi akhir dapat diselesaikan di tempat.",
            ],
        ];

        foreach ($daftar as $item) {
            Berita::firstOrCreate(
                ['slug' => Str::slug($item['judul'])],
                $item + ['status' => 'terbit']
            );
        }
    }
}
