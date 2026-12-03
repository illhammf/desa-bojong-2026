@props(['layanan'])
@php
    $kategori = $layanan->kategori ?: 'Layanan Umum';
    $kelasKategori = \Illuminate\Support\Str::slug($kategori);
    $slug = \App\Http\Controllers\Publik\JenisLayananController::slug($layanan);
@endphp
<article class="kartu-layanan" data-kata-layanan="{{ mb_strtolower($layanan->nama_layanan.' '.$kategori.' '.$layanan->deskripsi) }}">
    <div class="kartu-layanan-atas"><span class="ikon-layanan" aria-hidden="true">{{ match (true) { str_contains(mb_strtolower($kategori), 'penduduk') => '♧', str_contains(mb_strtolower($kategori), 'keluarga') => '♡', str_contains(mb_strtolower($kategori), 'usaha') => '▣', default => '▤' } }}</span><span class="badge-kategori badge-{{ $kelasKategori }}">{{ $kategori }}</span></div>
    <h3><a href="{{ route('layanan.detail', $slug) }}">{{ $layanan->nama_layanan }}</a></h3>
    @if ($layanan->deskripsi)<p class="kartu-deskripsi">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 110) }}</p>@endif
    <div class="kartu-meta"><span>◷ {{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</span><span>{{ $layanan->persyaratan->count() }} persyaratan</span></div>
    @if ($layanan->persyaratan->isNotEmpty())
        <ul class="kartu-syarat-ringkas" aria-label="Contoh persyaratan">@foreach ($layanan->persyaratan->take(3) as $syarat)<li>{{ $syarat->nama_persyaratan }}</li>@endforeach</ul>
    @endif
    <a class="tautan-ajukan" href="{{ route('layanan.detail', $slug) }}">Lihat detail <span aria-hidden="true">→</span></a>
</article>
