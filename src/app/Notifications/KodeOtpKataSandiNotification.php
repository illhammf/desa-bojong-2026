<?php

namespace App\Notifications;

use App\Models\PengaturanSitus;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Kirim kode OTP 6 digit untuk pemulihan akun lewat email. */
class KodeOtpKataSandiNotification extends Notification
{
    public function __construct(
        public readonly string $kode,
        public readonly int $berlakuMenit = 10,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $situs = PengaturanSitus::ambil();
        $namaSitus = $situs->nama_situs ?: 'Portal Desa Bojong';

        return (new MailMessage)
            ->subject('Kode OTP Pemulihan Akun — '.$namaSitus)
            ->view('emails.kode-otp-kata-sandi', [
                'kode' => $this->kode,
                'berlakuMenit' => $this->berlakuMenit,
                'nama' => $notifiable->name ?? '',
                'namaSitus' => $namaSitus,
                'namaInstansi' => $situs->nama_instansi ?: 'Pemerintah Desa Bojong',
                'telepon' => $situs->telepon,
            ]);
    }
}
