@php
    $namaInstansi = $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong';
    $alamat = trim(($tampilan->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang') . ' ' . ($tampilan->kode_pos ?: ''));
    $tautanPeta = $tampilan->petaUrl();
    $alurTersimpan = is_array($tampilan->langkah_alur) ? $tampilan->langkah_alur : [];
    $langkah = [
        ['judul' => 'Daftar atau Masuk', 'deskripsi' => 'Buat akun warga atau masuk untuk memulai pengajuan secara mandiri.', 'ikon' => 'pengguna'],
        ['judul' => 'Pilih Layanan', 'deskripsi' => $alurTersimpan[0]['deskripsi'] ?? 'Temukan layanan yang sesuai dan periksa persyaratannya.', 'ikon' => 'layanan'],
        ['judul' => 'Verifikasi Petugas', 'deskripsi' => $alurTersimpan[2]['deskripsi'] ?? 'Petugas memeriksa kelengkapan data dan dokumen permohonan Anda.', 'ikon' => 'perisai'],
        ['judul' => 'Pantau dan Ambil', 'deskripsi' => $alurTersimpan[3]['deskripsi'] ?? 'Pantau status, lalu ambil surat fisik di Balai Desa saat siap.', 'ikon' => 'kotak'],
    ];
    $tautanAjukan = auth()->check()
        ? (auth()->user()->hasRole('masyarakat') ? route('layanan.daftar') : route('beranda'))
        : route('login');
@endphp

<x-publik.kerangka judul="Beranda" judul-halaman="Beranda" deskripsi-halaman="Temukan layanan administrasi Desa Bojong, periksa persyaratannya, dan pantau permohonan Anda." halaman-aktif="beranda">
    <h1 class="sr-only">Portal Layanan Administrasi Desa Bojong</h1>

    <section class="hero-beranda" aria-labelledby="judul-hero">
        <div class="wadah hero-beranda-dalam">
            <div class="hero-beranda-teks akan-muncul">
                <p class="eyebrow">Portal resmi {{ $namaInstansi }}</p>
                <h2 class="judul-hero" id="judul-hero">{{ $tampilan->judul_hero ?: 'Pelayanan administrasi desa, lebih dekat dan transparan.' }}</h2>
                <p class="hero-beranda-deskripsi">{{ $tampilan->deskripsi_hero ?: 'Cari tahu persyaratan, ajukan permohonan secara online, dan ikuti perkembangannya sampai surat siap diambil di Balai Desa.' }}</p>

                <form class="cari-utama" method="GET" action="{{ route('layanan.daftar') }}" role="search">
                    <x-publik.ikon nama="cari" :ukuran="20" />
                    <label class="sr-only" for="cari-layanan-beranda">Cari layanan administrasi</label>
                    <input id="cari-layanan-beranda" type="search" name="q" maxlength="100" placeholder="Cari surat domisili, usaha, kelahiran…" autocomplete="off">
                    <button class="tombol tombol-utama" type="submit">Cari layanan</button>
                </form>

                <div class="hero-beranda-aksi">
                    <a class="tombol tombol-emas" href="{{ $tautanAjukan }}">Ajukan Sekarang <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <a class="tombol tombol-garis" href="{{ route('layanan.daftar') }}">Jelajahi Layanan</a>
                </div>

                <dl class="hero-statistik" aria-label="Ringkasan layanan">
                    <div><dt><span data-angka="{{ $jumlahLayanan }}">{{ $jumlahLayanan }}</span></dt><dd>layanan aktif</dd></div>
                    <div><dt>{{ $kategoriLayanan->count() }}</dt><dd>kategori layanan</dd></div>
                    <div><dt>100%</dt><dd>bebas biaya</dd></div>
                </dl>
            </div>

            <div class="hero-beranda-visual akan-muncul" data-paralaks>
                <div class="bingkai-hero">
                    @if ($tampilan->fotoUrl())
                        <img src="{{ $tampilan->fotoUrl() }}" alt="Kantor pelayanan {{ $namaInstansi }}">
                    @else
                        <x-publik.ilustrasi-balai />
                    @endif
                    <div class="kartu-maklumat">
                        <span class="kartu-maklumat-ikon"><x-publik.ikon nama="cek-lingkaran" :ukuran="18" /></span>
                        <div><strong>Layanan bebas biaya</strong><p>Tanpa pungutan untuk seluruh surat administrasi.</p></div>
                    </div>
                    <div class="kartu-jam">
                        <span class="kartu-jam-ikon"><x-publik.ikon nama="jam" :ukuran="18" /></span>
                        <div>
                            <strong class="jam-berjalan" data-jam-waktu>{{ now()->format('H:i') }} WIB</strong>
                            <small data-jam-status>{{ $tampilan->ringkasJam() ? 'Buka pada jam layanan' : 'Jam layanan belum diisi' }}</small>
                        </div>
                    </div>
                </div>
                <p class="hero-cap"><x-publik.ikon nama="lokasi" :ukuran="14" /> {{ $tampilan->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa' }}</p>
            </div>
        </div>
    </section>

    @if ($tampilan->pengumuman)
        <aside class="pita-pengumuman" aria-label="Pengumuman pelayanan">
            <div class="wadah pita-pengumuman-dalam">
                <span class="pita-label"><x-publik.ikon nama="informasi" :ukuran="13" /> Info layanan</span>
                <div class="pita-marquee" aria-hidden="true">
                    <div class="pita-marquee-track">
                        <p>{{ $tampilan->pengumuman }}</p>
                        <p>{{ $tampilan->pengumuman }}</p>
                    </div>
                </div>
                <a href="{{ route('profil') }}#maklumat">Ketentuan layanan <x-publik.ikon nama="panah-kanan" :ukuran="14" /></a>
            </div>
        </aside>
    @endif

    <section class="bagian bagian-kategori" aria-labelledby="judul-kategori">
        <div class="wadah">
            <div class="kepala-bagian">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">Mulai dari kebutuhan Anda</p>
                    <h2 id="judul-kategori">Akses cepat layanan</h2>
                    <p>Pilih kelompok layanan untuk melihat persyaratan dan alur pengajuan yang sesuai.</p>
                </div>
                <a class="tautan-panah" href="{{ route('layanan.daftar') }}">Semua layanan <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </div>

            <div class="grid-kategori">
                @forelse ($kategoriLayanan as $kategori => $jumlah)
                    @php
                        $kunci = mb_strtolower($kategori);
                        $ikon = match (true) {
                            str_contains($kunci, 'penduduk'), str_contains($kunci, 'domisili') => 'penduduk',
                            str_contains($kunci, 'usaha'), str_contains($kunci, 'ekonomi') => 'usaha',
                            str_contains($kunci, 'keluarga'), str_contains($kunci, 'catatan') => 'keluarga',
                            default => 'dokumen',
                        };
                    @endphp
                    <a class="kartu-kategori akan-muncul" style="--jeda: {{ min($loop->index * 60, 240) }}ms" href="{{ route('layanan.daftar', ['kategori' => $kategori]) }}">
                        <span class="kartu-kategori-ikon"><x-publik.ikon :nama="$ikon" :ukuran="21" /></span>
                        <span class="kartu-kategori-teks"><strong>{{ $kategori }}</strong><small>{{ $jumlah }} layanan tersedia</small></span>
                        <x-publik.ikon nama="panah-kanan" :ukuran="17" />
                    </a>
                @empty
                    <a class="kartu-kategori" href="{{ route('layanan.daftar') }}">
                        <span class="kartu-kategori-ikon"><x-publik.ikon nama="dokumen" :ukuran="21" /></span>
                        <span class="kartu-kategori-teks"><strong>Layanan administrasi</strong><small>Buka katalog layanan</small></span>
                        <x-publik.ikon nama="panah-kanan" :ukuran="17" />
                    </a>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bagian-informasi" aria-labelledby="judul-informasi">
        <div class="wadah">
            <div class="panel-informasi akan-muncul">
                <span class="panel-informasi-ikon"><x-publik.ikon nama="informasi" :ukuran="22" /></span>
                <div>
                    <p class="eyebrow">Informasi penting</p>
                    <h2 id="judul-informasi">{{ $tampilan->judul_informasi ?: 'Tata cara pelayanan administrasi' }}</h2>
                    <p>{{ $tampilan->isi_informasi ?: 'Seluruh permohonan diajukan secara online dan diverifikasi oleh petugas. Surat resmi diambil langsung di Balai Desa dengan tanda tangan basah dan stempel desa.' }}</p>
                    <div class="panel-informasi-meta">
                        <span><x-publik.ikon nama="cek" :ukuran="14" /> Verifikasi petugas</span>
                        <span><x-publik.ikon nama="dokumen" :ukuran="14" /> Surat fisik, bukan unduhan</span>
                        <span><x-publik.ikon nama="perisai" :ukuran="14" /> Data warga dilindungi</span>
                    </div>
                </div>
                <a class="tombol tombol-garis" href="{{ route('profil') }}#maklumat">Baca ketentuan</a>
            </div>
        </div>
    </section>

    <section class="bagian bagian-berita-beranda" aria-labelledby="judul-berita-beranda">
        <div class="wadah">
            <div class="kepala-bagian">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">Kabar dari balai desa</p>
                    <h2 id="judul-berita-beranda">Berita dan informasi terbaru</h2>
                    <p>Pengumuman pelayanan, panduan administrasi, dan kegiatan warga dalam satu tempat.</p>
                </div>
                <a class="tautan-panah" href="{{ route('berita.index') }}">Semua berita <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </div>

            @if (($beritaTerbaru ?? collect())->isNotEmpty())
                <div class="grid-berita-beranda">
                    @foreach ($beritaTerbaru as $item)
                        <div class="akan-muncul" style="--jeda: {{ min($loop->index * 80, 320) }}ms">
                            <x-publik.kartu-berita :berita="$item" :utama="$loop->first" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="kosong-berita-beranda akan-muncul">
                    <span><x-publik.ikon nama="informasi" :ukuran="20" /></span>
                    <div>
                        <strong>Kabar desa segera hadir</strong>
                        <p>Pengumuman dan panduan pelayanan akan tampil di sini setelah administrator menerbitkan berita pertama.</p>
                    </div>
                    <a class="tombol tombol-garis" href="{{ route('profil') }}#bantuan">Hubungi petugas</a>
                </div>
            @endif
        </div>
    </section>

    <section class="bagian bagian-layanan" aria-labelledby="judul-layanan">
        <div class="wadah">
            <div class="kepala-bagian">
                <div class="judul-bagian akan-muncul">
                    <p class="eyebrow">Pelayanan administrasi</p>
                    <h2 id="judul-layanan">Layanan yang sering dibutuhkan</h2>
                    <p>Lihat persyaratan lebih dulu, lalu ajukan saat data Anda sudah siap.</p>
                </div>
                <a class="tautan-panah" href="{{ route('layanan.daftar') }}">Lihat katalog <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
            </div>

            <div class="grid-layanan">
                @forelse ($layananUnggulan as $item)
                    <x-publik.kartu-layanan :layanan="$item" animasi :jeda="min($loop->index * 70, 280)" />
                @empty
                    <div class="kotak-info">Daftar layanan sedang disiapkan oleh petugas desa.</div>
                @endforelse
            </div>

            <div class="tengah">
                <a class="tombol tombol-garis" href="{{ route('layanan.daftar') }}">Lihat Semua Layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </div>
        </div>
    </section>

    <section class="bagian" id="alur-layanan" aria-labelledby="judul-alur">
        <div class="wadah">
            <div class="judul-bagian akan-muncul">
                <p class="eyebrow">Mudah dan transparan</p>
                <h2 id="judul-alur">Cara Mengajukan Permohonan</h2>
                <p>Empat langkah yang sama untuk seluruh layanan, dari akun warga sampai pengambilan surat di balai desa.</p>
            </div>
            <ol class="alur-layanan">
                @foreach ($langkah as $indeks => $item)
                    <li class="langkah-layanan akan-muncul" style="--jeda: {{ $indeks * 80 }}ms">
                        <span class="langkah-nomor">LANGKAH {{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="langkah-ikon"><x-publik.ikon :nama="$item['ikon']" :ukuran="20" /></span>
                        <h3>{{ $item['judul'] }}</h3>
                        <p>{{ $item['deskripsi'] }}</p>
                    </li>
                @endforeach
            </ol>
            <p class="alur-catatan"><x-publik.ikon nama="peringatan" :ukuran="15" /> Pastikan data dan dokumen sesuai sebelum mengirim. Perbaikan dapat dilakukan bila petugas memintanya.</p>
        </div>
    </section>

    <section class="bagian" aria-labelledby="judul-kunjungan">
        <div class="wadah">
            <div class="judul-bagian akan-muncul">
                <p class="eyebrow">Kunjungan dan bantuan</p>
                <h2 id="judul-kunjungan">Balai desa tetap dekat dengan warga</h2>
                <p>Pengajuan dapat dimulai dari rumah. Untuk pengambilan surat atau pendampingan, datang pada jam layanan.</p>
            </div>

            <div class="grid-peta-bantuan">
                <div class="panel-peta akan-muncul">
                    <div class="panel-peta-kepala">
                        <p class="eyebrow">Lokasi kantor</p>
                        <h2>{{ $namaInstansi }}</h2>
                        <p>{{ $tampilan->alamat_kantor ?: 'Balai Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang.' }}@if ($tampilan->kode_pos) Kode pos {{ $tampilan->kode_pos }}.@endif</p>
                    </div>
                    <div class="peta-bingkai">
                        <x-publik.peta-lokasi :situs="$tampilan" />
                    </div>
                    <div class="panel-peta-kaki">
                        <span><x-publik.ikon nama="jam" :ukuran="14" /> {{ $tampilan->ringkasJam() ?: 'Jam layanan belum diisi' }}</span>
                        <a href="{{ $tautanPeta }}" target="_blank" rel="noopener">Buka di Google Maps <x-publik.ikon nama="eksternal" :ukuran="14" /></a>
                    </div>
                </div>

                <aside class="panel-bantuan akan-muncul" id="bantuan">
                    <p class="eyebrow">Pusat bantuan</p>
                    <h2>Butuh pendampingan?</h2>
                    <p>Petugas loket dapat membantu pendaftaran akun, pengecekan dokumen, dan pengambilan surat.</p>

                    <div class="daftar-kontak">
                        @if ($tampilan->telepon)
                            <a class="kontak-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $tampilan->telepon) }}">
                                <x-publik.ikon nama="telepon" :ukuran="18" />
                                <span><small>Telepon kantor</small><strong>{{ $tampilan->telepon }}</strong></span>
                            </a>
                        @endif
                        @if ($tampilan->whatsapp)
                            @php $nomorWa = preg_replace('/\D/', '', $tampilan->whatsapp); $nomorWa = str_starts_with($nomorWa, '0') ? '62' . substr($nomorWa, 1) : $nomorWa; @endphp
                            <a class="kontak-item" href="https://wa.me/{{ $nomorWa }}" target="_blank" rel="noopener">
                                <x-publik.ikon nama="whatsapp" :ukuran="18" />
                                <span><small>WhatsApp layanan</small><strong>{{ $tampilan->whatsapp }}</strong></span>
                            </a>
                        @endif
                        @if ($tampilan->email)
                            <a class="kontak-item" href="mailto:{{ $tampilan->email }}">
                                <x-publik.ikon nama="surat" :ukuran="18" />
                                <span><small>Email resmi</small><strong>{{ $tampilan->email }}</strong></span>
                            </a>
                        @endif
                        <a class="kontak-item" href="{{ $tautanPeta }}" target="_blank" rel="noopener">
                            <x-publik.ikon nama="peta" :ukuran="18" />
                            <span><small>Alamat kantor</small><strong>{{ $tampilan->alamat_kantor ?: 'Balai Desa Bojong' }}</strong></span>
                        </a>
                    </div>

                    <h3 class="judul-jam-bantuan">Jam Layanan Balai Desa</h3>
                    <dl class="jam-layanan">
                        @forelse ($tampilan->jam() as [$hari, $waktu])
                            <div><dt>{{ $hari }}</dt><dd>{{ $waktu ?: 'Tutup' }}</dd></div>
                        @empty
                            <div><dt>Jam layanan</dt><dd>Hubungi kantor desa</dd></div>
                        @endforelse
                    </dl>

                    <a class="tombol tombol-emas" href="{{ route('profil') }}#bantuan">Lihat pusat bantuan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <p class="catatan-kecil">Surat resmi diambil langsung di Balai Desa dengan tanda tangan basah dan stempel desa.</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="bagian-ajakan">
        <div class="wadah">
            <div class="panel-ajakan akan-muncul">
                <div>
                    <p class="eyebrow">Sudah siap mengajukan?</p>
                    <h2>Mulai dari layanan yang Anda butuhkan.</h2>
                    <p>Persyaratan tersedia sebelum formulir dibuka, sehingga pengajuan lebih tertib dan terarah.</p>
                </div>
                <div class="panel-ajakan-aksi">
                    <a class="tombol tombol-utama" href="{{ route('layanan.daftar') }}">Buka Katalog Layanan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <a class="tombol tombol-garis" href="{{ route('profil') }}">Profil desa</a>
                </div>
            </div>
        </div>
    </section>
</x-publik.kerangka>
