<?php

use App\Models\KodeOtpKataSandi;
use App\Models\PengaturanSitus;
use App\Models\User;
use App\Notifications\KodeOtpKataSandiNotification;
use App\Services\PemulihanAkunService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    PengaturanSitus::lupakan();
    Notification::fake();
});

function kodeOtpTerakhir(string $email): string
{
    $user = User::where('email', $email)->firstOrFail();

    return Notification::sent($user, KodeOtpKataSandiNotification::class)->last()->kode;
}

function mintaKodeOtpUji(TestCase $test, string $email): string
{
    $email = strtolower(trim($email));

    $test->post(route('lupa-kata-sandi.kirim'), ['email' => $email])
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHas('status', PemulihanAkunService::PESAN_DIKIRIM);

    return kodeOtpTerakhir($email);
}

it('menampilkan halaman lupa kata sandi dan mengirim kode OTP 6 digit ke email akun aktif', function () {
    $warga = Skenario::user('warga');

    $this->get(route('lupa-kata-sandi'))
        ->assertOk()
        ->assertSee('Lupa kata sandi?')
        ->assertSee('Kirim Kode OTP');

    $this->post(route('lupa-kata-sandi.kirim'), ['email' => ' Warga@Demo.Test '])
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHas('status', PemulihanAkunService::PESAN_DIKIRIM);

    $kode = kodeOtpTerakhir('warga@demo.test');

    expect($kode)->toMatch('/^\d{6}$/');

    $otp = KodeOtpKataSandi::latest('id')->firstOrFail();

    expect($otp->email)->toBe('warga@demo.test')
        ->and($otp->kode_hash)->not->toBe($kode)
        ->and(Hash::check($kode, $otp->kode_hash))->toBeTrue()
        ->and($otp->percobaan)->toBe(0)
        ->and($otp->dipakai_pada)->toBeNull()
        ->and($otp->kedaluwarsa_pada->between(now()->addMinutes(9), now()->addMinutes(11)))->toBeTrue();

    Notification::assertSentTo($warga, KodeOtpKataSandiNotification::class, function ($notifikasi) use ($kode) {
        return $notifikasi->kode === $kode && $notifikasi->berlakuMenit === PemulihanAkunService::BERLAKU_MENIT;
    });

    $this->get(route('lupa-kata-sandi.verifikasi'))
        ->assertOk()
        ->assertSee('Verifikasi Kode OTP')
        ->assertSee('warga@demo.test')
        ->assertSee('data-kode-otp', false)
        ->assertSee('maxlength="6"', false)
        ->assertSee('autocomplete="one-time-code"', false);
});

it('merender email OTP dengan kode dan identitas situs', function () {
    $warga = Skenario::user('warga');
    PengaturanSitus::ambil()->update([
        'nama_situs' => 'Portal Desa Bojong Uji',
        'nama_instansi' => 'Pemerintah Desa Bojong',
        'telepon' => '021-123456',
    ]);
    PengaturanSitus::lupakan();

    $html = (string) (new KodeOtpKataSandiNotification('654321', 10))
        ->toMail($warga)
        ->render();

    expect($html)
        ->toContain('654321')
        ->toContain('10 menit')
        ->toContain($warga->name)
        ->toContain('Portal Desa Bojong Uji')
        ->toContain('021-123456');
});

