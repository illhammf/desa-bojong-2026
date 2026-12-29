# Panduan Teknis: Sistem Pelayanan Administrasi Desa Bojong

Dokumen ini menjelaskan cara menjalankan, menguji, dan memelihara sistem (BRD NFR-23 sampai NFR-26).
Dokumen terkait di folder `docs/`:

| Berkas | Isi |
|---|---|
| `PEMULIHAN.md` | Pencadangan dan pemulihan basis data dan berkas |
| `TRACEABILITY.md` | Setiap kebutuhan BRD (FR, BR, NFR) terhadap kode dan bukti pengujiannya |
| BRD, PRD (PDF) | Dokumen kebutuhan dan perancangan |

## 1. Ringkasan sistem

Warga mengajukan permohonan surat secara daring, mengunggah dokumen persyaratan, lalu memantau statusnya. Petugas Balai Desa memeriksa dokumen dan memperbarui status.

**Sistem tidak membuat, menerbitkan, maupun menyediakan unduhan surat** (BR-19 sampai BR-23). Surat disiapkan dan diambil langsung di Balai Desa Bojong dengan tanda tangan basah dan stempel. Status akhir sistem adalah Siap Diambil.

| Peran | Kewenangan |
|---|---|
| Masyarakat | Registrasi, mengajukan permohonan, memantau status, memperbaiki permohonan (portal publik Blade dan ruang warga) |
| Petugas Desa | Memeriksa dokumen dan mengubah status. Satu-satunya peran yang memverifikasi permohonan |
| Administrator | Mengelola layanan, persyaratan, akun petugas dan masyarakat, pengaturan situs, laporan |
| Super Admin | Semua kewenangan Administrator, ditambah mengelola akun Administrator, peran dan izin, serta melihat log aktivitas |

Alur status: Diajukan, Dalam Pemeriksaan, Perlu Perbaikan (kembali ke Dalam Pemeriksaan setelah pemohon memperbaiki), Diproses, Siap Diambil.

**Keadaan saat ini:** backend, panel pengelola (Filament), dan portal publik (Blade) sudah tersedia dan teruji. Portal publik mencakup beranda, katalog/detail layanan, profil desa, berita, masuk/daftar, ruang warga, formulir pengajuan, status/riwayat, serta halaman sukses dan galat. Kemajuan per kebutuhan ada di `TRACEABILITY.md`.

## 2. Teknologi

Laravel 12, PHP 8.3, Filament 3.3 (panel pengelola di `/admin`), Livewire 3, MariaDB 10.11, Nginx, Docker Compose. Pengujian memakai Pest, Playwright, dan axe-core. Paket utama: `spatie/laravel-permission` (peran), `spatie/laravel-activitylog` (log aktivitas), `bezhansalleh/filament-shield` (izin pada panel).

## 3. Menjalankan untuk pengembangan

Prasyarat: Docker dan Docker Compose, Git, mkcert (HTTPS lokal), dan WSL Ubuntu bila memakai Windows.

```bash
git clone https://github.com/illhammf/desa-bojong-2026.git
cd desa-bojong-2026
cp .env.example .env                       # variabel untuk Docker Compose
mkdir -p nginx/ssl
mkcert -install
mkcert -cert-file nginx/ssl/desa-bojong.test.crt -key-file nginx/ssl/desa-bojong.test.key desa-bojong.test localhost 127.0.0.1
echo "127.0.0.1 desa-bojong.test" | sudo tee -a /etc/hosts
docker compose up -d --build
docker compose logs -f php                 # tunggu tulisan "Ready to serve"
```

Pada Windows, tambahkan juga baris `127.0.0.1 desa-bojong.test` ke `C:\Windows\System32\drivers\etc\hosts` (Notepad sebagai Administrator).

Setelah siap, buka `https://desa-bojong.test/admin`.

**Akun demo (hanya untuk lokal, kata sandi `password`):** `superadmin@demo.test`, `admin@demo.test`, `petugas@demo.test`, `warga@demo.test`.

