<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BeritaResource\Pages;
use App\Models\Berita;
use App\Support\OptimasiGambarBerita;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $slug = 'berita';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?string $navigationLabel = 'Berita Desa';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static ?int $navigationSort = 1;

    /** Pengelolaan konten hanya untuk Administrator dan Super Admin. */
    public static function bolehKelola(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'super_admin']) ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::bolehKelola();
    }

    public static function canView(Model $record): bool
    {
        return static::bolehKelola();
    }

    public static function canCreate(): bool
    {
        return static::bolehKelola();
    }

    public static function canEdit(Model $record): bool
    {
        return static::bolehKelola();
    }

    public static function canDelete(Model $record): bool
    {
        return static::bolehKelola();
    }

    public static function canDeleteAny(): bool
    {
        return static::bolehKelola();
    }

    public static function getNavigationBadge(): ?string
    {
        $jumlah = static::getModel()::query()->where('status', 'draf')->count();

        return $jumlah > 0 ? (string) $jumlah : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Isi Berita')
                    ->description('Tulis kabar desa dengan bahasa yang jelas dan ringkas. Ringkasan tampil pada kartu beranda.')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Berita')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state, string $operation) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            })
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->validationMessages(['regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.'])
                            ->helperText('Alamat halaman, misalnya: jadwal-layanan-desember.'),
                        Forms\Components\TextInput::make('kategori')
                            ->label('Kategori')
                            ->maxLength(50)
                            ->datalist(fn (): array => Berita::query()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori')->all())
                            ->helperText('Contoh: Pengumuman, Pelayanan, Panduan, Kegiatan.'),
                        Forms\Components\Textarea::make('ringkasan')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('Muncul pada kartu berita dan hasil pencarian.')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('isi')
                            ->label('Isi Berita')
                            ->rows(12)
                            ->required()
                            ->helperText('Pisahkan paragraf dengan satu baris kosong.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Publikasi')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options(['draf' => 'Draf', 'terbit' => 'Terbit'])
                            ->default('draf')
                            ->required()
                            ->native(false),
                        Forms\Components\DatePicker::make('tanggal_terbit')
                            ->label('Tanggal Terbit')
                            ->default(now())
                            ->displayFormat('d M Y')
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('penulis')
                            ->label('Penulis')
                            ->maxLength(100)
                            ->default(fn (): string => auth()->user()?->name ?? 'Admin Desa'),
                        Forms\Components\Toggle::make('unggulan')
                            ->label('Jadikan berita utama')
                            ->helperText('Tampil lebih besar pada halaman berita.')
                            ->default(false),
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Gambar Berita')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['16:9', '4:3', '1:1', '4:5', '3:4', '9:16', null])
                            ->disk('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => OptimasiGambarBerita::simpan($file))
                            ->maxSize(3072)
                            ->helperText('Opsional. Foto mendatar (lanskap) maupun tegak (potret) bisa dipakai dan tampil utuh. Maksimal 3 MB; otomatis diperkecil ke 1600 px dan disimpan sebagai WebP.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal_terbit', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->disk('public')
                    ->height(44)
                    ->width(66)
                    ->defaultImageUrl(asset('img/berita-placeholder.svg')),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->wrap()
                    ->weight('semibold')
                    ->width('300px'),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-')
                    ->width('125px'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'terbit' ? 'Terbit' : 'Draf')
                    ->color(fn (string $state): string => $state === 'terbit' ? 'success' : 'warning')
                    ->width('90px'),
                Tables\Columns\IconColumn::make('unggulan')
                    ->label('Utama')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->width('70px'),
                Tables\Columns\TextColumn::make('tanggal_terbit')
                    ->label('Terbit')
                    ->date('d M Y')
                    ->sortable()
                    ->width('100px'),
                Tables\Columns\TextColumn::make('penulis')
                    ->label('Penulis')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(['draf' => 'Draf', 'terbit' => 'Terbit']),
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(fn (): array => Berita::query()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori', 'kategori')->all()),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton()
                    ->tooltip('Ubah berita'),
                Tables\Actions\DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Hapus berita')
                    ->modalHeading('Hapus berita ini?')
                    ->modalDescription('Berita yang dihapus tidak dapat ditampilkan lagi di portal masyarakat.')
                    ->modalSubmitActionLabel('Ya, hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading('Hapus berita yang dipilih?')
                        ->modalDescription('Berita yang dihapus tidak dapat ditampilkan lagi di portal masyarakat.')
                        ->modalSubmitActionLabel('Ya, hapus'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}
