<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4a2070">
    @php
        $faviconMeta = $situs->faviconUrl() ?: asset('img/lambang-desa.svg');
    @endphp
    <link rel="icon" href="{{ $faviconMeta }}">
    <link rel="apple-touch-icon" href="{{ $faviconMeta }}">
    @php
        $namaSitusMeta = $situs->nama_situs ?: ($situs->nama_instansi ?: 'Pemerintah Desa Bojong');
        $judulMeta = ($judulHalaman !== '' ? $judulHalaman . ' | ' : '') . $namaSitusMeta;
        $deskripsiMeta = $deskripsiHalaman ?: ($situs->tagline ?: 'Portal pelayanan administrasi Desa Bojong: cek persyaratan, ajukan permohonan, dan pantau status secara daring.');
        $gambarMeta = $gambarSosial ?: ($situs->fotoUrl() ?: asset('img/sosial-beranda.png'));
        if (! str_starts_with($gambarMeta, 'http') && ! str_starts_with($gambarMeta, '//')) {
            $gambarMeta = url($gambarMeta);
        }
        $kanonisMeta = $urlKanonis ?: url()->current();
        $logoMeta = $situs->logoUrl() ? url($situs->logoUrl()) : asset('img/lambang-desa.svg');
        $alamatMeta = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $situs->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa',
            'addressLocality' => 'Kabupaten Tangerang',
            'addressRegion' => 'Banten',
            'postalCode' => $situs->kode_pos ?: null,
            'addressCountry' => 'ID',
        ]);
        $kontakMeta = array_filter([
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'telephone' => $situs->telepon ?: null,
            'email' => $situs->email ?: null,
            'availableLanguage' => 'id',
        ]);
        $organisasiMeta = array_filter([
            '@type' => 'GovernmentOrganization',
            '@id' => route('beranda.publik') . '#organisasi',
            'name' => $situs->nama_instansi ?: 'Pemerintah Desa Bojong',
            'url' => route('beranda.publik'),
            'logo' => $logoMeta,
            'image' => $gambarMeta,
            'address' => $alamatMeta,
            'contactPoint' => $kontakMeta ?: null,
        ]);
        $skemaMeta = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organisasiMeta,
                [
                    '@type' => 'WebSite',
                    '@id' => route('beranda.publik') . '#situs',
                    'url' => route('beranda.publik'),
                    'name' => $namaSitusMeta,
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => route('beranda.publik') . '#organisasi'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('layanan.daftar') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
        foreach ($dataTerstruktur as $tambahanSkema) {
            if (is_array($tambahanSkema) && $tambahanSkema !== []) {
                $skemaMeta['@graph'][] = $tambahanSkema;
            }
        }
    @endphp
    <title>{{ $judulMeta }}</title>
    @if ($deskripsiMeta)<meta name="description" content="{{ $deskripsiMeta }}">@endif
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $kanonisMeta }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $tipeHalaman }}">
    <meta property="og:site_name" content="{{ $namaSitusMeta }}">
    <meta property="og:title" content="{{ $judulMeta }}">
    <meta property="og:description" content="{{ $deskripsiMeta }}">
    <meta property="og:url" content="{{ $kanonisMeta }}">
    <meta property="og:image" content="{{ $gambarMeta }}">
    <meta property="og:image:alt" content="{{ $gambarSosial ? 'Gambar berita ' . $judulHalaman : 'Portal pelayanan ' . $namaSitusMeta }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $judulMeta }}">
    <meta name="twitter:description" content="{{ $deskripsiMeta }}">
    <meta name="twitter:image" content="{{ $gambarMeta }}">
    @if ($tipeHalaman === 'article' && $terbitPada)
        <meta property="article:published_time" content="{{ $terbitPada }}">
        <meta property="article:modified_time" content="{{ $diperbaruiPada ?: $terbitPada }}">
        <meta property="article:section" content="{{ $bagianArtikel ?: 'Berita Desa' }}">
    @endif
    <link rel="alternate" type="application/rss+xml" title="Berita {{ $namaSitusMeta }}" href="{{ route('berita.feed') }}">
    <script type="application/ld+json">{!! json_encode($skemaMeta, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script>
        (() => {
            try {
                const simpanan = localStorage.getItem('tema-publik');
                const pilihan = simpanan || (matchMedia('(prefers-color-scheme: dark)').matches ? 'gelap' : 'terang');
                document.documentElement.dataset.tema = pilihan === 'gelap' ? 'gelap' : 'terang';
            } catch (_) {
                document.documentElement.dataset.tema = 'terang';
            }
        })();
        window.SITUS_LAYANAN = {!! json_encode($situs->jam(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/publik.css') }}?v={{ file_exists(public_path('css/publik.css')) ? filemtime(public_path('css/publik.css')) : 1 }}">
    @auth
        <link rel="stylesheet" href="{{ asset('css/warga.css') }}?v={{ file_exists(public_path('css/warga.css')) ? filemtime(public_path('css/warga.css')) : 1 }}">
    @endauth
    @stack('styles')
</head>
<body @class(['ada-bilah-warga' => $tampilBilahWarga])>
    <a class="lewati-konten" href="#konten-utama">Lewati ke konten utama</a>
    <div class="progres-halaman" aria-hidden="true"><span data-progres-gulir></span></div>

    @php
        $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
        $nomorWhatsapp = preg_replace('/\D/', '', (string) $situs->whatsapp);
        if (str_starts_with($nomorWhatsapp, '0')) {
            $nomorWhatsapp = '62' . substr($nomorWhatsapp, 1);
        } elseif ($nomorWhatsapp !== '' && ! str_starts_with($nomorWhatsapp, '62')) {
            $nomorWhatsapp = '62' . $nomorWhatsapp;
        }
        $tautanPeta = $situs->petaUrl();
        $inisialPengguna = auth()->check() ? mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) : '';
    @endphp

    <div class="bilah-atas">
        <div class="wadah bilah-atas-dalam">
            <p class="bilah-atas-kiri"><x-publik.ikon nama="perisai" :ukuran="14" /> <span>Portal resmi {{ $namaInstansi }}</span></p>
            <div class="bilah-atas-aksi">
                <button type="button" class="bilah-tema" data-tema-toggle aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti tema">
                    <span class="tema-ikon-gelap"><x-publik.ikon nama="bulan" :ukuran="16" /></span>
                    <span class="tema-ikon-terang"><x-publik.ikon nama="matahari" :ukuran="16" /></span>
                </button>
                @guest
                    <a class="bilah-masuk" href="{{ route('login') }}">Masuk <x-publik.ikon nama="panah-kanan" :ukuran="12" /></a>
                @endguest
            </div>
            <div class="bilah-atas-kanan">
                @if ($situs->ringkasJam())
                    <span class="bilah-info"><x-publik.ikon nama="jam" :ukuran="14" /> {{ $situs->ringkasJam() }}</span>
                @endif
                @if ($situs->email)
                    <a class="bilah-info" href="mailto:{{ $situs->email }}"><x-publik.ikon nama="surat" :ukuran="14" /> {{ $situs->email }}</a>
                @endif
                @if ($situs->telepon)
                    <a class="bilah-info" href="tel:{{ preg_replace('/[^0-9+]/', '', $situs->telepon) }}"><x-publik.ikon nama="telepon" :ukuran="14" /> {{ $situs->telepon }}</a>
                @endif
                @if (! $situs->telepon && ! $situs->whatsapp)
                    <a class="bilah-info" href="{{ route('profil') }}#bantuan"><x-publik.ikon nama="whatsapp" :ukuran="14" /> Pusat bantuan</a>
                @endif
            </div>
        </div>
    </div>

    <header class="kepala-situs" data-kepala>
        <div class="wadah kepala-dalam">
            <a class="merek" href="{{ route('beranda.publik') }}" aria-label="Beranda {{ $namaInstansi }}">
                <x-publik.lambang :situs="$situs" :ukuran="52" />
                <span class="merek-teks">
                    <strong>{{ $namaInstansi }}</strong>
                    <small>Kecamatan Cikupa &middot; Kabupaten Tangerang</small>
                </span>
            </a>

            <nav class="nav-utama" aria-label="Navigasi utama">
                <a href="{{ route('beranda.publik') }}" @class(['aktif' => $halamanAktif === 'beranda']) @if($halamanAktif === 'beranda') aria-current="page" @endif>Beranda</a>
                <a href="{{ route('profil') }}" @class(['aktif' => $halamanAktif === 'profil']) @if($halamanAktif === 'profil') aria-current="page" @endif>Profil Desa</a>
                <a href="{{ route('layanan.daftar') }}" @class(['aktif' => $halamanAktif === 'layanan']) @if($halamanAktif === 'layanan') aria-current="page" @endif>Layanan</a>
                <a href="{{ route('berita.index') }}" @class(['aktif' => $halamanAktif === 'berita']) @if($halamanAktif === 'berita') aria-current="page" @endif>Berita</a>
                <div class="nav-dropdown" data-dropdown>
                    <button type="button" class="nav-dropdown-tombol" data-dropdown-tombol aria-expanded="false" aria-haspopup="true">
                        Informasi <x-publik.ikon nama="panah-bawah" :ukuran="14" />
                    </button>
                    <div class="nav-dropdown-panel" data-dropdown-panel>
                        <a href="{{ route('berita.index') }}"><x-publik.ikon nama="informasi" :ukuran="17" /><span>Berita desa</span></a>
                        <a href="{{ route('beranda.publik') }}#alur-layanan"><x-publik.ikon nama="daftar" :ukuran="17" /><span>Alur pelayanan</span></a>
                        <a href="{{ route('profil') }}#jam-layanan"><x-publik.ikon nama="jam" :ukuran="17" /><span>Jam layanan</span></a>
                        <a href="{{ route('profil') }}#bantuan"><x-publik.ikon nama="bantuan" :ukuran="17" /><span>Pusat bantuan</span></a>
                        <a href="{{ route('profil') }}#lokasi"><x-publik.ikon nama="peta" :ukuran="17" /><span>Lokasi balai desa</span></a>
                    </div>
                </div>
                <a href="{{ route('status') }}" @class(['aktif' => $halamanAktif === 'status']) @if($halamanAktif === 'status') aria-current="page" @endif>Cek Status</a>
            </nav>

            <div class="aksi-kepala">
                <button type="button" class="tombol-ikon" data-buka-cari aria-label="Cari layanan" title="Cari layanan (tekan /)">
                    <x-publik.ikon nama="cari" :ukuran="19" />
                </button>
                <button type="button" class="tombol-ikon tombol-tema" data-tema-toggle aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ganti tema">
                    <span class="tema-ikon-gelap"><x-publik.ikon nama="bulan" :ukuran="18" /></span>
                    <span class="tema-ikon-terang"><x-publik.ikon nama="matahari" :ukuran="18" /></span>
                </button>

                @auth
                    <div class="menu-pengguna" data-dropdown>
                        <button type="button" class="tombol-akun" data-dropdown-tombol aria-expanded="false" aria-haspopup="true">
                            @if (auth()->user()->avatarUrl())
                                <img class="avatar-inisial avatar-foto" src="{{ auth()->user()->avatarUrl() }}" alt="" width="34" height="34">
                            @else
                                <span class="avatar-inisial" aria-hidden="true">{{ $inisialPengguna }}</span>
                            @endif
                            <span class="tombol-akun-teks"><small>Masuk sebagai</small><strong>{{ auth()->user()->name }}</strong></span>
                            <x-publik.ikon nama="panah-bawah" :ukuran="14" />
                        </button>
                        <div class="menu-pengguna-panel" data-dropdown-panel>
                            <a href="{{ route('beranda') }}"><x-publik.ikon nama="beranda" :ukuran="17" /><span>Dashboard</span></a>
                            @if (auth()->user()->hasRole('masyarakat'))
                                <a href="{{ route('permohonan.index') }}"><x-publik.ikon nama="dokumen" :ukuran="17" /><span>Permohonan saya</span></a>
                                <a href="{{ route('berkas.index') }}"><x-publik.ikon nama="dokumen" :ukuran="17" /><span>Berkas saya</span></a>
                                <a href="{{ route('biodata.edit') }}"><x-publik.ikon nama="pengguna" :ukuran="17" /><span>Biodata saya</span></a>
                            @endif
                            <a href="{{ route('layanan.daftar') }}"><x-publik.ikon nama="layanan" :ukuran="17" /><span>Katalog layanan</span></a>
                            <form method="POST" action="{{ route('keluar') }}" data-form-keluar>
                                @csrf
                                <button type="submit"><x-publik.ikon nama="keluar" :ukuran="17" /><span>Keluar</span></button>
                            </form>
                        </div>
                    </div>
                @else
                    <a class="tombol tombol-utama tombol-kecil tombol-masuk" href="{{ route('login') }}">
                        <x-publik.ikon nama="pengguna" :ukuran="17" /> Masuk
                    </a>
                @endauth

                <button type="button" class="tombol-menu tombol-hamburger" data-menu-toggle aria-label="Buka menu" aria-expanded="false" aria-controls="laci-menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="nav-cepat" aria-label="Navigasi layanan cepat">
        <div class="wadah nav-cepat-dalam">
            <span class="nav-cepat-label"><x-publik.ikon nama="layanan" :ukuran="15" /> Layanan cepat</span>
            <div class="nav-cepat-tautan">
                @foreach (array_slice($kategori, 0, 4) as $kategoriItem)
                    <a href="{{ route('layanan.daftar', ['kategori' => $kategoriItem]) }}">{{ $kategoriItem }}</a>
                @endforeach
                <a class="nav-cepat-semua" href="{{ route('layanan.daftar') }}">Semua layanan <x-publik.ikon nama="panah-kanan" :ukuran="14" /></a>
            </div>
        </div>
    </div>

    <main id="konten-utama" tabindex="-1">{{ $slot }}</main>

    <footer class="kaki-situs">
        <div class="wadah kaki-atas">
            <div class="kaki-merek">
                <a class="merek merek-kaki" href="{{ route('beranda.publik') }}">
                    <x-publik.lambang :situs="$situs" :ukuran="48" />
                    <span class="merek-teks"><strong>{{ $namaInstansi }}</strong><small>Kecamatan Cikupa &middot; Kabupaten Tangerang</small></span>
                </a>
                <p>Portal pelayanan administrasi masyarakat Desa Bojong.</p>
                @if ($situs->alamat_kantor)
                    <address><x-publik.ikon nama="lokasi" :ukuran="15" /> {{ $situs->alamat_kantor }}@if ($situs->kode_pos) &middot; {{ $situs->kode_pos }}@endif</address>
                @endif
            </div>
            <div class="kaki-kolom">
                <h2>Layanan</h2>
                <ul>
                    <li><a href="{{ route('layanan.daftar') }}">Semua layanan</a></li>
                    @foreach (array_slice($kategori, 0, 3) as $kategoriItem)
                        <li><a href="{{ route('layanan.daftar', ['kategori' => $kategoriItem]) }}">{{ $kategoriItem }}</a></li>
                    @endforeach
                    <li><a href="{{ route('status') }}">Cek status permohonan</a></li>
                </ul>
            </div>
            <div class="kaki-kolom">
                <h2>Informasi</h2>
                <ul>
                    <li><a href="{{ route('profil') }}">Profil desa</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita desa</a></li>
                    <li><a href="{{ route('beranda.publik') }}#alur-layanan">Alur pelayanan</a></li>
                    <li><a href="{{ route('profil') }}#jam-layanan">Jam layanan</a></li>
                    <li><a href="{{ route('profil') }}#bantuan">Pusat bantuan</a></li>
                    <li><a href="{{ route('profil') }}#lokasi">Lokasi balai desa</a></li>
                </ul>
            </div>
            <div class="kaki-kolom kaki-kontak">
                <h2>Kontak</h2>
                <ul>
                    @if ($situs->telepon)<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $situs->telepon) }}"><x-publik.ikon nama="telepon" :ukuran="16" /> {{ $situs->telepon }}</a></li>@endif
                    @if ($situs->whatsapp)<li><a href="https://wa.me/{{ $nomorWhatsapp }}" target="_blank" rel="noopener"><x-publik.ikon nama="whatsapp" :ukuran="16" /> {{ $situs->whatsapp }}</a></li>@endif
                    @if ($situs->email)<li><a href="mailto:{{ $situs->email }}"><x-publik.ikon nama="surat" :ukuran="16" /> {{ $situs->email }}</a></li>@endif
                    @if (! $situs->telepon && ! $situs->whatsapp)<li><a href="{{ route('profil') }}#bantuan"><x-publik.ikon nama="whatsapp" :ukuran="16" /> Pusat bantuan warga</a></li>@endif
                    <li><a href="{{ $tautanPeta }}" target="_blank" rel="noopener"><x-publik.ikon nama="peta" :ukuran="16" /> Buka peta lokasi</a></li>
                </ul>
                <p class="kaki-catatan">Surat resmi diambil langsung di Balai Desa dengan tanda tangan basah dan stempel desa.</p>
            </div>
        </div>
        <div class="kaki-bawah">
            <div class="wadah kaki-bawah-dalam">
                <p>{{ $situs->hakCipta() }}</p>
                <p><a href="{{ route('profil') }}#maklumat">Maklumat pelayanan</a> <span aria-hidden="true">&middot;</span> <a href="{{ route('profil') }}#bantuan">Bantuan warga</a></p>
            </div>
        </div>
    </footer>

    <div class="latar-panel" data-latar-cari hidden></div>
    <section class="panel-cari" data-panel-cari aria-label="Pencarian layanan" aria-hidden="true" inert hidden>
        <div class="wadah panel-cari-dalam">
            <div class="panel-cari-kepala">
                <p class="eyebrow">Cari layanan administrasi</p>
                <button type="button" class="tombol-ikon" data-tutup-cari aria-label="Tutup pencarian"><x-publik.ikon nama="tutup" :ukuran="20" /></button>
            </div>
            <form class="cari-besar" method="GET" action="{{ route('layanan.daftar') }}" role="search">
                <x-publik.ikon nama="cari" :ukuran="22" />
                <label class="sr-only" for="cari-global">Cari layanan</label>
                <input id="cari-global" type="search" name="q" maxlength="100" placeholder="Ketik nama layanan, kategori, atau kata kunci…" autocomplete="off" data-cari-input>
                <button type="submit" class="tombol tombol-utama">Cari <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
            </form>
            <div class="cari-saran">
                <span>Pencarian populer</span>
                <a href="{{ route('layanan.daftar', ['q' => 'domisili']) }}">Surat domisili</a>
                <a href="{{ route('layanan.daftar', ['q' => 'usaha']) }}">Surat usaha</a>
                <a href="{{ route('layanan.daftar', ['q' => 'tidak mampu']) }}">SKTM</a>
                <a href="{{ route('layanan.daftar', ['q' => 'kelahiran']) }}">Pengantar kelahiran</a>
                <a href="{{ route('layanan.daftar') }}">Semua layanan</a>
            </div>
        </div>
    </section>

    <div class="latar-laci" data-latar-laci hidden></div>
    <aside class="laci-menu" id="laci-menu" data-laci aria-label="Menu seluler" aria-hidden="true" inert>
        <div class="laci-kepala">
            <a class="merek" href="{{ route('beranda.publik') }}">
                <x-publik.lambang :situs="$situs" :ukuran="42" />
                <span class="merek-teks"><strong>{{ $namaInstansi }}</strong><small>Portal pelayanan warga</small></span>
            </a>
            <button type="button" class="tombol-ikon" data-tutup-menu aria-label="Tutup menu"><x-publik.ikon nama="tutup" :ukuran="20" /></button>
        </div>
        <nav class="laci-nav" aria-label="Navigasi seluler">
            <a href="{{ route('beranda.publik') }}"><x-publik.ikon nama="beranda" :ukuran="18" /> Beranda</a>
            <a href="{{ route('profil') }}"><x-publik.ikon nama="profil" :ukuran="18" /> Profil Desa</a>
            <a href="{{ route('layanan.daftar') }}"><x-publik.ikon nama="layanan" :ukuran="18" /> Layanan</a>
            <a href="{{ route('berita.index') }}"><x-publik.ikon nama="informasi" :ukuran="18" /> Berita</a>
            <a href="{{ route('status') }}"><x-publik.ikon nama="status" :ukuran="18" /> Cek Status</a>
        </nav>
        <div class="laci-bagian">
            <p class="laci-label">Kategori layanan</p>
            <div class="laci-kategori">
                @foreach (array_slice($kategori, 0, 4) as $kategoriItem)
                    <a href="{{ route('layanan.daftar', ['kategori' => $kategoriItem]) }}">{{ $kategoriItem }}</a>
                @endforeach
            </div>
        </div>
        <div class="laci-bagian">
            <p class="laci-label">Informasi</p>
            <a class="laci-tautan-kecil" href="{{ route('beranda.publik') }}#alur-layanan">Alur pelayanan</a>
            <a class="laci-tautan-kecil" href="{{ route('profil') }}#jam-layanan">Jam layanan</a>
            <a class="laci-tautan-kecil" href="{{ route('profil') }}#bantuan">Pusat bantuan</a>
            @if (auth()->check() && auth()->user()->hasRole('masyarakat'))
                <a class="laci-tautan-kecil" href="{{ route('berkas.index') }}">Berkas saya</a>
                <a class="laci-tautan-kecil" href="{{ route('biodata.edit') }}">Biodata saya</a>
            @endif
        </div>
        <div class="laci-aksi">
            @auth
                <a class="tombol tombol-utama" href="{{ route('beranda') }}">Buka ruang warga <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                <form method="POST" action="{{ route('keluar') }}" data-form-keluar>
                    @csrf
                    <button type="submit" class="tombol tombol-garis">Keluar</button>
                </form>
            @else
                <a class="tombol tombol-utama" href="{{ route('login') }}">Masuk ke akun warga <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                <a class="tombol tombol-garis" href="{{ route('daftar') }}">Daftar akun baru</a>
            @endauth
            <button type="button" class="tombol tombol-garis" data-tema-toggle aria-label="Ganti tema" aria-pressed="false">
                <span class="tema-ikon-gelap"><x-publik.ikon nama="bulan" :ukuran="17" /> Mode gelap</span>
                <span class="tema-ikon-terang"><x-publik.ikon nama="matahari" :ukuran="17" /> Mode terang</span>
            </button>
        </div>
        @if ($situs->email)
            <p class="laci-kontak"><x-publik.ikon nama="surat" :ukuran="15" /> {{ $situs->email }}</p>
        @endif
    </aside>

    <dialog class="dialog-keluar" data-dialog-keluar aria-labelledby="judul-dialog-keluar">
        <div class="dialog-isi">
            <span class="dialog-ikon"><x-publik.ikon nama="keluar" :ukuran="24" /></span>
            <h2 id="judul-dialog-keluar">Keluar dari akun?</h2>
            <p>Anda akan keluar dari ruang warga. Pengajuan yang sudah tersimpan tetap aman dan dapat dilihat kembali setelah masuk.</p>
            <div class="dialog-aksi">
                <button type="button" class="tombol tombol-garis" data-batal-keluar>Batal</button>
                <button type="button" class="tombol tombol-utama" data-lanjut-keluar>Ya, keluar</button>
            </div>
        </div>
    </dialog>

    <button type="button" class="tombol-kembali-atas" data-kembali-atas aria-label="Kembali ke bagian atas" title="Kembali ke atas" hidden><x-publik.ikon nama="panah-atas" :ukuran="20" /></button>

    @if ($bantuanMelayang)
        <a class="tombol-wa-kontak {{ $nomorWhatsapp === '' ? 'tanpa-nomor' : '' }}" href="{{ $nomorWhatsapp !== '' ? 'https://wa.me/'.$nomorWhatsapp : route('profil').'#bantuan' }}" @if ($nomorWhatsapp !== '') target="_blank" rel="noopener" @endif aria-label="{{ $nomorWhatsapp !== '' ? 'Hubungi layanan melalui WhatsApp' : 'Buka pusat bantuan' }}" title="{{ $nomorWhatsapp !== '' ? 'WhatsApp layanan' : 'Pusat bantuan' }}">
            <x-publik.ikon nama="whatsapp" :ukuran="24" />
            <span class="sr-only">{{ $nomorWhatsapp !== '' ? 'WhatsApp layanan' : 'Pusat bantuan' }}</span>
        </a>
    @endif

    @if ($tampilBilahWarga)
        {{-- Menu utama warga di HP. Di layar lebar menu yang sama ada di header, jadi bilah ini disembunyikan. --}}
        <nav class="bilah-warga" aria-label="Menu warga">
            <a href="{{ route('beranda') }}" @if (request()->routeIs('beranda', 'permohonan.*')) aria-current="page" @endif>
                <span class="bilah-ikon"><x-publik.ikon nama="beranda" :ukuran="22" />@if ($jumlahPerbaikan > 0)<b class="bilah-tanda" aria-hidden="true">{{ min($jumlahPerbaikan, 9) }}</b>@endif</span>
                Beranda
                @if ($jumlahPerbaikan > 0)<span class="sr-only">, {{ $jumlahPerbaikan }} permohonan perlu diperbaiki</span>@endif
            </a>
            <a href="{{ route('berkas.index') }}" @if (request()->routeIs('berkas.*')) aria-current="page" @endif>
                <span class="bilah-ikon"><x-publik.ikon nama="dokumen" :ukuran="22" /></span>
                Berkas
            </a>
            <a class="bilah-ajukan" href="{{ route('layanan.daftar') }}" @if (request()->routeIs('layanan.*')) aria-current="page" @endif>
                <span class="bilah-ikon"><x-publik.ikon nama="tambah" :ukuran="26" /></span>
                Ajukan
            </a>
            <a href="{{ $nomorWhatsapp !== '' ? 'https://wa.me/'.$nomorWhatsapp : route('profil').'#bantuan' }}" @if ($nomorWhatsapp !== '') target="_blank" rel="noopener" @endif>
                <span class="bilah-ikon"><x-publik.ikon :nama="$nomorWhatsapp !== '' ? 'whatsapp' : 'bantuan'" :ukuran="22" /></span>
                Bantuan
            </a>
            <a href="{{ route('biodata.edit') }}" @if (request()->routeIs('biodata.*')) aria-current="page" @endif>
                <span class="bilah-ikon"><x-publik.ikon nama="pengguna" :ukuran="22" /></span>
                Biodata
            </a>
        </nav>
    @endif

    <script src="{{ asset('js/publik.js') }}?v={{ file_exists(public_path('js/publik.js')) ? filemtime(public_path('js/publik.js')) : 1 }}" defer></script>
    @stack('scripts')
</body>
</html>
