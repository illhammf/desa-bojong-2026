@php
    $namaInstansi = $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong';
    $tautanPeta = $tampilan->petaUrl();
    $alurTersimpan = is_array($tampilan->langkah_alur) ? $tampilan->langkah_alur : [];
    $langkah = [
        ['judul' => 'Daftar atau Masuk', 'deskripsi' => 'Buat akun warga atau masuk untuk memulai pengajuan secara mandiri.', 'ikon' => 'pengguna'],
        ['judul' => 'Pilih Layanan', 'deskripsi' => $alurTersimpan[0]['deskripsi'] ?? 'Temukan layanan yang sesuai dan periksa persyaratannya.', 'ikon' => 'layanan'],
        ['judul' => 'Verifikasi Petugas', 'deskripsi' => $alurTersimpan[2]['deskripsi'] ?? 'Petugas memeriksa kelengkapan data dan dokumen permohonan Anda.', 'ikon' => 'perisai'],
        ['judul' => 'Pantau dan Ambil', 'deskripsi' => $alurTersimpan[3]['deskripsi'] ?? 'Pantau status, lalu ambil surat fisik di Balai Desa saat siap.', 'ikon' => 'kotak'],
    ];
    $tautanAjukan = auth()->check()
        ? (auth()->user()->hasRole('masyarakat') ? route('layanan.daftar') : route('beranda'))
        : route('login');
@endphp

<x-publik.kerangka judul="Beranda" judul-halaman="Beranda" deskripsi-halaman="Temukan layanan administrasi Desa Bojong, periksa persyaratannya, dan pantau permohonan Anda." halaman-aktif="beranda">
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

    @if (filled($tampilan->pengumuman))
        <aside class="pita-pengumuman" aria-label="Pengumuman pelayanan">
            <div class="wadah pita-pengumuman-dalam">
                <span class="pita-label"><x-publik.ikon nama="informasi" :ukuran="13" /> Info</span>
                <p>{{ $tampilan->pengumuman }}</p>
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

    <section class="bagian" id="alur-layanan" aria-labelledby="judul-alur">
        <div class="wadah">
            <div class="judul-bagian akan-muncul">
                <h2 id="judul-alur">Cara Mengajukan Permohonan</h2>
                <p>Empat langkah yang sama untuk seluruh layanan.</p>
            </div>
            <ol class="alur-layanan">
                @foreach ($langkah as $indeks => $item)
                    <li class="langkah-layanan akan-muncul" style="--jeda: {{ $indeks * 80 }}ms">
                        <span class="langkah-nomor">LANGKAH {{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="langkah-ikon"><x-publik.ikon :nama="$item['ikon']" :ukuran="20" /></span>
                        <h3>{{ $item['judul'] }}</h3>
                        <p>{{ $item['deskripsi'] }}</p>
                    </li>
                @endforeach
            </ol>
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

                    <div class="daftar-kontak">
                        @if ($tampilan->telepon)
                            <a class="kontak-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $tampilan->telepon) }}">
                                <x-publik.ikon nama="telepon" :ukuran="18" />
                                <span><small>Telepon kantor</small><strong>{{ $tampilan->telepon }}</strong></span>
                            </a>
                        @endif
                        @if ($tampilan->whatsapp && $tampilan->whatsappUrl())
                            <a class="kontak-item" href="{{ $tampilan->whatsappUrl() }}" target="_blank" rel="noopener">
                                <x-publik.ikon nama="whatsapp" :ukuran="18" />
                                <span><small>WhatsApp layanan</small><strong>{{ $tampilan->whatsapp }}</strong></span>
                            </a>
                        @endif
                        @if ($tampilan->email)
                            <a class="kontak-item" href="mailto:{{ $tampilan->email }}">
                                <x-publik.ikon nama="surat" :ukuran="18" />
                                <span><small>Email resmi</small><strong>{{ $tampilan->email }}</strong></span>
                            </a>
                        @endif
                    </div>

                    <a class="tombol tombol-emas" href="{{ route('profil') }}#bantuan">Pusat bantuan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <p class="catatan-kecil">Surat resmi diambil langsung di Balai Desa dengan tanda tangan basah dan stempel desa.</p>
                </aside>
            </div>
        </div>
    </section>
</x-publik.kerangka>
