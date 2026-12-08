<?php

namespace App\Enums;

use Illuminate\Support\Str;

/**
 * Jenis dokumen pribadi yang dapat disimpan warga di Berkas Saya.
 * Dokumen ini dipakai ulang saat mengajukan layanan agar warga tidak perlu
 * mengunggah KTP/KK yang sama berulang kali.
 */
enum JenisDokumenWarga: string
{
    case Ktp = 'ktp';
    case KartuKeluarga = 'kartu_keluarga';
    case AktaKelahiran = 'akta_kelahiran';
    case AktaPerkawinan = 'akta_perkawinan';
    case Npwp = 'npwp';
    case Ijazah = 'ijazah';
    case PasFoto = 'pas_foto';
    case SuratPengantarRt = 'surat_pengantar_rt';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Ktp => 'KTP',
            self::KartuKeluarga => 'Kartu Keluarga (KK)',
            self::AktaKelahiran => 'Akta Kelahiran',
            self::AktaPerkawinan => 'Akta Perkawinan / Buku Nikah',
            self::Npwp => 'NPWP',
            self::Ijazah => 'Ijazah',
            self::PasFoto => 'Pas Foto',
            self::SuratPengantarRt => 'Surat Pengantar RT',
            self::Lainnya => 'Dokumen Lainnya',
        };
    }

    public function ikon(): string
    {
        return match ($this) {
            self::Ktp, self::KartuKeluarga, self::PasFoto => 'penduduk',
            self::AktaKelahiran, self::AktaPerkawinan => 'keluarga',
            self::Npwp, self::Ijazah => 'dokumen',
            self::SuratPengantarRt => 'perisai',
            self::Lainnya => 'dokumen',
        };
    }

    /** @return array<string, string> */
    public static function pilihan(): array
    {
        $hasil = [];

        foreach (self::cases() as $jenis) {
            $hasil[$jenis->value] = $jenis->label();
        }

        return $hasil;
    }

    /** Tebak jenis dokumen dari nama persyaratan layanan. */
    public static function dariNama(string $nama): ?self
    {
        $teks = Str::lower(trim($nama));

        return match (true) {
            str_contains($teks, 'kartu keluarga'), str_contains($teks, 'kk') => self::KartuKeluarga,
            str_contains($teks, 'ktp'), str_contains($teks, 'kartu tanda penduduk') => self::Ktp,
            str_contains($teks, 'akta') && str_contains($teks, 'lahir') => self::AktaKelahiran,
            str_contains($teks, 'akta') && (str_contains($teks, 'kawin') || str_contains($teks, 'nikah')) => self::AktaPerkawinan,
            str_contains($teks, 'buku nikah') => self::AktaPerkawinan,
            str_contains($teks, 'npwp') => self::Npwp,
            str_contains($teks, 'ijazah') => self::Ijazah,
            str_contains($teks, 'pas foto'), str_contains($teks, 'foto formal') => self::PasFoto,
            str_contains($teks, 'pengantar rt') => self::SuratPengantarRt,
            default => null,
        };
    }

    /** Nama jenis untuk ditampilkan, dengan fallback bila data lama tidak dikenal. */
    public static function labelDari(?string $nilai): string
    {
        return self::tryFrom((string) $nilai)?->label() ?? 'Dokumen';
    }
}
