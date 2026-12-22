import { expect, test } from '@playwright/test';
import {
    gulirSampaiBawah,
    halamanPublik,
    kunjungi,
    pastikanTanpaGulirHorizontal,
} from './bantuan.js';

test.describe('halaman publik', () => {
    for (const halaman of halamanPublik) {
        test(`${halaman.jalur} tampil tanpa galat`, async ({ page }) => {
            const galat = await kunjungi(page, halaman.jalur);

            await expect(page.locator('h1').first()).toBeVisible();
            await expect(page.locator('h1').first()).not.toBeEmpty();
            await pastikanTanpaGulirHorizontal(page);

            expect(galat, `Galat konsol di ${halaman.jalur}`).toEqual([]);
        });
    }

    test('beranda memiliki metadata sosial, canonical, dan JSON-LD yang valid', async ({ page }) => {
        await kunjungi(page, '/');

        await expect(page).toHaveTitle(/Desa Bojong/i);

        const kanonis = await page.locator('link[rel="canonical"]').getAttribute('href');
        const ogJudul = await page.locator('meta[property="og:title"]').getAttribute('content');
        const ogGambar = await page.locator('meta[property="og:image"]').getAttribute('content');

        expect(kanonis).toMatch(/^https?:\/\//);
        expect(ogJudul).toContain('Desa Bojong');
        expect(ogGambar).toMatch(/^https?:\/\//);

        const skema = await page.locator('script[type="application/ld+json"]').first().textContent();
        const data = JSON.parse(skema);

        expect(data['@context']).toBe('https://schema.org');
        expect(JSON.stringify(data)).toContain('GovernmentOrganization');
        expect(JSON.stringify(data)).toContain('WebSite');
    });

    test('detail berita memakai metadata artikel dan NewsArticle', async ({ page }) => {
        await kunjungi(
            page,
            '/berita/pelayanan-administrasi-desa-bojong-kini-bisa-diajukan-secara-daring',
        );

        await expect(page.locator('meta[property="og:type"]')).toHaveAttribute('content', 'article');
        await expect(page.locator('meta[property="article:published_time"]')).toHaveCount(1);

        const skema = await page.locator('script[type="application/ld+json"]').first().textContent();
        const data = JSON.parse(skema);

        expect(JSON.stringify(data)).toContain('NewsArticle');
        expect(JSON.stringify(data)).toContain('BreadcrumbList');
    });

    test('pencarian dan filter berita bekerja', async ({ page }) => {
        await kunjungi(page, '/berita');

        await page.fill('#cari-berita', 'domisili');
        await page.getByRole('button', { name: 'Cari', exact: true }).click();

        await expect(page).toHaveURL(/q=domisili/);
        await expect(page.getByRole('heading', { name: /Berita yang sesuai/i })).toBeVisible();
        await expect(page.locator('.grid-berita, .berita-sorotan').getByText(/domisili/i).first()).toBeVisible();

        await page.locator('.filter-kategori').getByRole('link', { name: /^Panduan/ }).click();
        await expect(page).toHaveURL(/kategori=Panduan/);
        await expect(page.getByRole('heading', { name: /Berita yang sesuai/i })).toBeVisible();
    });

    test('tema gelap tersimpan setelah muat ulang', async ({ page }) => {
        await kunjungi(page, '/');

        await page.locator('[data-tema-toggle]:visible').first().click();
        await expect(page.locator('html')).toHaveAttribute('data-tema', 'gelap');

        await page.reload({ waitUntil: 'domcontentloaded' });
        await expect(page.locator('html')).toHaveAttribute('data-tema', 'gelap');

        await page.evaluate(() => localStorage.removeItem('tema-publik'));
    });

    test('laci menu seluler dapat dibuka dan ditutup dengan Escape', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });
        await kunjungi(page, '/');

        const tombol = page.locator('.tombol-hamburger');

        await expect(tombol).toBeVisible();
        await tombol.click();
        await expect(tombol).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('[data-laci]')).toHaveClass(/terbuka/);

        await page.keyboard.press('Escape');
        await expect(tombol).toHaveAttribute('aria-expanded', 'false');
        await expect(page.locator('[data-laci]')).not.toHaveClass(/terbuka/);
    });

    test('pintasan garis miring membuka panel pencarian', async ({ page }) => {
        await kunjungi(page, '/');

        await page.keyboard.press('/');
        await expect(page.locator('[data-panel-cari]')).toBeVisible();
        await expect(page.locator('[data-cari-input]')).toBeFocused();

        await page.keyboard.press('Escape');
        await expect(page.locator('[data-panel-cari]')).toBeHidden();
    });

    test('semua halaman publik dapat digulir sampai bawah tanpa galat', async ({ page }) => {
        for (const halaman of halamanPublik.slice(0, 5)) {
            const galat = await kunjungi(page, halaman.jalur);
            await gulirSampaiBawah(page);
            expect(galat, `Galat konsol di ${halaman.jalur}`).toEqual([]);
        }
    });

    test('tautan lewati konten menjadi fokus pertama dan melompat ke main', async ({ page }) => {
        await kunjungi(page, '/');

        await page.keyboard.press('Tab');

        const lewati = page.locator('.lewati-konten');
        await expect(lewati).toBeFocused();
        await expect(lewati).toBeVisible();

        await lewati.press('Enter');
        await expect(page).toHaveURL(/#konten-utama$/);
    });

    test('tombol kata sandi menampilkan dan menyembunyikan isian dengan label aksesibel', async ({ page }) => {
        await kunjungi(page, '/masuk');

        const isian = page.locator('#password');
        const tombol = page.locator('[data-lihat-sandi="password"]');

        await expect(tombol).toHaveAttribute('aria-pressed', 'false');
        await page.fill('#password', 'rahasia-uji');

        await tombol.click();
        await expect(isian).toHaveAttribute('type', 'text');
        await expect(tombol).toHaveAttribute('aria-pressed', 'true');
        await expect(tombol).toHaveAttribute('aria-label', 'Sembunyikan kata sandi');

        await tombol.click();
        await expect(isian).toHaveAttribute('type', 'password');
        await expect(tombol).toHaveAttribute('aria-pressed', 'false');
        await expect(tombol).toHaveAttribute('aria-label', 'Tampilkan kata sandi');
    });

    test('detail bagan struktur terbuka saat kursor diarahkan, fokus, dan Escape', async ({ page }) => {
        await kunjungi(page, '/profil#struktur');

        const unit = page.locator('[data-unit-struktur]').first();
        const panel = unit.locator('[data-detail-panel]');

        await expect(panel).toBeHidden();

        await unit.hover();
        await expect(unit).toHaveAttribute('data-detail-terbuka', 'true');
        await expect(panel).toBeVisible();
        await expect(panel).toContainText(/Kepala Desa/i);

        await page.keyboard.press('Escape');
        await expect(unit).toHaveAttribute('data-detail-terbuka', 'false');
        await expect(panel).toBeHidden();

        const tombol = unit.locator('[data-detail-tombol]');
        await tombol.focus();
        await page.keyboard.press('Enter');

        await expect(panel).toBeVisible();
        await expect(unit.locator('[data-detail-tutup]')).toBeFocused();

        await page.keyboard.press('Escape');
        await expect(panel).toBeHidden();
        await expect(tombol).toBeFocused();
    });

    test('bagan struktur menempatkan Staff Pelayanan di bawah Kepala Seksi Pelayanan', async ({ page }) => {
        await page.setViewportSize({ width: 1440, height: 1000 });
        await page.emulateMedia({ reducedMotion: 'reduce' });
        await kunjungi(page, '/profil#struktur');

        const unit = page.locator('[data-unit-struktur]');
        await expect(unit).toHaveCount(11);

        const kasiPelayanan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Pelayanan' });
        const kasiKesejahteraan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Kesejahteraan' });
        const kasiPemerintahan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Pemerintahan' });
        const staff = page.locator('[data-jenis-struktur="staff"]');
        const sekretaris = page.locator('[data-jenis-struktur="sekretaris"]');
        const puncak = page.locator('[data-jenis-struktur="puncak"]');
        const kaur = page.locator('[data-jenis-struktur="kaur"]');
        const kadus = page.locator('[data-jenis-struktur="kadus"]');

        await expect(staff.locator('h3')).toHaveText('Staff Pelayanan');
        await expect(kaur).toHaveCount(3);
        await expect(kadus).toHaveCount(2);
        await expect(kadus.nth(0).locator('h3')).toHaveText('Kepala Dusun 1');
        await expect(kadus.nth(1).locator('h3')).toHaveText('Kepala Dusun 2');
        await expect(page.getByRole('heading', { name: 'Kepala Dusun 3' })).toHaveCount(0);
        await expect(page.getByRole('heading', { name: 'Kepala Dusun 6' })).toHaveCount(0);

        const [kotakPuncak, kotakPelayanan, kotakStaff, kotakSejahtera, kotakPemerintahan, kotakSekretaris] =
            await Promise.all([
                puncak.boundingBox(),
                kasiPelayanan.boundingBox(),
                staff.boundingBox(),
                kasiKesejahteraan.boundingBox(),
                kasiPemerintahan.boundingBox(),
                sekretaris.boundingBox(),
            ]);

        expect(kotakPuncak.y).toBeLessThan(kotakPelayanan.y);
        expect(Math.abs(kotakStaff.x - kotakPelayanan.x)).toBeLessThanOrEqual(1);
        expect(kotakStaff.y).toBeGreaterThan(kotakPelayanan.y + kotakPelayanan.height);
        expect(Math.abs(kotakSejahtera.y - kotakPelayanan.y)).toBeLessThanOrEqual(1);
        expect(kotakSejahtera.x).toBeGreaterThan(kotakPelayanan.x);
        expect(kotakPemerintahan.x).toBeGreaterThan(kotakSejahtera.x);
        expect(kotakSekretaris.x).toBeGreaterThan(kotakPemerintahan.x);

        const wadah = page.locator('[data-bagan-gulir]');
        const bisaDigulir = await wadah.evaluate((elemen) => elemen.scrollWidth > elemen.clientWidth + 4);
        expect(bisaDigulir).toBe(false);
        await expect(wadah).toHaveAttribute('data-bisa-gulir', 'false');
        await expect(page.locator('[data-bagan-petunjuk]')).toBeHidden();
    });

    test('beranda menampilkan layanan sebelum alur pengajuan', async ({ page }) => {
        await kunjungi(page, '/');
        await page.emulateMedia({ reducedMotion: 'reduce' });

        const layanan = page.locator('#judul-layanan');
        const alur = page.locator('#judul-alur');
        await expect(layanan).toBeVisible();
        await expect(alur).toBeVisible();

        const [kotakLayanan, kotakAlur] = await Promise.all([
            layanan.boundingBox(),
            alur.boundingBox(),
        ]);

        expect(kotakLayanan.y).toBeLessThan(kotakAlur.y);
    });

    test('beranda tidak mengulang bagan struktur yang sudah ada di halaman profil', async ({ page }) => {
        await kunjungi(page, '/');

        await expect(page.locator('[data-unit-struktur]')).toHaveCount(0);
        await expect(page.getByRole('heading', { name: 'Satu struktur, satu arah pelayanan' })).toHaveCount(0);
        await expect(page.getByRole('heading', { name: 'Berita dan informasi terbaru' })).toHaveCount(1);
    });

    test('animasi masuk dimatikan saat prefers-reduced-motion aktif', async ({ browser }) => {
        const konteks = await browser.newContext({ reducedMotion: 'reduce' });
        const page = await konteks.newPage();

        try {
            await kunjungi(page, '/');

            const memakaiAnimasi = await page.evaluate(() =>
                document.body.classList.contains('js-gerak'),
            );
            const opasitas = await page
                .locator('.akan-muncul')
                .first()
                .evaluate((elemen) => getComputedStyle(elemen).opacity);

            expect(memakaiAnimasi).toBe(false);
            expect(opasitas).toBe('1');
        } finally {
            await konteks.close();
        }
    });
});