### Yang terjadi saat kontainer php menyala (`php/docker-entrypoint.sh`)

1. Membuat proyek dari `raugadh/fila-starter` hanya bila folder `src/` kosong (pada hasil clone, langkah ini dilewati).
2. Membuat `src/.env` hanya bila belum ada, dari isian di skrip itu (bukan dari `src/.env.example`). Bawaannya `APP_ENV=local`, `APP_DEBUG=true`, `APP_LOCALE=id`, zona waktu `Asia/Jakarta`.
3. Menunggu basis data siap, memasang dependensi Composer bila `vendor/` belum ada, dan membuat `APP_KEY` bila masih kosong.
4. Menjalankan `php artisan migrate --force` di setiap start, sehingga migrasi baru dari `git pull` otomatis terterapkan.
5. **Inisialisasi data:** `project:init` (menghapus seluruh tabel lalu mengisi data contoh) hanya berjalan bila `APP_ENV=local` **dan** basis data benar-benar kosong (0 akun). Selain itu hanya `project:update` (migrate dan pembuatan izin Shield) yang berjalan, dan data tidak dihapus.
6. Membuat tautan penyimpanan dan menjalankan cron.

`src/.env.example` hanya acuan (dijaga oleh `EnvContohTest`). Perubahan pada `php/docker-entrypoint.sh` baru berlaku setelah `docker compose up -d --build`, karena skrip itu ikut tertanam di image.

## 4. Perintah sehari-hari

Jalankan dari folder proyek. `dca` pada catatan pengembang adalah singkatan `docker compose exec php php artisan`.

| Tujuan | Perintah |
|---|---|
| Menyalakan dan mematikan | `docker compose up -d` dan `docker compose down` |
| Menjalankan artisan | `docker compose exec php php artisan <perintah>` |
| Seluruh tes | `docker compose exec php php artisan test` |
| Tes tertentu | `docker compose exec php php artisan test --filter='NamaKelasTest'` (mencocokkan nama kelas atau nama tes, bukan nama berkas) |
| Uji end-to-end (Playwright + axe) | `cd e2e && npm test` (menyalakan server SQLite sementara; lihat bagian 9) |
| Format kode | `docker compose exec php vendor/bin/pint` (tambahkan `--test` untuk hanya memeriksa) |
| Bangun aset panel admin | `docker compose exec php npm run build` |
| Gerbang mutu sebelum commit | `scripts/gerbang-mutu.sh --cepat` (sekitar 3 menit) |
| Gerbang mutu lengkap | `scripts/gerbang-mutu.sh` (sekitar 3 sampai 6 menit, menghidupkan ulang kontainer php) |
| Cadangan dan uji pemulihan | `scripts/cadangkan.sh` dan `scripts/uji-pemulihan.sh` (lihat `PEMULIHAN.md`) |
| Memeriksa konsistensi status dan riwayat | `docker compose exec php php artisan app:periksa-konsistensi` |
| Memeriksa kesiapan produksi | `docker compose exec php php artisan app:periksa-produksi` |
| Menyiapkan basis data produksi yang masih kosong | `docker compose exec php php artisan app:siapkan-produksi` (sekali, interaktif) |
| Mengosongkan dan mengisi ulang data lokal dengan sengaja | `docker compose exec php php artisan project:init` (MENGHAPUS SELURUH DATA) |
| Memeriksa kerentanan dependensi | `docker compose exec php composer audit` |

## 5. Arsitektur

Aturan bisnis ditempatkan pada lapisan service dan kebijakan, bukan pada tampilan, sehingga panel Filament dan halaman publik memanggil aturan yang sama (NFR-23).

