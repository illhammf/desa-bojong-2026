<x-publik.kerangka judul="Verifikasi Kode OTP" judul-halaman="Verifikasi Kode OTP" deskripsi-halaman="Masukkan kode OTP dari email dan buat kata sandi baru untuk akun portal warga Desa Bojong." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-masuk">
                <div class="auth-form">
                    <section aria-labelledby="judul-verifikasi">
                        <h1 id="judul-verifikasi">Masukkan kode OTP</h1>
                        <p>Kami mengirim kode 6 digit ke <strong>{{ $email }}</strong>; masukkan kode tersebut lalu buat kata sandi baru.</p>

                        <div class="kotak-info kotak-otp-info" role="note">
                            <x-publik.ikon nama="jam" :ukuran="17" />
                            <span>Kode berlaku <strong>{{ $berlakuMenit }} menit</strong>. Jangan bagikan kode OTP kepada siapa pun, termasuk petugas desa.</span>
                        </div>

                        @if (session('status'))
                            <div class="kotak-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="17" /> {{ session('status') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="kotak-bahaya" role="alert">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('lupa-kata-sandi.verifikasi.simpan') }}" novalidate>
                            @csrf
                            <div class="bidang">
                                <label for="kode">Kode OTP (6 digit)</label>
                                <input id="kode" name="kode" type="text" class="kendali kendali-otp" value="{{ old('kode') }}" placeholder="000000" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" data-kode-otp aria-describedby="bantu-kode" aria-invalid="{{ $errors->has('kode') ? 'true' : 'false' }}" required>
                                <p class="petunjuk" id="bantu-kode">Ketik 6 digit angka dari email. Kode hanya dapat dipakai satu kali.</p>
                                @error('kode')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang">
                                <label for="password">Kata Sandi Baru</label>
                                <div class="input-sandi">
                                    <input id="password" name="password" type="password" class="kendali" placeholder="Minimal 8 karakter" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                                    <x-publik.tombol-sandi target="password" label="kata sandi baru" />
                                </div>
                                @error('password')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang">
                                <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                                <div class="input-sandi">
                                    <input id="password_confirmation" name="password_confirmation" type="password" class="kendali" placeholder="Ulangi kata sandi baru" autocomplete="new-password" required>
                                    <x-publik.tombol-sandi target="password_confirmation" label="konfirmasi kata sandi baru" />
                                </div>
                            </div>

                            <button type="submit" class="tombol tombol-utama tombol-blok">Simpan Kata Sandi Baru <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                        </form>

                        <div class="aksi-otp">
                            <form method="POST" action="{{ route('lupa-kata-sandi.kirim-ulang') }}">
                                @csrf
                                <button type="submit" class="tombol tombol-garis tombol-blok">Kirim Ulang Kode OTP</button>
                            </form>
                            <a class="auth-lupa" href="{{ route('lupa-kata-sandi', ['ganti' => 1]) }}">Gunakan alamat email lain</a>
                        </div>

                        <p class="auth-kaki"><a href="{{ route('login') }}"><x-publik.ikon nama="panah-kiri" :ukuran="14" /> Kembali ke halaman masuk</a></p>
                        <p class="petunjuk">Tidak menerima email? Periksa folder spam, tunggu 60 detik untuk mengirim ulang, atau hubungi petugas{{ $situs->telepon ? ' di '.$situs->telepon : '' }}.</p>
                    </section>
                </div>

                <aside class="auth-samping">
                    <h2>{{ $situs->nama_situs ?: 'Portal Desa Bojong' }}</h2>
                    <p>{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</p>
                </aside>
            </div>
        </div>
    </div>
</x-publik.kerangka>
