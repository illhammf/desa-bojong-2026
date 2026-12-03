@props(['situs' => null, 'ukuran' => 54])

@if ($situs && $situs->logoUrl())
    <img class="lambang-desa" src="{{ $situs->logoUrl() }}" width="{{ $ukuran }}" height="{{ $ukuran }}" alt="Lambang {{ $situs->nama_instansi ?: 'Desa Bojong' }}">
@else
    <svg {{ $attributes->merge(['class' => 'lambang-desa', 'width' => $ukuran, 'height' => $ukuran, 'viewBox' => '0 0 64 64', 'role' => 'img', 'aria-label' => 'Lambang Desa Bojong']) }}>
        <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="#3b1f5e" stroke="#c99a3e" stroke-width="2"/>
        <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="none" stroke="#e8c56b" stroke-width=".7" opacity=".55"/>
        <path d="m32 11 2.8 5.7 6.3.9-4.6 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2-4.6-4.4 6.3-.9Z" fill="#e8c56b"/>
        <path d="M20 44h24M23 44V32h18v12M27 44v-8h10v8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17 48h30" stroke="#c99a3e" stroke-width="2" stroke-linecap="round"/>
        <path d="M12 26c2-4 4-6 7-7M52 26c-2-4-4-6-7-7" fill="none" stroke="#e8c56b" stroke-width="1.3" stroke-linecap="round" opacity=".8"/>
    </svg>
@endif