| Lapisan | Lokasi | Tanggung jawab |
|---|---|---|
| Enum | `app/Enums` | Status permohonan (beserta tabel transisinya), tipe persyaratan, status verifikasi dokumen |
| Model | `app/Models` | Data dan relasi: `User`, `Masyarakat`, `Petugas`, `Admin`, `JenisLayanan`, `Persyaratan`, `Permohonan`, `IsianPermohonan`, `Dokumen`, `RiwayatStatus`, `PengaturanSitus` |
| Service | `app/Services` | `AlurStatusService` (satu-satunya pintu perubahan status), `PengajuanService` (pengajuan dan perbaikan), `PenggunaService` (aturan akun dan peran), `RegistrasiService`, `AutentikasiService` |
| Kebijakan | `app/Policies` | `AkunPolicy`, `KelolaLayananPolicy`, `PersyaratanPolicy`, `AksesPermohonanPolicy`, `LogAktivitasPolicy` |
| Panel pengelola | `app/Filament/Admin` | Resource (`PermohonanResource`, `JenisLayananResource`, `UserResource`, `LogAktivitasResource`), halaman (Dashboard, Laporan, Pengaturan Situs), dan widget |
| Pendukung | `app/Http`, `app/Listeners`, `app/Console`, `app/Support` | `DokumenController` (menyajikan dokumen), `PastikanAkunAktif` (middleware), `CatatAutentikasi` (log masuk dan keluar), `BaganStruktur` (penyusun bagan organisasi dari pengaturan situs), `PenyimpananPublik` (pembungkus aman URL/keberadaan/hapus disk publik), perintah `app:periksa-konsistensi`, `app:periksa-produksi`, dan `app:siapkan-produksi`, serta `PelindungPeranInti` (pesan penolakan hapus peran inti pada panel). `AppServiceProvider` meng-override kait `FileUpload` (`afterStateHydrated` dan `getUploadedFileUsing`) agar disk publik yang gagal tidak membuat halaman panel 500. |
| Data awal | `database/seeders` | Peran, izin, akun demo, 20 layanan beserta persyaratan, pengaturan situs, dan permohonan contoh (khusus lokal) |

## 6. Aturan bisnis yang paling penting

- **Status hanya berubah lewat `AlurStatusService`.** Model `Permohonan` menolak perubahan status dari tempat lain (`LogicException`), sehingga status selalu sama dengan riwayat terakhir (NFR-29).
- **Hanya Petugas yang memverifikasi** (BR-05, BR-33). Aturan ini dikunci pada peran di kode, bukan pada izin yang dapat diatur lewat antarmuka.
- Diproses hanya setelah seluruh dokumen berstatus Sesuai. Perlu Perbaikan wajib disertai catatan. Pemohon memperbaiki lalu status kembali ke Dalam Pemeriksaan.
- Nomor pengajuan berbentuk `REG-[KODE]-[TAHUN]-[URUT]`, unik, dengan urutan per tahun.
- NIK terdiri atas 16 digit dan unik. Satu akun memiliki satu peran.
- Berkas: PDF, JPG, JPEG, atau PNG, maksimum 20 MB, disimpan pada disk privat dengan nama acak. Hanya pemilik permohonan dan Petugas yang dapat membukanya.
- Empat peran inti tidak dapat dihapus atau diganti namanya (model menolak, dan panel menampilkan pesannya lewat `PelindungPeranInti`). Super Admin aktif minimal satu (BR-30 sampai BR-32).
- Log aktivitas hanya dapat dilihat Super Admin dan tidak dapat diubah atau dihapus siapa pun.

## 7. Konten yang dapat diubah tanpa mengubah kode (NFR-24)

Melalui panel pengelola: daftar layanan dan kategorinya, persyaratan tiap layanan (dokumen atau isian, termasuk isian bertipe pilihan, angka, dan tanggal), serta Pengaturan Situs (nama, logo, kontak, langkah alur, dan konten situs lainnya). Persyaratan yang masih menunggu konfirmasi desa dibuat tidak wajib.

Untuk peta, tempel **Kode Semat Google Maps** (Bagikan → Sematkan peta) agar peta tampil di beranda dan profil, lalu isi **Tautan Google Maps** dengan tautan bagikan yang mengarah langsung ke kantor desa. Bila tautan kosong, sistem memakai koordinat dari kode semat; bila keduanya kosong, alamat kantor dipakai sebagai pencarian. Identitas dan kontak yang sama juga tampil pada halaman galat 403/404/419/429/500/503, termasuk kanal bantuan dan tautan peta.

