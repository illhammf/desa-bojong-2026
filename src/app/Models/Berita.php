<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Berita extends Model
{
    use LogsActivity;

    protected $table = 'berita';

    protected $fillable = [
        'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'gambar',
        'penulis', 'status', 'tanggal_terbit', 'unggulan',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'unggulan' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Berita $berita) {
            if (blank($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }
        });

        // Jangan tinggalkan gambar yatim di disk publik saat berita dihapus.
        static::deleting(function (Berita $berita) {
            if (filled($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Hanya berita terbit yang boleh tampil di halaman publik. */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit')
            ->whereNotNull('tanggal_terbit')
            ->whereDate('tanggal_terbit', '<=', now()->toDateString());
    }

    public function gambarUrl(): ?string
    {
        return filled($this->gambar) ? Storage::disk('public')->url($this->gambar) : null;
    }

    public function kategoriTampil(): string
    {
        return $this->kategori ?: 'Kabar Desa';
    }

    /** Ikon ringkas yang mewakili kategori berita pada kartu tanpa gambar. */
    public function ikonKategori(): string
    {
        return match (mb_strtolower((string) $this->kategori)) {
            'pengumuman' => 'informasi',
            'pelayanan' => 'layanan',
            'panduan' => 'dokumen',
            'kegiatan' => 'kalender',
            default => 'informasi',
        };
    }

    public function ringkasanTampil(int $panjang = 155): string
    {
        $teks = trim((string) ($this->ringkasan ?: strip_tags((string) $this->isi)));

        return Str::limit($teks, $panjang);
    }

    public function tanggalTampil(string $format = 'd F Y'): string
    {
        return $this->tanggal_terbit
            ? $this->tanggal_terbit->locale('id')->translatedFormat($format)
            : '-';
    }

    public function penulisTampil(): string
    {
        return $this->penulis ?: 'Admin Desa';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Berita')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $e): string => match ($e) {
                'created' => 'Berita dibuat',
                'updated' => 'Berita diperbarui',
                'deleted' => 'Berita dihapus',
                default => $e,
            });
    }
}
