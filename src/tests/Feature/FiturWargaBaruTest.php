<?php

use App\Enums\JenisDokumenWarga;
use App\Models\DokumenWarga;
use App\Models\PengaturanSitus;
use App\Models\User;
use App\Services\PengajuanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('local');
    Storage::fake('public');
});

it('menyimpan dokumen pribadi dan hanya membukanya untuk pemilik', function () {
    $warga = Skenario::user('warga');

    $this->actingAs($warga)
        ->post(route('berkas.simpan'), [
            'jenis_dokumen' => 'ktp',
            'label' => 'KTP Kepala Keluarga',
            'nomor_dokumen' => '3203000000000001',
            'berkas' => UploadedFile::fake()->create('ktp.pdf', 120, 'application/pdf'),
        ])
        ->assertRedirect(route('berkas.index'));

    $dokumen = DokumenWarga::firstOrFail();
    expect($dokumen->user_id)->toBe($warga->id)
        ->and($dokumen->jenis())->toBe(JenisDokumenWarga::Ktp)
        ->and($dokumen->label)->toBe('KTP Kepala Keluarga');
    Storage::disk('local')->assertExists($dokumen->lokasi_file);

    $this->actingAs($warga)
        ->get(route('berkas.tampil', $dokumen))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $this->actingAs(Skenario::user('petugas'))
        ->get(route('berkas.tampil', $dokumen))
        ->assertForbidden();

    $this->actingAs($warga)
        ->delete(route('berkas.hapus', $dokumen))
        ->assertRedirect(route('berkas.index'));

    expect(DokumenWarga::count())->toBe(0);
    Storage::disk('local')->assertMissing($dokumen->lokasi_file);
});

it('menampilkan halaman Berkas Saya dan Biodata Saya untuk warga', function () {
    $warga = Skenario::user('warga');

    $this->actingAs($warga)->get(route('berkas.index'))
        ->assertOk()
        ->assertSee('Berkas Saya')
        ->assertSee('Tambah dokumen');

    $this->actingAs($warga)->get(route('biodata.edit'))
        ->assertOk()
        ->assertSee('Biodata Saya')
        ->assertSee($warga->email)
        ->assertSee('data-lihat-sandi="kata_sandi_lama"', false)
        ->assertSee('data-lihat-sandi="kata_sandi"', false)
        ->assertSee('data-lihat-sandi="kata_sandi_confirmation"', false);
});

it('memperbarui biodata, alamat, dan kata sandi warga', function () {
    $warga = Skenario::user('warga');

    $this->actingAs($warga)
        ->put(route('biodata.perbarui'), [
            'name' => 'Nama Baru Warga',
            'email' => 'warga.baru@uji.test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Baru No. 10, RT 01/RW 02',
        ])
        ->assertRedirect(route('biodata.edit'));

    $warga->refresh();
    expect($warga->name)->toBe('Nama Baru Warga')
        ->and($warga->email)->toBe('warga.baru@uji.test')
        ->and($warga->no_hp)->toBe('081234567890')
        ->and($warga->masyarakat->alamat)->toBe('Jl. Baru No. 10, RT 01/RW 02');

    $this->actingAs($warga)
        ->put(route('biodata.kata-sandi'), [
            'kata_sandi_lama' => 'password',
            'kata_sandi' => 'kata-sandi-baru',
            'kata_sandi_confirmation' => 'kata-sandi-baru',
        ])
        ->assertRedirect(route('biodata.edit'));

    expect(Hash::check('kata-sandi-baru', $warga->refresh()->password))->toBeTrue();
});

