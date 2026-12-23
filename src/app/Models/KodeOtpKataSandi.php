<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Kode OTP pemulihan akun. Kode asli tidak pernah disimpan; hanya hash-nya.
 *
 * @property int $id
 * @property string $email
 * @property string $kode_hash
 * @property Carbon $kedaluwarsa_pada
 * @property int $percobaan
 * @property Carbon|null $dipakai_pada
 * @property string|null $ip_permintaan
 */
class KodeOtpKataSandi extends Model
{
    protected $table = 'kode_otp_kata_sandi';

    protected $fillable = [
        'email',
        'kode_hash',
        'kedaluwarsa_pada',
        'percobaan',
        'dipakai_pada',
        'ip_permintaan',
    ];

    protected $hidden = [
        'kode_hash',
    ];

    protected function casts(): array
    {
        return [
            'kedaluwarsa_pada' => 'datetime',
            'dipakai_pada' => 'datetime',
            'percobaan' => 'integer',
        ];
    }
}
