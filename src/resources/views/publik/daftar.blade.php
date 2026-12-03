<x-publik.kerangka judul="Daftar Akun Masyarakat">
    <div class="tata-daftar">
        <aside class="samping-daftar">
            <section class="kartu kartu-isi">
                <p class="label-kecil">Pemerintah Desa Bojong</p>
                <h2>Layanan Mandiri Warga</h2>
                <p>Pendaftaran akun ini khusus diperuntukkan bagi warga berdomisili yang memegang identitas Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang.</p>

                <div class="kotak info">
                    <strong>Petunjuk Penting Registrasi</strong>
                    <ul class="daftar-petunjuk">
                        <li><strong>100% Bebas Biaya (Gratis):</strong> seluruh pengurusan administrasi desa tidak dipungut biaya apapun.</li>
                        <li><strong>Siapkan KTP &amp; KK:</strong> NIK wajib 16 digit sesuai KTP/KK Anda.</li>
                        <li><strong>Dokumen Fisik Basah:</strong> surat pengantar/rekomendasi fisik tetap diambil di Balai Desa dengan cap dan tanda tangan basah.</li>
                    </ul>
                </div>
            </section>

            @if ($situs->fotoUrl())
                <section class="kartu foto-samping">
                    <img src="{{ $situs->fotoUrl() }}" alt="Loket pelayanan {{ $situs->nama_instansi }}">
                    <p>Loket Pelayanan Terpadu. Petugas siap mendampingi warga yang membutuhkan bantuan langsung di Balai Desa.</p>
                </section>
            @endif

            <section class="kartu kartu-bantuan">
                <h2>Pusat Bantuan Desa</h2>
                <p>Kesulitan mendaftar akun online atau NIK tidak terdeteksi? Hubungi meja pendampingan masyarakat:</p>
                @if ($situs->kontak() !== '')
                    <p><strong>{{ $situs->kontak() }}</strong></p>
                @else
                    <p><strong>Datang langsung ke Loket Pelayanan {{ $situs->nama_instansi }}.</strong></p>
                @endif
            </section>
        </aside>

        <section class="kartu panel-form" aria-labelledby="judul-daftar">
            <p class="label-kecil">Formulir Mandiri</p>
            <h1 id="judul-daftar">Daftar Akun Masyarakat</h1>
            <p class="deskripsi">Pendaftaran akun resmi warga desa untuk mempermudah permohonan surat administrasi desa secara mandiri.</p>

            @if ($errors->any())
                <div class="alert alert-galat" role="alert">Periksa kembali isian Anda. Ada {{ $errors->count() }} isian yang perlu diperbaiki.</div>
            @endif

            <form method="POST" action="{{ route('daftar.proses') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="nama">Nama Lengkap *</label>
                    <input id="nama" name="nama" type="text" class="input" value="{{ old('nama') }}" placeholder="Contoh: SUHENDRA BIN SULAIMAN" autocomplete="name" aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" required>
                    <p class="petunjuk">Ketik nama lengkap sesuai e-KTP.</p>
                    @error('nama')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="nik">Nomor Induk Kependudukan (NIK) * <span class="hitung" data-nik-hitung>0 / 16 Digit</span></label>
                    <input id="nik" name="nik" type="text" class="input" value="{{ old('nik') }}" placeholder="3603xxxxxxxxxxxx" inputmode="numeric" autocomplete="off" data-nik aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}" required>
                    <p class="petunjuk">Pastikan 16 digit sesuai KTP/KK Desa Bojong (awalan 3603 untuk Kab. Tangerang).</p>
                    @error('nik')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="alamat">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" rows="3" class="input" placeholder="Contoh: Kp. Bojong Jaya, RT 003/RW 002, Desa Bojong" autocomplete="street-address" aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}" required>{{ old('alamat') }}</textarea>
                    <p class="petunjuk">Alamat sesuai KTP/KK, lengkap dengan RT dan RW.</p>
                    @error('alamat')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="baris-dua">
                    <div class="field">
                        <label for="email">Alamat Email Aktif *</label>
                        <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required>
                        <p class="petunjuk">Dipakai untuk masuk ke akun Anda.</p>
                        @error('email')
                            <p class="galat" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field">
                        <label for="no_hp">Nomor WhatsApp / HP Aktif *</label>
                        <input id="no_hp" name="no_hp" type="tel" class="input" value="{{ old('no_hp') }}" placeholder="0812-xxxx-xxxx" inputmode="tel" autocomplete="tel" aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}" required>
                        <p class="petunjuk">Dipakai petugas desa bila perlu menghubungi Anda.</p>
                        @error('no_hp')
                            <p class="galat" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="baris-dua">
                    <div class="field">
                        <label for="password">Kata Sandi (Password) *</label>
                        <div class="input-sandi">
                            <input id="password" name="password" type="password" class="input" placeholder="Minimal 8 karakter" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                            <button type="button" class="lihat" data-lihat-sandi="password" aria-label="Tampilkan kata sandi">Lihat</button>
                        </div>
                        @error('password')
                            <p class="galat" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi *</label>
                        <div class="input-sandi">
                            <input id="password_confirmation" name="password_confirmation" type="password" class="input" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                            <button type="button" class="lihat" data-lihat-sandi="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">Lihat</button>
                        </div>
                    </div>
                </div>

                <div class="kotak-pernyataan">
                    <label class="cek">
                        <input type="checkbox" name="pernyataan" value="1" @checked(old('pernyataan')) aria-invalid="{{ $errors->has('pernyataan') ? 'true' : 'false' }}">
                        <span>Saya menyatakan dengan sadar bahwa data kependudukan (Nama dan NIK) yang saya masukkan adalah sah dan benar milik saya pribadi sebagai warga Desa Bojong. Saya bersedia bertanggung jawab sesuai hukum jika memberikan data palsu.</span>
                    </label>
                    @error('pernyataan')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-utama">Daftar Akun Masyarakat</button>
            </form>

            <p class="pindah">Sudah memiliki akun terdaftar? <a href="{{ route('login') }}">Masuk</a></p>

            <div class="kotak info">
                Data pribadi Anda dilindungi Undang-Undang Perlindungan Data Pribadi (UU PDP). Sistem pelayanan ini dikelola secara independen oleh {{ $situs->nama_instansi }}.
            </div>
        </section>
    </div>

    @if (session('akun_dibuat'))
        <div class="modal-latar" role="dialog" aria-modal="true" aria-labelledby="judul-modal">
            <div class="modal">
                <div class="ikon" aria-hidden="true">&#10003;</div>
                <h2 id="judul-modal">Akun Berhasil Dibuat!</h2>
                <p>Akun Anda ({{ session('akun_dibuat') }}) telah terdaftar. Silakan masuk untuk mengajukan permohonan layanan.</p>
                <a class="btn btn-utama" href="{{ route('login') }}" autofocus>Masuk Sekarang</a>
            </div>
        </div>
    @endif
</x-publik.kerangka>
