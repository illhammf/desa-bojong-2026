<?php

namespace App\Models;

use App\Support\OptimasiGambarBerita;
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

        // Ganti gambar lewat panel: berkas lama beserta kartunya tidak boleh tertinggal.
        static::updated(function (Berita $berita) {
            if (! $berita->wasChanged('gambar')) {
                return;
            }

            $lama = $berita->getOriginal('gambar');

            if (filled($lama) && $lama !== $berita->gambar) {
                Storage::disk('public')->delete([
                    $lama,
                    OptimasiGambarBerita::jalurKartu($lama),
                ]);
            }
        });

        // Jangan tinggalkan gambar yatim di disk publik saat berita dihapus.
        static::deleting(function (Berita $berita) {
            if (filled($berita->gambar)) {
                Storage::disk('public')->delete([
                    $berita->gambar,
                    OptimasiGambarBerita::jalurKartu($berita->gambar),
                ]);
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

    /** Versi kecil untuk kartu dan daftar samping; jatuh kembali ke gambar utama bila belum ada. */
    public function gambarKartuUrl(): ?string
    {
        if (blank($this->gambar)) {
            return null;
        }

        $kartu = OptimasiGambarBerita::jalurKartu($this->gambar);

        return $kartu !== $this->gambar && Storage::disk('public')->exists($kartu)
            ? Storage::disk('public')->url($kartu)
            : $this->gambarUrl();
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
