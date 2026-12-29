@props(['situs', 'idEmail', 'idSandi', 'jenis' => 'warga', 'langsung' => false])

{{--
    Surat di panel halaman login warga dan petugas. Isinya mengikuti formulir lewat public/js/masuk.js:
    email mengisi baris nama, kata sandi menggoreskan tanda tangan, dan tombol masuk menjatuhkan stempel.
    Murni hiasan, jadi disembunyikan dari pembaca layar.
--}}
@php
    $petugas = $jenis === 'petugas';
@endphp

<div
    @class(['surat-masuk', 'surat-petugas' => $petugas, 'surat-langsung' => $langsung])
    data-surat
    data-email="{{ $idEmail }}"
    data-sandi="{{ $idSandi }}"
    aria-hidden="true"
    wire:ignore
>
    <div class="surat-geser">
        @if ($petugas)
            <div class="surat-tumpukan"></div>
            <div class="surat-tumpukan"></div>
        @endif

        <div class="surat-kertas">
            <div class="surat-kop">
                <img src="{{ $situs->logoUrl() ?: asset('img/lambang-desa.svg') }}" alt="" width="40" height="40">
                <div>
                    <span>Pemerintah Kabupaten Tangerang</span>
                    <span>Kecamatan Cikupa</span>
                    <b>Desa Bojong</b>
                </div>
            </div>

            <p class="surat-judul">{{ $petugas ? 'Lembar Pemeriksaan' : 'Surat Permohonan Masuk' }}</p>

            @if ($petugas)
                <ul class="surat-periksa">
                    @foreach (['Kelengkapan berkas', 'Kesesuaian data warga', 'Siap ditandatangani'] as $butir)
                        <li><svg viewBox="0 0 16 16"><path pathLength="1" d="M2.5 8.5 6.4 12.4 13.8 3.6"/></svg>{{ $butir }}</li>
                    @endforeach
                </ul>
            @else
                <p class="surat-kalimat">Dengan ini pemohon mengajukan masuk ke layanan administrasi Desa Bojong.</p>
            @endif

            <p class="surat-baris">
                <span>{{ $petugas ? 'Petugas' : 'Pemohon' }}</span>
                <span class="surat-isian"><span data-surat-isi></span><i class="surat-kursor"></i></span>
            </p>

            <div class="surat-kaki">
                <svg class="surat-cap" viewBox="0 0 100 100">
                    <defs>
                        <path id="surat-cap-atas" d="M16 50a34 34 0 0 1 68 0"/>
                        <path id="surat-cap-bawah" d="M10.5 50a39.5 39.5 0 0 0 79 0"/>
                    </defs>
                    <circle cx="50" cy="50" r="47" stroke-width="2.6"/>
                    <circle cx="50" cy="50" r="43.4" stroke-width=".9"/>
                    <circle cx="50" cy="50" r="28.5" stroke-width="1.3"/>
                    <text class="surat-cap-lingkar"><textPath href="#surat-cap-atas" startOffset="50%" textLength="94">PEMERINTAH DESA</textPath></text>
                    <text class="surat-cap-lingkar"><textPath href="#surat-cap-bawah" startOffset="50%" textLength="60">BOJONG</textPath></text>
                    <text class="surat-cap-tengah" x="50" y="53.2">{{ $petugas ? 'DIPERIKSA' : 'DIPROSES' }}</text>
                </svg>

                <div class="surat-ttd">
                    <span>Bojong, {{ now()->translatedFormat('j F Y') }}</span>
                    <svg viewBox="0 0 120 48"><path pathLength="1" d="M5 33C12 9 23 4 23 16c0 17-13 27-14 18C7 24 33 21 40 12c5-7-1 27 4 25 6-4 6-17 12-15 5 2-3 15 4 13 7-3 7-15 13-13 5 2-3 14 5 12 14-5 21-17 37-21-22 21-54 30-88 31 26-6 58-8 86-4"/></svg>
                    <span class="surat-garis-ttd">{{ $petugas ? 'Petugas' : 'Pemohon' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
