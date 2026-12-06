@props(['berita', 'utama' => false, 'kecil' => false, 'alt' => '', 'eager' => false])

@php
    $gambar = $berita->gambarUrl();
    $kartu = $berita->gambarKartuUrl();
    $sumber = ($eager || blank($kartu)) ? $gambar : $kartu;
    $srcset = (! $eager && filled($kartu) && filled($gambar) && $kartu !== $gambar)
        ? $kartu . ' 720w, ' . $gambar . ' 1600w'
        : null;
    $sizes = $utama
        ? '(min-width: 900px) 55vw, 100vw'
        : '(min-width: 1000px) 33vw, (min-width: 620px) 50vw, 100vw';
    $inisial = mb_strtoupper(mb_substr($berita->kategoriTampil(), 0, 1));
@endphp

@if ($gambar)
    <img
        src="{{ $sumber }}"
        @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
        alt="{{ $alt }}"
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="async"
        @if ($eager) fetchpriority="high" @endif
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
