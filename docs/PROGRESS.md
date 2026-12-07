# PROGRESS: Sistem Pelayanan Administrasi Desa Bojong

> File serah-terima antar sesi Claude. Kirim file ini di awal percakapan baru, lalu minta
> Claude melanjutkan dari bagian "Langkah Berikutnya". Perbarui setiap satu tahap selesai.
> Terakhir diperbarui: 2026-12-05

## 1. Ringkasan Proyek
- Website pengajuan dan pemantauan layanan administrasi Balai Desa Bojong, Kab. Tangerang (tugas kelompok PPL).
- Sistem TIDAK menerbitkan surat. Surat diambil langsung di balai desa dengan tanda tangan dan stempel basah.
- Empat peran: Masyarakat, Petugas Desa, Administrator, Super Admin.
- Stack (dari boilerplate `~/boilerplate/start.sh`): Docker, Nginx HTTPS (`https://desa-bojong.test`),
  PHP 8.3, Laravel 12, Filament 3.3 (Shield + Logger), MariaDB 10.11, Pest 3.
- Lokasi proyek: `~/perkuliahan/desa-bojong` (kode Laravel di `src/`).
- Pola kerja: Claude memberi kode lengkap + lokasi file + perintah uji. Pengguna menjalankan di terminal WSL dan menempel hasilnya.
  Dokumen proyek (BRD/PRD) diberikan sebagai teks salin-tempel ke Word, bukan file unduhan.

## 2. Dokumen Acuan
| Dokumen | Status | Catatan |
|---|---|---|
| SRS (101 hlm) | Final | Bila beda dengan BRD, BRD jadi patokan |
| BRD v2 | Selesai | `docs/BRD SISTEM PELAYANAN ADMINISTRASI DESA BOJONG.pdf` (FR-01..51, BR, NFR) |
| PRD | Selesai (67 hlm) | `docs/PRD SISTEM PELAYANAN ADMINISTRASI DESA BOJONG.pdf` |
| Desain Figma | Ada (29 hlm PDF) | Hlm 23 kosong. Selisih dengan BRD: lihat bagian 8 |

## 3. Aturan Kerja Koding
- Alur: `dcm Model` -> isi migration -> `dca migrate` -> `dcf Model`. `dcf` hanya setelah migration DAN seeder final.
- Nama tabel tidak jamak dan ditulis eksplisit di model (`protected $table`).
- Alias terminal: `dcu`, `dcd`, `dca <artisan>` (artisan di kontainer PHP, contoh `dca tinker --execute="..."`), `dci`, `dcp "pesan"`, `dcm`, `dcf`, `dcr`.
- Reset data lokal sengaja: `dca project:init` (migrate:fresh + seeder, MENGHAPUS SELURUH DATA). Start atau restart kontainer TIDAK lagi mereset data. Rekan yang `git pull` perubahan di `php/` harus `docker compose up -d --build`.
- Pembuatan `.env` (dibaca dari `php/docker-entrypoint.sh`): `src/.env` dibuat HANYA bila belum ada, dari heredoc di skrip itu (bukan dari `src/.env.example`), memakai `PROJECT_NAME` dari `.env` di root. Bawaannya: APP_LOCALE=id, APP_FALLBACK_LOCALE=en, APP_TIMEZONE=Asia/Jakarta, APP_ENV=local, APP_DEBUG=true, DB root/`p455w0rd` (KHUSUS pengembangan lokal; produksi wajib diganti dan diperiksa dengan `app:periksa-produksi`). Proyek dibuat dari `raugadh/fila-starter:2.0` hanya bila `src/` kosong. `src/.env.example` hanya acuan dan sudah disamakan dengan heredoc itu (dijaga `EnvContohTest`).
- Dependensi: sebelum `composer remove`, periksa apa saja yang ikut dicabut (paket yang hanya terpasang sebagai dependensi paket lain ikut hilang). Setiap paket yang dipakai langsung oleh kode (trait, model, plugin) harus tertulis di `composer.json` bagian `require`; dijaga `DependensiLangsungTest`. Urutan aman mencabut paket: deklarasikan dependensi langsung, hapus referensi di kode dan konfigurasi, baru `composer remove`, lalu gerbang mutu.
- Keamanan dependensi: jalankan `docker exec -w /var/www/html desa-bojong_php composer audit` secara berkala dan sebelum rilis (gerbang mutu sudah memuatnya). Boilerplate membawa `composer.lock` lama, jadi proyek turunan wajib memperbaruinya di awal. Satu batasan: `composer update` tetap di dalam batas versi `composer.json` (`^12.0`, `^3.3`).
- Gerbang mutu: jalankan `scripts/gerbang-mutu.sh --cepat` sebelum commit biasa dan `scripts/gerbang-mutu.sh` (lengkap) sebelum perubahan besar atau akhir sesi. Kegagalan pertama menghentikan proses dan menampilkan sebabnya.
- Tes UI Filament (`tests/Feature/Ui*Test.php`): `Livewire::test(Halaman::class)` setelah `actingAs()` dan `Filament::setCurrentPanel(Filament::getPanel('admin'))`. Asersi visibilitas tombol WAJIB memakai model yang sudah di-`refresh()` (model basi memberi hasil keliru, terbukti). Relation manager: `['ownerRecord' => ..., 'pageClass' => ...]`. Aksi header: `callTableAction(CreateAction::class, data: [...])`. Satu `dca test` penuh sekitar 5 menit (tes Livewire 1 sampai 12 detik); untuk satu berkas: `dca test --filter='NamaBerkasTest'`. Filter `--filter` mencocokkan NAMA TES/KELAS, bukan nama berkas.
- Kebiasaan terminal (zsh + oh-my-zsh): JANGAN menempel blok besar langsung ke terminal. `url-quote-magic` menyisipkan backslash setelah URL (merusak kode, terbukti: `\]\)\;`), dan `#!` atau `<!` memicu history expansion sehingga baris sisa dieksekusi dan terminal bisa tertutup. Jalur aman: tempel ke berkas lewat editor (`touch x.sh; code x.sh`), lalu `bash x.sh; rm x.sh`, dan cek md5 bila diberikan. Perbaikan permanen: `DISABLE_MAGIC_FUNCTIONS="true"` di `~/.zshrc` (berlaku di terminal BARU).
- Skrip bash: (1) jangan memakai `grep -q` di pipeline ber-`pipefail` (SIGPIPE membuat pipeline dianggap gagal secara acak), pakai `grep ... >/dev/null`; (2) `docker compose exec` meneruskan stdin dan MENELAN masukan loop `while read`: selalu beri `</dev/null` atau baca loop lewat file descriptor terpisah, dan cocokkan jumlah item yang diproses dengan jumlah yang seharusnya; (3) docker tiruan di sandbox harus meniru perilaku asli (termasuk menghabiskan stdin), kalau tidak bug seperti ini lolos.
- BACKEND DULU, tampilan (Blade) belakangan. Aturan bisnis ada di service dan dibuktikan dulu lewat skrip/test.
- Status [x] hanya bila ada bukti (keluaran uji). Kode yang baru diberikan = [~].
- Filament: resource di `src/app/Filament/Admin/Resources`, halaman list memakai "s" (`ListJenisLayanans`), relation manager di `.../NamaResource/RelationManagers`, halaman khusus di `src/app/Filament/Admin/Pages`, widget di `.../Widgets`.
- Panel: `app/Providers/Filament/AdminPanelProvider.php` (id `admin`, path `/admin`, SPA, plugin Shield, Themes, AuthUIEnhancer, Overlook, EditProfile, LightSwitch). Grup menu: Pelayanan, Master Data, Pengaturan, Administration (nama grup harus sama persis dengan string di resource).
- Test Pest: `dca test` (SQLite memori, tiap test menjalankan `$this->seed()`; env `testing` melewati `PermohonanSeeder`). Helper: `tests/Support/Skenario.php`. Skrip uji lama (`uji_pengajuan.php`, `uji_audit.php`) sudah digantikan suite Pest dan dihapus.
- Akun demo (seeder): superadmin/admin/petugas/warga `@demo.test`, kata sandi `password` (hanya lokal).

