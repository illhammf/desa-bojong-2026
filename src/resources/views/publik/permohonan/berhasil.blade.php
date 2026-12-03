@php
    $baru = session('pengajuan_baru', false);
    $jumlahDokumen = $permohonan->dokumen->count();
    $tautanWa = null;
    $nomorWa = preg_replace('/\D/', '', (string) $tampilan->whatsapp);
    if ($nomorWa !== '') {
        $nomorWa = str_starts_with($nomorWa, '0') ? '62' . substr($nomorWa, 1) : $nomorWa;
        $pesanWa = rawurlencode('Halo, saya ingin menanyakan permohonan ' . $permohonan->nomor_permohonan . ' (' . $permohonan->layanan->nama_layanan . ').');
        $tautanWa = 'https://wa.me/' . $nomorWa . '?text=' . $pesanWa;
    }
@endphp

<x-publik.kerangka :judul="'Pengajuan ' . $permohonan->nomor_permohonan" judul-halaman="Pengajuan Berhasil Dikirim" deskripsi-halaman="Permohonan layanan Anda sudah diterima dan akan diperiksa petugas Desa Bojong." halaman-aktif="status">
    <div class="halaman-berhasil">
        <div class="wadah">
            <nav class="remah" aria-label="Breadcrumb">
                <a href="{{ route('beranda.publik') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('permohonan.index') }}">Permohonan Saya</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Pengajuan berhasil</span>
            </nav>

            <section class="panel-berhasil" aria-labelledby="judul-berhasil">
                <div class="panel-berhasil-tanda" aria-hidden="true">
                    <span class="gelombang"></span>
                    <span class="gelombang"></span>
                    <x-publik.ikon nama="cek" :ukuran="34" />
                </div>
                <p class="eyebrow">Permohonan diterima</p>
                <h1 id="judul-berhasil">Pengajuan berhasil dikirim</h1>
                <p class="panel-berhasil-deskripsi">
                    {{ $baru ? 'Terima kasih. Permohonan Anda sudah masuk ke sistem pelayanan Desa Bojong dan akan diperiksa petugas.' : 'Permohonan ini sudah tercatat di sistem pelayanan Desa Bojong.' }}
                    Simpan nomor pengajuan berikut untuk memantau prosesnya.
                </p>

                <div class="nomor-berhasil">
                    <span>Nomor pengajuan</span>
                    <strong>{{ $permohonan->nomor_permohonan }}</strong>
                    <button type="button" class="tombol-salin" data-salin="{{ $permohonan->nomor_permohonan }}" aria-label="Salin nomor pengajuan">
                        <x-publik.ikon nama="salin" :ukuran="14" /> Salin nomor
                    </button>
                </div>

                <div class="panel-berhasil-aksi">
                    <a class="tombol tombol-utama" href="{{ route('permohonan.tampil', $permohonan) }}">Pantau Status Permohonan <x-publik.ikon nama="panah-kanan" :ukuran="16" /></a>
                    <a class="tombol tombol-garis" href="{{ route('permohonan.index') }}">Kembali ke Beranda Warga</a>
                </div>
            </section>

            <div class="grid-berhasil">
                <section class="panel-ringkas-berhasil" aria-labelledby="judul-ringkas-berhasil">
                    <div class="judul-panel">
                        <div>
                            <p class="eyebrow">Ringkasan</p>
                            <h2 id="judul-ringkas-berhasil">Data permohonan</h2>
                        </div>
                        <span class="lencana lencana-diajukan">{{ $permohonan->status->getLabel() }}</span>
                    </div>
                    <dl class="daftar-data">
                        <div><dt>Layanan</dt><dd>{{ $permohonan->layanan->nama_layanan }}</dd></div>
                        <div><dt>Pemohon</dt><dd>{{ $permohonan->pemohon->name }}</dd></div>
                        <div><dt>Tanggal pengajuan</dt><dd>{{ $permohonan->tanggal_pengajuan->translatedFormat('d F Y, H.i') }} WIB</dd></div>
                        <div><dt>Dokumen terunggah</dt><dd>{{ $jumlahDokumen }} berkas</dd></div>
                        <div><dt>Biaya</dt><dd class="gratis">Gratis</dd></div>
                    </dl>
                </section>

                <aside class="panel-langkah-berhasil" aria-labelledby="judul-langkah-berhasil">
                    <p class="eyebrow">Langkah berikutnya</p>
                    <h2 id="judul-langkah-berhasil">Apa yang terjadi sekarang?</h2>
                    <ol class="langkah-berikut">
                        <li>
                            <span>1</span>
                            <div><strong>Petugas memeriksa berkas</strong><p>Data dan dokumen Anda diverifikasi. Bila ada yang kurang, status berubah menjadi perlu perbaikan.</p></div>
                        </li>
                        <li>
                            <span>2</span>
                            <div><strong>Pantau status secara berkala</strong><p>Buka Beranda Warga untuk melihat perkembangan tanpa perlu datang ke balai desa.</p></div>
                        </li>
                        <li>
                            <span>3</span>
                            <div><strong>Ambil surat di Balai Desa</strong><p>Saat status siap diambil, datang pada jam layanan dengan membawa dokumen asli.</p></div>
                        </li>
                    </ol>
                </aside>
            </div>

            <aside class="pengingat-berhasil">
                <x-publik.ikon nama="informasi" :ukuran="18" />
                <p><strong>Surat resmi tidak diunduh dari portal.</strong> Dokumen diberikan dalam bentuk fisik dengan tanda tangan basah dan stempel desa.@if ($tautanWa) Butuh bantuan? <a href="{{ $tautanWa }}" target="_blank" rel="noopener">Hubungi petugas via WhatsApp</a>.@endif</p>
            </aside>
        </div>
    </div>
</x-publik.kerangka>