Struktur pelayanan diatur lewat repeater **Struktur Pelayanan Desa** di Pengaturan Situs. Bagan disusun bertingkat dan **hanya tampil di halaman Profil Desa** (tidak diulang di beranda): Kepala Desa di puncak; sayap kiri tiga Kepala Seksi (Pelayanan, Kesejahteraan, Pemerintahan) dengan **Staff Pelayanan** di bawah Kepala Seksi Pelayanan; sayap kanan Sekretaris Desa dengan Kaur Keuangan, Kaur Umum, dan Kaur Perencanaan; lalu baris Kepala Dusun. Nama jabatan mengikuti isian `jabatan` asli pada slot yang terisi; sebutan lama seperti `Sekretariat Desa`, `Seksi Pelayanan`, `Petugas Loket`, `Kepala Urusan (Kaur) ...`, `Kepala Seksi (Kasi) ...`, dan `Kepala Dusun I–VI` tetap dikenali lewat pemetaan alias. Jabatan lain ditampilkan sebagai unit tambahan. Sembilan slot inti yang belum diisi tampil dengan label slot dan keterangan “Data pejabat belum tersedia” tanpa nama atau foto karangan. Kepala Dusun tidak dibuatkan slot kosong: hanya dusun yang ditambahkan administrator yang tampil, sehingga bila hanya Kepala Dusun 1 dan 2 yang diisi, bagan hanya menampilkan keduanya. Di layar di bawah 1024 px, bagan tetap berupa pohon berhierarki di kanvas `min-width: 1000px` yang digulir mendatar di dalam wadah sendiri (tanpa overflow halaman), dipusatkan otomatis saat awal, dapat digeser dengan geser, tombol panah papan ketik, atau `ArrowLeft`/`ArrowRight`, dan menampilkan petunjuk geser hanya saat memang dapat digulir. Kartu Kepala Desa dibuat istimewa, kartu Kepala Dusun dibatasi `--lebar-dusun` (160–190 px), kartu lain kompak; foto yang dilampirkan tampil `object-fit: cover` dengan posisi fokus atas (media kartu pohon 4:3, puncak lebih tinggi) agar tidak terpotong atau buram.

Beranda menampilkan **Layanan yang sering dibutuhkan** sebelum **Cara Mengajukan Permohonan**. Bagian alur hanya ada di beranda; halaman lain menautkannya lewat `/#alur-layanan`. Animasi dimatikan saat `prefers-reduced-motion: reduce`.

Isi alur diatur lewat **Langkah Alur Pelayanan** di Pengaturan Situs (1 sampai 6 langkah; bila kosong dipakai empat langkah bawaan). `App\Support\AlurLayanan` menebak gambar dan pelaku tiap langkah dari kata di **judulnya**, jadi pakai kata yang jelas:

| Kata di judul | Gambar | Pelaku yang tertulis |
|---|---|---|
| pilih, cari, tentukan | Memilih surat | Anda, dari HP |
| isi, formulir, unggah, lengkapi, syarat, berkas | Mengisi formulir | Anda, dari HP |
| kirim, ajukan | Surat masuk amplop | Anda, dari HP |
| periksa, verifikasi, tinjau | Kaca pembesar | Petugas desa |
| proses, cetak, tanda tangan | Surat ditandatangani | Petugas desa |
| ambil, selesai | Surat berstempel | Anda, di Balai Desa |

Bila judul tidak memuat kata di atas, gambar mengikuti urutan langkah dan pelakunya tidak ditulis.

**Ruang warga** (`/beranda`, `/permohonan/*`, `/berkas`, `/biodata`) dirancang dari layar ponsel lebih dulu (`public/css/warga.css`):

