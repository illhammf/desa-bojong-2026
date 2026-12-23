<?php

use App\Models\Masyarakat;
use App\Models\PengaturanSitus;
use App\Models\User;
use App\Services\AutentikasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    PengaturanSitus::lupakan();
    config([
        'services.google.client_id' => 'client-id-uji',
        'services.google.client_secret' => 'client-secret-uji',
        'services.google.redirect' => 'https://desa-bojong.test/auth/google/callback',
    ]);
});

function penggunaGoogleUji(array $ganti = []): SocialiteUser
{
    return SocialiteUser::fake(array_merge([
        'id' => 'google-sub-123',
        'name' => 'Warga Google',
        'email' => 'warga@demo.test',
        'email_verified' => true,
    ], $ganti));
}

it('mengarahkan login Google ke akun Google dengan prompt pemilih akun', function () {
    $respons = $this->get(route('google.redirect'));

    $respons->assertRedirect();
    $lokasi = (string) $respons->headers->get('Location');

    expect($lokasi)
        ->toContain('https://accounts.google.com/o/oauth2/auth')
        ->toContain('client_id=client-id-uji')
        ->toContain('prompt=select_account')
        ->toContain('redirect_uri='.rawurlencode('https://desa-bojong.test/auth/google/callback'))
        ->toContain('scope=');
});

it('menolak callback Google saat kredensial belum diatur', function () {
    config([
        'services.google.client_id' => null,
        'services.google.client_secret' => null,
    ]);

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
});

it('masuk ke akun yang sudah terdaftar dan menautkan google_id', function (string $email, string $tujuan) {
    $user = User::where('email', $email)->firstOrFail();

    Socialite::fake('google', penggunaGoogleUji(['email' => ' '.strtoupper($email).' ']));

    $this->get(route('google.callback'))->assertRedirect($tujuan);

    $this->assertAuthenticatedAs($user);
    $user->refresh();

    expect($user->google_id)->toBe('google-sub-123')
        ->and($user->email_verified_at)->not->toBeNull();
})->with([
    'masyarakat' => ['warga@demo.test', AutentikasiService::TUJUAN_MASYARAKAT],
    'petugas' => ['petugas@demo.test', AutentikasiService::TUJUAN_PANEL],
]);

it('mengenali akun lewat google_id meski email Google berubah', function () {
    $warga = Skenario::user('warga');
    $warga->forceFill(['google_id' => 'google-sub-123'])->save();

    Socialite::fake('google', penggunaGoogleUji(['email' => 'email.baru@google.test']));

    $this->get(route('google.callback'))->assertRedirect(AutentikasiService::TUJUAN_MASYARAKAT);

    $this->assertAuthenticatedAs($warga);
});

it('mengarahkan email Google baru ke pendaftaran dan mendaftarkan akun tanpa kata sandi', function () {
    Socialite::fake('google', penggunaGoogleUji([
        'id' => 'google-baru-456',
        'name' => 'Warga Baru Google',
        'email' => 'Warga.Baru@Google.Test',
    ]));

    $this->get(route('google.callback'))
        ->assertRedirect(route('daftar'))
        ->assertSessionHas('google_baru', true)
        ->assertSessionHas('pendaftaran_google', [
            'google_id' => 'google-baru-456',
            'nama' => 'Warga Baru Google',
            'email' => 'warga.baru@google.test',
        ]);

    $this->assertGuest();

    $this->get(route('daftar'))
        ->assertOk()
        ->assertSee('Lengkapi Pendaftaran Google')
        ->assertSee('warga.baru@google.test');

    $this->post(route('daftar.proses'), [
        'nama' => 'Warga Baru Google',
        'nik' => '3603192008850088',
        'alamat' => 'Kp. Bojong Baru RT 002/RW 003',
        'email' => 'email.palsu@uji.test',
        'no_hp' => '081234567893',
        'pernyataan' => '1',
    ])->assertRedirect(route('beranda'));

    $this->assertAuthenticated();
    $user = User::where('email', 'warga.baru@google.test')->firstOrFail();

    expect($user->google_id)->toBe('google-baru-456')
        ->and($user->email_verified_at)->not->toBeNull()
        ->and($user->hasRole('masyarakat'))->toBeTrue()
        ->and(Masyarakat::where('user_id', $user->id)->value('nik'))->toBe('3603192008850088')
        ->and(Hash::check('', $user->password))->toBeFalse();

    $this->assertDatabaseMissing('users', ['email' => 'email.palsu@uji.test']);
});

it('menolak email Google yang belum diverifikasi', function () {
    $warga = Skenario::user('warga');

    Socialite::fake('google', penggunaGoogleUji(['email_verified' => false]));

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
    expect($warga->fresh()->google_id)->toBeNull();
});

it('menolak data Google tanpa email atau id', function () {
    Socialite::fake('google', penggunaGoogleUji(['email' => '', 'id' => '']));

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
});

it('menolak akun nonaktif atau tanpa peran yang masuk melalui Google', function (string $kasus) {
    $warga = Skenario::user('warga');

    if ($kasus === 'nonaktif') {
        $warga->forceFill(['status_akun' => 'nonaktif'])->save();
    } else {
        $warga->syncRoles([]);
        $warga->unsetRelation('roles');
    }

    Socialite::fake('google', penggunaGoogleUji());

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
    expect($warga->fresh()->google_id)->toBeNull();
})->with(['nonaktif', 'tanpa peran']);

it('menolak email yang sudah terhubung ke akun Google lain', function () {
    $warga = Skenario::user('warga');
    $warga->forceFill(['google_id' => 'google-lama'])->save();

    Socialite::fake('google', penggunaGoogleUji());

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
    expect($warga->fresh()->google_id)->toBe('google-lama');
});

it('memberi pesan aman saat Google menolak atau gagal menghubungi layanan', function () {
    Socialite::fake('google', function () {
        throw new RuntimeException('akses ditolak pengguna');
    });

    $this->get(route('google.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
});

it('menolak pendaftaran Google bila google_id sudah dipakai akun lain', function () {
    $warga = Skenario::user('warga');
    $warga->forceFill(['google_id' => 'google-terpakai'])->save();

    $this->withSession(['pendaftaran_google' => [
        'google_id' => 'google-terpakai',
        'nama' => 'Warga Lain',
        'email' => 'warga.lain@uji.test',
    ]])
        ->from(route('daftar'))
        ->post(route('daftar.proses'), [
            'nama' => 'Warga Lain',
            'nik' => '3603192008850077',
            'alamat' => 'Kp. Bojong Lain RT 001/RW 001',
            'email' => 'warga.lain@uji.test',
            'no_hp' => '081234567894',
            'pernyataan' => '1',
        ])
        ->assertRedirect(route('daftar'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
    expect(User::where('email', 'warga.lain@uji.test')->exists())->toBeFalse();
});
