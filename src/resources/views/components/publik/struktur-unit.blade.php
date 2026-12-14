@props(['item', 'indeks', 'puncak' => false, 'wakil' => false])

@php
    $nama = filled($item['nama'] ?? null) ? $item['nama'] : null;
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
@endphp

<article
    {{ $attributes->class(['unit-struktur', 'unit-struktur-puncak' => $puncak, 'unit-struktur-wakil' => $wakil, 'unit-struktur-anak' => ! $puncak && ! $wakil]) }}
    data-unit-struktur
    data-detail-terbuka="false"
>
    <div class="unit-struktur-media">
        @if (filled($item['foto_url'] ?? null))
            <img class="unit-struktur-foto" src="{{ $item['foto_url'] }}" alt="Foto {{ $nama ?: $item['jabatan'] }}" loading="lazy" width="800" height="600">
        @else
            <div class="unit-struktur-tanpa-foto" aria-hidden="true">
                <span class="unit-struktur-inisial">{{ $inisial }}</span>
                <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="20" /></span>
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
            <p class="unit-struktur-nama">{{ $nama }}</p>
        @endif
        @if (filled($item['deskripsi'] ?? null))
            <p>{{ $item['deskripsi'] }}</p>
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
