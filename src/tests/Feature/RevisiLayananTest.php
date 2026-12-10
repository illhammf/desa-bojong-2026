<?php

use App\Enums\JenisDokumenWarga;
use App\Http\Controllers\Publik\JenisLayananController;
use App\Models\DokumenWarga;
use App\Models\JenisLayanan;
use App\Models\Permohonan;
use App\Models\Persyaratan;
use App\Services\PengajuanService;
use Database\Seeders\PersyaratanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
});

function syaratAktif(string $kode): array
{
    $layanan = Skenario::layanan($kode);

    return $layanan->persyaratan()
        ->where('aktif', true)
        ->orderBy('urutan')
        ->get()
        ->map(fn (Persyaratan $p): string => $p->nama_persyaratan)
        ->all();
}

function unggahSyarat(string $kode, array $nama, array $kecuali = []): array
{
    $berkas = [];
    $nomor = 0;

    foreach ($nama as $item) {
        if (in_array($item, $kecuali, true)) {
            continue;
        }

        $nomor++;
        $berkas[Skenario::idSyarat($item, $kode)] = Skenario::pdf("dokumen-{$nomor}.pdf");
    }

    return $berkas;
}

it('mengelompokkan KK dan KTP ke Keluarga serta menggabungkan domisili yayasan ke Domisili', function () {
    expect(JenisLayanan::where('kode', 'KK')->value('kategori'))->toBe('Keluarga')
        ->and(JenisLayanan::where('kode', 'KTP')->value('kategori'))->toBe('Keluarga')
        ->and(JenisLayanan::where('kode', 'DOM')->value('kategori'))->toBe('Domisili')
        ->and(JenisLayanan::where('kode', 'DOMY')->value('kategori'))->toBe('Domisili');

    expect(JenisLayanan::where('kategori', 'Domisili')->orderBy('kode')->pluck('kode')->all())
        ->toBe(['DOM', 'DOMY']);

    $this->get(route('layanan.daftar', ['kategori' => 'Domisili']))
        ->assertOk()
        ->assertSee('Surat Keterangan Domisili')
        ->assertSee('Surat Keterangan Domisili Yayasan')
        ->assertDontSee('Surat Pembuatan KK');

    $this->get(route('layanan.daftar', ['kategori' => 'Keluarga']))
        ->assertOk()
        ->assertSee('Surat Pembuatan KK')
        ->assertSee('Surat Pembuatan KTP');
});

it('menegaskan layanan usaha sebagai surat keterangan usaha', function () {
    $siu = Skenario::layanan('SIU');

    expect($siu->nama_layanan)->toBe('Surat Keterangan Usaha')
        ->and($siu->kategori)->toBe('Usaha & Ekonomi');

    $this->get(route('layanan.daftar', ['kategori' => 'Usaha & Ekonomi']))
        ->assertOk()
        ->assertSee('Surat Keterangan Usaha')
        ->assertDontSee('Surat Ijin Usaha');
});

it('memisahkan persyaratan menikah per pihak dan mewajibkan KTP kedua mempelai', function () {
    $nama = syaratAktif('MNS');

    expect($nama)->toContain('KTP Calon Mempelai Laki-laki')
        ->toContain('KTP Calon Mempelai Perempuan')
        ->toContain('Kartu Keluarga (KK) Calon Mempelai Laki-laki')
        ->toContain('Kartu Keluarga (KK) Calon Mempelai Perempuan')
        ->toContain('Surat Pernyataan Belum Menikah dari Amil Setempat')
        ->toContain('Sertifikat Kesehatan Kedua Calon');

    $wajib = syaratAktif('MNS');
    $ktpLaki = Skenario::idSyarat('KTP Calon Mempelai Laki-laki', 'MNS');
    $ktpPerempuan = Skenario::idSyarat('KTP Calon Mempelai Perempuan', 'MNS');

    $berkas = unggahSyarat('MNS', $wajib, ['KTP Calon Mempelai Perempuan']);

    $galat = Skenario::galat(fn () => app(PengajuanService::class)->ajukan(
        Skenario::user('warga'),
        Skenario::layanan('MNS'),
        Skenario::ALASAN,
        [],
        $berkas,
    ));

    expect($galat)->toContain("berkas.{$ktpPerempuan}")
        ->and($galat)->not->toContain("berkas.{$ktpLaki}")
        ->and(Permohonan::count())->toBe(0);

    $permohonan = app(PengajuanService::class)->ajukan(
        Skenario::user('warga'),
        Skenario::layanan('MNS'),
        Skenario::ALASAN,
        [],
        unggahSyarat('MNS', $wajib),
    );

    expect($permohonan->dokumen()->where('persyaratan_id', $ktpLaki)->count())->toBe(1)
        ->and($permohonan->dokumen()->where('persyaratan_id', $ktpPerempuan)->count())->toBe(1);
});

