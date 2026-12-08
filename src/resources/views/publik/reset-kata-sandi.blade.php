@php
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
@endphp

<x-publik.kerangka judul="Atur Ulang Kata Sandi" judul-halaman="Atur Ulang Kata Sandi" deskripsi-halaman="Buat kata sandi baru untuk akun portal warga Desa Bojong." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid">
                <aside class="auth-samping">
                    <p class="eyebrow">Keamanan akun</p>
                    <h2>Buat kata sandi yang kuat dan mudah Anda ingat.</h2>
                    <p>Gunakan sedikitnya 8 karakter. Hindari tanggal lahir atau angka berurutan yang mudah ditebak orang lain.</p>

                    <ul class="auth-poin">
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Gunakan kombinasi huruf dan angka.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Jangan bagikan kata sandi kepada siapa pun.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Keluar dari perangkat publik setelah selesai.</li>
                    </ul>

                    @if ($situs->alamat_kantor)
                        <p class="auth-alamat"><x-publik.ikon nama="lokasi" :ukuran="15" /> {{ $situs->alamat_kantor }}@if ($situs->kode_pos) · Kode Pos {{ $situs->kode_pos }}@endif</p>
                    @endif
                </aside>

                <section class="auth-form" aria-labelledby="judul-reset">
                    <p class="eyebrow">Pemulihan akun</p>
                    <h1 id="judul-reset">Atur ulang kata sandi</h1>
                    <p>Masukkan kata sandi baru untuk akun <strong>{{ $email }}</strong>.</p>

                    @if ($errors->any())
                        <div class="kotak-bahaya" role="alert">
                            <ul>
                                @foreach ($errors->all() as $pesan)
                                    <li>{{ $pesan }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reset-kata-sandi.simpan') }}" novalidate>
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ old('email', $email) }}">

                        <div class="bidang">
                            <label for="password">Kata Sandi Baru</label>
                            <div class="input-sandi">
                                <input id="password" name="password" type="password" class="kendali" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                <button type="button" class="tombol-sandi" data-lihat-sandi="password" aria-label="Tampilkan kata sandi">Lihat</button>
                            </div>
                            @error('password')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <div class="bidang">
                            <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                            <div class="input-sandi">
                                <input id="password_confirmation" name="password_confirmation" type="password" class="kendali" placeholder="Ulangi kata sandi baru" autocomplete="new-password" required>
                                <button type="button" class="tombol-sandi" data-lihat-sandi="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">Lihat</button>
                            </div>
                        </div>

                        <button type="submit" class="tombol tombol-utama tombol-blok">Simpan Kata Sandi <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <p class="auth-kaki"><a href="{{ route('login') }}"><x-publik.ikon nama="panah-kiri" :ukuran="14" /> Kembali ke halaman masuk</a></p>
                </section>
            </div>
        </div>
    </div>
</x-publik.kerangka>
