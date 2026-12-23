<?php

use App\Filament\Admin\Pages\PengaturanSitusPage;
use App\Models\Berita;
use App\Models\JenisLayanan;
use App\Models\PengaturanSitus;
use App\Models\User;
use App\Support\PenyimpananPublik;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

/** Disk publik produksi memakai throw => true; semua pembacaan harus gagal dengan aman. */
function diskPublikRusak(): object
{
    $disk = Mockery::mock();

    foreach (['url', 'temporaryUrl', 'exists', 'size', 'mimeType', 'delete'] as $metode) {
        $disk->shouldReceive($metode)->andThrow(new RuntimeException("S3 gagal pada {$metode}"));
    }

    Storage::shouldReceive('disk')->with('public')->andReturn($disk);

    return $disk;
}

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    $this->withoutVite();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('mengembalikan null atau false tanpa melempar galat saat disk publik rusak', function () {
    diskPublikRusak();
    Exceptions::fake();

    expect(PenyimpananPublik::url('situs/logo-uji.png'))->toBeNull()
        ->and(PenyimpananPublik::url(null))->toBeNull()
        ->and(PenyimpananPublik::url('   '))->toBeNull()
        ->and(PenyimpananPublik::ada('situs/logo-uji.png'))->toBeFalse()
        ->and(PenyimpananPublik::ada(''))->toBeFalse();

    PenyimpananPublik::hapus('situs/logo-uji.png');
    PenyimpananPublik::hapus(['situs/logo-uji.png', null, '']);
    PenyimpananPublik::hapus([]);
    PenyimpananPublik::hapus(null);

    Exceptions::assertReportedCount(2);
});

it('model tetap aman saat URL atau pemeriksaan berkas gagal', function () {
    diskPublikRusak();
    Exceptions::fake();

    $situs = (new PengaturanSitus)->forceFill([
        'logo' => 'situs/logo-uji.png',
        'favicon' => 'situs/favicon-uji.png',
        'foto_beranda' => 'situs/foto-uji.png',
        'struktur_organisasi' => [[
            'jabatan' => 'Kepala Desa',
            'nama' => 'Pejabat Uji',
            'foto' => 'struktur/kades-uji.webp',
            'ikon' => 'pengguna',
            'deskripsi' => '',
        ]],
    ]);

    expect($situs->logoUrl())->toBeNull()
        ->and($situs->faviconUrl())->toBeNull()
        ->and($situs->fotoUrl())->toBeNull()
        ->and(array_key_exists('foto_url', $situs->strukturTampil()[0]))->toBeTrue()
        ->and($situs->strukturTampil()[0]['foto_url'])->toBeNull();

    $berita = new Berita(['gambar' => 'berita/kabar-uji.webp']);

    expect($berita->gambarUrl())->toBeNull()
        ->and($berita->gambarKartuUrl())->toBeNull();

    expect((new JenisLayanan(['foto' => 'layanan/uji.webp']))->fotoUrl())->toBeNull()
        ->and((new User(['avatar_url' => 'avatars/uji.webp']))->avatarUrl())->toBeNull();
});

it('halaman publik dan halaman galat tetap tampil saat disk publik rusak', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill([
        'logo' => 'situs/logo-uji.png',
        'favicon' => 'situs/favicon-uji.png',
        'foto_beranda' => 'situs/foto-uji.png',
    ])->save();
    PengaturanSitus::lupakan();

    diskPublikRusak();
    Exceptions::fake();

    $this->get('/masuk')
        ->assertOk()
        ->assertSee('Peringatan keamanan dan privasi');

    $this->get('/')
        ->assertOk()
        ->assertSee('Sistem Pelayanan Administrasi Desa Bojong');

    expect(view('errors.404')->render())
        ->toContain('Halaman tidak ditemukan')
        ->toContain('Kabupaten Tangerang');
});

it('halaman Pengaturan Situs terbuka walau metadata pratinjau berkas gagal dibaca', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill(['logo' => 'situs/logo-uji.png'])->save();
    PengaturanSitus::lupakan();

    diskPublikRusak();

    $this->actingAs(Skenario::user('admin'));

    $uji = Livewire::test(PengaturanSitusPage::class)->assertOk();

    expect($uji->get('data.logo'))->toBeArray()->toContain('situs/logo-uji.png');
});
