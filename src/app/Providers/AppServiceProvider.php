<?php

namespace App\Providers;

use App\Models\JenisLayanan;
use App\Models\Permohonan;
use App\Models\Persyaratan;
use App\Models\User;
use App\Policies\AksesPermohonanPolicy;
use App\Policies\AkunPolicy;
use App\Policies\KelolaLayananPolicy;
use App\Policies\LogAktivitasPolicy;
use App\Policies\PersyaratanPolicy;
use App\Services\PenggunaService;
use App\Support\PelindungPeranInti;
use Filament\Actions\MountableAction;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // S3 biasa dengan nama driver lain; alasannya ada di disk 'livewire' pada config/filesystems.php.
        Storage::extend('s3-sementara', fn ($app, array $config) => Storage::createS3Driver(
            array_merge($config, ['driver' => 's3']),
        ));

        Gate::policy(Activity::class, LogAktivitasPolicy::class);
        // Eksplisit agar tidak tertimpa berkas UserPolicy hasil generate Shield.
        Gate::policy(User::class, AkunPolicy::class);
        Gate::policy(JenisLayanan::class, KelolaLayananPolicy::class);
        Gate::policy(Persyaratan::class, PersyaratanPolicy::class);
        Gate::policy(Permohonan::class, AksesPermohonanPolicy::class);

        // Empat peran inti dipakai langsung oleh kode (canAccessPanel, AlurStatusService, PenggunaService).
        // Menghapus atau mengganti namanya akan merusak sistem, jadi dilarang dari mana pun.
        Role::deleting(function (Role $role) {
            if (in_array($role->name, array_keys(PenggunaService::LABEL), true)) {
                $pesan = "Peran {$role->name} adalah peran inti sistem dan tidak dapat dihapus.";

                // Kunci ganda: 'name' untuk pemanggil non-antarmuka, 'data.name' agar tampil pada kolom Nama formulir Filament.
                throw ValidationException::withMessages(['name' => $pesan, 'data.name' => $pesan]);
            }
        });

        Role::updating(function (Role $role) {
            $asli = (string) $role->getOriginal('name');

            if ($role->isDirty('name') && in_array($asli, array_keys(PenggunaService::LABEL), true)) {
                $pesan = "Nama peran {$asli} adalah peran inti sistem dan tidak dapat diubah.";

                throw ValidationException::withMessages(['name' => $pesan, 'data.name' => $pesan]);
            }
        });

        // Penolakan hapus peran inti pada panel ditampilkan sebagai notifikasi (aksi dibatalkan lebih dulu).
        PelindungPeranInti::daftarkan();
        Page::formActionsAlignment(Alignment::Right);
        Notifications::alignment(Alignment::End);
        Notifications::verticalAlignment(VerticalAlignment::End);
        Page::$reportValidationErrorUsing = function (ValidationException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();
        };
        MountableAction::configureUsing(function (MountableAction $action) {
            $action->modalFooterActionsAlignment(Alignment::Right);
        });

        // Disk publik produksi S3 memakai throw => true. Pembacaan ukuran/tipe
        // berkas pratinjau tidak boleh membuat halaman panel gagal dimuat.
        FileUpload::configureUsing(function (FileUpload $component): void {
            // Paket joshembling/image-optimizer mengganti BaseFileUpload bawaan lewat alias
            // sehingga fetchFileInformation() tidak tersedia. Ganti kait hidrasi dan pratinjau
            // di sini agar pemeriksaan berkas S3 yang gagal tidak membuat halaman 500.
            $component->afterStateHydrated(static function (BaseFileUpload $component, string|array|null $state): void {
                if (blank($state)) {
                    $component->state([]);

                    return;
                }

                $files = collect(Arr::wrap($state))
                    ->filter(fn ($file): bool => is_string($file) && trim($file) !== '')
                    ->mapWithKeys(fn (string $file): array => [((string) Str::uuid()) => $file])
                    ->all();

                $component->state($files);
            });

            $component->getUploadedFileUsing(static function (BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                try {
                    $storage = $component->getDisk();
                    $shouldFetch = $component->shouldFetchFileInformation();

                    if ($shouldFetch && ! $storage->exists($file)) {
                        return null;
                    }

                    $url = null;

                    if ($component->getVisibility() === 'private') {
                        try {
                            $url = $storage->temporaryUrl($file, now()->addMinutes(5));
                        } catch (Throwable) {
                            // Driver ini tidak mendukung URL sementara.
                        }
                    }

                    $url ??= $storage->url($file);

                    $size = 0;
                    $type = null;

                    if ($shouldFetch) {
                        try {
                            $size = $storage->size($file);
                        } catch (Throwable) {
                            // Abaikan metadata yang gagal dibaca; pratinjau tetap tampil.
                        }

                        try {
                            $type = $storage->mimeType($file);
                        } catch (Throwable) {
                            // Abaikan metadata yang gagal dibaca; pratinjau tetap tampil.
                        }
                    }

                    return [
                        'name' => ($component->isMultiple() ? ($storedFileNames[$file] ?? null) : $storedFileNames) ?? basename($file),
                        'size' => $size,
                        'type' => $type,
                        'url' => $url,
                    ];
                } catch (Throwable) {
                    return null;
                }
            });
        }, isImportant: true);
    }
}
