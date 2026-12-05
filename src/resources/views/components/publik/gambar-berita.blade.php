@props(['berita', 'utama' => false, 'kecil' => false, 'alt' => '', 'eager' => false])

@php
    $gambar = $berita->gambarUrl();
    $inisial = mb_strtoupper(mb_substr($berita->kategoriTampil(), 0, 1));
@endphp

@if ($gambar)
    <img
        src="{{ $gambar }}"
        alt="{{ $alt }}"
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="async"
    >
@else
    <span @class([
        'gambar-berita-kosong',
        'gambar-berita-kosong-utama' => $utama,
        'gambar-berita-kosong-kecil' => $kecil,
    ])>
        <span class="gambar-berita-pola" aria-hidden="true"></span>
        @if (! $kecil)
            <span class="gambar-berita-monogram" aria-hidden="true">{{ $inisial }}</span>
        @endif
        <span class="gambar-berita-tile" aria-hidden="true">
            <x-publik.ikon :nama="$berita->ikonKategori()" :ukuran="$kecil ? 18 : ($utama ? 30 : 26)" />
        </span>
        @if (! $kecil)
            <span class="gambar-berita-keterangan" aria-hidden="true">Kabar Desa Bojong</span>
        @endif
    </span>
@endif
