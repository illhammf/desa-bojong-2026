<x-publik.kerangka judul="Beranda" judul-halaman="Portal Layanan Administrasi Desa Bojong" deskripsi-halaman="Temukan layanan administrasi Desa Bojong, pelajari persyaratannya, dan ajukan permohonan secara online." halaman-aktif="beranda">
    <section class="hero-publik">
        <div class="hero-konten">
            <p class="label-kecil">Portal Resmi Pemerintah Desa Bojong</p>
            <h2>{{ $tampilan->judul_hero ?: 'Portal Layanan Administrasi Desa Bojong' }}</h2>
            <p>{{ $tampilan->deskripsi_hero ?: 'Ajukan layanan administrasi dengan mudah. Pantau prosesnya secara online dan ambil surat fisik di Balai Desa.' }}</p>
            <div class="hero-aksi"><a class="btn btn-emas" href="{{ route('layanan.daftar') }}">Lihat Semua Layanan</a><a class="btn btn-outline-putih" href="{{ auth()->check() && ! auth()->user()->hasRole('masyarakat') ? route('beranda') : (auth()->check() ? route('layanan.daftar') : route('login')) }}">{{ auth()->check() && ! auth()->user()->hasRole('masyarakat') ? 'Buka Panel Anda' : 'Ajukan Sekarang' }}</a></div>
            <p class="hero-meta">{{ \App\Models\JenisLayanan::aktif()->count() }} jenis layanan <span aria-hidden="true">·</span> {{ $tampilan->ringkasJam() ?: 'Informasi jam layanan tersedia di bawah' }}</p>
        </div>
        <div class="hero-ilustrasi" aria-hidden="true"><span>BOJONG</span><div class="ilustrasi-balai"><i></i><i></i><i></i></div><small>Pemerintah Desa Bojong</small></div>
    </section>

    @if ($tampilan->pengumuman)<div class="pengumuman">{{ $tampilan->pengumuman }}</div>@endif

    <section class="bagian-publik" aria-labelledby="cara-ajukan">
        <div class="bagian-heading"><p class="label-kecil">Mudah dan transparan</p><h2 id="cara-ajukan">Cara Mengajukan Permohonan</h2><p>Ikuti tiga langkah sederhana untuk memulai layanan.</p></div>
        <div class="langkah-grid">
            <article class="langkah"><span class="langkah-nomor">01</span><span class="langkah-ikon" aria-hidden="true">◎</span><h3>Daftar atau Masuk</h3><p>Buat akun warga atau masuk ke akun Anda.</p></article>
            <article class="langkah"><span class="langkah-nomor">02</span><span class="langkah-ikon" aria-hidden="true">▤</span><h3>Pilih Layanan</h3><p>Lengkapi formulir dan siapkan dokumen persyaratan.</p></article>
            <article class="langkah"><span class="langkah-nomor">03</span><span class="langkah-ikon" aria-hidden="true">⌂</span><h3>Pantau dan Ambil</h3><p>Pantau status, lalu ambil surat fisik di Balai Desa.</p></article>
        </div>
    </section>

    <section class="bagian-publik layanan-unggulan" aria-labelledby="layanan-tersedia">
        <div class="bagian-heading heading-dengan-link"><div><p class="label-kecil">Untuk kebutuhan warga</p><h2 id="layanan-tersedia">Layanan Tersedia</h2><p>Pilih layanan untuk melihat persyaratan dan informasi lengkap.</p></div><a class="tautan-desktop" href="{{ route('layanan.daftar') }}">Lihat semua layanan →</a></div>
        <div class="grid-layanan">@forelse ($layananUnggulan as $item)<x-publik.kartu-layanan :layanan="$item" />@empty<div class="kotak info">Daftar layanan sedang disiapkan.</div>@endforelse</div>
        <a class="btn btn-sekunder semua-layanan-mobile" href="{{ route('layanan.daftar') }}">Lihat Semua Layanan →</a>
    </section>

    <section class="info-jam" aria-labelledby="info-jam-judul">
        <div><p class="label-kecil">Kami siap membantu</p><h2 id="info-jam-judul">Jam Layanan Balai Desa</h2><p>Pengajuan dapat dimulai secara online. Pengambilan surat dilakukan langsung di Balai Desa Bojong.</p></div>
        <div class="jam-grid">@forelse ($tampilan->jam() as [$hari, $waktu])<div><strong>{{ $hari }}</strong><span>{{ $waktu ?: 'Informasi belum tersedia' }}</span></div>@empty<div><strong>Jam layanan</strong><span>Silakan hubungi kantor desa.</span></div>@endforelse</div>
        @if ($tampilan->email || $tampilan->kontak())<a class="tautan-kontak" href="{{ $tampilan->email ? 'mailto:'.$tampilan->email : 'tel:'.$tampilan->telepon }}">Hubungi Kami →</a>@endif
    </section>
</x-publik.kerangka>