it('memakai dokumen Berkas Saya saat mengajukan layanan tanpa unggah ulang', function () {
    $warga = Skenario::user('warga');
    $idKtp = Skenario::idSyarat('KTP');

    Storage::disk('local')->put('berkas-warga/'.$warga->id.'/ktp.pdf', '%PDF-isi-ktp');
    $dokumen = DokumenWarga::create([
        'user_id' => $warga->id,
        'jenis_dokumen' => JenisDokumenWarga::Ktp,
        'label' => 'KTP Tersimpan',
        'nama_file' => 'ktp.pdf',
        'lokasi_file' => 'berkas-warga/'.$warga->id.'/ktp.pdf',
        'tipe_file' => 'application/pdf',
        'ukuran_file' => 12,
    ]);

    $permohonan = app(PengajuanService::class)->ajukan(
        $warga,
        Skenario::layanan('SIU'),
        Skenario::ALASAN,
        Skenario::isianSiu(),
        [Skenario::idSyarat('Dokumentasi Tempat Usaha') => Skenario::jpg()],
        null,
        [$idKtp => $dokumen->id],
    );

    expect($permohonan->dokumen()->count())->toBe(2);
    $ktpPermohonan = $permohonan->dokumen()->where('persyaratan_id', $idKtp)->firstOrFail();
    expect($ktpPermohonan->nama_file)->toBe('ktp.pdf')
        ->and(Storage::disk('local')->get($ktpPermohonan->lokasi_file))->toBe('%PDF-isi-ktp')
        ->and(Storage::disk('local')->exists($dokumen->lokasi_file))->toBeTrue();
});

it('menolak dokumen Berkas Saya dengan jenis yang tidak sesuai', function () {
    $warga = Skenario::user('warga');
    $idKtp = Skenario::idSyarat('KTP');

    Storage::disk('local')->put('berkas-warga/'.$warga->id.'/akta.pdf', '%PDF-akta');
    $dokumen = DokumenWarga::create([
        'user_id' => $warga->id,
        'jenis_dokumen' => JenisDokumenWarga::AktaKelahiran,
        'nama_file' => 'akta.pdf',
        'lokasi_file' => 'berkas-warga/'.$warga->id.'/akta.pdf',
        'tipe_file' => 'application/pdf',
        'ukuran_file' => 9,
    ]);

    expect(Skenario::galat(fn () => app(PengajuanService::class)->ajukan(
        $warga,
        Skenario::layanan('SIU'),
        Skenario::ALASAN,
        Skenario::isianSiu(),
        [Skenario::idSyarat('Dokumentasi Tempat Usaha') => Skenario::jpg()],
        null,
        [$idKtp => $dokumen->id],
    )))->toContain('dokumen_warga.'.$idKtp);
});

it('menawarkan dokumen tersimpan pada formulir pengajuan', function () {
    $warga = Skenario::user('warga');

    Storage::disk('local')->put('berkas-warga/'.$warga->id.'/ktp.pdf', '%PDF-ktp');
    DokumenWarga::create([
        'user_id' => $warga->id,
        'jenis_dokumen' => JenisDokumenWarga::Ktp,
        'label' => 'KTP Utama',
        'nama_file' => 'ktp.pdf',
        'lokasi_file' => 'berkas-warga/'.$warga->id.'/ktp.pdf',
        'tipe_file' => 'application/pdf',
        'ukuran_file' => 8,
    ]);

    $this->actingAs($warga)
        ->get(route('permohonan.buat', Skenario::layanan('SIU')))
        ->assertOk()
        ->assertSee('Gunakan dokumen dari Berkas Saya')
        ->assertSee('KTP Utama');
});

it('menampilkan halaman lupa kata sandi dan memproses permintaan tanpa membocorkan akun', function () {
    Notification::fake();
    PengaturanSitus::lupakan();

    $this->get(route('lupa-kata-sandi'))
        ->assertOk()
        ->assertSee('Lupa kata sandi?');

    $this->post(route('lupa-kata-sandi.kirim'), ['email' => 'tidak-ada@uji.test'])
        ->assertSessionHas('status');

    $this->post(route('lupa-kata-sandi.kirim'), ['email' => Skenario::user('warga')->email])
        ->assertSessionHas('status');
});

