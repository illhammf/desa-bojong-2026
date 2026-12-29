@php
    $slugLayanan = \App\Http\Controllers\Publik\JenisLayananController::slug($layanan);
@endphp

<x-publik.kerangka :judul="$layanan->nama_layanan" :judul-halaman="'Ajukan ' . $layanan->nama_layanan" deskripsi-halaman="Formulir pengajuan layanan Desa Bojong." :bilah-warga="false" halaman-aktif="layanan">
    <div class="halaman-formulir">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('layanan.daftar') }}">Layanan</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('layanan.detail', $slugLayanan) }}">{{ $layanan->nama_layanan }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Formulir</span>
            </nav>

            <a class="tautan-kembali tautan-kembali-atas" href="{{ route('layanan.detail', $slugLayanan) }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke informasi layanan</a>

            <div class="proses-header">
                <div>
                    <p class="eyebrow">Pengajuan layanan</p>
                    <h1>Siapkan permohonan Anda</h1>
                    <p>Isi informasi dengan teliti. Anda dapat meninjau persyaratan sebelum mengirim dan memantau status setelahnya.</p>
                </div>
                <div class="stepper-proses" aria-label="Tahap 2 dari 3">
                    <span class="selesai"><i><x-publik.ikon nama="cek" :ukuran="12" /></i> Layanan</span>
                    <span class="aktif"><i>2</i> Formulir</span>
                    <span><i>3</i> Kirim</span>
                </div>
            </div>

            <div class="form-layout">
                <form method="POST" action="{{ route('permohonan.buat', $layanan) }}" enctype="multipart/form-data" class="panel-formulir" data-form-pengajuan>
                    @csrf
                    <input type="hidden" name="token_pengajuan" value="{{ old('token_pengajuan', $token) }}">

                    @if ($errors->has('form') || $errors->has('isian') || $errors->has('berkas') || $errors->has('dokumen_warga'))
                        <div class="kotak-bahaya" role="alert">
                            <strong>Permohonan belum terkirim.</strong>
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
                                <h2>Informasi permohonan</h2>
                                <p>Jelaskan kebutuhan Anda agar petugas memahami tujuan pengajuan.</p>
                            </div>
                        </div>

                        <div class="bidang-dinamis">
                            <div class="label-baris">
                                <label for="alasan_pengajuan">Alasan pengajuan <span class="wajib">*</span></label>
                                <span class="tipe-bidang">5–1.000 karakter</span>
                            </div>
                            <textarea id="alasan_pengajuan" name="alasan_pengajuan" class="kendali" rows="4" minlength="5" maxlength="1000" required aria-describedby="bantu-alasan" @if ($errors->has('alasan_pengajuan')) aria-invalid="true" @endif>{{ old('alasan_pengajuan') }}</textarea>
                            <p class="petunjuk" id="bantu-alasan">Ceritakan singkat untuk keperluan apa dokumen ini dibutuhkan.</p>
                            @error('alasan_pengajuan')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </section>

                    <section class="bagian-form">
                        <div class="kepala-bagian-form">
                            <span class="nomor-bagian">2</span>
                            <div>
                                <h2>Data dan dokumen persyaratan</h2>
                                <p>Kolom bertanda <span class="wajib">*</span> harus dilengkapi sebelum permohonan dikirim.</p>
                            </div>
                        </div>
                        @include('publik.permohonan._fields', ['dokumenTersimpan' => collect(), 'perbaikan' => false, 'dokumenWargaTersedia' => $dokumenWargaTersedia])
                    </section>

                    <div class="catatan-kirim">
                        <x-publik.ikon nama="perisai" :ukuran="16" />
                        <p>Data dan dokumen Anda hanya dapat dilihat oleh Anda dan petugas pelayanan yang menangani permohonan.</p>
                    </div>

                    <div class="aksi-form">
                        <a class="tautan-kembali" href="{{ route('layanan.detail', $slugLayanan) }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke informasi layanan</a>
                        <button class="tombol tombol-emas" type="submit" data-tombol-kirim>
                            <span data-teks-kirim>Kirim Permohonan</span>
                            <span class="spinner" aria-hidden="true"></span>
                            <x-publik.ikon nama="panah-kanan" :ukuran="16" />
                        </button>
                    </div>
                </form>

                <aside class="ringkasan-form">
                    @if ($layanan->fotoUrl())
                        <img class="ringkasan-form-foto" src="{{ $layanan->fotoUrl() }}" alt="Ilustrasi layanan {{ $layanan->nama_layanan }}" loading="lazy" width="640" height="360">
                    @endif
                    <div class="ringkasan-form-kepala">
                        <span class="kartu-layanan-ikon"><x-publik.ikon nama="dokumen" :ukuran="19" /></span>
                        <span class="label-kategori">{{ $layanan->kategori ?: 'Layanan Umum' }}</span>
                    </div>
                    <h2>{{ $layanan->nama_layanan }}</h2>
                    <p>{{ $layanan->deskripsi ?: 'Permohonan layanan administrasi di Balai Desa Bojong.' }}</p>

                    <div class="metrik-form"><span>Perkiraan waktu</span><strong>{{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</strong></div>
                    <div class="metrik-form"><span>Persyaratan aktif</span><strong>{{ $layanan->persyaratan->count() }} item</strong></div>
                    <div class="metrik-form"><span>Biaya</span><strong>Gratis</strong></div>
                    <div class="metrik-form"><span>Pengambilan</span><strong>Balai Desa</strong></div>

                    <div class="pengingat-form">
                        <strong>Sebelum mengirim</strong>
                        <ul>
                            <li>Periksa kembali setiap isian.</li>
                            <li>Pastikan foto atau hasil pindai jelas.</li>
                            <li>Ukuran tiap berkas maksimal {{ \App\Support\BatasBerkas::label() }}.</li>
                        </ul>
                    </div>
                    <a href="{{ route('profil') }}#bantuan" class="tautan-bantuan">Butuh bantuan? Hubungi Balai Desa <x-publik.ikon nama="eksternal" :ukuran="14" /></a>
                </aside>
            </div>
        </div>
    </div>
</x-publik.kerangka>
