<?php

namespace App\Support;

use App\Services\PenggunaService;
use Filament\Actions\DeleteAction as AksiHapusHalaman;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\DeleteAction as AksiHapusBaris;
use Filament\Tables\Actions\DeleteBulkAction as AksiHapusMassal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

/**
 * Empat peran inti dipakai langsung oleh kode (canAccessPanel, AlurStatusService, PenggunaService), sehingga tidak
 * boleh dihapus. Model sudah menolaknya lewat event (ValidationException) bagi pemanggil non-antarmuka. Kelas ini
 * memastikan pengguna panel MENDAPAT PESAN yang terlihat: aksi Hapus dibatalkan lebih dulu dengan notifikasi, sehingga
 * penolakan tidak lagi diam (pesan galat berkunci yang tidak cocok dengan kolom formulir tidak pernah tampil).
 */
class PelindungPeranInti
{
    public static function daftarkan(): void
    {
        AksiHapusHalaman::configureUsing(fn (AksiHapusHalaman $aksi) => $aksi->before(
            fn (AksiHapusHalaman $aksi, Model $record) => static::periksa($aksi, collect([$record]))
        ));

        AksiHapusBaris::configureUsing(fn (AksiHapusBaris $aksi) => $aksi->before(
            fn (AksiHapusBaris $aksi, Model $record) => static::periksa($aksi, collect([$record]))
        ));

        AksiHapusMassal::configureUsing(fn (AksiHapusMassal $aksi) => $aksi->before(
            fn (AksiHapusMassal $aksi, Collection $records) => static::periksa($aksi, $records)
        ));
    }

    /** Membatalkan aksi hapus bila ada peran inti di dalamnya (semua atau tidak sama sekali). */
    public static function periksa(object $aksi, Collection $daftar): void
    {
        $inti = $daftar
            ->filter(fn ($rekaman) => $rekaman instanceof Role && array_key_exists($rekaman->name, PenggunaService::LABEL))
            ->pluck('name')
            ->values();

        if ($inti->isEmpty()) {
            return;
        }

        Notification::make()
            ->danger()
            ->title('Peran inti tidak dapat dihapus')
            ->body('Peran ' . $inti->implode(', ') . ' dipakai langsung oleh sistem. Tidak ada peran yang dihapus.')
            ->persistent()
            ->send();

        $aksi->cancel();
    }
}
