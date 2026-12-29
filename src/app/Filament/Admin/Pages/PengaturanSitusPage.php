<?php

namespace App\Filament\Admin\Pages;

use App\Models\PengaturanSitus;
use App\Support\OptimasiGambar;
use App\Support\PenyimpananPublik;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PengaturanSitusPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?string $slug = 'pengaturan-situs';

    protected static string $view = 'filament.admin.pages.pengaturan-situs';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** Sementara berbasis role. Nanti dialihkan ke permission Shield. */
    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'super_admin']) ?? false;
    }

    public function mount(): void
    {
        $pengaturan = PengaturanSitus::ambil();

        $this->form->fill([
            ...$pengaturan->attributesToArray(),
            'pengumuman' => $pengaturan->daftarPengumuman(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Situs')
                    ->description('Tampil pada header, halaman login, dan judul panel.')
                    ->schema([
                        Forms\Components\TextInput::make('nama_situs')
                            ->label('Nama Situs')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tagline')
                            ->label('Tagline')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['1:1', '16:9', '4:3', null])
                            ->disk('public')
                            ->directory('situs')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imagePreviewHeight('130')
                            ->helperText('Maksimal 2 MB. Dipakai juga sebagai ikon tab browser.'),
                        Forms\Components\FileUpload::make('favicon')
                            ->label('Favicon')
                            ->disk('public')
                            ->directory('situs')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'])
                            ->maxSize(1024)
                            ->imagePreviewHeight('56')
                            ->helperText('Ikon tab browser. Disarankan PNG/SVG persegi. Bila kosong, logo dipakai sebagai favicon.')
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('foto_beranda')
                            ->label('Foto Beranda')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios(['16:9', '4:3', '1:1', null])
                            ->disk('public')
                            ->directory('situs')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imagePreviewHeight('160')
                            ->helperText('Foto kantor balai desa pada bagian atas beranda.'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Peta dan Lokasi')
                    ->description('Atur peta yang tampil di halaman profil dan tombol buka Google Maps.')
                    ->schema([
                        Forms\Components\Textarea::make('google_maps_embed')
                            ->label('Kode Semat Google Maps')
                            ->rows(4)
                            ->placeholder('<iframe src="https://www.google.com/maps/embed?pb=..."></iframe>')
                            ->helperText('Untuk peta yang tampil di beranda dan profil. Di Google Maps pilih Bagikan → Sematkan peta, lalu tempel seluruh kode iframe di sini. Hanya alamat https://www.google.com/maps/embed yang dipakai.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('google_maps_url')
                            ->label('Tautan Google Maps')
                            ->url()
                            ->maxLength(2048)
                            ->prefixIcon('heroicon-m-map-pin')
                            ->placeholder('https://maps.app.goo.gl/...')
                            ->helperText('Untuk tombol “Buka di Google Maps”. Tempel tautan bagikan yang mengarah langsung ke kantor desa. Bila kosong, sistem memakai koordinat sematan atau alamat kantor.')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Instansi dan Kontak')
                    ->schema([
                        Forms\Components\TextInput::make('nama_instansi')
                            ->label('Nama Instansi')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_pos')
                            ->label('Kode Pos')
                            ->maxLength(10),
                        Forms\Components\Textarea::make('alamat_kantor')
                            ->label('Alamat Kantor')
                            ->rows(2)
                            ->helperText('Tampil di header, beranda, profil desa, dan halaman masuk.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('telepon')
                            ->label('Telepon')
                            ->maxLength(30),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->maxLength(30),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('jam_layanan')
                            ->label('Jam Layanan')
                            ->rows(4)
                            ->helperText('Satu baris untuk setiap hari atau kelompok hari.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Konten Beranda')
                    ->schema([
                        Forms\Components\TextInput::make('judul_hero')
                            ->label('Judul Utama')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('deskripsi_hero')
                            ->label('Deskripsi Utama')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('pengumuman')
                            ->label('Pengumuman Pelayanan (Info Berjalan)')
                            ->simple(
                                Forms\Components\TextInput::make('isi')
                                    ->label('Isi info')
                                    ->required()
                                    ->maxLength(250),
                            )
                            ->defaultItems(0)
                            ->maxItems(10)
                            ->reorderable()
                            ->addActionLabel('Tambah info')
                            ->helperText('Tampil pada pita Info di beranda. Bila lebih dari satu, info berjalan bergantian.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('judul_informasi')
                            ->label('Judul Informasi Penting')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('isi_informasi')
                            ->label('Isi Informasi Penting')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('struktur_organisasi')
                            ->label('Struktur Pelayanan Desa')
                            ->schema([
                                Forms\Components\Select::make('tingkat')
                                    ->label('Tingkat / Posisi Bagan')
                                    ->options([
                                        'puncak' => 'Puncak (Kepala Desa)',
                                        'wakil' => 'Wakil (data lama)',
                                        'unit' => 'Unit / Seksi / Petugas',
                                    ])
                                    ->default('unit')
                                    ->native(false)
                                    ->helperText('Posisi utama ditentukan dari nama jabatan baku di bawah. Pilihan ini dipakai untuk data lama: entri bertanda Puncak yang jabatannya belum dikenali tetap masuk ke slot Kepala Desa, sedangkan Wakil ditampilkan pada kelompok unit tambahan.'),
                                Forms\Components\TextInput::make('jabatan')
                                    ->label('Jabatan / Unit')
                                    ->required()
                                    ->maxLength(100),
                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Pejabat')
                                    ->maxLength(100)
                                    ->helperText('Boleh dikosongkan.'),
                                Forms\Components\FileUpload::make('foto')
                                    ->label('Foto Pejabat')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios(['4:3', '3:2', '1:1', null])
                                    ->disk('public')
                                    ->directory('struktur')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => OptimasiGambar::simpan($file, 'struktur', 1000, 82))
                                    ->maxSize(3072)
                                    ->helperText('Opsional. Foto tampil besar dan persegi panjang; rasio 4:3 disarankan. Maksimal 3 MB, otomatis diperkecil dan disimpan sebagai WebP.'),
                                Forms\Components\Select::make('ikon')
                                    ->label('Ikon Bila Tanpa Foto')
                                    ->options([
                                        'pengguna' => 'Pengguna',
                                        'dokumen' => 'Dokumen',
                                        'perisai' => 'Perisai',
                                        'bantuan' => 'Bantuan',
                                        'layanan' => 'Layanan',
                                        'keluarga' => 'Keluarga',
                                    ])
                                    ->default('dokumen')
                                    ->native(false),
                                Forms\Components\Textarea::make('deskripsi')
                                    ->label('Deskripsi Singkat')
                                    ->rows(2)
                                    ->helperText('Tampil sebagai penjelasan singkat di bawah nama.')
                                    ->columnSpanFull(),
                            ])
                            ->itemLabel(fn (array $state): ?string => trim(($state['jabatan'] ?? '').(filled($state['nama'] ?? null) ? ' — '.$state['nama'] : '')) ?: null)
                            ->collapsible()
                            ->reorderable()
                            ->minItems(1)
                            ->maxItems(30)
                            ->addActionLabel('Tambah pejabat atau unit')
                            ->helperText('Nama jabatan baku seperti Kepala Desa, Sekretaris Desa, Kaur Keuangan, Kaur Umum, Kaur Perencanaan, Kepala Seksi Pelayanan, Staff Pelayanan, Kepala Seksi Kesejahteraan, Kepala Seksi Pemerintahan, dan Kepala Dusun 1–6 otomatis ditempatkan pada posisinya di bagan. Posisi inti selalu tampil meski kosong; Kepala Dusun hanya tampil bila ditambahkan di daftar ini, sehingga jumlahnya mengikuti data. Petugas Loket dan Sekretariat Desa tetap dikenali sebagai sebutan lama. Jabatan lain ditampilkan sebagai unit tambahan. Nama, foto, dan uraian boleh dikosongkan.')
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('langkah_alur')
                            ->label('Langkah Alur Pelayanan')
                            ->schema([
                                Forms\Components\TextInput::make('judul')
                                    ->label('Judul Langkah')
                                    ->required()
                                    ->maxLength(100),
                                Forms\Components\Textarea::make('deskripsi')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(2),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['judul'] ?? null)
                            ->collapsible()
                            ->reorderable()
                            ->minItems(1)
                            ->maxItems(6)
                            ->addActionLabel('Tambah langkah')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('catatan_pengambilan')
                            ->label('Catatan Pengambilan Surat')
                            ->rows(3)
                            ->helperText('Tampil pada permohonan berstatus Siap Diambil.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('teks_footer')
                            ->label('Teks Hak Cipta Footer')
                            ->maxLength(255)
                            ->helperText('Baris paling bawah di semua halaman. Tanpa menulis tahun, tahun berjalan ditambahkan otomatis.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data['pengumuman'] = implode("\n", $data['pengumuman'] ?? []) ?: null;

        $pengaturan = PengaturanSitus::query()->first() ?? new PengaturanSitus;
        $berkasLama = $pengaturan->only(['logo', 'favicon', 'foto_beranda']);
        $fotoStrukturLama = collect($pengaturan->struktur_organisasi ?? [])
            ->pluck('foto')->filter(fn ($jalur) => is_string($jalur) && $jalur !== '')->unique();

        $pengaturan->fill($data)->save();
        PengaturanSitus::lupakan();

        // Ganti logo/favicon/foto berarti berkas lama tidak lagi dirujuk halaman mana pun.
        foreach ($berkasLama as $kolom => $jalur) {
            if (filled($jalur) && $pengaturan->{$kolom} !== $jalur) {
                PenyimpananPublik::hapus($jalur);
            }
        }

        $fotoStrukturBaru = collect($pengaturan->struktur_organisasi ?? [])
            ->pluck('foto')->filter(fn ($jalur) => is_string($jalur) && $jalur !== '')->unique();

        foreach ($fotoStrukturLama->diff($fotoStrukturBaru) as $jalur) {
            PenyimpananPublik::hapus($jalur);
        }

        Notification::make()
            ->success()
            ->title('Pengaturan situs disimpan')
            ->send();
    }
}
