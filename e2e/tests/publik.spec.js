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
