<x-publik.kerangka judul="Lupa Kata Sandi" judul-halaman="Lupa Kata Sandi" deskripsi-halaman="Minta kode OTP pemulihan akun portal warga Desa Bojong melalui email terdaftar." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-masuk">
                <div class="auth-form">
                    <section aria-labelledby="judul-lupa">
                        <h1 id="judul-lupa">Lupa kata sandi?</h1>
                        <p>Masukkan email akun Anda untuk menerima kode OTP 6 digit pembuatan kata sandi baru.</p>

                        @if (session('status'))
                            <div class="kotak-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="17" /> {{ session('status') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="kotak-bahaya" role="alert">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('lupa-kata-sandi.kirim') }}" novalidate>
                            @csrf
                            <div class="bidang">
                                <label for="email">Alamat Email</label>
                                <input id="email" name="email" type="email" class="kendali" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required>
                                <p class="petunjuk">Gunakan email yang terdaftar di akun portal.</p>
                                @error('email')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit" class="tombol tombol-utama tombol-blok">Kirim Kode OTP <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                        </form>

                        <p class="auth-kaki"><a href="{{ route('login') }}"><x-publik.ikon nama="panah-kiri" :ukuran="14" /> Kembali ke halaman masuk</a></p>
                        <div class="kotak-info">
                            Kode OTP berlaku {{ \App\Services\PemulihanAkunService::BERLAKU_MENIT }} menit dan hanya dapat dipakai satu kali. Bila email belum masuk, periksa folder spam atau hubungi petugas di {{ $situs->telepon ?: 'Balai Desa' }}.
                        </div>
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
