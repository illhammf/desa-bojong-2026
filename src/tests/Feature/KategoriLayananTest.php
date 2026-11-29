<?php

use App\Filament\Admin\Resources\JenisLayananResource\Pages\CreateJenisLayanan;
use App\Filament\Admin\Resources\JenisLayananResource\Pages\ListJenisLayanans;
use App\Models\JenisLayanan;
use Database\Seeders\JenisLayananSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('seluruh layanan awal memiliki kategori dan tersebar pada empat kelompok', function () {
    expect(JenisLayanan::whereNull('kategori')->count())->toBe(0);

    $sebaran = JenisLayanan::query()
        ->selectRaw('kategori, count(*) as total')
        ->groupBy('kategori')
        ->pluck('total', 'kategori')
        ->map(fn ($jumlah) => (int) $jumlah)
        ->all();

    expect($sebaran)->toEqual([
        'Keluarga & Catatan Sipil' => 7,
        'Kependudukan & Domisili' => 6,
        'Keterangan Umum' => 5,
        'Keterangan Usaha & Ekonomi' => 2,
    ]);
});

it('seeder mengisi kategori yang kosong tanpa menimpa perubahan Admin', function () {
    JenisLayanan::where('kode', 'SIU')->update(['kategori' => 'Kategori Pilihan Admin']);
    JenisLayanan::where('kode', 'UMM')->update(['kategori' => null]);

    $this->seed(JenisLayananSeeder::class);

    expect(JenisLayanan::where('kode', 'SIU')->value('kategori'))->toBe('Kategori Pilihan Admin');
    expect(JenisLayanan::where('kode', 'UMM')->value('kategori'))->toBe('Keterangan Umum');
    expect(JenisLayanan::count())->toBe(20);
});

it('administrator menetapkan kategori pada layanan baru dan kategori dibatasi 50 karakter', function () {
    $this->actingAs(Skenario::user('admin'));

    Livewire::test(CreateJenisLayanan::class)
        ->fillForm(['kode' => 'KTG', 'nama_layanan' => 'Layanan Berkategori', 'kategori' => 'Kategori Baru', 'aktif' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(JenisLayanan::where('kode', 'KTG')->value('kategori'))->toBe('Kategori Baru');

    Livewire::test(CreateJenisLayanan::class)
        ->fillForm(['kode' => 'KTG2', 'nama_layanan' => 'Layanan Lain', 'kategori' => str_repeat('K', 51)])
        ->call('create')
        ->assertHasFormErrors(['kategori']);

    expect(JenisLayanan::where('kode', 'KTG2')->exists())->toBeFalse();
});

it('daftar layanan dapat disaring berdasarkan kategori', function () {
    $this->actingAs(Skenario::user('admin'));
    $siu = JenisLayanan::where('kode', 'SIU')->first();
    $domu = JenisLayanan::where('kode', 'DOMU')->first();
    $umm = JenisLayanan::where('kode', 'UMM')->first();

    Livewire::test(ListJenisLayanans::class)
        ->filterTable('kategori', 'Keterangan Usaha & Ekonomi')
        ->assertCanSeeTableRecords([$siu, $domu])
        ->assertCanNotSeeTableRecords([$umm]);
});

it('perubahan kategori tercatat pada log aktivitas dengan nilai lama dan baru', function () {
    JenisLayanan::where('kode', 'UMM')->first()->update(['kategori' => 'Kategori Ubahan']);

    $log = Skenario::logTerakhir('Layanan', 'updated');

    expect($log)->not->toBeNull();
    expect($log->properties['attributes']['kategori'])->toBe('Kategori Ubahan');
    expect($log->properties['old']['kategori'])->toBe('Keterangan Umum');
});
