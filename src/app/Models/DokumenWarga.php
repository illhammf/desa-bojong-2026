<?php

namespace App\Models;

use App\Enums\JenisDokumenWarga;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dokumen pribadi warga (KTP, KK, akta, dan sebagainya) yang disimpan pada
 * disk privat. Berkas hanya dapat diunduh pemiliknya melalui rute ber-otorisasi.
 */
class DokumenWarga extends Model
{
    protected $table = 'dokumen_warga';

    protected $fillable = [
        'user_id', 'jenis_dokumen', 'label', 'nomor_dokumen', 'nama_file',
        'lokasi_file', 'tipe_file', 'ukuran_file', 'hash_berkas', 'tanggal_berakhir',
    ];

    protected $casts = [
        'jenis_dokumen' => JenisDokumenWarga::class,
        'tanggal_berakhir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenis(): JenisDokumenWarga
    {
        return $this->jenis_dokumen instanceof JenisDokumenWarga
            ? $this->jenis_dokumen
            : JenisDokumenWarga::Lainnya;
    }

    public function url(): string
    {
        return route('berkas.tampil', $this);
    }

    public function ukuranTampil(): string
    {
        $kb = (int) ceil(((int) $this->ukuran_file) / 1024);

        return $kb >= 1024
            ? number_format($kb / 1024, 1, ',', '.').' MB'
            : number_format($kb, 0, ',', '.').' KB';
    }
}