- Kartu besar di atas menampilkan satu permohonan terpenting menurut `App\Support\KabarPermohonan`: yang perlu diperbaiki, lalu yang siap diambil (maksimal 14 hari sejak perubahan terakhir), lalu yang terbaru masih berjalan. Permohonan itu tidak diulang di daftar di bawahnya. Kalimat status untuk warga juga diatur di kelas ini.
- Di bawah 900 px ada menu bawah (Beranda, Berkas, Ajukan, Bantuan, Biodata) khusus peran Masyarakat. Angka di Beranda adalah jumlah permohonan yang perlu diperbaiki. Menu ini disembunyikan di halaman formulir lewat `:bilah-warga="false"` pada `<x-publik.kerangka>`.
- Gambar surat di alur beranda dan di ruang warga berasal dari komponen yang sama, `<x-publik.lembar-surat adegan="...">`.

**Mode malam** disimpan di peramban (`localStorage`, kunci `tema-publik`) dan memakai token warna `html[data-tema="gelap"]` di `public/css/publik.css`. Untuk warna teks merek, pakai token `--aksen`, `--aksen-tua`, atau `--aksen-kuat`, jangan `--ungu-700`, karena hanya token aksen yang menyesuaikan kontras di mode malam.

**Halaman daftar** (`/daftar`) dibagi tiga tahap oleh `public/js/daftar.js`: data diri, kontak, lalu kata sandi. Pemeriksaan di peramban hanya memberi tahu lebih awal; aturan yang menentukan tetap `RegistrasiService`, jadi bila aturan di sana berubah, sesuaikan juga `aturan` di `daftar.js`. Tanpa JavaScript semua isian tampil sekaligus dan tetap dapat dikirim.

Halaman `/masuk` warga dan `/admin/login` petugas memakai susunan seragam: panel berisi surat berkop desa yang ringkas di atas formulir pada ponsel dan di kiri pada desktop, label `Email` dan `Kata Sandi`, serta blok **Peringatan keamanan dan privasi** yang tampil di semua ukuran layar (aktivitas dipantau administrator, data pribadi privat, jangan bagikan kata sandi). Seluruh halaman galat `errors/*` memakai kerangka bersama yang menjamin alamat memuat `Kabupaten Tangerang` (termasuk fallback `Balai Desa Bojong, Kecamatan Cikupa`).

Pemulihan akun di `/lupa-kata-sandi` memakai kode OTP 6 digit yang dikirim ke email akun aktif (`App\Services\PemulihanAkunService`, tabel `kode_otp_kata_sandi`, notifikasi `KodeOtpKataSandiNotification`). Kode disimpan sebagai hash, berlaku 10 menit, sekali pakai, maksimal 5 percobaan salah, dan permintaan dibatasi 60 detik per email+IP. Halaman verifikasi `/lupa-kata-sandi/verifikasi` meminta kode dan kata sandi baru; setelah berhasil pengguna diarahkan ke `/masuk` dan event `PasswordReset` dipancarkan. Respons permintaan selalu seragam untuk email terdaftar maupun tidak terdaftar agar akun tidak dapat dienumerasi. Tautan reset token lama (`/reset-kata-sandi/{token}`) tetap tersedia untuk kompatibilitas.

Login Google (`/auth/google`, `/auth/google/callback`) memakai Laravel Socialite. Callback menolak email Google yang belum diverifikasi, akun nonaktif, akun tanpa peran dikenal, dan konflik `google_id`; email terdaftar ditautkan otomatis, sedangkan email baru diarahkan ke `/daftar` dengan data Google disimpan di sesi server (`pendaftaran_google`).

## 8. Keamanan

