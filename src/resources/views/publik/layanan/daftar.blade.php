<x-publik.kerangka judul="Layanan" judul-halaman="Semua Layanan Desa Bojong" deskripsi-halaman="Daftar layanan administrasi yang tersedia di Desa Bojong." halaman-aktif="layanan">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('beranda.publik') }}">Beranda</a><span aria-hidden="true">/</span><span aria-current="page">Layanan</span></nav>
    <header class="judul-halaman-publik"><p class="label-kecil">Pelayanan administrasi</p><h2>Semua Layanan Desa Bojong</h2><p>Pilih jenis layanan untuk melihat persyaratan, perkiraan waktu, dan langkah pengajuan.</p><span class="jumlah-layanan">{{ $layanan->flatten()->count() }} layanan tersedia</span></header>
    @forelse ($layanan as $kategori => $daftar)
        <section class="kelompok-layanan" aria-labelledby="kategori-{{ \Illuminate\Support\Str::slug($kategori) }}"><div class="kelompok-heading"><h2 id="kategori-{{ \Illuminate\Support\Str::slug($kategori) }}">{{ $kategori }}</h2><span>{{ $daftar->count() }} layanan</span></div><div class="grid-layanan">@foreach ($daftar as $item)<x-publik.kartu-layanan :layanan="$item" />@endforeach</div></section>
    @empty
        <div class="kotak info">Belum ada layanan aktif yang dapat ditampilkan.</div>
    @endforelse
</x-publik.kerangka>
