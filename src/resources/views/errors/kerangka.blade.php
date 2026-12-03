<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3b1f5e">
    <title>{{ $kode }} · {{ $judul }} | Desa Bojong</title>
    <style>
        :root {
            --ungu: #3b1f5e;
            --ungu-tua: #2b123f;
            --emas: #c99a3e;
            --emas-muda: #e8c56b;
            --latar: #f7f3ec;
            --tinta: #211b28;
            --tinta-lembut: #5d5565;
            --tinta-samar: #8a8290;
            --garis: #e4ddd1;
            --putih: #fffdf9;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(circle at 8% 8%, rgba(201, 154, 62, .12), transparent 28%),
                radial-gradient(circle at 92% 92%, rgba(59, 31, 94, .08), transparent 32%),
                var(--latar);
            color: var(--tinta);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
        }
        .kartu {
            display: grid;
            width: 100%;
            max-width: 880px;
            overflow: hidden;
            border: 1px solid var(--garis);
            border-radius: 14px;
            background: var(--putih);
            box-shadow: 0 24px 70px rgba(43, 18, 63, .12);
        }
        @media (min-width: 760px) {
            .kartu { grid-template-columns: .82fr 1.18fr; }
        }
        .sisi-merek {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding: 30px 28px;
            background:
                radial-gradient(circle at 100% 0, rgba(201, 154, 62, .22), transparent 42%),
                linear-gradient(160deg, var(--ungu), var(--ungu-tua));
            color: #f4edfa;
        }
        .sisi-merek::after {
            position: absolute;
            inset: auto 0 0;
            height: 3px;
            background: linear-gradient(90deg, var(--emas), var(--emas-muda));
            content: "";
        }
        .merek {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .merek svg { flex: none; }
        .merek strong {
            display: block;
            font-size: .88rem;
            letter-spacing: .01em;
        }
        .merek span {
            display: block;
            margin-top: 2px;
            color: #cdbfdd;
            font-size: .68rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .sisi-merek p {
            margin: 0;
            color: #d8cce5;
            font-size: .8rem;
            line-height: 1.7;
        }
        .sisi-merek .catatan {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, .14);
            color: #b9a8ca;
            font-size: .68rem;
        }
        .isi {
            padding: 34px 28px;
        }
        @media (min-width: 760px) {
            .isi { padding: 44px 42px; }
        }
        .kode {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px;
            border: 1px solid var(--garis);
            border-radius: 999px;
            background: #faf7f1;
            color: var(--ungu);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .1em;
        }
        .kode::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--emas);
            content: "";
        }
        h1 {
            margin: 16px 0 10px;
            font-size: clamp(1.65rem, 4vw, 2.3rem);
            line-height: 1.12;
            letter-spacing: -.035em;
        }
        .pesan {
            margin: 0;
            max-width: 46ch;
            color: var(--tinta-lembut);
            font-size: .88rem;
            line-height: 1.75;
        }
        .aksi {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 26px;
        }
        .tombol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 7px;
            font: inherit;
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .18s ease, border-color .18s ease, transform .18s ease;
        }
        .tombol:hover { transform: translateY(-1px); }
        .tombol-utama {
            background: var(--ungu);
            color: #fff;
        }
        .tombol-utama:hover { background: var(--ungu-tua); }
        .tombol-garis {
            border-color: var(--garis);
            background: transparent;
            color: var(--ungu);
        }
        .tombol-garis:hover { border-color: var(--emas); background: #faf7f1; }
        .bantuan {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid var(--garis);
            color: var(--tinta-samar);
            font-size: .7rem;
            line-height: 1.7;
        }
        .bantuan strong { color: var(--tinta-lembut); }
        .bantuan a { color: var(--ungu); font-weight: 700; text-decoration: none; }
        .bantuan a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <main class="kartu">
        <aside class="sisi-merek">
            <div class="merek">
                <svg width="44" height="44" viewBox="0 0 64 64" role="img" aria-label="Lambang Desa Bojong">
                    <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="#3b1f5e" stroke="#c99a3e" stroke-width="2"/>
                    <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="none" stroke="#e8c56b" stroke-width=".7" opacity=".55"/>
                    <path d="m32 11 2.8 5.7 6.3.9-4.6 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2-4.6-4.4 6.3-.9Z" fill="#e8c56b"/>
                    <path d="M20 44h24M23 44V32h18v12M27 44v-8h10v8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M17 48h30" stroke="#c99a3e" stroke-width="2" stroke-linecap="round"/>
                    <path d="M12 26c2-4 4-6 7-7M52 26c-2-4-4-6-7-7" fill="none" stroke="#e8c56b" stroke-width="1.3" stroke-linecap="round" opacity=".8"/>
                </svg>
                <div>
                    <strong>Pemerintah Desa Bojong</strong>
                    <span>Kecamatan Cikupa · Tangerang</span>
                </div>
            </div>
            <p>Portal pelayanan administrasi warga. Ajukan surat, pantau status, dan siapkan pengambilan di Balai Desa.</p>
            <p class="catatan">Pelayanan administrasi desa tidak dipungut biaya.</p>
        </aside>

        <section class="isi">
            <span class="kode">GALAT {{ $kode }}</span>
            <h1>{{ $judul }}</h1>
            <p class="pesan">{{ $pesan }}</p>

            <div class="aksi">
                <a class="tombol tombol-utama" href="{{ url('/') }}">Kembali ke Beranda</a>
                <a class="tombol tombol-garis" href="{{ url('/layanan') }}">Lihat Layanan</a>
            </div>

            <p class="bantuan">
                <strong>Butuh bantuan?</strong> Datang ke Balai Desa Bojong pada jam layanan atau hubungi petugas pelayanan.
                @if ($kode === 419)
                    Muat ulang halaman ini untuk melanjutkan.
                @elseif ($kode === 429)
                    Tunggu beberapa saat, lalu ulangi permintaan Anda.
                @endif
            </p>
        </section>
    </main>
</body>
</html>
