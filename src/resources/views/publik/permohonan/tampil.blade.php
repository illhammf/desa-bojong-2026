@php
    $alur = [
        ['diajukan', 'Permohonan diterima', 'Berkas Anda sudah masuk ke sistem.'],
        ['dalam_pemeriksaan', 'Pemeriksaan petugas', 'Petugas memeriksa data dan dokumen.'],
        ['diproses', 'Sedang diproses', 'Data telah sesuai dan proses administrasi berjalan.'],
        ['siap_diambil', 'Siap diambil', 'Surat fisik dapat diambil di Balai Desa.'],
    ];
    $statusUrut = ['diajukan' => 0, 'dalam_pemeriksaan' => 1, 'perlu_perbaikan' => 1, 'diproses' => 2, 'siap_diambil' => 3];
    $indeksStatus = $statusUrut[$permohonan->status->value] ?? 0;
@endphp

<x-publik.kerangka :judul="$permohonan->nomor_permohonan" :judul-halaman="'Status ' . $permohonan->nomor_permohonan" deskripsi-halaman="Status dan riwayat permohonan layanan Anda." halaman-aktif="status">
    <div class="halaman-status">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('permohonan.index') }}">Permohonan Saya</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $permohonan->nomor_permohonan }}</span>
            </nav>

            <a class="tautan-kembali tautan-kembali-atas" href="{{ route('permohonan.index') }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke permohonan saya</a>

            @if (session('status'))
                <div class="toast-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /> {{ session('status') }}</div>
            @endif

            <header class="status-kepala">
                <h1>{{ $permohonan->layanan->nama_layanan }}</h1>
                <p class="nomor-baris">
                    <span>Nomor <strong>{{ $permohonan->nomor_permohonan }}</strong></span>
                    <button type="button" class="tombol-salin" data-salin="{{ $permohonan->nomor_permohonan }}" aria-label="Salin nomor pengajuan"><x-publik.ikon nama="salin" :ukuran="15" /> Salin</button>
                </p>
            </header>

            <x-publik.kabar-surat :permohonan="$permohonan" :tampilan="$tampilan" rincian />

            <section class="panel-status" aria-labelledby="judul-progres">
                <div class="judul-panel">
                    <h2 id="judul-progres">Perjalanan permohonan</h2>
                    <span>Diperbarui {{ ($permohonan->riwayat->last()?->waktu_perubahan ?? $permohonan->tanggal_pengajuan)->translatedFormat('d M Y, H.i') }}</span>
                </div>

                <ol class="stepper-status">
                    @foreach ($alur as $indeks => [$nilai, $judul, $deskripsi])
                        @php
                            $selesai = $indeks < $indeksStatus || $permohonan->status === \App\Enums\StatusPermohonan::SiapDiambil;
                            $aktif = $indeks === $indeksStatus;
                            $kelas = $selesai ? 'selesai' : ($aktif ? ($perluPerbaikan ? 'perbaikan' : 'aktif') : '');
                        @endphp
                        <li class="langkah-status {{ $kelas }}" @if ($aktif) aria-current="step" @endif>
                            <span class="langkah-titik">
                                @if ($selesai)
                                    <x-publik.ikon nama="cek" :ukuran="13" />
                                @else
                                    {{ $indeks + 1 }}
                                @endif
                            </span>
                            <div>
                                <strong>{{ $judul }}</strong>
                                <p>{{ $deskripsi }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <div class="detail-status-grid">
                <div class="kolom-status">
                    <section class="panel-status">
                        <div class="judul-panel">
                            <h2>Data yang dikirim</h2>
                        </div>
                        <dl class="daftar-data">
                            <div><dt>Nama pemohon</dt><dd>{{ $permohonan->pemohon->name }}</dd></div>
                            <div><dt>Alasan pengajuan</dt><dd>{{ $permohonan->alasan_pengajuan ?: '—' }}</dd></div>
                            <div><dt>Tanggal pengajuan</dt><dd>{{ $permohonan->tanggal_pengajuan->translatedFormat('d F Y, H.i') }} WIB</dd></div>
                                                    </dl>

                        @if ($permohonan->isian->isNotEmpty())
                            <h3 class="subjudul-rincian">Informasi tambahan</h3>
                            <dl class="daftar-data">
                                @foreach ($permohonan->isian as $isian)
                                    <div><dt>{{ $isian->persyaratan->nama_persyaratan }}</dt><dd>{{ $isian->nilai_isian ?: '—' }}</dd></div>
                                @endforeach
                            </dl>
                        @endif
                    </section>

                    <section class="panel-status">
                        <div class="judul-panel">
                            <h2>Dokumen persyaratan</h2>
                            <span>{{ $permohonan->dokumen->count() }} berkas</span>
                        </div>

                        @if ($permohonan->dokumen->isNotEmpty())
                            <ul class="daftar-dokumen">
                                @foreach ($permohonan->dokumen as $dokumen)
                                    <li>
                                        <span class="berkas-ikon">{{ str($dokumen->tipe_file)->contains('pdf') ? 'PDF' : 'IMG' }}</span>
                                        <div class="dokumen-info">
                                            <strong>{{ $dokumen->persyaratan?->nama_persyaratan ?: $dokumen->nama_file }}</strong>
                                            <small>{{ $dokumen->nama_file }} · {{ number_format($dokumen->ukuran_file / 1024, 0, ',', '.') }} KB</small>
                                        </div>
                                        <span class="status-dokumen {{ $dokumen->status_verifikasi === \App\Enums\StatusVerifikasiDokumen::Sesuai ? 'sesuai' : ($dokumen->status_verifikasi === \App\Enums\StatusVerifikasiDokumen::TidakSesuai ? 'tidak-sesuai' : '') }}">{{ $dokumen->status_verifikasi->getLabel() }}</span>
                                        <a href="{{ route('dokumen.tampil', $dokumen) }}" class="tautan-dokumen" target="_blank" rel="noopener">Lihat</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="teks-redup">Tidak ada dokumen yang diunggah untuk layanan ini.</p>
                        @endif
                    </section>
                </div>

                <aside class="panel-status">
                    <div class="judul-panel">
                            <h2>Riwayat status</h2>
                    </div>
                    <ol class="timeline">
                        @foreach ($permohonan->riwayat as $catatan)
                            <li class="riwayat-item">
                                <span class="riwayat-titik" aria-hidden="true"></span>
                                <div>
                                    <div class="riwayat-kepala">
                                        <strong>{{ $catatan->status->getLabel() }}</strong>
                                        <time datetime="{{ $catatan->waktu_perubahan->toIso8601String() }}">{{ $catatan->waktu_perubahan->translatedFormat('d M Y · H.i') }}</time>
                                    </div>
                                    <p>{{ $catatan->keterangan ?: 'Status permohonan diperbarui.' }}</p>
                                    <small>{{ $catatan->petugas?->user?->name ?: 'Sistem Pelayanan Desa' }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="catatan-rahasia">Riwayat ini hanya terlihat oleh Anda dan petugas.</p>
                </aside>
            </div>

            <div class="bawah-status">
                <a class="tautan-kembali" href="{{ route('permohonan.index') }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke permohonan saya</a>
                <span>Surat resmi diambil langsung di Balai Desa, bukan diunduh.</span>
            </div>
        </div>
    </div>
</x-publik.kerangka>
