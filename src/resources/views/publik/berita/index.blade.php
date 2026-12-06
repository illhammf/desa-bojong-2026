@php
    $adaFilter = $cari !== '' || $kategori !== '';
@endphp

<x-publik.kerangka judul="Berita" judul-halaman="Berita Desa Bojong" deskripsi-halaman="Kabar, pengumuman, dan panduan pelayanan terbaru dari Pemerintah Desa Bojong." halaman-aktif="berita">
    <section class="kepala-halaman kepala-halaman-berita">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Berita</span>
            </nav>
            <div class="kepala-halaman-isi">
                <div>
                    <p class="eyebrow">Kabar dari balai desa</p>
                    <h1>Berita dan informasi warga</h1>
                    <p class="kepala-halaman-deskripsi">Ikuti pengumuman pelayanan, panduan administrasi, dan kegiatan terbaru Pemerintah Desa Bojong.</p>
                </div>
                <div class="kepala-halaman-samping">
                    <span class="lencana-jumlah"><x-publik.ikon nama="informasi" :ukuran="16" /> {{ $berita->count() }} berita {{ $adaFilter ? 'ditemukan' : 'terbit' }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="halaman-berita">
        <div class="wadah">
            <section class="panel-cari-katalog panel-cari-berita" aria-label="Pencarian dan filter berita">
                <form class="form-cari-katalog" method="GET" action="{{ route('berita.index') }}" role="search">
                    <x-publik.ikon nama="cari" :ukuran="19" />
                    <label class="sr-only" for="cari-berita">Cari berita desa</label>
                    <input id="cari-berita" type="search" name="q" value="{{ $cari }}" maxlength="100" placeholder="Cari berita atau topik…" autocomplete="off">
                    @if ($kategori !== '')
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <button class="tombol tombol-utama" type="submit">Cari</button>
                    @if ($adaFilter)
                        <a class="hapus-cari" href="{{ route('berita.index') }}">Hapus</a>
                    @endif
                </form>

                <div class="filter-kategori" aria-label="Filter kategori berita">
                    <a class="pil-filter {{ $kategori === '' ? 'aktif' : '' }}" href="{{ route('berita.index', $cari !== '' ? ['q' => $cari] : []) }}">
                        Semua <span class="jumlah">{{ $semuaKategori->sum() }}</span>
                    </a>
                    @foreach ($semuaKategori as $namaKategori => $jumlah)
                        <a class="pil-filter {{ $kategori === $namaKategori ? 'aktif' : '' }}" href="{{ route('berita.index', array_filter(['q' => $cari, 'kategori' => $namaKategori])) }}">
                            {{ $namaKategori }} <span class="jumlah">{{ $jumlah }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            @if ($unggulan)
                <article class="berita-sorotan akan-muncul">
                    <a class="berita-sorotan-media" href="{{ route('berita.tampil', $unggulan->slug) }}" aria-hidden="true" tabindex="-1">
                        <x-publik.gambar-berita :berita="$unggulan" utama eager />
                        <span class="label-kategori kartu-berita-label">{{ $unggulan->kategoriTampil() }}</span>
                    </a>
                    <div class="berita-sorotan-isi">
                        <p class="eyebrow">Sorotan utama</p>
                        <h2><a href="{{ route('berita.tampil', $unggulan->slug) }}">{{ $unggulan->judul }}</a></h2>
                        <p class="berita-sorotan-ringkasan">{{ $unggulan->ringkasanTampil(260) }}</p>
                        <p class="kartu-berita-meta">
                            <span><x-publik.ikon nama="kalender" :ukuran="13" /> <time datetime="{{ $unggulan->tanggal_terbit?->toDateString() }}">{{ $unggulan->tanggalTampil('d F Y') }}</time></span>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ $unggulan->penulisTampil() }}</span>
                        </p>
                        <a class="tombol tombol-utama" href="{{ route('berita.tampil', $unggulan->slug) }}">Baca selengkapnya <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    </div>
                </article>
            @endif

            <div class="kepala-bagian kepala-daftar-berita">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">{{ $adaFilter ? 'Hasil pencarian' : 'Arsip kabar desa' }}</p>
                    <h2>{{ $adaFilter ? 'Berita yang sesuai' : 'Berita terbaru' }}</h2>
                </div>
            </div>

            @if ($lainnya->isNotEmpty())
                <div class="grid-berita">
                    @foreach ($lainnya as $item)
                        <div class="akan-muncul" style="--jeda: {{ min($loop->index * 70, 420) }}ms">
                            <x-publik.kartu-berita :berita="$item" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="kosong-halaman">
                    <span class="kosong-halaman-ikon"><x-publik.ikon nama="informasi" :ukuran="24" /></span>
                    <h2>{{ $adaFilter ? 'Belum ada berita yang cocok' : 'Belum ada berita terbit' }}</h2>
                    <p>{{ $adaFilter ? 'Coba kata kunci lain atau pilih kategori yang berbeda. Pengumuman terbaru akan tampil di sini setelah diterbitkan petugas desa.' : 'Kabar desa akan tampil di sini setelah administrator menerbitkan berita pertama.' }}</p>
                    <a class="tombol tombol-utama" href="{{ route('berita.index') }}">Lihat semua berita <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                </div>
            @endif

            <aside class="panel-bantuan-katalog">
                <span class="panel-bantuan-katalog-ikon"><x-publik.ikon nama="bantuan" :ukuran="21" /></span>
                <div class="panel-bantuan-katalog-teks">
                    <h2>Butuh informasi yang belum tersedia?</h2>
                    <p>Hubungi petugas Balai Desa pada jam layanan. Kami akan membantu mencocokkan kebutuhan Anda dengan layanan atau informasi yang tepat.</p>
                </div>
                <a class="tombol tombol-garis" href="{{ route('profil') }}#bantuan">Pusat bantuan <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
