@props(['struktur' => [], 'dalam' => false])

@php
    $unit = collect($struktur)
        ->filter(fn ($item) => is_array($item) && filled($item['jabatan'] ?? null))
        ->values();

    if ($unit->isEmpty()) {
        $unit = collect([
            ['jabatan' => 'Kepala Desa', 'nama' => null, 'ikon' => 'pengguna', 'deskripsi' => 'Penanggung jawab kebijakan, pelayanan, dan keterbukaan informasi desa.'],
            ['jabatan' => 'Sekretariat Desa', 'nama' => null, 'ikon' => 'dokumen', 'deskripsi' => 'Mengoordinasikan administrasi, data kependudukan, dan keuangan desa.'],
            ['jabatan' => 'Seksi Pelayanan', 'nama' => null, 'ikon' => 'perisai', 'deskripsi' => 'Memeriksa kelengkapan permohonan dan menyiapkan surat resmi.'],
            ['jabatan' => 'Petugas Loket', 'nama' => null, 'ikon' => 'bantuan', 'deskripsi' => 'Mendampingi warga, menerima berkas, dan menyerahkan surat siap diambil.'],
        ]);
    }
@endphp

<section class="bagian bagian-struktur" id="struktur" aria-labelledby="judul-struktur">
    @if (! $dalam)
        <div class="wadah">
    @endif
        <div class="kepala-bagian">
            <div class="judul-bagian akan-muncul">
                <p class="eyebrow">Pemerintahan desa</p>
                <h2 id="judul-struktur">Satu struktur, satu arah pelayanan</h2>
                <p>Setiap unit memiliki peran yang saling melengkapi, dari kebijakan desa sampai pendampingan di loket pelayanan.</p>
            </div>
            <a class="tautan-panah" href="{{ route('profil') }}#struktur">Kenali profil desa <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
        </div>

        <div class="bagan-struktur">
            @foreach ($unit as $indeks => $item)
                <article class="unit-struktur akan-muncul" style="--jeda: {{ min($indeks * 80, 360) }}ms">
                    <span class="unit-struktur-nomor">{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="21" /></span>
                    <h3>{{ $item['jabatan'] }}</h3>
                    @if (filled($item['nama'] ?? null))
                        <p class="unit-struktur-nama">{{ $item['nama'] }}</p>
                    @endif
                    <p>{{ $item['deskripsi'] ?? '' }}</p>
                </article>
            @endforeach
        </div>

        <p class="struktur-catatan"><x-publik.ikon nama="informasi" :ukuran="14" /> Bagan ini menggambarkan koordinasi pelayanan. Nama pejabat dapat dilengkapi administrator melalui pengaturan situs.</p>
    @if (! $dalam)
        </div>
    @endif
</section>
