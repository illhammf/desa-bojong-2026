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

    $puncak = $unit->first();
    $anggota = $unit->slice(1)->values();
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

        <div class="bagan-struktur" role="group" aria-label="Bagan struktur pelayanan Desa Bojong">
            <div class="bagan-puncak">
                <x-publik.struktur-unit :item="$puncak" :indeks="0" puncak class="akan-muncul" />
            </div>

            @if ($anggota->isNotEmpty())
                <div class="bagan-cabang" style="--jumlah: {{ $anggota->count() }}; --tepi: {{ 50 / $anggota->count() }}%">
                    @foreach ($anggota as $indeks => $item)
                        <x-publik.struktur-unit
                            :item="$item"
                            :indeks="$indeks + 1"
                            class="akan-muncul"
                            style="--jeda: {{ min(($indeks + 1) * 80, 360) }}ms"
                        />
                    @endforeach
                </div>
            @endif
        </div>

        <p class="struktur-catatan"><x-publik.ikon nama="informasi" :ukuran="14" /> Bagan ini menggambarkan koordinasi pelayanan. Nama pejabat dapat dilengkapi administrator melalui pengaturan situs.</p>
    @if (! $dalam)
        </div>
    @endif
</section>