- **Kegagalan disk publik tidak boleh menjatuhkan halaman.** Di produksi disk `public` (S3) memakai `throw => true`. Semua pembacaan URL, pemeriksaan keberadaan, dan penghapusan berkas publik lewat `App\Support\PenyimpananPublik` yang menangkap `Throwable` (URL/keberadaan mengembalikan fallback aman; penghapusan melaporkan galat tanpa melempar). Kait pratinjau `FileUpload` di `AppServiceProvider` meng-override `afterStateHydrated` dan `getUploadedFileUsing` dengan try/catch. Jangan memanggil `fetchFileInformation(false)`: alias paket `joshembling/image-optimizer` mengganti `BaseFileUpload` dengan kelas yang tidak memiliki metode itu dan menyebabkan fatal error 500.
- **Izin Shield dibuat ulang saat kontainer menyala.** Berkas `UserPolicy.php` dan `RolePolicy.php` dikelola Shield, jangan diedit. Kebijakan buatan sendiri memakai nama berbeda dan didaftarkan secara eksplisit di `AppServiceProvider`. Resource yang aturannya terkunci di kode dikecualikan lewat `exclude.resources` pada `config/filament-shield.php`, dan izin halaman serta widget dimatikan.
- Percobaan masuk dibatasi 5 kali per menit per kombinasi email dan alamat IP, dengan pesan galat yang sama untuk email salah, kata sandi salah, dan akun nonaktif.
- Kode OTP pemulihan akun hanya dikirim ke akun aktif dengan peran dikenal, disimpan sebagai hash, berlaku 10 menit, sekali pakai, maksimal 5 percobaan salah, serta dibatasi 60 detik per email+IP. Respons permintaan selalu sama agar email terdaftar tidak dapat ditebak. Login Google menolak email yang belum diverifikasi Google dan tidak pernah menerima `google_id` dari input formulir.
- Setiap paket yang dipakai langsung oleh kode harus tertulis di `composer.json`. Mencabut sebuah paket dapat ikut menghapus paket lain yang hanya terpasang sebagai dependensinya. Dijaga oleh `DependensiLangsungTest`.
- Jalankan `composer audit` secara berkala. Gerbang mutu sudah memuatnya.

## 9. Pengujian

Pengujian memakai Pest dengan basis data SQLite di memori. Berkas ada di `tests/Feature`, dengan pembantu skenario di `tests/Support/Skenario.php`. Tes mencakup alur status, pengajuan dan perbaikan, hak akses per peran, panel Filament (Livewire), log aktivitas, kegagalan penyimpanan (termasuk disk publik yang melempar galat: `PenyimpananPublikTest`), kondisi startup, SEO, optimasi gambar berita, halaman galat (`HalamanGalatTest`), penyusunan bagan struktur (`BaganStrukturTest`), pemulihan akun OTP (`PemulihanAkunOtpTest`), alur di beranda (`AlurLayananTest`), ruang warga dan menu bawah (`RuangWargaTest`), dan login Google dengan Socialite palsu (`LoginGoogleTest`).

Uji end-to-end memakai Playwright + axe-core di folder `e2e/`. Prasyarat: `src/vendor` sudah terpasang dan PHP tersedia di `PATH`. Perintah:

```bash
cd e2e
npm ci
npx playwright install chromium
npm test
```

Secara bawaan Playwright menjalankan `scripts/e2e-server.sh`, yang membuat basis data SQLite sementara di `/tmp/opencode` dan menyalakan `php artisan serve` di `http://127.0.0.1:8000`. Untuk menguji instance Docker yang sudah berjalan, isi `E2E_BASE_URL=https://desa-bojong.test npm test`. Uji mencakup halaman publik, overflow horizontal pada lebar 320–768 px, alur masuk warga/admin, peringatan keamanan di 320/390/1440 px, berita, tema gelap, menu seluler, metadata SEO, gulir mendatar bagan struktur dan urutan beranda, pendaftaran bertahap dan ruang warga di ponsel (`warga.spec.js`), serta pemeriksaan aksesibilitas WCAG 2.1 AA (mode terang dan gelap). Iframe Google Maps dapat menggantung event `load`; tes memakai `waitUntil: 'domcontentloaded'`.

CI GitHub Actions (`.github/workflows/ci.yml`) menjalankan Pest, Pint, `composer audit`, build aset, lalu Playwright + axe pada setiap push ke `main` dan setiap pull request.

