@props(['berita', 'utama' => false])

@php
    $kategori = $berita->kategoriTampil();
@endphp

<article @class(['kartu-berita', 'kartu-berita-utama' => $utama])>
    <a class="kartu-berita-media" href="{{ route('berita.tampil', $berita->slug) }}" tabindex="-1" aria-hidden="true">
        <x-publik.gambar-berita :berita="$berita" :utama="$utama" />
        <span class="label-kategori kartu-berita-label">{{ $kategori }}</span>
    </a>
    <div class="kartu-berita-isi">
        <p class="kartu-berita-meta">
            <span><x-publik.ikon nama="kalender" :ukuran="13" /> <time datetime="{{ $berita->tanggal_terbit?->toDateString() }}">{{ $berita->tanggalTampil('d M Y') }}</time></span>
            <span aria-hidden="true">&middot;</span>
            <span>{{ $berita->penulisTampil() }}</span>
        </p>
        <h3><a href="{{ route('berita.tampil', $berita->slug) }}">{{ $berita->judul }}</a></h3>
        <p class="kartu-berita-ringkasan">{{ $berita->ringkasanTampil($utama ? 210 : 135) }}</p>
        <a class="kartu-berita-tautan" href="{{ route('berita.tampil', $berita->slug) }}" aria-label="Baca berita {{ $berita->judul }}">
            Baca berita <x-publik.ikon nama="panah-kanan" :ukuran="15" />
        </a>
    </div>
</article>
