<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode OTP Pemulihan Akun</title>
</head>
<body style="margin:0;padding:0;background:#f5f2f8;font-family:Arial,Helvetica,sans-serif;color:#2b1a3b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f5f2f8;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background:#ffffff;border:1px solid #e6deee;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:26px 28px 18px;background:#3b1f5e;color:#ffffff;">
                            <p style="margin:0 0 4px;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#e9c46a;">{{ $namaSitus }}</p>
                            <h1 style="margin:0;font-size:22px;line-height:1.3;">Kode verifikasi akun Anda</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 28px;">
                            <p style="margin:0 0 12px;font-size:15px;line-height:1.65;">Halo, <strong>{{ $nama }}</strong>!</p>
                            <p style="margin:0 0 18px;font-size:15px;line-height:1.65;">Kami menerima permintaan untuk mengatur ulang kata sandi akun portal Anda. Masukkan kode OTP berikut di halaman verifikasi:</p>

                            <div style="margin:0 0 18px;padding:18px 12px;border:1px dashed #b99bd8;border-radius:12px;background:#faf7ff;text-align:center;">
                                <span style="display:inline-block;font-size:34px;line-height:1;font-weight:700;letter-spacing:10px;color:#3b1f5e;padding-left:10px;">{{ $kode }}</span>
                            </div>

                            <p style="margin:0 0 12px;font-size:14px;line-height:1.65;color:#5c4a6e;">Kode ini berlaku selama <strong>{{ $berlakuMenit }} menit</strong> dan hanya dapat dipakai satu kali.</p>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.65;color:#5c4a6e;">Demi keamanan, jangan bagikan kode OTP ini kepada siapa pun, termasuk petugas desa. Petugas tidak akan pernah meminta kode OTP Anda.</p>
                            <p style="margin:0;font-size:14px;line-height:1.65;color:#5c4a6e;">Bila Anda tidak meminta pengaturan ulang kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px;border-top:1px solid #eee6f4;font-size:12px;line-height:1.6;color:#7d6a8c;">
                            <p style="margin:0 0 4px;">{{ $namaInstansi }}</p>
                            @if (filled($telepon))
                                <p style="margin:0;">Telepon: {{ $telepon }}</p>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
