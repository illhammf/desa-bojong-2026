@php
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
    $googleAktif = is_array($google ?? null) && filled($google['email'] ?? null);
@endphp

<x-publik.kerangka judul="Daftar Akun Masyarakat" judul-halaman="Daftar Akun Masyarakat" deskripsi-halaman="Buat akun warga untuk mengajukan layanan administrasi Desa Bojong secara mandiri." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-daftar">
                <aside class="auth-samping">
                    <p class="eyebrow">Pendaftaran akun warga</p>
                    <h2>{{ $situs->tagline ?: 'Layanan mandiri warga desa' }}</h2>
                    <p>Pendaftaran ini khusus bagi warga berdomisili di Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang.</p>

                    <ul class="auth-poin">
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> <span><strong>100% bebas biaya.</strong> Seluruh pengurusan administrasi desa tidak dipungut biaya.</span></li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> <span><strong>Siapkan KTP &amp; KK.</strong> NIK wajib 16 digit sesuai dokumen Anda.</span></li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> <span><strong>Surat fisik.</strong> Dokumen resmi tetap diambil di Balai Desa dengan cap dan tanda tangan basah.</span></li>
                    </ul>

                    <div class="auth-jadwal">
                        <strong>Loket pendampingan</strong>
                        <p>Kesulitan mendaftar atau NIK tidak terdeteksi? Datang ke loket pelayanan atau hubungi petugas desa.</p>
                        @if ($situs->kontak() !== '')
                            <p class="auth-kontak-utama">{{ $situs->kontak() }}</p>
                        @endif
                        @if (count($situs->jam()) > 0)
                            <dl>
                                @foreach ($situs->jam() as [$hari, $waktu])
                                    <div><dt>{{ $hari }}</dt><dd>{{ $waktu }}</dd></div>
                                @endforeach
                            </dl>
                        @endif
                    </div>

                    @if ($situs->alamat_kantor)
                        <p class="auth-alamat"><x-publik.ikon nama="lokasi" :ukuran="15" /> {{ $situs->alamat_kantor }}@if ($situs->kode_pos) · Kode Pos {{ $situs->kode_pos }}@endif</p>
                    @endif
                </aside>

                <section class="auth-form" aria-labelledby="judul-daftar">
                    <p class="eyebrow">Formulir mandiri</p>
                    <h1 id="judul-daftar">{{ $googleAktif ? 'Lengkapi Pendaftaran Google' : 'Daftar Akun Masyarakat' }}</h1>
                    <p>{{ $googleAktif ? 'Email dan nama sudah diambil dari akun Google Anda. Lengkapi NIK, alamat, dan nomor HP sesuai KTP/KK untuk menyelesaikan pendaftaran.' : 'Isi data sesuai KTP/KK. Akun digunakan untuk mengajukan dan memantau permohonan layanan desa.' }}</p>

                    @if ($googleAktif)
                        <div class="kotak-info kotak-google">
                            <x-publik.ikon-google :ukuran="18" />
                            <span>Terhubung dengan Google sebagai <strong>{{ $google['email'] }}</strong>. Anda tidak perlu membuat kata sandi; masuk berikutnya dapat memakai tombol Google.</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="kotak-bahaya" role="alert">Periksa kembali isian Anda. Ada {{ $errors->count() }} isian yang perlu diperbaiki.</div>
                    @endif

                    <form method="POST" action="{{ route('daftar.proses') }}" novalidate>
                        @csrf

                        <div class="bidang">
                            <label for="nama">Nama Lengkap <span class="wajib">*</span></label>
                            <input id="nama" name="nama" type="text" class="kendali" value="{{ old('nama', $google['nama'] ?? '') }}" placeholder="Contoh: Suhendra Bin Sulaiman" autocomplete="name" aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" required>
                            <p class="petunjuk">Ketik nama lengkap sesuai e-KTP.</p>
                            @error('nama')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <div class="bidang">
                            <div class="label-baris">
                                <label for="nik">Nomor Induk Kependudukan (NIK) <span class="wajib">*</span></label>
                                <span class="hitung" data-nik-hitung>0 / 16 Digit</span>
                            </div>
                            <input id="nik" name="nik" type="text" class="kendali" value="{{ old('nik') }}" placeholder="3603xxxxxxxxxxxx" inputmode="numeric" autocomplete="off" data-nik aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}" required>
                            <p class="petunjuk">Pastikan 16 digit sesuai KTP/KK Desa Bojong (awalan 3603 untuk Kabupaten Tangerang).</p>
                            @error('nik')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <div class="bidang">
                            <label for="alamat">Alamat Lengkap <span class="wajib">*</span></label>
                            <textarea id="alamat" name="alamat" rows="3" class="kendali" placeholder="Contoh: Kp. Bojong Jaya, RT 003/RW 002, Desa Bojong" autocomplete="street-address" aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}" required>{{ old('alamat') }}</textarea>
                            <p class="petunjuk">Alamat sesuai KTP/KK, lengkap dengan RT dan RW.</p>
                            @error('alamat')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <div class="bidang-baris">
                            <div class="bidang">
                                <label for="email">Alamat Email Aktif <span class="wajib">*</span></label>
                                <input id="email" name="email" type="email" class="kendali" value="{{ old('email', $google['email'] ?? '') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @readonly($googleAktif) required>
                                <p class="petunjuk">{{ $googleAktif ? 'Email mengikuti akun Google yang terhubung.' : 'Dipakai untuk masuk ke akun Anda.' }}</p>
                                @error('email')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>
                            <div class="bidang">
                                <label for="no_hp">Nomor WhatsApp / HP Aktif <span class="wajib">*</span></label>
                                <input id="no_hp" name="no_hp" type="tel" class="kendali" value="{{ old('no_hp') }}" placeholder="0812-xxxx-xxxx" inputmode="tel" autocomplete="tel" aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}" required>
                                <p class="petunjuk">Dipakai petugas bila perlu menghubungi Anda.</p>
                                @error('no_hp')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        @if (! $googleAktif)
                            <div class="bidang-baris">
                                <div class="bidang">
                                    <label for="password">Kata Sandi <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="password" name="password" type="password" class="kendali" placeholder="Minimal 8 karakter" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                                        <button type="button" class="tombol-sandi" data-lihat-sandi="password" aria-label="Tampilkan kata sandi">Lihat</button>
                                    </div>
                                    @error('password')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="password_confirmation">Konfirmasi Kata Sandi <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="password_confirmation" name="password_confirmation" type="password" class="kendali" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                                        <button type="button" class="tombol-sandi" data-lihat-sandi="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">Lihat</button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="petunjuk auth-catatan-google">Dengan mendaftar, akun ini terhubung ke Google. Anda tetap dapat membuat kata sandi nanti melalui menu Lupa Kata Sandi bila ingin masuk tanpa Google.</p>
                        @endif

                        <div class="kotak-pernyataan">
                            <label class="cek">
                                <input type="checkbox" name="pernyataan" value="1" @checked(old('pernyataan')) aria-invalid="{{ $errors->has('pernyataan') ? 'true' : 'false' }}">
                                <span>Saya menyatakan dengan sadar bahwa data kependudukan (nama dan NIK) yang saya masukkan adalah sah dan benar milik saya pribadi sebagai warga Desa Bojong. Saya bersedia bertanggung jawab sesuai hukum jika memberikan data palsu.</span>
                            </label>
                            @error('pernyataan')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="tombol tombol-utama tombol-blok">{{ $googleAktif ? 'Selesaikan Pendaftaran' : 'Daftar Akun Masyarakat' }} <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <p class="auth-kaki">Sudah memiliki akun terdaftar? <a href="{{ route('login') }}">Masuk</a></p>
                    <div class="kotak-info">Data pribadi Anda dilindungi Undang-Undang Perlindungan Data Pribadi (UU PDP). Sistem pelayanan ini dikelola oleh {{ $namaInstansi }}.</div>
                </section>
            </div>
        </div>
    </div>

    @if (session('akun_dibuat'))
        <div class="modal-latar" role="dialog" aria-modal="true" aria-labelledby="judul-modal" data-modal-akun>
            <div class="modal">
                <div class="modal-ikon"><x-publik.ikon nama="cek-lingkaran" :ukuran="28" /></div>
                <h2 id="judul-modal">Akun Berhasil Dibuat!</h2>
                <p>Akun Anda ({{ session('akun_dibuat') }}) telah terdaftar. Silakan masuk untuk mengajukan permohonan layanan.</p>
                <a class="tombol tombol-utama" href="{{ route('login') }}">Masuk Sekarang <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                <button type="button" class="tombol tombol-garis" data-tutup-modal>Tutup</button>
            </div>
        </div>
    @endif
</x-publik.kerangka>
