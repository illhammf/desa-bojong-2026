<?php

namespace Database\Seeders;

use App\Enums\JenisDokumenWarga;
use App\Enums\TipePersyaratan;
use App\Models\JenisLayanan;
use App\Models\Persyaratan;
use Illuminate\Database\Seeder;

class PersyaratanSeeder extends Seeder
{
    private const MENUNGGU = 'Persyaratan menunggu konfirmasi Balai Desa Bojong, belum ditetapkan wajib.';

    /**
     * Persyaratan lama yang digantikan revisi pihak desa. Record tetap disimpan
     * agar arsip permohonan lama tidak rusak, tetapi tidak tampil lagi pada
     * formulir baru.
     *
     * @var array<string, array<int, string>>
     */
    private const WARISAN = [
        'MNS' => [
            'KTP',
            'Kartu Keluarga (KK)',
            'Surat Keterangan Belum Menikah',
            'KTP Orang Tua dan Wali',
            'KTP PRIA',
        ],
        'WRS' => [
            'KTP Semua Anak Kandung dan Istri',
            'Keterangan Anggota Keluarga yang Telah Menikah',
        ],
        'AKT' => [
            'KK Orang Tua',
        ],
    ];

    public function run(): void
    {
        foreach ($this->data() as $kode => $daftar) {
            $layanan = JenisLayanan::where('kode', $kode)->first();
            if (! $layanan) {
                continue;
            }

            // Nonaktifkan, jangan hapus: permohonan lama masih merujuk record ini.
            Persyaratan::query()
                ->where('jenis_layanan_id', $layanan->id)
                ->whereIn('nama_persyaratan', self::WARISAN[$kode] ?? [])
                ->update(['aktif' => false, 'updated_at' => now()]);

            $adaBaru = false;

            foreach ($daftar as $urutan => $p) {
                $syarat = Persyaratan::firstOrCreate(
                    ['jenis_layanan_id' => $layanan->id, 'nama_persyaratan' => $p['nama']],
                    [
                        'kelompok' => $p['kelompok'] ?? null,
                        'tipe_persyaratan' => $p['tipe'],
                        'jenis_dokumen_warga' => $p['jenis_dokumen'] ?? null,
                        'tipe_input' => $p['input'],
                        'opsi' => $p['opsi'],
                        'wajib' => $p['wajib'],
                        'keterangan' => $p['ket'],
                        'urutan' => $urutan + 1,
                        'aktif' => true,
                    ]
                );

                if ($syarat->wasRecentlyCreated) {
                    $adaBaru = true;

                    continue;
                }

                // Hanya isi bagian yang masih kosong; perubahan Admin tidak ditimpa.
                $ubah = [];

                if ($syarat->kelompok === null && filled($p['kelompok'] ?? null)) {
                    $ubah['kelompok'] = $p['kelompok'];
                }

                if ($syarat->jenis_dokumen_warga === null && filled($p['jenis_dokumen'] ?? null)) {
                    $ubah['jenis_dokumen_warga'] = $p['jenis_dokumen'];
                }

                if (blank($syarat->keterangan) && filled($p['ket'] ?? null)) {
                    $ubah['keterangan'] = $p['ket'];
                }

                if ($ubah !== []) {
                    $syarat->update($ubah);
                }
            }

            // Saat revisi pertama kali diterapkan, rapikan urutan sesuai daftar.
            // Setelah itu urutan hasil geser Admin dibiarkan agar tidak tertimpa.
            if ($adaBaru) {
                foreach ($daftar as $urutan => $p) {
                    Persyaratan::query()
                        ->where('jenis_layanan_id', $layanan->id)
                        ->where('nama_persyaratan', $p['nama'])
                        ->update(['urutan' => $urutan + 1]);
                }
            }
        }
    }

    private function dok(string $nama, bool $wajib = true, ?string $ket = null, ?string $kelompok = null): array
    {
        return [
            'nama' => $nama, 'kelompok' => $kelompok, 'tipe' => TipePersyaratan::Dokumen->value,
            'jenis_dokumen' => JenisDokumenWarga::dariNama($nama)?->value,
            'input' => 'teks', 'opsi' => null, 'wajib' => $wajib, 'ket' => $ket,
        ];
    }

    private function isi(string $nama, string $input = 'teks', bool $wajib = true, ?string $ket = null, ?array $opsi = null, ?string $kelompok = null): array
    {
        return [
            'nama' => $nama, 'kelompok' => $kelompok, 'tipe' => TipePersyaratan::Isian->value,
            'input' => $input, 'opsi' => $opsi, 'wajib' => $wajib, 'ket' => $ket,
        ];
    }

