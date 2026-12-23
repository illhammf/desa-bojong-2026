<?php

namespace App\Services;

use App\Models\KodeOtpKataSandi;
use App\Models\User;
use App\Notifications\KodeOtpKataSandiNotification;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Pemulihan akun lewat kode OTP email.
 * - Kode 6 digit berlaku 10 menit, hanya satu kali pakai, dan disimpan sebagai hash.
 * - Permintaan selalu dijawab tanpa membocorkan apakah email terdaftar.
 * - Percobaan salah per kode dibatasi 5 kali; minta kode baru untuk melanjutkan.
 */
class PemulihanAkunService
{
    public const PANJANG_KODE = 6;

    public const BERLAKU_MENIT = 10;

    public const MAKS_PERCOBAAN = 5;

    public const PESAN_KODE_SALAH = 'Kode OTP tidak sesuai atau sudah kedaluwarsa. Periksa kembali kode dari email Anda atau minta kode baru.';

    public const PESAN_DIKIRIM = 'Jika alamat email tersebut terdaftar, kode OTP 6 digit sudah kami kirim. Periksa kotak masuk dan folder spam.';

    /**
     * Membuat dan mengirim kode OTP bila akun aktif dengan peran dikenal.
     * Mengembalikan true bila email benar-benar dikirim, tanpa mengubah respons publik.
     */
    public function mintaKode(string $email, ?string $ip = null): bool
    {
        $email = Str::lower(trim($email));

        $user = User::where('email', $email)->first();

        if (! $user || ! $user->isAktif() || ! $user->hasAnyRole(array_keys(PenggunaService::LABEL))) {
            return false;
        }

        $kode = str_pad((string) random_int(0, (10 ** self::PANJANG_KODE) - 1), self::PANJANG_KODE, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($email, $kode, $ip): void {
            KodeOtpKataSandi::where('email', $email)
                ->whereNull('dipakai_pada')
                ->update(['dipakai_pada' => now()]);

            KodeOtpKataSandi::create([
                'email' => $email,
                'kode_hash' => Hash::make($kode),
                'kedaluwarsa_pada' => now()->addMinutes(self::BERLAKU_MENIT),
                'percobaan' => 0,
                'ip_permintaan' => $ip,
            ]);
        });

        try {
            $user->notify(new KodeOtpKataSandiNotification($kode, self::BERLAKU_MENIT));
        } catch (Throwable $galat) {
            report($galat);

            return false;
        }

        return true;
    }

    /**
     * Memverifikasi kode OTP dan mengganti kata sandi akun.
     *
     * @throws ValidationException
     */
    public function verifikasi(string $email, string $kode, string $kataSandi): User
    {
        $email = Str::lower(trim($email));
        $kode = trim($kode);

        $user = User::where('email', $email)->first();
        $otp = KodeOtpKataSandi::query()
            ->where('email', $email)
            ->whereNull('dipakai_pada')
            ->latest('id')
            ->first();

        if (! $user || ! $user->isAktif() || ! $user->hasAnyRole(array_keys(PenggunaService::LABEL)) || ! $otp) {
            throw ValidationException::withMessages(['kode' => self::PESAN_KODE_SALAH]);
        }

        if ($otp->kedaluwarsa_pada->isPast()) {
            throw ValidationException::withMessages(['kode' => self::PESAN_KODE_SALAH]);
        }

        if ($otp->percobaan >= self::MAKS_PERCOBAAN) {
            throw ValidationException::withMessages(['kode' => 'Terlalu banyak percobaan kode OTP. Minta kode OTP baru untuk melanjutkan.']);
        }

        if (! Hash::check($kode, $otp->kode_hash)) {
            $otp->increment('percobaan');

            throw ValidationException::withMessages(['kode' => self::PESAN_KODE_SALAH]);
        }

        DB::transaction(function () use ($otp, $user, $kataSandi): void {
            $terkunci = KodeOtpKataSandi::query()->whereKey($otp->id)->lockForUpdate()->first();

            if (! $terkunci || $terkunci->dipakai_pada !== null || $terkunci->kedaluwarsa_pada->isPast()) {
                throw ValidationException::withMessages(['kode' => self::PESAN_KODE_SALAH]);
            }

            $terkunci->forceFill(['dipakai_pada' => now()])->save();

            $user->forceFill([
                'password' => Hash::make($kataSandi),
                'remember_token' => Str::random(60),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            KodeOtpKataSandi::query()
                ->where('email', $user->email)
                ->whereKeyNot($terkunci->id)
                ->whereNull('dipakai_pada')
                ->update(['dipakai_pada' => now()]);
        });

        event(new PasswordReset($user));

        return $user;
    }
}
