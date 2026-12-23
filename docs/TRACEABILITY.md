# TRACEABILITY: Kebutuhan BRD terhadap Kode dan Bukti

> Terakhir diperbarui: 2026-12-23. Acuan: BRD v2 (FR-01..51, BR-01..33, NFR).
> ✅ terbukti tes otomatis (`dca test`) | 🟡 ada tapi belum teruji otomatis atau baru sebagian | 🧩 logika siap, menunggu halaman Blade | ❌ belum ada

## Fungsional (FR)
| Kode | Kebutuhan | Status | Bukti / Catatan |
|---|---|---|---|
| FR-01 | Registrasi masyarakat (NIK 16 digit unik, data wajib) | ✅ | `RegistrasiTest` (NIK, email, nomor seluler, kata sandi, atomik, peran terkunci) dan `PublikMasukDaftarTest` (halaman `/daftar`, validasi tiap isian, NIK/email ganda, batas laju, akun hasil daftar dapat masuk). |
| FR-02 | Login email + kata sandi, tolak akun nonaktif | ✅ | `AutentikasiTest` (pesan seragam, nonaktif ditolak, batas percobaan), `AksesPermohonanTest` (nonaktif di tengah sesi). Halaman login Blade (`/masuk` + dialog) memakai tombol tampil/sembunyikan kata sandi berikon, `aria-pressed`, label aksesibel, dan formulir didahulukan di ponsel. Login panel kustom (`App\Filament\Pages\Auth\Login`) diseragamkan dengan `/masuk` (label `Email`, `Kata Sandi`, `Ingat saya di perangkat ini`, tombol `Masuk ke Sistem`, panel samping di semua ukuran). Keduanya menampilkan blok **Peringatan keamanan dan privasi** di 320/390/1440 px (`autentikasi.spec.js`). |
| FR-03 | Logout, halaman terproteksi tertutup | ✅ | `AutentikasiTest` (keluar, tercatat log), `PublikMasukDaftarTest` (tombol keluar Blade mengakhiri sesi, kembali ke `/masuk`), `DokumenAksesTest` (tamu diarahkan ke login). |
| FR-04 | Daftar 20 layanan | ✅ | Daftar publik dikelompokkan dari data aktif di `JenisLayananController` (`PublikBerandaLayananTest`: 20 layanan tersedia, kelompok kategori, detail slug, estimasi, cara pengambilan); tes HTTP irisan publik lulus. |
| FR-05 | Tampilkan persyaratan (isian/dokumen) | ✅ | Formulir dinamis dan detail memakai persyaratan aktif dari `JenisLayanan`/`PengajuanService`; detail teruji lewat HTTP (`PublikBerandaLayananTest`: Persyaratan Layanan + persyaratan item). |
| FR-06 | Pilih layanan lalu ke formulir | ✅ | CTA detail mengarah ke `permohonan.buat`; tautan formulir teruji lewat HTTP (`PublikBerandaLayananTest`: Ajukan Layanan Ini + /permohonan/buat/{id}). |
| FR-07 | Formulir sesuai layanan (dinamis) | 🟡 | `publik/permohonan/_fields.blade.php` merender teks, area teks, angka, tanggal, pilihan, dan unggahan; aturan validasi tetap di `PengajuanService`, belum diuji lewat HTTP. |
| FR-08 | Isi data termasuk alasan pengajuan | ✅ | `PengajuanTest` |
| FR-09 | Unggah dokumen (jpg/jpeg/png/pdf, maks 20 MB) | 🟡 | Validasi service sudah teruji di `PengajuanTest`; Blade memberi pratinjau nama/ukuran berkas dan pemeriksaan 20 MB di browser, belum diuji lewat HTTP/peramban. |
| FR-10 | Kirim permohonan setelah lengkap | ✅ | `PengajuanTest` |
| FR-11 | Daftar permohonan milik sendiri | 🟡 | `/beranda` dan `/permohonan` memakai `Permohonan::milik()` serta pembatasan masyarakat aktif; halaman dan filter tersedia, belum diuji lewat HTTP. |
| FR-12 | Nomor pengajuan dan info dasar | 🟡 | Kartu daftar dan rincian menunjukkan nomor, layanan, pemohon, alasan, dan waktu; belum diuji lewat HTTP. |
| FR-13 | Status terkini dan riwayat | 🟡 | Halaman rincian merender langkah status dan riwayat dari `riwayat_status`; belum diuji lewat HTTP. |
| FR-14 | Keterangan perbaikan dari petugas | 🟡 | Catatan petugas tampil pada rincian dan formulir perbaikan; belum diuji lewat HTTP. |
| FR-15 | Perbaikan oleh pemohon | 🟡 | Form perbaikan memanggil `PengajuanService::perbaiki()` untuk pemilik permohonan; service telah diuji di `PengajuanTest`, halaman belum diuji lewat HTTP. |
| FR-16 | Info pengambilan saat Siap Diambil | 🟡 | Halaman Siap Diambil menampilkan `pengaturan_situs.catatan_pengambilan` dan alamat kantor; belum diuji lewat HTTP. |
| FR-17 | Daftar permohonan masuk (petugas) | ✅ | `PanelAksesTest` (akses), uji browser (filter dan tab) |
| FR-18 | Rincian permohonan, isian, dokumen | ✅ | `PanelAksesTest` (detail, relation manager) |
| FR-19 | Status Dalam Pemeriksaan | ✅ | `AlurStatusTest` |
| FR-20 | Catat hasil verifikasi | ✅ | Keputusan produk A (2026-11-30): hasil verifikasi dokumen dicatat per dokumen (Sesuai atau Tidak Sesuai) dan Diproses hanya setelah seluruhnya Sesuai (`UiPermohonanTest`, `AlurStatusTest`); kesesuaian data isian dicatat sebagai keputusan petugas (Minta Perbaikan dengan catatan wajib, atau lanjut Diproses) pada riwayat status. Verifikasi per isian menjadi pengembangan v1.1. |
| FR-21 | Perlu Perbaikan + keterangan | ✅ | `AlurStatusTest` (catatan wajib) |
| FR-22 | Periksa ulang hasil perbaikan | ✅ | `PengajuanTest` (dokumen pengganti kembali Belum Diperiksa) |
| FR-23 | Status Diproses setelah sesuai | ✅ | `AlurStatusTest` (diblokir bila dokumen belum Sesuai) |
| FR-24 | Status Siap Diambil | ✅ | `AlurStatusTest` |
| FR-25 | Petugas melihat riwayat status | ✅ | `UiPermohonanTest` (riwayat tampil beserta pelaku dan "Sistem"), `AlurStatusTest` |
| FR-26 | Rekap untuk petugas | ✅ | `PanelAksesTest` (laporan tampil) |
| FR-27 | Admin kelola akun masyarakat dan petugas | ✅ | `UiAkunTest` (buat petugas dan masyarakat, ubah, nonaktifkan, hapus ditolak bila punya permohonan, validasi NIK), `HakAksesTest` |
| FR-28 | Admin tetapkan peran (masyarakat/petugas) | ✅ | `HakAksesTest` |
| FR-29 | Kelola jenis layanan | ✅ | `UiMasterDataTest` (buat, validasi kode, kode terkunci, aktif/nonaktif, hapus ditolak bila punya permohonan), `HakAksesTest` |
| FR-30 | Kelola persyaratan | ✅ | `UiMasterDataTest` (isian pilihan, urutan otomatis, validasi, hapus ditolak bila dipakai), `PengajuanTest` (bentuk isian dinamis) |
| FR-31 | Rekap untuk admin | ✅ | `PanelAksesTest` |
| FR-32 | Identifikasi peran, batasi akses | 🟡 | Login tetap memakai alur peran yang ada; rute warga dilindungi middleware akun aktif dan policy, belum diuji ulang setelah halaman baru ditambahkan. |
| FR-33 | Validasi isian wajib | ✅ | `PengajuanTest` |
| FR-34 | Cek dokumen wajib | ✅ | `PengajuanTest` |
| FR-35 | Tolak pengajuan tidak lengkap, sebut bagiannya | ✅ | `PengajuanTest` |
| FR-36 | Simpan permohonan setelah lolos | ✅ | `PengajuanTest` |
| FR-37 | Nomor pengajuan unik | ✅ | `PengajuanTest` (berurutan, tanpa duplikat) |
| FR-38 | Status awal Diajukan | ✅ | `PengajuanTest` |
| FR-39 | Ubah data hanya saat Perlu Perbaikan | ✅ | `PengajuanTest` |
| FR-40 | Validasi ulang, kembali ke Dalam Pemeriksaan, nomor tetap | ✅ | `PengajuanTest` |
| FR-41 | Batasi alur status dan kewenangan | ✅ | `AlurStatusTest` (8 transisi tidak sah) |
| FR-42 | Catat riwayat status | ✅ | `AlurStatusTest`, `PengajuanTest` |
| FR-43 | Batasi akses data dan dokumen | ✅ | `AksesPermohonanTest`, `DokumenAksesTest` (dokumen mengikuti kebijakan permohonan). |
| FR-44 | Rekap per layanan atau status | ✅ | `PanelAksesTest` |
| FR-45 | Super Admin menjalankan fungsi Administrator | ✅ | `HakAksesTest`, `PanelAksesTest` |
| FR-46 | Super Admin kelola akun Administrator | ✅ | `UiAkunTest` (Super Admin membuat Administrator; Administrator tidak bisa), `HakAksesTest` |
| FR-47 | Kelola peran dan permission | ✅ | Peran inti tidak dapat dihapus atau diganti namanya, peran biasa dapat dibuat, diubah, dan dihapus: `PeranIntiTest` (aturan di model), `PeranUiTest` (pesan penolakan dan notifikasi benar-benar sampai ke pengguna), dan uji penerimaan manual di browser (2026-11-30). |
| FR-48 | Beri dan cabut peran Admin/Super Admin | ✅ | `HakAksesTest` |
| FR-49 | Super Admin melihat log aktivitas | ✅ | `LogAktivitasTest` (daftar, pelaku, filter kategori/peristiwa/tanggal, hanya-baca, tertutup bagi selain Super Admin), `UiHalamanKhususTest` (200/403), `LogAktivitasPolicy`: `AuditTest`, `KondisiStartupTest` |
| FR-50 | Minimal satu Super Admin aktif | ✅ | `HakAksesTest` |
| FR-51 | Catat aktivitas penting | ✅ | `AuditTest`. Log tidak dapat diubah/dihapus siapa pun, walau Super Admin memegang seluruh permission: `KondisiStartupTest`. |

