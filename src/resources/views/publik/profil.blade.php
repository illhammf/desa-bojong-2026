@php
    $nomorWhatsapp = preg_replace('/\D/', '', (string) $tampilan->whatsapp);
    if (str_starts_with($nomorWhatsapp, '0')) $nomorWhatsapp = '62' . substr($nomorWhatsapp, 1);
    elseif ($nomorWhatsapp !== '' && ! str_starts_with($nomorWhatsapp, '62')) $nomorWhatsapp = '62' . $nomorWhatsapp;
@endphp
<x-publik.kerangka judul="Profil Desa" judul-halaman="Profil {{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}" deskripsi-halaman="Kenali portal pelayanan, alamat kantor, jam layanan, dan kontak {{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}." halaman-aktif="profil">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('beranda.publik') }}">Beranda</a><span aria-hidden="true">/</span><span aria-current="page">Profil Desa</span></nav>
    <section class="profil-hero">
        <div class="profil-hero-copy"><p class="label-kecil">Profil instansi dan pelayanan</p><h2>{{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}</h2><p>{{ $tampilan->tagline ?: 'Portal informasi dan pelayanan administrasi warga.' }}</p><div class="profil-hero-actions"><a class="btn btn-emas" href="{{ route('layanan.daftar') }}">Lihat layanan <span aria-hidden="true">→</span></a><a class="aksi-teks" href="#kontak-desa">Informasi kantor <span aria-hidden="true">↓</span></a></div></div>
        <div class="profil-hero-gambar">
            @if ($tampilan->fotoUrl())<img src="{{ $tampilan->fotoUrl() }}" alt="Foto {{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}">@else<div class="profil-gambar-fallback" aria-hidden="true"><span class="profil-gambar-lingkaran"></span><span class="profil-gambar-bentuk"></span><span class="profil-gambar-teks">MELAYANI<br>MASYARAKAT</span></div>@endif
            <div class="profil-hero-caption"><span class="logo-inisial" aria-hidden="true">{{ mb_strtoupper(mb_substr($tampilan->nama_instansi ?: 'D', 0, 1)) }}</span><span><strong>{{ $tampilan->nama_instansi ?: 'Pemerintah Desa Bojong' }}</strong><small>{{ $jumlahLayanan }} layanan tersedia dalam portal</small></span></div>
        </div>
    </section>

    <section class="profil-intro"><div class="profil-intro-label"><span class="label-kecil">Tentang pelayanan</span><span class="profil-nomor-besar" aria-hidden="true">01</span></div><div><h2>Informasi yang membantu warga mengambil langkah berikutnya.</h2><p>{{ $tampilan->isi_informasi ?: 'Portal ini menyediakan informasi layanan administrasi dan membantu warga mengajukan serta memantau permohonan. Untuk informasi yang belum tersedia, silakan hubungi atau kunjungi kantor desa.' }}</p><a class="tautan-bergaris" href="{{ route('layanan.daftar') }}">Telusuri seluruh layanan <span aria-hidden="true">→</span></a></div></section>

    <section class="profil-cara"><div class="section-kepala"><div><p class="label-kecil">Cara menggunakan portal</p><h2>Pelayanan dalam satu alur</h2><p>Informasi persyaratan tersedia sebelum warga memulai permohonan.</p></div></div>
        @php $alurProfil = $tampilan->langkah_alur ?: [['judul' => 'Pilih Jenis Layanan', 'deskripsi' => 'Temukan layanan administrasi yang sesuai kebutuhan.'], ['judul' => 'Isi Formulir & Syarat', 'deskripsi' => 'Lengkapi isian dan dokumen yang diperlukan.'], ['judul' => 'Verifikasi Petugas', 'deskripsi' => 'Petugas memeriksa data dan dokumen permohonan.'], ['judul' => 'Pantau & Ambil Fisik', 'deskripsi' => 'Pantau status dan ambil surat di Balai Desa saat siap.']]; @endphp
        <ol class="profil-langkah">@foreach($alurProfil as $indeks => $langkah)<li><span>{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $langkah['judul'] ?? 'Langkah layanan' }}</h3><p>{{ $langkah['deskripsi'] ?? '' }}</p></div></li>@endforeach</ol>
    </section>

    <section class="kontak-desa" id="kontak-desa" aria-labelledby="judul-kontak-desa"><div class="kontak-desa-copy"><p class="label-kecil">Datang atau hubungi</p><h2 id="judul-kontak-desa">Informasi kantor desa</h2><p>Untuk bantuan langsung atau pengambilan dokumen, gunakan informasi kantor berikut.</p>@if($tampilan->alamat_kantor)<address>{{ $tampilan->alamat_kantor }}@if($tampilan->kode_pos)<br>Kode Pos {{ $tampilan->kode_pos }}@endif</address>@endif</div>
        <div class="kontak-desa-detail">
            <div class="kontak-desa-jam"><span class="kontak-simbol" aria-hidden="true">◷</span><div><strong>Jam layanan</strong><ul>@forelse($tampilan->jam() as [$hari, $waktu])<li><span>{{ $hari }}</span><span>{{ $waktu ?: '—' }}</span></li>@empty<li><span>Jadwal</span><span>Hubungi kantor</span></li>@endforelse</ul></div></div>
            @if($tampilan->telepon)<a class="kontak-baris" href="tel:{{ preg_replace('/[^0-9+]/', '', $tampilan->telepon) }}"><span class="kontak-simbol" aria-hidden="true">☎</span><span><small>Telepon</small><strong>{{ $tampilan->telepon }}</strong></span><i aria-hidden="true">↗</i></a>@endif
            @if($tampilan->whatsapp)<a class="kontak-baris" href="https://wa.me/{{ $nomorWhatsapp }}" target="_blank" rel="noopener"><span class="kontak-simbol" aria-hidden="true">◌</span><span><small>WhatsApp</small><strong>{{ $tampilan->whatsapp }}</strong></span><i aria-hidden="true">↗</i></a>@endif
            @if($tampilan->email)<a class="kontak-baris" href="mailto:{{ $tampilan->email }}"><span class="kontak-simbol" aria-hidden="true">✉</span><span><small>Email</small><strong>{{ $tampilan->email }}</strong></span><i aria-hidden="true">↗</i></a>@endif
        </div>
    </section>
    <div class="profil-cta-akhir"><div><p class="label-kecil">Butuh layanan administrasi?</p><h2>Mulai dari memilih layanan yang sesuai.</h2></div><a class="btn btn-emas" href="{{ route('layanan.daftar') }}">Buka Katalog Layanan <span aria-hidden="true">→</span></a></div>
</x-publik.kerangka>