it('menolak satu dokumen tersimpan dipakai untuk dua pihak', function () {
    $warga = Skenario::user('warga');
    $wajib = syaratAktif('MNS');
    $ktpLaki = Skenario::idSyarat('KTP Calon Mempelai Laki-laki', 'MNS');
    $ktpPerempuan = Skenario::idSyarat('KTP Calon Mempelai Perempuan', 'MNS');

    Storage::disk('local')->put("berkas-warga/{$warga->id}/ktp.pdf", '%PDF-ktp');
    $dokumen = DokumenWarga::create([
        'user_id' => $warga->id,
        'jenis_dokumen' => JenisDokumenWarga::Ktp,
        'label' => 'KTP',
        'nama_file' => 'ktp.pdf',
        'lokasi_file' => "berkas-warga/{$warga->id}/ktp.pdf",
        'tipe_file' => 'application/pdf',
        'ukuran_file' => 8,
    ]);

    $galat = Skenario::galat(fn () => app(PengajuanService::class)->ajukan(
        $warga,
        Skenario::layanan('MNS'),
        Skenario::ALASAN,
        [],
        unggahSyarat('MNS', $wajib, [
            'KTP Calon Mempelai Laki-laki',
            'KTP Calon Mempelai Perempuan',
        ]),
        null,
        [$ktpLaki => $dokumen->id, $ktpPerempuan => $dokumen->id],
    ));

    expect($galat)->toContain("dokumen_warga.{$ktpPerempuan}")
        ->and(Permohonan::count())->toBe(0);
});

it('mengganti syarat akta dan melengkapi syarat ahli waris sesuai revisi desa', function () {
    $akta = syaratAktif('AKT');
    expect($akta)->toContain('KTP Orang Tua')
        ->not->toContain('KK Orang Tua');

    $waris = syaratAktif('WRS');
    expect($waris)->toContain('KTP Semua Anak Kandung')
        ->toContain('Kartu Keluarga (KK) Semua Anak Kandung')
        ->toContain('Surat Keterangan Kematian')
        ->toContain('Tujuan Penggunaan Surat Keterangan Ahli Waris')
        ->not->toContain('KTP Semua Anak Kandung dan Istri');
});

it('menonaktifkan persyaratan lama tanpa menghapusnya saat seeder dijalankan ulang', function () {
    $mns = Skenario::layanan('MNS');
    $lama = Persyaratan::create([
        'jenis_layanan_id' => $mns->id,
        'nama_persyaratan' => 'KTP',
        'tipe_persyaratan' => 'dokumen',
        'wajib' => true,
        'urutan' => 99,
        'aktif' => true,
    ]);

    $this->seed(PersyaratanSeeder::class);

    $lama->refresh();
    expect($lama->aktif)->toBeFalse()
        ->and(Persyaratan::whereKey($lama->id)->exists())->toBeTrue()
        ->and(Persyaratan::where('jenis_layanan_id', $mns->id)->where('aktif', true)->count())->toBe(9);

    $sebelum = Persyaratan::count();
    $this->seed(PersyaratanSeeder::class);

    expect(Persyaratan::count())->toBe($sebelum);
});

it('menampilkan identitas pribadi pada Biodata dan mencegah unggah berkas yang sama dua kali', function () {
    $warga = Skenario::user('warga');

    $this->actingAs($warga)->get(route('biodata.edit'))
        ->assertOk()
        ->assertSee('Identitas dan dokumen pribadi')
        ->assertSee('Kartu Keluarga (KK)')
        ->assertSee('Akta Kelahiran')
        ->assertSee('Belum ada dokumen');

    $berkas = UploadedFile::fake()->createWithContent('ktp.pdf', '%PDF-ktp-sama');

    $this->actingAs($warga)
        ->post(route('berkas.simpan'), [
            'jenis_dokumen' => 'ktp',
            'berkas' => $berkas,
        ])
        ->assertRedirect(route('berkas.index'));

    $this->actingAs($warga)
        ->post(route('berkas.simpan'), [
            'jenis_dokumen' => 'ktp',
            'berkas' => UploadedFile::fake()->createWithContent('ktp-lain.pdf', '%PDF-ktp-sama'),
        ])
        ->assertSessionHasErrors('berkas');

    expect(DokumenWarga::where('user_id', $warga->id)->count())->toBe(1);

    $this->actingAs($warga)->get(route('biodata.edit'))
        ->assertOk()
        ->assertSee('1 dokumen tersimpan');
});

it('menyediakan tombol kembali pada halaman layanan dan formulir pengajuan', function () {
    $this->get(route('layanan.detail', JenisLayananController::slug(Skenario::layanan('SIU'))))
        ->assertOk()
        ->assertSee('Kembali ke daftar layanan');

    $this->actingAs(Skenario::user('warga'))
        ->get(route('permohonan.buat', Skenario::layanan('SIU')))
        ->assertOk()
        ->assertSee('Kembali ke informasi layanan')
        ->assertSee('Maksimal 20 MB');
});

it('mempertahankan dokumen terkirim saat perbaikan tanpa unggah ulang', function () {
    $warga = Skenario::user('warga');

    Storage::disk('local')->put("berkas-warga/{$warga->id}/ktp.pdf", '%PDF-ktp');
    DokumenWarga::create([
        'user_id' => $warga->id,
        'jenis_dokumen' => JenisDokumenWarga::Ktp,
        'label' => 'KTP',
        'nama_file' => 'ktp.pdf',
        'lokasi_file' => "berkas-warga/{$warga->id}/ktp.pdf",
        'tipe_file' => 'application/pdf',
        'ukuran_file' => 8,
    ]);

    $permohonan = Skenario::ajukanSiu($warga);
    Skenario::jadikanPerluPerbaikan($permohonan);

    $this->actingAs($warga)
        ->get(route('permohonan.perbaiki', $permohonan))
        ->assertOk()
        ->assertSee('Tetap gunakan dokumen yang sudah dikirim')
        ->assertSee('data-ada-tersimpan="1"', false)
        ->assertSee('Kembali ke status permohonan');
});
