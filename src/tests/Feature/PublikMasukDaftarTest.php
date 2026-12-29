<?php

use App\Models\Masyarakat;
use App\Models\PengaturanSitus;
use App\Models\User;
use App\Services\AutentikasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/*
 * Halaman publik irisan 1: Masuk, Daftar, Keluar, dan beranda warga sementara. Aturan bisnis diuji pada
 * AutentikasiServiceTest dan RegistrasiServiceTest, di sini yang diuji adalah halaman dan rutenya.
 */
function aturSitusPublik(array $nilai = []): void
{
    // Memo statis bertahan antar tes dalam satu proses, sedangkan basis data diulang tiap tes.
    PengaturanSitus::lupakan();

    PengaturanSitus::ambil()->update(array_merge([
        'nama_situs' => 'Sistem Pelayanan Administrasi Desa Bojong',
        'tagline' => 'Layanan Mandiri Warga Desa',
        'nama_instansi' => 'Pemerintah Desa Bojong',
        'alamat_kantor' => 'Jl. Raya Bojong No. 01, Kecamatan Cikupa',
        'kode_pos' => '15710',
        'telepon' => null,
        'whatsapp' => null,
        'email' => 'pelayanan@desabojong.example',
        'jam_layanan' => "Senin - Kamis: 08.00 - 15.00 WIB\nJumat: 08.00 - 11.30 WIB\nSabtu - Minggu / Hari Libur: Tutup",
        'teks_footer' => 'Pemerintah Desa Bojong. Hak Cipta Dilindungi Undang-Undang.',
    ], $nilai));

    PengaturanSitus::lupakan();
}

function masukanDaftarValid(array $ganti = []): array
{
    return array_merge([
        'nama' => 'Siti Aminah',
        'nik' => '3603192008850099',
        'alamat' => 'Kp. Bojong Jaya RT 001/RW 002, Desa Bojong',
        'email' => 'siti.baru@uji.test',
        'no_hp' => '081234567891',
        'password' => 'rahasia-123',
        'password_confirmation' => 'rahasia-123',
        'pernyataan' => '1',
    ], $ganti);
}

beforeEach(function () {
    $this->seed();
    aturSitusPublik();
});

// --- Tampilan ---------------------------------------------------------------------------------------------------

it('menampilkan halaman Masuk dengan data dari pengaturan situs', function () {
    $this->get('/masuk')
        ->assertOk()
        ->assertSee('<html lang="id">', false)
        ->assertSee('Masuk Warga')
        ->assertSee('Sistem Pelayanan Administrasi Desa Bojong')
        ->assertSee('Layanan Mandiri Warga Desa')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('data-lihat-sandi="password"', false)
        ->assertSee('aria-pressed="false"', false)
        ->assertSee('Daftar Akun')
        ->assertSee('Peringatan keamanan dan privasi')
        ->assertSee('dipantau administrator')
        ->assertSee('Data pribadi Anda bersifat privat')
        ->assertSee('© '.date('Y'))
        ->assertDontSee('Lupa Kata Sandi')
        ->assertDontSee('NIK atau');
});

it('halaman Masuk hanya memuat identitas dan tagline di sidebar tanpa jam, alamat, atau kontak', function () {
    $this->get('/masuk')
        ->assertOk()
        ->assertDontSee('Bantuan Teknis')
        ->assertDontSee('Jadwal Operasional Loket')
        ->assertDontSee('auth-poin', false)
        ->assertDontSee('auth-jadwal', false);

    aturSitusPublik(['telepon' => '(021) 5961234', 'whatsapp' => '081200001111']);

    $this->get('/masuk')
        ->assertOk()
        ->assertDontSee('Bantuan Teknis')
        ->assertDontSee('Telepon: (021) 5961234')
        ->assertDontSee('WhatsApp: 081200001111')
        ->assertDontSee('auth-alamat', false)
        ->assertDontSee('auth-kontak', false);
});

