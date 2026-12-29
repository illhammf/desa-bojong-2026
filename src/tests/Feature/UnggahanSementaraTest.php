<?php

use App\Support\OptimasiGambar;
use App\Support\OptimasiGambarBerita;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;

/**
 * Di Vercel aplikasi berjalan pada beberapa container yang disknya terpisah. Foto yang diunggah
 * ke satu container harus tetap terbaca saat tombol Simpan dilayani container lain.
 */
function konfigurasiFilesystemsDenganEnv(array $env): array
{
    foreach ($env as $kunci => $nilai) {
        putenv("{$kunci}={$nilai}");
        $_ENV[$kunci] = $_SERVER[$kunci] = $nilai;
    }

    try {
        return require config_path('filesystems.php');
    } finally {
        foreach (array_keys($env) as $kunci) {
            putenv($kunci);
            unset($_ENV[$kunci], $_SERVER[$kunci]);
        }
    }
}

/** Unggahan sementara di S3: getRealPath() hanya kunci objek, isinya harus dibaca lewat get(). */
function berkasTanpaJalurLokal(string $isi, string $nama = 'foto.jpg'): UploadedFile
{
    $sementara = tempnam(sys_get_temp_dir(), 'uji');
    file_put_contents($sementara, $isi);

    return new class($sementara, $nama, $isi) extends UploadedFile
    {
        public function __construct(string $jalur, string $nama, private string $isi)
        {
            parent::__construct($jalur, $nama, 'image/jpeg', null, true);
            unlink($jalur);
        }

        public function getRealPath(): string
        {
            return 'livewire-tmp/kunci-objek-s3.bin';
        }

        public function get(): string
        {
            return $this->isi;
        }
    };
}

function jpegBerorientasi(int $lebar, int $tinggi, int $orientasi): string
{
    $gambar = imagecreatetruecolor($lebar, $tinggi);
    ob_start();
    imagejpeg($gambar);
    $jpeg = (string) ob_get_clean();
    $tiff = "MM\x00\x2A\x00\x00\x00\x08\x00\x01\x01\x12\x00\x03\x00\x00\x00\x01".pack('n', $orientasi)."\x00\x00\x00\x00\x00\x00";
    $exif = "Exif\x00\x00".$tiff;

    return substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2);
}

it('menyimpan unggahan sementara di penyimpanan bersama saat disk privat memakai S3', function () {
    $disks = konfigurasiFilesystemsDenganEnv([
        'PRIVATE_DISK_DRIVER' => 's3',
        'AWS_BUCKET_PRIVATE' => 'bucket-privat',
        'AWS_DEFAULT_REGION' => 'ap-southeast-1',
        'S3_ACCESS_KEY_ID' => 'kunci',
        'S3_SECRET_ACCESS_KEY' => 'rahasia',
    ])['disks'];

    config(['filesystems.disks.livewire' => $disks['livewire']]);
    Storage::forgetDisk('livewire');

    expect(config('livewire.temporary_file_upload.disk'))->toBe('livewire')
        ->and($disks['livewire']['bucket'])->toBe('bucket-privat')
        ->and($disks['livewire']['throw'])->toBeTrue()
        ->and(Storage::disk('livewire')->getConfig()['bucket'])->toBe('bucket-privat')
        ->and(Storage::disk('livewire'))->toBeInstanceOf(AwsS3V3Adapter::class)
        // Unggahan tetap lewat server; bila dianggap S3, peramban mengunggah langsung dan bucket butuh CORS.
        ->and(FileUploadConfiguration::isUsingS3())->toBeFalse();
});

it('tetap memakai disk lokal untuk unggahan sementara di lingkungan pengembangan', function () {
    $disks = konfigurasiFilesystemsDenganEnv(['PRIVATE_DISK_DRIVER' => 'local'])['disks'];

    expect($disks['livewire']['driver'])->toBe('local');
});

it('mengoptimasi gambar yang tidak memiliki jalur lokal', function () {
    Storage::fake('public');

    foreach ([
        OptimasiGambar::simpan(berkasTanpaJalurLokal(jpegBerorientasi(800, 600, 1)), 'struktur', 400),
        OptimasiGambar::simpanPersegi(berkasTanpaJalurLokal(jpegBerorientasi(800, 600, 1)), 'avatar', 300),
        OptimasiGambarBerita::simpan(berkasTanpaJalurLokal(jpegBerorientasi(800, 600, 1))),
    ] as $jalur) {
        expect($jalur)->toEndWith('.webp');
        Storage::disk('public')->assertExists($jalur);
    }
});

it('mempertahankan arah foto potret dari kamera ponsel', function () {
    Storage::fake('public');

    // Ponsel menyimpan foto tegak sebagai piksel mendatar + penanda EXIF orientasi 6.
    $jalur = OptimasiGambarBerita::simpan(berkasTanpaJalurLokal(jpegBerorientasi(1200, 900, 6)));
    [$lebar, $tinggi] = getimagesize(Storage::disk('public')->path($jalur));

    expect([$lebar, $tinggi])->toBe([900, 1200]);
});

it('membatasi tinggi foto potret berita', function () {
    Storage::fake('public');

    $jalur = OptimasiGambarBerita::simpan(UploadedFile::fake()->image('potret.jpg', 1500, 3000));
    [$lebar, $tinggi] = getimagesize(Storage::disk('public')->path($jalur));

    expect([$lebar, $tinggi])->toBe([800, 1600]);
});
