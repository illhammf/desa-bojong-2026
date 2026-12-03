<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judulHalaman !== '' ? $judulHalaman . ' | ' : '' }}{{ $situs->nama_situs }}</title>
    @if ($deskripsiHalaman)<meta name="description" content="{{ $deskripsiHalaman }}">@endif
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
    </script>
    <link rel="stylesheet" href="{{ asset('css/publik.css') }}?v={{ file_exists(public_path('css/publik.css')) ? filemtime(public_path('css/publik.css')) : 1 }}">
</head>
<body>
    <div class="progres-halaman" aria-hidden="true"><span data-progres-gulir></span></div>
    <div class="super-header">
        <span>{{ $situs->tagline ?: 'Portal Resmi Pelayanan Masyarakat Desa Bojong' }}</span>
        <span class="super-header-lokasi">{{ $situs->nama_instansi }}</span>
    </div>

    <header class="header-utama">
        <div class="container header-isi">
            <a class="logo-situs" href="{{ route('beranda.publik') }}" aria-label="Beranda {{ $situs->nama_instansi }}">
                @if ($situs->logoUrl())
                    <img class="logo" src="{{ $situs->logoUrl() }}" alt="Lambang {{ $situs->nama_instansi }}">
                @else
                    <span class="logo-inisial" aria-hidden="true">{{ mb_strtoupper(mb_substr($situs->nama_instansi ?: 'D', 0, 1)) }}</span>
                @endif
                <span class="brand-teks"><strong class="nama-situs">{{ $situs->nama_instansi }}</strong><small class="slogan-situs">{{ $situs->tagline }}</small></span>
            </a>
            <nav class="nav-utama" aria-label="Navigasi utama">
                <a href="{{ route('beranda.publik') }}" @class(['aktif' => $halamanAktif === 'beranda'])>Beranda</a>
                <a href="{{ route('profil') }}" @class(['aktif' => $halamanAktif === 'profil'])>Profil Desa</a>
                <a href="{{ route('layanan.daftar') }}" @class(['aktif' => $halamanAktif === 'layanan'])>Layanan</a>
                <a href="{{ route('status') }}" @class(['aktif' => $halamanAktif === 'status'])>Cek Status</a>
            </nav>
            <div class="aksi-header">
                <button type="button" class="tombol-tema" data-tema-toggle aria-label="Aktifkan mode gelap" aria-pressed="false"><span class="tema-ikon" aria-hidden="true">☾</span><span data-tema-label>Gelap</span></button>
                @auth
                    <a href="{{ route('beranda') }}" class="tombol-sekunder-kecil">Dashboard</a>
                    <form method="POST" action="{{ route('keluar') }}">@csrf<button type="submit" class="tombol-primer-kecil">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="tombol-primer-kecil">Masuk</a>
                @endauth
            </div>
            <button type="button" class="tombol-hamburger" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-mobile"><span></span><span></span><span></span></button>
        </div>
        <nav class="nav-mobile tersembunyi" id="nav-mobile" aria-label="Navigasi seluler" inert>
            <a href="{{ route('beranda.publik') }}">Beranda</a><a href="{{ route('profil') }}">Profil Desa</a><a href="{{ route('layanan.daftar') }}">Layanan</a><a href="{{ route('status') }}">Cek Status</a>
            <button type="button" class="tombol-tema tema-seluler" data-tema-toggle aria-label="Aktifkan mode gelap" aria-pressed="false"><span class="tema-ikon" aria-hidden="true">☾</span><span data-tema-label>Mode gelap</span></button>
            @auth<a href="{{ route('beranda') }}">Dashboard</a><form method="POST" action="{{ route('keluar') }}">@csrf<button type="submit">Keluar</button></form>@else<a href="{{ route('login') }}">Masuk</a>@endauth
        </nav>
    </header>

    <h1 class="sr-only">{{ $judulHalaman }}</h1>
    <main class="kontainer utama">{{ $slot }}</main>

    <footer class="footer">
        <div class="kontainer footer-kolom">
            <div><h3>{{ $situs->nama_instansi }}</h3>@if ($situs->alamat_kantor)<p>{{ $situs->alamat_kantor }}</p>@endif @if ($situs->kode_pos)<p>Kode Pos {{ $situs->kode_pos }}</p>@endif</div>
            <div><h3>Jam Layanan &amp; Pengambilan</h3><ul>@foreach ($situs->jam() as [$hari, $waktu])<li><strong>{{ $hari }}</strong>@if ($waktu !== ''): {{ $waktu }}@endif</li>@endforeach</ul></div>
            <div><h3>Kontak &amp; Informasi</h3><ul>@if ($situs->telepon)<li>Telepon: {{ $situs->telepon }}</li>@endif @if ($situs->whatsapp)<li>WhatsApp: {{ $situs->whatsapp }}</li>@endif @if ($situs->email)<li>Email: <a href="mailto:{{ $situs->email }}">{{ $situs->email }}</a></li>@endif</ul></div>
        </div>
        <div class="footer-bawah"><div class="kontainer">&copy; {{ date('Y') }} {{ $situs->teks_footer }}</div></div>
    </footer>
    <button type="button" class="tombol-kembali-atas" data-kembali-atas aria-label="Kembali ke bagian atas" title="Kembali ke atas" hidden><span aria-hidden="true">↑</span></button>
    <script src="{{ asset('js/publik.js') }}?v={{ file_exists(public_path('js/publik.js')) ? filemtime(public_path('js/publik.js')) : 1 }}" defer></script>
</body>
</html>
