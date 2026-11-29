<?php

use App\Enums\StatusPermohonan as S;
use App\Filament\Admin\Resources\PermohonanResource\Pages\ViewPermohonan;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

/*
 * BRD BR-19 s.d. BR-23: sistem tidak membuat, menerbitkan, maupun menyediakan unduhan surat.
 * Surat diambil langsung di Balai Desa Bojong (tanda tangan basah dan stempel).
 */
beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('tidak ada rute untuk membuat, mencetak, atau mengunduh surat', function () {
    $mencurigakan = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($rute) => $rute->uri() . ' ' . ($rute->getName() ?? ''))
        ->filter(fn (string $rute) => preg_match('/surat|cetak|print|unduh/i', $rute) === 1)
        ->values()
        ->all();

    expect($mencurigakan)->toBe([]);
});

it('basis data tidak memiliki tempat menyimpan surat hasil', function () {
    foreach (['permohonan', 'dokumen', 'riwayat_status', 'isian_permohonan'] as $tabel) {
        $mencurigakan = array_values(array_filter(
            Schema::getColumnListing($tabel),
            fn (string $kolom) => preg_match('/surat|hasil|output/i', $kolom) === 1
        ));

        expect($mencurigakan)->toBe([], "kolom mencurigakan pada tabel {$tabel}");
    }
});

it('detail permohonan bagi petugas hanya menyediakan aksi perubahan status, tanpa pembuatan atau unduhan surat', function () {
    $p = Skenario::ajukanSiu();
    $this->actingAs(Skenario::user('petugas'));

    foreach ([S::Diajukan, S::DalamPemeriksaan, S::Diproses, S::SiapDiambil] as $status) {
        Skenario::paksaStatus($p, $status);

        $aksi = collect(Livewire::test(ViewPermohonan::class, ['record' => $p->getRouteKey()])->instance()->getCachedHeaderActions())
            ->map(fn ($tindakan) => $tindakan->getName())
            ->values()
            ->all();

        expect(array_diff($aksi, ['mulaiPemeriksaan', 'mintaPerbaikan', 'proses', 'siapDiambil']))->toBe([]);
    }
});
