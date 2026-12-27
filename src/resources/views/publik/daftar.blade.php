@php
    $googleAktif = is_array($google ?? null) && filled($google['email'] ?? null);
@endphp

<x-publik.kerangka judul="Daftar Akun Masyarakat" judul-halaman="Daftar Akun Masyarakat" deskripsi-halaman="Buat akun warga untuk mengajukan layanan administrasi Desa Bojong secara mandiri." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-daftar">
                <aside class="auth-samping">
                    <h2>{{ $situs->nama_situs ?: 'Portal Desa Bojong' }}</h2>
                    <p>{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</p>
                </aside>

                <section class="auth-form" aria-labelledby="judul-daftar">
                    <h1 id="judul-daftar">{{ $googleAktif ? 'Lengkapi Pendaftaran Google' : 'Daftar Akun Masyarakat' }}</h1>
                    <p>{{ $googleAktif ? 'Email dan nama diambil dari akun Google Anda; lengkapi NIK, alamat, dan nomor HP sesuai KTP/KK.' : 'Isi data sesuai KTP/KK untuk mengajukan dan memantau permohonan layanan desa.' }}</p>

                    @if ($googleAktif)
                        <div class="kotak-info kotak-google">
                            <x-publik.ikon-google :ukuran="18" />
                            <span>Terhubung dengan Google sebagai <strong>{{ $google['email'] }}</strong>. Anda tidak perlu membuat kata sandi untuk akun ini.</span>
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
                                        <x-publik.tombol-sandi target="password" label="kata sandi" />
                                    </div>
                                    @error('password')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="password_confirmation">Konfirmasi Kata Sandi <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="password_confirmation" name="password_confirmation" type="password" class="kendali" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                                        <x-publik.tombol-sandi target="password_confirmation" label="konfirmasi kata sandi" />
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="petunjuk auth-catatan-google">Dengan mendaftar, akun ini terhubung ke Google. Anda tetap dapat membuat kata sandi nanti melalui menu Lupa Kata Sandi bila ingin masuk tanpa Google.</p>
                        @endif

                        <div class="kotak-pernyataan">
                            <label class="cek">
                                <input type="checkbox" name="pernyataan" value="1" @checked(old('pernyataan')) aria-invalid="{{ $errors->has('pernyataan') ? 'true' : 'false' }}">
                                <span>Saya menyatakan data di atas benar milik saya dan bersedia bertanggung jawab. Surat resmi diambil di Balai Desa dengan cap dan tanda tangan basah.</span>
                            </label>
                            @error('pernyataan')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="tombol tombol-utama tombol-blok">{{ $googleAktif ? 'Selesaikan Pendaftaran' : 'Daftar Akun' }} <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <p class="auth-kaki">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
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
