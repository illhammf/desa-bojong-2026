@php
    $namaInstansi = $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong';
    $alamat = trim(($tampilan->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang') . ' ' . ($tampilan->kode_pos ?: ''));
    $tautanPeta = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);
    $sematkanPeta = 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&output=embed';
    $nomorWa = preg_replace('/\D/', '', (string) $tampilan->whatsapp);
    if (str_starts_with($nomorWa, '0')) {
        $nomorWa = '62' . substr($nomorWa, 1);
    } elseif ($nomorWa !== '' && ! str_starts_with($nomorWa, '62')) {
        $nomorWa = '62' . $nomorWa;
    }
    $langkahProfil = $tampilan->langkah_alur ?: [
        ['judul' => 'Pilih Jenis Layanan', 'deskripsi' => 'Temukan layanan administrasi yang sesuai kebutuhan Anda.'],
        ['judul' => 'Isi Formulir & Syarat', 'deskripsi' => 'Lengkapi isian dan unggah dokumen yang diperlukan.'],
        ['judul' => 'Verifikasi Petugas', 'deskripsi' => 'Petugas memeriksa data dan dokumen permohonan.'],
        ['judul' => 'Pantau & Ambil Fisik', 'deskripsi' => 'Pantau status, lalu ambil surat di Balai Desa saat siap.'],
    ];
@endphp

<x-publik.kerangka judul="Profil Desa" judul-halaman="Profil {{ $namaInstansi }}" deskripsi-halaman="Kenali portal pelayanan, alamat kantor, jam layanan, dan kontak {{ $namaInstansi }}." halaman-aktif="profil">
    <div class="halaman-profil">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Profil Desa</span>
            </nav>

            <section class="hero-profil akan-muncul" aria-labelledby="judul-profil">
                <div>
                    <p class="eyebrow">Profil instansi dan pelayanan</p>
                    <h1 id="judul-profil">{{ $namaInstansi }}</h1>
                    <p class="hero-profil-deskripsi">{{ $tampilan->tagline ?: 'Portal informasi dan pelayanan administrasi warga Desa Bojong.' }} Kami menghadirkan informasi persyaratan, pengajuan daring, dan pemantauan status dalam satu tempat.</p>
                    <div class="hero-profil-aksi">
                        <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Lihat layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                        <a class="tombol tombol-garis" href="#kontak-desa">Informasi kantor</a>
                    </div>
                </div>
                <div class="hero-profil-visual">
                    @if ($tampilan->fotoUrl())
                        <img src="{{ $tampilan->fotoUrl() }}" alt="Kantor {{ $namaInstansi }}">
                    @else
                        <x-publik.ilustrasi-balai />
                    @endif
                </div>
            </section>

            <dl class="profil-statistik akan-muncul" aria-label="Ringkasan profil layanan">
                <div><dt>{{ $jumlahLayanan }}</dt><dd>layanan administrasi aktif</dd></div>
                <div><dt>{{ count($tampilan->jam()) }}</dt><dd>jadwal layanan tercatat</dd></div>
                <div><dt>4</dt><dd>tahap pengajuan yang jelas</dd></div>
            </dl>

            <section class="bagian-profil" aria-labelledby="judul-tentang">
                <div class="grid-profil-dua">
                    <div class="panel-profil akan-muncul">
                        <p class="eyebrow">Tentang pelayanan</p>
                        <h2 id="judul-tentang">Informasi yang membantu warga mengambil langkah berikutnya.</h2>
                        <p>{{ $tampilan->isi_informasi ?: 'Portal ini menyediakan informasi layanan administrasi dan membantu warga mengajukan serta memantau permohonan. Untuk informasi yang belum tersedia, silakan hubungi atau kunjungi kantor desa.' }}</p>
                        <p>Seluruh layanan administrasi desa tidak dipungut biaya. Surat resmi diberikan dalam bentuk fisik dengan tanda tangan basah dan stempel desa.</p>
                    </div>
                    <div class="maklumat-layanan akan-muncul" id="maklumat">
                        <p class="eyebrow">Maklumat pelayanan</p>
                        <h2>Pelayanan yang jelas, tertib, dan bebas biaya.</h2>
                        <p>Kami berkomitmen memberikan pelayanan administrasi yang transparan, ramah, dan sesuai ketentuan. Warga dapat memantau status permohonan secara daring sebelum datang untuk pengambilan.</p>
                        <ul class="daftar-maklumat">
                            <li><x-publik.ikon nama="cek" :ukuran="15" /> Persyaratan diumumkan sebelum pengajuan.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="15" /> Tidak ada pungutan biaya untuk surat desa.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="15" /> Data warga hanya diakses oleh pemohon dan petugas.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="15" /> Surat fisik diambil langsung di Balai Desa.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="bagian-profil" id="alur-layanan" aria-labelledby="judul-alur-profil">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">Cara menggunakan portal</p>
                    <h2 id="judul-alur-profil">Pelayanan dalam satu alur</h2>
                    <p>Persyaratan tersedia sebelum warga memulai permohonan, sehingga setiap langkah dapat disiapkan dengan tenang.</p>
                </div>
                <ol class="alur-layanan">
                    @foreach ($langkahProfil as $indeks => $langkah)
                        <li class="langkah-layanan akan-muncul">
                            <span class="langkah-nomor">TAHAP {{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="langkah-ikon"><x-publik.ikon :nama="['layanan', 'dokumen', 'perisai', 'kotak'][$indeks] ?? 'dokumen'" :ukuran="20" /></span>
                            <h3>{{ $langkah['judul'] ?? 'Langkah layanan' }}</h3>
                            <p>{{ $langkah['deskripsi'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="bagian-profil" id="jam-layanan" aria-labelledby="judul-jam-profil">
                <div class="grid-profil-dua">
                    <div class="panel-profil akan-muncul">
                        <p class="eyebrow">Waktu pelayanan</p>
                        <h2 id="judul-jam-profil">Jam layanan kantor desa</h2>
                        <p>Pengajuan daring dapat dilakukan kapan saja. Layanan tatap muka dan pengambilan surat mengikuti jadwal berikut.</p>
                        <dl class="jam-layanan">
                            @forelse ($tampilan->jam() as [$hari, $waktu])
                                <div><dt>{{ $hari }}</dt><dd>{{ $waktu ?: 'Tutup' }}</dd></div>
                            @empty
                                <div><dt>Jam layanan</dt><dd>Hubungi kantor desa</dd></div>
                            @endforelse
                        </dl>
                    </div>

                    <div class="panel-profil akan-muncul" id="bantuan">
                        <p class="eyebrow">Pusat bantuan</p>
                        <h2>Hubungi atau datangi kami</h2>
                        <p>Petugas siap membantu pendaftaran akun, pengecekan persyaratan, dan pengambilan surat.</p>
                        <div class="daftar-kontak daftar-kontak-terang">
                            @if ($tampilan->telepon)
                                <a class="kontak-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $tampilan->telepon) }}">
                                    <x-publik.ikon nama="telepon" :ukuran="17" />
                                    <span><small>Telepon</small><strong>{{ $tampilan->telepon }}</strong></span>
                                </a>
                            @endif
                            @if ($tampilan->whatsapp)
                                <a class="kontak-item" href="https://wa.me/{{ $nomorWa }}" target="_blank" rel="noopener">
                                    <x-publik.ikon nama="whatsapp" :ukuran="17" />
                                    <span><small>WhatsApp</small><strong>{{ $tampilan->whatsapp }}</strong></span>
                                </a>
                            @endif
                            @if ($tampilan->email)
                                <a class="kontak-item" href="mailto:{{ $tampilan->email }}">
                                    <x-publik.ikon nama="surat" :ukuran="17" />
                                    <span><small>Email</small><strong>{{ $tampilan->email }}</strong></span>
                                </a>
                            @endif
                        </div>
                        <p class="catatan-kontak">Belum memiliki akun? Datang ke loket pelayanan dengan membawa KTP dan KK untuk pendampingan pendaftaran.</p>
                    </div>
                </div>
            </section>

            <section class="bagian-profil" id="lokasi" aria-labelledby="judul-lokasi">
                <div class="panel-profil panel-profil-peta akan-muncul">
                    <div class="panel-profil-peta-isi">
                        <p class="eyebrow">Lokasi kantor</p>
                        <h2 id="judul-lokasi">Balai Desa Bojong</h2>
                        <p>{{ $tampilan->alamat_kantor ?: 'Kecamatan Cikupa, Kabupaten Tangerang, Banten.' }}@if ($tampilan->kode_pos) Kode pos {{ $tampilan->kode_pos }}.@endif</p>
                    </div>
                    <div class="peta-bingkai">
                        <iframe src="{{ $sematkanPeta }}" title="Peta lokasi Balai Desa Bojong" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="panel-peta-kaki">
                        <span><x-publik.ikon nama="jam" :ukuran="14" /> {{ $tampilan->ringkasJam() ?: 'Jam layanan belum diisi' }}</span>
                        <a href="{{ $tautanPeta }}" target="_blank" rel="noopener">Buka di Google Maps <x-publik.ikon nama="eksternal" :ukuran="14" /></a>
                    </div>
                </div>
            </section>

            <section class="bagian-profil" id="kontak-desa" aria-labelledby="judul-faq">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">Pertanyaan umum</p>
                    <h2 id="judul-faq">Hal yang sering ditanyakan warga</h2>
                </div>
                <div class="faq akan-muncul">
                    <details>
                        <summary>Apakah pengajuan surat dikenakan biaya? <x-publik.ikon nama="tambah" :ukuran="16" /></summary>
                        <p>Tidak. Seluruh layanan administrasi Desa Bojong bebas biaya. Jika ada pihak yang meminta pungutan, laporkan kepada petugas balai desa.</p>
                    </details>
                    <details>
                        <summary>Apakah surat bisa diunduh dari portal? <x-publik.ikon nama="tambah" :ukuran="16" /></summary>
                        <p>Belum. Surat resmi diberikan dalam bentuk fisik dengan tanda tangan basah dan stempel desa. Portal digunakan untuk pengajuan dan pemantauan status.</p>
                    </details>
                    <details>
                        <summary>Bagaimana jika dokumen saya kurang jelas? <x-publik.ikon nama="tambah" :ukuran="16" /></summary>
                        <p>Petugas dapat mengubah status menjadi perlu perbaikan. Anda akan melihat catatan petugas dan dapat mengunggah ulang dokumen melalui halaman status permohonan.</p>
                    </details>
                    <details>
                        <summary>Apakah data saya aman? <x-publik.ikon nama="tambah" :ukuran="16" /></summary>
                        <p>Data hanya dapat diakses oleh pemohon dan petugas yang menangani permohonan. Jangan membagikan kata sandi akun kepada siapa pun.</p>
                    </details>
                </div>
            </section>

            <div class="panel-ajakan akan-muncul">
                <div>
                    <p class="eyebrow">Butuh layanan administrasi?</p>
                    <h2>Mulai dari memilih layanan yang sesuai.</h2>
                    <p>Persyaratan setiap layanan sudah tersedia sebelum formulir dibuka.</p>
                </div>
                <div class="panel-ajakan-aksi">
                    <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Buka Katalog Layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <a class="tombol tombol-garis" href="{{ route('status') }}">Cek status permohonan</a>
                </div>
            </div>
        </div>
    </div>
</x-publik.kerangka>
