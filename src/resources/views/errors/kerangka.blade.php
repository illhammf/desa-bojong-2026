@php
    use App\Models\PengaturanSitus;

    $situs = PengaturanSitus::ambil();
    $namaInstansi = filled($situs->nama_instansi) ? $situs->nama_instansi : 'Pemerintah Desa Bojong';
    $namaSitus = filled($situs->nama_situs) ? $situs->nama_situs : 'Portal Desa Bojong';
    $alamat = filled($situs->alamat_kantor)
        ? trim(preg_replace('/[,\s]+$/u', '', trim((string) $situs->alamat_kantor)))
        : 'Balai Desa Bojong, Kecamatan Cikupa';
    if ($alamat === '') {
        $alamat = 'Balai Desa Bojong, Kecamatan Cikupa';
    }
    if (stripos($alamat, 'Kabupaten Tangerang') === false) {
        $alamat .= ', Kabupaten Tangerang';
    }
    $kodePos = filled($situs->kode_pos) ? 'Kode pos '.$situs->kode_pos : null;
    $logo = $situs->logoUrl();
    $favicon = $situs->faviconUrl() ?: asset('img/lambang-desa.svg');
    $telepon = filled($situs->telepon) ? trim($situs->telepon) : null;
    $whatsapp = filled($situs->whatsapp) ? trim($situs->whatsapp) : null;
    $tautanWhatsapp = $situs->whatsappUrl();
    $email = filled($situs->email) ? trim($situs->email) : null;
    $jamLayanan = collect(preg_split('/\R/u', trim((string) $situs->jam_layanan)) ?: [])
        ->map(fn (string $baris): string => trim($baris))
        ->first(fn (string $baris): bool => $baris !== '');
    $tautanPeta = $situs->petaUrl();

    $arahan = match ($kode) {
        403 => 'Gunakan akun dengan peran yang sesuai. Warga masuk melalui portal, sedangkan petugas dan pengelola desa masuk melalui panel admin.',
        404 => 'Periksa kembali ejaan alamat atau kembali ke halaman utama. Anda juga dapat mencari layanan yang dibutuhkan melalui menu Layanan.',
        419 => 'Muat ulang halaman ini, lalu kirim kembali formulir. Sesi dibatasi waktu demi keamanan akun Anda.',
        429 => 'Tunggu beberapa saat sebelum mencoba lagi. Hindari menekan tombol berulang kali dalam waktu singkat.',
        500 => 'Coba muat ulang halaman beberapa saat lagi. Bila masih gagal, sampaikan waktu kejadian kepada petugas agar dapat diperiksa.',
        503 => 'Layanan sedang diperbarui. Silakan coba lagi setelah beberapa menit.',
        default => 'Periksa kembali alamat yang Anda buka atau kembali ke halaman utama.',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3b1f5e">
    <meta name="robots" content="noindex">
    <meta name="color-scheme" content="light dark">
    <title>{{ $kode }} · {{ $judul }} | {{ $namaSitus }}</title>
    <link rel="icon" href="{{ $favicon }}">
    <style>
        :root {
            --ungu: #3b1f5e;
            --ungu-tua: #2b123f;
            --emas: #c99a3e;
            --emas-muda: #e8c56b;
            --latar: #f7f3ec;
            --putih: #fffdf9;
            --tinta: #211b28;
            --tinta-lembut: #514858;
            --tinta-samar: #746b7c;
            --garis: #e4ddd1;
            --sorot: #faf6ee;
            --bayang: 0 24px 70px rgba(43, 18, 63, .12);
        }
        * { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 28px 20px;
            background:
                radial-gradient(circle at 8% 8%, rgba(201, 154, 62, .12), transparent 28%),
                radial-gradient(circle at 92% 92%, rgba(59, 31, 94, .08), transparent 32%),
                var(--latar);
            color: var(--tinta);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .kartu {
            display: grid;
            width: 100%;
            max-width: 920px;
            overflow: hidden;
            border: 1px solid var(--garis);
            border-radius: 18px;
            background: var(--putih);
            box-shadow: var(--bayang);
        }
        @media (min-width: 820px) {
            .kartu { grid-template-columns: .84fr 1.16fr; }
        }
        .sisi-merek {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 32px 30px;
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
            gap: 13px;
        }
        .merek img,
        .merek svg {
            width: 46px;
            height: 46px;
            flex: none;
            object-fit: contain;
        }
        .merek strong {
            display: block;
            font-size: .96rem;
            line-height: 1.35;
            letter-spacing: -.01em;
        }
        .merek span {
            display: block;
            margin-top: 3px;
            color: #d3c6e2;
            font-size: .7rem;
            line-height: 1.55;
        }
        .sisi-merek > p {
            margin: 0;
            color: #d8cce5;
            font-size: .82rem;
            line-height: 1.72;
        }
        .sisi-merek .catatan {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, .14);
            color: #beaed0;
            font-size: .7rem;
        }
        .isi {
            padding: 38px 30px;
        }
        @media (min-width: 820px) {
            .isi { padding: 46px 44px; }
        }
        .kode {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 11px;
            border: 1px solid var(--garis);
            border-radius: 999px;
            background: var(--sorot);
            color: var(--ungu);
            font-size: .69rem;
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
            font-size: clamp(1.7rem, 4vw, 2.35rem);
            line-height: 1.12;
            letter-spacing: -.035em;
        }
        .pesan {
            margin: 0;
            max-width: 48ch;
            color: var(--tinta-lembut);
            font-size: .9rem;
            line-height: 1.75;
        }
        .arahan {
            margin-top: 20px;
            padding: 14px 16px;
            border: 1px solid #eadfce;
            border-left: 3px solid var(--emas);
            border-radius: 8px;
            background: var(--sorot);
        }
        .arahan strong {
            display: block;
            margin-bottom: 3px;
            color: var(--ungu);
            font-size: .71rem;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .arahan p {
            margin: 0;
            color: var(--tinta-lembut);
            font-size: .82rem;
            line-height: 1.68;
        }
        .aksi {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }
        .tombol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font: inherit;
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .18s ease, border-color .18s ease, transform .18s ease;
        }
        .tombol:hover { transform: translateY(-1px); }
        .tombol:focus-visible,
        .bantuan a:focus-visible {
            outline: 3px solid rgba(201, 154, 62, .55);
            outline-offset: 2px;
        }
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
        .tombol-garis:hover { border-color: var(--emas); background: var(--sorot); }
        .petunjuk-panel {
            margin: 14px 0 0;
            color: var(--tinta-samar);
            font-size: .76rem;
        }
        .petunjuk-panel a {
            color: var(--ungu);
            font-weight: 700;
            text-underline-offset: 2px;
        }
        .bantuan {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--garis);
        }
        .bantuan > strong {
            display: block;
            color: var(--tinta-lembut);
            font-size: .78rem;
        }
        .bantuan > p {
            margin: 4px 0 0;
            color: var(--tinta-samar);
            font-size: .76rem;
            line-height: 1.65;
        }
        .kontak {
            display: grid;
            gap: 8px;
            margin: 12px 0 0;
            padding: 0;
            list-style: none;
        }
        .kontak li {
            display: flex;
            flex-wrap: wrap;
            gap: 2px 10px;
            align-items: baseline;
            color: var(--tinta-samar);
            font-size: .76rem;
        }
        .kontak li > span:first-child {
            min-width: 84px;
            color: var(--tinta-lembut);
            font-weight: 700;
        }
        .kontak a {
            color: var(--ungu);
            font-weight: 700;
            text-underline-offset: 2px;
        }
        .kontak small {
            display: block;
            width: 100%;
            color: var(--tinta-samar);
            font-size: .72rem;
            line-height: 1.55;
        }
        @media (max-width: 520px) {
            body { padding: 14px; }
            .kartu { border-radius: 14px; }
            .sisi-merek { padding: 24px 22px; }
            .isi { padding: 28px 22px 32px; }
            .aksi { flex-direction: column; }
            .tombol { width: 100%; }
            .kontak li > span:first-child { min-width: 100%; }
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --latar: #141019;
                --putih: #1e1825;
                --tinta: #f3edf9;
                --tinta-lembut: #d3c9dd;
                --tinta-samar: #b2a6be;
                --garis: #3a3044;
                --sorot: #271f30;
                --bayang: 0 24px 70px rgba(0, 0, 0, .45);
            }
            body {
                background:
                    radial-gradient(circle at 8% 8%, rgba(201, 154, 62, .1), transparent 28%),
                    radial-gradient(circle at 92% 92%, rgba(130, 84, 184, .12), transparent 32%),
                    var(--latar);
            }
            .kode { color: #e8c56b; }
            .arahan { border-color: #4b3c2a; background: #2a2231; }
            .arahan strong { color: #e8c56b; }
            .tombol-utama { background: #6d3aa0; }
            .tombol-utama:hover { background: #8254b8; }
            .tombol-garis { color: #e8c56b; }
            .petunjuk-panel a,
            .kontak a { color: #d9c8f2; }
        }
    </style>
</head>
<body>
    <main class="kartu">
        <aside class="sisi-merek">
            <div class="merek">
                @if ($logo)
                    <img src="{{ $logo }}" alt="Logo {{ $namaInstansi }}">
                @else
                    <svg viewBox="0 0 64 64" role="img" aria-label="Lambang {{ $namaInstansi }}">
                        <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="#3b1f5e" stroke="#c99a3e" stroke-width="2"/>
                        <path d="M32 3 58 12v20c0 15-11 25-26 29C17 57 6 47 6 32V12Z" fill="none" stroke="#e8c56b" stroke-width=".7" opacity=".55"/>
                        <path d="m32 11 2.8 5.7 6.3.9-4.6 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2-4.6-4.4 6.3-.9Z" fill="#e8c56b"/>
                        <path d="M20 44h24M23 44V32h18v12M27 44v-8h10v8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17 48h30" stroke="#c99a3e" stroke-width="2" stroke-linecap="round"/>
                        <path d="M12 26c2-4 4-6 7-7M52 26c-2-4-4-6-7-7" fill="none" stroke="#e8c56b" stroke-width="1.3" stroke-linecap="round" opacity=".8"/>
                    </svg>
                @endif
                <div>
                    <strong>{{ $namaInstansi }}</strong>
                    <span>{{ $alamat }}@if ($kodePos) · {{ $kodePos }}@endif</span>
                </div>
            </div>
            <p>{{ $situs->tagline ?: 'Portal pelayanan administrasi warga. Ajukan surat, pantau status, dan siapkan pengambilan di Balai Desa.' }}</p>
            <p class="catatan">Pelayanan administrasi desa tidak dipungut biaya.</p>
        </aside>

        <section class="isi">
            <span class="kode">GALAT {{ $kode }}</span>
            <h1>{{ $judul }}</h1>
            <p class="pesan">{{ $pesan }}</p>

            <div class="arahan">
                <strong>Apa yang dapat dilakukan</strong>
                <p>{{ $arahan }}</p>
            </div>

            <div class="aksi">
                <a class="tombol tombol-utama" href="{{ url('/') }}">Kembali ke Beranda</a>
                @if ($kode === 419)
                    <a class="tombol tombol-garis" href="{{ url()->current() }}">Muat ulang halaman</a>
                @elseif ($kode === 403)
                    <a class="tombol tombol-garis" href="{{ url('/masuk') }}">Masuk ke akun</a>
                @else
                    <a class="tombol tombol-garis" href="{{ url('/layanan') }}">Lihat Layanan</a>
                @endif
            </div>

            @if (in_array($kode, [403, 404], true))
                <p class="petunjuk-panel">
                    Petugas atau pengelola desa dapat masuk melalui <a href="{{ url('/admin') }}">panel pengelola</a>.
                </p>
            @endif

            <div class="bantuan">
                <strong>Butuh bantuan?</strong>
                @if ($telepon || $tautanWhatsapp || $email)
                    <p>Hubungi petugas pelayanan {{ $namaInstansi }} melalui kanal berikut.</p>
                    <ul class="kontak">
                        @if ($telepon)
                            <li><span>Telepon</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $telepon) }}">{{ $telepon }}</a></li>
                        @endif
                        @if ($tautanWhatsapp)
                            <li><span>WhatsApp</span><a href="{{ $tautanWhatsapp }}" target="_blank" rel="noopener">{{ $whatsapp }}</a></li>
                        @endif
                        @if ($email)
                            <li><span>Email</span><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                        @endif
                        <li>
                            <span>Lokasi</span>
                            <a href="{{ $tautanPeta }}" target="_blank" rel="noopener">Buka peta Balai Desa</a>
                            <small>{{ $alamat }}@if ($kodePos) · {{ $kodePos }}@endif</small>
                        </li>
                        @if ($jamLayanan)
                            <li><span>Jam layanan</span><span>{{ $jamLayanan }}</span></li>
                        @endif
                    </ul>
                @else
                    <p>Datang ke Balai Desa Bojong pada jam layanan atau hubungi petugas pelayanan. Alamat kantor: {{ $alamat }}.</p>
                @endif
            </div>
        </section>
    </main>
</body>
</html>
