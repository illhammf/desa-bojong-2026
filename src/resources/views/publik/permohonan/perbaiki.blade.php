@php
    $slugLayanan = \App\Http\Controllers\Publik\JenisLayananController::slug($layanan);
@endphp

<x-publik.kerangka :judul="'Perbaiki ' . $permohonan->nomor_permohonan" :judul-halaman="'Perbaikan Permohonan ' . $permohonan->nomor_permohonan" deskripsi-halaman="Perbaiki permohonan layanan yang diminta petugas." :bilah-warga="false" halaman-aktif="status">
    <div class="halaman-formulir">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('permohonan.index') }}">Permohonan Saya</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('permohonan.tampil', $permohonan) }}">{{ $permohonan->nomor_permohonan }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Perbaikan</span>
            </nav>

            <a class="tautan-kembali tautan-kembali-atas" href="{{ route('permohonan.tampil', $permohonan) }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke status permohonan</a>

            <div class="proses-header">
                <div>
                    <p class="eyebrow">Tindak lanjut petugas</p>
                    <h1>Lengkapi perbaikan</h1>
                    <p>Periksa catatan petugas di bawah, lalu perbarui isian atau dokumen yang diminta. Nomor pengajuan Anda tidak berubah.</p>
                </div>
                <span class="lencana lencana-perbaikan">Perlu Perbaikan</span>
            </div>

            <section class="catatan-perbaikan">
                <x-publik.ikon nama="peringatan" :ukuran="19" />
                <div>
                    <strong>Catatan dari petugas</strong>
                    <p>{{ $permohonan->catatan_petugas ?: 'Petugas meminta penyesuaian pada permohonan ini. Silakan tinjau kembali data dan dokumen Anda.' }}</p>
                </div>
            </section>

            <div class="form-layout">
                <form method="POST" action="{{ route('permohonan.perbaiki', $permohonan) }}" enctype="multipart/form-data" class="panel-formulir" data-form-pengajuan>
                    @csrf
                    @if ($errors->has('form') || $errors->has('isian') || $errors->has('berkas') || $errors->has('dokumen_warga'))
                        <div class="kotak-bahaya" role="alert">
                            <strong>Perbaikan belum terkirim.</strong>
                            <ul>
                                @foreach (array_merge($errors->get('form'), $errors->get('isian'), $errors->get('berkas'), $errors->get('dokumen_warga')) as $pesan)
                                    <li>{{ $pesan }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="progres-form">
                        <div><span data-progress-count aria-live="polite">Memeriksa isian wajib</span><span data-progress-percent>0%</span></div>
                        <span class="progres-form-jalur" role="progressbar" aria-label="Kelengkapan formulir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><i data-progress-bar></i></span>
                    </div>

                    <section class="bagian-form">
                        <div class="kepala-bagian-form">
                            <span class="nomor-bagian">1</span>
                            <div>
                                <h2>Data dan dokumen layanan</h2>
                                <p>Isian lama sudah ditampilkan. Sesuaikan bagian yang diminta petugas.</p>
                            </div>
                        </div>
                        @include('publik.permohonan._fields', ['perbaikan' => true])
                    </section>

                    <section class="bagian-form">
                        <div class="kepala-bagian-form">
                            <span class="nomor-bagian">2</span>
                            <div>
                                <h2>Keterangan perbaikan</h2>
                                <p>Beritahu petugas bagian apa yang sudah Anda perbarui.</p>
                            </div>
                        </div>
                        <div class="bidang-dinamis">
                            <div class="label-baris">
                                <label for="keterangan">Catatan untuk petugas <span class="opsional">Opsional</span></label>
                                <span class="tipe-bidang">Maksimal 500 karakter</span>
                            </div>
                            <textarea id="keterangan" name="keterangan" class="kendali" rows="3" maxlength="500" aria-describedby="bantu-keterangan">{{ old('keterangan') }}</textarea>
                            <p id="bantu-keterangan" class="petunjuk">Contoh: Saya mengunggah ulang foto KTP yang lebih jelas.</p>
                            @error('keterangan')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </section>

                    <div class="catatan-kirim">
                        <x-publik.ikon nama="perisai" :ukuran="16" />
                        <p>Dokumen yang tidak diganti tetap tersimpan. Setelah dikirim, petugas akan memeriksa kembali permohonan Anda.</p>
                    </div>

                    <div class="aksi-form">
                        <a class="tautan-kembali" href="{{ route('permohonan.tampil', $permohonan) }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke status</a>
                        <button class="tombol tombol-emas" type="submit" data-tombol-kirim>
                            <span data-teks-kirim>Kirim Perbaikan</span>
                            <span class="spinner" aria-hidden="true"></span>
                            <x-publik.ikon nama="panah-kanan" :ukuran="16" />
                        </button>
                    </div>
                </form>

                <aside class="ringkasan-form">
                    <p class="eyebrow">Nomor pengajuan</p>
                    <strong class="nomor-pengajuan">{{ $permohonan->nomor_permohonan }}</strong>
                    <p>{{ $layanan->nama_layanan }}</p>
                    <div class="pengingat-form">
                        <strong>Perlu diingat</strong>
                        <ul>
                            <li>Nomor pengajuan Anda tidak berubah.</li>
                            <li>Dokumen yang tidak diganti tetap tersimpan.</li>
                            <li>Setelah dikirim, petugas akan memeriksa kembali.</li>
                        </ul>
                    </div>
                    <a href="{{ route('permohonan.tampil', $permohonan) }}" class="tautan-bantuan">Lihat status permohonan <x-publik.ikon nama="panah-kanan" :ukuran="14" /></a>
                </aside>
            </div>
        </div>
    </div>
</x-publik.kerangka>
