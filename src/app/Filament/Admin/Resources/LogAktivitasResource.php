<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\LogAktivitasResource\Pages\ListLogAktivitas;
use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

/**
 * Log aktivitas (FR-49, FR-51): hanya-baca dan hanya untuk Super Admin (LogAktivitasPolicy).
 * Pengganti halaman paket z3d0x/filament-logger yang sudah abandoned.
 * Dikecualikan dari generator Shield (filament-shield.exclude.resources): aturannya terkunci di kode.
 */
class LogAktivitasResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $slug = 'log-aktivitas';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Log Aktivitas';

    protected static ?string $modelLabel = 'Log Aktivitas';

    protected static ?string $pluralModelLabel = 'Log Aktivitas';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
                Tables\Columns\TextColumn::make('log_name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('event')
                    ->label('Peristiwa')
                    ->badge()
                    ->placeholder('-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('pelaku')
                    ->label('Pelaku')
                    ->state(fn (Activity $record): string => $record->causer?->name ?? 'Sistem / tamu'),
                Tables\Columns\TextColumn::make('objek')
                    ->label('Objek')
                    ->state(fn (Activity $record): string => $record->subject_type ? class_basename($record->subject_type) : '-'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('log_name')
                    ->label('Kategori')
                    ->options(fn (): array => Activity::query()->whereNotNull('log_name')->distinct()->orderBy('log_name')->pluck('log_name', 'log_name')->all()),
                Tables\Filters\SelectFilter::make('event')
                    ->label('Peristiwa')
                    ->options(fn (): array => Activity::query()->whereNotNull('event')->distinct()->orderBy('event')->pluck('event', 'event')->all()),
                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari')->label('Dari tanggal'),
                        Forms\Components\DatePicker::make('sampai')->label('Sampai tanggal'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $q, string $tanggal): Builder => $q->whereDate('created_at', '>=', $tanggal))
                        ->when($data['sampai'] ?? null, fn (Builder $q, string $tanggal): Builder => $q->whereDate('created_at', '<=', $tanggal))),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Rincian'),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Rincian aktivitas')
                ->schema([
                    Infolists\Components\TextEntry::make('created_at')->label('Waktu')->dateTime('d M Y H:i:s'),
                    Infolists\Components\TextEntry::make('log_name')->label('Kategori'),
                    Infolists\Components\TextEntry::make('event')->label('Peristiwa')->placeholder('-'),
                    Infolists\Components\TextEntry::make('description')->label('Keterangan'),
                    Infolists\Components\TextEntry::make('pelaku')
                        ->label('Pelaku')
                        ->state(fn (Activity $record): string => $record->causer?->name ?? 'Sistem / tamu'),
                    Infolists\Components\TextEntry::make('objek')
                        ->label('Objek')
                        ->state(fn (Activity $record): string => $record->subject_type ? class_basename($record->subject_type) . ' #' . $record->subject_id : '-'),
                    Infolists\Components\TextEntry::make('data')
                        ->label('Data perubahan')
                        ->state(fn (Activity $record): string => json_encode($record->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                        ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap'])
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLogAktivitas::route('/'),
        ];
    }
}