Catatan untuk menulis tes panel Filament:
- Penilaian tombol tampil atau tersembunyi memakai model yang sudah dimuat ulang (`refresh()`). Model lama memberi hasil keliru.
- Relation manager diuji dengan `['ownerRecord' => ..., 'pageClass' => ...]`.
- Satu kali tes penuh memakan sekitar 2 sampai 3 menit karena tes Livewire relatif lambat.

## 10. Gerbang mutu

`scripts/gerbang-mutu.sh` memeriksa hal-hal yang tidak terlihat oleh tes di memori: rahasia atau data pribadi yang terlacak Git, penjaga `project:init` pada entrypoint, sintaks PHP, kerentanan dependensi, tes penuh, kondisi basis data asli setelah kontainer dihidupkan ulang (tanpa izin liar, log tidak dapat diubah), konsistensi data, dan uji pemulihan cadangan. Proses berhenti pada kegagalan pertama dan menjelaskan sebabnya.

Gerbang yang sama juga berjalan tanpa Docker di CI: Pest, `vendor/bin/pint --test`, `composer audit`, build Vite, Playwright, dan axe. Jalankan `vendor/bin/pint` sebelum commit agar pemeriksaan format tidak gagal. Direktori `app/Policies` dikecualikan lewat `src/pint.json` karena `RolePolicy.php` dan `UserPolicy.php` dihasilkan Shield dan ditimpa setiap startup; jangan memformat keduanya secara manual.

## 11. Pencadangan dan pemulihan

Lihat `PEMULIHAN.md`. Cadangan memuat data pribadi warga: jangan di-commit (folder `cadangan/` sudah di `.gitignore`) dan simpan terenkripsi di luar mesin.

## 12. Menuju produksi

Nilai bawaan pengembangan **tidak boleh** dipakai di produksi. Jalankan `php artisan app:periksa-produksi` sampai hasilnya SIAP. Daftar yang diperiksanya dan hal yang harus diperhatikan:

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` berawalan `https://`, `SESSION_SECURE_COOKIE=true`, `LOG_LEVEL` warning atau error.
- Pengguna basis data khusus dengan kata sandi kuat, bukan `root` dan bukan nilai bawaan boilerplate. Jangan membuka port basis data ke luar (pemetaan `13306:3306` pada `docker-compose.yml` hanya untuk pengembangan).
- Hapus akun demo.
- Pasang dependensi tanpa paket pengembangan (`composer install --no-dev --optimize-autoloader`). Entrypoint bawaan memasang paket pengembangan juga.
- `project:init` tidak berjalan di produksi (dijaga entrypoint), sehingga basis data produksi awalnya kosong. Siapkan dengan `docker compose exec php php artisan migrate --force`, lalu `docker compose exec php php artisan app:siapkan-produksi` (jalankan tanpa opsi `-T` agar kata sandi dapat diketik). Perintah ini mengisi data acuan (peran, izin, 20 layanan, persyaratan, pengaturan situs) tanpa akun demo dan membuat Super Admin pertama dengan kata sandi kuat. Ia menolak berjalan bila sudah ada satu pun akun.
- Jadwalkan `scripts/cadangkan.sh` dan uji pemulihan secara berkala.
- Tidak ada pekerja antrean yang dijalankan. Bila kelak ada fitur yang memakai antrean, pekerja perlu ditambahkan.
- Isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` (daftarkan redirect URI yang sama di Google Cloud Console) agar login Google aktif. Isi `MAIL_MAILER=smtp` beserta `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, dan `MAIL_FROM_NAME` agar email OTP lupa kata sandi benar-benar terkirim; `MAIL_MAILER=log` tidak mengirim email. Contoh variabel ada di `.env.produksi.example`.

## 13. Alur kerja Git (NFR-26)

Cabang utama `main`. Pesan commit berawalan jenis perubahan: `feat`, `fix`, `refactor`, `test`, `docs`, `chore`. Jalankan `scripts/gerbang-mutu.sh --cepat` sebelum commit biasa dan versi lengkap sebelum perubahan besar. Setiap push ke `main` dan pull request menjalankan `.github/workflows/ci.yml` (Pest, Pint, audit, build, Playwright, axe); jangan merge sebelum hijau. Setelah `git pull` yang mengubah `php/` atau `docker-compose.yml`, jalankan `docker compose up -d --build`.