it('menampilkan halaman Daftar dengan seluruh isian dan tanpa janji yang tidak ada di BRD', function () {
    $this->get('/daftar')
        ->assertOk()
        ->assertSee('Daftar Akun Masyarakat')
        ->assertSee('name="nama"', false)
        ->assertSee('name="nik"', false)
        ->assertSee('name="alamat"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="no_hp"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('data-lihat-sandi="password"', false)
        ->assertSee('data-lihat-sandi="password_confirmation"', false)
        ->assertSee('name="pernyataan"', false)
        ->assertSee('diambil di Balai Desa dengan cap dan tanda tangan basah')
        ->assertDontSee('Dukcapil')
        ->assertDontSee('notifikasi')
        ->assertDontSee('Akun Berhasil Dibuat');
});

it('mengosongkan semua isian opsional tanpa merusak halaman', function () {
    aturSitusPublik(['tagline' => null, 'alamat_kantor' => null, 'kode_pos' => null, 'email' => null, 'jam_layanan' => null]);

    $this->get('/masuk')->assertOk()->assertDontSee('Jadwal Operasional Loket')->assertDontSee('auth-jadwal', false)->assertDontSee('auth-poin', false);
    $this->get('/daftar')->assertOk();
});

it('menampilkan isi pengaturan sebagai teks, bukan sebagai kode', function () {
    aturSitusPublik(['nama_instansi' => '<script>alert(1)</script>']);

    $this->get('/masuk')
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});

it('menyediakan berkas CSS dan JavaScript halaman publik', function () {
    expect(file_exists(public_path('css/publik.css')))->toBeTrue();
    expect(file_exists(public_path('js/publik.js')))->toBeTrue();
});

it('mengalihkan alamat lama /login ke /masuk', function () {
    $this->get('/login')->assertRedirect('/masuk');
});

// --- Masuk ------------------------------------------------------------------------------------------------------

it('mengarahkan setiap peran ke halaman tujuannya setelah masuk', function (string $email, string $tujuan) {
    $this->post('/masuk', ['email' => $email, 'password' => 'password'])->assertRedirect($tujuan);

    $this->assertAuthenticated();
})->with([
    'masyarakat' => ['warga@demo.test', '/beranda'],
    'petugas' => ['petugas@demo.test', '/admin'],
    'administrator' => ['admin@demo.test', '/admin'],
    'super admin' => ['superadmin@demo.test', '/admin'],
]);

it('memberi pesan yang sama untuk kata sandi salah dan email tidak dikenal, dan tidak mengembalikan kata sandi', function () {
    foreach (['warga@demo.test' => 'salah-sekali', 'tidak.ada@demo.test' => 'password'] as $email => $sandi) {
        $this->from('/masuk')->post('/masuk', ['email' => $email, 'password' => $sandi])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors(['email' => AutentikasiService::PESAN_GAGAL]);

        $this->assertGuest();
    }

    $this->from('/masuk')->post('/masuk', ['email' => 'warga@demo.test', 'password' => 'salah-sekali']);

    $this->get('/masuk')
        ->assertSee(AutentikasiService::PESAN_GAGAL)
        ->assertSee('value="warga@demo.test"', false)
        ->assertDontSee('salah-sekali');
});

it('memberi pesan yang sama pada akun nonaktif', function () {
    User::where('email', 'warga@demo.test')->update(['status_akun' => 'nonaktif']);

    $this->from('/masuk')->post('/masuk', ['email' => 'warga@demo.test', 'password' => 'password'])
        ->assertRedirect('/masuk')
        ->assertSessionHasErrors(['email' => AutentikasiService::PESAN_GAGAL]);

    $this->assertGuest();
});

it('meminta isian wajib dan mengabaikan masukan yang bukan teks', function () {
    $this->from('/masuk')->post('/masuk', ['email' => '', 'password' => ''])
        ->assertSessionHasErrors(['email', 'password']);

    $this->from('/masuk')->post('/masuk', ['email' => ['x'], 'password' => ['y']])
        ->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

it('membatasi percobaan masuk yang gagal berulang', function () {
    foreach (range(1, AutentikasiService::MAKS_PERCOBAAN) as $ke) {
        $this->from('/masuk')->post('/masuk', ['email' => 'warga@demo.test', 'password' => 'salah-'.$ke]);
    }

    $this->from('/masuk')->post('/masuk', ['email' => 'warga@demo.test', 'password' => 'password'])
        ->assertRedirect('/masuk');

    $this->get('/masuk')->assertSee('Terlalu banyak percobaan masuk');
    $this->assertGuest();
});

it('mengalihkan pengguna yang sudah masuk dari halaman Masuk dan Daftar', function () {
    $this->actingAs(User::where('email', 'warga@demo.test')->first());
    $this->get('/masuk')->assertRedirect('/beranda');
    $this->get('/daftar')->assertRedirect('/beranda');

    $this->actingAs(User::where('email', 'petugas@demo.test')->first());
    $this->get('/masuk')->assertRedirect('/admin');
});

it('keluar mengakhiri sesi dan kembali ke halaman Masuk dengan pesan', function () {
    $this->actingAs(User::where('email', 'warga@demo.test')->first());

    $this->post('/keluar')->assertRedirect('/masuk');
    $this->assertGuest();

    $this->get('/masuk')->assertSee('Anda telah keluar dari akun.');
});

it('hanya pengguna yang masuk yang dapat keluar', function () {
    $this->post('/keluar')->assertRedirect('/masuk');
});

// --- Daftar -----------------------------------------------------------------------------------------------------

it('mendaftarkan warga, menampilkan dialog sukses, dan tidak masuk otomatis', function () {
    $this->from('/daftar')->post('/daftar', masukanDaftarValid())
        ->assertRedirect('/daftar')
        ->assertSessionHas('akun_dibuat', 'siti.baru@uji.test');

    $this->assertGuest();

    $akun = User::where('email', 'siti.baru@uji.test')->firstOrFail();
    expect($akun->getRoleNames()->all())->toEqual(['masyarakat']);
    expect(Masyarakat::where('user_id', $akun->id)->value('nik'))->toBe('3603192008850099');

    $this->get('/daftar')
        ->assertOk()
        ->assertSee('Akun Berhasil Dibuat!')
        ->assertSee('siti.baru@uji.test')
        ->assertSee('Masuk Sekarang');

    // Dialog hanya tampil sekali.
    $this->get('/daftar')->assertDontSee('Akun Berhasil Dibuat!');
});

it('akun hasil pendaftaran dapat masuk', function () {
    $this->post('/daftar', masukanDaftarValid());

    $this->post('/masuk', ['email' => 'siti.baru@uji.test', 'password' => 'rahasia-123'])->assertRedirect('/beranda');
    $this->assertAuthenticated();
});

it('menolak pendaftaran kosong dengan pesan pada tiap isian', function () {
    $this->from('/daftar')->post('/daftar', [])
        ->assertRedirect('/daftar')
        ->assertSessionHasErrors(['nama', 'nik', 'alamat', 'email', 'no_hp', 'password', 'pernyataan']);

    $this->get('/daftar')
        ->assertSee('NIK wajib diisi.')
        ->assertSee('Pernyataan kebenaran data harus disetujui.')
        ->assertSee('isian yang perlu diperbaiki');

    expect(User::where('email', 'siti.baru@uji.test')->exists())->toBeFalse();
});

it('mempertahankan isian yang sudah diketik tetapi tidak pernah kata sandinya', function () {
    $this->from('/daftar')->post('/daftar', masukanDaftarValid(['nik' => '123', 'password' => 'rahasia-123', 'password_confirmation' => 'beda-sekali']))
        ->assertSessionHasErrors(['nik', 'password']);

    $this->get('/daftar')
        ->assertSee('value="Siti Aminah"', false)
        ->assertSee('value="siti.baru@uji.test"', false)
        ->assertSee('NIK harus berupa 16 digit angka.')
        ->assertSee('Konfirmasi kata sandi tidak sama.')
        ->assertDontSee('rahasia-123')
        ->assertDontSee('beda-sekali');
});

it('menolak NIK dan email yang sudah terdaftar', function () {
    $this->from('/daftar')->post('/daftar', masukanDaftarValid(['nik' => '3603192008850003', 'email' => 'warga@demo.test']))
        ->assertSessionHasErrors(['nik', 'email']);

    $this->get('/daftar')
        ->assertSee('NIK sudah terdaftar pada akun lain.')
        ->assertSee('Email sudah digunakan.');
});

it('membatasi laju pendaftaran per alamat IP', function () {
    foreach (range(1, 10) as $ke) {
        $this->post('/daftar', [])->assertRedirect();
    }

    $this->post('/daftar', [])->assertStatus(429);
});

// --- Beranda warga sementara ------------------------------------------------------------------------------------

it('beranda warga menyapa warga yang masuk', function () {
    $this->actingAs(User::where('email', 'warga@demo.test')->first());

    $this->get('/beranda')->assertOk()->assertSee('Selamat Datang, Ahmad Subagja')->assertSee('Keluar');
});

it('beranda warga mengarahkan pengunjung ke Masuk dan pengelola ke panelnya', function () {
    $this->get('/beranda')->assertRedirect('/masuk');

    $this->actingAs(User::where('email', 'petugas@demo.test')->first());
    $this->get('/beranda')->assertRedirect('/admin');
});

it('beranda warga menolak akun yang dinonaktifkan di tengah sesi', function () {
    $warga = User::where('email', 'warga@demo.test')->first();
    $this->actingAs($warga);
    $warga->update(['status_akun' => 'nonaktif']);

    $this->get('/beranda')->assertRedirect('/masuk');
});

it('formulir daftar terbagi tiga tahap tetapi tetap utuh tanpa JavaScript', function () {
    aturSitusPublik();

    $isi = $this->get('/daftar')
        ->assertOk()
        ->assertSeeInOrder(['Data diri sesuai KTP', 'name="nik"', 'Kontak yang bisa dihubungi', 'name="no_hp"', 'Kata sandi untuk masuk', 'name="pernyataan"', 'data-tombol-daftar'], false)
        ->getContent();

    // Penanda tahap dan tombol Lanjut baru dimunculkan js/daftar.js, sedangkan tombol kirim selalu ada.
    expect(substr_count($isi, 'data-tahap>'))->toBe(3)
        ->and($isi)->toMatch('/data-penanda-tahap[^>]*hidden/')
        ->toMatch('/data-tahap-lanjut hidden/')
        ->not->toMatch('/data-tombol-daftar[^>]*hidden/');
});
