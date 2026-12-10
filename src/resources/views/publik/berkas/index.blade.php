@php
    $jenisDokumen = \App\Enums\JenisDokumenWarga::pilihan();
@endphp

<x-publik.kerangka judul="Berkas Saya" judul-halaman="Berkas Saya" deskripsi-halaman="Simpan KTP, KK, akta, dan dokumen pribadi untuk dipakai ulang saat mengajukan layanan Desa Bojong." halaman-aktif="status">
    <div class="halaman-warga halaman-akun">
        <div class="wadah">
            <header class="akun-kepala">
                <div>
                    <p class="eyebrow">Ruang warga</p>
                    <h1>Berkas Saya</h1>
                    <p>Simpan dokumen pribadi satu kali, lalu pakai kembali saat mengajukan layanan tanpa perlu memotret KTP atau KK berulang kali.</p>
                </div>
                <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Ajukan Layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </header>

            <div class="akun-tata-letak">
                @include('publik.akun._navigasi', ['aktif' => 'berkas'])

                <div class="akun-isi">
                    @if (session('status'))
                        <div class="toast-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /> {{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="kotak-bahaya" role="alert">
                            <strong>Dokumen belum tersimpan.</strong>
                            <ul>
                                @foreach ($errors->all() as $pesan)
                                    <li>{{ $pesan }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <section class="ringkasan-berkas" aria-label="Ringkasan berkas">
                        <div><strong>{{ $dokumen->count() }}</strong><span>Dokumen tersimpan</span></div>
                        <div><strong>{{ $jenisTerpakai->count() }}</strong><span>Jenis dokumen</span></div>
                        <div><strong>{{ $maksDokumen - $dokumen->count() }}</strong><span>Slot tersisa</span></div>
                    </section>

                    <div class="berkas-tata-letak">
                        <section class="panel-akun panel-unggah-berkas" aria-labelledby="judul-unggah-berkas">
                            <div class="panel-akun-kepala">
                                <span class="kartu-layanan-ikon"><x-publik.ikon nama="unggah" :ukuran="20" /></span>
                                <div>
                                    <h2 id="judul-unggah-berkas">Tambah dokumen</h2>
                                    <p>Ambil foto dokumen dengan pencahayaan cukup dan seluruh tepi terlihat.</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('berkas.simpan') }}" enctype="multipart/form-data" class="form-akun" data-kirim-sekali>
                                @csrf

                                <div class="bidang">
                                    <label for="jenis_dokumen">Jenis Dokumen <span class="wajib">*</span></label>
                                    <select id="jenis_dokumen" name="jenis_dokumen" class="kendali" required>
                                        <option value="">Pilih jenis dokumen</option>
                                        @foreach ($jenisDokumen as $nilai => $label)
                                            <option value="{{ $nilai }}" @selected(old('jenis_dokumen', $jenisAwal) === $nilai)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('jenis_dokumen')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>

                                <div class="bidang">
                                    <label for="label">Nama Dokumen <span class="opsional">Opsional</span></label>
                                    <input id="label" name="label" type="text" class="kendali" value="{{ old('label') }}" maxlength="120" placeholder="Contoh: KTP Kepala Keluarga">
                                    <p class="petunjuk">Beri nama agar mudah dibedakan bila Anda menyimpan lebih dari satu dokumen sejenis.</p>
                                    @error('label')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>

                                <div class="bidang-baris">
                                    <div class="bidang">
                                        <label for="nomor_dokumen">Nomor Dokumen <span class="opsional">Opsional</span></label>
                                        <input id="nomor_dokumen" name="nomor_dokumen" type="text" class="kendali" value="{{ old('nomor_dokumen') }}" maxlength="100" placeholder="Contoh: 3203xxxxxxxxxxxx">
                                        @error('nomor_dokumen')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                    </div>
                                    <div class="bidang">
                                        <label for="tanggal_berakhir">Berlaku Sampai <span class="opsional">Opsional</span></label>
                                        <input id="tanggal_berakhir" name="tanggal_berakhir" type="date" class="kendali" value="{{ old('tanggal_berakhir') }}">
                                        <p class="petunjuk">Kosongkan jika dokumen tidak memiliki masa berlaku.</p>
                                        @error('tanggal_berakhir')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div class="bidang">
                                    <label for="berkas">Berkas Dokumen <span class="wajib">*</span></label>
                                    <div class="unggah-kotak" data-unggah-kotak>
                                        <input id="berkas" name="berkas" type="file" class="input-file" accept=".pdf,.jpg,.jpeg,.png" required data-file-input data-maks-kb="{{ \App\Support\BatasBerkas::MAKS_KB }}">
                                        <label for="berkas" class="unggah-pilih">
                                            <x-publik.ikon nama="unggah" :ukuran="18" />
                                            <span>
                                                <strong>Pilih berkas dari perangkat</strong>
                                                <small>PDF, JPG, JPEG, atau PNG · Maksimal {{ \App\Support\BatasBerkas::label() }}</small>
                                            </span>
                                        </label>
                                        <p class="file-terpilih" data-file-terpilih aria-live="polite">Belum ada berkas dipilih</p>
                                    </div>
                                    @error('berkas')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>

                                <button type="submit" class="tombol tombol-utama tombol-blok">Simpan ke Berkas Saya <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                            </form>
                        </section>

                        <section class="panel-akun panel-daftar-berkas" aria-labelledby="judul-daftar-berkas">
                            <div class="panel-akun-kepala">
                                <span class="kartu-layanan-ikon ikon-penduduk"><x-publik.ikon nama="kotak" :ukuran="20" /></span>
                                <div>
                                    <h2 id="judul-daftar-berkas">Dokumen tersimpan</h2>
                                    <p>Hanya Anda dan petugas yang menangani permohonan dapat membuka dokumen ini.</p>
                                </div>
                            </div>

                            @if ($dokumen->isEmpty())
                                <div class="kosong-berkas">
                                    <span class="kosong-warga-ikon"><x-publik.ikon nama="dokumen" :ukuran="25" /></span>
                                    <h3>Belum ada dokumen</h3>
                                    <p>Mulai dengan menyimpan KTP atau Kartu Keluarga. Saat mengajukan layanan, dokumen ini akan otomatis ditawarkan untuk dipakai.</p>
                                </div>
                            @else
                                <ul class="daftar-berkas">
                                    @foreach ($dokumen as $item)
                                        @php
                                            $kedaluwarsa = $item->tanggal_berakhir && $item->tanggal_berakhir->lt(today());
                                        @endphp
                                        <li class="kartu-berkas">
                                            <span class="berkas-ikon berkas-ikon-{{ $item->jenis()->value }}">{{ str($item->tipe_file)->contains('pdf') ? 'PDF' : 'IMG' }}</span>
                                            <div class="berkas-teks">
                                                <strong>{{ $item->label ?: $item->jenis()->label() }}</strong>
                                                <small>{{ $item->jenis()->label() }} · {{ $item->ukuranTampil() }}</small>
                                                @if ($item->nomor_dokumen)
                                                    <small>Nomor: {{ $item->nomor_dokumen }}</small>
                                                @endif
                                                @if ($item->tanggal_berakhir)
                                                    <small class="{{ $kedaluwarsa ? 'berkas-kedaluwarsa' : '' }}">
                                                        {{ $kedaluwarsa ? 'Kedaluwarsa' : 'Berlaku sampai' }} {{ $item->tanggal_berakhir->translatedFormat('d M Y') }}
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="berkas-aksi">
                                                <a class="tombol tombol-garis tombol-kecil" href="{{ route('berkas.tampil', $item) }}" target="_blank" rel="noopener"><x-publik.ikon nama="sandi" :ukuran="15" /> Lihat</a>
                                                <form method="POST" action="{{ route('berkas.hapus', $item) }}" data-konfirmasi="Hapus dokumen ini dari Berkas Saya? Dokumen yang sudah dikirim bersama permohonan tetap tersimpan sebagai arsip.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tautan-hapus"><x-publik.ikon nama="silang" :ukuran="15" /> Hapus</button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    </div>

                    <div class="pengingat-warga">
                        <x-publik.ikon nama="perisai" :ukuran="18" />
                        <p><strong>Dokumen disimpan di ruang privat.</strong> Berkas tidak ditampilkan di halaman publik dan hanya dapat dibuka melalui akun Anda. Saat dipakai untuk pengajuan, salinan dokumen menjadi arsip permohonan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-publik.kerangka>
