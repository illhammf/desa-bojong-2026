@props(['item', 'indeks', 'puncak' => false, 'wakil' => false])

<article {{ $attributes->class(['unit-struktur', 'unit-struktur-puncak' => $puncak, 'unit-struktur-wakil' => $wakil, 'unit-struktur-anak' => ! $puncak && ! $wakil]) }}>
    <span class="unit-struktur-nomor">{{ str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT) }}</span>
    @if ($puncak || $wakil)
        <span class="unit-struktur-lencana">{{ $puncak ? 'Pimpinan' : 'Wakil' }}</span>
    @endif
    @if (filled($item['foto_url'] ?? null))
        <img class="unit-struktur-foto" src="{{ $item['foto_url'] }}" alt="Foto {{ $item['nama'] ?: $item['jabatan'] }}" loading="lazy" width="120" height="120">
    @else
        <span class="unit-struktur-ikon"><x-publik.ikon :nama="$item['ikon'] ?? 'dokumen'" :ukuran="21" /></span>
    @endif
    <h3>{{ $item['jabatan'] }}</h3>
    @if (filled($item['nama'] ?? null))
        <p class="unit-struktur-nama">{{ $item['nama'] }}</p>
    @endif
    @if (filled($item['deskripsi'] ?? null))
        <p>{{ $item['deskripsi'] }}</p>
    @endif
</article>
