<?php

namespace App\Support;

/**
 * Menyusun data `struktur_organisasi` menjadi susunan bagan organisasi desa.
 *
 * Data lama tetap dibaca apa adanya: kartu dicocokkan ke posisi baku berdasarkan
 * nama jabatan (termasuk sebutan lama seperti "Sekretariat Desa" atau "Petugas
 * Loket"). Posisi inti yang belum diisi tetap tampil dengan judulnya saja tanpa
 * mengarang nama, foto, atau kontak. Kepala Dusun hanya ditampilkan bila memang
 * diisi administrator, sehingga jumlah dusun mengikuti data. Kartu yang tidak
 * dikenali ditempatkan pada kelompok unit tambahan agar tidak hilang.
 */
class BaganStruktur
{
    private const DESKRIPSI_KADUS = 'Membantu Kepala Desa dalam pelayanan dan pembinaan wilayah dusun.';

    /** @var array<string, array{jabatan: string, ikon: string, tingkat: string, deskripsi: string}> */
    private const SLOT = [
        'kepala-desa' => [
            'jabatan' => 'Kepala Desa',
            'ikon' => 'pengguna',
            'tingkat' => 'puncak',
            'deskripsi' => 'Penanggung jawab kebijakan, pelayanan, dan keterbukaan informasi desa.',
        ],
        'sekretaris-desa' => [
            'jabatan' => 'Sekretaris Desa',
            'ikon' => 'dokumen',
            'tingkat' => 'unit',
            'deskripsi' => 'Mengoordinasikan administrasi, data kependudukan, dan keuangan desa.',
        ],
        'kaur-keuangan' => [
            'jabatan' => 'Kaur Keuangan',
            'ikon' => 'dokumen',
            'tingkat' => 'unit',
            'deskripsi' => 'Mengelola administrasi keuangan dan laporan pertanggungjawaban desa.',
        ],
        'kaur-umum' => [
            'jabatan' => 'Kaur Umum',
            'ikon' => 'dokumen',
            'tingkat' => 'unit',
            'deskripsi' => 'Mengurus administrasi umum, tata usaha, kearsipan, dan ketenagaan desa.',
        ],
        'kaur-perencanaan' => [
            'jabatan' => 'Kaur Perencanaan',
            'ikon' => 'dokumen',
            'tingkat' => 'unit',
            'deskripsi' => 'Menyusun rencana kegiatan dan anggaran pembangunan desa.',
        ],
        'kasi-pelayanan' => [
            'jabatan' => 'Kepala Seksi Pelayanan',
            'ikon' => 'perisai',
            'tingkat' => 'unit',
            'deskripsi' => 'Memeriksa kelengkapan permohonan dan menyiapkan surat resmi.',
        ],
        'staff-pelayanan' => [
            'jabatan' => 'Staff Pelayanan',
            'ikon' => 'bantuan',
            'tingkat' => 'unit',
            'deskripsi' => 'Mendampingi warga, menerima berkas, dan menyerahkan surat siap diambil.',
        ],
        'kasi-kesejahteraan' => [
            'jabatan' => 'Kepala Seksi Kesejahteraan',
            'ikon' => 'keluarga',
            'tingkat' => 'unit',
            'deskripsi' => 'Fokus pada pelaksanaan program kesejahteraan dan pemberdayaan masyarakat.',
        ],
        'kasi-pemerintahan' => [
            'jabatan' => 'Kepala Seksi Pemerintahan',
            'ikon' => 'perisai',
            'tingkat' => 'unit',
            'deskripsi' => 'Menangani administrasi pemerintahan, ketertiban, dan pelayanan kewilayahan.',
        ],
        'kepala-dusun-1' => [
            'jabatan' => 'Kepala Dusun 1',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
        'kepala-dusun-2' => [
            'jabatan' => 'Kepala Dusun 2',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
        'kepala-dusun-3' => [
            'jabatan' => 'Kepala Dusun 3',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
        'kepala-dusun-4' => [
            'jabatan' => 'Kepala Dusun 4',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
        'kepala-dusun-5' => [
            'jabatan' => 'Kepala Dusun 5',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
        'kepala-dusun-6' => [
            'jabatan' => 'Kepala Dusun 6',
            'ikon' => 'pengguna',
            'tingkat' => 'unit',
            'deskripsi' => self::DESKRIPSI_KADUS,
        ],
    ];

    /** @var array<string, list<string>> */
    private const ALIAS = [
        'kepala-desa' => ['kepala desa', 'kades'],
        'sekretaris-desa' => ['sekretaris desa', 'sekretariat desa', 'sekdes'],
        'kaur-keuangan' => [
            'kaur keuangan',
            'kepala urusan keuangan',
            'kepala urusan kaur keuangan',
            'urusan keuangan',
        ],
        'kaur-umum' => [
            'kaur umum',
            'kepala urusan umum',
            'kepala urusan kaur umum',
            'urusan umum',
            'kaur tata usaha dan umum',
            'kepala urusan tata usaha dan umum',
            'kaur umum dan tata usaha',
            'kepala urusan umum dan tata usaha',
            'kaur tu dan umum',
        ],
        'kaur-perencanaan' => [
            'kaur perencanaan',
            'kepala urusan perencanaan',
            'kepala urusan kaur perencanaan',
            'urusan perencanaan',
        ],
        'kasi-pelayanan' => [
            'kepala seksi pelayanan',
            'kepala seksi kasi pelayanan',
            'seksi pelayanan',
            'kasi pelayanan',
        ],
        'staff-pelayanan' => [
            'staff pelayanan',
            'staf pelayanan',
            'petugas loket',
            'staff loket',
            'staf loket',
            'petugas pelayanan',
        ],
        'kasi-kesejahteraan' => [
            'kepala seksi kesejahteraan',
            'kepala seksi kasi kesejahteraan',
            'seksi kesejahteraan',
            'kasi kesejahteraan',
        ],
        'kasi-pemerintahan' => [
            'kepala seksi pemerintahan',
            'kepala seksi kasi pemerintahan',
            'seksi pemerintahan',
            'kasi pemerintahan',
            'seksi pemerintahan dan ketertiban umum',
            'kepala seksi pemerintahan dan ketertiban',
            'kepala seksi pemerintahan dan ketertiban umum',
        ],
    ];

    /** @var array<string, string> */
    private const ROMAWI = [
        'i' => '1',
        'ii' => '2',
        'iii' => '3',
        'iv' => '4',
        'v' => '5',
        'vi' => '6',
    ];

    /**
     * Susunan inti untuk basis data baru, tanpa nama maupun foto pejabat.
     *
     * Kepala Dusun tidak diikutkan karena jumlah dusun mengikuti data yang
     * dimasukkan administrator melalui Pengaturan Situs.
     *
     * @return list<array{jabatan: string, nama: null, tingkat: string, ikon: string, foto: null, deskripsi: string}>
     */
    public static function bawaan(): array
    {
        $urutan = [
            'kepala-desa',
            'sekretaris-desa',
            'kaur-keuangan',
            'kaur-umum',
            'kaur-perencanaan',
            'kasi-pelayanan',
            'staff-pelayanan',
            'kasi-kesejahteraan',
            'kasi-pemerintahan',
        ];

        return array_map(static function (string $kunci): array {
            $slot = self::SLOT[$kunci];

            return [
                'jabatan' => $slot['jabatan'],
                'nama' => null,
                'tingkat' => $slot['tingkat'],
                'ikon' => $slot['ikon'],
                'foto' => null,
                'deskripsi' => $slot['deskripsi'],
            ];
        }, $urutan);
    }

    /**
     * @param  array<int, mixed>  $struktur
     * @return array{
     *     puncak: array<string, mixed>,
     *     kasi_pelayanan: array<string, mixed>,
     *     staff_pelayanan: array<string, mixed>,
     *     kasi_kesejahteraan: array<string, mixed>,
     *     kasi_pemerintahan: array<string, mixed>,
     *     sekretaris: array<string, mixed>,
     *     kaur: list<array<string, mixed>>,
     *     dusun: list<array<string, mixed>>,
     *     lainnya: list<array<string, mixed>>
     * }
     */
    public static function susun(array $struktur): array
    {
        $terisi = [];
        $sisa = [];

        foreach ($struktur as $mentah) {
            if (! is_array($mentah) || blank($mentah['jabatan'] ?? null)) {
                continue;
            }

            $kunci = self::kunciUntuk(trim((string) $mentah['jabatan']));

            if ($kunci !== null && ! isset($terisi[$kunci])) {
                $terisi[$kunci] = $mentah;
            } else {
                $sisa[] = $mentah;
            }
        }

        // Data lama bisa saja menandai entri lain sebagai puncak tanpa nama jabatan
        // baku. Jangan hilangkan kedudukan puncaknya; pindahkan ke slot Kepala Desa.
        if (! isset($terisi['kepala-desa'])) {
            foreach ($sisa as $indeks => $item) {
                if (($item['tingkat'] ?? null) === 'puncak') {
                    $terisi['kepala-desa'] = $item;
                    unset($sisa[$indeks]);
                    $sisa = array_values($sisa);
                    break;
                }
            }
        }

        $nomor = 0;
        $buat = static function (string $kunci) use (&$nomor, $terisi): array {
            $slot = self::SLOT[$kunci];
            $data = $terisi[$kunci] ?? null;
            $nama = filled($data['nama'] ?? null) ? trim((string) $data['nama']) : null;
            $jabatan = filled($data['jabatan'] ?? null)
                ? trim((string) $data['jabatan'])
                : $slot['jabatan'];
            $deskripsi = filled($data['deskripsi'] ?? null)
                ? trim((string) $data['deskripsi'])
                : $slot['deskripsi'];

            return [
                'kunci' => $kunci,
                'jabatan' => $jabatan,
                'nama' => $nama,
                'ikon' => filled($data['ikon'] ?? null) ? (string) $data['ikon'] : $slot['ikon'],
                'deskripsi' => $deskripsi,
                'foto' => $data['foto'] ?? null,
                'foto_url' => $data['foto_url'] ?? null,
                'tingkat' => $slot['tingkat'],
                'inisial' => filled($data['inisial'] ?? null)
                    ? (string) $data['inisial']
                    : self::inisial($nama ?: $jabatan),
                'indeks' => $nomor++,
                'terisi' => $data !== null,
            ];
        };

        $puncak = $buat('kepala-desa');
        $kasiPelayanan = $buat('kasi-pelayanan');
        $staffPelayanan = $buat('staff-pelayanan');
        $kasiKesejahteraan = $buat('kasi-kesejahteraan');
        $kasiPemerintahan = $buat('kasi-pemerintahan');
        $sekretaris = $buat('sekretaris-desa');
        $kaur = [
            $buat('kaur-keuangan'),
            $buat('kaur-umum'),
            $buat('kaur-perencanaan'),
        ];
        $dusun = [];

        for ($nomorDusun = 1; $nomorDusun <= 6; $nomorDusun++) {
            $kunci = 'kepala-dusun-'.$nomorDusun;

            if (isset($terisi[$kunci])) {
                $dusun[] = $buat($kunci);
            }
        }

        $lainnya = [];

        foreach ($sisa as $item) {
            $jabatan = trim((string) $item['jabatan']);
            $nama = filled($item['nama'] ?? null) ? trim((string) $item['nama']) : null;
            $tingkat = (string) ($item['tingkat'] ?? 'unit');

            $lainnya[] = [
                'kunci' => null,
                'jabatan' => $jabatan,
                'nama' => $nama,
                'ikon' => filled($item['ikon'] ?? null) ? (string) $item['ikon'] : 'dokumen',
                'deskripsi' => filled($item['deskripsi'] ?? null) ? trim((string) $item['deskripsi']) : '',
                'foto' => $item['foto'] ?? null,
                'foto_url' => $item['foto_url'] ?? null,
                'tingkat' => $tingkat,
                'inisial' => filled($item['inisial'] ?? null)
                    ? (string) $item['inisial']
                    : self::inisial($nama ?: $jabatan),
                'indeks' => $nomor++,
                'terisi' => true,
                'legacy_wakil' => $tingkat === 'wakil'
                    || str_contains(mb_strtolower($jabatan), 'wakil'),
            ];
        }

        return [
            'puncak' => $puncak,
            'kasi_pelayanan' => $kasiPelayanan,
            'staff_pelayanan' => $staffPelayanan,
            'kasi_kesejahteraan' => $kasiKesejahteraan,
            'kasi_pemerintahan' => $kasiPemerintahan,
            'sekretaris' => $sekretaris,
            'kaur' => $kaur,
            'dusun' => $dusun,
            'lainnya' => $lainnya,
        ];
    }

    private static function kunciUntuk(string $jabatan): ?string
    {
        $normal = self::normal($jabatan);

        foreach (self::ALIAS as $kunci => $daftar) {
            if (in_array($normal, $daftar, true)) {
                return $kunci;
            }
        }

        if (preg_match('/\b(?:kepala\s+dusun|kadus|dusun)\s+(?:ke\s+)?(iii|iv|ii|vi|v|i|[1-6])\b/u', $normal, $cocok)) {
            $angka = self::ROMAWI[$cocok[1]] ?? $cocok[1];

            return 'kepala-dusun-'.$angka;
        }

        return null;
    }

    private static function normal(string $teks): string
    {
        $teks = mb_strtolower(trim($teks));
        $teks = str_replace(['&', '/', '-', '_', '.', ',', '(', ')'], ' ', $teks);
        $teks = preg_replace('/\s+/u', ' ', $teks);

        return trim((string) $teks);
    }

    private static function inisial(string $teks): string
    {
        $kata = preg_split('/\s+/u', trim($teks)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $potongan) {
            $inisial .= mb_strtoupper(mb_substr($potongan, 0, 1));
        }

        return $inisial !== '' ? $inisial : '?';
    }
}
