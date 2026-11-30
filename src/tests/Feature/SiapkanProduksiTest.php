<?php

use App\Models\JenisLayanan;
use App\Models\PengaturanSitus;
use App\Models\Permohonan;
use App\Models\Persyaratan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

/*
 * app:siapkan-produksi: basis data produksi yang kosong tidak punya peran, izin, layanan, maupun Super Admin
 * (project:init tidak berjalan di produksi). Seluruh pengujian di sini berjalan TANPA $this->seed().
 */
function opsiSiapkan(array $ganti = []): array
{
    return array_merge([
        '--nama' => 'Kepala Desa Bojong',
        '--email' => 'kades@desabojong.go.id',
        '--no-hp' => '081234567890',
    ], $ganti);
}

it('menyiapkan basis data kosong: data acuan terisi, tanpa akun demo, dan Super Admin pertama dibuat', function () {
    $sandi = 'Kata-Sandi-Kuat-2026';

    $this->artisan('app:siapkan-produksi', opsiSiapkan())
        ->expectsQuestion('Kata sandi (minimal 12 karakter)', $sandi)
        ->expectsQuestion('Ulangi kata sandi', $sandi)
        ->expectsOutputToContain('Basis data siap untuk produksi')
        ->doesntExpectOutputToContain($sandi)
        ->assertExitCode(0);

    expect(Role::pluck('name')->sort()->values()->all())->toEqual(['admin', 'masyarakat', 'petugas', 'super_admin']);
    expect(JenisLayanan::count())->toBe(20);
    expect(Persyaratan::count())->toBe(51);
    expect(PengaturanSitus::count())->toBe(1);
    expect(Permohonan::count())->toBe(0);

    expect(User::count())->toBe(1);
    $akun = User::first();
    expect($akun->email)->toBe('kades@desabojong.go.id');
    expect($akun->status_akun)->toBe('aktif');
    expect($akun->getRoleNames()->all())->toEqual(['super_admin']);
    expect($akun->password)->not->toBe($sandi);
    expect(Hash::check($sandi, $akun->password))->toBeTrue();
    expect(User::where('email', 'like', '%@demo.test')->count())->toBe(0);
});

it('menolak berjalan bila basis data sudah berisi akun, tanpa mengubah apa pun', function () {
    $this->seed();
    $sebelum = [User::count(), Role::count(), JenisLayanan::count()];

    $this->artisan('app:siapkan-produksi', opsiSiapkan())
        ->expectsOutputToContain('sudah berisi akun')
        ->assertExitCode(1);

    expect([User::count(), Role::count(), JenisLayanan::count()])->toEqual($sebelum);
});

it('menolak masukan yang tidak sah dan tidak mengisi apa pun (semua atau tidak sama sekali)', function (array $ganti, string $sandi, string $ulang, string $pesan) {
    $this->artisan('app:siapkan-produksi', opsiSiapkan($ganti))
        ->expectsQuestion('Kata sandi (minimal 12 karakter)', $sandi)
        ->expectsQuestion('Ulangi kata sandi', $ulang)
        ->expectsOutputToContain($pesan)
        ->assertExitCode(1);

    expect(User::count())->toBe(0);
    expect(Role::count())->toBe(0);
    expect(JenisLayanan::count())->toBe(0);
})->with([
    'kata sandi pendek' => [[], 'Pendek-1', 'Pendek-1', 'minimal 12'],
    'konfirmasi tidak sama' => [[], 'Kata-Sandi-Kuat-2026', 'Kata-Sandi-Kuat-2027', 'Konfirmasi kata sandi'],
    'email berdomain demo' => [['--email' => 'sa@demo.test'], 'Kata-Sandi-Kuat-2026', 'Kata-Sandi-Kuat-2026', 'domain demo'],
    'email tidak valid' => [['--email' => 'bukan-email'], 'Kata-Sandi-Kuat-2026', 'Kata-Sandi-Kuat-2026', 'Email tidak valid'],
    'nomor tidak valid' => [['--no-hp' => '12345'], 'Kata-Sandi-Kuat-2026', 'Kata-Sandi-Kuat-2026', 'Nomor seluler'],
    'kata sandi sama dengan email' => [['--email' => 'kepaladesa@desabojong.go.id'], 'kepaladesa@desabojong.go.id', 'kepaladesa@desabojong.go.id', 'tidak boleh sama'],
]);