## Fitur pendukung di luar FR (redesign 2026-12)
| Fitur | Status | Bukti / Catatan |
|---|---|---|
| Berita dan informasi desa | ✅ | Tabel/model `Berita`, `BeritaSeeder` (4 kabar), `BeritaResource` (admin/super admin; CRUD + unggah gambar + unggulan + draf/terbit), halaman `/berita` dan `/berita/{slug}` dengan pencarian, filter kategori, sorotan, kartu, beranda, serta dark mode. `PublikBeritaTest` (9 tes: hanya terbit, tanggal masa depan, pencarian/filter, create panel, slug unik, hapus gambar, role) dan uji peramban buat/ubah/hapus/unggah gambar tanpa error konsol. |
| Struktur pelayanan desa | ✅ | Repeater `struktur_organisasi` di Pengaturan Situs dan penyusun `App\Support\BaganStruktur`: bagan hierarki dengan Kepala Desa istimewa di puncak, sayap kiri tiga Kepala Seksi dengan **Staff Pelayanan** di bawah Kepala Seksi Pelayanan, sayap kanan Sekretaris Desa dengan tiga Kaur, lalu Kepala Dusun (kartu dibatasi `--lebar-dusun` 160–190 px). Bagan hanya tampil di halaman Profil Desa. Nama jabatan memakai `jabatan` asli pada slot terisi; fallback label slot hanya bila kosong; sebutan lama dipetakan otomatis; jabatan tak dikenal dan `Wakil Kepala Desa` tetap tampil di unit tambahan. Sembilan slot inti kosong berlabel “Data pejabat belum tersedia” tanpa mengarang nama/foto; Kepala Dusun hanya ditampilkan bila ditambahkan administrator. Foto tampil jelas (`object-fit: cover; object-position: center 25%`, media 4:3, puncak 136/156 px). Di bawah 1024 px bagan tetap pohon di kanvas `min-width: 1000px` yang digulir mendatar internal (`[data-bagan-gulir]`, dipusatkan otomatis, tombol panah, petunjuk `[data-bagan-petunjuk]` hanya saat bisa digulir, tanpa overflow halaman). Panel detail terbuka lewat hover/Enter/ketuk, Escape/tutup mengembalikan fokus, dan animasi menghormati `prefers-reduced-motion`. Bukti: `BaganStrukturTest`, `FiturWargaBaruTest`, `PublikBeritaTest`, E2E `seluler.spec.js` (gulir horizontal + hierarki + detail di 390 px), `publik.spec.js` (hierarki desktop, tombol panah/keyboard, tanpa gulir di 1440 px). |
| Logo, jam layanan, dan alamat dari pengaturan | ✅ | `PengaturanSitus::logoUrl()/fotoUrl()` dan `TampilanSitus` menjadi satu sumber untuk header publik, favicon, JSON-LD, masuk/daftar warga, login admin, branding Filament, dan halaman galat. Jam layanan dan alamat tampil dari isian Pengaturan Situs tanpa fallback jam hardcoded. `TampilanSitusTest`, `UiHalamanKhususTest`, `HalamanGalatTest`, dan E2E. |
| Peta kantor dan halaman galat | ✅ | Beranda dan profil memakai `petaEmbedUrl()` untuk iframe serta `petaUrl()` untuk tombol Google Maps; tautan khusus diutamakan, lalu koordinat sematan, lalu alamat kantor. Halaman 403/404/419/429/500/503 memakai identitas, kontak, jam layanan, peta, dan arahan sesuai kode galat dari Pengaturan Situs, dengan fallback aman bila tabel belum tersedia. `errors/kerangka.blade.php` merapikan alamat dan selalu memastikan frasa `Kabupaten Tangerang` ada di semua kode galat (fallback `Balai Desa Bojong, Kecamatan Cikupa`). `FiturWargaBaruTest`, `HalamanGalatTest`, dan uji peramban. |
| Login Google (OAuth) | ✅ | `GoogleController` dengan `laravel/socialite`: `/auth/google` mengarah ke `accounts.google.com/o/oauth2/auth` dengan `prompt=select_account`; callback mewajibkan email terverifikasi Google (`email_verified`/`verified_email`), menormalkan email/`google_id`, menolak akun nonaktif/tanpa peran/konflik `google_id`, menautkan akun email terdaftar, dan menyimpan data email baru di sesi server `pendaftaran_google` lalu mengalihkan ke `/daftar` (akun Google terdaftar tanpa kata sandi dan ber-`email_verified_at`). `RegistrasiService` menolak `google_id` yang sudah dipakai. Bukti: `LoginGoogleTest` (13 kasus). Kredensial `GOOGLE_CLIENT_ID/SECRET/REDIRECT_URI` harus diisi untuk login Google nyata; tanpa itu tombol menampilkan pesan aman. |
| Pemulihan akun dengan kode OTP email | ✅ | `/lupa-kata-sandi` → `/lupa-kata-sandi/verifikasi`: `PemulihanAkunService` membuat kode OTP 6 digit acak, menyimpan hash-nya di `kode_otp_kata_sandi`, berlaku 10 menit, sekali pakai, maksimal 5 percobaan salah, batas kirim 60 detik per email+IP, hanya untuk akun aktif berperan, dan respons seragam anti-enumerasi; email dikirim lewat `KodeOtpKataSandiNotification` + template `emails/kode-otp-kata-sandi.blade.php`. Verifikasi mengganti kata sandi, merotasi `remember_token`, memancarkan `PasswordReset`, dan mengarahkan ke `/masuk`; tombol kirim ulang tersedia. Tautan reset token lama `/reset-kata-sandi/{token}` tetap ada. Bukti: `PemulihanAkunOtpTest` (9 tes) dan E2E verifikasi OTP 320/390 px + axe. Pengiriman email nyata menunggu `MAIL_MAILER=smtp` beserta kredensial SMTP; lokal memakai `MAIL_MAILER=log`. |
| Login dan dashboard admin kustom | ✅ | Login layar penuh dengan tautan portal, banner sambutan + aksi cepat sesuai peran, sidebar/footer identitas, avatar inisial lokal, grafik ungu tanpa sumbu donat dan label yang terpotong, dialog hapus berbahasa Indonesia. Login admin diseragamkan dengan `/masuk` dan memuat peringatan keamanan/privasi di semua ukuran; `.fi-sisi-auth` tampil di ponsel. Uji peramban desktop/ponsel: 200, tanpa overflow/error konsol; role petugas hanya melihat menu pelayanan. |
| Portal publik putih-ungu responsif | ✅ | `publik.css`/`publik.js` tanpa build step. Playwright memeriksa 9 halaman pada lebar 320, 360, 390, 430, dan 768 px: tanpa overflow horizontal, tanpa galat konsol, menu seluler, tema gelap, pencarian, metadata SEO, serta interaksi detail bagan. Halaman masuk memakai formulir lebih dulu di ponsel, input 16 px, dan tombol tampil/sembunyikan kata sandi berikon. Beranda menampilkan **Layanan yang sering dibutuhkan** sebelum **Cara Mengajukan Permohonan** (`publik.spec.js`); alur memakai tumpukan/zigzag/konektor patah diagonal, stagger reveal, dan animasi yang menghormati `prefers-reduced-motion`. `PublikBerandaLayananTest`, `PublikBeritaTest`, `PublikMasukDaftarTest`, `HalamanGalatTest`, `PanelAksesTest`. |
| SEO, peta situs, dan feed | ✅ | Canonical, Open Graph/Twitter, JSON-LD `GovernmentOrganization`/`WebSite`/`NewsArticle`/`BreadcrumbList`, `/sitemap.xml`, `/robots.txt`, dan `/berita/feed.xml`. `SeoPublikTest` (6 tes) dan uji Playwright metadata halaman. |
| Optimasi gambar berita | ✅ | `OptimasiGambarBerita` mengubah unggahan ke WebP maks 1600 px dan membuat kartu 720 px; editor gambar Filament menyediakan preset 16:9/4:3/1:1; komponen `gambar-berita` memakai `srcset`, berita utama `eager`/`fetchpriority`; penggantian dan penghapusan berita membersihkan gambar utama beserta kartunya. `OptimasiGambarBeritaTest` (2 tes) dan `PublikBeritaTest`. |
| Header keamanan dan cache Nginx | ✅ | Middleware `SecurityHeaders` memasang nosniff, frame, referrer, permissions, COOP, dan HSTS pada HTTPS. Nginx menambahkan gzip, cache aset, HSTS, serta `fastcgi_hide_header` agar header tidak ganda. `SeoPublikTest` memeriksa header respons. |