## 14. Masalah yang pernah terjadi dan pelajarannya

| Kejadian | Pelajaran |
|---|---|
| Restart kontainer menghapus seluruh data karena `project:init` berjalan di setiap start | Inisialisasi destruktif hanya pada lokal dan basis data kosong. Dijaga gerbang mutu |
| `composer remove` ikut mencabut paket yang dipakai kode karena hanya terpasang sebagai dependensi | Deklarasikan dependensi langsung dan periksa daftar yang ikut dicabut |
| Generator Shield menimpa kebijakan dan memberi izin berlebih saat startup | Kebijakan penting berbasis peran di kode, dinamai khusus, didaftarkan eksplisit, dan diuji pada kondisi startup |
| `docker compose exec` menelan masukan loop pada skrip bash | Selalu beri `</dev/null` atau baca loop lewat descriptor terpisah |
| Tempelan blok besar ke terminal zsh dengan fitur otomatis merusak kode | Simpan blok besar lewat editor, atau matikan `DISABLE_MAGIC_FUNCTIONS` di zsh, lalu periksa dengan md5 |
| Pesan penolakan hapus atau ganti nama peran inti tidak pernah tampil (galat berkunci `name`, sedangkan kolom formulir bernama `data.name`) | Uji penerimaan manual di panel menangkap hal yang lolos dari tes otomatis. Tes kini memeriksa pesan yang benar-benar terkirim ke pengguna, bukan hanya bahwa penolakan terjadi |
| Kode OTP lupa kata sandi tidak sampai ke email (`MAIL_MAILER=log`) | Pada pengembangan lokal email hanya ditulis ke `src/storage/logs/laravel.log`. Untuk pengiriman nyata isi `MAIL_MAILER=smtp` beserta `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dan `MAIL_FROM_ADDRESS`, lalu jalankan `php artisan config:clear` (atau restart kontainer). Bila akun sendiri terkunci, reset hanya akun yang bersangkutan lewat Tinker: `docker compose exec php php artisan tinker --execute='$u = App\Models\User::where("email", "superadmin@demo.test")->firstOrFail(); $u->forceFill(["password" => Illuminate\Support\Facades\Hash::make("kata-sandi-baru")])->save();'` Ganti alamat dan kata sandi; jangan menjalankan `db:seed`, karena `UserSeeder` memakai `updateOrCreate` dan akan mengatur ulang kata sandi semua akun demo. |
| Tombol Google menampilkan "Login Google belum diaktifkan" atau `redirect_uri_mismatch` | Isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` di env aktif (`src/.env` atau `.env.produksi`), daftarkan redirect URI yang sama persis di Google Cloud Console, lalu `php artisan config:clear`. Email akun Google juga harus sudah diverifikasi. |
| Tombol tampil/sembunyikan kata sandi tertutup ikon mata | Tombol memakai `aria-pressed`, label aksesibel yang berubah, dan dua ikon yang ditukar CSS; isian tetap `type="password"` sampai pengguna memilih menampilkan. |
| Fatal error 500 di halaman panel ber-`FileUpload` setelah memanggil `fetchFileInformation(false)` | Paket `joshembling/image-optimizer` meng-alias `BaseFileUpload` ke kelas yang tidak memiliki metode itu. Perlindungan disk publik dipindah ke override `FileUpload::configureUsing` di `AppServiceProvider` (`afterStateHydrated` + `getUploadedFileUsing`). |
| Halaman publik/panel 500 saat disk publik S3 gagal (`throw => true`) | Semua akses berkas publik lewat `PenyimpananPublik` yang menangkap `Throwable`; kait `FileUpload` dibungkus try/catch; diuji dengan disk mock yang melempar (`PenyimpananPublikTest`). |