## 4. Keputusan yang Dipertahankan
**Bisnis**
- Status permohonan hanya 5: Diajukan -> Dalam Pemeriksaan -> Perlu Perbaikan (kembali ke Dalam Pemeriksaan) -> Diproses -> Siap Diambil.
- Tidak ada Selesai, Ditolak, Dibatalkan, pembatalan, notifikasi WA/SMS/email, integrasi Dukcapil.
- Admin dan Super Admin TIDAK memverifikasi permohonan (BR-05, BR-33). Hanya Petugas.
- Nomor pengajuan `REG-[KODE]-[TAHUN]-[URUT]` (contoh `REG-SIU-2026-0001`), urut global per tahun, unik (indeks tahun+urut).
- NIK 16 digit, unik. Berkas PDF/JPG/JPEG/PNG maks 5 MB per berkas, disk privat, nama acak, jenis dicek dari isi berkas.
- Login satu halaman untuk semua peran (email + kata sandi). Masyarakat tidak boleh masuk panel.
- Lupa Kata Sandi serta Profil/Ubah Kata Sandi: ada di desain, masuk Versi 1.1 (di luar BRD).
- 20 layanan mengikuti BRD (bukan 12 contoh Figma). Persyaratan kondisional (SKTM, Beda Nama, Ahli Waris, Ijin Keramaian, Surat Keterangan Umum, Surat Pindah pada KK) belum wajib, menunggu konfirmasi desa.
- Dokumen hanya boleh dibuka pemilik permohonan dan Petugas (PRD diam soal ini; dipilih akses tersempit). Admin/Super Admin ditolak.
- Aturan turunan (tidak tertulis eksplisit di BRD): permohonan baru boleh Diproses setelah SEMUA dokumennya ditandai Sesuai.

