import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';
import { halamanPublik, kunjungi } from './bantuan.js';

function ringkasPelanggaran(pelanggaran) {
    return pelanggaran.map((item) => ({
        id: item.id,
        dampak: item.impact,
        bantuan: item.help,
        contoh: item.nodes.slice(0, 3).map((node) => node.target.join(' ')),
    }));
}

for (const halaman of halamanPublik) {
    test(`aksesibilitas ${halaman.jalur}`, async ({ page }) => {
        await kunjungi(page, halaman.jalur);

        const hasil = await new AxeBuilder({ page })
            .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
            .analyze();

        const serius = hasil.violations.filter((item) => ['serious', 'critical'].includes(item.impact));

        expect(serius, JSON.stringify(ringkasPelanggaran(serius), null, 2)).toEqual([]);
    });
}

test('aksesibilitas halaman masuk panel admin', async ({ page }) => {
    await kunjungi(page, '/admin');

    const hasil = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
        .analyze();

    const serius = hasil.violations.filter((item) => ['serious', 'critical'].includes(item.impact));

    expect(serius, JSON.stringify(ringkasPelanggaran(serius), null, 2)).toEqual([]);
});

test('aksesibilitas beranda mode gelap', async ({ page }) => {
    await kunjungi(page, '/');

    await page.locator('[data-tema-toggle]:visible').first().click();
    await expect(page.locator('html')).toHaveAttribute('data-tema', 'gelap');

    const hasil = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
        .analyze();

    const serius = hasil.violations.filter((item) => ['serious', 'critical'].includes(item.impact));

    expect(serius, JSON.stringify(ringkasPelanggaran(serius), null, 2)).toEqual([]);
});

test('aksesibilitas halaman warga mode gelap', async ({ page }) => {
    await kunjungi(page, '/masuk');
    await page.locator('[data-tema-toggle]:visible').first().click();
    await expect(page.locator('html')).toHaveAttribute('data-tema', 'gelap');

    async function periksaHalaman() {
        const hasil = await new AxeBuilder({ page })
            .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
            .analyze();

        const serius = hasil.violations.filter((item) => ['serious', 'critical'].includes(item.impact));

        expect(serius, JSON.stringify(ringkasPelanggaran(serius), null, 2)).toEqual([]);
    }

    await periksaHalaman();

    await page.fill('#email', 'warga@demo.test');
    await page.fill('#password', 'password');
    await page.getByRole('button', { name: /Masuk ke Sistem/i }).click();
    await page.waitForURL('**/beranda');

    for (const jalur of ['/berkas', '/biodata']) {
        await kunjungi(page, jalur);
        await expect(page.locator('html')).toHaveAttribute('data-tema', 'gelap');
        await periksaHalaman();
    }
});
