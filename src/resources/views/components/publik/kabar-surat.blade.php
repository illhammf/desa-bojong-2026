@props(['permohonan', 'tampilan', 'rincian' => false])

{{-- Kabar terpenting satu permohonan: gambar keadaan surat, kalimat biasa, dan satu tombol bila ada yang harus dilakukan. --}}
@php
    $kabar = \App\Support\KabarPermohonan::untuk($permohonan->status);
    $perbaikan = $permohonan->status === \App\Enums\StatusPermohonan::PerluPerbaikan;
    $siap = $permohonan->status === \App\Enums\StatusPermohonan::SiapDiambil;
@endphp

<section {{ $attributes->class(['kabar-surat', 'kabar-'.$kabar['kelas']]) }} aria-labelledby="judul-kabar">
    <x-publik.lembar-surat :adegan="$kabar['adegan']" />

    <div class="kabar-isi">
        <h2 id="judul-kabar">{{ $kabar['judul'] }}</h2>
        @unless ($rincian)
            <p class="kabar-layanan">{{ $permohonan->layanan->nama_layanan }} <span>{{ $permohonan->nomor_permohonan }}</span></p>
        @endunless
        <p>{{ $siap && $rincian && $tampilan->catatan_pengambilan ? $tampilan->catatan_pengambilan : $kabar['penjelasan'] }}</p>
    </div>

    @if ($perbaikan && $permohonan->catatan_petugas)
        <blockquote class="kabar-catatan">
            <strong>Catatan petugas</strong>
            <p>{{ $permohonan->catatan_petugas }}</p>
        </blockquote>
    @endif

    @if ($siap && $rincian)
        <dl class="kabar-ambil">
            @if ($tampilan->alamat_kantor)
                <div><dt><x-publik.ikon nama="lokasi" :ukuran="16" /> Tempat</dt><dd>{{ $tampilan->alamat_kantor }}</dd></div>
            @endif
            @if ($tampilan->jam() !== [])
                <div><dt><x-publik.ikon nama="jam" :ukuran="16" /> Jam layanan</dt><dd>@foreach ($tampilan->jam() as [$hari, $waktu])<span>{{ $hari }}: {{ $waktu ?: 'Tutup' }}</span>@endforeach</dd></div>
            @endif
        </dl>
    @endif

    @unless ($rincian)
        <ol class="kabar-tahap" aria-label="Tahap permohonan">
            @foreach (\App\Support\KabarPermohonan::TAHAP as $namaTahap)
                <li @class(['selesai' => $loop->iteration < $kabar['tahap'] || $siap, 'kini' => $loop->iteration === $kabar['tahap']]) @if ($loop->iteration === $kabar['tahap']) aria-current="step" @endif>{{ $namaTahap }}</li>
            @endforeach
        </ol>
    @endunless

    @if ($perbaikan)
        <div class="kabar-aksi">
            <a class="tombol tombol-lampu" href="{{ route('permohonan.perbaiki', $permohonan) }}">Perbaiki sekarang <x-publik.ikon nama="panah-kanan" :ukuran="17" /></a>
            @unless ($rincian)
                <a class="kabar-tautan" href="{{ route('permohonan.tampil', $permohonan) }}">Lihat rincian</a>
            @endunless
        </div>
    @elseif ($siap && $rincian)
        <div class="kabar-aksi">
            <a class="tombol tombol-lampu" href="{{ $tampilan->petaUrl() }}" target="_blank" rel="noopener">Buka peta Balai Desa <x-publik.ikon nama="eksternal" :ukuran="16" /></a>
        </div>
    @elseif (! $rincian)
        <div class="kabar-aksi">
            <a class="tombol {{ $siap ? 'tombol-lampu' : 'tombol-putih' }}" href="{{ route('permohonan.tampil', $permohonan) }}">{{ $siap ? 'Lihat cara mengambil' : 'Lihat perkembangan' }} <x-publik.ikon nama="panah-kanan" :ukuran="17" /></a>
        </div>
    @endif
</section>
