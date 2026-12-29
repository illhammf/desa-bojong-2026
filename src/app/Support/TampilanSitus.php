<?php

namespace App\Support;

use App\Models\PengaturanSitus;

/**
 * Pembungkus tampilan atas PengaturanSitus untuk halaman publik: seluruh teks header, footer, dan panel samping
 * bersumber dari pengaturan yang dapat diubah Administrator, dan setiap isian boleh kosong.
 *
 * @property-read string|null $nama_situs
 * @property-read string|null $tagline
 * @property-read string|null $nama_instansi
 * @property-read string|null $alamat_kantor
 * @property-read string|null $kode_pos
 * @property-read string|null $telepon
 * @property-read string|null $whatsapp
 * @property-read string|null $email
 * @property-read string|null $catatan_pengambilan
 * @property-read string|null $teks_footer
 */
class TampilanSitus
{
    public function __construct(private PengaturanSitus $model) {}

    public static function saatIni(): self
    {
        return new self(PengaturanSitus::ambil());
    }

    public function __get(string $nama): mixed
    {
        return $this->model->getAttribute($nama);
    }

    public function __isset(string $nama): bool
    {
        return $this->model->getAttribute($nama) !== null;
    }

    /**
     * Jam layanan tiap baris "Hari: jam" menjadi pasangan [hari, jam]; baris tanpa titik dua dikembalikan utuh.
     *
     * @return list<array{0: string, 1: string}>
     */
    public function jam(): array
    {
        $hasil = [];

        foreach (preg_split('/\R/u', trim((string) $this->model->jam_layanan)) ?: [] as $baris) {
            $baris = trim($baris);

            if ($baris === '') {
                continue;
            }

            $pecah = explode(':', $baris, 2);
            $hasil[] = count($pecah) === 2 ? [trim($pecah[0]), trim($pecah[1])] : [$baris, ''];
        }

        return $hasil;
    }

    /** Ringkasan satu baris untuk bilah atas, misalnya "Senin - Kamis: 08.00 - 15.00 WIB". */
    public function ringkasJam(): string
    {
        $pertama = $this->jam()[0] ?? null;

        return $pertama ? trim($pertama[0].($pertama[1] !== '' ? ': '.$pertama[1] : '')) : '';
    }

    public function kontak(): string
    {
        return collect([$this->model->telepon, $this->model->whatsapp])->filter()->implode(' / ');
    }

    public function logoUrl(): ?string
    {
        return $this->model->logoUrl();
    }

    public function faviconUrl(): ?string
    {
        return $this->model->faviconUrl();
    }

    public function fotoUrl(): ?string
    {
        return $this->model->fotoUrl();
    }

    public function petaEmbedUrl(): ?string
    {
        return $this->model->petaEmbedUrl();
    }

    public function petaUrl(): string
    {
        return $this->model->petaUrl();
    }

    public function whatsappUrl(): ?string
    {
        return $this->model->whatsappUrl();
    }

    /** @return list<string> */
    public function daftarPengumuman(): array
    {
        return $this->model->daftarPengumuman();
    }

    public function hakCipta(): string
    {
        return $this->model->hakCipta();
    }

    /** @return list<array<string, mixed>> */
    public function struktur(): array
    {
        return $this->model->strukturTampil();
    }
}
