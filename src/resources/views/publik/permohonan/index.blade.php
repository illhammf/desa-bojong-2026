@php
    $semuaStatus = \App\Enums\StatusPermohonan::cases();
    $jumlahSemua = $jumlahPerStatus->sum();
@endphp
<x-publik.kerangka judul="Beranda Warga" judul-halaman="Beranda Layanan Warga" deskripsi-halaman="Pantau permohonan layanan administrasi Desa Bojong." halaman-aktif="status">
    <section class="warga-sambutan">
        <div><p class="label-kecil">Ruang layanan warga</p><h2>Selamat Datang, {{ $warga->name }} <span aria-hidden="true">✳</span></h2><p>Semua pengajuan dan kabar terbaru dari Balai Desa ada di satu tempat.</p></div>
        <a class="btn btn-emas" href="{{ route('layanan.daftar') }}">Mulai Pengajuan <span aria-hidden="true">→</span></a>
    </section>

    <section class="ringkasan-warga" aria-label="Ringkasan permohonan">
        <a href="{{ route('permohonan.index') }}" @class(['ringkasan-item', 'terpilih' => ! $status])><span class="ringkasan-angka">{{ $jumlahSemua }}</span><span>Semua permohonan</span></a>
        @foreach ($semuaStatus as $statusItem)
            @php $angka = (int) ($jumlahPerStatus[$statusItem->value] ?? 0); @endphp
            <a href="{{ route('permohonan.index', ['status' => $statusItem->value]) }}" @class(['ringkasan-item', 'terpilih' => $status === $statusItem->value])><span class="ringkasan-angka">{{ $angka }}</span><span>{{ $statusItem->getLabel() }}</span></a>
        @endforeach
    </section>

    @if (session('status'))<div class="toast-sukses" role="status"><span aria-hidden="true">✓</span>{{ session('status') }}</div>@endif

    <section class="daftar-permohonan" id="permohonan" aria-labelledby="judul-permohonan">
        <div class="judul-daftar"><div><p class="label-kecil">Perjalanan pengajuan Anda</p><h2 id="judul-permohonan">Permohonan Saya</h2></div><span class="jumlah-hasil" aria-live="polite">{{ $permohonan->total() }} pengajuan</span></div>
        @if ($permohonan->isNotEmpty())
            <div class="list-permohonan">
                @foreach ($permohonan as $item)
                    @php
                        $statusKelas = match ($item->status->value) { 'siap_diambil' => 'siap', 'perlu_perbaikan' => 'perbaikan', 'diproses' => 'diproses', 'dalam_pemeriksaan' => 'diperiksa', default => 'diajukan' };
                    @endphp
                    <article class="permohonan-ringkas">
                        <div class="permohonan-identitas"><span class="permohonan-tanda" aria-hidden="true">{{ mb_substr($item->layanan->nama_layanan, 0, 1) }}</span><div><p class="nomor-kecil">{{ $item->nomor_permohonan }}</p><h3><a href="{{ route('permohonan.tampil', $item) }}">{{ $item->layanan->nama_layanan }}</a></h3><p class="tanggal-pengajuan">{{ $item->tanggal_pengajuan->translatedFormat('d M Y · H.i') }} WIB</p></div></div>
                        <div class="permohonan-status"><span class="status-pill status-{{ $statusKelas }}"><i aria-hidden="true"></i>{{ $item->status->getLabel() }}</span>@if ($item->status === \App\Enums\StatusPermohonan::PerluPerbaikan)<span class="perlu-aksi">Perlu tindakan Anda</span>@endif</div>
                        <a class="tautan-rincian" href="{{ route('permohonan.tampil', $item) }}" aria-label="Lihat rincian {{ $item->nomor_permohonan }}">Rincian <span aria-hidden="true">↗</span></a>
                    </article>
                @endforeach
            </div>
            @if ($permohonan->hasPages())<nav class="paginasi-warga" aria-label="Navigasi halaman">{{ $permohonan->links('vendor.pagination.simple-warga') }}</nav>@endif
        @else
            <div class="kosong-permohonan"><div class="kosong-ilustrasi" aria-hidden="true"><span>▤</span><i></i></div><h3>{{ $status ? 'Belum ada permohonan pada status ini' : 'Belum ada pengajuan' }}</h3><p>{{ $status ? 'Coba pilih status lain untuk melihat pengajuan Anda.' : 'Pilih layanan yang Anda perlukan. Kami akan membantu Anda mengikuti prosesnya sampai siap diambil.' }}</p><a class="btn btn-utama tombol-jelajah" href="{{ $status ? route('permohonan.index') : route('layanan.daftar') }}">{{ $status ? 'Lihat Semua Permohonan' : 'Jelajahi Layanan' }} <span aria-hidden="true">→</span></a></div>
        @endif
    </section>

    <aside class="pengingat-warga"><span class="pengingat-ikon" aria-hidden="true">i</span><p><strong>Pengambilan surat dilakukan langsung di Balai Desa.</strong><br>Surat resmi tidak tersedia sebagai unduhan. Bawa dokumen asli saat datang sesuai catatan petugas.</p></aside>
</x-publik.kerangka>
