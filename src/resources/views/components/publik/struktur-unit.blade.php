@props(['item', 'indeks', 'puncak' => false])

<article {{ $attributes->class(['unit-struktur', 'unit-struktur-puncak' => $puncak, 'unit-struktur-anak' => ! $puncak]) }}>
    <span class="unit-struktur-nomor">{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
    @if ($puncak)
        <span class="unit-struktur-lencana">Pimpinan</span>
    @endif
    <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="21" /></span>
    <h3>{{ $item['jabatan'] }}</h3>
    @if (filled($item['nama'] ?? null))
        <p class="unit-struktur-nama">{{ $item['nama'] }}</p>
    @endif
    <p>{{ $item['deskripsi'] ?? '' }}</p>
</article>
