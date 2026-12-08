<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JenisLayanan extends Model
{
    use LogsActivity;

    protected $table = 'jenis_layanan';

    protected $fillable = ['kode', 'nama_layanan', 'kategori', 'foto', 'deskripsi', 'estimasi_waktu', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Foto lama tidak lagi dirujuk setelah diganti atau layanan dihapus.
        static::updated(function (JenisLayanan $layanan) {
            if ($layanan->wasChanged('foto') && filled($layanan->getOriginal('foto'))) {
                Storage::disk('public')->delete($layanan->getOriginal('foto'));
            }
        });

        static::deleted(function (JenisLayanan $layanan) {
            if (filled($layanan->foto)) {
                Storage::disk('public')->delete($layanan->foto);
            }
        });
    }

    public function fotoUrl(): ?string
    {
        return filled($this->foto) ? Storage::disk('public')->url($this->foto) : null;
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function persyaratan(): HasMany
    {
        return $this->hasMany(Persyaratan::class, 'jenis_layanan_id')->orderBy('urutan');
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class, 'jenis_layanan_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Layanan')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $e): string => match ($e) {
                'created' => 'Layanan dibuat',
                'updated' => 'Layanan diperbarui',
                'deleted' => 'Layanan dihapus',
                default => $e,
            });
    }
}
