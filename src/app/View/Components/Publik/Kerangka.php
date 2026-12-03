<?php

namespace App\View\Components\Publik;

use App\Support\TampilanSitus;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/** Kerangka halaman publik: bilah atas, header, footer. Dipakai sebagai <x-publik.kerangka judul="...">. */
class Kerangka extends Component
{
    public TampilanSitus $situs;

    public function __construct(
        public string $judul = '',
        public ?string $judulHalaman = null,
        public ?string $deskripsiHalaman = null,
        public string $halamanAktif = '',
    ) {
        $this->judulHalaman ??= $judul;
        $this->situs = TampilanSitus::saatIni();
    }

    public function render(): View
    {
        return view('components.publik.kerangka');
    }
}
