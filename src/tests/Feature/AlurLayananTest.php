<?php

use App\Models\PengaturanSitus;
use App\Support\AlurLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/*
 * Bagian "Cara Mengajukan Permohonan". Isinya diatur admin lewat Pengaturan Situs, sedangkan gambar dan pelaku tiap
 * langkah ditebak dari judulnya. Bagian ini hanya ada di beranda, halaman lain cukup menautkannya.
 */
function aturLangkahAlur(?array $langkah): void
{
    PengaturanSitus::lupakan();
    PengaturanSitus::ambil()->update(['langkah_alur' => $langkah]);
    PengaturanSitus::lupakan();
}

function langkahContoh(int $jumlah): array
{
    return array_map(fn (int $n): array => ['judul' => "Tahap nomor {$n}", 'deskripsi' => "Uraian {$n}"], range(1, $jumlah));
}

beforeEach(function () {
    $this->seed();
    PengaturanSitus::lupakan();
});

it('menebak gambar dan pelaku dari judul langkah', function (string $judul, string $adegan, string $pelaku) {
    $langkah = AlurLayanan::langkah([['judul' => $judul, 'deskripsi' => 'Uraian']]);

    expect($langkah)->toHaveCount(1)
        ->and($langkah[0]['adegan'])->toBe($adegan)
        ->and($langkah[0]['pelaku']['teks'])->toBe($pelaku);
})->with([
    'memilih' => ['Pilih Jenis Layanan', 'pilih', 'Anda, dari HP'],
    'mengisi' => ['Isi Formulir & Syarat', 'isi', 'Anda, dari HP'],
    'mengirim' => ['Kirim Permohonan', 'kirim', 'Anda, dari HP'],
    'diperiksa' => ['Verifikasi Petugas', 'periksa', 'Petugas desa'],
    'dibuat' => ['Surat Diproses', 'proses', 'Petugas desa'],
    'diambil, walau diawali kata pantau' => ['Pantau & Ambil Fisik', 'siap', 'Anda, di Balai Desa'],
]);

it('memakai gambar menurut urutan dan tidak mengarang pelaku bila judulnya tidak dikenali', function () {
    $langkah = AlurLayanan::langkah(langkahContoh(4));

    expect(array_column($langkah, 'adegan'))->toBe(['pilih', 'isi', 'periksa', 'siap'])
        ->and(array_filter(array_column($langkah, 'pelaku')))->toBe([]);
});

it('memakai langkah bawaan bila pengaturan kosong atau rusak', function (mixed $tersimpan) {
    $langkah = AlurLayanan::langkah($tersimpan);

    expect(array_column($langkah, 'judul'))->toBe([
        'Pilih Layanan', 'Isi Formulir dan Unggah Berkas', 'Tunggu Pemeriksaan Petugas', 'Ambil Surat di Balai Desa',
    ]);
})->with([
    'belum diatur' => [null],
    'dikosongkan' => [[]],
    'bukan daftar' => ['teks'],
    'tanpa judul' => [[['judul' => '  ', 'deskripsi' => 'Uraian'], 'teks']],
]);

it('membatasi alur sampai enam langkah', function () {
    expect(AlurLayanan::langkah(langkahContoh(9)))->toHaveCount(6);
});

it('beranda mengikuti jumlah langkah yang diatur admin', function (int $jumlah, string $sebutan) {
    aturLangkahAlur(langkahContoh($jumlah));

    $isi = $this->get('/')->assertOk()->assertSee("{$sebutan} langkah")->assertSee("Tahap nomor {$jumlah}")->getContent();

    expect(substr_count($isi, 'data-alur-langkah'))->toBe($jumlah);
})->with([[1, 'Satu'], [3, 'Tiga'], [6, 'Enam']]);

it('isi langkah dari admin tidak dijalankan sebagai HTML', function () {
    aturLangkahAlur([['judul' => '<script>alert(1)</script>', 'deskripsi' => '<b>tebal</b>']]);

    $this->get('/')->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<b>tebal</b>', false);
});

it('profil desa tidak mengulang cara pengajuan dan menautkannya ke beranda', function () {
    $this->get('/profil')
        ->assertOk()
        ->assertDontSee('Cara menggunakan portal')
        ->assertDontSee('data-alur-langkah', false)
        ->assertDontSee('Pilih Jenis Layanan')
        ->assertSee(route('beranda.publik').'#alur-layanan', false);

    $this->get('/')->assertSee('id="alur-layanan"', false);
});
