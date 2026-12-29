<div align="center">

# Portal Desa Bojong

**Pelayanan administrasi Desa Bojong, Kecamatan Cikupa, Kabupaten Tangerang, secara daring.**

Warga mengajukan permohonan surat dari rumah, petugas memeriksa berkasnya, dan warga cukup datang sekali ke balai desa saat suratnya siap diambil.

[**Buka situs**](https://desa-bojong.vercel.app) | [Jalankan di komputer](#menjalankan-dengan-docker) | [Ikut berkontribusi](#alur-kontribusi)

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Filament](https://img.shields.io/badge/Filament-3.3-F59E0B?style=flat-square)](https://filamentphp.com)
[![Livewire](https://img.shields.io/badge/Livewire-3-FB70A9?style=flat-square)](https://livewire.laravel.com)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)](https://docs.docker.com/compose/)

</div>

---

## Tentang website ini

Sebelumnya, warga yang membutuhkan surat dari desa harus datang membawa berkas, lalu kembali lagi bila ada yang kurang atau hanya untuk menanyakan perkembangannya. Portal Desa Bojong memindahkan tahap pengajuan, pemeriksaan berkas, dan pemantauan status ke website.

Website ini terdiri atas tiga bagian:

| Bagian | Alamat | Untuk siapa |
|---|---|---|
| Portal publik | `/` | Siapa saja: katalog layanan dan persyaratannya, profil desa, struktur organisasi, berita, dan kontak |
| Ruang warga | `/masuk`, lalu `/beranda` | Warga yang memiliki akun: mengajukan permohonan dan memantau statusnya |
| Panel pengelola | `/admin` | Petugas Desa, Administrator, dan Super Admin |

**Sistem ini tidak menerbitkan surat digital.** Surat tetap dicetak, ditandatangani basah, dan distempel di Balai Desa Bojong, lalu diambil langsung oleh pemohon. Karena itu status terakhir di sistem adalah **Siap Diambil**.

Proyek ini berawal dari tugas kelompok mata kuliah Pengembangan Perangkat Lunak.

## Pengguna dan kewenangannya

Setiap akun memiliki tepat satu peran.

| Peran | Yang dapat dilakukan | Yang tidak dapat dilakukan |
|---|---|---|
| **Pengunjung** (tanpa akun) | Melihat layanan, persyaratan, profil desa, dan berita | Mengajukan permohonan |
| **Masyarakat** | Mendaftar dengan NIK, mengajukan permohonan, menyimpan berkas untuk dipakai ulang, memantau status, memperbaiki permohonan yang dikembalikan, mengubah biodata | Melihat permohonan warga lain, membuka panel pengelola |
| **Petugas Desa** | Memeriksa dokumen, meminta perbaikan, mengubah status permohonan, melihat laporan | Mengelola akun, layanan, dan pengaturan situs |
| **Administrator** | Mengelola jenis layanan, persyaratan, berita, pengaturan situs, serta akun masyarakat dan petugas; melihat laporan | Memverifikasi permohonan, membuka dokumen warga |
| **Super Admin** | Semua kewenangan Administrator, ditambah mengelola akun pengelola, peran dan izin, serta melihat log aktivitas | Memverifikasi permohonan, membuka dokumen warga |

Hanya Petugas Desa yang memverifikasi permohonan. Aturan ini dikunci di kode, bukan berupa izin yang bisa diubah dari panel, supaya dokumen warga hanya dibuka oleh pemiliknya dan petugas yang memeriksanya.

## Alur permohonan

1. Warga memilih layanan, mengisi formulir, dan mengunggah dokumen yang diminta. Isian formulir menyesuaikan jenis layanan.
2. Sistem memberi nomor pengajuan, misalnya `REG-SIU-2026-0001`.
3. Petugas memeriksa setiap dokumen. Bila ada yang tidak sesuai, permohonan dikembalikan beserta catatan perbaikan.
4. Setelah semua dokumen dinyatakan sesuai, surat disiapkan di balai desa.
5. Status menjadi **Siap Diambil** dan warga datang mengambil surat aslinya.

```mermaid
flowchart LR
    A[Diajukan] --> B[Dalam Pemeriksaan]
    B -->|dokumen belum sesuai| C[Perlu Perbaikan]
    C -->|warga memperbaiki| B
    B -->|semua dokumen sesuai| D[Diproses]
    D --> E[Siap Diambil]
```

## Layanan yang tersedia

Data awal memuat 20 layanan. Administrator dapat menambah, mengubah, atau menonaktifkannya dari panel tanpa mengubah kode.

| Kategori | Layanan |
|---|---|
| Keluarga | Pembuatan KK, pembuatan KTP, akta kelahiran, keterangan kelahiran, keterangan kematian, ahli waris, wali nikah, belum pernah menikah, menikah secara negeri, menikah (buku nikah) |
| Kependudukan | Keterangan pindah, beda nama KTP/KK |
| Domisili | Domisili, domisili yayasan |
| Usaha & Ekonomi | Keterangan usaha, domisili usaha |
| Keterangan Umum | Keterangan tidak mampu, belum memiliki rumah, ijin keramaian, keterangan umum |

## Fitur

**Untuk warga**

- Pendaftaran akun dengan NIK dalam tiga tahap singkat, masuk dengan email dan kata sandi, serta pemulihan kata sandi lewat kode OTP email
- Pengajuan daring dengan unggahan PDF, JPG, atau PNG
- "Berkas Saya" untuk menyimpan KTP, KK, dan dokumen lain agar tidak perlu diunggah berulang kali
- Beranda warga yang langsung menampilkan permohonan yang perlu ditindaklanjuti, lengkap dengan catatan petugas dan riwayat status
- Menu bawah di ponsel untuk berpindah antara permohonan, berkas, pengajuan baru, bantuan, dan biodata
- Berita desa, profil, bagan struktur organisasi, peta kantor, dan pusat bantuan
- Tampilan yang menyesuaikan ponsel, mode gelap, dan dukungan pembaca layar serta papan ketik

**Untuk pengelola**

- Dashboard ringkasan permohonan dan grafik per layanan
- Pemeriksaan per dokumen dan perubahan status yang selalu tercatat dalam riwayat
- Laporan dengan saringan periode, layanan, dan status
- Pengelolaan layanan beserta persyaratannya, berita bergambar (termasuk foto potret), dan akun
- Pengaturan situs: logo, foto, kontak, jam layanan, peta, info berjalan di beranda, struktur organisasi, dan teks footer
- Log aktivitas yang hanya dapat dilihat Super Admin dan tidak dapat diubah

**Halaman masuk** warga dan petugas menampilkan surat berkop desa yang ikut terisi saat formulir diketik dan distempel saat tombol masuk ditekan. Animasinya mati otomatis bila perangkat meminta gerakan dikurangi.

## Teknologi

| Bagian | Yang dipakai |
|---|---|
| Backend | Laravel 12, PHP 8.3 |
| Portal publik | Blade, CSS, dan JavaScript tanpa langkah build |
| Panel pengelola | Filament 3.3, Livewire 3, Filament Shield (peran dan izin), tema Vite |
| Basis data | MariaDB 10.11 (lokal), TiDB Cloud (produksi), SQLite (pengujian) |
| Penyimpanan berkas | Disk lokal (pengembangan), Supabase Storage lewat protokol S3 (produksi) |
| Hosting | Vercel, sebagai container berisi Nginx dan PHP-FPM |
| Pengujian | Pest, Playwright, axe-core, Laravel Pint |

## Menjalankan dengan Docker

Cara yang disarankan. Prasyarat: Docker dengan Compose, Git, dan [`mkcert`](https://github.com/FiloSottile/mkcert) untuk HTTPS lokal. Pengguna Windows disarankan memakai WSL.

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

Tunggu sampai log menampilkan **"Ready to serve!"**. Saat pertama kali dijalankan, kontainer membuat `src/.env`, memasang dependensi Composer, membuat `APP_KEY`, menjalankan migrasi, dan mengisi data contoh.

- Portal publik: <https://desa-bojong.test>
- Panel pengelola: <https://desa-bojong.test/admin>

Di Windows, tambahkan juga baris `127.0.0.1 desa-bojong.test` ke `C:\Windows\System32\drivers\etc\hosts` lewat Notepad yang dijalankan sebagai Administrator.

### Akun demo

Akun berikut dibuat oleh seeder **hanya untuk pengembangan lokal** dan tidak boleh ada di produksi. Kata sandi semuanya `password`.

| Peran | Email |
|---|---|
| Super Admin | `superadmin@demo.test` |
| Administrator | `admin@demo.test` |
| Petugas Desa | `petugas@demo.test` |
| Masyarakat | `warga@demo.test` |

Nama, NIK, dan nomor telepon pada data contoh adalah data rekaan.

## Menjalankan tanpa Docker

Prasyarat: PHP 8.3 dengan ekstensi `gd`, `intl`, `mbstring`, `pdo_sqlite`, `sqlite3`, dan `zip`, serta Composer.

```bash
git clone https://github.com/illhammf/desa-bojong-2026.git
cd desa-bojong-2026/src

composer install
cp .env.example .env

# Pakai SQLite dan alamat lokal
sed -i \
  -e 's|^APP_URL=.*|APP_URL=http://127.0.0.1:8000|' \
  -e 's|^ASSET_URL=.*|ASSET_URL=http://127.0.0.1:8000|' \
  -e 's|^DB_CONNECTION=.*|DB_CONNECTION=sqlite|' \
  -e "s|^DB_DATABASE=.*|DB_DATABASE=$PWD/database/database.sqlite|" \
  .env

touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan storage:link --relative --force
php artisan serve
```

Buka <http://127.0.0.1:8000>. Aset panel hasil build sudah ada di repo, jadi Node.js hanya diperlukan bila Anda mengubah tema panel (`npm ci && npm run build`).

## Konfigurasi tambahan

### Email OTP lupa kata sandi

Halaman `/lupa-kata-sandi` mengirim kode OTP 6 digit ke email akun aktif. Kode berlaku 10 menit, hanya sekali pakai, dan dibatasi 5 percobaan salah.

Secara bawaan `MAIL_MAILER=log`, sehingga email hanya tercatat di `src/storage/logs/laravel.log`. Untuk pengiriman sungguhan, isi variabel berikut lalu jalankan `php artisan config:clear`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.domain-anda
MAIL_PORT=587
MAIL_USERNAME=akun-smtp
MAIL_PASSWORD=kata-sandi-smtp
MAIL_FROM_ADDRESS=no-reply@domain-anda
MAIL_FROM_NAME="Desa Bojong"
```

### Login Google

Alur login Google sudah tersedia di `/auth/google`, tetapi tombolnya sedang tidak ditampilkan di halaman masuk. Untuk memakainya, buat OAuth client jenis **Web application** di Google Cloud Console, daftarkan redirect URI yang sama persis, lalu isi:

```dotenv
GOOGLE_CLIENT_ID=isi-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=isi-client-secret
GOOGLE_REDIRECT_URI=https://domain-anda/auth/google/callback
```

Hanya email Google yang sudah diverifikasi yang diterima. Email yang belum terdaftar diarahkan ke halaman pendaftaran untuk melengkapi NIK dan alamat.

### Gambar unggahan tidak muncul (404)

Buat ulang tautan penyimpanan sebagai tautan relatif agar terbaca oleh kontainer Nginx:

```bash
cd src && php artisan storage:link --relative --force
```

## Perintah penting

Perintah `php`, `vendor/bin`, dan `composer` dijalankan dari folder `src`. Bila memakai Docker, awali dengan `docker compose exec php`.

| Tujuan | Perintah |
|---|---|
| Seluruh tes PHP | `php artisan test` |
| Satu kelas tes | `php artisan test --filter='NamaKelasTest'` |
| Memeriksa format kode | `vendor/bin/pint --test` |
| Merapikan format kode | `vendor/bin/pint` |
| Memeriksa kerentanan dependensi | `composer audit` |
| Memeriksa kecocokan status dan riwayat | `php artisan app:periksa-konsistensi` |
| Memeriksa kesiapan produksi | `php artisan app:periksa-produksi` |
| Mengulang data lokal dari awal (**menghapus seluruh data**) | `php artisan project:init` |
| Gerbang mutu sebelum commit (dari root repo, butuh Docker) | `bash scripts/gerbang-mutu.sh --cepat` |

### Pengujian di peramban

Playwright menjalankan aplikasi di `http://127.0.0.1:8000` dengan basis data SQLite sementara, lalu menguji halaman publik, halaman masuk, tampilan ponsel, dan aksesibilitas (axe).

```bash
cd e2e
npm ci
npx playwright install chromium
npm test
```

Untuk menguji instance Docker yang sedang berjalan, gunakan `E2E_BASE_URL=https://desa-bojong.test npm test`.

## Deploy ke produksi

Situs berjalan di Vercel sebagai satu container yang dibangun dari [`Dockerfile.vercel`](Dockerfile.vercel). Setiap push ke `main` langsung memicu deploy produksi.

1. Siapkan basis data yang kompatibel dengan MySQL dan dua bucket S3: satu **privat** untuk dokumen warga dan satu **publik** untuk logo, foto, dan gambar berita.
2. Isi variabel dari [`.env.produksi.example`](.env.produksi.example) di **Environment Variables** Vercel. Jangan menyimpan nilainya di repo.
3. Jalankan migrasi secara manual setiap kali skema berubah, dengan variabel lingkungan produksi: `php artisan migrate --force`. Container sengaja tidak menjalankan migrasi saat menyala karena bisa ada beberapa container sekaligus.
4. Pada basis data yang masih kosong, jalankan `php artisan app:siapkan-produksi` satu kali. Perintah ini mengisi peran, layanan, persyaratan, dan pengaturan awal tanpa akun demo, lalu membuat Super Admin pertama.
5. Jalankan `php artisan app:periksa-produksi` sampai hasilnya **SIAP**.

Folder `src/public/build`, `src/public/js/filament`, dan `src/public/css/filament` harus tetap ada di repo karena image produksi tidak menjalankan `npm run build`.

## Keamanan dan data pribadi

- Dokumen warga disimpan di disk privat dengan nama acak. Hanya pemilik permohonan dan Petugas Desa yang dapat membukanya.
- Jenis berkas diperiksa dari isinya, bukan hanya dari ekstensinya.
- Percobaan masuk dibatasi, dan pesan galatnya sama untuk email maupun kata sandi yang salah.
- Kata sandi basis data di `docker-compose.yml` hanya untuk pengembangan lokal. Jangan pernah memakainya di server.
- `.env`, cadangan basis data, sertifikat, dan unggahan warga tidak boleh masuk ke Git. Semuanya sudah tercantum di [`.gitignore`](.gitignore).

Bila menemukan celah keamanan, mohon tidak menuliskan rinciannya di issue publik. Hubungi pemelihara repo lewat profil GitHub [@illhammf](https://github.com/illhammf).

## Struktur proyek

```text
.
├── .github/workflows/       # CI: tes PHP, format, audit, Playwright
├── db/conf.d/               # Pengaturan MariaDB lokal
├── docs/                    # Panduan teknis dan dokumen kebutuhan
├── e2e/                     # Pengujian Playwright dan axe
├── nginx/, php/             # Image Docker untuk pengembangan
├── scripts/                 # Gerbang mutu, cadangan, pemulihan, server E2E
├── src/                     # Aplikasi Laravel
│   ├── app/                 # Controller, model, service, policy, panel Filament
│   ├── database/            # Migrasi dan seeder
│   ├── public/              # CSS, JavaScript, gambar, font, aset panel
│   ├── resources/views/     # Tampilan Blade
│   ├── routes/web.php       # Rute portal publik dan ruang warga
│   └── tests/               # Pengujian Pest
├── vercel/                  # Konfigurasi Nginx dan PHP untuk produksi
├── Dockerfile.vercel        # Image produksi
└── docker-compose.yml       # Lingkungan pengembangan
```

Aturan bisnis berada di `src/app/Services` dan `src/app/Policies`, bukan di tampilan, sehingga portal publik dan panel pengelola memakai aturan yang sama.

## Alur kontribusi

Perbaikan kecil maupun fitur baru sama-sama diterima.

1. Fork repo ini, lalu buat branch: `git checkout -b fix/nama-perubahan`.
2. Kerjakan perubahan dan sertakan tes untuk perilaku baru atau perbaikan bug.
3. Pastikan tes yang terkait dan `vendor/bin/pint --test` lulus.
4. Tambahkan berkas yang memang Anda ubah, lalu commit dengan awalan `feat:`, `fix:`, `docs:`, `test:`, `refactor:`, atau `chore:`.

   ```bash
   git status
   git add src/public/css/publik.css
   git commit -m "fix: cegah overflow kartu layanan di layar 320px"
   git push origin fix/nama-perubahan
   ```

5. Buka pull request ke `main`. Jelaskan masalah dan solusinya, dan sertakan tangkapan layar bila tampilannya berubah.
6. Tambahkan nama Anda di [`CONTRIBUTORS.md`](CONTRIBUTORS.md) pada pull request yang sama.

Yang perlu diperhatikan:

- Jangan mengubah `UserPolicy.php` dan `RolePolicy.php` karena keduanya dibuat ulang oleh Filament Shield.
- Gunakan bahasa Indonesia yang formal untuk teks antarmuka.
- Gunakan data rekaan pada tes dan tangkapan layar, bukan data warga.

## Dokumentasi

| Berkas | Isi |
|---|---|
| [`docs/PANDUAN.md`](docs/PANDUAN.md) | Arsitektur, aturan bisnis, pengujian, dan persiapan produksi |
| [`docs/TRACEABILITY.md`](docs/TRACEABILITY.md) | Kebutuhan pada BRD terhadap kode dan bukti pengujiannya |
| [`docs/PEMULIHAN.md`](docs/PEMULIHAN.md) | Pencadangan dan pemulihan data |
| [BRD](<docs/BRD SISTEM PELAYANAN ADMINISTRASI DESA BOJONG.pdf>) dan [PRD](<docs/PRD SISTEM PELAYANAN ADMINISTRASI DESA BOJONG.pdf>) | Dokumen kebutuhan bisnis dan produk (PDF) |
| [`CONTRIBUTORS.md`](CONTRIBUTORS.md) | Daftar kontributor |

## Batasan saat ini

- Aplikasi menerima berkas sampai 20 MB, tetapi di produksi Vercel menolak kiriman di atas 4,5 MB.
- Belum ada pemberitahuan status lewat WhatsApp, SMS, atau email. Warga memantau statusnya di website.
- Sebagian persyaratan dan perkiraan waktu layanan masih menunggu konfirmasi pihak desa.
