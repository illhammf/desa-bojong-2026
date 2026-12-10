@php
    $kategori = $layanan->kategori ?: 'Layanan Umum';
    $wargaMasuk = auth()->check() && auth()->user()->hasRole('masyarakat');
    $tautanAjukan = $wargaMasuk ? route('permohonan.buat', $layanan) : (auth()->check() ? route('beranda') : route('login'));
    $labelAjukan = $wargaMasuk ? 'Ajukan Layanan Ini' : (auth()->check() ? 'Kembali ke Panel Anda' : 'Masuk untuk Mengajukan');
    $jumlahDokumen = $layanan->persyaratan->filter(fn ($syarat) => $syarat->tipe_persyaratan->value === 'dokumen')->count();
    $jumlahIsian = $layanan->persyaratan->count() - $jumlahDokumen;
    $tautanPeta = $tampilan->petaUrl();
@endphp

<x-publik.kerangka :judul="$layanan->nama_layanan" :judul-halaman="$layanan->nama_layanan" deskripsi-halaman="Informasi layanan dan persyaratan untuk mengajukan {{ $layanan->nama_layanan }} di Desa Bojong." halaman-aktif="layanan">
    <div class="halaman-detail">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('layanan.daftar') }}">Layanan</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $layanan->nama_layanan }}</span>
            </nav>

            <a class="tautan-kembali tautan-kembali-atas" href="{{ route('layanan.daftar') }}"><x-publik.ikon nama="panah-kiri" :ukuran="15" /> Kembali ke daftar layanan</a>

            @if ($layanan->fotoUrl())
                <figure class="detail-foto-layanan">
                    <img src="{{ $layanan->fotoUrl() }}" alt="Ilustrasi layanan {{ $layanan->nama_layanan }}" width="1280" height="720">
                </figure>
            @endif

            <div class="detail-kepala">
                <div>
                    <span class="label-kategori">{{ $kategori }}</span>
                    <h1>{{ $layanan->nama_layanan }}</h1>
                    <p class="detail-kepala-deskripsi">{{ $layanan->deskripsi ?: 'Ajukan layanan ini melalui portal Desa Bojong dengan melengkapi formulir dan persyaratan yang diminta.' }}</p>
                    <div class="detail-kepala-meta">
                        <span class="meta-chip"><x-publik.ikon nama="dokumen" :ukuran="14" /> Kode {{ $layanan->kode }}</span>
                        <span class="meta-chip"><x-publik.ikon nama="jam" :ukuran="14" /> {{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</span>
                        <span class="meta-chip"><x-publik.ikon nama="cek-lingkaran" :ukuran="14" /> Bebas biaya</span>
                    </div>

                    <div class="detail-kepala-poin">
                        <span><x-publik.ikon nama="cek-lingkaran" :ukuran="15" /> Persyaratan sudah diumumkan sebelum formulir dibuka.</span>
                        <span><x-publik.ikon nama="cek-lingkaran" :ukuran="15" /> Petugas memeriksa kelengkapan data dan dokumen Anda.</span>
                        <span><x-publik.ikon nama="cek-lingkaran" :ukuran="15" /> Surat fisik diambil di Balai Desa saat status siap diambil.</span>
                    </div>
                </div>

                <aside class="panel-ringkas-layanan" aria-label="Ringkasan pengajuan">
                    <p>Ringkasan pengajuan</p>
                    <dl>
                        <div><dt>Estimasi waktu</dt><dd>{{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</dd></div>
                        <div><dt>Jam layanan</dt><dd>{{ $tampilan->ringkasJam() ?: 'Hubungi kantor desa' }}</dd></div>
                        <div><dt>Persyaratan</dt><dd>{{ $layanan->persyaratan->count() }} item</dd></div>
                        <div><dt>Biaya</dt><dd class="gratis">Gratis</dd></div>
                        <div><dt>Cara pengambilan</dt><dd>Langsung di Balai Desa</dd></div>
                    </dl>
                    <a class="tombol tombol-utama tombol-blok" href="{{ $tautanAjukan }}">{{ $labelAjukan }} <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <p class="catatan">Surat resmi diserahkan langsung di Balai Desa Bojong dengan tanda tangan basah dan stempel desa.</p>
                </aside>
            </div>

            <div class="detail-grid">
                <div class="detail-konten">
                    <section class="panel-detail akan-muncul" aria-labelledby="judul-syarat">
                        <div class="panel-detail-kepala">
                            <div>
                                <p class="eyebrow">Sebelum mengajukan</p>
                                <h2 id="judul-syarat">Persyaratan Layanan</h2>
                            </div>
                            <span class="lencana-jumlah">{{ $layanan->persyaratan->count() }} persyaratan</span>
                        </div>
                        <p>Siapkan informasi dan dokumen berikut. Isian bertanda wajib harus dilengkapi sebelum permohonan dapat dikirim.</p>

                        @if ($layanan->persyaratan->isNotEmpty())
                            @php
                                $kelompokSyarat = $layanan->persyaratan->groupBy(fn ($syarat): string => $syarat->kelompok ?: '');
                                $adaKelompok = $kelompokSyarat->keys()->contains(fn ($kunci): bool => $kunci !== '');
                                $nomorSyarat = 0;
                            @endphp
                            @foreach ($kelompokSyarat as $namaKelompok => $daftarSyarat)
                                @if ($adaKelompok)
                                    <h3 class="judul-kelompok-syarat">{{ $namaKelompok !== '' ? $namaKelompok : 'Persyaratan Lainnya' }}</h3>
                                @endif
                                <ol class="daftar-syarat">
                                    @foreach ($daftarSyarat as $syarat)
                                        @php
                                            $dokumen = $syarat->tipe_persyaratan->value === 'dokumen';
                                            $nomorSyarat++;
                                        @endphp
                                        <li>
                                            <span class="syarat-nomor">{{ str_pad((string) $nomorSyarat, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div class="syarat-isi">
                                                <strong>{{ $syarat->nama_persyaratan }}</strong>
                                                <small>{{ $dokumen ? 'Dokumen untuk diunggah dalam format PDF, JPG, JPEG, atau PNG.' : 'Informasi yang perlu diisi pada formulir pengajuan.' }}</small>
                                                <span class="syarat-tanda {{ $syarat->wajib ? 'wajib' : '' }}">{{ $syarat->wajib ? 'Wajib' : 'Opsional' }}</span>
                                                @if ($syarat->jenis_dokumen_warga)
                                                    <span class="syarat-sumber"><x-publik.ikon nama="kotak" :ukuran="12" /> Bisa dipakai dari Berkas Saya</span>
                                                @endif
                                                @if ($syarat->keterangan)
                                                    <small>{{ $syarat->keterangan }}</small>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            @endforeach
                        @else
                            <div class="kotak-kosong">Persyaratan layanan belum dicantumkan. Silakan hubungi Balai Desa untuk informasi lebih lanjut.</div>
                        @endif
                    </section>

                    <section class="panel-detail akan-muncul" aria-labelledby="judul-formulir">
                        <div class="panel-detail-kepala">
                            <div>
                                <p class="eyebrow">Formulir menyesuaikan layanan</p>
                                <h2 id="judul-formulir">Informasi Formulir</h2>
                            </div>
                        </div>
                        <p>Formulir akan menampilkan kolom isian dan unggahan sesuai persyaratan layanan ini. Anda dapat memeriksa kembali seluruh data sebelum mengirim.</p>
                        <div class="panel-detail-split">
                            <div class="kotak-kosong">
                                <strong>{{ $jumlahIsian }} isian formulir</strong>
                                <p>Data diri dan keterangan pendukung diisi langsung pada formulir.</p>
                            </div>
                            <div class="kotak-kosong">
                                <strong>{{ $jumlahDokumen }} unggahan dokumen</strong>
                                <p>Setiap berkas maksimal {{ \App\Support\BatasBerkas::label() }} dan harus dapat dibaca dengan jelas.</p>
                            </div>
                        </div>
                    </section>

                    <section class="panel-detail akan-muncul" aria-labelledby="judul-alur-detail">
                        <div class="panel-detail-kepala">
                            <div>
                                <p class="eyebrow">Alur pengajuan</p>
                                <h2 id="judul-alur-detail">Dari formulir sampai surat siap</h2>
                            </div>
                        </div>
                        <ol class="alur-detail">
                            <li><span class="nomor">01</span><strong>Isi formulir</strong><p>Lengkapi data dan unggah dokumen yang diminta.</p></li>
                            <li><span class="nomor">02</span><strong>Verifikasi petugas</strong><p>Petugas memeriksa kelengkapan dan keabsahan data.</p></li>
                            <li><span class="nomor">03</span><strong>Proses administrasi</strong><p>Permohonan diproses sesuai ketentuan layanan.</p></li>
                            <li><span class="nomor">04</span><strong>Ambil di balai</strong><p>Datang dengan dokumen asli saat status siap diambil.</p></li>
                        </ol>
                    </section>
                </div>

                <aside class="detail-samping">
                    <section class="panel-samping-detail akan-muncul">
                        <p class="eyebrow">Bantuan layanan</p>
                        <h2>Butuh dipandu?</h2>
                        <p>Petugas loket dapat membantu memeriksa persyaratan dan pendaftaran akun warga.</p>
                        <div class="daftar-kontak">
                            @if ($tampilan->telepon)
                                <a class="kontak-item" href="tel:{{ preg_replace('/[^0-9+]/', '', $tampilan->telepon) }}">
                                    <x-publik.ikon nama="telepon" :ukuran="17" />
                                    <span><small>Telepon</small><strong>{{ $tampilan->telepon }}</strong></span>
                                </a>
                            @endif
                            @if ($tampilan->email)
                                <a class="kontak-item" href="mailto:{{ $tampilan->email }}">
                                    <x-publik.ikon nama="surat" :ukuran="17" />
                                    <span><small>Email</small><strong>{{ $tampilan->email }}</strong></span>
                                </a>
                            @endif
                            <a class="kontak-item" href="{{ $tautanPeta }}" target="_blank" rel="noopener">
                                <x-publik.ikon nama="peta" :ukuran="17" />
                                <span><small>Lokasi</small><strong>Balai Desa Bojong</strong></span>
                            </a>
                        </div>
                    </section>

                    <section class="tips-layanan akan-muncul">
                        <h2>Tips agar lancar</h2>
                        <ul>
                            <li><x-publik.ikon nama="cek" :ukuran="14" /> Gunakan data sesuai KTP/KK.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="14" /> Pindai dokumen dengan pencahayaan cukup.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="14" /> Simpan nomor pengajuan setelah mengirim.</li>
                            <li><x-publik.ikon nama="cek" :ukuran="14" /> Bawa dokumen asli saat pengambilan.</li>
                        </ul>
                    </section>
                </aside>
            </div>

            <div class="detail-aksi-bawah">
                <a class="tautan-kembali" href="{{ route('layanan.daftar') }}"><x-publik.ikon nama="panah-kiri" :ukuran="16" /> Kembali ke daftar layanan</a>
                <a class="tombol tombol-emas" href="{{ $tautanAjukan }}">{{ $labelAjukan }} <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
            </div>
        </div>
    </div>
</x-publik.kerangka>
