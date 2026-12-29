@php
    $namaInstansi = $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong';
    $tautanPeta = $tampilan->petaUrl();
    $langkah = \App\Support\AlurLayanan::langkah($tampilan->langkah_alur);
    $tautanAjukan = auth()->check()
        ? (auth()->user()->hasRole('masyarakat') ? route('layanan.daftar') : route('beranda'))
        : route('login');
@endphp

<x-publik.kerangka judul="Beranda" judul-halaman="Beranda" deskripsi-halaman="Temukan layanan administrasi Desa Bojong, periksa persyaratannya, dan pantau permohonan Anda." halaman-aktif="beranda">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/alur.css') }}?v={{ file_exists(public_path('css/alur.css')) ? filemtime(public_path('css/alur.css')) : 1 }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/alur.js') }}?v={{ file_exists(public_path('js/alur.js')) ? filemtime(public_path('js/alur.js')) : 1 }}" defer></script>
    @endpush

    <h1 class="sr-only">Portal Layanan Administrasi Desa Bojong</h1>

    <section class="hero-beranda" aria-labelledby="judul-hero">
        <div class="wadah hero-beranda-dalam">
            <div class="hero-beranda-teks akan-muncul">
                <h2 class="judul-hero" id="judul-hero">{{ $tampilan->judul_hero ?: 'Urus Layanan Desa dari Rumah' }}</h2>
                <p class="hero-beranda-deskripsi">{{ $tampilan->deskripsi_hero ?: 'Cari persyaratan, ajukan permohonan, dan pantau status surat administrasi Desa Bojong secara daring.' }}</p>

                <form class="cari-utama" method="GET" action="{{ route('layanan.daftar') }}" role="search">
                    <x-publik.ikon nama="cari" :ukuran="20" />
                    <label class="sr-only" for="cari-layanan-beranda">Cari layanan administrasi</label>
                    <input id="cari-layanan-beranda" type="search" name="q" maxlength="100" placeholder="Cari surat domisili, usaha, kelahiran…" autocomplete="off">
                    <button class="tombol tombol-utama" type="submit">Cari layanan</button>
                </form>

                <div class="hero-beranda-aksi">
                    <a class="tombol tombol-emas" href="{{ $tautanAjukan }}">Ajukan Sekarang <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                </div>
            </div>

            <div class="hero-beranda-visual akan-muncul" data-paralaks>
                <div class="bingkai-hero">
                    @if ($tampilan->fotoUrl())
                        <img src="{{ $tampilan->fotoUrl() }}" alt="Kantor pelayanan {{ $namaInstansi }}">
                    @else
                        <x-publik.ilustrasi-balai />
                    @endif
                </div>
            </div>
        </div>
    </section>

    @php
        $pengumuman = $tampilan->daftarPengumuman();
        $pengumumanBerjalan = count($pengumuman) > 1;
    @endphp
    @if ($pengumuman !== [])
        <aside class="pita-pengumuman" aria-label="Pengumuman pelayanan">
            <div class="wadah pita-pengumuman-dalam">
                <span class="pita-label"><x-publik.ikon nama="informasi" :ukuran="13" /> Info</span>
                @if ($pengumumanBerjalan)
                    {{-- Daftar kedua hanya salinan visual agar putaran tidak terputus, jadi disembunyikan dari pembaca layar. --}}
                    <div class="pita-berjalan" data-pita-berjalan style="--durasi-pita: {{ max(16, (int) round(mb_strlen(implode('', $pengumuman)) * 0.16)) }}s">
                        @foreach ([false, true] as $salinan)
                            <ul class="pita-daftar" @if ($salinan) aria-hidden="true" @endif>
                                @foreach ($pengumuman as $isi)
                                    <li>{{ $isi }}</li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                    <button type="button" class="pita-jeda" data-pita-jeda aria-pressed="false" aria-label="Jeda info berjalan" title="Jeda info berjalan">
                        <span class="pita-jeda-ikon" aria-hidden="true"></span>
                    </button>
                @else
                    <p>{{ $pengumuman[0] }}</p>
                @endif
            </div>
        </aside>
    @endif

    <section class="bagian bagian-layanan" aria-labelledby="judul-layanan">
        <div class="wadah">
            <div class="kepala-bagian">
                <div class="judul-bagian akan-muncul">
                    <h2 id="judul-layanan">Layanan</h2>
                    <p>Pilih kelompok layanan atau lihat layanan populer di bawah.</p>
                </div>
                <a class="tautan-panah" href="{{ route('layanan.daftar') }}">Semua layanan <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </div>

            <div class="grid-kategori">
                @forelse ($kategoriLayanan as $kategori => $jumlah)
                    @php
                        $kunci = mb_strtolower($kategori);
                        $ikon = match (true) {
                            str_contains($kunci, 'penduduk'), str_contains($kunci, 'domisili') => 'penduduk',
                            str_contains($kunci, 'usaha'), str_contains($kunci, 'ekonomi') => 'usaha',
                            str_contains($kunci, 'keluarga'), str_contains($kunci, 'catatan') => 'keluarga',
                            default => 'dokumen',
                        };
                    @endphp
                    <a class="kartu-kategori akan-muncul" style="--jeda: {{ min($loop->index * 60, 240) }}ms" href="{{ route('layanan.daftar', ['kategori' => $kategori]) }}">
                        <span class="kartu-kategori-ikon"><x-publik.ikon :nama="$ikon" :ukuran="21" /></span>
                        <span class="kartu-kategori-teks"><strong>{{ $kategori }}</strong><small>{{ $jumlah }} layanan tersedia</small></span>
                        <x-publik.ikon nama="panah-kanan" :ukuran="17" />
                    </a>
                @empty
                    <a class="kartu-kategori" href="{{ route('layanan.daftar') }}">
                        <span class="kartu-kategori-ikon"><x-publik.ikon nama="dokumen" :ukuran="21" /></span>
                        <span class="kartu-kategori-teks"><strong>Layanan administrasi</strong><small>Buka katalog layanan</small></span>
                        <x-publik.ikon nama="panah-kanan" :ukuran="17" />
                    </a>
                @endforelse
            </div>

            <h3 class="subjudul-layanan">Layanan populer</h3>
            <div class="grid-layanan">
                @forelse ($layananUnggulan as $item)
                    <x-publik.kartu-layanan :layanan="$item" animasi :jeda="min($loop->index * 70, 280)" />
                @empty
                    <div class="kotak-info">Daftar layanan sedang disiapkan oleh petugas desa.</div>
                @endforelse
            </div>

            <div class="tengah">
                <a class="tombol tombol-garis" href="{{ route('layanan.daftar') }}">Lihat Semua Layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </div>
        </div>
    </section>

    @if (($beritaTerbaru ?? collect())->isNotEmpty())
        <section class="bagian bagian-berita-beranda" aria-labelledby="judul-berita-beranda">
            <div class="wadah">
                <div class="kepala-bagian">
                    <div class="judul-bagian akan-muncul">
                        <h2 id="judul-berita-beranda">Berita dan informasi terbaru</h2>
                    </div>
                    <a class="tautan-panah" href="{{ route('berita.index') }}">Semua berita <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
                </div>

                <div class="grid-berita-beranda">
                    @foreach ($beritaTerbaru as $item)
                        <div class="akan-muncul" style="--jeda: {{ min($loop->index * 80, 320) }}ms">
                            <x-publik.kartu-berita :berita="$item" :utama="$loop->first" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bagian bagian-alur" id="alur-layanan" aria-labelledby="judul-alur">
        <div class="wadah">
            <div class="alur-kepala">
                <div class="judul-bagian akan-muncul">
                    <h2 id="judul-alur">Cara Mengajukan Permohonan</h2>
                    <p>{{ \App\Support\AlurLayanan::sebutan(count($langkah)) }} langkah untuk semua layanan, dari HP sampai surat ada di tangan Anda.</p>
                </div>
                @guest
                    <p class="alur-akun">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sekali saja</a>, akun yang sama dipakai untuk semua surat.</p>
                @endguest
            </div>

            <div @class(['alur-lintasan', 'alur-lintasan-panjang' => count($langkah) > 4]) data-alur style="--jumlah-langkah: {{ count($langkah) }}">
                <ol class="alur-jalur">
                    @foreach ($langkah as $item)
                        <li class="langkah-alur" data-alur-langkah>
                            <div class="alur-gambar" data-alur-titik>
                                <x-publik.lembar-surat :adegan="$item['adegan']" />
                                <span class="alur-nomor" aria-hidden="true">{{ $loop->iteration }}</span>
                            </div>
                            <div class="alur-teks">
                                <h3>{{ $item['judul'] }}</h3>
                                @if ($item['deskripsi'] !== '')
                                    <p>{{ $item['deskripsi'] }}</p>
                                @endif
                                @if ($item['pelaku'])
                                    <p class="alur-pelaku"><x-publik.ikon :nama="$item['pelaku']['ikon']" :ukuran="16" /> {{ $item['pelaku']['teks'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="alur-ajakan">
                <a class="tombol tombol-utama" href="{{ $tautanAjukan }}">Mulai ajukan surat <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                <a class="tombol tombol-garis" href="{{ route('status') }}">Cek status permohonan</a>
            </div>
        </div>
    </section>

    <section class="bagian" aria-labelledby="judul-kunjungan">
        <div class="wadah">
            <div class="judul-bagian akan-muncul">
                <h2 id="judul-kunjungan">Kunjungan dan bantuan</h2>
                <p>Pengajuan dapat dimulai dari rumah; surat resmi diambil di Balai Desa.</p>
            </div>

            <div class="grid-peta-bantuan">
                <div class="panel-peta akan-muncul">
                    <div class="panel-peta-kepala">
                        <h3>{{ $namaInstansi }}</h3>
                        <p>{{ $tampilan->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang.' }}@if ($tampilan->kode_pos) Kode pos {{ $tampilan->kode_pos }}.@endif</p>
                    </div>
                    <div class="peta-bingkai">
                        <x-publik.peta-lokasi :situs="$tampilan" />
                    </div>
                    <div class="panel-peta-kaki">
                        <span><x-publik.ikon nama="jam" :ukuran="14" /> <strong>Jam Layanan Balai Desa:</strong> {{ $tampilan->ringkasJam() ?: 'Hubungi petugas' }}</span>
                        <a href="{{ $tautanPeta }}" target="_blank" rel="noopener">Buka di Google Maps <x-publik.ikon nama="eksternal" :ukuran="14" /></a>
                    </div>
                </div>

                <aside class="panel-bantuan akan-muncul" id="bantuan">
                    <h2>Butuh bantuan?</h2>
                    <p>Hubungi petugas Balai Desa untuk pendaftaran akun, pengecekan dokumen, atau pengambilan surat.</p>

                    <x-publik.daftar-kontak :situs="$tampilan" />

                    <a class="tombol tombol-emas" href="{{ route('profil') }}#bantuan">Pusat bantuan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <p class="catatan-kecil">Surat resmi diambil langsung di Balai Desa dengan tanda tangan basah dan stempel desa.</p>
                </aside>
            </div>
        </div>
    </section>
</x-publik.kerangka>
