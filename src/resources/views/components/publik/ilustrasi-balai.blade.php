@props(['judul' => 'Ilustrasi Balai Desa Bojong'])

<svg {{ $attributes->merge(['class' => 'ilustrasi-balai-svg', 'viewBox' => '0 0 640 480', 'role' => 'img', 'aria-label' => $judul]) }}>
    <defs>
        <linearGradient id="langit-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f6f2fc"/>
            <stop offset="1" stop-color="#e9e0f5"/>
        </linearGradient>
        <linearGradient id="tanah-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#d9e2cf"/>
            <stop offset="1" stop-color="#c6d3b8"/>
        </linearGradient>
        <linearGradient id="dinding-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffffff"/>
            <stop offset="1" stop-color="#f1e9fa"/>
        </linearGradient>
        <linearGradient id="atap-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#4b2a72"/>
            <stop offset="1" stop-color="#2a1040"/>
        </linearGradient>
    </defs>

    <rect width="640" height="480" fill="url(#langit-balai)"/>
    <circle cx="520" cy="88" r="34" fill="#e7d8f7" opacity=".9"/>
    <circle cx="520" cy="88" r="50" fill="none" stroke="#e7d8f7" stroke-width="1" opacity=".35"/>

    <g fill="#ffffff" opacity=".72">
        <path d="M70 92c8-14 26-17 36-7 4-10 20-13 28-3 10-4 22 2 23 12H67c0-1 1-2 3-2Z"/>
        <path d="M404 62c6-11 21-13 29-5 3-8 16-10 22-2 8-3 17 1 18 9h-71c0-1 1-2 2-2Z"/>
    </g>

    <path d="M0 330c70-42 126-30 180-8 50 20 92 8 140-8 74-24 138-10 190 12 44 18 90 22 130 10v144H0Z" fill="#e6e0ef"/>
    <path d="M0 364c80-26 140-16 200 4 62 21 116 4 170-10 70-18 132-8 180 10 34 13 64 16 90 10v102H0Z" fill="url(#tanah-balai)"/>

    <g>
        <rect x="150" y="108" width="3" height="276" fill="#7a6a58"/>
        <path d="M153 110h54v17h-54Z" fill="#6d3aa0"/>
        <path d="M153 127h54v17h-54Z" fill="#ffffff"/>
        <circle cx="151.5" cy="106" r="4" fill="#b9a3d6"/>
    </g>

    <g>
        <path d="M68 354c0-46 12-78 40-98 6 30 4 66-8 98Z" fill="#4f7658"/>
        <path d="M84 354c-16-38-10-70 12-92 12 24 12 58 4 92Z" fill="#5f8767"/>
        <rect x="82" y="330" width="7" height="46" rx="3" fill="#6b5845"/>
    </g>
    <g>
        <path d="M572 354c0-46-12-78-40-98-6 30-4 66 8 98Z" fill="#4f7658"/>
        <path d="M556 354c16-38 10-70-12-92-12 24-12 58-4 92Z" fill="#5f8767"/>
        <rect x="551" y="330" width="7" height="46" rx="3" fill="#6b5845"/>
    </g>

    <g>
        <rect x="188" y="366" width="264" height="13" rx="2" fill="#d8cfe6"/>
        <rect x="202" y="353" width="236" height="13" rx="2" fill="#e4dbef"/>
        <rect x="218" y="340" width="204" height="13" rx="2" fill="#eee8f7"/>

        <rect x="214" y="246" width="212" height="94" fill="url(#dinding-balai)"/>
        <rect x="214" y="246" width="212" height="8" fill="#d9cfe8"/>

        <path d="M196 246h248l-24-34H220Z" fill="url(#atap-balai)"/>
        <path d="M220 212h200l-22-32H242Z" fill="url(#atap-balai)"/>
        <path d="M242 180h156l-20-30H262Z" fill="url(#atap-balai)"/>
        <path d="M196 246h248" stroke="#b9a3d6" stroke-width="4"/>
        <path d="M220 212h200" stroke="#b9a3d6" stroke-width="3"/>
        <path d="M242 180h156" stroke="#b9a3d6" stroke-width="3"/>
        <path d="M262 150h116" stroke="#b9a3d6" stroke-width="3"/>
        <path d="M320 150v-16" stroke="#b9a3d6" stroke-width="3"/>
        <path d="M320 134l14 5-14 6Z" fill="#b9a3d6"/>

        <rect x="270" y="222" width="100" height="22" rx="2" fill="#3d1760" stroke="#b9a3d6" stroke-width="1.5"/>
        <text x="320" y="237" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-size="9" font-weight="700" letter-spacing="1.4" fill="#ffffff">BALAI DESA</text>

        <g fill="#ffffff" stroke="#d9cfe8" stroke-width="1.5">
            <rect x="232" y="270" width="13" height="72" rx="2"/>
            <rect x="282" y="270" width="13" height="72" rx="2"/>
            <rect x="345" y="270" width="13" height="72" rx="2"/>
            <rect x="395" y="270" width="13" height="72" rx="2"/>
        </g>
        <g fill="#e8dff2">
            <rect x="245" y="270" width="37" height="46"/>
            <rect x="358" y="270" width="37" height="46"/>
        </g>
        <g fill="#7e9aa0" stroke="#5d777d" stroke-width="1.5">
            <rect x="252" y="280" width="22" height="26" rx="1"/>
            <rect x="365" y="280" width="22" height="26" rx="1"/>
        </g>
        <path d="M263 280v26M252 293h22M376 280v26M365 293h22" stroke="#5d777d" stroke-width="1"/>

        <path d="M300 366v-52a20 20 0 0 1 40 0v52Z" fill="#3d1760"/>
        <path d="M306 366v-50a14 14 0 0 1 28 0v50Z" fill="#5b3a8c"/>
        <circle cx="327" cy="338" r="2.5" fill="#d8c8ee"/>

        <rect x="214" y="316" width="212" height="4" fill="#b9a3d6" opacity=".55"/>
    </g>

    <g>
        <path d="M262 354c0-20 8-34 20-42 2 18 0 32-6 42Z" fill="#557a5f"/>
        <path d="M384 354c0-20-8-34-20-42-2 18 0 32 6 42Z" fill="#557a5f"/>
    </g>

    <g>
        <circle cx="302" cy="382" r="6" fill="#d9a47d"/>
        <path d="M296 390h12l4 22h-20Z" fill="#3d1760"/>
        <path d="M296 412v12M308 412v12" stroke="#2a1040" stroke-width="3" stroke-linecap="round"/>
        <circle cx="340" cy="382" r="6" fill="#c98f6a"/>
        <path d="M334 390h12l4 22h-20Z" fill="#b9a3d6"/>
        <path d="M334 412v12M346 412v12" stroke="#6d3aa0" stroke-width="3" stroke-linecap="round"/>
    </g>

    <path d="M286 436h68l22 44H264Z" fill="#e9e1f3"/>
    <path d="M300 436h40l12 44h-64Z" fill="#f5ede0"/>

    <g fill="#b9a3d6" opacity=".55">
        <circle cx="214" cy="430" r="3"/>
        <circle cx="426" cy="430" r="3"/>
        <circle cx="198" cy="446" r="2"/>
        <circle cx="442" cy="446" r="2"/>
    </g>
</svg>
