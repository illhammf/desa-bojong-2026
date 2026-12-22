@php
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
@endphp

<x-publik.kerangka judul="Masuk" judul-halaman="Masuk ke Portal Warga" deskripsi-halaman="Masuk ke akun warga untuk mengajukan dan memantau layanan administrasi Desa Bojong." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-masuk">
                <div class="auth-form">
                    <p class="eyebrow">Portal layanan mandiri</p>
                    <h1>{{ $situs->nama_situs ?: 'Masuk ke Portal Warga' }}</h1>
                    <p>Masukkan email dan kata sandi akun warga Anda untuk melanjutkan.</p>

                    <div class="peringatan-keamanan-auth" role="note">
                        <span class="peringatan-keamanan-auth-ikon" aria-hidden="true">
                            <x-publik.ikon nama="perisai" :ukuran="18" />
                        </span>
                        <div>
                            <strong>Peringatan keamanan dan privasi</strong>
                            <p>Area ini dan seluruh aktivitas di dalamnya dipantau administrator demi keamanan layanan. Data pribadi Anda bersifat privat; jangan bagikan kata sandi kepada siapa pun.</p>
                        </div>
                    </div>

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

                        <button type="submit" class="tombol tombol-utama tombol-blok">Masuk ke Sistem <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <div class="auth-pemisah"><span>atau masuk dengan</span></div>
                    <a class="tombol tombol-garis tombol-blok auth-google" href="{{ route('google.redirect') }}">
                        <x-publik.ikon-google :ukuran="19" />
                        Lanjutkan dengan Google
                    </a>
                    @if (session('google_belum_dikonfigurasi'))
                        <p class="petunjuk auth-catatan-google">Login Google belum diaktifkan oleh pengelola desa.</p>
                    @endif

                    <p class="auth-kaki">Belum memiliki akun warga? <a href="{{ route('daftar') }}">Daftar Akun Baru</a></p>

                    <div class="kotak-info">
                        Warga yang belum memiliki akun dapat mendaftar dengan NIK yang terdaftar pada Kartu Keluarga Desa Bojong, atau meminta bantuan pendaftaran langsung di Loket Pelayanan Balai Desa Bojong.
                    </div>
                </div>

                <aside class="auth-samping">
                    <p class="eyebrow">Pusat pelayanan publik</p>
                    <h2>{{ $situs->tagline ?: 'Layanan mandiri warga desa' }}</h2>
                    <p>Ajukan surat administrasi, pantau prosesnya, dan siapkan pengambilan di Balai Desa dalam satu akun warga.</p>

                    <ul class="auth-poin">
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Persyaratan jelas sebelum mengajukan.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Status permohonan dapat dipantau daring.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Data hanya diakses pemohon dan petugas.</li>
                    </ul>

                    @if (count($situs->jam()) > 0)
                        <div class="auth-jadwal">
                            <strong>Jadwal Operasional Loket</strong>
                            <dl>
                                @foreach ($situs->jam() as [$hari, $waktu])
                                    <div><dt>{{ $hari }}</dt><dd>{{ $waktu }}</dd></div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    @if ($situs->alamat_kantor)
                        <p class="auth-alamat"><x-publik.ikon nama="lokasi" :ukuran="15" /> {{ $situs->alamat_kantor }}@if ($situs->kode_pos) · Kode Pos {{ $situs->kode_pos }}@endif</p>
                    @endif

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