**Teknis**
- Role lewat Spatie/Shield: `masyarakat`, `petugas`, `admin`, `super_admin`. Tidak ada kolom `role` di `users`. Satu akun = satu role. Super Admin tanpa tabel profil.
- Empat role inti tidak boleh dihapus/diganti nama (event model di `AppServiceProvider`).
- Aturan kewenangan TERKUNCI DI KODE (bukan permission yang bisa diubah lewat UI): BR-05/BR-33 (`AlurStatusService`, `PermohonanResource::bolehKelola`), BR-30/31/32 (`PenggunaService`, `UserPolicy`). Permission Shield hanya untuk akun, role, log aktivitas (`HakAksesSeeder`, bersifat menambah). Pengaturan Situs, Laporan, Daftar Permohonan memakai pengecekan role.
- Startup kontainer (`ProjectUpdate`/`ProjectInitialize`) menjalankan `shield:generate` dan memberi role `super_admin` SELURUH permission (terbukti di DB sungguhan; tes memori tidak melihatnya). Karena itu: (1) berkas `*Policy.php` milik resource yang tidak dikecualikan ditimpa tiap start, jadi kebijakan penting bernama non-standar dan didaftarkan eksplisit di `AppServiceProvider` (`AkunPolicy`, `KelolaLayananPolicy`, `PersyaratanPolicy`, `LogAktivitasPolicy`); (2) `PermohonanResource`, `JenisLayananResource`, `ActivityResource` dikecualikan lewat `filament-shield.exclude.resources`; (3) izin halaman/widget dimatikan (`entities.pages/widgets = false`); (4) aturan inti berbasis ROLE di kode, bukan permission (BR-05/33, log hanya dilihat Super Admin dan tidak bisa diubah/dihapus siapa pun). `UserPolicy.php` dan `RolePolicy.php` dikelola Shield: JANGAN diedit. Tes `KondisiStartupTest` meniru kondisi startup.
- Shield: `define_via_gate=false` (tidak ada bypass Gate otomatis untuk super_admin).
- Perubahan status HANYA lewat `AlurStatusService::ubah()`; status awal lewat `catatAwal()`. Tanpa petugas (sistem) hanya boleh PerluPerbaikan -> DalamPemeriksaan.
- Master data (JenisLayanan, Persyaratan) hanya untuk admin/super_admin lewat `JenisLayananPolicy`/`PersyaratanPolicy` (berbasis role, tidak bisa dilonggarkan lewat UI).
- Pengajuan dan perbaikan HANYA lewat `PengajuanService` (halaman Blade cukup memanggilnya).
- Log aktivitas (FR-51): logger otomatis Filament Logger DIMATIKAN (`config/filament-logger.php`). Pencatatan eksplisit: trait `LogsActivity` (User, JenisLayanan, Persyaratan, PengaturanSitus), listener `CatatAutentikasi`, `AlurStatusService`, `PenggunaService`. Log name: Autentikasi (login/logout/login_gagal), Akun (+event `peran`), Layanan, Persyaratan, Pengaturan, Permohonan (event `diajukan`, `status` dengan dari/ke). Kata sandi tidak dicatat. Hanya Super Admin yang bisa melihat (permission `view_any_activity`), tanpa permission ubah/hapus. Seeding tidak dicatat.
- `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`.
- Batas unggah: PHP 128M (`php/local.ini`), Nginx `client_max_body_size 64M` (`nginx/default.conf`).
- Disk `local` (privat) tidak memasang rute `/storage/...` (`serve => false` di `config/filesystems.php`); dokumen hanya lewat `DokumenController`.

## 5. Struktur Tabel
| Tabel | Kolom utama |
|---|---|
| `users` (+ no_hp, status_akun) | bawaan + `no_hp` string(15), `status_akun` default `aktif` |
| `admin`, `petugas` | `user_id` (PK+FK users), `nip` |
| `masyarakat` | `user_id` (PK+FK users), `nik` unik(16), `alamat` |
| `jenis_layanan` | `kode` unik, `nama_layanan`, `deskripsi`, `estimasi_waktu`, `aktif` |
| `persyaratan` | `jenis_layanan_id`, `nama_persyaratan`, `tipe_persyaratan` (dokumen/isian), `tipe_input` (teks/area_teks/angka/tanggal/pilihan), `opsi` json, `wajib`, `keterangan`, `urutan` (otomatis bila kosong), `aktif` |
| `permohonan` | `user_id` (-> masyarakat), `jenis_layanan_id`, `nomor_permohonan` unik, `tahun`, `urut` (unik gabungan), `tanggal_pengajuan`, `alasan_pengajuan`, `status`, `catatan_petugas` |
| `isian_permohonan` | `permohonan_id`, `persyaratan_id` (unik gabungan), `nilai_isian` |
| `dokumen` | `permohonan_id`, `persyaratan_id` null, `nama_file`, `lokasi_file`, `tipe_file`, `ukuran_file` (byte), `status_verifikasi` (belum_diperiksa/sesuai/tidak_sesuai), `tanggal_upload` |
| `riwayat_status` | `permohonan_id`, `petugas_id` null (-> petugas), `status`, `keterangan`, `waktu_perubahan` |
| `pengaturan_situs` | nama_situs, tagline, logo, foto_beranda, nama_instansi, alamat_kantor, kode_pos, telepon, whatsapp, email, jam_layanan, judul_hero, deskripsi_hero, pengumuman, judul_informasi, isi_informasi, struktur_organisasi json, langkah_alur json, catatan_pengambilan, teks_footer |
| `berita` | judul, slug unik, kategori, ringkasan, isi, gambar, penulis, status (draf/terbit), tanggal_terbit, unggulan |

## 6. Status Pengerjaan
Legenda: [x] terbukti (ada keluaran uji/konfirmasi pengguna), [~] kode sudah diberikan tapi belum terbukti, [ ] belum dikerjakan.

**Fondasi**
- [x] Boilerplate, kontainer, BRD, PRD, diagram 6.6 dan 6.7
- [x] 14 migration, 2 enum status (+ `StatusVerifikasiDokumen`), 11 model + relasi
- [x] `User.php` (relasi profil, `canAccessPanel()` berbasis role aktif), 4 role, `HakAksesSeeder`
- [x] Seeder: 20 layanan, 51 persyaratan (SRS 6.4), pengaturan situs + struktur pelayanan, 4 berita contoh, 5 permohonan contoh + 10 dokumen PDF (env local)

**Panel pengelola (Filament)**
- [x] `JenisLayananResource` + `PersyaratanRelationManager` (form dinamis, aturan hapus/nonaktif)
- [x] `PengaturanSitusPage` + branding panel dinamis dari `pengaturan_situs`
- [x] `PermohonanResource` (hanya petugas) + aksi status + `DokumenRelationManager` + `RiwayatRelationManager` + `DokumenController`
- [x] Kelola Akun: `UserResource` + `PenggunaService` + `UserPolicy` (BR-30/31/32)
- [x] Dashboard per peran (widget statistik petugas/pengelola, 2 grafik, permohonan terbaru; admin tanpa tombol Periksa)
- [~] `LaporanPage`: route dan query terbukti, tampilan di browser belum dikonfirmasi. Ekspor = Versi 1.1.

