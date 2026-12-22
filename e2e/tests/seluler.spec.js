import { expect, test } from '@playwright/test';
import { gulirSampaiBawah, halamanPublik, kunjungi, pastikanTanpaGulirHorizontal } from './bantuan.js';

const lebarLayar = [
    { lebar: 320, tinggi: 700 },
    { lebar: 360, tinggi: 800 },
    { lebar: 390, tinggi: 844 },
    { lebar: 430, tinggi: 932 },
    { lebar: 768, tinggi: 1024 },
];

test('detail struktur dapat dibuka dan ditutup dengan ketukan', async ({ browser }) => {
    const konteks = await browser.newContext({
        viewport: { width: 390, height: 844 },
        hasTouch: true,
        isMobile: true,
        ignoreHTTPSErrors: true,
    });
    const page = await konteks.newPage();

    try {
        await kunjungi(page, '/profil#struktur');

        const unit = page.locator('[data-unit-struktur]').first();
        const panel = unit.locator('[data-detail-panel]');
        const tombol = unit.locator('[data-detail-tombol]');

        await expect(page.locator('body')).toHaveClass(/js-gerak/);
        await tombol.scrollIntoViewIfNeeded();
        await expect(unit).toHaveClass(/terlihat/);
        await expect(panel).toBeHidden();

        await tombol.tap();

        await expect(unit).toHaveAttribute('data-detail-terbuka', 'true');
        await expect(panel).toBeVisible();
        await expect(unit.locator('[data-detail-tutup]')).toBeFocused();

        await unit.locator('[data-detail-tutup]').tap();
        await expect(panel).toBeHidden();
        await expect(tombol).toBeFocused();
    } finally {
        await konteks.close();
    }
});

test('bagan struktur bergulir mendatar di ponsel dengan hierarki tetap jelas', async ({ browser }) => {
    const konteks = await browser.newContext({
        viewport: { width: 390, height: 844 },
        hasTouch: true,
        isMobile: true,
        reducedMotion: 'reduce',
        ignoreHTTPSErrors: true,
    });
    const page = await konteks.newPage();

    try {
        await kunjungi(page, '/profil#struktur');
        await pastikanTanpaGulirHorizontal(page);

        const wadah = page.locator('[data-bagan-gulir]');
        const petunjuk = page.locator('[data-bagan-petunjuk]');
        const puncak = page.locator('[data-jenis-struktur="puncak"]');
        const kasiPelayanan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Pelayanan' });
        const kasiKesejahteraan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Kesejahteraan' });
        const kasiPemerintahan = page.locator('[data-jenis-struktur="kasi"]', { hasText: 'Kepala Seksi Pemerintahan' });
        const staff = page.locator('[data-jenis-struktur="staff"]');

        await expect(wadah).toHaveAttribute('data-bisa-gulir', 'true');
        await expect(petunjuk).toBeVisible();

        const ukuran = await wadah.evaluate((elemen) => ({
            lebarGulir: elemen.scrollWidth,
            lebarTampak: elemen.clientWidth,
            posisi: elemen.scrollLeft,
            maksimal: elemen.scrollWidth - elemen.clientWidth,
        }));

        expect(ukuran.lebarGulir).toBeGreaterThan(ukuran.lebarTampak + 100);
        expect(ukuran.posisi).toBeGreaterThan(0);
        expect(ukuran.posisi).toBeLessThanOrEqual(ukuran.maksimal);

        // Kursor papan ketik dapat menggeser bagan ke kanan lalu kembali ke kiri.
        await wadah.focus();
        await wadah.evaluate((elemen) => { elemen.scrollLeft = 0; });
        await page.keyboard.press('ArrowRight');
        await expect.poll(() => wadah.evaluate((elemen) => elemen.scrollLeft)).toBeGreaterThan(50);

        const setelahKanan = await wadah.evaluate((elemen) => elemen.scrollLeft);
        await page.keyboard.press('ArrowLeft');
        await expect.poll(() => wadah.evaluate((elemen) => elemen.scrollLeft)).toBeLessThan(setelahKanan);

        // Hierarki tetap pohon: puncak di atas, Staff Pelayanan di bawah Kasi Pelayanan,
        // dan Kasi lain berada di sebelah kanannya di dalam kanvas yang sama.
        const [kotakPuncak, kotakPelayanan, kotakStaff, kotakSejahtera, kotakPemerintahan] =
            await Promise.all([
                puncak.boundingBox(),
                kasiPelayanan.boundingBox(),
                staff.boundingBox(),
                kasiKesejahteraan.boundingBox(),
                kasiPemerintahan.boundingBox(),
            ]);

        expect(kotakPuncak.y).toBeLessThan(kotakPelayanan.y);
        expect(Math.abs(kotakStaff.x - kotakPelayanan.x)).toBeLessThanOrEqual(1);
        expect(kotakStaff.y).toBeGreaterThan(kotakPelayanan.y + kotakPelayanan.height);
        expect(kotakSejahtera.x).toBeGreaterThan(kotakPelayanan.x);
        expect(kotakPemerintahan.x).toBeGreaterThan(kotakSejahtera.x);

        const tombol = staff.locator('[data-detail-tombol]');
        await staff.scrollIntoViewIfNeeded();
        await tombol.tap();

        const panel = staff.locator('[data-detail-panel]');
        await expect(panel).toBeVisible();
        await expect(panel).toContainText('Staff Pelayanan');
        await expect(staff).toHaveAttribute('data-detail-terbuka', 'true');

        await staff.locator('[data-detail-tutup]').tap();
        await expect(panel).toBeHidden();
        await expect(tombol).toBeFocused();

        await pastikanTanpaGulirHorizontal(page);
    } finally {
        await konteks.close();
    }
});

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
