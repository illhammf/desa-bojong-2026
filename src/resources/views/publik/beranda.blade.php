<x-publik.kerangka judul="Beranda" judul-halaman="Portal Layanan Administrasi Desa Bojong" deskripsi-halaman="Temukan layanan administrasi Desa Bojong, periksa persyaratannya, dan pantau permohonan Anda." halaman-aktif="beranda">
    <section class="hero-desa" aria-labelledby="judul-hero-desa">
        <div class="hero-desa-copy">
            <p class="label-kecil"><span class="titik-online" aria-hidden="true"></span>Portal resmi {{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}</p>
            <h2 id="judul-hero-desa">{{ $tampilan->judul_hero ?: 'Urus layanan desa, lebih mudah dari rumah.' }}</h2>
            <p class="hero-desa-deskripsi">{{ $tampilan->deskripsi_hero ?: 'Cari tahu persyaratan, ajukan permohonan secara online, dan ikuti perkembangannya sampai surat siap diambil.' }}</p>
            <div class="hero-desa-actions">
                <a class="btn btn-emas" href="{{ route('layanan.daftar') }}">Jelajahi Layanan <span aria-hidden="true">→</span></a>
                @php
                    $tautanAjukan = auth()->check()
                        ? (auth()->user()->hasRole('masyarakat') ? route('layanan.daftar') : route('beranda'))
                        : route('login');
                    $labelAjukan = auth()->check() && ! auth()->user()->hasRole('masyarakat') ? 'Buka Dashboard' : 'Ajukan Sekarang';
                @endphp
                <a class="btn btn-outline-ungu" href="{{ $tautanAjukan }}">{{ $labelAjukan }} <span aria-hidden="true">↗</span></a>
            </div>
            <a class="aksi-teks" href="{{ route('profil') }}">Kenali portal desa <span aria-hidden="true">↗</span></a>
            <form class="cari-hero" method="GET" action="{{ route('layanan.daftar') }}" role="search">
                <label class="sr-only" for="cari-layanan-beranda">Cari layanan administrasi</label>
                <span aria-hidden="true" class="ikon-cari">⌕</span>
                <input id="cari-layanan-beranda" type="search" name="q" maxlength="100" placeholder="Contoh: surat domisili atau usaha" autocomplete="off">
                <button type="submit">Cari Layanan</button>
            </form>
            <div class="hero-fakta"><span><strong>{{ $jumlahLayanan }}</strong> layanan aktif</span><i aria-hidden="true"></i><span>Ajukan kapan saja</span><i aria-hidden="true"></i><span>Pantau status online</span></div>
        </div>
        <div class="hero-desa-visual">
            @if ($tampilan->fotoUrl())
                <img class="foto-balai" src="{{ $tampilan->fotoUrl() }}" alt="Balai {{ $tampilan->nama_instansi ?: 'Desa Bojong' }}">
                <div class="foto-caption"><span class="foto-caption-mark" aria-hidden="true">⌂</span><div><strong>{{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}</strong><small>Informasi dan layanan warga</small></div></div>
            @else
                <div class="ilustrasi-balai-baru" role="img" aria-label="Ilustrasi gedung pelayanan desa"><span class="matahari" aria-hidden="true"></span><span class="garis-kota garis-kota-satu" aria-hidden="true"></span><span class="garis-kota garis-kota-dua" aria-hidden="true"></span><div class="gedung-desa"><div class="atap-desa"></div><div class="gedung-muka"><span class="bendera-desa" aria-hidden="true"></span><div class="jendela-desa"></div><div class="pintu-desa"></div><div class="jendela-desa"></div></div><div class="plang-desa">{{ $tampilan->nama_instansi ?: 'PEMERINTAH DESA' }}</div></div><div class="tanaman tanaman-kiri" aria-hidden="true">✳</div><div class="tanaman tanaman-kanan" aria-hidden="true">✳</div></div>
                <div class="foto-caption"><span class="foto-caption-mark" aria-hidden="true">⌂</span><div><strong>{{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}</strong><small>Ruang layanan untuk masyarakat</small></div></div>
            @endif
            <div class="visual-catatan"><span class="visual-catatan-ikon" aria-hidden="true">✓</span><div><strong>Jelas sebelum mengajukan</strong><small>Persyaratan dapat dilihat lebih dulu</small></div></div>
        </div>
    </section>

    @if ($tampilan->pengumuman)
        <aside class="pengumuman-baru" aria-label="Pengumuman pelayanan"><span class="pengumuman-pita">Info layanan</span><p>{{ $tampilan->pengumuman }}</p><a href="{{ route('layanan.daftar') }}" aria-label="Lihat layanan">→</a></aside>
    @endif

    <section class="akses-cepat" aria-labelledby="judul-akses-cepat">
        <div class="section-kepala section-kepala-ringkas"><div><p class="label-kecil">Mulai dari kebutuhan Anda</p><h2 id="judul-akses-cepat">Akses cepat layanan</h2></div><a href="{{ route('layanan.daftar') }}">Semua layanan <span aria-hidden="true">→</span></a></div>
        <div class="akses-cepat-grid">
            @forelse ($kategoriLayanan as $kategori => $jumlah)
                @php $ikonKategori = match (true) { str_contains(mb_strtolower($kategori), 'penduduk') || str_contains(mb_strtolower($kategori), 'domisili') => '⌂', str_contains(mb_strtolower($kategori), 'keluarga') => '♡', str_contains(mb_strtolower($kategori), 'usaha') => '▣', default => '▤' }; @endphp
                <a class="akses-cepat-item" href="{{ route('layanan.daftar', ['q' => $kategori]) }}"><span class="akses-cepat-ikon" aria-hidden="true">{{ $ikonKategori }}</span><span class="akses-cepat-nama">{{ $kategori }}</span><span class="akses-cepat-jumlah">{{ $jumlah }} layanan <i aria-hidden="true">↗</i></span></a>
            @empty
                <a class="akses-cepat-item" href="{{ route('layanan.daftar') }}"><span class="akses-cepat-ikon" aria-hidden="true">▤</span><span class="akses-cepat-nama">Lihat layanan</span><span class="akses-cepat-jumlah">Buka katalog <i aria-hidden="true">↗</i></span></a>
            @endforelse
        </div>
    </section>

    <section class="bagian-publik layanan-unggulan" aria-labelledby="layanan-tersedia">
        <div class="section-kepala"><div><p class="label-kecil">Pelayanan administrasi</p><h2 id="layanan-tersedia">Pilihan layanan untuk warga</h2><p>Pilih layanan untuk melihat informasi dan persyaratan lengkap sebelum mengajukan.</p></div><a class="tautan-desktop" href="{{ route('layanan.daftar') }}">Lihat katalog layanan <span aria-hidden="true">→</span></a></div>
        <div class="grid-layanan">@forelse ($layananUnggulan as $item)<x-publik.kartu-layanan :layanan="$item" />@empty<div class="kotak info">Daftar layanan sedang disiapkan.</div>@endforelse</div>
        <a class="btn btn-sekunder semua-layanan-mobile" href="{{ route('layanan.daftar') }}">Lihat Semua Layanan →</a>
    </section>

    <section class="profil-ringkas" aria-labelledby="judul-profil-ringkas">
        <div class="profil-ringkas-garis" aria-hidden="true"></div>
        <div class="profil-ringkas-isi"><p class="label-kecil">Tentang portal</p><h2 id="judul-profil-ringkas">Pelayanan lebih dekat, informasi lebih terbuka.</h2><p>{{ $tampilan->isi_informasi ?: 'Gunakan portal ini untuk mencari layanan, melihat persyaratan, mengajukan permohonan, dan memantau prosesnya. Surat resmi yang selesai diproses diambil langsung di Balai Desa.' }}</p><a class="tautan-bergaris" href="{{ route('profil') }}">Lihat profil layanan desa <span aria-hidden="true">→</span></a></div>
        <div class="profil-ringkas-fakta"><div><span class="fakta-angka">{{ $jumlahLayanan }}</span><span>layanan aktif di katalog</span></div><div><span class="fakta-angka">{{ count($tampilan->jam()) }}</span><span>jadwal layanan tercantum</span></div><a href="{{ route('status') }}"><span class="fakta-link-ikon" aria-hidden="true">◷</span><span><strong>Sudah mengajukan?</strong><small>Lihat status permohonan</small></span><i aria-hidden="true">→</i></a></div>
    </section>

    <section class="bagian-publik bagian-alur" aria-labelledby="cara-ajukan">
        <div class="section-kepala"><div><p class="label-kecil">Mudah dan transparan</p><h2 id="cara-ajukan">Cara Mengajukan Permohonan</h2><p>Ikuti tiga langkah sederhana untuk memulai layanan.</p></div></div>
        @php
            $alurTeratur = $tampilan->langkah_alur ?: [];
            $gabungDeskripsi = static fn (array $langkah) => collect($langkah)->pluck('deskripsi')->filter()->implode(' ');
            $langkahAlur = [
                ['judul' => 'Daftar atau Masuk', 'deskripsi' => 'Buat akun warga atau masuk ke akun Anda untuk memulai pengajuan.'],
                ['judul' => 'Pilih Layanan & Isi Formulir', 'deskripsi' => $gabungDeskripsi(array_slice($alurTeratur, 0, 2)) ?: 'Pilih layanan yang sesuai, lengkapi formulir, dan siapkan dokumen persyaratan.'],
                ['judul' => 'Pantau dan Ambil', 'deskripsi' => $gabungDeskripsi(array_slice($alurTeratur, 2)) ?: 'Pantau status permohonan, lalu ambil surat fisik di Balai Desa saat siap.'],
            ];
        @endphp
        <ol class="alur-publik">@foreach ($langkahAlur as $indeks => $langkah)<li><span class="alur-publik-angka">{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $langkah['judul'] ?? 'Langkah layanan' }}</h3><p>{{ $langkah['deskripsi'] ?? '' }}</p></div>@if (! $loop->last)<span class="alur-publik-panah" aria-hidden="true">→</span>@endif</li>@endforeach</ol>
    </section>

    <section class="info-jam" aria-labelledby="info-jam-judul">
        <div class="info-jam-copy"><span class="jam-ornamen" aria-hidden="true">◷</span><p class="label-kecil">Kunjungan langsung</p><h2 id="info-jam-judul">Jam Layanan Balai Desa</h2><p>Pengajuan bisa dimulai secara online. Untuk pengambilan surat atau bantuan langsung, silakan datang pada jam layanan.</p><a class="tautan-bergaris" href="{{ route('profil') }}#kontak-desa">Lihat alamat dan kontak <span aria-hidden="true">→</span></a></div>
        <div class="jam-grid">@forelse ($tampilan->jam() as [$hari, $waktu])<div><strong>{{ $hari }}</strong><span>{{ $waktu ?: 'Informasi belum tersedia' }}</span></div>@empty<div><strong>Jam layanan</strong><span>Silakan hubungi kantor desa.</span></div>@endforelse</div>
    </section>
</x-publik.kerangka>
