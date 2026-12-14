@props(['target', 'label' => 'kata sandi'])

<button
    type="button"
    class="tombol-sandi"
    data-lihat-sandi="{{ $target }}"
    data-label-sandi="{{ $label }}"
    aria-controls="{{ $target }}"
    aria-pressed="false"
    aria-label="Tampilkan {{ $label }}"
    title="Tampilkan {{ $label }}"
>
    <span class="tombol-sandi-ikon tombol-sandi-ikon-tampil"><x-publik.ikon nama="sandi" :ukuran="18" /></span>
    <span class="tombol-sandi-ikon tombol-sandi-ikon-sembunyi"><x-publik.ikon nama="sandi-tutup" :ukuran="18" /></span>
    <span class="sr-only" data-teks-sandi>Tampilkan {{ $label }}</span>
</button>
