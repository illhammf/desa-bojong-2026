@php
    $alur = [
        ['diajukan', 'Permohonan diterima', 'Berkas Anda sudah masuk ke sistem.'],
        ['dalam_pemeriksaan', 'Pemeriksaan petugas', 'Petugas memeriksa data dan dokumen.'],
        ['diproses', 'Sedang diproses', 'Data telah sesuai dan proses administrasi berjalan.'],
        ['siap_diambil', 'Siap diambil', 'Surat fisik dapat diambil di Balai Desa.'],
    ];
    $nilaiIsian = $permohonan->isian->keyBy('persyaratan_id');
    $dokumenPersyaratan = $permohonan->dokumen->keyBy('persyaratan_id');
    $statusUrut = ['diajukan' => 0, 'dalam_pemeriksaan' => 1, 'perlu_perbaikan' => 1, 'diproses' => 2, 'siap_diambil' => 3];
    $indeksStatus = $statusUrut[$permohonan->status->value] ?? 0;
    $statusKelas = match ($permohonan->status->value) { 'siap_diambil' => 'siap', 'perlu_perbaikan' => 'perbaikan', 'diproses' => 'diproses', 'dalam_pemeriksaan' => 'diperiksa', default => 'diajukan' };
@endphp
<x-publik.kerangka :judul="$permohonan->nomor_permohonan" :judul-halaman="'Status '.$permohonan->nomor_permohonan" deskripsi-halaman="Status dan riwayat permohonan layanan Anda." halaman-aktif="status">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('beranda.publik') }}">Beranda</a><span>/</span><a href="{{ route('permohonan.index') }}">Permohonan Saya</a><span>/</span><span aria-current="page">{{ $permohonan->nomor_permohonan }}</span></nav>
    @if (session('status'))<div class="toast-sukses" role="status"><span aria-hidden="true">✓</span>{{ session('status') }}</div>@endif
    <section class="status-kepala"><div><p class="label-kecil">Pantau permohonan</p><div class="nomor-baris"><h2>{{ $permohonan->nomor_permohonan }}</h2><button type="button" class="tombol-salin" data-salin="{{ $permohonan->nomor_permohonan }}" aria-label="Salin nomor pengajuan">Salin nomor</button></div><p>{{ $permohonan->layanan->nama_layanan }} <span aria-hidden="true">·</span> Diajukan {{ $permohonan->tanggal_pengajuan->translatedFormat('d F Y, H.i') }} WIB</p></div><span class="status-pill status-{{ $statusKelas }}"><i aria-hidden="true"></i>{{ $permohonan->status->getLabel() }}</span></section>

    @if ($perluPerbaikan)
        <section class="status-perlu-tindakan" aria-labelledby="judul-perbaikan"><span class="tindakan-ikon" aria-hidden="true">!</span><div><p class="label-kecil">Perlu tindakan Anda</p><h2 id="judul-perbaikan">Ada bagian yang perlu diperbaiki</h2><p>{{ $permohonan->catatan_petugas ?: 'Silakan periksa kembali data atau dokumen Anda.' }}</p><a class="btn btn-perbaikan" href="{{ route('permohonan.perbaiki', $permohonan) }}">Periksa dan Perbaiki <span aria-hidden="true">→</span></a></div></section>
    @endif

    <section class="panel-status-progres" aria-labelledby="judul-progres"><div class="judul-panel-status"><div><p class="label-kecil">Perkembangan</p><h2 id="judul-progres">Perjalanan permohonan</h2></div><span>Diperbarui {{ ($permohonan->riwayat->last()?->waktu_perubahan ?? $permohonan->tanggal_pengajuan)->translatedFormat('d M Y · H.i') }}</span></div>
        <ol class="alur-status-warga @if($perluPerbaikan) sedang-perbaikan @endif">
            @foreach ($alur as $indeks => [$nilai, $judul, $deskripsi])
                @php $terlewati = $indeks < $indeksStatus; $aktif = $indeks === $indeksStatus; $siap = $permohonan->status === \App\Enums\StatusPermohonan::SiapDiambil && $indeks === 3; @endphp
                <li @class(['terlewati' => $terlewati, 'langkah-aktif' => ($aktif && ! $perluPerbaikan) || $siap, 'langkah-perbaikan' => $aktif && $perluPerbaikan])><span class="alur-titik">@if($terlewati || $siap)✓@else{{ $indeks + 1 }}@endif</span><div><strong>{{ $judul }}</strong><p>{{ $deskripsi }}</p></div></li>
            @endforeach
        </ol>
    </section>

    @if ($permohonan->status === \App\Enums\StatusPermohonan::SiapDiambil)
        <section class="info-siap-diambil"><span aria-hidden="true">⌂</span><div><p class="label-kecil">Langkah berikutnya</p><h2>Surat Anda siap diambil</h2><p>{{ $tampilan->catatan_pengambilan ?: 'Silakan datang langsung ke Balai Desa Bojong pada jam layanan dengan membawa dokumen asli.' }}</p>@if($tampilan->alamat_kantor)<address>{{ $tampilan->alamat_kantor }}</address>@endif</div></section>
    @endif

    <div class="detail-permohonan-grid">
        <div class="detail-permohonan-kolom">
            <section class="panel-rincian"><div class="judul-panel-status"><div><p class="label-kecil">Informasi pengajuan</p><h2>Data yang dikirim</h2></div></div><dl class="data-pengajuan"><div><dt>Nama pemohon</dt><dd>{{ $permohonan->pemohon->name }}</dd></div><div><dt>Alasan pengajuan</dt><dd>{{ $permohonan->alasan_pengajuan ?: '—' }}</dd></div><div><dt>Tanggal pengajuan</dt><dd>{{ $permohonan->tanggal_pengajuan->translatedFormat('d F Y, H.i') }} WIB</dd></div></dl>
                @if ($permohonan->isian->isNotEmpty())<h3 class="subjudul-rincian">Informasi tambahan</h3><dl class="data-pengajuan">@foreach($permohonan->isian as $isian)<div><dt>{{ $isian->persyaratan->nama_persyaratan }}</dt><dd>{{ $isian->nilai_isian ?: '—' }}</dd></div>@endforeach</dl>@endif
            </section>
            <section class="panel-rincian"><div class="judul-panel-status"><div><p class="label-kecil">Berkas pendukung</p><h2>Dokumen persyaratan</h2></div><span>{{ $permohonan->dokumen->count() }} berkas</span></div>
                @if ($permohonan->dokumen->isNotEmpty())<ul class="daftar-dokumen-warga">@foreach ($permohonan->dokumen as $dokumen)<li><span class="berkas-ikon" aria-hidden="true">{{ str($dokumen->tipe_file)->contains('pdf') ? 'PDF' : 'IMG' }}</span><div class="dokumen-warga-info"><strong>{{ $dokumen->persyaratan?->nama_persyaratan ?: $dokumen->nama_file }}</strong><small>{{ $dokumen->nama_file }} · {{ number_format($dokumen->ukuran_file / 1024, 0, ',', '.') }} KB</small></div><span @class(['status-dokumen', 'dokumen-sesuai' => $dokumen->status_verifikasi === \App\Enums\StatusVerifikasiDokumen::Sesuai, 'dokumen-tidak-sesuai' => $dokumen->status_verifikasi === \App\Enums\StatusVerifikasiDokumen::TidakSesuai])>{{ $dokumen->status_verifikasi->getLabel() }}</span><a href="{{ route('dokumen.tampil', $dokumen) }}" class="tautan-lihat-berkas" target="_blank" rel="noopener" aria-label="Lihat {{ $dokumen->nama_file }}">Lihat</a></li>@endforeach</ul>@else<p class="teks-redup">Tidak ada dokumen yang diunggah untuk layanan ini.</p>@endif
            </section>
        </div>
        <aside class="panel-riwayat"><div class="judul-panel-status"><div><p class="label-kecil">Catatan proses</p><h2>Riwayat status</h2></div></div><ol class="riwayat-warga">@foreach($permohonan->riwayat as $catatan)<li><span class="riwayat-titik" aria-hidden="true"></span><div><div class="riwayat-kepala"><strong>{{ $catatan->status->getLabel() }}</strong><time datetime="{{ $catatan->waktu_perubahan->toIso8601String() }}">{{ $catatan->waktu_perubahan->translatedFormat('d M Y · H.i') }}</time></div><p>{{ $catatan->keterangan ?: 'Status permohonan diperbarui.' }}</p><small>{{ $catatan->petugas?->user?->name ?: 'Sistem Pelayanan Desa' }}</small></div></li>@endforeach</ol><p class="catatan-rahasia">Riwayat ini hanya terlihat oleh Anda dan petugas.</p></aside>
    </div>
    <div class="bawah-detail"><a class="tautan-kembali" href="{{ route('permohonan.index') }}">← Kembali ke permohonan saya</a><span>Surat resmi diambil langsung di Balai Desa, bukan diunduh.</span></div>
</x-publik.kerangka>
