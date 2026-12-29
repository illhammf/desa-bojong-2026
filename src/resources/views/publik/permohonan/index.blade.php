@php
    use App\Enums\StatusPermohonan;
    use App\Support\KabarPermohonan;

    $jumlahSemua = $jumlahPerStatus->sum();
    $disaring = filled($status) || $cari !== '';
    $tampilkanSorotan = $sorotan && $permohonan->currentPage() === 1;
    $tautanStatus = fn ($nilai) => route('permohonan.index', array_filter(['status' => $nilai, 'q' => $cari ?: null]));

    // Hanya status yang ada isinya yang ditawarkan, supaya warga tidak menekan pilihan yang ternyata kosong.
    $statusBerisi = collect(StatusPermohonan::cases())
        ->filter(fn ($item) => (int) ($jumlahPerStatus[$item->value] ?? 0) > 0 || $status === $item->value);
    $perbaikanLain = (int) ($jumlahPerStatus[StatusPermohonan::PerluPerbaikan->value] ?? 0)
        - ($sorotan?->status === StatusPermohonan::PerluPerbaikan ? 1 : 0);
@endphp

<x-publik.kerangka judul="Beranda Warga" judul-halaman="Beranda Layanan Warga" deskripsi-halaman="Pantau permohonan layanan administrasi Desa Bojong." halaman-aktif="status">
    <div class="halaman-warga">
        <div class="wadah">
            <section class="sambutan-warga">
                <div>
                    <h1>Selamat Datang, {{ $warga->name }}</h1>
                    <p>{{ $jumlahSemua > 0 ? 'Ini kabar terbaru permohonan surat Anda.' : 'Dari sini Anda bisa mengajukan surat dan memantaunya sampai siap diambil.' }}</p>
                </div>
                @if ($jumlahSemua > 0)
                    <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}"><x-publik.ikon nama="tambah" :ukuran="18" /> Ajukan surat baru</a>
                @endif
            </section>

            @if (session('status'))
                <div class="toast-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /> {{ session('status') }}</div>
            @endif

            @if ($tampilkanSorotan)
                <x-publik.kabar-surat :permohonan="$sorotan" :tampilan="$tampilan" data-kartu-permohonan="{{ mb_strtolower($sorotan->nomor_permohonan.' '.$sorotan->layanan->nama_layanan) }}" />

                @if ($perbaikanLain > 0)
                    <a class="kabar-lain" href="{{ $tautanStatus(StatusPermohonan::PerluPerbaikan->value) }}">
                        <x-publik.ikon nama="peringatan" :ukuran="18" />
                        <span>{{ $perbaikanLain }} permohonan lain juga perlu Anda perbaiki</span>
                        <x-publik.ikon nama="panah-kanan" :ukuran="16" />
                    </a>
                @endif
            @endif

            @if ($jumlahSemua === 0)
                <div class="kosong-warga">
                    <x-publik.lembar-surat adegan="pilih" class="kosong-surat" />
                    <h2>Belum ada pengajuan</h2>
                    <p>Pilih surat yang Anda perlukan. Persyaratannya bisa dibaca dulu sebelum mengisi formulir.</p>
                    <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Pilih layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                </div>
            @elseif ($disaring || $permohonan->total() > 0)
                <section class="bagian-permohonan" id="permohonan" aria-labelledby="judul-permohonan">
                    <div class="toolbar-warga">
                        <h2 id="judul-permohonan">{{ $sorotan ? 'Permohonan lainnya' : 'Permohonan Saya' }}</h2>
                        @if ($jumlahSemua > 5 || $cari !== '')
                            <form class="cari-warga" method="GET" action="{{ route('permohonan.index') }}" role="search">
                                <x-publik.ikon nama="cari" :ukuran="18" />
                                <label class="sr-only" for="cari-permohonan">Cari nomor atau layanan</label>
                                <input id="cari-permohonan" type="search" name="q" value="{{ $cari }}" maxlength="80" placeholder="Cari nomor atau layanan…" autocomplete="off" data-cari-permohonan>
                                @if ($status)
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                <button type="submit">Cari</button>
                            </form>
                        @endif
                    </div>

                    @if ($statusBerisi->count() > 1 || $disaring)
                        <nav class="filter-warga" aria-label="Saring menurut status">
                            <a class="pil-filter {{ ! $status ? 'aktif' : '' }}" @if (! $status) aria-current="true" @endif href="{{ route('permohonan.index', $cari !== '' ? ['q' => $cari] : []) }}">Semua @unless ($sorotan)<span class="jumlah">{{ $jumlahSemua }}</span>@endunless</a>
                            @foreach ($statusBerisi as $item)
                                <a class="pil-filter {{ $status === $item->value ? 'aktif' : '' }}" @if ($status === $item->value) aria-current="true" @endif href="{{ $tautanStatus($item->value) }}">{{ $item->getLabel() }} <span class="jumlah">{{ (int) ($jumlahPerStatus[$item->value] ?? 0) }}</span></a>
                            @endforeach
                        </nav>
                    @endif

                    @if ($permohonan->isNotEmpty())
                        <ul class="daftar-surat">
                            @foreach ($permohonan as $item)
                                @php($kabar = KabarPermohonan::untuk($item->status))
                                <li class="surat-saya surat-{{ $kabar['kelas'] }}" data-kartu-permohonan="{{ mb_strtolower($item->nomor_permohonan.' '.$item->layanan->nama_layanan) }}">
                                    <x-publik.lembar-surat :adegan="$kabar['adegan']" />
                                    <div>
                                        <h3><a href="{{ route('permohonan.tampil', $item) }}">{{ $item->layanan->nama_layanan }}</a></h3>
                                        <p class="surat-status">{{ $item->status->getLabel() }} <span>tahap {{ $kabar['tahap'] }} dari 4</span></p>
                                        <span class="surat-tahap" aria-hidden="true">
                                            @for ($i = 1; $i <= 4; $i++)<i @class(['isi' => $i <= $kabar['tahap']])></i>@endfor
                                        </span>
                                        <p class="surat-nomor">{{ $item->nomor_permohonan }}, {{ $item->tanggal_pengajuan->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <x-publik.ikon nama="panah-kanan" :ukuran="18" />
                                </li>
                            @endforeach
                        </ul>

                        <p class="kosong-cari" data-kosong-cari hidden>Belum ada yang cocok di halaman ini. Tekan Cari untuk mencari di semua permohonan.</p>

                        @if ($permohonan->hasPages())
                            <nav class="paginasi-warga" aria-label="Navigasi halaman">{{ $permohonan->links('vendor.pagination.simple-warga') }}</nav>
                        @endif
                    @else
                        <div class="kosong-warga">
                            <h3>{{ $cari !== '' ? 'Belum ada permohonan yang cocok' : 'Belum ada permohonan pada status ini' }}</h3>
                            <p>{{ $cari !== '' ? 'Coba kata kunci lain, atau lihat semua permohonan Anda.' : 'Pilih status lain, atau lihat semua permohonan Anda.' }}</p>
                            <a class="tombol tombol-utama" href="{{ route('permohonan.index') }}">Lihat Semua Permohonan</a>
                        </div>
                    @endif
                </section>
            @endif

            <aside class="pengingat-warga">
                <x-publik.ikon nama="informasi" :ukuran="18" />
                <p><strong>Surat diambil langsung di Balai Desa.</strong> Surat resmi tidak bisa diunduh. Bawa dokumen asli saat mengambilnya.</p>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
