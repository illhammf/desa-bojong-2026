<?php

use App\Filament\Admin\Resources\LogAktivitasResource;
use App\Filament\Admin\Resources\LogAktivitasResource\Pages\ListLogAktivitas;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->sa = Skenario::user('superadmin');
    $this->petugas = Skenario::user('petugas');
});

it('Super Admin melihat daftar aktivitas lengkap dengan pelakunya (FR-49)', function () {
    $a = activity('Autentikasi')->causedBy($this->petugas)->event('login')->log('Masuk ke sistem');
    $b = activity('Layanan')->event('updated')->log('Layanan diubah tanpa pelaku');

    $this->actingAs($this->sa);

    Livewire::test(ListLogAktivitas::class)
        ->assertCanSeeTableRecords([$a, $b])
        ->assertSee($this->petugas->name)
        ->assertSee('Masuk ke sistem')
        ->assertSee('Sistem / tamu');
});

it('daftar aktivitas dapat disaring berdasarkan kategori dan peristiwa', function () {
    $login = activity('Autentikasi')->event('login')->log('Masuk');
    $ubah = activity('Layanan')->event('updated')->log('Ubah layanan');

    $this->actingAs($this->sa);

    Livewire::test(ListLogAktivitas::class)
        ->filterTable('log_name', 'Autentikasi')
        ->assertCanSeeTableRecords([$login])
        ->assertCanNotSeeTableRecords([$ubah]);

    Livewire::test(ListLogAktivitas::class)
        ->filterTable('event', 'updated')
        ->assertCanSeeTableRecords([$ubah])
        ->assertCanNotSeeTableRecords([$login]);
});

it('daftar aktivitas dapat disaring berdasarkan rentang tanggal', function () {
    $lama = activity('Uji')->log('Aktivitas lama');
    $lama->forceFill(['created_at' => now()->subDays(10)])->save();
    $baru = activity('Uji')->log('Aktivitas baru');

    $this->actingAs($this->sa);

    Livewire::test(ListLogAktivitas::class)
        ->filterTable('tanggal', ['dari' => now()->subDays(2)->toDateString(), 'sampai' => null])
        ->assertCanSeeTableRecords([$baru])
        ->assertCanNotSeeTableRecords([$lama]);
});

it('log aktivitas hanya-baca: tidak ada halaman tambah atau ubah, dan tidak ada tombol hapus (FR-51)', function () {
    $log = activity('Uji')->log('Contoh');

    $this->actingAs($this->sa);

    expect(array_keys(LogAktivitasResource::getPages()))->toEqual(['index']);
    expect(LogAktivitasResource::canCreate())->toBeFalse();

    Livewire::test(ListLogAktivitas::class)
        ->assertTableActionExists('view')
        ->assertTableActionDoesNotExist('delete')
        ->assertTableActionDoesNotExist('edit');
});

it('halaman log aktivitas tertutup bagi selain Super Admin', function (string $peran) {
    $this->actingAs(Skenario::user($peran));

    Livewire::test(ListLogAktivitas::class)->assertForbidden();
})->with(['admin', 'petugas', 'warga']);
