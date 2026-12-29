@props(['situs', 'terang' => false])

{{-- Kontak balai desa. Satu sumber untuk beranda dan profil agar isinya selalu sama. --}}
<div @class(['daftar-kontak', 'daftar-kontak-terang' => $terang])>
    @if ($situs->telepon)
        <a class="kontak-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $situs->telepon) }}">
            <x-publik.ikon nama="telepon" :ukuran="18" />
            <span><small>Telepon kantor</small><strong>{{ $situs->telepon }}</strong></span>
        </a>
    @endif
    @if ($situs->whatsapp && $situs->whatsappUrl())
        <a class="kontak-item" href="{{ $situs->whatsappUrl() }}" target="_blank" rel="noopener">
            <x-publik.ikon nama="whatsapp" :ukuran="18" />
            <span><small>WhatsApp layanan</small><strong>{{ $situs->whatsapp }}</strong></span>
        </a>
    @endif
    @if ($situs->email)
        <a class="kontak-item" href="mailto:{{ $situs->email }}">
            <x-publik.ikon nama="surat" :ukuran="18" />
            <span><small>Email resmi</small><strong>{{ $situs->email }}</strong></span>
        </a>
    @endif
</div>