**Logika bisnis (service)**
- [x] Konsistensi status-riwayat (NFR-29): pengaman model `Permohonan::denganIzinUbahStatus()` (hanya `AlurStatusService` boleh ubah status, selainnya `LogicException`), perintah `dca app:periksa-konsistensi`, `KonsistensiTest`. Menyiapkan status di tes: `Skenario::paksaStatus()` (query builder).
- [x] `AlurStatusService` (teruji tinker: admin ditolak, transisi tidak sah ditolak, Diproses diblokir bila dokumen belum Sesuai)
- [x] `PengajuanService` ajukan + perbaiki: 15 skenario lulus (`uji_pengajuan.php`). Catatan: berkas masih palsu (`UploadedFile::fake`), unggah sungguhan baru teruji saat ada halamannya.
- [x] Pencatatan aktivitas FR-51: 12 skenario lulus (`uji_audit.php`)

**Infrastruktur dan keamanan**
- [x] Keputusan FR-20 (2026-11-30, diserahkan pengguna kepada Claude): pilihan A. Hasil verifikasi dokumen dicatat per dokumen; kesesuaian data isian dicatat sebagai keputusan petugas (Minta Perbaikan dengan catatan wajib, atau lanjut Diproses) pada riwayat status. Alasan: sesuai desain Figma dan keputusan desain #4, selaras dengan alur Perlu Perbaikan yang berjalan, tanpa tambahan skema. Verifikasi per isian (opsi B) = pengembangan v1.1 bila desa membutuhkannya.
- [x] Kesiapan produksi (2026-11-30): `app:siapkan-produksi` mengisi data acuan (4 peran, izin, 20 layanan, 51 persyaratan, pengaturan situs) TANPA akun demo dan permohonan contoh, lalu membuat Super Admin pertama (isian kata sandi tersembunyi, minimal 12 karakter, bukan nilai bawaan, tidak sama dengan email atau nama, tidak pernah dicetak; email berdomain demo ditolak). Semua masukan divalidasi sebelum menyentuh basis data; data acuan dan akun dibuat dalam satu transaksi; menolak berjalan bila sudah ada satu pun akun. Terbukti: `SiapkanProduksiTest` (8 tes) dan uji nyata di MariaDB pada basis data sementara (20 migrasi, prompt interaktif, penjaga menolak jalan kedua, hasil akun=1 demo=0 permohonan=0 peran=super_admin, basis data pengembangan tidak tersentuh). Prosedur produksi ada di `docs/PANDUAN.md` bagian 12.
- [x] Uji penerimaan manual panel admin (2026-11-30, dijalankan pengguna): petugas A1-A10, administrator B1-B11, Super Admin C1-C6, masyarakat D1, kesan umum E1-E3 sesuai, dengan dua temuan UX pada halaman Peran (paket Shield) yang SUDAH DIPERBAIKI dan diverifikasi ulang di browser: (1) penolakan hapus atau ganti nama peran inti bekerja pada data tetapi tanpa pesan (galat berkunci `name`, kolom formulir `data.name`; diagnosis dengan tes sementara membuktikannya). Perbaikan: kunci galat ganda `name` dan `data.name` (pesan tampil di kolom Nama), dan `PelindungPeranInti` (kait `before` plus `cancel()` pada aksi Hapus halaman, baris, dan massal) yang menampilkan notifikasi merah, semua-atau-tidak-sama-sekali; (2) notifikasi keberhasilan pada halaman Peran dilaporkan tidak tampak: server terbukti mengirim "Data berhasil dibuat/dihapus", dan setelah perbaikan dilaporkan OK di browser. Pelajaran: tes otomatis memeriksa bahwa penolakan terjadi, bukan bahwa pengguna membaca pesannya; kini ada `PeranUiTest`. Tangkapan layar (12 berkas) di `docs/tangkapan-layar/`.
- [x] Dokumentasi teknis (NFR-25, NFR-23): `docs/PANDUAN.md` (ringkasan, menjalankan dan perilaku startup, perintah harian, arsitektur, aturan bisnis, keamanan, pengujian, gerbang mutu, menuju produksi, alur Git, pelajaran), `README.md` (bagian Tentang Project dan tautan dokumentasi), `docs/PEMULIHAN.md`. Belum diuji oleh rekan pada mesin bersih (disarankan).
- [x] Entrypoint tidak lagi menghapus data (2026-11-30): TEMUAN KRITIS: Step 8 `php/docker-entrypoint.sh` menjalankan `project:init` (= `ProjectInitialize`: `migrate:fresh` + `db:seed`) di SETIAP start kontainer, jadi restart menghapus seluruh data (terbukti dengan penanda yang hilang; 8 kali reset tanpa disadari; di produksi akan menghapus semua permohonan warga). Perbaikan: `project:init` hanya bila `APP_ENV=local` DAN jumlah akun terbaca persis 0; selain itu (termasuk gagal membaca) hanya `project:update`. Terbukti: penanda selamat setelah restart, log "Data dipertahankan". Dijaga permanen oleh langkah 3 gerbang mutu. Skrip tertanam di image, perubahan butuh `docker compose up -d --build`. Reset data lokal sengaja: `dca project:init`.
- [x] Penggantian paket abandoned `z3d0x/filament-logger` (2026-11-29): `LogAktivitasResource` buatan sendiri (hanya-baca, hanya Super Admin lewat `LogAktivitasPolicy`, filter kategori/peristiwa/tanggal, rincian data perubahan), dikecualikan dari generator Shield (`filament-shield.exclude.resources`); paket dicabut, `composer audit` bersih tanpa paket abandoned. INSIDEN: `composer remove` pertama ikut mencabut `spatie/laravel-activitylog` (hanya terpasang sebagai dependensi paket itu) dan mematikan seluruh aplikasi; gerbang mutu menangkapnya dan dibatalkan dengan git. Perbaikan: `spatie/laravel-activitylog` dan `spatie/laravel-permission` dijadikan dependensi langsung (versi tidak berubah) dan dijaga `DependensiLangsungTest`. Teruji: `LogAktivitasTest`, gerbang mutu lengkap lulus.
- [x] Gerbang mutu satu perintah TERBUKTI di mesin asli (11 langkah): `scripts/gerbang-mutu.sh` (lengkap 3 sampai 6 menit) dan `--cepat`. Memeriksa: kontainer aktif, tidak ada `.env`/cadangan/dump/sertifikat terlacak Git, penjaga `project:init` pada entrypoint, sintaks PHP, `composer audit`, tes penuh, restart kontainer lalu kondisi basis data asli (tanpa izin halaman/widget/log liar, Super Admin tidak dapat mengubah log) dan tes keamanan ulang, konsistensi status-riwayat, uji pemulihan. Sudah menangkap dua kerusakan nyata (penggantian filament-logger; entrypoint tanpa penjaga).
- [x] Kategori layanan (kebutuhan desain): kolom `jenis_layanan.kategori` (teks maks 50, boleh kosong, berindeks), seeder mengisi 20 layanan ke 4 kelompok (Kependudukan & Domisili 6, Keluarga & Catatan Sipil 7, Keterangan Umum 5, Keterangan Usaha & Ekonomi 2) hanya bila kosong sehingga perubahan Admin tidak tertimpa, form Filament dengan saran kategori yang sudah ada, kolom dan filter Kategori, perubahan tercatat di log. Teruji: `KategoriLayananTest` (259 tes lulus, 1041 assertion). Basis data lama: `dca migrate` lalu `dca db:seed --class=JenisLayananSeeder`.
- [x] Pembaruan dependensi keamanan (2026-11-29): `composer.lock` bawaan boilerplate sangat usang (Laravel v12.8.1, Livewire v3.6.2 yang punya celah RCE, Filament v3.3.10, Symfony http-foundation v7.2.5). `composer audit` awal: 75 advisori di 21 paket; setelah `composer update --with-all-dependencies`: 0 advisori, 254 tes tetap lulus.
- [x] Halaman galat berbahasa Indonesia (`resources/views/errors/*`, mandiri tanpa Vite) + `app:periksa-produksi` (APP_ENV/DEBUG/KEY/URL https, cookie sesi aman, kata sandi basis data lemah, akun demo, kata sandi "password", Super Admin aktif). Tes: `HalamanGalatTest`, `ProduksiTest`.
- [x] Pencadangan dan pemulihan (NFR-18) TERBUKTI di MariaDB sungguhan: `scripts/uji-pemulihan.sh` lulus (19 dari 19 tabel identik berikut checksum, 166 baris, 11 berkas identik SHA-256, aplikasi lolos `app:periksa-konsistensi` pada data pulihan). Skrip berjalan di HOST (mariadb-dump hanya ada di kontainer db). Cadangan di `cadangan/` (di `.gitignore`, memuat data pribadi). Panduan: `docs/PEMULIHAN.md`. Skrip uji menolak lulus bila jumlah tabel yang dibandingkan tidak sama dengan jumlah tabel yang ada.
- [x] Kondisi startup kontainer teruji di DB sungguhan setelah restart: generator hanya memproses Role dan User, `izin total 12` (admin 5, super_admin 12), Super Admin dapat MELIHAT log tetapi tidak dapat mengubah/menghapusnya. `LogAktivitasPolicy`, `KondisiStartupTest`, izin ubah/hapus log tidak lagi dibuat. 123 tes lulus. Tabel "Page/Widget Permissions" di log startup hanya tampilan: `shield:generate --all` tidak menyimpan izin page/widget (terbukti: 12 izin sebelum dan sesudah, page/widget = 0).
- [x] Batas unggah Nginx `client_max_body_size 64M` (teruji: halaman 200, unggah 25 MB lolos Nginx (405 dari Laravel), 70 MB ditolak 413)
- [x] `DatabaseSeeder` mematikan log saat seeding (teruji: 0 baris log setelah `migrate:fresh --seed`)
- [x] Proteksi 4 role inti (event `Role::deleting/updating` di `AppServiceProvider`; teruji tinker: hapus dan ganti nama ditolak, peran non-inti bebas). Uji lewat halaman Role di browser belum dikonfirmasi.

