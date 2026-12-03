<x-publik.kerangka judul="Layanan" judul-halaman="Semua Layanan Desa Bojong" deskripsi-halaman="Daftar layanan administrasi yang tersedia di Desa Bojong." halaman-aktif="layanan">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('beranda.publik') }}">Beranda</a><span aria-hidden="true">/</span><span aria-current="page">Layanan</span></nav>
    <header class="judul-halaman-publik judul-layanan-baru"><div><p class="label-kecil">Pelayanan administrasi</p><h2>Temukan layanan yang Anda perlukan</h2><p>Pilih layanan untuk melihat persyaratan, perkiraan waktu, dan langkah pengajuan.</p><span class="jumlah-layanan">{{ $layanan->flatten()->count() }} layanan {{ $cari ? 'ditemukan' : 'tersedia' }}</span></div>
        <form class="cari-katalog" method="GET" action="{{ route('layanan.daftar') }}" role="search"><label class="sr-only" for="cari-layanan">Cari nama atau kategori layanan</label><span aria-hidden="true">⌕</span><input id="cari-layanan" type="search" name="q" value="{{ $cari }}" maxlength="100" placeholder="Cari nama atau kategori…"><button type="submit">Cari</button>@if($cari)<a href="{{ route('layanan.daftar') }}">Hapus</a>@endif</form>
    </header>
    @forelse ($layanan as $kategori => $daftar)
        <section class="kelompok-layanan" aria-labelledby="kategori-{{ \Illuminate\Support\Str::slug($kategori) }}"><div class="kelompok-heading"><h2 id="kategori-{{ \Illuminate\Support\Str::slug($kategori) }}">{{ $kategori }}</h2><span>{{ $daftar->count() }} layanan</span></div><div class="grid-layanan">@foreach ($daftar as $item)<x-publik.kartu-layanan :layanan="$item" />@endforeach</div></section>
    @empty
        <div class="kosong-layanan"><span aria-hidden="true">⌕</span><h3>{{ $cari ? 'Belum ada layanan yang cocok' : 'Belum ada layanan aktif' }}</h3><p>{{ $cari ? 'Coba kata kunci lain, misalnya domisili, usaha, atau keluarga.' : 'Daftar layanan akan ditampilkan di sini.' }}</p>@if($cari)<a class="btn btn-sekunder" href="{{ route('layanan.daftar') }}">Lihat semua layanan</a>@endif</div>
    @endforelse
</x-publik.kerangka>