it('mengubah kata sandi setelah OTP benar dan menandai kode terpakai', function () {
    $warga = Skenario::user('warga');
    Event::fake([PasswordReset::class]);

    $kode = mintaKodeOtpUji($this, $warga->email);
    $otp = KodeOtpKataSandi::latest('id')->firstOrFail();

    $this->post(route('lupa-kata-sandi.verifikasi.simpan'), [
        'kode' => $kode,
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-baru',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.')
        ->assertSessionMissing('pemulihan_email');

    $warga->refresh();
    $otp->refresh();

    expect(Hash::check('kata-sandi-baru', $warga->password))->toBeTrue()
        ->and(Hash::check('password', $warga->password))->toBeFalse()
        ->and($warga->remember_token)->not->toBeNull()
        ->and($warga->email_verified_at)->not->toBeNull()
        ->and($otp->dipakai_pada)->not->toBeNull();

    Event::assertDispatched(PasswordReset::class, fn (PasswordReset $event) => $event->user->is($warga));

    $this->post(route('login'), ['email' => $warga->email, 'password' => 'kata-sandi-baru'])
        ->assertRedirect('/beranda');
    $this->assertAuthenticated();
});

it('menolak kode OTP yang salah lalu membatasi percobaan berulang', function () {
    $warga = Skenario::user('warga');
    $kode = mintaKodeOtpUji($this, $warga->email);
    $kodeSalah = $kode === '000000' ? '111111' : '000000';

    foreach (range(1, PemulihanAkunService::MAKS_PERCOBAAN) as $ke) {
        $this->from(route('lupa-kata-sandi.verifikasi'))
            ->post(route('lupa-kata-sandi.verifikasi.simpan'), [
                'kode' => $kodeSalah,
                'password' => 'kata-sandi-baru',
                'password_confirmation' => 'kata-sandi-baru',
            ])
            ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
            ->assertSessionHasErrors('kode');
    }

    $otp = KodeOtpKataSandi::latest('id')->firstOrFail();
    expect($otp->percobaan)->toBe(PemulihanAkunService::MAKS_PERCOBAAN);

    $this->from(route('lupa-kata-sandi.verifikasi'))
        ->post(route('lupa-kata-sandi.verifikasi.simpan'), [
            'kode' => $kode,
            'password' => 'kata-sandi-baru',
            'password_confirmation' => 'kata-sandi-baru',
        ])
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHasErrors(['kode' => 'Terlalu banyak percobaan kode OTP. Minta kode OTP baru untuk melanjutkan.']);

    expect(Hash::check('password', $warga->fresh()->password))->toBeTrue();
    $this->assertGuest();
});

it('menolak kode OTP kedaluwarsa dan kode yang sudah dipakai ulang', function () {
    $warga = Skenario::user('warga');
    $kode = mintaKodeOtpUji($this, $warga->email);

    KodeOtpKataSandi::latest('id')->firstOrFail()->forceFill([
        'kedaluwarsa_pada' => now()->subSecond(),
    ])->save();

    $this->from(route('lupa-kata-sandi.verifikasi'))
        ->post(route('lupa-kata-sandi.verifikasi.simpan'), [
            'kode' => $kode,
            'password' => 'kata-sandi-baru',
            'password_confirmation' => 'kata-sandi-baru',
        ])
        ->assertSessionHasErrors('kode');

    expect(Hash::check('password', $warga->fresh()->password))->toBeTrue();

    KodeOtpKataSandi::latest('id')->firstOrFail()->forceFill([
        'kedaluwarsa_pada' => now()->addMinutes(10),
    ])->save();

    $this->post(route('lupa-kata-sandi.verifikasi.simpan'), [
        'kode' => $kode,
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-baru',
    ])->assertRedirect(route('login'));

    $this->withSession(['pemulihan_email' => $warga->email])
        ->from(route('lupa-kata-sandi.verifikasi'))
        ->post(route('lupa-kata-sandi.verifikasi.simpan'), [
            'kode' => $kode,
            'password' => 'kata-sandi-lain',
            'password_confirmation' => 'kata-sandi-lain',
        ])
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHasErrors('kode');

    expect(Hash::check('kata-sandi-baru', $warga->fresh()->password))->toBeTrue();
});

it('memberi respons seragam dan tidak mengirim OTP untuk email tidak terdaftar, nonaktif, atau tanpa peran', function () {
    $warga = Skenario::user('warga');
    $warga->forceFill(['status_akun' => 'nonaktif'])->save();

    $tanpaPeran = User::create([
        'name' => 'Akun Tanpa Peran',
        'email' => 'tanpa.peran@uji.test',
        'no_hp' => '081200000099',
        'status_akun' => 'aktif',
        'password' => 'password',
    ]);

    foreach (['tidak.terdaftar@uji.test', $warga->email, $tanpaPeran->email] as $email) {
        $this->post(route('lupa-kata-sandi.kirim'), ['email' => $email])
            ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
            ->assertSessionHas('status', PemulihanAkunService::PESAN_DIKIRIM)
            ->assertSessionHas('pemulihan_email', $email);
    }

    Notification::assertNothingSent();
    expect(KodeOtpKataSandi::count())->toBe(0);
});

it('membatasi permintaan berulang dan mengirim ulang kode baru setelah jeda', function () {
    $warga = Skenario::user('warga');
    $kodePertama = mintaKodeOtpUji($this, $warga->email);
    $pertama = KodeOtpKataSandi::latest('id')->firstOrFail();

    $this->from(route('lupa-kata-sandi'))
        ->post(route('lupa-kata-sandi.kirim'), ['email' => $warga->email])
        ->assertRedirect(route('lupa-kata-sandi'))
        ->assertSessionHasErrors('email');

    $this->from(route('lupa-kata-sandi.verifikasi'))
        ->post(route('lupa-kata-sandi.kirim-ulang'))
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHasErrors('email');

    Notification::assertSentToTimes($warga, KodeOtpKataSandiNotification::class, 1);
    expect(KodeOtpKataSandi::count())->toBe(1);

    $this->travel(61)->seconds();

    $this->post(route('lupa-kata-sandi.kirim-ulang'))
        ->assertRedirect(route('lupa-kata-sandi.verifikasi'))
        ->assertSessionHas('status', PemulihanAkunService::PESAN_DIKIRIM);

    $kedua = KodeOtpKataSandi::latest('id')->firstOrFail();
    $kodeKedua = Notification::sent($warga, KodeOtpKataSandiNotification::class)->last()->kode;

    expect($kedua->id)->not->toBe($pertama->id)
        ->and($pertama->fresh()->dipakai_pada)->not->toBeNull()
        ->and($kedua->dipakai_pada)->toBeNull()
        ->and($kodeKedua)->toMatch('/^\d{6}$/');

    Notification::assertSentToTimes($warga, KodeOtpKataSandiNotification::class, 2);

    $this->post(route('lupa-kata-sandi.verifikasi.simpan'), [
        'kode' => $kodeKedua,
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-baru',
    ])->assertRedirect(route('login'));

    expect(Hash::check('kata-sandi-baru', $warga->fresh()->password))->toBeTrue()
        ->and($kodePertama)->toMatch('/^\d{6}$/');
});

it('memvalidasi kode OTP, kata sandi baru, dan sesi verifikasi', function () {
    $this->get(route('lupa-kata-sandi.verifikasi'))
        ->assertRedirect(route('lupa-kata-sandi'))
        ->assertSessionHasErrors('email');

    $this->post(route('lupa-kata-sandi.kirim-ulang'))
        ->assertRedirect(route('lupa-kata-sandi'))
        ->assertSessionHasErrors('email');

    $warga = Skenario::user('warga');
    $kode = mintaKodeOtpUji($this, $warga->email);

    $this->from(route('lupa-kata-sandi.verifikasi'))
        ->post(route('lupa-kata-sandi.verifikasi.simpan'), [
            'kode' => 'abc',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])
        ->assertSessionHasErrors(['kode', 'password']);

    expect(Hash::check('password', $warga->fresh()->password))->toBeTrue();

    $this->post(route('lupa-kata-sandi.verifikasi.simpan'), [
        'kode' => $kode,
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-beda',
    ])->assertSessionHasErrors('password');

    expect(Hash::check('password', $warga->fresh()->password))->toBeTrue()
        ->and(KodeOtpKataSandi::latest('id')->firstOrFail()->percobaan)->toBe(0);
});

it('mengalihkan pengguna yang sudah masuk dari halaman pemulihan', function () {
    $warga = Skenario::user('warga');

    $this->actingAs($warga)->get(route('lupa-kata-sandi'))->assertRedirect(route('beranda'));
    $this->actingAs($warga)->get(route('lupa-kata-sandi.verifikasi'))->assertRedirect(route('beranda'));
    $this->actingAs($warga)->post(route('lupa-kata-sandi.kirim'), ['email' => 'petugas@demo.test'])
        ->assertRedirect(route('beranda'));

    Notification::assertNothingSent();
});
