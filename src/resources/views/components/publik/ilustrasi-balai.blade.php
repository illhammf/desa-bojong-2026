@props(['judul' => 'Ilustrasi Balai Desa Bojong'])

<svg {{ $attributes->merge(['class' => 'ilustrasi-balai-svg', 'viewBox' => '0 0 640 480', 'role' => 'img', 'aria-label' => $judul]) }}>
    <defs>
        <linearGradient id="langit-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" style="stop-color: var(--bd-langit-a)"/>
            <stop offset="1" style="stop-color: var(--bd-langit-b)"/>
        </linearGradient>
        <linearGradient id="tanah-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" style="stop-color: var(--bd-tanah-a)"/>
            <stop offset="1" style="stop-color: var(--bd-tanah-b)"/>
        </linearGradient>
        <linearGradient id="dinding-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" style="stop-color: var(--bd-dinding-a)"/>
            <stop offset="1" style="stop-color: var(--bd-dinding-b)"/>
        </linearGradient>
        <linearGradient id="atap-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" style="stop-color: var(--bd-atap-a)"/>
            <stop offset="1" style="stop-color: var(--bd-atap-b)"/>
        </linearGradient>
        <radialGradient id="cahaya-balai" cx=".5" cy=".5" r=".5">
            <stop offset="0" stop-color="#ffc46b" stop-opacity=".55"/>
            <stop offset="1" stop-color="#ffc46b" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="sorot-balai" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffc46b" stop-opacity=".5"/>
            <stop offset="1" stop-color="#ffc46b" stop-opacity="0"/>
        </linearGradient>
    </defs>

    <rect width="640" height="480" fill="url(#langit-balai)"/>
    <g class="bd-siang">
        <circle cx="520" cy="88" r="34" fill="#e7d8f7" opacity=".9"/>
        <circle cx="520" cy="88" r="50" fill="none" stroke="#e7d8f7" stroke-width="1" opacity=".35"/>
    </g>
    <g class="bd-malam">
        <circle cx="520" cy="88" r="74" fill="#ffe7b8" opacity=".07"/>
        <circle cx="520" cy="88" r="52" fill="#ffe7b8" opacity=".1"/>
        <path d="M534 58a34 34 0 1 0 17 47 29 29 0 0 1-17-47Z" fill="#ffe7b8"/>
        <g fill="#ffffff">
            <circle cx="60" cy="48" r="1.6"/><circle cx="128" cy="168" r="1.2"/><circle cx="186" cy="60" r="1.8"/>
            <circle cx="262" cy="34" r="1.2"/><circle cx="318" cy="92" r="1.5"/><circle cx="380" cy="40" r="1.9"/>
            <circle cx="446" cy="134" r="1.2"/><circle cx="600" cy="38" r="1.5"/><circle cx="586" cy="170" r="1.4"/>
            <circle cx="34" cy="220" r="1.4"/><circle cx="478" cy="206" r="1.2"/><circle cx="96" cy="108" r="1.1"/>
        </g>
    </g>

    <g style="fill: var(--bd-awan)" opacity=".72">
        <path d="M70 92c8-14 26-17 36-7 4-10 20-13 28-3 10-4 22 2 23 12H67c0-1 1-2 3-2Z"/>
        <path d="M404 62c6-11 21-13 29-5 3-8 16-10 22-2 8-3 17 1 18 9h-71c0-1 1-2 2-2Z"/>
    </g>

    <path d="M0 330c70-42 126-30 180-8 50 20 92 8 140-8 74-24 138-10 190 12 44 18 90 22 130 10v144H0Z" style="fill: var(--bd-bukit)"/>
    <path d="M0 364c80-26 140-16 200 4 62 21 116 4 170-10 70-18 132-8 180 10 34 13 64 16 90 10v102H0Z" fill="url(#tanah-balai)"/>

    <g>
        <rect x="150" y="108" width="3" height="276" fill="#7a6a58"/>
        <path d="M153 110h54v17h-54Z" fill="#c8202f"/>
        <path d="M153 127h54v17h-54Z" fill="#ffffff"/>
        <circle cx="151.5" cy="106" r="4" fill="#b9a3d6"/>
    </g>

    <g>
        <path d="M68 354c0-46 12-78 40-98 6 30 4 66-8 98Z" style="fill: var(--bd-daun-a)"/>
        <path d="M84 354c-16-38-10-70 12-92 12 24 12 58 4 92Z" style="fill: var(--bd-daun-b)"/>
        <rect x="82" y="330" width="7" height="46" rx="3" style="fill: var(--bd-batang)"/>
    </g>
    <g>
        <path d="M572 354c0-46-12-78-40-98-6 30-4 66 8 98Z" style="fill: var(--bd-daun-a)"/>
        <path d="M556 354c16-38 10-70-12-92-12 24-12 58-4 92Z" style="fill: var(--bd-daun-b)"/>
        <rect x="551" y="330" width="7" height="46" rx="3" style="fill: var(--bd-batang)"/>
    </g>

    <g>
        <rect x="188" y="366" width="264" height="13" rx="2" style="fill: var(--bd-tangga-a)"/>
        <rect x="202" y="353" width="236" height="13" rx="2" style="fill: var(--bd-tangga-b)"/>
        <rect x="218" y="340" width="204" height="13" rx="2" style="fill: var(--bd-tangga-c)"/>

        <rect x="214" y="246" width="212" height="94" fill="url(#dinding-balai)"/>
        <rect x="214" y="246" width="212" height="8" style="fill: var(--bd-lis-muda)"/>

        <path d="M196 246h248l-24-34H220Z" fill="url(#atap-balai)"/>
        <path d="M220 212h200l-22-32H242Z" fill="url(#atap-balai)"/>
        <path d="M242 180h156l-20-30H262Z" fill="url(#atap-balai)"/>
        <path d="M196 246h248" style="stroke: var(--bd-lis)" stroke-width="4"/>
        <path d="M220 212h200" style="stroke: var(--bd-lis)" stroke-width="3"/>
        <path d="M242 180h156" style="stroke: var(--bd-lis)" stroke-width="3"/>
        <path d="M262 150h116" style="stroke: var(--bd-lis)" stroke-width="3"/>
        <path d="M320 150v-16" style="stroke: var(--bd-lis)" stroke-width="3"/>
        <path d="M320 134l14 5-14 6Z" style="fill: var(--bd-lis)"/>

        <rect x="270" y="222" width="100" height="22" rx="2" style="fill: var(--bd-papan); stroke: var(--bd-lis)" stroke-width="1.5"/>
        <text x="320" y="237" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-size="9" font-weight="700" letter-spacing="1.4" fill="#ffffff">BALAI DESA</text>

        <g style="fill: var(--bd-tiang); stroke: var(--bd-lis-muda)" stroke-width="1.5">
            <rect x="232" y="270" width="13" height="72" rx="2"/>
            <rect x="282" y="270" width="13" height="72" rx="2"/>
            <rect x="345" y="270" width="13" height="72" rx="2"/>
            <rect x="395" y="270" width="13" height="72" rx="2"/>
        </g>
        <g style="fill: var(--bd-sisi)">
            <rect x="245" y="270" width="37" height="46"/>
            <rect x="358" y="270" width="37" height="46"/>
        </g>
        <g style="fill: var(--bd-kaca); stroke: var(--bd-kusen)" stroke-width="1.5">
            <rect x="252" y="280" width="22" height="26" rx="1"/>
            <rect x="365" y="280" width="22" height="26" rx="1"/>
        </g>
        <path d="M263 280v26M252 293h22M376 280v26M365 293h22" style="stroke: var(--bd-kusen)" stroke-width="1"/>

        <path d="M300 366v-52a20 20 0 0 1 40 0v52Z" style="fill: var(--bd-pintu)"/>
        <path d="M306 366v-50a14 14 0 0 1 28 0v50Z" style="fill: var(--bd-daun-pintu)"/>
        <circle cx="327" cy="338" r="2.5" fill="#d8c8ee"/>

        <rect x="214" y="316" width="212" height="4" style="fill: var(--bd-lis)" opacity=".55"/>
    </g>

    <g>
        <path d="M262 354c0-20 8-34 20-42 2 18 0 32-6 42Z" style="fill: var(--bd-perdu)"/>
        <path d="M384 354c0-20-8-34-20-42-2 18 0 32 6 42Z" style="fill: var(--bd-perdu)"/>
    </g>

    <g>
        <circle cx="302" cy="382" r="6" fill="#d9a47d"/>
        <path d="M296 390h12l4 22h-20Z" fill="#3d1760"/>
        <path d="M296 412v12M308 412v12" stroke="#2a1040" stroke-width="3" stroke-linecap="round"/>
        <circle cx="340" cy="382" r="6" fill="#c98f6a"/>
        <path d="M334 390h12l4 22h-20Z" fill="#b9a3d6"/>
        <path d="M334 412v12M346 412v12" stroke="#6d3aa0" stroke-width="3" stroke-linecap="round"/>
    </g>

    <path d="M286 436h68l22 44H264Z" style="fill: var(--bd-jalan-a)"/>
    <path d="M300 436h40l12 44h-64Z" style="fill: var(--bd-jalan-b)"/>

    <g class="bd-malam">
        <ellipse cx="263" cy="293" rx="46" ry="40" fill="url(#cahaya-balai)"/>
        <ellipse cx="376" cy="293" rx="46" ry="40" fill="url(#cahaya-balai)"/>
        <ellipse cx="320" cy="336" rx="64" ry="58" fill="url(#cahaya-balai)"/>
        <path d="M304 366h32l62 114H242Z" fill="url(#sorot-balai)"/>
        <g fill="#ffe08a">
            <circle class="bd-kunang" cx="112" cy="330" r="2.4"/>
            <circle class="bd-kunang" cx="150" cy="404" r="2"/>
            <circle class="bd-kunang" cx="486" cy="352" r="2.4"/>
            <circle class="bd-kunang" cx="528" cy="410" r="2"/>
            <circle class="bd-kunang" cx="596" cy="336" r="2.2"/>
            <circle class="bd-kunang" cx="54" cy="392" r="2.2"/>
        </g>
    </g>

    <g fill="#b9a3d6" opacity=".55">
        <circle cx="214" cy="430" r="3"/>
        <circle cx="426" cy="430" r="3"/>
        <circle cx="198" cy="446" r="2"/>
        <circle cx="442" cy="446" r="2"/>
    </g>
</svg>