## Aturan Bisnis (BR)
| Kode | Status | Bukti / Catatan |
|---|---|---|
| BR-01 | ✅ | `PengajuanTest` (hanya masyarakat aktif) |
| BR-02 | ✅ | `AksesPermohonanTest`, `DokumenAksesTest` |
| BR-03 | ✅ | `AlurStatusTest` |
| BR-04 | ✅ | `HakAksesTest` (master data, akun, laporan) |
| BR-05 | ✅ | `AlurStatusTest`, `PanelAksesTest` |
| BR-06..11 | ✅ | `PengajuanTest` |
| BR-12..18 | ✅ | `AlurStatusTest`, `PengajuanTest` |
| BR-19..23 | 🟡 | Sistem tidak membuat atau menyediakan unduhan surat: `TanpaSuratTest` (rute, kolom basis data, aksi petugas). Tampilan warga menjelaskan surat diambil langsung di Balai Desa; halaman baru belum diuji lewat HTTP. |
| BR-24..28 | ✅ | Kunci asing (migration), `AuditTest`, `AlurStatusTest` |
| BR-29 | ✅ | `HakAksesTest` |
| BR-30 | ✅ | `HakAksesTest`, `KebijakanAkunTest` |
| BR-31 | ✅ | `HakAksesTest` |
| BR-32 | ✅ | `HakAksesTest` |
| BR-33 | ✅ | `AlurStatusTest`, `HakAksesTest`, `PanelAksesTest` |