**Desain publik (Blade) — portal masyarakat (2026-12-03)**
- [x] Redesign total halaman publik (beranda, katalog/detail layanan, profil desa, masuk/daftar, dashboard warga, formulir pengajuan/perbaikan, status/riwayat, halaman sukses, halaman galat) dengan fondasi Institusional Bersih: palet putih-ungu Kabupaten Tangerang (ungu-900 `#3B1F5E`, ungu-700 `#6D3AA0`, lavender `#F4EEFB`, kertas putih), tipografi Plus Jakarta Sans (self-hosted, 400–800), radius 8–16px, bayangan halus, inline SVG ikon (~50), ilustrasi SVG Balai Desa; `src/public/css/publik.css` (mobile-first 640/760/900/1000/1200, tanpa build step) dan `src/public/js/publik.js` (tanpa dependensi). Animasi: progres gulir, reveal on scroll (`akan-muncul` + `--jeda`), angka berjalan, drawer, overlay pencarian, dropdown, tema gelap, dialog keluar, form progress; pengumuman marquee; jam layanan berjalan (WIB via `window.SITUS_LAYANAN`); peta kantor diganti ilustrasi SVG (`x-publik.peta-lokasi`, tanpa iframe); tombol WhatsApp/pusat bantuan melayang (`.tombol-wa-kontak`, mengecil menjadi lingkaran di ponsel). Halaman galat publik: tata letak split dua kolom + aksi kembali ke beranda; `lang="id"`, aksesi lanjut.
- [x] Detail layanan: hero dengan ringkasan pengajuan + poin alur pengajuan; CTA dinamis berdasarkan status akun (`Ajukan Layanan Ini` / `Masuk untuk Mengajukan`).
- [x] Backend panel admin: login kustom Filament layar penuh (`App\Filament\Pages\Auth\Login` + view `filament.admin.pages.auth.login` dan layout tanpa kartu bawaan) dengan tautan kembali ke portal desa yang menonjol, panel ungu editorial, form putih, serta footer responsif; dashboard kustom dengan banner sambutan ungu dan aksi cepat sesuai peran (petugas 3 aksi, admin/super admin 5 aksi); branding panel (font Plus Jakarta Sans, primer ungu-900 `#3B1F5E`), sidebar ungu gelap dengan kontras label/ikon yang sudah diperbaiki, footer identitas + tautan portal, avatar inisial lokal (tanpa Gravatar), dan tema `src/resources/css/filament/admin/theme.css`. Grafik dashboard memakai palet ungu; sumbu donat disembunyikan dan label layanan disingkat agar tidak terpotong di ponsel. Menu Berita Desa, badge draf, filter status/kategori, aksi lihat di portal, serta dialog hapus berbahasa Indonesia.
- [x] Berita desa: tabel `berita`, model `Berita` (scope terbit, URL slug, ringkasan, tanggal Indonesia, log aktivitas), seeder 4 kabar contoh, `BeritaResource` untuk admin/super admin (CRUD, unggah gambar ke disk publik, unggulan, status draf/terbit, badge draf), serta halaman publik `/berita` dan `/berita/{slug}` dengan pencarian, filter kategori, sorotan utama, kartu, dan dark mode. Beranda menampilkan tiga kabar terbaru. Gambar kosong memakai komposisi editorial (pola dokumen, cincin, monogram, ikon kategori), bukan huruf besar yang kosong. Teruji: `PublikBeritaTest` (9 tes) dan uji peramban buat/ubah/hapus/unggah gambar (200, tanpa error konsol, gambar tampil 1280×720).
- [x] Struktur pelayanan desa: field repeater `struktur_organisasi` pada Pengaturan Situs (jabatan, nama opsional, ikon, deskripsi; 1–8 unit, dapat diurutkan), migrasi pengisi awal untuk basis data lama, komponen publik `x-publik.struktur-pelayanan` di beranda dan profil. Nama pejabat tidak diciptakan; administrator dapat melengkapinya. Teruji: `UiHalamanKhususTest` (simpan susunan) dan `PublikBeritaTest` (tampil di beranda).
- [x] Pengujian desain publik dan panel: `PublikBerandaLayananTest`, `PublikBeritaTest` (9 tes), `PublikMasukDaftarTest`, `HalamanGalatTest`, `PanelAksesTest`, `UiHalamanKhususTest` lulus; gerbang mutu `--cepat` 2026-12-05 lulus (355 tes, 1460 assertions, audit bersih, sintaks OK, konsistensi status OK). Tinjauan peramban 1440×950 dan 390×844 pada beranda, `/berita`, `/profil`, login admin, serta dashboard admin/petugas: tidak ada overflow horizontal, error konsol, atau permintaan gagal (selain aset yang memang dibatalkan saat navigasi).

