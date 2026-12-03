@php
    $semuaStatus = \App\Enums\StatusPermohonan::cases();
    $jumlahSemua = $jumlahPerStatus->sum();
    $tautanStatus = fn ($nilai) => route('permohonan.index', array_filter(['status' => $nilai, 'q' => $cari ?: null]));
    $kelasStatus = fn ($nilai) => match ($nilai) {
        'siap_diambil' => 'siap',
        'perlu_perbaikan' => 'perbaikan',
        'diproses' => 'diproses',
        'dalam_pemeriksaan' => 'diperiksa',
        default => 'diajukan',
    };
    $tahapStatus = fn ($nilai) => match ($nilai) {
        'dalam_pemeriksaan', 'perlu_perbaikan' => 2,
        'diproses' => 3,
        'siap_diambil' => 4,
        default => 1,
    };
@endphp

<x-publik.kerangka judul="Beranda Warga" judul-halaman="Beranda Layanan Warga" deskripsi-halaman="Pantau permohonan layanan administrasi Desa Bojong." halaman-aktif="status">
    <div class="halaman-warga">
        <div class="wadah">
            <section class="sambutan-warga">
                <div>
                    <p class="eyebrow">Ruang layanan warga</p>
                    <h1>Selamat Datang, {{ $warga->name }}</h1>
                    <p>Semua pengajuan dan kabar terbaru dari Balai Desa ada di satu tempat. Pantau status, lengkapi perbaikan, dan siapkan pengambilan surat.</p>
                </div>
                <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Mulai Pengajuan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </section>

            <section class="ringkasan-status" aria-label="Ringkasan permohonan">
                <a class="kartu-status {{ ! $status ? 'aktif' : '' }}" href="{{ route('permohonan.index', $cari ? ['q' => $cari] : []) }}">
                    <span class="angka">{{ $jumlahSemua }}</span>
                    <span class="label">Semua permohonan</span>
                </a>
                @foreach ($semuaStatus as $statusItem)
                    <a class="kartu-status {{ $status === $statusItem->value ? 'aktif' : '' }}" href="{{ $tautanStatus($statusItem->value) }}">
                        <span class="angka">{{ (int) ($jumlahPerStatus[$statusItem->value] ?? 0) }}</span>
                        <span class="label">{{ $statusItem->getLabel() }}</span>
                    </a>
                @endforeach
            </section>

            @if (session('status'))
                <div class="toast-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /> {{ session('status') }}</div>
            @endif

            <section class="daftar-permohonan" id="permohonan" aria-labelledby="judul-permohonan">
                <div class="toolbar-warga">
                    <div class="judul-warga">
                        <h2 id="judul-permohonan">Permohonan Saya</h2>
                        <span data-jumlah-permohonan>{{ $permohonan->total() }} pengajuan</span>
                    </div>
                    <form class="cari-warga" method="GET" action="{{ route('permohonan.index') }}" role="search">
                        <x-publik.ikon nama="cari" :ukuran="16" />
                        <label class="sr-only" for="cari-permohonan">Cari nomor atau layanan</label>
                        <input id="cari-permohonan" type="search" name="q" value="{{ $cari }}" maxlength="80" placeholder="Cari nomor atau layanan…" autocomplete="off" data-cari-permohonan>
                        @if ($status)
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <button type="submit">Cari</button>
                    </form>
                </div>

                <div class="filter-warga" aria-label="Filter status permohonan">
                    <a class="pil-filter {{ ! $status ? 'aktif' : '' }}" href="{{ route('permohonan.index', $cari ? ['q' => $cari] : []) }}">Semua</a>
                    @foreach ($semuaStatus as $statusItem)
                        <a class="pil-filter {{ $status === $statusItem->value ? 'aktif' : '' }}" href="{{ $tautanStatus($statusItem->value) }}">{{ $statusItem->getLabel() }}</a>
                    @endforeach
                </div>

                @if ($permohonan->isNotEmpty())
                    <div class="daftar-permohonan">
                        @foreach ($permohonan as $item)
                            @php
                                $tahap = $tahapStatus($item->status->value);
                                $kelas = $kelasStatus($item->status->value);
                            @endphp
                            <article class="kartu-permohonan" data-kartu-permohonan="{{ mb_strtolower($item->nomor_permohonan . ' ' . $item->layanan->nama_layanan) }}">
                                <div class="permohonan-identitas">
                                    <span class="permohonan-tanda"><x-publik.ikon nama="dokumen" :ukuran="20" /></span>
                                    <div class="permohonan-teks">
                                        <p class="permohonan-nomor">{{ $item->nomor_permohonan }}</p>
                                        <h3><a href="{{ route('permohonan.tampil', $item) }}">{{ $item->layanan->nama_layanan }}</a></h3>
                                        <p class="permohonan-tanggal">Diajukan {{ $item->tanggal_pengajuan->translatedFormat('d M Y · H.i') }} WIB</p>
                                    </div>
                                </div>

                                <div class="permohonan-status">
                                    <span class="lencana lencana-{{ $kelas }}">{{ $item->status->getLabel() }}</span>
                                    <span class="mini-progres" aria-hidden="true">
                                        @for ($langkah = 1; $langkah <= 4; $langkah++)
                                            <span class="{{ $langkah < $tahap ? 'selesai' : ($langkah === $tahap ? 'aktif' : '') }}"></span>
                                        @endfor
                                    </span>
                                    @if ($item->status === \App\Enums\StatusPermohonan::PerluPerbaikan)
                                        <span class="perlu-aksi">Perlu tindakan Anda</span>
                                    @endif
                                </div>

                                <div class="permohonan-aksi">
                                    <a class="tautan-rincian" href="{{ route('permohonan.tampil', $item) }}">Lihat rincian <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <p class="kosong-warga" data-kosong-cari hidden>Belum ada permohonan yang cocok dengan pencarian Anda.</p>

                    @if ($permohonan->hasPages())
                        <nav class="paginasi-warga" aria-label="Navigasi halaman">{{ $permohonan->links('vendor.pagination.simple-warga') }}</nav>
                    @endif
                @else
                    <div class="kosong-warga">
                        <span class="kosong-warga-ikon"><x-publik.ikon nama="dokumen" :ukuran="26" /></span>
                        <h3>{{ $cari ? 'Belum ada permohonan yang cocok' : ($status ? 'Belum ada permohonan pada status ini' : 'Belum ada pengajuan') }}</h3>
                        <p>{{ $cari ? 'Coba kata kunci lain atau hapus pencarian untuk melihat semua permohonan.' : ($status ? 'Coba pilih status lain untuk melihat pengajuan Anda.' : 'Pilih layanan yang Anda perlukan. Kami akan membantu prosesnya sampai surat siap diambil.') }}</p>
                        <a class="tombol tombol-utama" href="{{ $cari || $status ? route('permohonan.index') : route('layanan.daftar') }}">{{ $cari || $status ? 'Lihat Semua Permohonan' : 'Jelajahi Layanan' }} <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    </div>
                @endif
            </section>

            <aside class="pengingat-warga">
                <x-publik.ikon nama="informasi" :ukuran="18" />
                <p><strong>Pengambilan surat dilakukan langsung di Balai Desa.</strong> Surat resmi tidak tersedia sebagai unduhan. Bawa dokumen asli saat datang sesuai catatan petugas.</p>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
