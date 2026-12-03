<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul !== '' ? $judul . ' | ' : '' }}{{ $situs->nama_situs }}</title>
    <link rel="stylesheet" href="{{ asset('css/publik.css') }}?v={{ file_exists(public_path('css/publik.css')) ? filemtime(public_path('css/publik.css')) : 1 }}">
</head>
<body>
    <div class="strip">
        <div class="kontainer">
            Portal Resmi Pelayanan Masyarakat
            @if ($situs->ringkasJam() !== '')
                &middot; Jam Layanan Balai Desa: {{ $situs->ringkasJam() }}
            @endif
        </div>
    </div>

    <header class="header">
        <div class="kontainer header-isi">
            <a class="brand" href="{{ url('/') }}">
                @if ($situs->logoUrl())
                    <img class="logo" src="{{ $situs->logoUrl() }}" alt="Logo {{ $situs->nama_instansi }}">
                @else
                    <span class="logo logo-awal" aria-hidden="true">{{ mb_strtoupper(mb_substr($situs->nama_instansi ?: 'D', 0, 1)) }}</span>
                @endif
                <span class="brand-teks">
                    <strong>{{ $situs->nama_instansi }}</strong>
                    <small>{{ $situs->tagline }}</small>
                </span>
            </a>
            <nav class="nav" aria-label="Menu utama">
                <a href="{{ url('/') }}">Beranda</a>
                @auth
                    <form method="POST" action="{{ route('keluar') }}">
                        @csrf
                        <button type="submit" class="nav-tombol">Keluar</button>
                    </form>
                @else
                    <a class="nav-masuk" href="{{ route('login') }}">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="kontainer utama">
        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="kontainer footer-kolom">
            <div>
                <h3>{{ $situs->nama_instansi }}</h3>
                @if ($situs->alamat_kantor)
                    <p>{{ $situs->alamat_kantor }}</p>
                @endif
                @if ($situs->kode_pos)
                    <p>Kode Pos {{ $situs->kode_pos }}</p>
                @endif
            </div>
            <div>
                <h3>Jam Layanan &amp; Pengambilan</h3>
                <ul>
                    @foreach ($situs->jam() as [$hari, $waktu])
                        <li><strong>{{ $hari }}</strong>@if ($waktu !== ''): {{ $waktu }}@endif</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3>Kontak &amp; Informasi</h3>
                <ul>
                    @if ($situs->telepon)
                        <li>Telepon: {{ $situs->telepon }}</li>
                    @endif
                    @if ($situs->whatsapp)
                        <li>WhatsApp: {{ $situs->whatsapp }}</li>
                    @endif
                    @if ($situs->email)
                        <li>Email: <a href="mailto:{{ $situs->email }}">{{ $situs->email }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="footer-bawah">
            <div class="kontainer">&copy; {{ date('Y') }} {{ $situs->teks_footer }}</div>
        </div>
    </footer>

    <script src="{{ asset('js/publik.js') }}?v={{ file_exists(public_path('js/publik.js')) ? filemtime(public_path('js/publik.js')) : 1 }}" defer></script>
</body>
</html>