**Penguatan produksi dan kualitas rilis (2026-12-06 .. 2026-12-07)**
- [x] Uji end-to-end Playwright + axe di `e2e/` (75 tes): 8 halaman publik, layout 320/360/390/430/768 px tanpa overflow horizontal, login warga/admin, penolakan warga ke panel, berita/pencarian/filter, tema gelap, menu seluler, pintasan `/`, tautan lewati konten, reduced motion, metadata SEO, dan axe WCAG 2.1 AA untuk halaman publik (mode terang dan gelap) serta login admin. Server uji memakai SQLite sementara lewat `scripts/e2e-server.sh`; `E2E_BASE_URL` dapat diarahkan ke instance Docker.
- [x] CI `.github/workflows/ci.yml`: pasang dependensi dari nol, build Vite, Pest, Pint, `composer audit`, lalu Playwright + axe; laporan Playwright diunggah saat gagal. Berjalan pada push ke `main`, pull request, dan manual.
- [x] SEO: canonical, Open Graph/Twitter, JSON-LD `GovernmentOrganization`/`WebSite`/`NewsArticle`/`BreadcrumbList` dengan escaping aman, `/sitemap.xml`, `/robots.txt`, RSS `/berita/feed.xml`, dan gambar sosial 1200×630.
- [x] Optimasi gambar berita: unggahan dikonversi ke WebP maksimal 1600 px dan kartu 720 px; `srcset`/`sizes` pada kartu, berita utama `eager` + `fetchpriority="high"`, serta pembersihan gambar utama/kartu saat berita diganti atau dihapus.
- [x] Nginx: gzip untuk teks, cache aset ber-hash 30 hari, aset Filament tanpa hash 1 jam, header keamanan, dan `fastcgi_hide_header` agar header dari middleware tidak dikirim ganda. CSP belum dipasang karena masih ada skrip/inline style; alasan tercatat di `SecurityHeaders`.
- [x] Aksesibilitas dan seluler: kontras teks sekunder dinaikkan (`#6b6378`), tautan lewati konten, `lang="id"`, fokus terlihat, animasi reveal/angka/marquee menghormati `prefers-reduced-motion`; axe tidak menemukan pelanggaran serius/kritis.
- [x] Konsistensi branding dan unggahan (2026-12-07): logo unggahan dari Pengaturan Situs dipakai pada header publik, favicon, JSON-LD, halaman masuk warga, login panel admin, dan branding Filament; jam layanan selalu bersumber dari `jam_layanan`; unggahan berita, logo, dan foto beranda memakai editor gambar Filament dengan preset 16:9 tanpa mengubah konversi WebP; bagan struktur pelayanan responsif dengan garis penghubung; animasi judul dan paralaks hero menghormati `prefers-reduced-motion`. Teruji `TampilanSitusTest`, `UiHalamanKhususTest`, dan E2E 75 tes.
- [x] Dokumentasi kontribusi: `README.md` ditulis ulang (tujuan, Docker, tanpa Docker, akun demo, perintah, E2E, struktur, alur PR) dan `CONTRIBUTORS.md` ditambahkan dengan penjelasan grafik kontributor GitHub.
- [x] Suite Pest final 2026-12-07: **371 tes, 1556 assertions** lulus; Pint bersih; `composer audit`, `npm audit` (E2E), dan `npm audit` (aset admin) bersih.

