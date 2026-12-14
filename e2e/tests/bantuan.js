import { expect } from '@playwright/test';

/** Membuka halaman, memastikan status HTTP sehat, dan mengumpulkan galat konsol. */
export async function kunjungi(page, jalur) {
    const galat = [];

    page.on('console', (pesan) => {
        if (pesan.type() === 'error') {
            galat.push(`console: ${pesan.text()}`);
        }
    });
    page.on('pageerror', (galatHalaman) => {
        galat.push(`pageerror: ${galatHalaman.message}`);
    });

    // `networkidle` tidak dapat diandalkan saat iframe Google Maps menahan
    // koneksi pihak ketiga; DOMContentLoaded cukup karena skrip publik dimuat
    // dengan `defer` dan interaksi diuji lewat auto-wait Playwright.
    const respons = await page.goto(jalur, { waitUntil: 'domcontentloaded' });

    expect(respons, `Tidak ada respons untuk ${jalur}`).not.toBeNull();
    expect(respons.status(), `Status ${jalur} tidak sehat`).toBeLessThan(400);

    return galat;
}

/** Memastikan dokumen tidak melebar melewati viewport. */
export async function pastikanTanpaGulirHorizontal(page) {
    const hasil = await page.evaluate(() => {
        const dokumen = document.documentElement;
        const tubuh = document.body;
        const elemenMeluber = Array.from(tubuh.querySelectorAll('*'))
            .filter((elemen) => {
                const gaya = getComputedStyle(elemen);

                if (['fixed', 'absolute'].includes(gaya.position) && gaya.overflow !== 'visible') {
                    return false;
                }
                if (gaya.display === 'none' || gaya.visibility === 'hidden') {
                    return false;
                }

                const kotak = elemen.getBoundingClientRect();

                if (kotak.width === 0 || kotak.height === 0 || kotak.right <= window.innerWidth + 1) {
                    return false;
                }

                // Elemen di dalam wadah ber-overflow (marquee, tabel geser) memang boleh lebih lebar.
                let induk = elemen.parentElement;
                while (induk && induk !== tubuh) {
                    const gayaInduk = getComputedStyle(induk);
                    if (['hidden', 'clip', 'auto', 'scroll'].includes(gayaInduk.overflowX)) {
                        return false;
                    }
                    induk = induk.parentElement;
                }

                return true;
            })
            .slice(0, 6)
            .map((elemen) => ({
                tag: elemen.tagName.toLowerCase(),
                kelas: String(elemen.className || '').slice(0, 120),
                kanan: Math.round(elemen.getBoundingClientRect().right),
            }));

        return {
            lebarGulir: Math.max(dokumen.scrollWidth, tubuh.scrollWidth),
            lebarKlien: dokumen.clientWidth,
            elemenMeluber,
        };
    });

    expect(
        hasil.lebarGulir,
        `Ada overflow horizontal: ${JSON.stringify(hasil.elemenMeluber)}`,
    ).toBeLessThanOrEqual(hasil.lebarKlien + 1);
}

/** Gulir ke bawah agar animasi masuk dan elemen lazy-load ikut diperiksa. */
export async function gulirSampaiBawah(page) {
    await page.evaluate(async () => {
        const langkah = Math.max(320, Math.round(window.innerHeight * 0.8));

        for (let posisi = 0; posisi < document.body.scrollHeight; posisi += langkah) {
            window.scrollTo(0, posisi);
            await new Promise((selesai) => setTimeout(selesai, 35));
        }

        window.scrollTo(0, document.body.scrollHeight);
        await new Promise((selesai) => setTimeout(selesai, 120));
    });
}

/** Daftar halaman publik yang selalu diuji. */
export const halamanPublik = [
    { jalur: '/', judul: /Portal|Desa Bojong|Pelayanan/i },
    { jalur: '/layanan', judul: /layanan/i },
    { jalur: '/layanan/surat-keterangan-domisili-dom', judul: /domisili/i },
    { jalur: '/profil', judul: /profil|desa bojong/i },
    { jalur: '/berita', judul: /berita/i },
    {
        jalur: '/berita/pelayanan-administrasi-desa-bojong-kini-bisa-diajukan-secara-daring',
        judul: /pelayanan administrasi desa bojong/i,
    },
    { jalur: '/masuk', judul: /masuk/i },
    { jalur: '/daftar', judul: /daftar/i },
    { jalur: '/lupa-kata-sandi', judul: /lupa|lupa kata sandi/i },
];
