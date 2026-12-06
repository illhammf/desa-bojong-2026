import { expect, test } from '@playwright/test';
import { gulirSampaiBawah, halamanPublik, kunjungi, pastikanTanpaGulirHorizontal } from './bantuan.js';

const lebarLayar = [
    { lebar: 320, tinggi: 700 },
    { lebar: 360, tinggi: 800 },
    { lebar: 390, tinggi: 844 },
    { lebar: 430, tinggi: 932 },
    { lebar: 768, tinggi: 1024 },
];

for (const layar of lebarLayar) {
    test.describe(`layout ${layar.lebar}px`, () => {
        for (const halaman of halamanPublik) {
            test(`${halaman.jalur} tidak melebar`, async ({ page }) => {
                await page.setViewportSize({ width: layar.lebar, height: layar.tinggi });
                await kunjungi(page, halaman.jalur);

                await pastikanTanpaGulirHorizontal(page);
                await gulirSampaiBawah(page);
                await pastikanTanpaGulirHorizontal(page);

                const posisi = await page.evaluate(() => document.documentElement.scrollLeft);

                expect(posisi).toBe(0);
            });
        }

        test('navigasi utama tidak menutupi konten', async ({ page }) => {
            await page.setViewportSize({ width: layar.lebar, height: layar.tinggi });
            await kunjungi(page, '/');

            const kepala = page.locator('[data-kepala]');
            await expect(kepala).toBeVisible();

            const kotak = await kepala.boundingBox();
            expect(kotak.height).toBeLessThan(layar.tinggi * 0.35);

            if (layar.lebar < 900) {
                await expect(page.locator('.tombol-hamburger')).toBeVisible();
            } else {
                await expect(page.locator('.tombol-hamburger')).toBeHidden();
            }
        });
    });
}
