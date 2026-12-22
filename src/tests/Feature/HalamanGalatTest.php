<?php

use App\Models\PengaturanSitus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
});

it('setiap halaman galat tersedia dalam Bahasa Indonesia dan mengarahkan kembali ke beranda', function (int $kode, string $judul) {
    $html = view("errors.{$kode}")->render();

    expect($html)->toContain((string) $kode)->toContain($judul)->toContain('Kembali ke Beranda')->toContain('lang="id"')->toContain('Kabupaten Tangerang');
})->with([
    [403, 'Akses ditolak'],
    [404, 'Halaman tidak ditemukan'],
    [419, 'Sesi telah berakhir'],
    [429, 'Terlalu banyak permintaan'],
    [500, 'Terjadi gangguan'],
    [503, 'Sedang dalam pemeliharaan'],
]);

it('menampilkan identitas situs, kontak, dan arahan panel pada halaman galat', function () {
    Storage::fake('public');
    Storage::disk('public')->put('situs/logo-uji.png', 'logo');

    $situs = PengaturanSitus::ambil();
    $situs->forceFill([
        'nama_situs' => 'Portal Uji Desa',
        'nama_instansi' => 'Pemerintah Desa Uji',
        'alamat_kantor' => 'Jl. Uji No. 1, Cikupa',
        'kode_pos' => '15710',
        'logo' => 'situs/logo-uji.png',
        'telepon' => '021-5550100',
        'whatsapp' => '081234567890',
        'email' => 'layanan@uji.test',
        'jam_layanan' => "Senin - Jumat: 08.00 - 15.00 WIB\nSabtu: Tutup",
        'google_maps_url' => 'https://maps.app.goo.gl/kantor-uji',
    ])->save();
    PengaturanSitus::lupakan();

    $html = view('errors.404')->render();

    expect($html)
        ->toContain('Pemerintah Desa Uji')
        ->toContain('Jl. Uji No. 1, Cikupa, Kabupaten Tangerang')
        ->toContain('storage/situs/logo-uji.png')
        ->toContain('021-5550100')
        ->toContain('081234567890')
        ->toContain('layanan@uji.test')
        ->toContain('Senin - Jumat: 08.00 - 15.00 WIB')
        ->toContain('https://maps.app.goo.gl/kantor-uji')
        ->toContain('panel pengelola')
        ->toContain('Apa yang dapat dilakukan');
});

it('alamat kustom tanpa nama kabupaten tetap menampilkan Kabupaten Tangerang di semua halaman galat', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill(['alamat_kantor' => 'Jl. Uji No. 1, Cikupa'])->save();
    PengaturanSitus::lupakan();

    foreach ([403, 404, 419, 429, 500, 503] as $kode) {
        $html = view("errors.{$kode}")->render();

        expect($html)
            ->toContain('Jl. Uji No. 1, Cikupa, Kabupaten Tangerang')
            ->toContain('Kabupaten Tangerang');
    }
});

it('halaman tidak ditemukan berbahasa Indonesia tanpa rincian teknis', function () {
    $this->get('/halaman-yang-tidak-ada-123')
        ->assertNotFound()
        ->assertSee('Halaman tidak ditemukan')
        ->assertDontSee('NotFoundHttpException')
        ->assertDontSee('vendor/laravel');
});

it('akses ditolak menampilkan halaman berbahasa Indonesia', function () {
    $dokumen = Skenario::ajukanSiu()->dokumen()->first();

    $this->actingAs(Skenario::user('admin'))
        ->get(route('dokumen.tampil', $dokumen))
        ->assertForbidden()
        ->assertSee('Akses ditolak');
});

it('gangguan sistem menampilkan pesan umum tanpa rincian teknis saat debug mati (NFR-19)', function () {
    config(['app.debug' => false]);
    Route::get('/uji-gangguan-sistem', fn () => throw new RuntimeException('rahasia-internal-xyz'));

    $this->get('/uji-gangguan-sistem')
        ->assertStatus(500)
        ->assertSee('Terjadi gangguan')
        ->assertSee('Kabupaten Tangerang')
        ->assertDontSee('rahasia-internal-xyz')
        ->assertDontSee('RuntimeException');
});
