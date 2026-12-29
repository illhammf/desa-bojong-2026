@php
    $googleAktif = is_array($google ?? null) && filled($google['email'] ?? null);
@endphp

<x-publik.kerangka judul="Daftar Akun Masyarakat" judul-halaman="Daftar Akun Masyarakat" deskripsi-halaman="Buat akun warga untuk mengajukan layanan administrasi Desa Bojong secara mandiri." :bantuan-melayang="false">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/daftar.css') }}?v={{ filemtime(public_path('css/daftar.css')) }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/daftar.js') }}?v={{ filemtime(public_path('js/daftar.js')) }}" defer></script>
    @endpush

    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid auth-grid-daftar">
                <section class="auth-form" aria-labelledby="judul-daftar">
                    <h1 id="judul-daftar">{{ $googleAktif ? 'Lengkapi Pendaftaran Google' : 'Daftar Akun Masyarakat' }}</h1>
                    <p>{{ $googleAktif ? 'Email dan nama diambil dari akun Google Anda; lengkapi NIK, alamat, dan nomor HP sesuai KTP/KK.' : 'Siapkan KTP atau KK Anda. Cukup daftar sekali untuk semua surat desa.' }}</p>

                    @if ($googleAktif)
                        <div class="kotak-info kotak-google">
                            <x-publik.ikon-google :ukuran="18" />
                            <span>Terhubung dengan Google sebagai <strong>{{ $google['email'] }}</strong>. Anda tidak perlu membuat kata sandi untuk akun ini.</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="kotak-bahaya" role="alert">Periksa kembali isian Anda. Ada {{ $errors->count() }} isian yang perlu diperbaiki.</div>
                    @endif

                    {{-- Tiga tahap ini baru dipisah oleh js/daftar.js. Tanpa JavaScript semua isian tampil sekaligus. --}}
                    <form method="POST" action="{{ route('daftar.proses') }}" novalidate data-form-daftar>
                        @csrf

                        <ol class="penanda-tahap" data-penanda-tahap aria-label="Tahap pendaftaran" hidden>
                            @foreach (['Data diri', 'Kontak', $googleAktif ? 'Pernyataan' : 'Kata sandi'] as $namaTahap)
                                <li><button type="button" data-ke-tahap="{{ $loop->index }}"><span class="penanda-angka" aria-hidden="true"><b>{{ $loop->iteration }}</b><x-publik.ikon nama="cek" :ukuran="15" /></span> {{ $namaTahap }}</button></li>
                            @endforeach
                        </ol>

                        <fieldset class="tahap-daftar" data-tahap>
                            <legend tabindex="-1">Data diri sesuai KTP</legend>

                            <div class="bidang">
                                <label for="nama">Nama Lengkap <span class="wajib">*</span></label>
                                <input id="nama" name="nama" type="text" class="kendali" value="{{ old('nama', $google['nama'] ?? '') }}" placeholder="Contoh: Suhendra Bin Sulaiman" autocomplete="name" aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" required>
                                @error('nama')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang">
                                <div class="label-baris">
                                    <label for="nik">NIK sesuai KTP <span class="wajib">*</span></label>
                                    <span class="hitung" data-nik-hitung>0 / 16 Digit</span>
                                </div>
                                <input id="nik" name="nik" type="text" class="kendali kendali-nik" value="{{ old('nik') }}" placeholder="3603xxxxxxxxxxxx" inputmode="numeric" autocomplete="off" data-nik aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}" aria-describedby="petunjuk-nik" required>
                                <p class="petunjuk" id="petunjuk-nik">16 angka di bagian atas KTP atau di KK. Kabupaten Tangerang berawalan 3603.</p>
                                @error('nik')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang">
                                <label for="alamat">Alamat Lengkap <span class="wajib">*</span></label>
                                <textarea id="alamat" name="alamat" rows="3" class="kendali" placeholder="Contoh: Kp. Bojong Jaya, RT 003/RW 002, Desa Bojong" autocomplete="street-address" aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}" aria-describedby="petunjuk-alamat" required>{{ old('alamat') }}</textarea>
                                <p class="petunjuk" id="petunjuk-alamat">Tulis juga RT dan RW.</p>
                                @error('alamat')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </fieldset>

                        <fieldset class="tahap-daftar" data-tahap>
                            <legend tabindex="-1">Kontak yang bisa dihubungi</legend>

                            <div class="bidang">
                                <label for="no_hp">Nomor WhatsApp / HP Aktif <span class="wajib">*</span></label>
                                <input id="no_hp" name="no_hp" type="tel" class="kendali" value="{{ old('no_hp') }}" placeholder="0812-xxxx-xxxx" inputmode="tel" autocomplete="tel" aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}" aria-describedby="petunjuk-hp" required>
                                <p class="petunjuk" id="petunjuk-hp">Dipakai petugas bila perlu menghubungi Anda.</p>
                                @error('no_hp')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <div class="bidang">
                                <label for="email">Alamat Email Aktif <span class="wajib">*</span></label>
                                <input id="email" name="email" type="email" class="kendali" value="{{ old('email', $google['email'] ?? '') }}" placeholder="nama@email.com" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="petunjuk-email" @readonly($googleAktif) required>
                                <p class="petunjuk" id="petunjuk-email">{{ $googleAktif ? 'Email mengikuti akun Google yang terhubung.' : 'Dipakai untuk masuk ke akun Anda.' }}</p>
                                @error('email')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </fieldset>

                        <fieldset class="tahap-daftar" data-tahap>
                            <legend tabindex="-1">{{ $googleAktif ? 'Pernyataan kebenaran data' : 'Kata sandi untuk masuk' }}</legend>

                            @if (! $googleAktif)
                                <div class="bidang">
                                    <label for="password">Kata Sandi <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="password" name="password" type="password" class="kendali" placeholder="Minimal 8 karakter" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                                        <x-publik.tombol-sandi target="password" label="kata sandi" />
                                    </div>
                                    <div class="kekuatan-sandi" data-kekuatan-sandi>
                                        <div class="kekuatan-sandi-jalur" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                                        <p>Kekuatan: <span data-kekuatan-label aria-live="polite">Ketik kata sandi</span></p>
                                    </div>
                                    @error('password')<p class="galat" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="bidang">
                                    <label for="password_confirmation">Ketik Ulang Kata Sandi <span class="wajib">*</span></label>
                                    <div class="input-sandi">
                                        <input id="password_confirmation" name="password_confirmation" type="password" class="kendali" placeholder="Sama seperti di atas" autocomplete="new-password" aria-invalid="false" required>
                                        <x-publik.tombol-sandi target="password_confirmation" label="konfirmasi kata sandi" />
                                    </div>
                                </div>
                            @else
                                <p class="petunjuk auth-catatan-google">Dengan mendaftar, akun ini terhubung ke Google. Anda tetap dapat membuat kata sandi nanti melalui menu Lupa Kata Sandi bila ingin masuk tanpa Google.</p>
                            @endif

                            <div class="bidang kotak-pernyataan">
                                <label class="cek">
                                    <input id="pernyataan" type="checkbox" name="pernyataan" value="1" @checked(old('pernyataan')) aria-invalid="{{ $errors->has('pernyataan') ? 'true' : 'false' }}" required>
                                    <span>Saya menyatakan data di atas benar milik saya dan bersedia bertanggung jawab. Surat resmi diambil di Balai Desa dengan cap dan tanda tangan basah.</span>
                                </label>
                                @error('pernyataan')<p class="galat" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </fieldset>

                        <div class="aksi-tahap">
                            <button type="button" class="tombol tombol-garis" data-tahap-kembali hidden><x-publik.ikon nama="panah-kiri" :ukuran="16" /> Kembali</button>
                            <button type="button" class="tombol tombol-utama" data-tahap-lanjut hidden>Lanjut <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                            <button type="submit" class="tombol tombol-utama" data-tombol-daftar><span data-teks-daftar>{{ $googleAktif ? 'Selesaikan Pendaftaran' : 'Daftar Akun' }}</span> <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                        </div>
                    </form>

                    <p class="auth-kaki">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
                </section>

                <aside class="auth-samping panel-kartu">
                    <div class="kartu-akun" data-kartu-akun aria-hidden="true">
                        <svg class="kartu-tali" viewBox="0 0 120 96">
                            <path class="kartu-tali-belakang" d="M88 0h20L68 76H54Z"/>
                            <path class="kartu-tali-depan" d="M12 0h20l34 76H52Z"/>
                            <path class="kartu-pengait" d="M52 74h16v9a8 8 0 0 1-16 0Z"/>
                        </svg>
                        <div class="kartu-lembar">
                            <div class="kartu-kop">
                                <img src="{{ $situs->logoUrl() ?: asset('img/lambang-desa.svg') }}" alt="" width="34" height="34">
                                <span><b>Kartu Akun Warga</b>Portal Desa Bojong</span>
                            </div>
                            <div class="kartu-isi">
                                <div class="kartu-inisial"><span data-kartu-inisial></span><x-publik.ikon nama="pengguna" :ukuran="30" /></div>
                                <div class="kartu-data">
                                    <p class="kartu-nama" data-kartu-nama data-kosong="Nama Anda">Nama Anda</p>
                                    <p class="kartu-nik" data-kartu-nik>@for ($i = 0; $i < 16; $i++)<i></i>@endfor</p>
                                    <p class="kartu-alamat" data-kartu-alamat data-kosong="Alamat sesuai KTP">Alamat sesuai KTP</p>
                                </div>
                            </div>
                            <ul class="kartu-syarat">
                                @foreach (['Data diri', 'Kontak', $googleAktif ? 'Pernyataan' : 'Kata sandi'] as $namaTahap)
                                    <li data-kartu-tahap><x-publik.ikon nama="cek" :ukuran="12" /> {{ $namaTahap }}</li>
                                @endforeach
                            </ul>
                            <div class="kartu-cap"><b>Dikirim</b>{{ now()->translatedFormat('j M Y') }}</div>
                        </div>
                    </div>
                    <div class="panel-kartu-teks">
                        <h2>{{ $situs->nama_situs ?: 'Portal Desa Bojong' }}</h2>
                        <p>{{ $situs->tagline ?: 'Layanan Mandiri Warga Desa' }}</p>
                    </div>
                </aside>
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
