@props(['layanan', 'animasi' => false, 'jeda' => 0])

@php
    $kategori = $layanan->kategori ?: 'Layanan Umum';
    $slugKategori = \Illuminate\Support\Str::slug($kategori);
    $slug = \App\Http\Controllers\Publik\JenisLayananController::slug($layanan);
    $ikon = match (true) {
        str_contains(mb_strtolower($kategori), 'penduduk'), str_contains(mb_strtolower($kategori), 'domisili') => 'penduduk',
        str_contains(mb_strtolower($kategori), 'usaha'), str_contains(mb_strtolower($kategori), 'ekonomi') => 'usaha',
        str_contains(mb_strtolower($kategori), 'keluarga'), str_contains(mb_strtolower($kategori), 'catatan') => 'keluarga',
        default => 'dokumen',
    };
@endphp

<article
    class="kartu-layanan {{ $layanan->fotoUrl() ? 'kartu-layanan-berfoto' : '' }} {{ $animasi ? 'akan-muncul' : '' }}"
    @if ($animasi) style="--jeda: {{ (int) $jeda }}ms" @endif
    data-kata-layanan="{{ mb_strtolower($layanan->nama_layanan.' '.$kategori.' '.$layanan->deskripsi) }}"
>
    @if ($layanan->fotoUrl())
        <a class="kartu-layanan-media" href="{{ route('layanan.detail', $slug) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $layanan->fotoUrl() }}" alt="" loading="lazy" width="640" height="360">
        </a>
    @endif
    <div class="kartu-layanan-kepala">
        <span class="kartu-layanan-ikon ikon-{{ $ikon }}" aria-hidden="true"><x-publik.ikon :nama="$ikon" :ukuran="21" /></span>
        <span class="kode-layanan">{{ $layanan->kode }}</span>
    </div>
    <span class="label-kategori">{{ $kategori }}</span>
    <h3><a href="{{ route('layanan.detail', $slug) }}">{{ $layanan->nama_layanan }}</a></h3>
    @if ($layanan->deskripsi)
        <p class="kartu-layanan-deskripsi">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 118) }}</p>
    @endif
    <div class="kartu-layanan-meta">
        <span><x-publik.ikon nama="jam" :ukuran="15" /> {{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</span>
        <span><x-publik.ikon nama="dokumen" :ukuran="15" /> {{ $layanan->persyaratan->count() }} persyaratan</span>
    </div>
    <a class="kartu-layanan-tautan" href="{{ route('layanan.detail', $slug) }}" aria-label="Lihat persyaratan {{ $layanan->nama_layanan }}">
        Lihat persyaratan <x-publik.ikon nama="panah-kanan" :ukuran="16" />
    </a>
</article>
