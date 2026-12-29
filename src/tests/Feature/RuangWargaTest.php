<?php

use App\Enums\StatusPermohonan as S;
use App\Models\PengaturanSitus;
use App\Models\Permohonan;
use App\Models\User;
use App\Support\KabarPermohonan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Support\Skenario;

uses(RefreshDatabase::class);

/*
 * Ruang warga: kartu kabar terpenting di beranda warga, daftar permohonan, halaman rincian, dan menu bawah untuk HP.
 */
beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    PengaturanSitus::lupakan();
    $this->warga = Skenario::wargaBaru();
});

function permohonanBerstatus(User $warga, S $status, int $hariLalu = 0): Permohonan
{
    $permohonan = Skenario::ajukanSiu($warga);
    Skenario::paksaStatus($permohonan, $status);
    DB::table('permohonan')->where('id', $permohonan->id)->update([
        'tanggal_pengajuan' => now()->subDays($hariLalu),
        'updated_at' => now()->subDays($hariLalu),
    ]);

    return $permohonan->refresh();
}

function bilahWarga(string $isi): ?string
{
    return preg_match('/<nav class="bilah-warga".*?<\/nav>/s', $isi, $cocok) ? $cocok[0] : null;
}

it('punya kabar lengkap untuk setiap status', function (S $status) {
    $kabar = KabarPermohonan::untuk($status);

    expect($kabar['judul'])->not->toBe('')
        ->and($kabar['penjelasan'])->not->toBe('')
        ->and($kabar['tahap'])->toBeBetween(1, count(KabarPermohonan::TAHAP));
})->with(S::cases());

it('mendahulukan perbaikan, lalu surat siap diambil, lalu yang terbaru', function () {
    $lama = permohonanBerstatus($this->warga, S::Diproses, 3);
    $baru = permohonanBerstatus($this->warga, S::Diajukan, 1);
    expect(KabarPermohonan::sorotan($this->warga)->id)->toBe($baru->id);

    $siap = permohonanBerstatus($this->warga, S::SiapDiambil, 5);
    expect(KabarPermohonan::sorotan($this->warga)->id)->toBe($siap->id);

    $perbaikan = permohonanBerstatus($this->warga, S::PerluPerbaikan, 9);
    expect(KabarPermohonan::sorotan($this->warga)->id)->toBe($perbaikan->id);
});

it('berhenti menyorot surat siap diambil setelah dua minggu', function () {
    $siap = permohonanBerstatus($this->warga, S::SiapDiambil, 13);
    expect(KabarPermohonan::sorotan($this->warga)?->id)->toBe($siap->id);

    DB::table('permohonan')->where('id', $siap->id)->update(['updated_at' => now()->subDays(15)]);
    expect(KabarPermohonan::sorotan($this->warga))->toBeNull();

    // Suratnya tetap bisa ditemukan di daftar.
    $this->actingAs($this->warga)->get('/beranda')
        ->assertOk()
        ->assertDontSee('id="judul-kabar"', false)
        ->assertSee('Permohonan Saya')
        ->assertSee($siap->nomor_permohonan);
});

it('tidak pernah menyorot permohonan milik warga lain', function () {
    permohonanBerstatus($this->warga, S::PerluPerbaikan);

    expect(KabarPermohonan::sorotan(Skenario::wargaBaru('3603190000000088')))->toBeNull();
});

it('beranda warga menampilkan catatan petugas dan tombol perbaikan di kartu utama', function () {
    $permohonan = Skenario::jadikanPerluPerbaikan(Skenario::ajukanSiu($this->warga));

    $this->actingAs($this->warga)->get('/beranda')
        ->assertOk()
        ->assertSeeInOrder(['Ada yang perlu Anda perbaiki', 'Foto KTP buram, mohon unggah ulang.', 'Perbaiki sekarang'])
        ->assertSee(route('permohonan.perbaiki', $permohonan), false);
});

it('permohonan yang disorot tidak diulang di daftar', function () {
    $sorot = permohonanBerstatus($this->warga, S::PerluPerbaikan);
    $lain = permohonanBerstatus($this->warga, S::Diajukan);

    $isi = $this->actingAs($this->warga)->get('/beranda')->assertOk()->assertSee('Permohonan lainnya')->getContent();
    $daftar = str($isi)->after('<ul class="daftar-surat">')->before('</ul>')->toString();

    expect($daftar)->toContain($lain->nomor_permohonan)->not->toContain($sorot->nomor_permohonan)
        ->and(substr_count($isi, 'id="judul-kabar"'))->toBe(1);
});

