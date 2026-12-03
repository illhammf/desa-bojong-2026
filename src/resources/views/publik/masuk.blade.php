<x-publik.kerangka judul="Masuk">
    <section class="kartu kartu-dua" aria-labelledby="judul-masuk">
        <aside class="panel-samping">
            <div class="foto">
                @if ($situs->fotoUrl())
                    <img src="{{ $situs->fotoUrl() }}" alt="Kantor {{ $situs->nama_instansi }}">
                @endif
                <span class="lencana">Pusat Pelayanan Publik</span>
            </div>
            <div class="panel-isi">
                <h2>{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</h2>
                <p>Layanan mandiri warga desa yang transparan, mudah, dan terpercaya. Memudahkan pengurusan surat pengantar dan administrasi desa dari rumah.</p>

                @if (count($situs->jam()) > 0)
                    <div class="kotak jadwal">
                        <strong>Jadwal Operasional Loket</strong>
                        <dl>
                            @foreach ($situs->jam() as [$hari, $waktu])
                                <div><dt>{{ $hari }}</dt><dd>{{ $waktu }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                @if ($situs->kontak() !== '')
                    <p class="bantuan">Bantuan Teknis: {{ $situs->kontak() }}</p>
                @endif
            </div>
        </aside>

        <div class="panel-form">
            <p class="label-kecil">Portal Layanan Mandiri</p>
            <h1 id="judul-masuk">{{ $situs->nama_situs }}</h1>
            <p class="deskripsi">Silakan masukkan email yang terdaftar untuk mengakses permohonan layanan administrasi desa Anda.</p>

            @if (session('status'))
                <div class="alert alert-info" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('masuk.proses') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" autofocus required>
                    @error('email')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-sandi">
                        <input id="password" name="password" type="password" class="input" placeholder="Masukkan kata sandi Anda" autocomplete="current-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                        <button type="button" class="lihat" data-lihat-sandi="password" aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                    @error('password')
                        <p class="galat" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="cek">
                    <input type="checkbox" name="ingat" value="1" @checked(old('ingat'))>
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="btn btn-utama">Masuk ke Sistem</button>
            </form>

            <p class="pindah">Belum memiliki akun warga? <a href="{{ route('daftar') }}">Daftar Akun Baru</a></p>

            <div class="kotak info">
                Warga yang belum memiliki akun dapat mendaftar dengan NIK yang terdaftar pada Kartu Keluarga Desa Bojong, atau meminta bantuan pendaftaran langsung di Loket Pelayanan Balai Desa Bojong.
            </div>
        </div>
    </section>
</x-publik.kerangka>
