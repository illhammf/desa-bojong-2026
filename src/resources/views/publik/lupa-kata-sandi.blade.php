@php
    $namaInstansi = $situs->nama_instansi ?: 'Pemerintah Desa Bojong';
@endphp

<x-publik.kerangka judul="Lupa Kata Sandi" judul-halaman="Lupa Kata Sandi" deskripsi-halaman="Minta tautan pengaturan ulang kata sandi akun portal warga Desa Bojong." :bantuan-melayang="false">
    <div class="halaman-auth">
        <div class="wadah">
            <div class="auth-grid">
                <aside class="auth-samping">
                    <p class="eyebrow">Pemulihan akun</p>
                    <h2>{{ $situs->tagline ?: 'Layanan mandiri warga desa' }}</h2>
                    <p>Lupa kata sandi bukan masalah. Masukkan email akun Anda, lalu ikuti tautan aman yang kami kirim untuk membuat kata sandi baru.</p>

                    <ul class="auth-poin">
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Tautan hanya berlaku 60 menit.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Kata sandi lama tidak dapat dipakai lagi setelah diubah.</li>
                        <li><x-publik.ikon nama="cek-lingkaran" :ukuran="16" /> Hubungi petugas bila email akun sudah tidak aktif.</li>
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

                <section class="auth-form" aria-labelledby="judul-lupa">
                    <p class="eyebrow">Akun warga</p>
                    <h1 id="judul-lupa">Lupa kata sandi?</h1>
                    <p>Masukkan alamat email yang terdaftar. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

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
                            @error('email')<p class="galat" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="tombol tombol-utama tombol-blok">Kirim Tautan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></button>
                    </form>

                    <p class="auth-kaki"><a href="{{ route('login') }}"><x-publik.ikon nama="panah-kiri" :ukuran="14" /> Kembali ke halaman masuk</a></p>
                    <div class="kotak-info">
                        Pengiriman email mengikuti pengaturan server desa. Bila tautan belum masuk, periksa folder spam atau hubungi petugas di {{ $situs->telepon ?: 'Balai Desa' }}.
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-publik.kerangka>
