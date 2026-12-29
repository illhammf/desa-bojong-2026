<?php

use App\Filament\Admin\Pages\PengaturanSitusPage;
use App\Models\PengaturanSitus;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->withoutVite();
});

function aturSitus(array $nilai): void
{
    // Memo statis bertahan antar tes dalam satu proses.
    PengaturanSitus::lupakan();
    PengaturanSitus::ambil()->forceFill($nilai)->save();
    PengaturanSitus::lupakan();
}

it('menampilkan satu pengumuman tanpa animasi berjalan', function () {
    aturSitus(['pengumuman' => 'Semua surat gratis.']);

    $this->get('/')->assertOk()
        ->assertSee('Semua surat gratis.')
        ->assertDontSee('data-pita-berjalan', false);
});

it('menjalankan beberapa pengumuman bergantian', function () {
    aturSitus(['pengumuman' => "Semua surat gratis.\n\n  Kantor tutup 1 Januari.  \nBawa KTP asli."]);

    expect(PengaturanSitus::ambil()->daftarPengumuman())
        ->toBe(['Semua surat gratis.', 'Kantor tutup 1 Januari.', 'Bawa KTP asli.']);

    $this->get('/')->assertOk()
        ->assertSee('data-pita-berjalan', false)
        ->assertSeeInOrder(['Semua surat gratis.', 'Kantor tutup 1 Januari.', 'Bawa KTP asli.']);
});

it('menyembunyikan pita saat pengumuman kosong', function () {
    aturSitus(['pengumuman' => " \n "]);

    $this->get('/')->assertOk()->assertDontSee('pita-pengumuman', false);
});

it('menyunting pengumuman sebagai daftar di panel admin', function () {
    aturSitus(['pengumuman' => 'Semua surat gratis.']);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(Skenario::user('admin'));

    $uji = Livewire::test(PengaturanSitusPage::class)->assertOk();
    expect(array_values($uji->get('data.pengumuman')))->toBe([['isi' => 'Semua surat gratis.']]);

    $uji->set('data.pengumuman', ['a' => ['isi' => 'Info satu'], 'b' => ['isi' => 'Info dua']])
        ->call('save')->assertHasNoErrors();

    expect(PengaturanSitus::query()->first()->pengumuman)->toBe("Info satu\nInfo dua");

    $uji->set('data.pengumuman', [])->call('save')->assertHasNoErrors();
    expect(PengaturanSitus::query()->first()->pengumuman)->toBeNull();
});

it('hanya menampilkan satu baris hak cipta sesuai isian admin', function () {
    aturSitus(['teks_footer' => '© 2027 Pemerintah Desa Bojong. Hak Cipta Dilindungi Undang-Undang.']);
    $this->travelTo('2026-12-29');

    $html = $this->get('/')->assertOk()->getContent();

    expect(mb_substr_count($html, 'Hak Cipta Dilindungi'))->toBe(1)
        ->and(mb_substr_count(mb_strtolower($html), 'hak cipta'))->toBe(1)
        ->and($html)->toContain('© 2027 Pemerintah Desa Bojong')
        ->not->toContain('2026 Pemerintah Desa Bojong');
});

it('menambahkan tahun berjalan bila teks footer tidak memuat tahun', function (?string $teks) {
    aturSitus(['teks_footer' => $teks]);
    $this->travelTo('2027-03-01');

    expect(PengaturanSitus::ambil()->hakCipta())
        ->toStartWith('© 2027 Pemerintah Desa Bojong.');
})->with(['Pemerintah Desa Bojong. Hak Cipta Dilindungi Undang-Undang.', '© Pemerintah Desa Bojong. Hak Cipta.', null]);

it('menampilkan kontak yang sama di beranda dan profil', function () {
    aturSitus(['telepon' => '0895111222', 'whatsapp' => '0857333444', 'email' => 'layanan@contoh.id']);

    foreach (['/', '/profil'] as $halaman) {
        $this->get($halaman)->assertOk()
            ->assertSeeInOrder(['id="bantuan"', 'Telepon kantor', '0895111222', 'https://wa.me/62857333444', 'WhatsApp layanan', 'layanan@contoh.id'], false);
    }

    // Panel profil berlatar putih, jadi teks kontaknya wajib memakai varian gelap.
    $this->get('/profil')->assertSee('daftar-kontak-terang', false);
    expect(file_get_contents(public_path('css/publik.css')))
        ->toContain('.daftar-kontak-terang .kontak-item strong');
});