**Belum dikerjakan**
- [x] Logika akun masyarakat: `RegistrasiService` (FR-01), `AutentikasiService` (FR-02/03/32; pesan gagal seragam, batas 5 percobaan/menit), `PastikanAkunAktif`, `AksesPermohonanPolicy` + `Permohonan::milik()` (FR-11/43, BR-02). Teruji: `RegistrasiTest`, `AutentikasiTest`, `AksesPermohonanTest`.
- [x] Test Pest permanen: gerbang mutu lulus pada 2026-12-05: 355 tes, 1460 assertions. Lapisan service/kebijakan: pengajuan, perbaikan, alur status, audit, hak akses BR-05/30..33, peran inti, seeder, akses dokumen, registrasi, autentikasi, akses permohonan, konsistensi status, halaman galat, pemeriksa produksi, kondisi startup, kategori layanan, dependensi langsung. Lapisan UI Filament (Livewire): `UiPermohonanTest`, `UiMasterDataTest`, `UiAkunTest`, `UiHalamanKhususTest`, `LogAktivitasTest`. Halaman publik: `PublikBerandaLayananTest`, `PublikBeritaTest`, `PublikMasukDaftarTest`, `HalamanGalatTest`; alur formulir/unggahan/status warga masih perlu tes HTTP. Helper: `tests/Support/Skenario.php`.
- [~] Rapikan menu: Role dan Log Aktivitas masuk grup "Pengaturan" (override `src/lang/vendor/*/{en,id}`), Overlook dan `LatestAccessLogs` dibuang, `JenisLayananPolicy` + `PersyaratanPolicy` (master data hanya admin/super admin; sebelumnya petugas bisa mengaksesnya). Belum dikonfirmasi.
- [ ] Audit kelengkapan FR-01..51 dan BR terhadap kode (matriks `docs/TRACEABILITY.md`)
- [ ] Stub controller kosong (`JenisLayananController`, `PermohonanController`) dipakai atau dihapus (tergantung rancangan Blade)
- [~] Halaman Blade warga: masuk/daftar, beranda publik, berita, katalog dan detail layanan, profil desa, dashboard warga, formulir dinamis, status/riwayat, unggah privat, dan perbaikan sudah memiliki implementasi. Beranda, berita, katalog, detail, profil, dan panel admin sudah diuji HTTP serta tinjauan visual HP/desktop; alur formulir, unggahan, status, dan perbaikan warga masih perlu tes HTTP menyeluruh.

## 7. Peta Kode Penting (backend)
- `app/Services/AlurStatusService.php`: satu-satunya pintu ubah status (cek petugas, transisi, catatan wajib, dokumen Sesuai, riwayat + log).
- `app/Services/PengajuanService.php`: `ajukan()`, `perbaiki()`, `persyaratanAktif()`. Validasi FR-33/34/35, token anti kirim ganda, nomor dengan retry.
- `app/Http/Controllers/Publik/PermohonanWargaController.php`: daftar milik warga, formulir layanan dinamis, rincian status/riwayat, dan perbaikan; semua simpanan tetap memanggil `PengajuanService`.
- `app/Services/PenggunaService.php`: aturan akun (peran yang boleh dipilih, BR-30/31/32), `terapkan()` menyelaraskan role dan tabel profil.
- `app/Http/Controllers/DokumenController.php` + rute `dokumen.tampil` (`/dokumen/{dokumen}`); rute sementara `login` mengarah ke `/admin/login`.
- `app/Models/Berita.php`, `app/Http/Controllers/Publik/BeritaPublikController.php`, `app/Filament/Admin/Resources/BeritaResource.php`, dan `resources/views/publik/berita/*`: berita desa (publik hanya status terbit dan tanggal sudah tiba). Gambar dioptimasi `app/Support/OptimasiGambarBerita.php`; RSS di `/berita/feed.xml`.
- `app/Http/Controllers/Publik/SitemapController.php`, `resources/views/publik/sitemap.blade.php`, dan rute `/sitemap.xml`, `/robots.txt`: peta situs dan arahan mesin pencari.
- `app/Http/Middleware/SecurityHeaders.php`: header keamanan untuk seluruh respons; Nginx menambahkan header yang sama untuk aset statis dan mencegah duplikasi.
- `resources/views/components/publik/struktur-pelayanan.blade.php`: bagan struktur dari `pengaturan_situs.struktur_organisasi`; dapat diedit lewat `PengaturanSitusPage`.
- `app/Models/User.php::getFilamentAvatarUrl()`: avatar inisial lokal (data URI) tanpa Gravatar.
- `app/Policies/UserPolicy.php` (menerima record target). `app/Listeners/CatatAutentikasi.php`.
- `database/seeders/*`, `database/uji_pengajuan.php`, `database/uji_audit.php`.

