<?php

use App\Http\Controllers\Publik\JenisLayananController;
use App\Models\JenisLayanan;
use App\Models\PengaturanSitus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    PengaturanSitus::lupakan();
});

it('beranda publik dapat dibuka tanpa login', function () {
    $this->get('/')->assertOk();
});
it('beranda memakai nama instansi dari pengaturan situs', function () {
    $this->get('/')->assertSee('Pemerintah Desa Bojong');
});
it('beranda menampilkan layanan unggulan', function () {
    $this->get('/')->assertSee('Surat Keterangan Domisili Yayasan');
});
it('beranda menyediakan tautan menuju daftar layanan', function () {
    $this->get('/')->assertSee('Lihat Semua Layanan')->assertSee('/layanan');
});
it('beranda menyediakan tautan masuk untuk ajukan sekarang bagi tamu', function () {
    $this->get('/')->assertSee('Ajukan Sekarang')->assertSee('/masuk');
});
it('beranda menampilkan langkah pengajuan', function () {
    $this->get('/')
        ->assertSee('Cara Mengajukan Permohonan')
        ->assertSeeInOrder(['Pilih Jenis Layanan', 'Isi Formulir & Syarat', 'Verifikasi Petugas', 'Pantau & Ambil Fisik']);
});
it('beranda menempatkan layanan populer sebelum alur pengajuan', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['id="judul-layanan"', 'Layanan populer', 'Cara Mengajukan Permohonan'], false)
        ->assertSeeInOrder(['id="judul-layanan"', 'id="alur-layanan"'], false);
});
it('beranda menampilkan informasi jam layanan', function () {
    $this->get('/')->assertSee('Jam Layanan Balai Desa')->assertSee('08.00 - 15.00 WIB');
});
it('beranda menampilkan menu navigasi utama', function () {
    $this->get('/')->assertSee('nav-utama', false)->assertSee('Beranda')->assertSee('Layanan')->assertSee('Cek Status');
});
it('tamu melihat tombol Masuk di navigasi utama', function () {
    $this->get('/')->assertSee('Masuk');
});
it('warga melihat Dashboard dan Keluar tanpa tombol Masuk', function () {
    $this->actingAs(Skenario::user('warga'))->get('/')->assertSee('Dashboard')->assertSee('Keluar')->assertDontSee('class="tombol-primer-kecil">Masuk');
});
it('logo header mengarah ke beranda', function () {
    $this->get('/')->assertSee('href="'.route('beranda.publik').'"', false);
});
it('beranda menyediakan tombol hamburger yang dapat diakses', function () {
    $this->get('/')->assertSee('tombol-hamburger', false)->assertSee('aria-expanded="false"', false);
});
it('kerangka publik menyediakan indikator progres dan tombol kembali ke atas', function () {
    $this->get('/')->assertSee('data-progres-gulir', false)->assertSee('data-kembali-atas', false)->assertSee('Kembali ke bagian atas');
});
it('kerangka publik menyediakan tombol pergantian tema pada menu desktop dan seluler', function () {
    $this->get('/')->assertSee('data-tema-toggle', false)->assertSee('Aktifkan mode gelap');
});
it('beranda memiliki judul halaman tersembunyi untuk aksesibilitas', function () {
    $this->get('/')->assertSee('class="sr-only"', false)->assertSee('Portal Layanan Administrasi Desa Bojong');
});

it('daftar layanan dapat dibuka tanpa login', function () {
    $this->get('/layanan')->assertOk();
});
it('daftar layanan menampilkan setidaknya sepuluh layanan', function () {
    $this->get('/layanan')->assertOk()->assertSee('20 layanan tersedia');
});
it('daftar layanan menampilkan setiap layanan aktif', function () {
    $response = $this->get('/layanan')->assertOk();
    foreach (JenisLayanan::aktif()->get() as $layanan) {
        $response->assertSee($layanan->nama_layanan);
    }
});
it('daftar layanan tidak menampilkan layanan nonaktif', function () {
    $mati = JenisLayanan::first();
    $nama = $mati->nama_layanan;
    $mati->update(['aktif' => false]);
    $this->get('/layanan')->assertOk()->assertDontSee($nama);
});
it('daftar layanan dikelompokkan berdasarkan kategori', function () {
    $this->get('/layanan')->assertSee('Keluarga', false)->assertSee('Usaha &amp; Ekonomi', false);
});
it('kartu layanan memuat estimasi dan ringkasan jumlah persyaratan', function () {
    $this->get('/layanan')->assertSee('Sesuai antrean layanan')->assertSee('persyaratan');
});
it('daftar layanan memiliki breadcrumb beranda', function () {
    $this->get('/layanan')->assertSee('aria-label="Breadcrumb"', false)->assertSee('Beranda');
});

it('detail layanan aktif dapat dibuka berdasarkan slug nama dan kode', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $slug = JenisLayananController::slug($layanan);
    $this->get('/layanan/'.$slug)->assertOk()->assertSee($layanan->nama_layanan);
});
it('detail layanan menampilkan persyaratan layanan', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $this->get('/layanan/'.JenisLayananController::slug($layanan))->assertSee('Persyaratan Layanan')->assertSee('Jenis Usaha')->assertSee('Dokumentasi Tempat Usaha');
});
it('slug layanan yang tidak ditemukan menghasilkan 404', function () {
    $this->get('/layanan/bukan-layanan')->assertNotFound();
});
it('detail layanan nonaktif menghasilkan 404', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $slug = JenisLayananController::slug($layanan);
    $layanan->update(['aktif' => false]);
    $this->get('/layanan/'.$slug)->assertNotFound();
});
it('tamu melihat tombol masuk untuk mengajukan dari detail', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $this->get('/layanan/'.JenisLayananController::slug($layanan))->assertSee('Masuk untuk Mengajukan')->assertSee('/masuk');
});
it('warga melihat tautan menuju formulir pengajuan layanan', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $this->actingAs(Skenario::user('warga'))->get('/layanan/'.JenisLayananController::slug($layanan))->assertSee('Ajukan Layanan Ini')->assertSee('/permohonan/buat/'.$layanan->id);
});
it('detail layanan menampilkan estimasi waktu dan cara pengambilan', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $this->get('/layanan/'.JenisLayananController::slug($layanan))->assertSee('Estimasi waktu')->assertSee('Langsung di Balai Desa');
});
it('detail layanan mempunyai breadcrumb dan tautan kembali', function () {
    $layanan = JenisLayanan::where('kode', 'SIU')->firstOrFail();
    $this->get('/layanan/'.JenisLayananController::slug($layanan))->assertSee('aria-label="Breadcrumb"', false)->assertSee('Kembali ke daftar layanan');
});
it('tautan Cek Status mengarah ke login bagi pengunjung', function () {
    $this->get('/status')->assertRedirect('/masuk');
});
