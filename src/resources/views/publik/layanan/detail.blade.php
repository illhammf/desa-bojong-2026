<x-publik.kerangka :judul="$layanan->nama_layanan" :judul-halaman="$layanan->nama_layanan" deskripsi-halaman="Informasi layanan dan persyaratan untuk mengajukan {{ $layanan->nama_layanan }} di Desa Bojong." halaman-aktif="layanan">
    @php $kategori = $layanan->kategori ?: 'Layanan Umum'; $wargaMasuk = auth()->check() && auth()->user()->hasRole('masyarakat'); @endphp
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('beranda.publik') }}">Beranda</a><span aria-hidden="true">/</span><a href="{{ route('layanan.daftar') }}">Layanan</a><span aria-hidden="true">/</span><span aria-current="page">{{ $layanan->nama_layanan }}</span></nav>
    <section class="detail-hero"><p class="label-kecil">Informasi layanan</p><span class="badge-kategori badge-{{ \Illuminate\Support\Str::slug($kategori) }}">{{ $kategori }}</span><h2>{{ $layanan->nama_layanan }}</h2><p>{{ $layanan->deskripsi ?: 'Ajukan layanan ini melalui portal Desa Bojong dengan melengkapi formulir dan persyaratan yang diminta.' }}</p></section>
    <div class="detail-grid">
        <div class="detail-konten">
            <section class="panel-detail"><h2>Persyaratan Layanan</h2><p class="deskripsi">Siapkan informasi dan dokumen berikut sebelum mengajukan permohonan.</p>
                @if ($layanan->persyaratan->isNotEmpty())<ol class="daftar-syarat">@foreach ($layanan->persyaratan as $syarat)<li><strong>{{ $syarat->nama_persyaratan }}</strong><span>{{ $syarat->tipe_persyaratan->value === 'dokumen' ? 'Dokumen untuk diunggah' : 'Informasi yang perlu diisi' }}@if ($syarat->wajib) · Wajib @else · Opsional @endif</span>@if ($syarat->keterangan)<small>{{ $syarat->keterangan }}</small>@endif</li>@endforeach</ol>@else<p>Persyaratan layanan belum dicantumkan. Silakan hubungi Balai Desa untuk informasi.</p>@endif
            </section>
            <section class="panel-detail"><h2>Informasi Formulir</h2><p>Formulir akan menyesuaikan jenis layanan dan persyaratan yang berlaku. Dokumen surat yang selesai diambil langsung di Balai Desa Bojong.</p></section>
        </div>
        <aside class="panel-ajukan"><p class="label-kecil">Ringkasan</p><h2>Informasi Pengajuan</h2><dl><div><dt>Estimasi waktu</dt><dd>{{ $layanan->estimasi_waktu ?: 'Sesuai antrean layanan' }}</dd></div><div><dt>Jam layanan</dt><dd>{{ $tampilan->ringkasJam() ?: 'Hubungi kantor desa' }}</dd></div><div><dt>Cara pengambilan</dt><dd>Langsung di Balai Desa</dd></div></dl>
            <a class="btn btn-emas tombol-ajukan" href="{{ $wargaMasuk ? route('permohonan.buat', $layanan) : (auth()->check() ? route('beranda') : route('login')) }}">{{ $wargaMasuk ? 'Ajukan Layanan Ini' : (auth()->check() ? 'Kembali ke Panel Anda' : 'Masuk untuk Mengajukan') }}</a><p class="catatan-ajukan">Surat resmi diserahkan langsung di Balai Desa Bojong.</p><a class="kembali-layanan" href="{{ route('layanan.daftar') }}">← Kembali ke daftar layanan</a>
        </aside>
    </div>
</x-publik.kerangka>
