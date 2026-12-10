@php
    $terhubungGoogle = filled($warga->google_id);
@endphp

<x-publik.kerangka judul="Biodata Saya" judul-halaman="Biodata Saya" deskripsi-halaman="Perbarui nama, email, nomor HP, alamat, foto profil, dan kata sandi akun portal warga Desa Bojong." halaman-aktif="status">
    <div class="halaman-warga halaman-akun">
        <div class="wadah">
            <header class="akun-kepala">
                <div>
                    <p class="eyebrow">Ruang warga</p>
                    <h1>Biodata Saya</h1>
                    <p>Data yang Anda simpan di sini otomatis dipakai untuk mengisi formulir layanan, sehingga pengajuan berikutnya lebih cepat.</p>
                </div>
                <a class="tombol tombol-utama" href="{{ route('berkas.index') }}">Buka Berkas Saya <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </header>

            <div class="akun-tata-letak">
                @include('publik.akun._navigasi', ['aktif' => 'biodata'])

                <div class="akun-isi">
                    @if (session('status'))
                        <div class="toast-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /> {{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="kotak-bahaya" role="alert">
                            <strong>Periksa kembali data Anda.</strong>
                            <ul>
                                @foreach ($errors->all() as $pesan)
                                    <li>{{ $pesan }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <section class="panel-akun panel-foto-profil" aria-labelledby="judul-foto-profil">
                        <div class="foto-profil-baris">
                            @if ($warga->avatarUrl())
                                <img class="foto-profil-besar" src="{{ $warga->avatarUrl() }}" alt="Foto profil {{ $warga->name }}" width="96" height="96">
                            @else
                                <span class="foto-profil-besar foto-profil-inisial" aria-hidden="true">{{ $warga->inisial() }}</span>
                            @endif
                            <div>
                                <h2 id="judul-foto-profil">Foto profil</h2>
                                <p>Foto membantu petugas mengenali Anda saat pengambilan surat di Balai Desa. Gunakan foto wajah yang jelas.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('biodata.avatar') }}" enctype="multipart/form-data" class="form-foto-profil">
                            @csrf
                            <input id="avatar" name="avatar" type="file" class="input-file" accept=".jpg,.jpeg,.png,.webp" required>
                            <label for="avatar" class="tombol tombol-garis tombol-kecil"><x-publik.ikon nama="unggah" :ukuran="15" /> Pilih Foto</label>
                            <button type="submit" class="tombol tombol-utama tombol-kecil">Simpan Foto</button>
                            <small>JPG, PNG, atau WebP · Maksimal 4 MB · Otomatis diperkecil.</small>
                        </form>
                    </section>

                    <section class="panel-akun" aria-labelledby="judul-data-diri">
                        <div class="panel-akun-kepala">
                            <span class="kartu-layanan-ikon"><x-publik.ikon nama="pengguna" :ukuran="20" /></span>
                            <div>
                                <h2 id="judul-data-diri">Data diri dan kontak</h2>
                                <p>Pastikan nama, email, dan nomor HP aktif. NIK tidak dapat diubah karena terikat pada data kependudukan.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('biodata.perbarui') }}" class="form-akun">
                            @csrf
                            @method('PUT')

                            <div class="bidang-baris">
                                <div class="bidang">
                                    <label for="name">Nama Lengkap <span class="wajib">*</span></label>
                                    <input id="name" name="name" type="text" class="kendali" value="{{ old('name', $warga->name) }}" maxlength="255" autocomplete="name" required>
                                    @error('name')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="nik">NIK</label>
                                    <input id="nik" type="text" class="kendali" value="{{ $masyarakat->nik }}" readonly aria-describedby="bantu-nik">
                                    <p class="petunjuk" id="bantu-nik">Hubungi petugas bila NIK perlu diperbaiki.</p>
                                </div>
                            </div>

                            <div class="bidang-baris">
                                <div class="bidang">
                                    <label for="email">Email <span class="wajib">*</span></label>
                                    <input id="email" name="email" type="email" class="kendali" value="{{ old('email', $warga->email) }}" maxlength="255" autocomplete="email" required>
                                    @error('email')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="no_hp">Nomor HP / WhatsApp <span class="wajib">*</span></label>
                                    <input id="no_hp" name="no_hp" type="tel" class="kendali" value="{{ old('no_hp', $warga->no_hp) }}" maxlength="20" placeholder="08xxxxxxxxxx" autocomplete="tel" required>
                                    @error('no_hp')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="bidang">
                                <label for="alamat">Alamat Lengkap <span class="wajib">*</span></label>
                                <textarea id="alamat" name="alamat" class="kendali" rows="3" maxlength="500" autocomplete="street-address" required>{{ old('alamat', $masyarakat->alamat) }}</textarea>
                                <p class="petunjuk">Tulis nama jalan, RT/RW, dan kelurahan/desa sesuai KTP atau KK.</p>
                                @error('alamat')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="kotak-info kotak-google">
                                <x-publik.ikon-google :ukuran="18" />
                                <span>
                                    @if ($terhubungGoogle)
                                        Akun ini terhubung dengan Google. Perubahan email tidak memutus tautan Google; Anda tetap dapat masuk lewat tombol Google.
                                    @else
                                        Ingin masuk lebih cepat? Gunakan tombol “Lanjutkan dengan Google” di halaman masuk untuk menghubungkan akun ini.
                                    @endif
                                </span>
                            </div>

                            <button type="submit" class="tombol tombol-utama">Simpan Biodata <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                        </form>
                    </section>

                    <section class="panel-akun" aria-labelledby="judul-identitas">
                        <div class="panel-akun-kepala">
                            <span class="kartu-layanan-ikon ikon-penduduk"><x-publik.ikon nama="kotak" :ukuran="20" /></span>
                            <div>
                                <h2 id="judul-identitas">Identitas dan dokumen pribadi</h2>
                                <p>KTP, KK, akta, dan dokumen identitas lain disimpan sekali di Berkas Saya, lalu otomatis ditawarkan saat Anda mengajukan layanan.</p>
                            </div>
                        </div>

                        <div class="grid-identitas">
                            @foreach ($identitasDokumen as $item)
                                <article class="kartu-identitas {{ $item['jumlah'] > 0 ? 'lengkap' : 'kosong' }}">
                                    <span class="kartu-identitas-ikon"><x-publik.ikon :nama="$item['jenis']->ikon()" :ukuran="19" /></span>
                                    <div>
                                        <strong>{{ $item['jenis']->label() }}</strong>
                                        <small>{{ $item['jumlah'] > 0 ? $item['jumlah'].' dokumen tersimpan' : 'Belum ada dokumen' }}</small>
                                    </div>
                                    <a href="{{ route('berkas.index', ['jenis' => $item['jenis']->value]) }}">{{ $item['jumlah'] > 0 ? 'Kelola' : 'Unggah' }} <span aria-hidden="true">→</span></a>
                                </article>
                            @endforeach
                        </div>

                        <div class="kotak-info">
                            <x-publik.ikon nama="informasi" :ukuran="18" />
                            <span>Dokumen yang belum tersimpan tetap dapat diunggah manual saat mengisi formulir layanan. Agar pengajuan berikutnya lebih cepat, simpan sekarang di <a href="{{ route('berkas.index') }}">Berkas Saya</a>.</span>
                        </div>
                    </section>

                    <section class="panel-akun" aria-labelledby="judul-kata-sandi">
                        <div class="panel-akun-kepala">
                            <span class="kartu-layanan-ikon ikon-usaha"><x-publik.ikon nama="kunci" :ukuran="20" /></span>
                            <div>
                                <h2 id="judul-kata-sandi">Kata sandi</h2>
                                <p>Gunakan sedikitnya 8 karakter yang tidak dipakai di layanan lain. Ganti kata sandi bila merasa akun pernah diakses orang lain.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('biodata.kata-sandi') }}" class="form-akun">
                            @csrf
                            @method('PUT')

                            <div class="bidang">
                                <label for="kata_sandi_lama">Kata Sandi Saat Ini <span class="wajib">*</span></label>
                                <div class="input-sandi">
                                    <input id="kata_sandi_lama" name="kata_sandi_lama" type="password" class="kendali" autocomplete="current-password" required>
                                    <button type="button" class="tombol-sandi" data-lihat-sandi="kata_sandi_lama" aria-label="Tampilkan kata sandi saat ini">Lihat</button>
                                </div>
                                @error('kata_sandi_lama')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang-baris">
                                <div class="bidang">
                                    <label for="kata_sandi">Kata Sandi Baru <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="kata_sandi" name="kata_sandi" type="password" class="kendali" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                        <button type="button" class="tombol-sandi" data-lihat-sandi="kata_sandi" aria-label="Tampilkan kata sandi baru">Lihat</button>
                                    </div>
                                    @error('kata_sandi')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="kata_sandi_confirmation">Ulangi Kata Sandi Baru <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="kata_sandi_confirmation" name="kata_sandi_confirmation" type="password" class="kendali" placeholder="Ulangi kata sandi baru" autocomplete="new-password" required>
                                        <button type="button" class="tombol-sandi" data-lihat-sandi="kata_sandi_confirmation" aria-label="Tampilkan konfirmasi kata sandi baru">Lihat</button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="tombol tombol-garis">Ganti Kata Sandi <x-publik.ikon nama="kunci" :ukuran="16" /></button>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-publik.kerangka>
