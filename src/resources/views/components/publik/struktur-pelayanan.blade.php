@props(['struktur' => [], 'dalam' => false])

@php
    $unit = collect($struktur)
        ->filter(fn ($item) => is_array($item) && filled($item['jabatan'] ?? null))
        ->values();

    if ($unit->isEmpty()) {
        $unit = collect([
            ['jabatan' => 'Kepala Desa', 'nama' => null, 'tingkat' => 'puncak', 'ikon' => 'pengguna', 'foto_url' => null, 'deskripsi' => 'Penanggung jawab kebijakan, pelayanan, dan keterbukaan informasi desa.'],
            ['jabatan' => 'Wakil Kepala Desa', 'nama' => null, 'tingkat' => 'wakil', 'ikon' => 'pengguna', 'foto_url' => null, 'deskripsi' => 'Membantu Kepala Desa dalam koordinasi pelayanan dan pemerintahan desa.'],
            ['jabatan' => 'Sekretariat Desa', 'nama' => null, 'tingkat' => 'unit', 'ikon' => 'dokumen', 'foto_url' => null, 'deskripsi' => 'Mengoordinasikan administrasi, data kependudukan, dan keuangan desa.'],
            ['jabatan' => 'Seksi Pelayanan', 'nama' => null, 'tingkat' => 'unit', 'ikon' => 'perisai', 'foto_url' => null, 'deskripsi' => 'Memeriksa kelengkapan permohonan dan menyiapkan surat resmi.'],
            ['jabatan' => 'Petugas Loket', 'nama' => null, 'tingkat' => 'unit', 'ikon' => 'bantuan', 'foto_url' => null, 'deskripsi' => 'Mendampingi warga, menerima berkas, dan menyerahkan surat siap diambil.'],
        ]);
    }

    $puncak = $unit->firstWhere('tingkat', 'puncak') ?? $unit->first();
    $sisa = $unit->reject(fn ($item) => $item === $puncak)->values();
    $wakil = $sisa->where('tingkat', 'wakil')->values();
    $anggota = $sisa->whereNotIn('tingkat', ['wakil'])->values();
    $nomor = 0;
@endphp

<section class="bagian bagian-struktur" id="struktur" aria-labelledby="judul-struktur">
    @if (! $dalam)
        <div class="wadah">
    @endif
        <div class="kepala-bagian">
            <div class="judul-bagian akan-muncul">
                <p class="eyebrow">Pemerintahan desa</p>
                <h2 id="judul-struktur">Satu struktur, satu arah pelayanan</h2>
                <p>Setiap pejabat dan unit memiliki peran yang saling melengkapi, dari kebijakan desa sampai pendampingan di loket pelayanan.</p>
            </div>
            <a class="tautan-panah" href="{{ route('profil') }}#struktur">Kenali profil desa <x-publik.ikon nama="panah-kanan" :ukuran="15" /></a>
        </div>

        <div class="bagan-struktur" role="group" aria-label="Bagan struktur pelayanan Desa Bojong">
            @php
                $nomorPuncak = $nomor++;
            @endphp
            <div class="bagan-puncak">
                <x-publik.struktur-unit :item="$puncak" :indeks="$nomorPuncak" puncak class="akan-muncul" />
            </div>

            @if ($wakil->isNotEmpty())
                <p class="bagan-label">Wakil Kepala Desa</p>
                <div class="bagan-wakil">
                    @foreach ($wakil as $item)
                        @php
                            $nomorWakil = $nomor++;
                        @endphp
                        <x-publik.struktur-unit
                            :item="$item"
                            :indeks="$nomorWakil"
                            wakil
                            class="akan-muncul"
                            style="--jeda: {{ min($loop->iteration * 80, 320) }}ms"
                        />
                    @endforeach
                </div>
            @endif

            @if ($anggota->isNotEmpty())
                <p class="bagan-label">Unit, seksi, dan petugas pelayanan</p>
                <div class="bagan-cabang">
                    @foreach ($anggota as $item)
                        @php
                            $nomorAnggota = $nomor++;
                        @endphp
                        <x-publik.struktur-unit
                            :item="$item"
                            :indeks="$nomorAnggota"
                            class="akan-muncul"
                            style="--jeda: {{ min($loop->iteration * 80, 360) }}ms"
                        />
                    @endforeach
                </div>
            @endif
        </div>

        <p class="struktur-catatan"><x-publik.ikon nama="informasi" :ukuran="14" /> Arahkan kursor ke kartu atau fokuskan tombol <strong>Detail profil</strong> untuk melihat ringkasan. Pada perangkat sentuh, ketuk tombol yang sama. Foto, nama, dan urutan pejabat dapat diubah administrator melalui Pengaturan Situs.</p>
    @if (! $dalam)
        </div>
    @endif
</section>
