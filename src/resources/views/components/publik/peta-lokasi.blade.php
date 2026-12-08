@props(['situs' => null, 'judul' => 'Peta lokasi Balai Desa Bojong'])

@php
    $semat = $situs?->petaEmbedUrl();
@endphp

@if ($semat)
    <iframe
        class="peta-google"
        src="{{ $semat }}"
        title="{{ $judul }}"
        loading="lazy"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
    ></iframe>
@else
<svg class="peta-ilustrasi" viewBox="0 0 1200 675" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Ilustrasi peta lokasi Balai Desa Bojong">
    <rect class="peta-lapangan" width="1200" height="675" rx="18" />
    <path class="peta-air" d="M0 520 C 220 470, 420 560, 620 520 S 1020 430, 1200 500 V 675 H 0 Z" />
    <rect class="peta-patok" x="90" y="70" width="180" height="120" rx="10" />
    <rect class="peta-patok" x="330" y="210" width="150" height="110" rx="10" />
    <rect class="peta-patok" x="760" y="90" width="140" height="100" rx="10" />
    <rect class="peta-patok" x="920" y="300" width="160" height="120" rx="10" />
    <rect class="peta-ruang" x="180" y="330" width="150" height="90" rx="10" />
    <rect class="peta-ruang" x="700" y="430" width="170" height="100" rx="10" />
    <path class="peta-jalan-ambang" d="M -20 150 C 240 200, 420 90, 660 130 S 1080 220, 1240 150" />
    <path class="peta-jalan-utama" d="M -20 150 C 240 200, 420 90, 660 130 S 1080 220, 1240 150" />
    <path class="peta-jalan-ambang" d="M 180 -20 C 220 200, 140 420, 200 700" />
    <path class="peta-jalan-utama" d="M 180 -20 C 220 200, 140 420, 200 700" />
    <path class="peta-jalan-gelap" d="M 430 0 C 460 220, 400 430, 460 700" />
    <g class="peta-makamah">
        <circle class="peta-makamah-gelap" cx="600" cy="330" r="34" />
        <circle class="peta-makamah-inti" cx="600" cy="330" r="20" />
    </g>
    <text class="peta-teks" x="600" y="420" text-anchor="middle">Balai Desa Bojong</text>
    <text class="peta-teks peta-teks-kecil" x="600" y="448" text-anchor="middle">Jl. Raya Bojong, Cikupa</text>
</svg>

@endif
