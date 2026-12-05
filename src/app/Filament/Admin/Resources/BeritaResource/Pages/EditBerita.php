<?php

namespace App\Filament\Admin\Resources\BeritaResource\Pages;

use App\Filament\Admin\Resources\BeritaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBerita extends EditRecord
{
    protected static string $resource = BeritaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lihat')
                ->label('Lihat di Portal')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (): string => route('berita.tampil', $this->getRecord()->slug))
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->getRecord()->status === 'terbit'),
            Actions\DeleteAction::make()
                ->modalHeading('Hapus berita ini?')
                ->modalDescription('Berita yang dihapus tidak dapat ditampilkan lagi di portal masyarakat.')
                ->modalSubmitActionLabel('Ya, hapus'),
        ];
    }
}
