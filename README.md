<div align="center">

# Portal Desa Bojong

**Sistem pelayanan administrasi Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang.**

Warga dapat melihat persyaratan, mengajukan permohonan secara daring, mengunggah dokumen, dan memantau status sampai surat siap diambil di balai desa.

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Filament](https://img.shields.io/badge/Filament-3.3-F59E0B?style=flat-square)](https://filamentphp.com)
[![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?style=flat-square&logo=mariadb&logoColor=white)](https://mariadb.org)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)](https://docs.docker.com/compose/)

</div>

---

## Tentang proyek

Portal ini menggantikan alur pengajuan surat yang sebelumnya menumpuk di loket. Warga membuat akun, memilih layanan, melengkapi isian, dan mengunggah dokumen dari rumah. Petugas desa memeriksa kelengkapan berkas dan memperbarui status. Administrator mengelola layanan, persyaratan, akun, berita, dan konten situs.

Sistem **tidak menerbitkan surat digital**. Surat tetap dicetak, ditandatangani basah, dan distempel di Balai Desa. Status terakhir di sistem adalah **Siap Diambil**.

Halaman publik memakai Blade, CSS, dan JavaScript tanpa langkah build. Panel pengelola memakai Filament dengan tema Vite terpisah.

> **Catatan data resmi:** logo, foto kantor, nama pejabat, nomor telepon/WhatsApp, dan jam layanan final masih menunggu konfirmasi desa. Seeder memakai data contoh yang aman untuk pengembangan. Jangan menganggap data contoh sebagai data resmi.

## Fitur utama

| Untuk warga | Untuk petugas dan pengelola |
|---|---|
| Registrasi dan masuk dengan satu akun | Panel admin Filament di `/admin` |
| Katalog 20 layanan beserta persyaratan | Verifikasi dokumen dan perubahan status berjenjang |
| Pengajuan daring dan unggah dokumen | Pencarian, filter, dan ekspor daftar permohonan |
| Perbaikan permohonan yang dikembalikan | Pengelolaan layanan, persyaratan, dan akun |
| Pemantauan status dan riwayat | Berita desa dengan gambar teroptimasi |
| Berita, profil desa, dan pusat bantuan | Pengaturan situs, struktur organisasi, dan laporan |
| Tampilan responsif, mode gelap, dan aksesibilitas dasar | Log aktivitas dan pengaturan peran |

## Teknologi

- **Backend:** Laravel 12, PHP 8.3
- **Panel admin:** Filament 3.3, Livewire 3, Shield
- **Basis data:** MariaDB 10.11 (produksi/pengembangan Docker), SQLite (tes)
- **Web server:** Nginx dengan HTTPS lokal
- **Pengujian:** Pest, Playwright, axe-core
- **Lingkungan:** Docker Compose, WSL Ubuntu

## Menjalankan dengan Docker (disarankan)

Prasyarat: Docker Desktop/WSL, Git, dan `mkcert`.

```bash
git clone https://github.com/illhammf/desa-bojong-2026.git
cd desa-bojong-2026

cp .env.example .env
mkdir -p nginx/ssl
mkcert -install
mkcert \
  -cert-file nginx/ssl/desa-bojong.test.crt \
  -key-file nginx/ssl/desa-bojong.test.key \
  desa-bojong.test localhost 127.0.0.1

echo "127.0.0.1 desa-bojong.test" | sudo tee -a /etc/hosts
docker compose up -d --build
docker compose logs -f php
```

Tunggu sampai log menampilkan **“Ready to serve!”**. Saat pertama kali dijalankan, kontainer membuat `src/.env`, memasang dependensi Composer, membuat `APP_KEY`, menjalankan migrasi, dan mengisi data awal.

Buka:

- Portal publik: <https://desa-bojong.test>
- Panel admin: <https://desa-bojong.test/admin>

Di Windows, tambahkan juga baris berikut ke `C:\Windows\System32\drivers\etc\hosts` (Notepad sebagai Administrator):

```text
127.0.0.1 desa-bojong.test
```

### Akun demo

Hanya tersedia dari seeder untuk pengembangan lokal. Kata sandi semuanya `password`.

| Peran | Email |
|---|---|
| Super Admin | `superadmin@demo.test` |
| Administrator | `admin@demo.test` |
| Petugas Desa | `petugas@demo.test` |
| Masyarakat | `warga@demo.test` |

Hapus atau ganti akun demo sebelum produksi. Jalankan `php artisan app:periksa-produksi` untuk memeriksa kesiapan.

## Menjalankan tanpa Docker

Cocok untuk kontribusi cepat atau mesin yang belum bisa menjalankan Docker.

Prasyarat: PHP 8.3 dengan ekstensi `gd`, `intl`, `mbstring`, `pdo_sqlite`, `sqlite3`, Composer, dan Node.js 18+.

```bash
git clone https://github.com/illhammf/desa-bojong-2026.git
cd desa-bojong-2026/src

composer install
cp .env.example .env

# Ubah .env: APP_URL/ASSET_URL ke http://127.0.0.1:8000,
# lalu set DB_CONNECTION=sqlite dan DB_DATABASE ke jalur absolut berikut:
# DB_DATABASE=/home/anda/desa-bojong-2026/src/database/database.sqlite

touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan storage:link --relative --force

npm ci
npm run build
php artisan serve
```

Buka <http://127.0.0.1:8000>. Panel admin ada di <http://127.0.0.1:8000/admin>.

Jika memakai MariaDB/MySQL lokal, sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `src/.env`, lalu ulangi `php artisan migrate --seed`.

### Login Google

Login Google memakai Laravel Socialite. Isi kredensial OAuth di `src/.env` (lokal) atau `.env.produksi` (deploy):

```dotenv
GOOGLE_CLIENT_ID=isi-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=isi-client-secret
GOOGLE_REDIRECT_URI=https://domain-anda/auth/google/callback
```

Di Google Cloud Console, buat OAuth client ID jenis **Web application** dan daftarkan redirect URI yang sama persis dengan `GOOGLE_REDIRECT_URI` (bila dikosongkan, aplikasi memakai `${APP_URL}/auth/google/callback`). Login hanya menerima email Google yang sudah diverifikasi. Email Google yang sudah terdaftar dihubungkan ke akun tersebut lewat `google_id`; email baru diarahkan ke `/daftar` untuk melengkapi NIK dan alamat. Tanpa kredensial, tombol Google tetap tampil tetapi menampilkan pesan bahwa login Google belum diaktifkan; warga tetap dapat masuk dengan email dan kata sandi.

### Email OTP lupa kata sandi

Halaman `/lupa-kata-sandi` mengirim **kode OTP 6 digit** ke email akun aktif yang terdaftar. Kode berlaku 10 menit, hanya dapat dipakai satu kali, dibatasi 5 percobaan salah, dan dapat dikirim ulang setelah 60 detik. Respons halaman tetap sama untuk email yang tidak terdaftar agar keberadaan akun tidak bocor.

Pada pengembangan lokal, `MAIL_MAILER=log` sehingga email OTP hanya tercatat di `src/storage/logs/laravel.log` dan tidak sampai ke kotak masuk. Untuk pengiriman nyata, isi variabel SMTP di `src/.env` atau `.env.produksi`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.domain-anda
MAIL_PORT=587
MAIL_USERNAME=akun-smtp@domain-anda
MAIL_PASSWORD=kata-sandi-smtp
MAIL_FROM_ADDRESS=no-reply@domain-anda
MAIL_FROM_NAME="Desa Bojong"
```

Kosongkan `MAIL_SCHEME` (otomatis memakai `smtps` untuk port 465); bila memakai penyedia yang meminta skema khusus, isi `MAIL_SCHEME=smtps`. Setelah mengubah env jalankan `php artisan config:clear` atau restart kontainer, lalu uji alur `/lupa-kata-sandi`. Atur SPF/DKIM domain pengirim agar email OTP tidak masuk folder spam.

### Gambar unggahan tidak muncul

Jika logo, foto beranda, atau gambar berita menghasilkan 404, symlink `public/storage` biasanya menunjuk path absolut host sehingga tidak terbaca container nginx. Buat ulang sebagai link relatif:

```bash
cd src
php artisan storage:link --relative --force
```

Di Docker, symlink yang benar terlihat seperti `public/storage -> ../storage/app/public`. Perubahan ini langsung berlaku tanpa perlu restart container.

## Perintah penting

| Tujuan | Perintah |
|---|---|
| Seluruh tes PHP | `cd src && php artisan test` |
| Satu berkas/fitur tes | `cd src && php artisan test --filter='NamaKelasTest'` |
| Format kode (cek) | `cd src && vendor/bin/pint --test` |
| Format kode (perbaiki) | `cd src && vendor/bin/pint` |
| Audit dependensi | `cd src && composer audit` |
| Bangun aset admin | `cd src && npm run build` |
| Uji E2E | `cd e2e && npm test` |
| Gerbang mutu cepat (butuh Docker) | `bash scripts/gerbang-mutu.sh --cepat` |
| Gerbang mutu lengkap (butuh Docker) | `bash scripts/gerbang-mutu.sh` |
| Periksa konsistensi status | `cd src && php artisan app:periksa-konsistensi` |
| Periksa kesiapan produksi | `cd src && php artisan app:periksa-produksi` |
| Siapkan data produksi kosong | `cd src && php artisan app:siapkan-produksi` |

### Pengujian E2E

Playwright menjalankan aplikasi di `http://127.0.0.1:8000` dengan basis data SQLite sementara. Prasyarat: `src/vendor` sudah terpasang dan PHP tersedia di `PATH`.

```bash
cd e2e
npm ci
npx playwright install chromium
npm test
```

Untuk menguji instance Docker yang sudah berjalan:

```bash
cd e2e
E2E_BASE_URL=https://desa-bojong.test npm test
```

Saat `E2E_BASE_URL` diisi, Playwright tidak menyalakan server sendiri. Tes mencakup halaman publik, overflow horizontal pada lebar 320–768 px, login warga/admin, berita, dan pemeriksaan aksesibilitas dengan axe.

## Struktur proyek

```text
.
├── .github/workflows/       # CI: tes PHP, build aset, audit, E2E
├── docs/                    # Panduan teknis, traceability, progres
├── e2e/                     # Playwright + axe
├── nginx/                   # Konfigurasi Nginx, cache, gzip, header keamanan
├── php/                     # Dockerfile dan entrypoint PHP
├── scripts/                 # Gerbang mutu, cadangan, server E2E
├── src/                     # Aplikasi Laravel
│   ├── app/                 # Controller, model, service, policy, Filament
│   ├── database/            # Migrasi dan seeder
│   ├── public/              # Aset publik: CSS, JS, gambar, font
│   ├── resources/views/     # Blade publik dan tema Filament
│   ├── routes/web.php       # Rute publik, admin, sitemap, RSS
│   └── tests/               # Pest
├── CONTRIBUTORS.md          # Daftar kontributor
└── README.md
```

## Alur kontribusi

Kami senang menerima perbaikan kecil maupun fitur. Ikuti langkah ini agar perubahan mudah ditinjau dan nama Anda tercatat di grafik kontributor GitHub.

### 1. Siapkan akun dan email Git

Grafik kontributor GitHub hanya menghitung commit yang **email author-nya terhubung ke akun GitHub** dan **sudah masuk ke branch default (`main`)**.

```bash
git config --global user.name "Nama Anda"
git config --global user.email "email-yang-terdaftar-di-github@example.com"
```

Cek email yang terdaftar di GitHub: **Settings → Emails**. Jika memakai email privat GitHub, aktifkan opsi *Keep my email addresses private* dan gunakan alamat `ID+username@users.noreply.github.com` yang ditampilkan GitHub.

### 2. Buat branch

```bash
git clone https://github.com/illhammf/desa-bojong-2026.git
cd desa-bojong-2026
git checkout -b feat/nama-perubahan
```

Gunakan nama branch yang deskriptif, misalnya `fix/overflow-beranda` atau `docs/panduan-kontributor`.

### 3. Kerjakan dan uji

```bash
cd src
php artisan test --filter='NamaTestYangRelevan'
vendor/bin/pint --test
cd ../e2e && npm test   # bila mengubah tampilan atau alur publik
```

Aturan singkat:

- Jangan commit `src/.env`, `src/vendor`, `src/node_modules`, `db/data`, `nginx/ssl`, atau berkas basis data.
- Jangan mengubah berkas yang dikelola Shield (`UserPolicy.php`, `RolePolicy.php`) secara manual.
- Aturan bisnis berada di service/policy, bukan di Blade atau resource Filament.
- Sertakan tes untuk perilaku baru atau perbaikan bug.
- Jaga bahasa antarmuka tetap Indonesia dan nada tetap formal.

### 4. Commit dan push

```bash
git add .
git commit -m "fix: cegah overflow kartu layanan di layar 320px"
git push origin feat/nama-perubahan
```

Gunakan pesan commit bergaya Conventional Commits: `feat:`, `fix:`, `docs:`, `test:`, `refactor:`, atau `chore:`.

### 5. Buka Pull Request

Buka PR ke branch `main`, jelaskan masalah dan solusinya, sertakan tangkapan layar bila mengubah tampilan, dan pastikan CI hijau. Setelah ditinjau dan di-merge, commit akan muncul di grafik kontributor GitHub.

> **Penting:** `CONTRIBUTORS.md` adalah bentuk apresiasi, bukan pengganti grafik GitHub. Agar benar-benar muncul di grafik, commit harus memakai email yang terhubung ke akun GitHub dan di-merge ke `main`. Merge commit atau rebase paling aman; squash merge tetap menyimpan author PR pada commit hasil squash.

### 6. Tambahkan nama Anda

Di PR yang sama, tambahkan satu baris ke tabel kontributor di [`CONTRIBUTORS.md`](CONTRIBUTORS.md). Sertakan nama, tautan GitHub, dan ringkasan kontribusi.

## Dokumentasi

| Berkas | Isi |
|---|---|
| [`docs/PANDUAN.md`](docs/PANDUAN.md) | Cara menjalankan, arsitektur, aturan bisnis, pengujian, produksi |
| [`docs/TRACEABILITY.md`](docs/TRACEABILITY.md) | Kebutuhan BRD terhadap kode dan bukti pengujian |
| [`docs/PROGRESS.md`](docs/PROGRESS.md) | Catatan pengerjaan dan keputusan teknis |
| [`docs/PEMULIHAN.md`](docs/PEMULIHAN.md) | Pencadangan dan pemulihan basis data |
| [`CONTRIBUTORS.md`](CONTRIBUTORS.md) | Daftar kontributor dan cara menambahkan nama |

## Status

- Backend, panel admin, halaman publik, berita, SEO, dan optimasi gambar sudah berjalan.
- Suite Pest dan pemeriksaan E2E menjadi penjaga utama sebelum merge.
- Data resmi desa masih menunggu: logo, foto kantor, pejabat, kontak, dan jam layanan final.
- Sebelum produksi: siapkan HTTPS, ganti seluruh kredensial contoh, hapus akun demo, jalankan `app:periksa-produksi`, dan pastikan pencadangan berjalan.

---

Dibangun untuk Balai Desa Bojong. Pertanyaan dan usulan perbaikan dipersilakan lewat issue atau pull request.

note:

> terakhir update Selasa, 8 Desember 2026 pukul 09:42