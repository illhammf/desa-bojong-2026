@php
    $paragraf = preg_split('/\R{2,}/u', trim((string) $berita->isi)) ?: [];
    $paragraf = array_values(array_filter(array_map('trim', $paragraf), fn (string $item) => $item !== ''));
    $tautanBerita = route('berita.tampil', $berita->slug);
    $gambarBerita = $berita->gambarUrl() ? url($berita->gambarUrl()) : asset('img/sosial-beranda.png');
    $penerbit = $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong';
    $logoPenerbit = $tampilan->logoUrl() ? url($tampilan->logoUrl()) : asset('img/lambang-desa.svg');
    $skemaBerita = [
        '@type' => 'NewsArticle',
        '@id' => $tautanBerita . '#artikel',
        'headline' => $berita->judul,
        'description' => $berita->ringkasanTampil(155),
        'image' => [$gambarBerita],
        'datePublished' => $berita->tanggal_terbit?->toIso8601String(),
        'dateModified' => $berita->updated_at?->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => $berita->penulisTampil(),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => $penerbit,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoPenerbit,
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $tautanBerita,
        ],
        'articleSection' => $berita->kategoriTampil(),
        'inLanguage' => 'id-ID',
    ];
    $remahBerita = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('beranda.publik')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Berita', 'item' => route('berita.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $berita->judul, 'item' => $tautanBerita],
        ],
    ];
@endphp

<x-publik.kerangka
    :judul="$berita->judul"
    :judul-halaman="$berita->judul"
    :deskripsi-halaman="$berita->ringkasanTampil(155)"
    halaman-aktif="berita"
    tipe-halaman="article"
    :gambar-sosial="$gambarBerita"
    :terbit-pada="$berita->tanggal_terbit?->toIso8601String()"
    :diperbarui-pada="$berita->updated_at?->toIso8601String()"
    :url-kanonis="$tautanBerita"
    :bagian-artikel="$berita->kategoriTampil()"
    :data-terstruktur="[$skemaBerita, $remahBerita]"
>
    <section class="kepala-halaman kepala-halaman-berita kepala-halaman-berita-detail">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('berita.index') }}">Berita</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ \Illuminate\Support\Str::limit($berita->judul, 48) }}</span>
            </nav>
            <div class="berita-detail-kepala akan-muncul">
                <span class="label-kategori">{{ $berita->kategoriTampil() }}</span>
                <h1>{{ $berita->judul }}</h1>
                @if ($berita->ringkasan)
                    <p class="berita-detail-ringkasan">{{ $berita->ringkasan }}</p>
                @endif
                <div class="berita-detail-meta">
                    <span><x-publik.ikon nama="kalender" :ukuran="14" /> <time datetime="{{ $berita->tanggal_terbit?->toDateString() }}">{{ $berita->tanggalTampil('d F Y') }}</time></span>
                    <span><x-publik.ikon nama="pengguna" :ukuran="14" /> {{ $berita->penulisTampil() }}</span>
                    <span><x-publik.ikon nama="informasi" :ukuran="14" /> {{ $berita->kategoriTampil() }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="halaman-berita-detail">
        <div class="wadah grid-berita-detail">
            <article class="artikel-berita akan-muncul">
                <div @class(['artikel-berita-media', 'artikel-berita-media-foto' => $berita->gambarUrl()])>
                    <x-publik.gambar-berita :berita="$berita" :alt="'Ilustrasi berita '.$berita->judul" eager />
                </div>

                <div class="isi-berita">
                    @forelse ($paragraf as $teks)
                        <p>{!! nl2br(e($teks)) !!}</p>
                    @empty
                        <p>Isi berita belum tersedia.</p>
                    @endforelse
                </div>

                <footer class="artikel-berita-kaki">
                    <div>
                        <span class="artikel-berita-label">Diterbitkan oleh</span>
                        <strong>{{ $berita->penulisTampil() }}</strong>
                    </div>
                    <a class="tombol tombol-garis" href="{{ route('berita.index') }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke berita</a>
                </footer>
            </article>

            <aside class="sisi-berita" aria-label="Berita lainnya">
                <div class="panel-sisi-berita akan-muncul">
                    <p class="eyebrow">Kabar lainnya</p>
                    <h2>Berita terbaru</h2>
                    <div class="daftar-berita-sisi">
                        @forelse ($lainnya as $item)
                            <a class="berita-sisi-item" href="{{ route('berita.tampil', $item->slug) }}">
                                <span class="berita-sisi-media">
                                    <x-publik.gambar-berita :berita="$item" kecil />
                                </span>
                                <span class="berita-sisi-teks">
                                    <small>{{ $item->tanggalTampil('d M Y') }} &middot; {{ $item->kategoriTampil() }}</small>
                                    <strong>{{ $item->judul }}</strong>
                                </span>
                            </a>
                        @empty
                            <p class="teks-redup">Belum ada berita lain yang diterbitkan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="panel-sisi-berita panel-sisi-ajakan akan-muncul">
                    <span class="panel-sisi-ikon"><x-publik.ikon nama="layanan" :ukuran="22" /></span>
                    <h2>Ada urusan administrasi?</h2>
                    <p>Lihat persyaratan layanan dan mulai pengajuan dari rumah. Seluruh layanan desa bebas biaya.</p>
                    <a class="tombol tombol-utama tombol-blok" href="{{ route('layanan.daftar') }}">Buka katalog layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <a class="tautan-panah" href="{{ route('profil') }}#bantuan">Hubungi petugas <x-publik.ikon nama="panah-kanan" :ukuran="14" /></a>
                </div>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
