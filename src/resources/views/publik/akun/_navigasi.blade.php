@php
    $aktif = $aktif ?? '';
    $pengguna = auth()->user();
    $menuAkun = [
        ['kunci' => 'beranda', 'label' => 'Beranda warga', 'ikon' => 'beranda', 'tautan' => route('beranda')],
        ['kunci' => 'permohonan', 'label' => 'Permohonan saya', 'ikon' => 'dokumen', 'tautan' => route('permohonan.index')],
        ['kunci' => 'berkas', 'label' => 'Berkas saya', 'ikon' => 'kotak', 'tautan' => route('berkas.index')],
        ['kunci' => 'biodata', 'label' => 'Biodata saya', 'ikon' => 'pengguna', 'tautan' => route('biodata.edit')],
    ];
@endphp

<aside class="akun-sisi" aria-label="Menu akun warga">
    <div class="akun-identitas">
        @if ($pengguna->avatarUrl())
            <img class="akun-avatar" src="{{ $pengguna->avatarUrl() }}" alt="Foto profil {{ $pengguna->name }}" width="64" height="64">
        @else
            <span class="akun-avatar akun-avatar-inisial" aria-hidden="true">{{ $pengguna->inisial() }}</span>
        @endif
        <div>
            <strong>{{ $pengguna->name }}</strong>
            <small>{{ $pengguna->email }}</small>
        </div>
    </div>

    <nav class="akun-menu">
        @foreach ($menuAkun as $menu)
            <a href="{{ $menu['tautan'] }}" @class(['aktif' => $aktif === $menu['kunci']]) @if ($aktif === $menu['kunci']) aria-current="page" @endif>
                <x-publik.ikon :nama="$menu['ikon']" :ukuran="17" />
                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="akun-sisi-kaki">
        <a class="akun-bantuan" href="{{ route('profil') }}#bantuan">
            <x-publik.ikon nama="bantuan" :ukuran="16" /> Pusat bantuan
        </a>
        <form method="POST" action="{{ route('keluar') }}" data-form-keluar>
            @csrf
            <button type="submit" class="akun-keluar"><x-publik.ikon nama="keluar" :ukuran="16" /> Keluar akun</button>
        </form>
    </div>
</aside>
