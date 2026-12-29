import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';
import { gulirSampaiBawah, kunjungi, pastikanTanpaGulirHorizontal } from './bantuan.js';

const hp = { width: 390, height: 844 };

async function masukSebagaiWarga(page) {
    await kunjungi(page, '/masuk');
    await page.fill('#email', 'warga@demo.test');
    await page.fill('#password', 'password');
    await page.getByRole('button', { name: /Masuk Warga/i }).click();
    await page.waitForURL('**/beranda');
}

async function pastikanAksesibel(page) {
    const hasil = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
        .analyze();
    const serius = hasil.violations
        .filter((item) => ['serious', 'critical'].includes(item.impact))
        .map((item) => ({ id: item.id, contoh: item.nodes.slice(0, 4).map((node) => `${node.target.join(' ')} ${node.any[0]?.message ?? ''}`) }));

    expect(serius, `${page.url()} ${JSON.stringify(serius, null, 2)}`).toEqual([]);
}

/** Jalur rincian dan perbaikan diambil dari halamannya sendiri, karena nomor id bergantung pada data contoh. */
async function jalurPermohonan(page) {
    await page.goto('/beranda');
    const perbaiki = await page.getByRole('link', { name: 'Perbaiki sekarang' }).getAttribute('href');
    const rincian = await page.locator('.surat-saya a').first().getAttribute('href');

    return { perbaiki, rincian };
}

test.describe('pendaftaran bertahap', () => {
    test('menahan isian yang salah dan memindah tahap dengan tombol maupun Enter', async ({ page }) => {
        await page.setViewportSize(hp);
        const galat = await kunjungi(page, '/daftar');
        const lanjut = page.locator('[data-tahap-lanjut]');

        await expect(page.locator('#nama')).toBeVisible();
        await expect(page.locator('#email')).toBeHidden();
        await expect(page.locator('[data-tombol-daftar]')).toBeHidden();

        await lanjut.click();
        await expect(page.getByText('Nama lengkap wajib diisi.')).toBeVisible();
        await expect(page.locator('#nama')).toBeFocused();

        await page.fill('#nama', 'Siti Aminah');
        await page.fill('#nik', '36031900');
        await page.fill('#alamat', 'Kp. Uji RT 001/RW 002');
        await lanjut.click();
        await expect(page.getByText('NIK harus 16 angka, baru terisi 8.')).toBeVisible();

        await page.fill('#nik', '3603190101900001');
        await expect(page.getByText(/NIK harus 16 angka/)).toHaveCount(0);
        await page.locator('#nik').press('Enter');
        await expect(page.locator('#email')).toBeVisible();
        await expect(page.locator('#nama')).toBeHidden();

        await page.locator('[data-tahap-kembali]').click();
        await expect(page.locator('#nama')).toHaveValue('Siti Aminah');
        expect(galat).toEqual([]);
    });

    test('kartu akun terisi sambil diketik', async ({ page }) => {
        await kunjungi(page, '/daftar');
        await page.fill('#nama', 'Siti Aminah');
        await page.fill('#nik', '3603190101900001');

        const kartu = page.locator('[data-kartu-akun]');
        await expect(kartu.locator('[data-kartu-nama]')).toHaveText('Siti Aminah');
        await expect(kartu.locator('[data-kartu-inisial]')).toHaveText('SA');
        await expect(kartu.locator('[data-kartu-nik]')).toHaveText('3603190101900001');
    });

    test('kembali ke tahap yang ditolak server, lalu berhasil setelah diperbaiki', async ({ page }) => {
        await page.setViewportSize(hp);
        await kunjungi(page, '/daftar');
        const unik = String(Date.now()).slice(-10);
        const lanjut = page.locator('[data-tahap-lanjut]');

        await page.fill('#nama', 'Warga Uji Peramban');
        await page.fill('#nik', `360319${unik}`);
        await page.fill('#alamat', 'Kp. Uji RT 001/RW 002');
        await lanjut.click();
        await page.fill('#no_hp', '081234567890');
        await page.fill('#email', 'warga@demo.test');
        await lanjut.click();
        await page.fill('#password', 'rahasia-uji-1');
        await page.fill('#password_confirmation', 'rahasia-uji-2');
        await page.check('#pernyataan');
        await page.locator('[data-tombol-daftar]').click();
        await expect(page.getByText('Kata sandi yang diketik ulang belum sama.')).toBeVisible();

        await page.fill('#password_confirmation', 'rahasia-uji-1');
        await page.locator('[data-tombol-daftar]').click();

        // Email sudah dipakai: halaman dimuat ulang langsung pada tahap kontak, isian lain tetap ada.
        await expect(page.getByRole('alert').first()).toContainText('Periksa kembali isian Anda');
        await expect(page.locator('#email')).toBeVisible();
        await expect(page.locator('#email')).toHaveAttribute('aria-invalid', 'true');
        await expect(page.locator('#nama')).toHaveValue('Warga Uji Peramban');

        await page.fill('#email', `peramban.${unik}@uji.test`);
        await lanjut.click();
        await page.fill('#password', 'rahasia-uji-1');
        await page.fill('#password_confirmation', 'rahasia-uji-1');
        await page.check('#pernyataan');
        await page.locator('[data-tombol-daftar]').click();
        await expect(page.getByRole('dialog', { name: 'Akun Berhasil Dibuat!' })).toBeVisible();
    });

    test('semua isian tetap dapat dipakai tanpa JavaScript', async ({ browser }) => {
        const konteks = await browser.newContext({ javaScriptEnabled: false, ignoreHTTPSErrors: true });
        const page = await konteks.newPage();

        try {
            await page.goto('/daftar');
            for (const id of ['nama', 'nik', 'alamat', 'no_hp', 'email', 'password', 'password_confirmation', 'pernyataan']) {
                await expect(page.locator(`#${id}`)).toBeVisible();
            }
            await expect(page.locator('[data-tombol-daftar]')).toBeVisible();
            await expect(page.locator('[data-tahap-lanjut]')).toBeHidden();
        } finally {
            await konteks.close();
        }
    });
});

