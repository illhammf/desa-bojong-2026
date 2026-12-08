<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory,HasRoles, Notifiable;

    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'avatar_url',
        'name',
        'email',
        'google_id',
        'email_verified_at',
        'no_hp',
        'status_akun',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if ($url = $this->avatarUrl()) {
            return $url;
        }

        // Avatar lokal berisi inisial: tidak bergantung pada layanan pihak ketiga
        // dan tetap tampil saat perangkat sedang luring.
        $kata = preg_split('/\s+/u', trim((string) $this->name)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $kataNama) {
            $inisial .= mb_strtoupper(mb_substr($kataNama, 0, 1));
        }

        $inisial = $inisial !== '' ? e($inisial) : '?';

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="250" height="250" viewBox="0 0 250 250">
            <rect width="250" height="250" rx="125" fill="#3b1f5e"/>
            <text x="125" y="129" fill="#ffffff" font-family="Arial, sans-serif" font-size="92" font-weight="700" text-anchor="middle" dominant-baseline="middle">{$inisial}</text>
        </svg>
        SVG;

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public function avatarUrl(): ?string
    {
        return filled($this->avatar_url) ? Storage::disk('public')->url($this->avatar_url) : null;
    }

    /** Foto profil publik, atau null bila warga belum mengunggahnya. */
    public function inisial(): string
    {
        $kata = preg_split('/\s+/u', trim((string) $this->name)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $potongan) {
            $inisial .= mb_strtoupper(mb_substr($potongan, 0, 1));
        }

        return $inisial !== '' ? $inisial : '?';
    }

    /** Profil tambahan per peran (SRS 6.3). Super Admin tidak punya tabel profil. */
    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'user_id');
    }

    public function petugas(): HasOne
    {
        return $this->hasOne(Petugas::class, 'user_id');
    }

    public function masyarakat(): HasOne
    {
        return $this->hasOne(Masyarakat::class, 'user_id');
    }

    public function dokumenWarga(): HasMany
    {
        return $this->hasMany(DokumenWarga::class)->latest('id');
    }

    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }

    /** Notifikasi kata sandi memakai template Bahasa Indonesia dan rute publik. */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /** Panel hanya untuk pengelola yang aktif. Masyarakat ditolak (FR-32). */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAktif()
            && $this->hasAnyRole(['petugas', 'admin', 'super_admin']);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Akun')
            ->logOnly(['name', 'email', 'no_hp', 'status_akun', 'avatar_url'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $e): string => match ($e) {
                'created' => 'Akun dibuat',
                'updated' => 'Akun diperbarui',
                'deleted' => 'Akun dihapus',
                default => $e,
            });
    }
}
