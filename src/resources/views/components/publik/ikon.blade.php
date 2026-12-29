@props(['nama' => 'dokumen', 'ukuran' => 20, 'kelas' => ''])

@php
    $kelas = trim($kelas . ($nama === 'whatsapp' ? ' ikon-whatsapp' : ''));
@endphp

<svg {{ $attributes->merge(['class' => 'ikon ' . $kelas, 'width' => $ukuran, 'height' => $ukuran, 'viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.75', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
    @switch($nama)
        @case('beranda')
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1Z"/>
            @break
        @case('profil')
            <path d="M3 21h18M5 21V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v15M15 10h2a2 2 0 0 1 2 2v9"/>
            <path d="M9 8h2M9 12h2M9 16h2"/>
            @break
        @case('layanan')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <path d="M14 2v6h6M9 13h6M9 17h6"/>
            @break
        @case('status')
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-3.5-3.5M8 11h6M11 8v6"/>
            @break
        @case('informasi')
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
            @break
        @case('cari')
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-3.5-3.5"/>
            @break
        @case('panah-kanan')
            <path d="M5 12h14M13 6l6 6-6 6"/>
            @break
        @case('panah-kiri')
            <path d="M19 12H5M11 18l-6-6 6-6"/>
            @break
        @case('panah-bawah')
            <path d="m6 9 6 6 6-6"/>
            @break
        @case('panah-atas')
            <path d="M12 19V5M6 11l6-6 6 6"/>
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16"/>
            @break
        @case('tutup')
            <path d="M6 6l12 12M18 6 6 18"/>
            @break
        @case('matahari')
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
            @break
        @case('bulan')
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>
            @break
        @case('jam')
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
            @break
        @case('telepon')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.8 2.1Z"/>
            @break
        @case('ponsel')
            <rect x="7" y="2" width="10" height="20" rx="2.5"/>
            <path d="M11 18.5h2"/>
            @break
        @case('surat')
            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path d="m3 7 9 6 9-6"/>
            @break
        @case('lokasi')
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
            <circle cx="12" cy="10" r="3"/>
            @break
        @case('whatsapp')
            <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.6A8.5 8.5 0 1 1 21 11.5Z"/>
            <path d="M8.5 8.5c.4-.4.8-.4 1.1 0l1 1.6c.2.3.2.6 0 .9l-.6.7a6.4 6.4 0 0 0 3.3 3.3l.7-.6c.3-.2.6-.2.9 0l1.6 1c.4.3.4.7 0 1.1-1 1-2.4 1.1-3.7.5a10.5 10.5 0 0 1-4.8-4.8c-.6-1.3-.5-2.7.5-3.7Z"/>
            @break
        @case('cek')
            <path d="m5 12 4 4L19 6"/>
            @break
        @case('cek-lingkaran')
            <circle cx="12" cy="12" r="9"/>
            <path d="m8 12 3 3 5-6"/>
            @break
        @case('peringatan')
            <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            <path d="M12 9v4M12 17h.01"/>
            @break
        @case('unggah')
            <path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>
            @break
        @case('dokumen')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <path d="M14 2v6h6M9 13h6M9 17h6"/>
            @break
        @case('dokumen-cek')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <path d="M14 2v6h6M9 15l2 2 4-4"/>
            @break
        @case('pengguna')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21v-1a8 8 0 0 1 16 0v1"/>
            @break
        @case('keluarga')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>
            @break
        @case('usaha')
            <path d="M3 9 4.5 4h15L21 9M3 9v11h18V9M3 9h18M9 20v-6h6v6"/>
            @break
        @case('penduduk')
            <rect x="3" y="4" width="18" height="16" rx="2"/>
            <circle cx="9" cy="10" r="2"/>
            <path d="M6 16c.5-1.5 1.5-2 3-2s2.5.5 3 2M14 9h4M14 13h4"/>
            @break
        @case('umum')
            <circle cx="12" cy="12" r="9"/>
            <path d="M3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9c-2.5-2.5-3.5-5.5-3.5-9s1-6.5 3.5-9Z"/>
            @break
        @case('bantuan')
            <circle cx="12" cy="12" r="9"/>
            <path d="M9.1 9a3 3 0 1 1 5.8 1c-.5 1.1-1.9 1.5-2.4 2.6M12 17h.01"/>
            @break
        @case('peta')
            <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3Z"/>
            <path d="M9 3v15M15 6v15"/>
            @break
        @case('kalender')
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M16 3v4M8 3v4M3 11h18"/>
            @break
        @case('keluar')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
            @break
        @case('salin')
            <rect x="9" y="9" width="11" height="11" rx="2"/>
            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
            @break
        @case('perbaiki')
            <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
            @break
        @case('perisai')
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
            <path d="m9 12 2 2 4-4"/>
            @break
        @case('bintang')
            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6-5.4-2.9-5.4 2.9 1-6-4.4-4.3 6.1-.9Z"/>
            @break
        @case('eksternal')
            <path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            @break
        @case('kunci')
            <rect x="3" y="11" width="18" height="10" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            @break
        @case('sandi')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            @break
        @case('sandi-tutup')
            <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.1 6.1A17 17 0 0 0 2 12s3.5 7 10 7a10.5 10.5 0 0 0 4.1-.8"/>
            @break
        @case('rumah')
            <path d="m3 11 9-8 9 8M5 10v10h14V10M9 20v-6h6v6"/>
            @break
        @case('gedung')
            <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h.01M15 7h.01M9 11h.01M15 11h.01M9 15h.01M15 15h.01M10 21v-4h4v4"/>
            @break
        @case('kotak')
            <path d="M21 8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
            @break
        @case('daftar')
            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
            @break
        @case('tambah')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('silang')
            <path d="M6 6l12 12M18 6 6 18"/>
            @break
        @case('unduh')
            <path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>
            @break
        @case('kembali')
            <path d="M9 14 4 9l5-5"/>
            <path d="M4 9h10a6 6 0 0 1 0 12h-3"/>
            @break
        @case('kendaraan')
            <path d="M5 17h14M6 17l1.5-6h9L18 17M7 17v3M17 17v3M8 11V7h8v4"/>
            @break
        @default
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8v4M12 16h.01"/>
    @endswitch
</svg>
