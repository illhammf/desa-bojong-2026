<?php

use App\Filament\Admin\Resources\BeritaResource\Pages\CreateBerita;
use App\Filament\Admin\Resources\BeritaResource\Pages\ListBeritas;
use App\Models\Berita;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('public');
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function beritaUji(array $atribut = []): Berita
{
    static $urut = 0;
    $urut++;

    return Berita::create(array_merge([
        'judul' => 'Berita Uji '.$urut,
        'slug' => 'berita-uji-'.$urut,
        'kategori' => 'Pengumuman',
        'ringkasan' => 'Ringkasan berita uji '.$urut.'.',
        'isi' => 'Isi berita uji '.$urut.' untuk pengujian.',
        'penulis' => 'Admin Desa',
        'status' => 'terbit',
        'tanggal_terbit' => now()->subDay()->toDateString(),
        'unggulan' => false,
    ], $atribut));
}

// ------------------------------------------------------------ Halaman publik

it('menampilkan kabar desa yang sudah terbit kepada pengunjung', function () {
    $this->get('/berita')
        ->assertOk()
        ->assertSee('Berita dan informasi warga')
        ->assertSee('Pelayanan Administrasi Desa Bojong Kini Bisa Diajukan Secara Daring');
});

it('menyembunyikan draf dan berita bertanggal masa depan dari publik', function () {
    $draf = beritaUji(['judul' => 'Draf Internal Desa', 'slug' => 'draf-internal-desa', 'status' => 'draf']);
    $depan = beritaUji(['judul' => 'Agenda Bulan Depan', 'slug' => 'agenda-bulan-depan', 'tanggal_terbit' => now()->addWeek()->toDateString()]);
    $terbit = beritaUji(['judul' => 'Kabar Hari Ini', 'slug' => 'kabar-hari-ini']);

    $this->get('/berita')
        ->assertSee($terbit->judul)
        ->assertDontSee($draf->judul)
        ->assertDontSee($depan->judul);

    $this->get('/berita/'.$draf->slug)->assertNotFound();
    $this->get('/berita/'.$depan->slug)->assertNotFound();
    $this->get('/berita/'.$terbit->slug)->assertOk()->assertSee($terbit->judul);
});

it('mencari berita berdasarkan kata kunci dan kategori', function () {
    $this->get('/berita?q=domisili')
        ->assertOk()
        ->assertSee('Panduan Mengurus Surat Keterangan Domisili untuk Warga Baru')
        ->assertDontSee('Desa Bojong Perkuat Pendampingan Warga di Setiap Loket Pelayanan');

    $this->get('/berita?kategori=Kegiatan')
        ->assertOk()
        ->assertSee('Desa Bojong Perkuat Pendampingan Warga di Setiap Loket Pelayanan')
        ->assertDontSee('Jadwal Layanan Balai Desa Bojong pada Bulan Desember');
});

it('beranda menampilkan tiga kabar terbaru tanpa mengulang bagan struktur profil', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Berita dan informasi terbaru')
        ->assertDontSee('Satu struktur, satu arah pelayanan')
        ->assertDontSee('data-unit-struktur', false)
        ->assertDontSee('Kepala Seksi Pelayanan');
});

// ------------------------------------------------------------ Panel berita

it('administrator menulis berita baru lewat panel', function () {
    $this->actingAs(Skenario::user('admin'));

    Livewire::test(CreateBerita::class)
        ->fillForm([
            'judul' => 'Pengumuman Uji Coba Pelayanan',
            'slug' => 'pengumuman-uji-coba-pelayanan',
            'kategori' => 'Pengumuman',
            'ringkasan' => 'Ringkasan pengumuman uji coba.',
            'isi' => 'Isi pengumuman uji coba untuk warga.',
            'status' => 'terbit',
            'tanggal_terbit' => now()->toDateString(),
            'unggulan' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $berita = Berita::where('slug', 'pengumuman-uji-coba-pelayanan')->first();

    expect($berita)->not->toBeNull();
    expect($berita->status)->toBe('terbit');
    expect($berita->unggulan)->toBeTrue();

    $this->get('/berita')->assertSee('Pengumuman Uji Coba Pelayanan');
});

it('menolak slug ganda saat menulis berita', function () {
    beritaUji(['judul' => 'Kabar Hari Ini', 'slug' => 'kabar-hari-ini']);
    $this->actingAs(Skenario::user('admin'));

    Livewire::test(CreateBerita::class)
        ->fillForm([
            'judul' => 'Berita Duplikat',
            'slug' => 'kabar-hari-ini',
            'isi' => 'Isi berita duplikat.',
            'status' => 'draf',
            'tanggal_terbit' => now()->toDateString(),
        ])
        ->call('create')
        ->assertHasFormErrors(['slug']);
});

it('menghapus berkas gambar saat berita dihapus', function () {
    Storage::disk('public')->put('berita/uji-hapus.png', 'isi gambar');
    $berita = beritaUji(['judul' => 'Berita Dengan Gambar', 'slug' => 'berita-dengan-gambar', 'gambar' => 'berita/uji-hapus.png']);

    Storage::disk('public')->assertExists('berita/uji-hapus.png');

    $berita->delete();

    Storage::disk('public')->assertMissing('berita/uji-hapus.png');
});

it('memakai thumbnail dan menghapus gambar utama beserta kartunya', function () {
    Storage::disk('public')->put('berita/uji.webp', 'gambar utama');
    Storage::disk('public')->put('berita/uji-kartu.webp', 'gambar kartu');

    $berita = beritaUji(['slug' => 'berita-thumbnail', 'gambar' => 'berita/uji.webp']);

    expect($berita->gambarKartuUrl())->toEndWith('berita/uji-kartu.webp');

    $berita->delete();

    Storage::disk('public')->assertMissing('berita/uji.webp');
    Storage::disk('public')->assertMissing('berita/uji-kartu.webp');
});

it('menghapus gambar lama beserta kartunya saat gambar berita diganti', function () {
    Storage::disk('public')->put('berita/lama.webp', 'gambar lama');
    Storage::disk('public')->put('berita/lama-kartu.webp', 'kartu lama');
    Storage::disk('public')->put('berita/baru.webp', 'gambar baru');

    $berita = beritaUji(['slug' => 'berita-ganti-gambar', 'gambar' => 'berita/lama.webp']);

    $berita->update(['gambar' => 'berita/baru.webp']);

    Storage::disk('public')->assertMissing('berita/lama.webp');
    Storage::disk('public')->assertMissing('berita/lama-kartu.webp');
    Storage::disk('public')->assertExists('berita/baru.webp');
});

it('hanya admin dan super admin yang dapat mengelola berita', function () {
    $this->actingAs(Skenario::user('petugas'));
    Livewire::test(ListBeritas::class)->assertForbidden();

    foreach (['admin', 'superadmin'] as $peran) {
        $this->actingAs(Skenario::user($peran));
        Livewire::test(ListBeritas::class)->assertStatus(200);
    }
});
