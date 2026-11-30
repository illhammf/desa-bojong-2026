<?php

use BezhanSalleh\FilamentShield\Resources\RoleResource\Pages\CreateRole;
use BezhanSalleh\FilamentShield\Resources\RoleResource\Pages\EditRole;
use BezhanSalleh\FilamentShield\Resources\RoleResource\Pages\ListRoles;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

/*
 * Halaman Peran (Shield). Pengguna harus MENDAPAT pesan, bukan hanya penolakan diam-diam (temuan uji penerimaan
 * manual: galat berkunci 'name' tidak cocok dengan kolom formulir 'data.name' sehingga tidak pernah tampil).
 */
function judulNotifikasiPeran(): array
{
    return collect(session('filament.notifications', []))
        ->map(fn ($n) => is_array($n) ? (string) ($n['title'] ?? '') : '')
        ->values()
        ->all();
}

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(Skenario::user('superadmin'));
    session()->forget('filament.notifications');
});

it('menolak ganti nama peran inti dengan pesan pada kolom Nama', function () {
    $inti = Role::findByName('petugas');

    Livewire::test(EditRole::class, ['record' => $inti->getRouteKey()])
        ->fillForm(['name' => 'petugas-baru'])
        ->call('save')
        ->assertHasErrors(['data.name']);

    expect(Role::find($inti->id)->name)->toBe('petugas');
});

it('menolak hapus peran inti lewat tombol Hapus dengan notifikasi', function () {
    $inti = Role::findByName('petugas');

    Livewire::test(EditRole::class, ['record' => $inti->getRouteKey()])->callAction(DeleteAction::class);

    expect(Role::where('id', $inti->id)->exists())->toBeTrue();
    expect(judulNotifikasiPeran())->toContain('Peran inti tidak dapat dihapus');
    expect(judulNotifikasiPeran())->not->toContain('Data berhasil dihapus');
});

it('menolak hapus massal yang memuat peran inti: tidak satu pun peran terhapus, dengan notifikasi', function () {
    $inti = Role::findByName('admin');
    $biasa = Role::create(['name' => 'peran_biasa', 'guard_name' => 'web']);

    Livewire::test(ListRoles::class)->callTableBulkAction('delete', [$inti, $biasa]);

    expect(Role::where('id', $inti->id)->exists())->toBeTrue();
    expect(Role::where('id', $biasa->id)->exists())->toBeTrue();
    expect(judulNotifikasiPeran())->toContain('Peran inti tidak dapat dihapus');
});

it('peran biasa tetap dapat dibuat dan dihapus, masing-masing dengan notifikasi berhasil', function () {
    Livewire::test(CreateRole::class)
        ->fillForm(['name' => 'peran_uji', 'guard_name' => 'web'])
        ->call('create');

    $baru = Role::where('name', 'peran_uji')->first();
    expect($baru)->not->toBeNull();
    expect(judulNotifikasiPeran())->toContain('Data berhasil dibuat');

    session()->forget('filament.notifications');

    Livewire::test(EditRole::class, ['record' => $baru->getRouteKey()])->callAction(DeleteAction::class);

    expect(Role::where('name', 'peran_uji')->exists())->toBeFalse();
    expect(judulNotifikasiPeran())->toContain('Data berhasil dihapus');
});
