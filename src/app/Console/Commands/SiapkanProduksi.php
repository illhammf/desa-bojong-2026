<?php

namespace App\Console\Commands;

use App\Models\JenisLayanan;
use App\Models\Persyaratan;
use App\Models\User;
use Database\Seeders\HakAksesSeeder;
use Database\Seeders\JenisLayananSeeder;
use Database\Seeders\PengaturanSitusSeeder;
use Database\Seeders\PersyaratanSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Spatie\Activitylog\ActivityLogStatus;
use Spatie\Permission\Models\Role;

/**
 * Menyiapkan basis data KOSONG untuk produksi. project:init tidak berjalan di produksi (entrypoint), sehingga tanpa
 * perintah ini basis data produksi tidak memiliki peran, izin, layanan, pengaturan, maupun Super Admin.
 *
 * Pengaman: menolak berjalan bila sudah ada satu pun akun; seluruh masukan divalidasi sebelum menyentuh basis data;
 * data acuan dan akun dibuat dalam satu transaksi; kata sandi hanya lewat isian tersembunyi dan tidak pernah dicetak.
 */
class SiapkanProduksi extends Command
{
    protected $signature = 'app:siapkan-produksi
        {--nama= : Nama lengkap Super Admin pertama}
        {--email= : Email Super Admin pertama}
        {--no-hp= : Nomor seluler Super Admin pertama}';

    protected $description = 'Menyiapkan basis data kosong untuk produksi: mengisi data acuan (tanpa akun demo) dan membuat Super Admin pertama';

    public function handle(): int
    {
        if (! Schema::hasTable('users')) {
            $this->error('Dibatalkan: tabel belum ada. Jalankan lebih dulu: php artisan migrate --force');

            return self::FAILURE;
        }

        if (User::query()->exists()) {
            $this->error('Dibatalkan: basis data sudah berisi akun. Perintah ini hanya untuk basis data yang masih kosong.');

            return self::FAILURE;
        }

        $nama = trim((string) ($this->option('nama') ?: $this->ask('Nama lengkap Super Admin')));
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Email Super Admin'))));
        $noHp = preg_replace('/[\s\-]+/', '', (string) ($this->option('no-hp') ?: $this->ask('Nomor seluler Super Admin (contoh 081234567890)')));
        $sandi = (string) $this->secret('Kata sandi (minimal 12 karakter)');
        $ulang = (string) $this->secret('Ulangi kata sandi');

        $galat = $this->periksaMasukan($nama, $email, $noHp, $sandi, $ulang);

        if ($galat) {
            foreach ($galat as $pesan) {
                $this->error($pesan);
            }
            $this->error('Dibatalkan: tidak ada yang diubah.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($nama, $email, $noHp, $sandi) {
            // Data acuan bukan tindakan pengguna, jadi tidak dicatat pada log aktivitas (sama seperti DatabaseSeeder).
            $status = app(ActivityLogStatus::class);
            $status->disable();

            try {
                foreach ([RoleSeeder::class, HakAksesSeeder::class, JenisLayananSeeder::class, PersyaratanSeeder::class, PengaturanSitusSeeder::class] as $seeder) {
                    app($seeder)->run();
                }
            } finally {
                $status->enable();
            }

            $akun = User::create([
                'name' => $nama,
                'email' => $email,
                'no_hp' => $noHp,
                'status_akun' => 'aktif',
                'password' => $sandi,
            ]);
            $akun->syncRoles(['super_admin']);
        });

        $this->info('Basis data siap untuk produksi.');
        $this->line('  Data acuan : ' . Role::count() . ' peran, ' . JenisLayanan::count() . ' layanan, ' . Persyaratan::count() . ' persyaratan, pengaturan situs');
        $this->line("  Super Admin pertama dibuat: {$email}");
        $this->newLine();
        $this->line('Langkah berikutnya: masuk di /admin, lalu jalankan: php artisan app:periksa-produksi');

        return self::SUCCESS;
    }

    /** @return list<string> */
    private function periksaMasukan(string $nama, string $email, string $noHp, string $sandi, string $ulang): array
    {
        $galat = [];

        if (mb_strlen($nama) < 2) {
            $galat[] = 'Nama wajib diisi (minimal 2 karakter).';
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $galat[] = 'Email tidak valid.';
        } elseif (str_ends_with($email, '@demo.test')) {
            $galat[] = 'Email berdomain demo tidak boleh dipakai di produksi (domain demo).';
        }

        if (preg_match('/^(\+62|62|0)8[0-9]{7,11}$/', $noHp) !== 1) {
            $galat[] = 'Nomor seluler tidak valid. Contoh: 081234567890.';
        }

        if (PeriksaProduksi::sandiLemah($sandi)) {
            $galat[] = 'Kata sandi lemah: minimal 12 karakter dan bukan kata sandi bawaan yang umum.';
        } elseif (mb_strlen($sandi) > 72) {
            $galat[] = 'Kata sandi terlalu panjang (maksimal 72 karakter).';
        } elseif (Str::lower($sandi) === $email || Str::lower($sandi) === Str::lower($nama)) {
            $galat[] = 'Kata sandi tidak boleh sama dengan email atau nama.';
        }

        if ($sandi !== $ulang) {
            $galat[] = 'Konfirmasi kata sandi tidak sama.';
        }

        return $galat;
    }
}