test.describe('ruang warga di HP', () => {
    test('menu bawah menuju halaman yang benar dan hilang di layar lebar', async ({ page }) => {
        await page.setViewportSize(hp);
        await masukSebagaiWarga(page);

        const bilah = page.getByRole('navigation', { name: 'Menu warga' });
        await expect(bilah).toBeVisible();
        await expect(bilah.locator('[aria-current="page"]')).toContainText('Beranda');
        await expect(page.locator('.tombol-wa-kontak')).toBeHidden();

        for (const [nama, jalur] of [['Berkas', '/berkas'], ['Biodata', '/biodata'], ['Ajukan', '/layanan']]) {
            await bilah.getByRole('link', { name: nama }).click();
            await page.waitForURL(`**${jalur}`);
            await expect(bilah.locator('[aria-current="page"]')).toContainText(nama);
        }

        // Setiap tombol cukup besar untuk jari dan tidak keluar layar.
        for (const kotak of await bilah.locator('a').evaluateAll((el) => el.map((a) => a.getBoundingClientRect().toJSON()))) {
            expect(kotak.width).toBeGreaterThanOrEqual(44);
            expect(kotak.height).toBeGreaterThanOrEqual(44);
            expect(kotak.right).toBeLessThanOrEqual(hp.width);
        }

        await page.setViewportSize({ width: 1280, height: 800 });
        await expect(bilah).toBeHidden();
    });

    test('kartu utama membawa warga langsung ke perbaikan tanpa menu bawah menutupi formulir', async ({ page }) => {
        await page.setViewportSize(hp);
        await masukSebagaiWarga(page);

        await expect(page.getByRole('heading', { name: 'Ada yang perlu Anda perbaiki' })).toBeVisible();
        await page.getByRole('link', { name: 'Perbaiki sekarang' }).click();
        await page.waitForURL('**/perbaiki');
        await expect(page.getByRole('button', { name: /Kirim Perbaikan/i })).toBeVisible();
        await expect(page.locator('.bilah-warga')).toHaveCount(0);
        await expect(page.locator('.tombol-wa-kontak')).toBeHidden();
    });

    test('isi paling bawah tidak tertutup menu bawah', async ({ page }) => {
        await page.setViewportSize(hp);
        await masukSebagaiWarga(page);
        await gulirSampaiBawah(page);

        const [kaki, bilah] = await Promise.all([
            page.locator('footer').last().boundingBox(),
            page.locator('.bilah-warga').boundingBox(),
        ]);
        expect(kaki.y + kaki.height).toBeLessThanOrEqual(bilah.y + 1);
    });

    for (const lebar of [320, 390, 768]) {
        test(`halaman warga tidak melebar pada ${lebar}px`, async ({ page }) => {
            await page.setViewportSize({ width: lebar, height: 844 });
            await masukSebagaiWarga(page);
            const { perbaiki, rincian } = await jalurPermohonan(page);

            for (const jalur of ['/beranda', rincian, perbaiki, '/permohonan/buat/1', '/berkas', '/biodata']) {
                await page.goto(jalur, { waitUntil: 'domcontentloaded' });
                await pastikanTanpaGulirHorizontal(page);
            }
        });
    }
});

test.describe('mode malam', () => {
    test('tombol tema berganti di HP dan pilihannya diingat', async ({ page }) => {
        await page.setViewportSize(hp);
        const galat = await kunjungi(page, '/');
        const html = page.locator('html');
        const latar = () => page.evaluate(() => getComputedStyle(document.body).backgroundColor);
        const siang = await latar();

        await page.locator('[data-tema-toggle]:visible').first().click();
        await expect(html).toHaveAttribute('data-tema', 'gelap');
        await expect.poll(latar).not.toBe(siang);

        await page.goto('/layanan');
        await expect(html).toHaveAttribute('data-tema', 'gelap');

        await page.locator('[data-tema-toggle]:visible').first().click();
        await expect(html).not.toHaveAttribute('data-tema', 'gelap');
        await expect.poll(latar).toBe(siang);
        expect(galat).toEqual([]);
    });
});

for (const tema of ['terang', 'gelap']) {
    test(`aksesibilitas pendaftaran dan ruang warga, tema ${tema}`, async ({ page }) => {
        // Tujuh halaman diperiksa berurutan dalam satu sesi masuk.
        test.slow();
        await page.setViewportSize(hp);
        await page.emulateMedia({ reducedMotion: 'reduce' });
        await page.addInitScript((nilai) => localStorage.setItem('tema-publik', nilai), tema);

        await kunjungi(page, '/daftar');
        await page.locator('[data-tahap-lanjut]').click();
        await pastikanAksesibel(page);

        await masukSebagaiWarga(page);
        await pastikanAksesibel(page);
        const { perbaiki, rincian } = await jalurPermohonan(page);

        for (const jalur of [rincian, perbaiki, '/permohonan/buat/1', '/berkas', '/biodata']) {
            await page.goto(jalur, { waitUntil: 'domcontentloaded' });
            await pastikanAksesibel(page);
        }
    });
}
