import { expect, test } from '@playwright/test';
import { kunjungi } from './bantuan.js';

test.describe('autentikasi dan panel', () => {
    test('warga dapat masuk, melihat ruang warga, dan keluar lewat dialog', async ({ page }) => {
        await kunjungi(page, '/masuk');

        await page.fill('#email', 'warga@demo.test');
        await page.fill('#password', 'password');
        await page.getByRole('button', { name: /Masuk ke Sistem/i }).click();

        await page.waitForURL('**/beranda');
        await expect(page.getByRole('heading', { name: /Selamat Datang, Ahmad Subagja/i })).toBeVisible();

        await page.goto('/permohonan');
        await expect(page.locator('main')).toContainText(/permohonan/i);

        await page.locator('.menu-pengguna [data-dropdown-tombol]').click();
        await page.locator('.menu-pengguna-panel').getByText('Keluar', { exact: true }).click();

        await expect(page.locator('[data-dialog-keluar]')).toBeVisible();
        await page.getByRole('button', { name: /Ya, keluar/i }).click();

        await page.waitForURL('**/masuk');
        await expect(page.getByRole('heading', { name: /Masuk|Desa Bojong/i }).first()).toBeVisible();
    });

    test('admin dapat masuk dan membuka pengelolaan berita', async ({ page }) => {
        await kunjungi(page, '/admin');

        await page.locator('input[type="email"]').fill('admin@demo.test');
        await page.locator('input[type="password"]').fill('password');
        await page.locator('button[type="submit"]').click();

        await page.waitForURL(/\/admin$/);
        await expect(page.getByText(/Selamat bertugas/i)).toBeVisible();

        await page.goto('/admin/berita');
        await expect(page.locator('body')).toContainText(/berita/i);
        await expect(page.getByRole('link', { name: /Tulis Berita/i }).first()).toBeVisible();
    });

    test('warga tidak dapat membuka panel admin', async ({ page }) => {
        await page.goto('/masuk');
        await page.fill('#email', 'warga@demo.test');
        await page.fill('#password', 'password');
        await page.getByRole('button', { name: /Masuk ke Sistem/i }).click();
        await page.waitForURL('**/beranda');

        const respons = await page.goto('/admin');

        expect(respons?.status()).toBe(403);
        await expect(page.getByRole('heading', { name: /Akses ditolak/i })).toBeVisible();
        await expect(page.locator('body')).not.toContainText(/Selamat bertugas/i);
    });
});

test.describe('peringatan keamanan login', () => {
    for (const ukuran of [
        { lebar: 320, tinggi: 700 },
        { lebar: 390, tinggi: 844 },
        { lebar: 1440, tinggi: 900 },
    ]) {
        test(`tampil di /masuk dan /admin/login pada ${ukuran.lebar}px`, async ({ page }) => {
            await page.setViewportSize({ width: ukuran.lebar, height: ukuran.tinggi });

            for (const jalur of ['/masuk', '/admin/login']) {
                await kunjungi(page, jalur);

                const peringatan = page.locator('.peringatan-keamanan-auth, .fi-peringatan-auth').first();
                await peringatan.scrollIntoViewIfNeeded();
                await expect(peringatan).toBeVisible();
                await expect(peringatan).toContainText('Peringatan keamanan dan privasi');
                await expect(peringatan).toContainText(/dipantau administrator/i);
                await expect(peringatan).toContainText(/Data pribadi Anda bersifat privat/i);

                const kotak = await peringatan.boundingBox();
                expect(kotak.x).toBeGreaterThanOrEqual(0);
                expect(kotak.x + kotak.width).toBeLessThanOrEqual(ukuran.lebar + 1);
            }
        });
    }
});
