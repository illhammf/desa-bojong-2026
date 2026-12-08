<?php

namespace App\Notifications;

use App\Models\PengaturanSitus;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /** @param mixed $notifiable */
    public function toMail($notifiable): MailMessage
    {
        $namaSitus = PengaturanSitus::ambil()->nama_situs ?: 'Portal Desa Bojong';
        $tautan = route('reset-kata-sandi', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — '.$namaSitus)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun portal Anda.')
            ->action('Atur Kata Sandi Baru', $tautan)
            ->line('Tautan ini berlaku selama 60 menit. Abaikan email ini bila Anda tidak meminta pengaturan ulang.')
            ->line('Demi keamanan, jangan bagikan tautan ini kepada siapa pun.')
            ->salutation('Salam, '.$namaSitus);
    }
}
