@props(['adegan' => 'pilih'])

{{--
    Satu lembar surat yang sama dalam enam keadaan. Dipakai di alur beranda dan di ruang warga, supaya gambar yang dilihat
    warga saat belajar caranya sama dengan gambar status permohonannya sendiri. Murni hiasan: artinya selalu tertulis di
    sebelahnya, jadi disembunyikan dari pembaca layar.
    Adegan: pilih, isi, kirim, periksa, perbaiki, proses, siap.
--}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/lembar-surat.css') }}?v={{ file_exists(public_path('css/lembar-surat.css')) ? filemtime(public_path('css/lembar-surat.css')) : 1 }}">
    @endpush
@endonce

<svg {{ $attributes->merge(['class' => 'lembar-surat lembar-'.$adegan, 'viewBox' => '0 0 160 160', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
    <circle class="ls-alas" cx="80" cy="80" r="75"/>

    @if ($adegan === 'pilih')
        <g class="ls-susun">
            <rect class="ls-kertas ls-kertas-belakang" x="44" y="32" width="72" height="94" rx="4" transform="rotate(-15 80 122)"/>
            <rect class="ls-kertas ls-kertas-belakang" x="44" y="32" width="72" height="94" rx="4" transform="rotate(15 80 122)"/>
        </g>
    @elseif ($adegan === 'isi')
        <rect class="ls-ponsel" x="35" y="15" width="90" height="130" rx="13"/>
        <path class="ls-ponsel-garis" d="M71 21.5h18"/>
    @elseif ($adegan === 'kirim')
        <path class="ls-amplop-dalam" d="M28 82 80 46l52 36v52H28Z"/>
    @elseif ($adegan === 'siap')
        <path class="ls-atap" d="M8 78 34 50h92l26 28Z"/>
        <path class="ls-atap ls-atap-atas" d="M32 47 52 27h56l20 20Z"/>
    @endif

    <g class="ls-lembar">
        <rect class="ls-kertas" x="44" y="30" width="72" height="{{ $adegan === 'isi' ? 104 : 96 }}" rx="4"/>
        <circle class="ls-kop" cx="55.5" cy="41" r="5"/>
        <path class="ls-kop-garis" d="M64.5 38.6h34M64.5 43.6h24"/>
        <path class="ls-kop-batas" d="M50 51h60"/>

        @if ($adegan === 'isi')
            <g class="ls-kolom">
                <rect x="50" y="57" width="60" height="12" rx="2.5"/>
                <rect x="50" y="73" width="60" height="12" rx="2.5"/>
                <rect x="50" y="89" width="27" height="21" rx="2.5"/>
                <rect x="83" y="89" width="27" height="21" rx="2.5"/>
            </g>
            <path class="ls-tulis" pathLength="1" d="M54 63h34"/>
            <path class="ls-tulis ls-tulis-2" pathLength="1" d="M54 79h46"/>
            <path class="ls-foto" d="m53 106 7-8 5 5 3-3 6 6"/>
            <circle class="ls-foto-titik" cx="70" cy="94.5" r="2"/>
            <path class="ls-foto-tambah" d="M96.5 95v9M92 99.5h9"/>
            <rect class="ls-tombol" x="50" y="116" width="60" height="11" rx="3"/>
        @elseif ($adegan === 'periksa')
            <path class="ls-baris" d="M60 61h48M60 72h42M60 83h48M60 94h30"/>
            <path class="ls-centang" pathLength="1" d="m50 61 2.4 2.6 4-5"/>
            <path class="ls-centang ls-centang-2" pathLength="1" d="m50 72 2.4 2.6 4-5"/>
            <path class="ls-centang ls-centang-3" pathLength="1" d="m50 83 2.4 2.6 4-5"/>
        @elseif ($adegan === 'perbaiki')
            <rect class="ls-sorot" x="48" y="76" width="50" height="11" rx="2"/>
            <path class="ls-baris" d="M52 61h54M52 70h48M52 100h54M52 109h28"/>
            <path class="ls-baris ls-baris-salah" d="M52 81.5h40"/>
        @else
            <path class="ls-baris" d="M52 61h56M52 70h50M52 79h56M52 88h{{ $adegan === 'siap' || $adegan === 'proses' ? 26 : 38 }}"/>
        @endif

        @if (in_array($adegan, ['proses', 'siap'], true))
            <path class="ls-ttd" pathLength="1" d="M82 110c3-12 8-15 8-8 0 8-6 13-6 8 2-8 9-8 12-12 2-3 0 12 3 10s2-7 5-6-1 6 6 3"/>
            <path class="ls-ttd-garis" d="M80 117h30"/>
        @endif
        @if ($adegan === 'siap')
            <g class="ls-cap">
                <circle cx="66" cy="106" r="15"/>
                <circle class="ls-cap-dalam" cx="66" cy="106" r="11"/>
                <path class="ls-cap-isi" d="m66 98.6 2.2 4.6 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5-3.6-3.5 5-.7Z"/>
            </g>
        @endif
    </g>

    @if ($adegan === 'pilih')
        <g class="ls-pilihan">
            <circle cx="112" cy="116" r="17"/>
            <path d="m104.5 116.5 5.2 5.4 9.8-11"/>
        </g>
    @elseif ($adegan === 'kirim')
        <path class="ls-amplop" d="M28 84v48a5 5 0 0 0 5 5h94a5 5 0 0 0 5-5V84l-52 30Z"/>
        <path class="ls-amplop-lipat" d="m31 135 36-29M129 135l-36-29"/>
    @elseif ($adegan === 'periksa')
        <g class="ls-kaca">
            <path class="ls-kaca-gagang" d="m117 117 17 18"/>
            <circle class="ls-kaca-lensa" cx="102" cy="101" r="21"/>
            <path class="ls-kaca-kilau" d="M90 95c2-5 6-8 11-8.5"/>
        </g>
    @elseif ($adegan === 'perbaiki')
        <g class="ls-catatan">
            <path d="M94 88h36v28l-9 9H94Z"/>
            <path class="ls-catatan-lipat" d="M130 116h-9v9Z"/>
            <path class="ls-catatan-seru" d="M112 95v12M112 113.5v.2"/>
        </g>
    @elseif ($adegan === 'proses')
        <g class="ls-stempel" transform="translate(-4 14) rotate(-7 66 80)">
            <path class="ls-stempel-gagang" d="M58 62a9 9 0 1 1 16 0c-2 4-3 9-3 14H61c0-5-1-10-3-14Z"/>
            <path class="ls-stempel-alas" d="M49 82a6 6 0 0 1 6-6h22a6 6 0 0 1 6 6v6H49Z"/>
        </g>
    @elseif ($adegan === 'siap')
        <path class="ls-kilau" d="M130 98v10M125 103h10M28 104v8M24 108h8M126 30v8M122 34h8"/>
    @endif
</svg>