## Non-Fungsional (NFR)
| Kode | Kebutuhan | Status | Bukti / Catatan |
|---|---|---|---|
| NFR-01/02 | Akses setelah login, pembatasan peran | ✅ | `PanelAksesTest`, `DokumenAksesTest` |
| NFR-03 | Kata sandi di-hash | ✅ | `RegistrasiTest` (hash terverifikasi, tidak masuk log) |
| NFR-04/30 | Isolasi data, dokumen privat | ✅ | `DokumenAksesTest`, `PengajuanTest` |
| NFR-05 | Validasi masukan dan berkas | ✅ | `PengajuanTest` |
| NFR-06 | HTTPS | 🟡 | Lokal HTTPS. Produksi menunggu sertifikat. |
| NFR-07/08/10 | Kinerja (95% ≤ 3 dtk, ≤ 5 dtk, 20 pengguna) | ❌ | Belum diukur. |
| NFR-09 | Umpan balik unggahan | 🟡 | Input berkas menampilkan nama/ukuran dan kesalahan ukuran; belum diuji manual di peramban. |
| NFR-11..15 | Bahasa Indonesia, navigasi, responsif | ✅ | Halaman publik memakai Bahasa Indonesia, navigasi seluler, CSS responsif, dan animasi yang menghormati `prefers-reduced-motion`. Playwright 95 tes (2026-12-23) memeriksa 9 halaman pada lebar 320, 360, 390, 430, dan 768 px tanpa overflow horizontal atau galat konsol; axe-core tidak menemukan pelanggaran serius/kritis pada halaman publik mode terang/gelap, login admin, dan verifikasi OTP. Halaman masuk menempatkan formulir lebih dulu di ponsel dan tombol kata sandi berukuran 44 px; email panjang pada halaman auth terbungkus tanpa terpotong di 320 px. Uji perangkat fisik dan peramban selain Chromium belum dilakukan. |
| NFR-16 | Gagal simpan tidak tampil sebagai sukses | ✅ | `KegagalanSimpanTest` (pengajuan dan perbaikan yang gagal tidak meninggalkan permohonan, dokumen, atau berkas; dokumen lama tetap utuh; pengajuan dapat diulang) |
| NFR-17 | Kirim ganda tidak menggandakan | ✅ | `PengajuanTest` |
| NFR-18 | Pencadangan dan pemulihan | ✅ | `scripts/uji-pemulihan.sh` di MariaDB sungguhan: 19 dari 19 tabel identik (jumlah baris + checksum), 11 berkas identik (SHA-256), aplikasi lolos pada data pulihan. Skrip: `cadangkan.sh`, `pulihkan.sh`. Panduan: `docs/PEMULIHAN.md`. |
| NFR-19 | Pesan gangguan tanpa rincian teknis | ✅ | `HalamanGalatTest` (403/404/419/429/500/503 berbahasa Indonesia, branding dan kontak dari Pengaturan Situs, alamat selalu memuat `Kabupaten Tangerang`, arahan sesuai kode; galat sistem tanpa rincian teknis saat debug mati). Di produksi pastikan lewat `dca app:periksa-produksi` (`ProduksiTest`). |
| NFR-20..22 | Kompatibilitas peramban dan layar | 🟡 | Breakpoint dan komponen responsif tersedia; Playwright 2026-12-23 (95 tes) lulus untuk Chromium pada 320–768 px, termasuk hierarki bagan, gulir mendatar internal, hanya 2 Kepala Dusun sesuai data, beranda tanpa bagan, ketukan Staff Pelayanan, urutan layanan sebelum alur, peringatan keamanan login, dan verifikasi OTP 320/390 px. Perlu uji peramban lain (Firefox/Safari) dan perangkat fisik sebelum produksi. |
| NFR-23 | Pemisahan tanggung jawab | ✅ | Bukti struktural, bukan tes otomatis: aturan bisnis berada pada lapisan Service dan Kebijakan yang terpisah dari tampilan (panel Filament hanya memanggilnya), diuraikan pada `docs/PANDUAN.md` bagian 5; tiap lapisan memiliki tes sendiri. |
| NFR-24 | Layanan dan persyaratan tanpa ubah kode | ✅ | `PengajuanTest` (isian ditambah admin), `SeederTest` |
| NFR-25 | Dokumentasi cara menjalankan | ✅ | `README.md` (tujuan, Docker, tanpa Docker, E2E, alur kontribusi, akun demo), `CONTRIBUTORS.md`, `docs/PANDUAN.md`, dan `docs/PEMULIHAN.md`. CI `.github/workflows/ci.yml` memasang dependensi dari nol pada setiap pull request. Disarankan tetap diuji oleh rekan pada mesin yang bersih. |
| NFR-26 | Git | ✅ | Repo GitHub. |
| NFR-27 | Referensi valid | ✅ | Kunci asing + `PengajuanTest` |
| NFR-28 | Nomor unik | ✅ | Indeks unik + `PengajuanTest` |
| NFR-29 | Status konsisten dengan riwayat | ✅ | `KonsistensiTest`; pengaman model menolak ubah status di luar service; `dca app:periksa-konsistensi` untuk data nyata. |
| Tambahan | Pencatatan aktivitas | ✅ | `AuditTest` |
| Tambahan | Kesiapan rilis tanpa Docker | ✅ | CI: Pest, Pint, `composer audit`, build Vite, Playwright, dan axe. Pest 409 tes / 1854 assertions dan E2E 93 tes lulus 2026-12-23 (termasuk `PenyimpananPublikTest` dengan disk publik yang melempar galat). |

## Celah backend yang tersisa (urut prioritas)
1. Uji HTTP end-to-end alur warga: formulir dinamis, unggahan dokumen, status/riwayat, perbaikan, dan akses milik sendiri. Beranda, berita, katalog, detail layanan, profil, login, dan panel admin sudah diuji HTTP/visual.
2. Pengukuran kinerja NFR-07/08/10 setelah alur utama diuji.
3. Konfirmasi dengan desa persyaratan kondisional dan estimasi waktu per layanan.
4. Sebelum produksi: jalankan `dca app:periksa-produksi` sampai SIAP (ganti kata sandi root basis data, jangan buka port 13306 keluar, hapus akun demo, HTTPS dan cookie aman), dan pastikan `php artisan storage:link` aktif untuk gambar berita.
