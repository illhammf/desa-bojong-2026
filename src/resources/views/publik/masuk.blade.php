<x-publik.kerangka judul="Masuk" judul-halaman="Masuk" deskripsi-halaman="Masuk ke akun warga untuk mengajukan dan memantau layanan administrasi Desa Bojong." :bantuan-melayang="false">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/masuk.css') }}?v={{ filemtime(public_path('css/masuk.css')) }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/masuk.js') }}?v={{ filemtime(public_path('js/masuk.js')) }}" defer></script>
    @endpush

    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-masuk">
                <div class="auth-form">
                    <h1>Masuk</h1>
                    <p>Masuk dengan email dan kata sandi akun warga Desa Bojong.</p>

                    @if (session('status'))
                        <div class="kotak-sukses" role="status"><x-publik.ikon nama="cek-lingkaran" :ukuran="17" /> {{ session('status') }}</div>
                    @endif

                    @if ($errors->has('google'))
                        <div class="kotak-bahaya" role="alert">{{ $errors->first('google') }}</div>
                    @elseif ($errors->any())
                        <div class="kotak-bahaya" role="alert">Periksa kembali email dan kata sandi Anda.</div>
                    @endif

                    <form method="POST" action="{{ route('masuk.proses') }}" novalidate>
                        @csrf
                        <div class="bidang">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" class="kendali" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required>
                            @error('email')
                                <p class="galat" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bidang">
                            <label for="password">Kata Sandi</label>
                            <div class="input-sandi">
                                <input id="password" name="password" type="password" class="kendali" placeholder="Kata sandi Anda" autocomplete="current-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                                <x-publik.tombol-sandi target="password" label="kata sandi" />
                            </div>
                            @error('password')
                                <p class="galat" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="auth-baris-opsi">
                            <label class="cek">
                                <input type="checkbox" name="ingat" value="1" @checked(old('ingat'))>
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                            <a class="auth-lupa" href="{{ route('lupa-kata-sandi') }}">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="tombol tombol-utama tombol-blok" data-tombol-masuk><span data-teks-masuk>Masuk Warga</span> <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <div class="peringatan-keamanan-auth" role="note">
                        <span class="peringatan-keamanan-auth-ikon" aria-hidden="true">
                            <x-publik.ikon nama="perisai" :ukuran="18" />
                        </span>
                        <div>
                            <strong>Peringatan keamanan dan privasi</strong>
                            <p>Area ini dan seluruh aktivitas di dalamnya dipantau administrator demi keamanan layanan. Data pribadi Anda bersifat privat; jangan bagikan kata sandi kepada siapa pun.</p>
                        </div>
                    </div>

                    <p class="auth-kaki">Belum punya akun? <a href="{{ route('daftar') }}">Daftar Akun</a></p>
                </div>

                <aside class="auth-samping panel-surat">
                    <h2>{{ $situs->nama_situs ?: 'Portal Desa Bojong' }}</h2>
                    <p>{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</p>
                    <x-surat-masuk :situs="$situs" id-email="email" id-sandi="password" :langsung="$errors->any()" />
                </aside>
            </div>
        </div>
    </div>
</x-publik.kerangka>
