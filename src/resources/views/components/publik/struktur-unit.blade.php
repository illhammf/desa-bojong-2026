@props(['item', 'indeks', 'puncak' => false, 'wakil' => false, 'jenis' => null])

@php
    $nama = filled($item['nama'] ?? null) ? $item['nama'] : null;
    $jenisKartu = $jenis ?: ($puncak ? 'puncak' : ($wakil ? 'wakil' : 'unit'));
    $label = $puncak ? 'Pimpinan' : ($wakil ? 'Wakil' : null);
    $idDetail = 'detail-struktur-' . uniqid();
    $inisial = $item['inisial'] ?? '';
    if ($inisial === '') {
        $kata = preg_split('/\s+/u', trim((string) ($nama ?: ($item['jabatan'] ?? '')))) ?: [];
        $inisial = '';
        foreach (array_slice($kata, 0, 2) as $potongan) {
            $inisial .= mb_strtoupper(mb_substr($potongan, 0, 1));
        }
        $inisial = $inisial !== '' ? $inisial : '?';
    }
    $kelasUnit = array_values(array_filter([
        'unit-struktur',
        'unit-struktur-' . $jenisKartu,
        $puncak ? 'unit-struktur-puncak' : null,
        $wakil ? 'unit-struktur-wakil' : null,
        (! $puncak && ! $wakil) ? 'unit-struktur-anak' : null,
        (($item['terisi'] ?? true) === false) ? 'unit-struktur-kosong' : null,
    ]));
@endphp

<article
    {{ $attributes->class($kelasUnit) }}
    data-unit-struktur
    data-jenis-struktur="{{ $jenisKartu }}"
    data-detail-terbuka="false"
>
    <div class="unit-struktur-media">
        @if (filled($item['foto_url'] ?? null))
            <img class="unit-struktur-foto" src="{{ $item['foto_url'] }}" alt="Foto {{ $nama ?: $item['jabatan'] }}" loading="lazy" width="800" height="600">
        @else
            <div class="unit-struktur-tanpa-foto {{ $nama ? '' : 'unit-struktur-tanpa-nama' }}" aria-hidden="true">
                @if ($nama)
                    <span class="unit-struktur-inisial">{{ $inisial }}</span>
                    <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="20" /></span>
                @else
                    <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="24" /></span>
                @endif
            </div>
        @endif
        <span class="unit-struktur-nomor">{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
        @if ($label)
            <span class="unit-struktur-lencana">{{ $label }}</span>
        @endif
    </div>

    <div class="unit-struktur-isi">
        <h3>{{ $item['jabatan'] }}</h3>
        @if ($nama)
            <p class="unit-struktur-nama" title="{{ $nama }}">{{ $nama }}</p>
        @else
            <p class="unit-struktur-kosong">Data pejabat belum tersedia</p>
        @endif
        @if (filled($item['deskripsi'] ?? null))
            <p class="unit-struktur-deskripsi">{{ $item['deskripsi'] }}</p>
        @endif

        <button
            type="button"
            class="unit-struktur-detail-tombol"
            data-detail-tombol
            aria-expanded="false"
            aria-controls="{{ $idDetail }}"
            aria-label="Tampilkan detail {{ $item['jabatan'] }}"
        >
            <x-publik.ikon nama="informasi" :ukuran="14" />
            <span>Detail profil</span>
        </button>
    </div>

    <div class="unit-struktur-detail" id="{{ $idDetail }}" data-detail-panel aria-hidden="true" hidden>
        <button type="button" class="unit-struktur-detail-tutup" data-detail-tutup aria-label="Tutup detail {{ $item['jabatan'] }}">
            <x-publik.ikon nama="tutup" :ukuran="16" />
        </button>

        <div class="unit-struktur-detail-isi">
            <p class="unit-struktur-detail-label">{{ $puncak ? 'Pimpinan desa' : 'Profil pejabat' }}</p>
            <h4>{{ $item['jabatan'] }}</h4>
            @if ($nama)
                <p class="unit-struktur-detail-nama">{{ $nama }}</p>
            @endif
            @if (filled($item['deskripsi'] ?? null))
                <p class="unit-struktur-detail-deskripsi">{{ $item['deskripsi'] }}</p>
            @endif
        </div>
        <p class="unit-struktur-detail-petunjuk"><x-publik.ikon nama="informasi" :ukuran="13" /> Tekan Esc, tombol tutup, atau ketuk di luar kartu.</p>
    </div>
</article>
