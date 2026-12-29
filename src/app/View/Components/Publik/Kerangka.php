<?php

namespace App\View\Components\Publik;

use App\Enums\StatusPermohonan;
use App\Models\JenisLayanan;
use App\Models\Permohonan;
use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Throwable;

/** Kerangka halaman publik: bilah atas, header, navigasi, footer. Dipakai sebagai <x-publik.kerangka judul="...">. */
class Kerangka extends Component
{
    public TampilanSitus $situs;

    /** @var list<string> */
    public array $kategori = [];

    /** Menu bawah di HP hanya untuk warga yang sudah masuk. */
    public bool $tampilBilahWarga = false;

    public int $jumlahPerbaikan = 0;

    public function __construct(
        public string $judul = '',
        public ?string $judulHalaman = null,
        public ?string $deskripsiHalaman = null,
        public string $halamanAktif = '',
        public ?string $gambarSosial = null,
        public string $tipeHalaman = 'website',
        public ?string $terbitPada = null,
        public ?string $diperbaruiPada = null,
        public ?string $urlKanonis = null,
        public ?string $bagianArtikel = null,
        public array $dataTerstruktur = [],
        public bool $bantuanMelayang = true,
        bool $bilahWarga = true,
    ) {
        $this->judulHalaman ??= $judul;
        $this->situs = TampilanSitus::saatIni();

        try {
            $this->kategori = JenisLayanan::aktif()
                ->whereNotNull('kategori')
                ->where('kategori', '!=', '')
                ->select('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori')
                ->all();
        } catch (Throwable) {
            $this->kategori = [];
        }

        $pengguna = auth()->user();

        if ($bilahWarga && $pengguna?->hasRole('masyarakat')) {
            $this->tampilBilahWarga = true;
            $this->jumlahPerbaikan = Permohonan::milik($pengguna)->where('status', StatusPermohonan::PerluPerbaikan->value)->count();
        }
    }

    public function ikonKategori(string $kategori): string
    {
        $kategori = mb_strtolower($kategori);

        return match (true) {
            str_contains($kategori, 'penduduk'), str_contains($kategori, 'domisili') => 'penduduk',
            str_contains($kategori, 'usaha'), str_contains($kategori, 'ekonomi') => 'usaha',
            str_contains($kategori, 'keluarga'), str_contains($kategori, 'catatan') => 'keluarga',
            default => 'dokumen',
        };
    }

    public function render(): View
    {
        return view('components.publik.kerangka');
    }
}