    /** Sumber: SRS bab 6.4.1, disesuaikan dengan revisi pihak desa. */
    private function data(): array
    {
        $ktp = fn () => $this->dok('KTP');
        $kk = fn () => $this->dok('Kartu Keluarga (KK)');
        $rt = fn () => $this->dok('Surat Pengantar RT');

        return [
            'DOMY' => [
                $ktp(),
                $kk(),
                $rt(),
            ],
            'DOMU' => [$ktp(), $rt()],
            'KK' => [
                $this->isi('Jenis Pengurusan', 'pilihan', true, 'Menentukan persyaratan yang berlaku.', ['Pindah', 'Upgrade']),
                $ktp(),
                $this->dok('Surat Pindah', false, 'Diperlukan untuk pengurusan pindah. Validasi kondisional menyusul.'),
                $this->dok('Buku Nikah'),
            ],
            'KTP' => [$kk(), $this->dok('Ijazah Terakhir'), $rt()],
            'PND' => [$kk(), $ktp(), $rt()],
            'SKTM' => [$this->dok('Dokumen pendukung sesuai alasan pengajuan', false, self::MENUNGGU)],
            'BDN' => [$this->dok('Dokumen pendukung perbedaan nama (misalnya Buku Nikah)', false, self::MENUNGGU)],
            'MNS' => [
                // Setiap pihak punya slot sendiri agar KTP/KK laki-laki dan
                // perempuan sama-sama diminta, tidak bisa diwakilkan satu berkas.
                $this->dok('KTP Calon Mempelai Laki-laki', true, null, 'Calon Mempelai Laki-laki'),
                $this->dok('Kartu Keluarga (KK) Calon Mempelai Laki-laki', true, null, 'Calon Mempelai Laki-laki'),
                $this->dok('KTP Orang Tua Calon Mempelai Laki-laki', false, 'Diperlukan bila orang tua masih hidup; tidak perlu jika sudah meninggal.', 'Calon Mempelai Laki-laki'),
                $this->dok('KTP Calon Mempelai Perempuan', true, null, 'Calon Mempelai Perempuan'),
                $this->dok('Kartu Keluarga (KK) Calon Mempelai Perempuan', true, null, 'Calon Mempelai Perempuan'),
                $this->dok('KTP Orang Tua Calon Mempelai Perempuan', false, 'Diperlukan bila orang tua masih hidup; tidak perlu jika sudah meninggal.', 'Calon Mempelai Perempuan'),
                $this->dok('Surat Pernyataan Belum Menikah dari Amil Setempat', true, 'Diterbitkan oleh amil setempat.', 'Dokumen Pendukung'),
                $this->dok('Sertifikat Kesehatan Kedua Calon', true, null, 'Dokumen Pendukung'),
                $this->dok('Surat Pengantar Nikah dari Pihak Luar Daerah', false, 'Diperlukan sesuai kondisi.', 'Dokumen Pendukung'),
            ],
            'MNB' => [$this->dok('Buku Nikah Kedua Belah Pihak')],
            'WLI' => [
                $this->dok('KTP Wali'),
                $this->dok('KTP Pihak yang Diwalikan'),
                $this->isi('Alasan Perwalian', 'area_teks'),
            ],
            'BMN' => [$ktp(), $kk()],
            'AKT' => [
                $this->dok('Surat Keterangan Lahir'),
                $this->dok('KK yang Telah Diperbarui'),
                $this->dok('Buku Nikah'),
                // Akta memakai KTP orang tua, bukan KK orang tua.
                $this->dok('KTP Orang Tua'),
            ],
            'KLR' => [$kk(), $this->dok('KTP Orang Tua')],
            'KMT' => [
                $this->dok('KTP Almarhum'),
                $this->dok('Surat Pernyataan Kematian'),
                $this->dok('Keterangan Kematian dari Rumah Sakit', false, 'Opsional, sesuai catatan desa.'),
            ],
            'WRS' => [
                $this->dok('KTP Semua Anak Kandung', true, 'Unggah KTP seluruh anak kandung; gabungkan dalam satu PDF bila diperlukan.'),
                $this->dok('Kartu Keluarga (KK) Semua Anak Kandung', true, 'Pastikan seluruh anak kandung tercantum pada KK.'),
                $this->dok('Surat Keterangan Kematian'),
                $this->isi('Tujuan Penggunaan Surat Keterangan Ahli Waris', 'area_teks', true, 'Sebutkan tujuan, misalnya pengurusan bank, tanah, atau warisan. Surat keterangan dibuat di Balai Desa sesuai tujuan.'),
            ],
            'BMR' => [$ktp(), $rt()],
            'KRM' => [$this->dok('Dokumen pendukung sesuai alasan pengajuan', false, self::MENUNGGU)],
            'DOM' => [$ktp(), $kk(), $rt()],
            'SIU' => [
                $ktp(),
                $this->isi('Jenis Usaha'),
                $this->isi('Nama Usaha'),
                $this->isi('Alamat Usaha', 'area_teks'),
                $this->dok('Dokumentasi Tempat Usaha'),
            ],
            'UMM' => [$this->dok('Dokumen pendukung sesuai alasan pengajuan', false, self::MENUNGGU)],
        ];
    }
}
