<?php

use App\Models\PengaturanSitus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('public');
    PengaturanSitus::lupakan();
});

it('memakai logo unggahan pada header publik, favicon, dan data terstruktur', function () {
    Storage::disk('public')->put('situs/logo-uji.png', 'logo');
    PengaturanSitus::ambil()->update(['logo' => 'situs/logo-uji.png']);
    PengaturanSitus::lupakan();

    $this->get('/')
        ->assertOk()
        ->assertSee('storage/situs/logo-uji.png', false)
        ->assertSee('rel="icon"', false)
        ->assertSee('?v=', false)
        ->assertSee('"logo"', false);
});

it('menyajikan favicon.ico langsung dari logo unggahan', function () {
    Storage::disk('public')->put('situs/logo-uji.png', 'logo');
    PengaturanSitus::ambil()->update(['logo' => 'situs/logo-uji.png']);
    PengaturanSitus::lupakan();

    $this->get('/favicon.ico')
        ->assertOk()
        ->assertHeader('Accept-Ranges', 'bytes');
});

it('memakai logo unggahan pada halaman masuk warga dan panel admin', function () {
    Storage::disk('public')->put('situs/logo-uji.png', 'logo');
    PengaturanSitus::ambil()->update(['logo' => 'situs/logo-uji.png']);
    PengaturanSitus::lupakan();

    $this->get('/masuk')
        ->assertOk()
        ->assertSee('storage/situs/logo-uji.png', false);

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('storage/situs/logo-uji.png', false);
});

it('menyamakan label dan peringatan keamanan pada login warga dan petugas', function () {
    foreach (['/masuk', '/admin/login'] as $jalur) {
        $this->get($jalur)
            ->assertOk()
            ->assertSee('Peringatan keamanan dan privasi')
            ->assertSee('Area ini dan seluruh aktivitas di dalamnya dipantau administrator')
            ->assertSee('Data pribadi Anda bersifat privat')
            ->assertSee('jangan bagikan kata sandi kepada siapa pun.');
    }

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Masuk Petugas')
        ->assertSee('Ingat saya di perangkat ini')
        ->assertSee('Kata Sandi');
});

it('menampilkan surat yang mengikuti formulir pada login warga dan petugas', function () {
    $this->get('/masuk')
        ->assertOk()
        ->assertSee('data-email="email"', false)
        ->assertSee('data-sandi="password"', false)
        ->assertSee('Surat Permohonan Masuk')
        ->assertSee('css/masuk.css', false)
        ->assertSee('js/masuk.js', false);

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('data-email="data.email"', false)
        ->assertSee('data-sandi="data.password"', false)
        ->assertSee('Lembar Pemeriksaan')
        ->assertSee('css/masuk.css', false)
        ->assertSee('js/masuk.js', false);
});

it('memakai hak cipta dari pengaturan situs di footer login petugas', function () {
    PengaturanSitus::ambil()->update(['teks_footer' => '© 2027 Pemerintah Desa Bojong.']);
    PengaturanSitus::lupakan();

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('© 2027 Pemerintah Desa Bojong.');
});

it('menampilkan jam layanan dari pengaturan pada beranda dan panel admin, tanpa daftar jam di sidebar auth', function () {
    $jam = "Senin - Jumat: 07.30 - 16.00 WIB\nSabtu: 08.00 - 12.00 WIB";
    PengaturanSitus::ambil()->update(['jam_layanan' => $jam]);
    PengaturanSitus::lupakan();

    $this->get('/')
        ->assertOk()
        ->assertSee('Senin - Jumat: 07.30 - 16.00 WIB');

    $this->get('/masuk')
        ->assertOk()
        ->assertDontSee('Sabtu: 08.00 - 12.00 WIB')
        ->assertDontSee('auth-jadwal', false);

    $this->get('/admin/login')
        ->assertOk()
        ->assertDontSee('Senin - Jumat: 07.30 - 16.00 WIB')
        ->assertDontSee('Sabtu: 08.00 - 12.00 WIB');
});

it('menampilkan jam layanan yang sama pada dashboard pengelola', function () {
    PengaturanSitus::ambil()->update(['jam_layanan' => 'Senin - Jumat: 07.30 - 16.00 WIB']);
    PengaturanSitus::lupakan();

    $this->actingAs(Skenario::user('admin'))
        ->get('/admin')
        ->assertOk()
        ->assertSee('Senin - Jumat: 07.30 - 16.00 WIB');
});
