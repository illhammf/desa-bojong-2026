import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';
import { kunjungi, pastikanTanpaGulirHorizontal } from './bantuan.js';

test.describe('autentikasi dan panel', () => {
    test('warga dapat masuk, melihat ruang warga, dan keluar lewat dialog', async ({ page }) => {
        await kunjungi(page, '/masuk');

        await page.fill('#email', 'warga@demo.test');
        await page.fill('#password', 'password');
        await page.getByRole('button', { name: /Masuk Warga/i }).click();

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
        await page.getByRole('button', { name: /Masuk Warga/i }).click();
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

test.describe('tata letak login seluler', () => {
    test('login warga dan petugas memakai panel identitas ringkas di atas formulir', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });

        const gaya = [];

        for (const jalur of ['/masuk', '/admin/login']) {
            await page.goto(jalur, { waitUntil: 'domcontentloaded' });

            const ukuran = await page.evaluate(() => {
                const panel = document.querySelector('.auth-samping, .fi-sisi-auth');
                const form = document.querySelector('.auth-form, .fi-sisi-auth-form');
                const judulPanel = panel.querySelector('h2');
                const judulForm = document.querySelector('.auth-form h1, .fi-sisi-auth-form h2');
                const kotakPanel = panel.getBoundingClientRect();
                const kotakForm = form.getBoundingClientRect();
                const gayaPanel = getComputedStyle(judulPanel);
                const gayaJudul = getComputedStyle(judulForm);

                return {
                    panelBawah: kotakPanel.bottom,
                    formAtas: kotakForm.top,
                    tinggiPanel: kotakPanel.height,
                    fontPanel: gayaPanel.fontFamily,
                    fontJudul: gayaJudul.fontFamily,
                    bobotPanel: gayaPanel.fontWeight,
                    bobotJudul: gayaJudul.fontWeight,
                    ukuranPanel: gayaPanel.fontSize,
                    ukuranJudul: gayaJudul.fontSize,
                };
            });

            expect(ukuran.panelBawah).toBeLessThanOrEqual(ukuran.formAtas + 1);
            expect(ukuran.tinggiPanel).toBeLessThan(140);
            expect(ukuran.fontPanel).toContain('Plus Jakarta Sans');
            expect(ukuran.fontJudul).toContain('Plus Jakarta Sans');
            expect(Number(ukuran.bobotPanel)).toBeGreaterThanOrEqual(700);
            expect(Number(ukuran.bobotJudul)).toBeGreaterThanOrEqual(700);
            gaya.push(ukuran);
        }

        expect(gaya[1].ukuranPanel).toBe(gaya[0].ukuranPanel);
        expect(gaya[1].ukuranJudul).toBe(gaya[0].ukuranJudul);
        expect(gaya[1].bobotPanel).toBe(gaya[0].bobotPanel);
        expect(gaya[1].bobotJudul).toBe(gaya[0].bobotJudul);
    });
});

test.describe('surat di halaman login', () => {
    for (const { jalur, email, sandi } of [
        { jalur: '/masuk', email: '#email', sandi: '#password' },
        { jalur: '/admin/login', email: '[id="data.email"]', sandi: '[id="data.password"]' },
    ]) {
        test(`mengikuti isian dan melepas stempel saat login gagal di ${jalur}`, async ({ page }) => {
            const galat = await kunjungi(page, jalur);
            const surat = page.locator('[data-surat]');
            const tombol = page.getByRole('button', { name: /^Masuk (Warga|Petugas)/ });

            await expect(surat).toHaveAttribute('data-siap', '');
            await page.locator(email).fill('siti@contoh.test');
            await expect(surat.locator('[data-surat-isi]')).toHaveText('siti@contoh.test');

            await page.locator(sandi).fill('salah-sekali');
            await expect(surat).toHaveCSS('--ttd', '1');

            await tombol.click();
            await expect(page.getByText(/tidak dapat ditemukan|Periksa kembali email/i).first()).toBeVisible();
            await expect(surat).not.toHaveClass(/dicap/);
            await expect(tombol).toBeEnabled();
            await expect(surat.locator('[data-surat-isi]')).toHaveText('siti@contoh.test');
            expect(galat).toEqual([]);
        });
    }

    test('tersaji tanpa animasi saat gerak dikurangi', async ({ page }) => {
        await page.emulateMedia({ reducedMotion: 'reduce' });

        for (const jalur of ['/masuk', '/admin/login']) {
            await kunjungi(page, jalur);
            const berjalan = await page.locator('[data-surat]').evaluate(
                (surat) => surat.getAnimations({ subtree: true }).length,
            );
            expect(berjalan).toBe(0);
        }
    });
});

test.describe('pemulihan akun OTP', () => {
    for (const lebar of [320, 390]) {
        test(`halaman verifikasi OTP rapi dan aksesibel pada ${lebar}px`, async ({ page }) => {
            // Pemeriksaan axe dan tata letak pada dua halaman bisa lebih lama saat
            // seluruh suite berjalan paralel.
            test.slow();

            await page.setViewportSize({ width: lebar, height: 844 });

            const galat = await kunjungi(page, '/lupa-kata-sandi');
            expect(galat).toEqual([]);

            // Email tak terdaftar tetap diarahkan ke halaman verifikasi dengan pesan seragam.
            // Alamat dibuat unik per tes agar batas kirim 60 detik tidak saling memengaruhi.
            const email = `tidak.terdaftar.${lebar}.${Date.now()}@uji.test`;
            await page.fill('#email', email);
            await page.getByRole('button', { name: /Kirim Kode OTP/i }).click();
            await page.waitForURL('**/lupa-kata-sandi/verifikasi', { waitUntil: 'domcontentloaded' });

            await expect(page.getByRole('heading', { name: 'Masukkan kode OTP' })).toBeVisible();
            await expect(page.getByText(email)).toBeVisible();
            await expect(page.locator('.kotak-otp-info')).toBeVisible();

            const kode = page.locator('#kode');
            await expect(kode).toHaveAttribute('inputmode', 'numeric');
            await expect(kode).toHaveAttribute('maxlength', '6');
            await expect(kode).toHaveAttribute('autocomplete', 'one-time-code');

            // Email panjang dan kartu formulir tidak boleh terpotong di layar sempit.
            const kotakForm = await page.locator('.auth-form').boundingBox();
            expect(kotakForm.x).toBeGreaterThanOrEqual(0);
            expect(kotakForm.x + kotakForm.width).toBeLessThanOrEqual(lebar + 1);

            await kode.fill('12ab34');
            await expect(kode).toHaveValue('1234');
            await kode.fill('123456');
            await expect(kode).toHaveValue('123456');

            await expect(page.locator('[data-lihat-sandi="password"]')).toBeVisible();
            await expect(page.locator('[data-lihat-sandi="password_confirmation"]')).toBeVisible();

            await pastikanTanpaGulirHorizontal(page);

            const hasil = await new AxeBuilder({ page })
                .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
                .analyze();

            const serius = hasil.violations.filter((item) => ['serious', 'critical'].includes(item.impact));

            expect(serius, JSON.stringify(serius, null, 2)).toEqual([]);
        });
    }
});
