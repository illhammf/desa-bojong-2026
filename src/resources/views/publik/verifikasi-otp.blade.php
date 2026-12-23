@php
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
@endphp

<x-publik.kerangka judul="Verifikasi Kode OTP" judul-halaman="Verifikasi Kode OTP" deskripsi-halaman="Masukkan kode OTP dari email dan buat kata sandi baru untuk akun portal warga Desa Bojong." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-masuk">
                <div class="auth-form">
                    <section aria-labelledby="judul-verifikasi">
                        <p class="eyebrow">Verifikasi email</p>
                        <h1 id="judul-verifikasi">Masukkan kode OTP</h1>
                        <p>Kami mengirim kode verifikasi 6 digit ke <strong>{{ $email }}</strong>. Masukkan kode tersebut lalu buat kata sandi baru Anda.</p>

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
                        <div class="kotak-info">
                            Tidak menerima email? Periksa folder spam/promosi, tunggu 60 detik untuk mengirim ulang, atau hubungi petugas di {{ $situs->telepon ?: 'Balai Desa' }}.
                        </div>
                    </section>
                </div>

                <aside class="auth-samping">
                    <p class="eyebrow">Keamanan akun</p>
                    <h2>Kode OTP menjaga akun tetap milik Anda.</h2>
                    <p>Kami hanya mengirim kode ke email yang terdaftar. Selesaikan verifikasi untuk mengganti kata sandi dan kembali mengakses layanan desa.</p>

                    <ul class="auth-poin">
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Kode OTP hanya berlaku sekali dan kedaluwarsa dalam {{ $berlakuMenit }} menit.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Kata sandi baru minimal 8 karakter dan tidak dapat ditebak.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Jangan bagikan kode OTP atau kata sandi kepada siapa pun.</li>
                    </ul>

                    @if ($situs->kontak() !== '')
                        <div class="auth-kontak">
                            <p><strong>Bantuan Teknis</strong></p>
                            @if ($situs->telepon)
                                <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $situs->telepon) }}">Telepon: {{ $situs->telepon }}</a></p>
                            @endif
                            @if ($situs->whatsapp)
                                <p><a href="{{ $situs->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp: {{ $situs->whatsapp }}</a></p>
                            @endif
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-publik.kerangka>
