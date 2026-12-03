@php
    $jumlahTampil = $layanan->flatten()->count();
    $adaFilter = $cari !== '' || $kategori !== '';
@endphp

<x-publik.kerangka judul="Layanan" judul-halaman="Semua Layanan Desa Bojong" deskripsi-halaman="Daftar layanan administrasi yang tersedia di Desa Bojong." halaman-aktif="layanan">
    <section class="kepala-halaman">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Layanan</span>
            </nav>
            <div class="kepala-halaman-isi">
                <div>
                    <p class="eyebrow">Pelayanan administrasi</p>
                    <h1>Temukan layanan yang Anda perlukan</h1>
                    <p class="kepala-halaman-deskripsi">Pilih layanan untuk melihat persyaratan, perkiraan waktu, dan langkah pengajuan. Seluruh layanan tidak dipungut biaya.</p>
                </div>
                <div class="kepala-halaman-samping">
                    <span class="lencana-jumlah"><x-publik.ikon nama="dokumen" :ukuran="16" /> {{ $jumlahTampil }} layanan {{ $adaFilter ? 'ditemukan' : 'tersedia' }}</span>
                </div>
            </div>
        </div>
    </section>

    <div class="halaman-katalog">
        <div class="wadah">
            <section class="panel-cari-katalog" aria-label="Pencarian dan filter layanan">
                <form class="form-cari-katalog" method="GET" action="{{ route('layanan.daftar') }}" role="search">
                    <x-publik.ikon nama="cari" :ukuran="19" />
                    <label class="sr-only" for="cari-layanan">Cari nama atau kategori layanan</label>
                    <input id="cari-layanan" type="search" name="q" value="{{ $cari }}" maxlength="100" placeholder="Cari nama layanan, kategori, atau kata kunci…" autocomplete="off">
                    @if ($kategori !== '')
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <button class="tombol tombol-utama" type="submit">Cari</button>
                    @if ($adaFilter)
                        <a class="hapus-cari" href="{{ route('layanan.daftar') }}">Hapus</a>
                    @endif
                </form>

                <div class="filter-kategori" aria-label="Filter kategori">
                    <a class="pil-filter {{ $kategori === '' ? 'aktif' : '' }}" href="{{ route('layanan.daftar', $cari !== '' ? ['q' => $cari] : []) }}">
                        Semua <span class="jumlah">{{ $semuaKategori->sum() }}</span>
                    </a>
                    @foreach ($semuaKategori as $namaKategori => $jumlah)
                        <a class="pil-filter {{ $kategori === $namaKategori ? 'aktif' : '' }}" href="{{ route('layanan.daftar', array_filter(['q' => $cari, 'kategori' => $namaKategori])) }}">
                            {{ $namaKategori }} <span class="jumlah">{{ $jumlah }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <div class="toolbar-katalog">
                <p>
                    @if ($adaFilter)
                        Menampilkan <strong>{{ $jumlahTampil }}</strong> layanan
                        @if ($cari !== '') untuk pencarian “{{ $cari }}”@endif
                        @if ($kategori !== '') pada kategori <strong>{{ $kategori }}</strong>@endif
                    @else
                        Menampilkan <strong>{{ $jumlahTampil }}</strong> layanan dalam {{ $layanan->count() }} kategori
                    @endif
                </p>
                <p><x-publik.ikon nama="informasi" :ukuran="14" /> Klik layanan untuk melihat persyaratan.</p>
            </div>

            @forelse ($layanan as $namaKategori => $daftar)
                <section class="kelompok-layanan" aria-labelledby="kategori-{{ \Illuminate\Support\Str::slug($namaKategori) }}">
                    <div class="kepala-kelompok">
                        <h2 id="kategori-{{ \Illuminate\Support\Str::slug($namaKategori) }}">{{ $namaKategori }}</h2>
                        <span>{{ $daftar->count() }} layanan</span>
                    </div>
                    <div class="grid-layanan">
                        @foreach ($daftar as $item)
                            <x-publik.kartu-layanan :layanan="$item" />
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="kosong-halaman">
                    <span class="kosong-halaman-ikon"><x-publik.ikon nama="cari" :ukuran="24" /></span>
                    <h2>{{ $cari || $kategori ? 'Belum ada layanan yang cocok' : 'Belum ada layanan aktif' }}</h2>
                    <p>{{ $cari || $kategori ? 'Coba kata kunci lain atau pilih kategori yang berbeda. Anda juga dapat menghubungi Balai Desa untuk memastikan layanan yang tersedia.' : 'Daftar layanan akan ditampilkan di sini setelah petugas desa mengaktifkannya.' }}</p>
                    <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Lihat semua layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                </div>
            @endforelse

            <aside class="panel-bantuan-katalog">
                <span class="panel-bantuan-katalog-ikon"><x-publik.ikon nama="bantuan" :ukuran="21" /></span>
                <div class="panel-bantuan-katalog-teks">
                    <h2>Tidak menemukan layanan yang dimaksud?</h2>
                    <p>Hubungi petugas Balai Desa atau datang langsung pada jam layanan. Kami akan membantu mencocokkan kebutuhan Anda dengan layanan yang tersedia.</p>
                </div>
                <a class="tombol tombol-garis" href="{{ route('profil') }}#bantuan">Pusat bantuan <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