it('mengarahkan login Google ke halaman masuk saat kredensial belum diatur', function () {
    config([
        'services.google.client_id' => null,
        'services.google.client_secret' => null,
    ]);

    $this->get(route('google.redirect'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');
});

it('mendaftarkan akun baru dari sesi Google tanpa meminta kata sandi', function () {
    $this->withSession(['pendaftaran_google' => [
        'google_id' => 'google-uji-123',
        'nama' => 'Warga Google',
        'email' => 'google.baru@uji.test',
    ]])->post(route('daftar.proses'), [
        'nama' => 'Warga Google',
        'nik' => '3603192008850077',
        'alamat' => 'Kp. Bojong Uji RT 001/RW 001',
        'email' => 'email.palsu@uji.test',
        'no_hp' => '081234567892',
        'pernyataan' => '1',
    ])->assertRedirect(route('beranda'));

    $this->assertAuthenticated();

    $pengguna = User::where('email', 'google.baru@uji.test')->firstOrFail();

    expect($pengguna->google_id)->toBe('google-uji-123')
        ->and($pengguna->email_verified_at)->not->toBeNull()
        ->and(Hash::check('', $pengguna->password))->toBeFalse();

    $this->assertDatabaseMissing('users', ['email' => 'email.palsu@uji.test']);
});

it('memakai tautan Google Maps pengaturan pada beranda dan sematan peta', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill([
        'google_maps_url' => 'https://maps.app.goo.gl/kantor-uji',
        'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1!2d106.50727910534663!3d-6.225335893858759!2m3!1f0!2f0!3f0',
    ])->save();
    PengaturanSitus::lupakan();

    $this->get('/')
        ->assertOk()
        ->assertSee('https://maps.app.goo.gl/kantor-uji', false)
        ->assertSee('https://www.google.com/maps/embed?pb=', false)
        ->assertDontSee('maps/search/?api=1', false);
});

it('mengarahkan tombol peta ke koordinat sematan bila tautan khusus kosong', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill([
        'google_maps_url' => null,
        'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1!2d106.50727910534663!3d-6.225335893858759!2m3!1f0!2f0!3f0',
    ])->save();
    PengaturanSitus::lupakan();

    expect($situs->fresh()->petaUrl())
        ->toContain('-6.225335893858759')
        ->toContain('106.50727910534663');
});

it('menampilkan peta Google hanya untuk sematan yang sah', function () {
    $situs = PengaturanSitus::ambil();

    $situs->forceFill(['google_maps_embed' => 'https://www.google.com/maps/embed?pb=uji'])->save();
    PengaturanSitus::lupakan();

    $this->get(route('profil'))
        ->assertOk()
        ->assertSee('iframe', false)
        ->assertSee('https://www.google.com/maps/embed?pb=uji', false)
        ->assertDontSee('peta-ilustrasi', false);

    $situs->forceFill(['google_maps_embed' => 'https://maps.app.goo.gl/contoh'])->save();
    PengaturanSitus::lupakan();

    $this->get(route('profil'))
        ->assertOk()
        ->assertSee('peta-ilustrasi', false)
        ->assertDontSee('peta-google', false);
});

it('menampilkan foto, detail, dan jabatan lama pada bagan struktur pelayanan', function () {
    $situs = PengaturanSitus::ambil();
    $situs->forceFill([
        'struktur_organisasi' => [
            ['jabatan' => 'Kepala Desa', 'nama' => 'Pejabat Uji', 'tingkat' => 'puncak', 'ikon' => 'pengguna', 'foto' => 'situs/puncak.jpg', 'deskripsi' => 'Memimpin pelayanan desa.'],
            ['jabatan' => 'Wakil Kepala Desa', 'nama' => 'Wakil Uji', 'tingkat' => 'wakil', 'ikon' => 'pengguna', 'foto' => null, 'deskripsi' => 'Membantu koordinasi pelayanan.'],
            ['jabatan' => 'Petugas Loket', 'nama' => null, 'tingkat' => 'unit', 'ikon' => 'bantuan', 'foto' => null, 'deskripsi' => 'Mendampingi warga di loket.'],
        ],
    ])->save();
    PengaturanSitus::lupakan();

    $this->get(route('profil'))
        ->assertOk()
        ->assertSee('Wakil Kepala Desa')
        ->assertSee('Staff Pelayanan')
        ->assertSee('bagan-wakil', false)
        ->assertSee('unit-struktur-foto', false)
        ->assertSee('storage/situs/puncak.jpg', false)
        ->assertSee('data-detail-tombol', false)
        ->assertSee('data-detail-panel', false)
        ->assertSee('Detail profil')
        ->assertSee('Tampilkan detail Kepala Desa');
});

it('menyembunyikan tombol bantuan melayang di halaman autentikasi', function () {
    $this->get(route('login'))->assertOk()->assertDontSee('tombol-wa-kontak', false);
    $this->get(route('daftar'))->assertOk()->assertDontSee('tombol-wa-kontak', false);
    $this->get(route('lupa-kata-sandi'))->assertOk()->assertDontSee('tombol-wa-kontak', false);

    $this->get(route('beranda.publik'))->assertOk()->assertSee('tombol-wa-kontak', false);
});