it('memberi tahu bila masih ada permohonan lain yang perlu diperbaiki', function () {
    permohonanBerstatus($this->warga, S::PerluPerbaikan);
    $this->actingAs($this->warga)->get('/beranda')->assertDontSee('juga perlu Anda perbaiki');

    permohonanBerstatus($this->warga, S::PerluPerbaikan);
    $this->actingAs($this->warga)->get('/beranda')->assertSee('1 permohonan lain juga perlu Anda perbaiki');
});

it('saringan dan pencarian menampilkan semua yang cocok tanpa kartu utama', function () {
    $sorot = permohonanBerstatus($this->warga, S::PerluPerbaikan);
    $lain = permohonanBerstatus($this->warga, S::Diajukan);

    $this->actingAs($this->warga)->get('/beranda?status=perlu_perbaikan')
        ->assertOk()->assertDontSee('id="judul-kabar"', false)
        ->assertSee($sorot->nomor_permohonan)->assertDontSee($lain->nomor_permohonan);

    $this->actingAs($this->warga)->get('/beranda?q='.$sorot->nomor_permohonan)
        ->assertOk()->assertDontSee('id="judul-kabar"', false)
        ->assertSee($sorot->nomor_permohonan)->assertDontSee($lain->nomor_permohonan);
});

it('warga tanpa permohonan diarahkan memilih layanan', function () {
    $this->actingAs($this->warga)->get('/beranda')
        ->assertOk()
        ->assertSee('Belum ada pengajuan')
        ->assertSee('Pilih layanan')
        ->assertDontSee('id="judul-kabar"', false)
        ->assertDontSee('Saring menurut status');
});

it('halaman rincian menyampaikan kabar yang sama dengan beranda', function (S $status) {
    $permohonan = permohonanBerstatus($this->warga, $status);

    $this->actingAs($this->warga)->get("/permohonan/{$permohonan->id}")
        ->assertOk()
        ->assertSee(KabarPermohonan::untuk($status)['judul'])
        ->assertSee($permohonan->nomor_permohonan);
})->with(S::cases());

it('rincian surat siap diambil memuat tempat, jam, dan catatan pengambilan dari pengaturan', function () {
    $permohonan = permohonanBerstatus($this->warga, S::SiapDiambil);
    $situs = PengaturanSitus::ambil();

    $this->actingAs($this->warga)->get("/permohonan/{$permohonan->id}")
        ->assertSee($situs->catatan_pengambilan)
        ->assertSee($situs->alamat_kantor)
        ->assertSee('Jam layanan')
        ->assertSee('Buka peta Balai Desa');
});

it('menu bawah hanya ada untuk warga yang sudah masuk', function () {
    expect(bilahWarga($this->get('/')->getContent()))->toBeNull()
        ->and(bilahWarga($this->actingAs(Skenario::user('petugas'))->get('/')->assertOk()->getContent()))->toBeNull();

    foreach (['/', '/layanan', '/beranda', '/berkas', '/biodata'] as $jalur) {
        $bilah = bilahWarga($this->actingAs($this->warga)->get($jalur)->assertOk()->getContent());

        expect($bilah)->not->toBeNull()
            ->toContain('Beranda', 'Berkas', 'Ajukan', 'Bantuan', 'Biodata')
            ->not->toContain('bilah-tanda');
    }
});

it('menu bawah disembunyikan saat mengisi formulir', function () {
    $permohonan = permohonanBerstatus($this->warga, S::PerluPerbaikan);

    foreach (['/permohonan/buat/'.Skenario::layanan('SIU')->id, "/permohonan/{$permohonan->id}/perbaiki"] as $jalur) {
        $isi = $this->actingAs($this->warga)->get($jalur)->assertOk()->getContent();

        expect(bilahWarga($isi))->toBeNull()->and($isi)->not->toContain('ada-bilah-warga');
    }
});

it('menu bawah menandai jumlah permohonan yang perlu diperbaiki', function () {
    permohonanBerstatus($this->warga, S::PerluPerbaikan);
    permohonanBerstatus($this->warga, S::PerluPerbaikan);
    permohonanBerstatus($this->warga, S::Diajukan);

    $bilah = bilahWarga($this->actingAs($this->warga)->get('/berkas')->getContent());

    expect($bilah)->toContain('>2</b>', '2 permohonan perlu diperbaiki');
});