## 8. Hal yang Belum Diputuskan
- Keputusan desain untuk Blade (diusulkan 2026-11-29, tidak ada keberatan; prinsip: sistem dimantapkan dulu, desain menyesuaikan): (1) kategori layanan = kolom `kategori` (teks, diedit Admin di Filament; filter halaman publik memakai nilainya), SUDAH DIBANGUN; (2) estimasi waktu tampil hanya bila terisi, statistik "rata-rata verifikasi" dihapus dari beranda; (3) Nomor KK = persyaratan isian yang ditambah Admin, bukan kolom profil; (4) catatan perbaikan v1.0 = status Tidak Sesuai per dokumen + satu catatan umum, catatan per berkas ke v1.1; (5) peta kantor diganti tautan "Buka rute" dari alamat; (6) teks Figma yang bertentangan dengan BRD (notifikasi WA/SMS, Dukcapil, batas waktu perbaikan, 2 MB, Daftar PDF/Tabel) diganti sesuai BRD; (7) info loket/penandatangan memakai `deskripsi` dan `keterangan` persyaratan; (8) halaman petugas/admin tetap Filament, laporan akhir memakai tangkapan layar panel sebenarnya sebagai pengganti wireframe PRD 8.13-8.21.
- Keputusan desain irisan 1 (Masuk dan Daftar; sumber Figma hal 3, 5, 19; diusulkan 2026-11-30): MASUK memakai email saja (bukan "NIK atau Email"), tautan "Lupa Kata Sandi?" disembunyikan (v1.1), kotak "Ingat saya" dipertahankan (didukung `AutentikasiService`), setelah masuk masyarakat ke `/beranda` dan pengelola ke `/admin` (`AutentikasiService::tujuan`). DAFTAR: ditambah kolom Alamat (BRD), petunjuk "notifikasi status via WA/email" diganti "dipakai petugas desa bila perlu menghubungi Anda" (BRD tidak memuat notifikasi), sebutan Disdukcapil dihapus dari petunjuk NIK, kata sandi minimal 8 karakter dan kotak pernyataan kebenaran data dipertahankan, setelah berhasil tampil dialog "Akun Berhasil Dibuat" dengan tombol Masuk Sekarang (tidak login otomatis). Panel samping, header, dan footer bersumber dari `pengaturan_situs` (foto_beranda, nama_instansi, alamat_kantor, kode_pos, telepon, whatsapp, email, jam_layanan, catatan_pengambilan, teks_footer): tidak perlu skema baru. Tahun hak cipta dibuat dinamis.
- Sebelum produksi: kata sandi root basis data (`p455w0rd`) tercantum di README dan docker-compose yang ter-commit ke GitHub, anggap sudah terbuka. Ganti, buat pengguna basis data khusus, hapus pemetaan port `13306:3306` ke luar, hapus akun demo, nyalakan HTTPS dan cookie aman. Verifikasi: `dca app:periksa-produksi` harus SIAP.
- Pengaturan situs (dan aturan dinamis persyaratan) belum tercantum di BRD/PRD, perlu ditambahkan singkat ke dokumen.
- Konfirmasi desa soal persyaratan kondisional dan estimasi waktu tiap layanan (kolom `estimasi_waktu` masih kosong).
- Kode 20 layanan (DOMY, DOMU, KK, KTP, PND, SKTM, BDN, MNS, MNB, WLI, BMN, AKT, KLR, KMT, WRS, BMR, KRM, DOM, SIU, UMM) bisa diubah dari Filament.
- Desain Figma perlu disesuaikan: batas 2 MB -> 5 MB, hapus teks Dukcapil/notifikasi, tambah kolom alamat di registrasi, ganti "SIPADES", halaman Super Admin belum ada desain.

## 9. Langkah Berikutnya
Posisi: backend, panel pengelola, portal publik, berita desa, struktur pelayanan, login/dashboard kustom, SEO, optimasi gambar, serta gerbang E2E/CI sudah tersedia. Suite Pest final 2026-12-07 lulus 371 tes / 1556 assertions; E2E 75 tes lulus; Pint dan audit bersih. Sisa pekerjaan adalah penerimaan akhir, aset brand dari desa, tes alur warga yang belum tersentuh, pengukuran kinerja, lalu rilis.
1. Penerimaan visual akhir dengan pengguna pada beranda, `/berita`, `/profil`, login admin, dan dashboard (desktop + ponsel). Bila logo Kabupaten Tangerang atau ekspor Figma diberikan, pasang asetnya sebagai pengganti lambang sementara; jangan mengarang nama pejabat atau data desa.
2. Uji HTTP end-to-end alur warga: formulir dinamis, unggahan dokumen (PDF/JPG/PNG maks 5 MB), status/riwayat, perbaikan, dan akses milik sendiri. Ini irisan terbesar yang belum memiliki bukti HTTP menyeluruh.
3. Sebelum produksi, pastikan `php artisan storage:link` aktif untuk gambar berita di disk publik dan jalankan `app:periksa-produksi` sampai SIAP. Penghapusan dan penggantian gambar berita sudah membersihkan berkas utama beserta kartunya.
4. Ukur NFR-07/08/10 setelah pengujian alur dan tampilan selesai; NFR-06 HTTPS dan cookie aman tetap diperiksa saat deploy. Uji juga Firefox/Safari dan perangkat fisik.
5. Di luar kode: konfirmasi dengan desa persyaratan kondisional (SKTM, Beda Nama, Ijin Keramaian, Surat Keterangan Umum, Surat Pindah pada KK) dan estimasi waktu per layanan; uji klon bersih oleh rekan (NFR-25).
6. Setelah penerimaan, jalankan gerbang mutu lengkap sebelum rilis dan pastikan CI hijau pada pull request terakhir.

## 10. Prompt Lanjut untuk Claude Baru
"Lanjutkan proyek Desa Bojong dari file PROGRESS.md ini. Jangan mulai dari awal dan jangan ubah keputusan di bagian 4.
Bedakan kode yang sudah diberikan, sudah diterapkan, dan sudah teruji. Minta file atau output terminal bila perlu.
Bahasa Indonesia santai tapi teknis, kode lengkap dengan lokasi file dan perintah terminal."
