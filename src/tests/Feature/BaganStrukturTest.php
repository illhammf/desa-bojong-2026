<?php

use App\Models\PengaturanSitus;
use App\Support\BaganStruktur;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

it('memetakan sebutan jabatan lama ke posisi baku bagan', function () {
    $bagan = BaganStruktur::susun([
        ['jabatan' => 'Seksi Pelayanan', 'nama' => 'Kasi Uji', 'tingkat' => 'unit', 'ikon' => 'perisai', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Melayani warga.'],
        ['jabatan' => 'Petugas Loket', 'nama' => 'Petugas Uji', 'tingkat' => 'unit', 'ikon' => 'bantuan', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Mendampingi warga.'],
        ['jabatan' => 'Kepala Urusan (Kaur) Keuangan', 'nama' => 'Kaur Uji', 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Mengelola keuangan.'],
        ['jabatan' => 'Sekretariat Desa', 'nama' => 'Sekretaris Uji', 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Mengoordinasikan administrasi.'],
        ['jabatan' => 'Kepala Desa', 'nama' => 'Kepala Uji', 'tingkat' => 'puncak', 'ikon' => 'pengguna', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Memimpin desa.'],
        ['jabatan' => 'Kepala Seksi (Kasi) Kesejahteraan', 'nama' => 'Sejahtera Uji', 'tingkat' => 'unit', 'ikon' => 'keluarga', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Membina kesejahteraan.'],
        ['jabatan' => 'Kepala Dusun III', 'nama' => 'Dusun Uji', 'tingkat' => 'unit', 'ikon' => 'pengguna', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Membina wilayah.'],
        ['jabatan' => 'Kepala Dusun 1', 'nama' => 'Dusun Satu', 'tingkat' => 'unit', 'ikon' => 'pengguna', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Membina wilayah.'],
        ['jabatan' => 'Wakil Kepala Desa', 'nama' => 'Wakil Uji', 'tingkat' => 'wakil', 'ikon' => 'pengguna', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Membantu kepala desa.'],
        ['jabatan' => 'Juru Arsip', 'nama' => 'Arsip Uji', 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto' => null, 'foto_url' => null, 'deskripsi' => 'Menata arsip.'],
    ]);

    expect($bagan['puncak']['jabatan'])->toBe('Kepala Desa')
        ->and($bagan['puncak']['nama'])->toBe('Kepala Uji')
        ->and($bagan['sekretaris']['jabatan'])->toBe('Sekretariat Desa')
        ->and($bagan['sekretaris']['nama'])->toBe('Sekretaris Uji')
        ->and($bagan['kasi_pelayanan']['jabatan'])->toBe('Seksi Pelayanan')
        ->and($bagan['kasi_pelayanan']['nama'])->toBe('Kasi Uji')
        ->and($bagan['staff_pelayanan']['jabatan'])->toBe('Petugas Loket')
        ->and($bagan['staff_pelayanan']['nama'])->toBe('Petugas Uji')
        ->and($bagan['kasi_kesejahteraan']['jabatan'])->toBe('Kepala Seksi (Kasi) Kesejahteraan')
        ->and($bagan['kasi_kesejahteraan']['nama'])->toBe('Sejahtera Uji')
        ->and($bagan['kaur'][0]['jabatan'])->toBe('Kepala Urusan (Kaur) Keuangan')
        ->and($bagan['kaur'][0]['nama'])->toBe('Kaur Uji')
        ->and($bagan['kaur'][1]['jabatan'])->toBe('Kaur Umum')
        ->and($bagan['kaur'][1]['terisi'])->toBeFalse()
        ->and($bagan['kaur'][1]['nama'])->toBeNull()
        ->and($bagan['kaur'][2]['terisi'])->toBeFalse();

    expect(array_column($bagan['dusun'], 'jabatan'))->toBe([
        'Kepala Dusun 1',
        'Kepala Dusun III',
    ])
        ->and($bagan['dusun'][0]['nama'])->toBe('Dusun Satu')
        ->and($bagan['dusun'][1]['nama'])->toBe('Dusun Uji');

    expect($bagan['lainnya'])->toHaveCount(2)
        ->and($bagan['lainnya'][0]['jabatan'])->toBe('Wakil Kepala Desa')
        ->and($bagan['lainnya'][0]['nama'])->toBe('Wakil Uji')
        ->and($bagan['lainnya'][0]['legacy_wakil'])->toBeTrue()
        ->and($bagan['lainnya'][1]['jabatan'])->toBe('Juru Arsip');
});

it('menyiapkan sembilan slot inti bawaan tanpa mengarang nama atau foto pejabat', function () {
    $bawaan = BaganStruktur::bawaan();

    expect($bawaan)->toHaveCount(9)
        ->and(array_column($bawaan, 'jabatan'))->toBe([
            'Kepala Desa',
            'Sekretaris Desa',
            'Kaur Keuangan',
            'Kaur Umum',
            'Kaur Perencanaan',
            'Kepala Seksi Pelayanan',
            'Staff Pelayanan',
            'Kepala Seksi Kesejahteraan',
            'Kepala Seksi Pemerintahan',
        ])
        ->and(collect($bawaan)->pluck('nama')->filter()->all())->toBe([])
        ->and(collect($bawaan)->pluck('foto')->filter()->all())->toBe([]);

    $bagan = BaganStruktur::susun([]);

    expect($bagan['puncak']['terisi'])->toBeFalse()
        ->and($bagan['kasi_pelayanan']['terisi'])->toBeFalse()
        ->and($bagan['staff_pelayanan']['terisi'])->toBeFalse()
        ->and($bagan['dusun'])->toBe([]);
});

it('menampilkan susunan bagan inti di halaman profil tanpa mengarang kepala dusun', function () {
    $respon = $this->get(route('profil'))->assertOk();

    expect(substr_count($respon->getContent(), 'data-unit-struktur'))->toBe(9);

    $respon
        ->assertSee('role="group" aria-label="Susunan organisasi tata kerja Pemerintah Desa Bojong"', false)
        ->assertSeeInOrder([
            '<h3>Kepala Desa</h3>',
            '<h3>Kepala Seksi Pelayanan</h3>',
            '<h3>Staff Pelayanan</h3>',
            '<h3>Kepala Seksi Kesejahteraan</h3>',
            '<h3>Kepala Seksi Pemerintahan</h3>',
            '<h3>Sekretaris Desa</h3>',
            '<h3>Kaur Keuangan</h3>',
            '<h3>Kaur Umum</h3>',
            '<h3>Kaur Perencanaan</h3>',
        ], false)
        ->assertSee('bagan-sel-pelayanan', false)
        ->assertSee('bagan-sel-staff', false)
        ->assertSee('data-jenis-struktur="staff"', false)
        ->assertDontSee('Kepala Dusun')
        ->assertSee('Data pejabat belum tersedia');

    expect(substr_count($respon->getContent(), 'Data pejabat belum tersedia'))->toBe(9);
});

it('hanya menampilkan kepala dusun yang ditambahkan administrator', function () {
    PengaturanSitus::ambil()->forceFill([
        'struktur_organisasi' => array_merge(BaganStruktur::bawaan(), [
            ['jabatan' => 'Kepala Dusun 1', 'nama' => 'Dusun Satu', 'tingkat' => 'unit', 'ikon' => 'pengguna', 'foto' => null, 'deskripsi' => 'Membina wilayah.'],
            ['jabatan' => 'Kepala Dusun 2', 'nama' => 'Dusun Dua', 'tingkat' => 'unit', 'ikon' => 'pengguna', 'foto' => null, 'deskripsi' => 'Membina wilayah.'],
        ]),
    ])->save();
    PengaturanSitus::lupakan();

    $respon = $this->get(route('profil'))->assertOk();

    expect(substr_count($respon->getContent(), 'data-unit-struktur'))->toBe(11);

    $respon
        ->assertSeeInOrder([
            '<h3>Kepala Dusun 1</h3>',
            '<h3>Kepala Dusun 2</h3>',
        ], false)
        ->assertSee('Dusun Satu')
        ->assertSee('Dusun Dua')
        ->assertSee('data-jumlah-dusun="2"', false)
        ->assertDontSee('Kepala Dusun 3')
        ->assertDontSee('Kepala Dusun 6');
});

it('tetap menampilkan jabatan lama dan entri yang tidak dikenali', function () {
    PengaturanSitus::ambil()->forceFill([
        'struktur_organisasi' => [
            ['jabatan' => 'Kepala Desa', 'nama' => 'Kepala Lama', 'tingkat' => 'puncak', 'ikon' => 'pengguna', 'foto' => null, 'deskripsi' => 'Memimpin desa.'],
            ['jabatan' => 'Sekretariat Desa', 'nama' => 'Sekretaris Lama', 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto' => null, 'deskripsi' => 'Mengoordinasikan administrasi.'],
            ['jabatan' => 'Seksi Pelayanan', 'nama' => 'Kasi Lama', 'tingkat' => 'unit', 'ikon' => 'perisai', 'foto' => null, 'deskripsi' => 'Melayani warga.'],
            ['jabatan' => 'Petugas Loket', 'nama' => 'Petugas Lama', 'tingkat' => 'unit', 'ikon' => 'bantuan', 'foto' => null, 'deskripsi' => 'Mendampingi warga.'],
            ['jabatan' => 'Wakil Kepala Desa', 'nama' => 'Wakil Lama', 'tingkat' => 'wakil', 'ikon' => 'pengguna', 'foto' => null, 'deskripsi' => 'Membantu kepala desa.'],
            ['jabatan' => 'Juru Arsip', 'nama' => 'Arsip Lama', 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto' => null, 'deskripsi' => 'Menata arsip.'],
        ],
    ])->save();
    PengaturanSitus::lupakan();

    $this->get(route('profil'))
        ->assertOk()
        ->assertSee('<h3>Sekretariat Desa</h3>', false)
        ->assertSee('Sekretaris Lama')
        ->assertSee('<h3>Seksi Pelayanan</h3>', false)
        ->assertSee('Kasi Lama')
        ->assertSee('<h3>Petugas Loket</h3>', false)
        ->assertSee('Petugas Lama')
        ->assertSee('<h3>Wakil Kepala Desa</h3>', false)
        ->assertSee('Wakil Lama')
        ->assertSee('bagan-wakil', false)
        ->assertSee('<h3>Juru Arsip</h3>', false)
        ->assertSee('Arsip Lama')
        ->assertSee('<h3>Kaur Umum</h3>', false)
        ->assertSee('Data pejabat belum tersedia');
});
