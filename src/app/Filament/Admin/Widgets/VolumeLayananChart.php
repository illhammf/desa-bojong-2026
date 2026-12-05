<?php

namespace App\Filament\Admin\Widgets;

use App\Models\JenisLayanan;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Str;

class VolumeLayananChart extends ChartWidget
{
    protected static ?string $heading = 'Volume Permohonan per Layanan';

    protected static ?string $description = 'Sepuluh layanan dengan permohonan terbanyak.';

    protected static ?int $sort = 2;

    protected static ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'super_admin']) ?? false;
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $baris = JenisLayanan::query()
            ->withCount('permohonan')
            ->having('permohonan_count', '>', 0)
            ->orderByDesc('permohonan_count')
            ->limit(10)
            ->get();

        return [
            'datasets' => [[
                'label' => 'Jumlah permohonan',
                'data' => $baris->pluck('permohonan_count')->all(),
                'backgroundColor' => '#6d3aa0',
            ]],
            // Nama resmi layanan terlalu panjang untuk sumbu grafik; singkat prefiksnya
            // agar label tetap terbaca di layar ponsel tanpa terpotong.
            'labels' => $baris->pluck('nama_layanan')
                ->map(fn (string $nama): string => Str::of($nama)
                    ->replaceMatches('/^Surat Keterangan\s+/i', 'SK ')
                    ->toString())
                ->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'layout' => ['padding' => ['left' => 6]],
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                'x' => ['ticks' => ['precision' => 0]],
                'y' => ['ticks' => ['autoSkip' => false, 'font' => ['size' => 11]]],
            ],
        ];
    }
}
