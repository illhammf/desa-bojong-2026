/* ==========================================================================
   Portal Pelayanan Desa Bojong — interaksi publik
   Tanpa dependensi. Semua halaman tetap berfungsi bila JavaScript mati.
   ========================================================================== */
(() => {
    'use strict';

    const akar = document.documentElement;
    const tubuh = document.body;
    const pilih = (sasaran, konteks = document) => konteks.querySelector(sasaran);
    const pilihSemua = (sasaran, konteks = document) => Array.from(konteks.querySelectorAll(sasaran));
    const gerakDikurangi = window.matchMedia('(prefers-reduced-motion: reduce)');
    const layarLebar = window.matchMedia('(min-width: 1000px)');

    const fokusTanpaGulir = (elemen) => {
        if (!elemen) return;
        try { elemen.focus({ preventScroll: true }); } catch (_) { elemen.focus(); }
    };

    const kunciFokus = (wadah) => {
        const dapatDifokus = pilihSemua('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])', wadah)
            .filter((el) => el.offsetParent !== null || el === document.activeElement);

        if (dapatDifokus.length === 0) return () => {};

        const pertama = dapatDifokus[0];
        const terakhir = dapatDifokus[dapatDifokus.length - 1];

        const penjaga = (peristiwa) => {
            if (peristiwa.key !== 'Tab') return;
            if (peristiwa.shiftKey && document.activeElement === pertama) {
                peristiwa.preventDefault();
                terakhir.focus();
            } else if (!peristiwa.shiftKey && document.activeElement === terakhir) {
                peristiwa.preventDefault();
                pertama.focus();
            }
        };

        wadah.addEventListener('keydown', penjaga);
        return () => wadah.removeEventListener('keydown', penjaga);
    };

    /* Tema ------------------------------------------------------------------ */
    const tombolTema = pilihSemua('[data-tema-toggle]');
    const temaAwal = akar.dataset.tema === 'gelap' ? 'gelap' : 'terang';

    const warnaPeramban = pilih('meta[name="theme-color"]');

    const terapkanTema = (tema) => {
        const gelap = tema === 'gelap';
        akar.dataset.tema = gelap ? 'gelap' : 'terang';
        if (warnaPeramban) warnaPeramban.content = gelap ? '#0a0719' : '#4a2070';

        tombolTema.forEach((tombol) => {
            tombol.setAttribute('aria-pressed', String(gelap));
            tombol.setAttribute('aria-label', gelap ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            tombol.setAttribute('title', gelap ? 'Mode terang' : 'Mode gelap');
        });
    };

    terapkanTema(temaAwal);

    // Tema baru membuka dari tombol yang ditekan. Peramban tanpa View Transitions langsung berganti tema.
    const gantiTemaDariTombol = (tema, tombol) => {
        if (typeof document.startViewTransition !== 'function' || gerakDikurangi.matches) {
            terapkanTema(tema);
            return;
        }

        const kotak = tombol.getBoundingClientRect();
        const x = kotak.left + (kotak.width / 2);
        const y = kotak.top + (kotak.height / 2);
        akar.style.setProperty('--tema-x', `${x}px`);
        akar.style.setProperty('--tema-y', `${y}px`);
        akar.style.setProperty('--tema-r', `${Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y))}px`);
        akar.classList.add('ganti-tema');

        const transisi = document.startViewTransition(() => terapkanTema(tema));
        transisi.ready.catch(() => {});
        transisi.finished.catch(() => {}).finally(() => akar.classList.remove('ganti-tema'));
    };

    tombolTema.forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const berikutnya = akar.dataset.tema === 'gelap' ? 'terang' : 'gelap';
            try { localStorage.setItem('tema-publik', berikutnya); } catch (_) { /* abaikan */ }
            gantiTemaDariTombol(berikutnya, tombol);
        });
    });

    /* Panel pencarian ------------------------------------------------------- */
    const panelCari = pilih('[data-panel-cari]');
    const latarCari = pilih('[data-latar-cari]');
    const inputCari = pilih('[data-cari-input]');
    let lepasFokusCari = null;

    const bukaCari = () => {
        if (!panelCari) return;
        panelCari.hidden = false;
        panelCari.removeAttribute('inert');
        panelCari.setAttribute('aria-hidden', 'false');
        panelCari.classList.add('terbuka');
        if (latarCari) latarCari.hidden = false;
        tubuh.classList.add('tanpa-gulir');
        lepasFokusCari = kunciFokus(panelCari);
        window.setTimeout(() => fokusTanpaGulir(inputCari), 120);
    };

    const tutupCari = (kembalikanFokus = true) => {
        if (!panelCari || panelCari.hidden) return;
        panelCari.classList.remove('terbuka');
        panelCari.setAttribute('aria-hidden', 'true');
        panelCari.setAttribute('inert', '');
        if (latarCari) latarCari.hidden = true;
        tubuh.classList.remove('tanpa-gulir');
        lepasFokusCari?.();
        lepasFokusCari = null;
        if (kembalikanFokus) fokusTanpaGulir(pilih('[data-buka-cari]'));
        window.setTimeout(() => { if (panelCari.getAttribute('aria-hidden') === 'true') panelCari.hidden = true; }, 260);
    };

    pilihSemua('[data-buka-cari]').forEach((tombol) => tombol.addEventListener('click', bukaCari));
    pilihSemua('[data-tutup-cari]').forEach((tombol) => tombol.addEventListener('click', () => tutupCari()));
    latarCari?.addEventListener('click', () => tutupCari());

    /* Laci menu ------------------------------------------------------------- */
    const laci = pilih('[data-laci]');
    const latarLaci = pilih('[data-latar-laci]');
    const tombolMenu = pilih('[data-menu-toggle]');
    let lepasFokusLaci = null;

    const aturMenu = (buka) => {
        if (!laci || !tombolMenu) return;
        tombolMenu.setAttribute('aria-expanded', String(buka));
        tombolMenu.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
        laci.classList.toggle('terbuka', buka);
        laci.setAttribute('aria-hidden', String(!buka));
        if (buka) laci.removeAttribute('inert'); else laci.setAttribute('inert', '');
        if (latarLaci) latarLaci.hidden = !buka;
        tubuh.classList.toggle('tanpa-gulir', buka);
        if (buka) {
            lepasFokusLaci = kunciFokus(laci);
            window.setTimeout(() => fokusTanpaGulir(pilih('a, button', laci)), 140);
        } else {
            lepasFokusLaci?.();
            lepasFokusLaci = null;
        }
    };

    tombolMenu?.addEventListener('click', () => aturMenu(tombolMenu.getAttribute('aria-expanded') !== 'true'));
    pilihSemua('[data-tutup-menu]').forEach((tombol) => tombol.addEventListener('click', () => {
        aturMenu(false);
        fokusTanpaGulir(tombolMenu);
    }));
    latarLaci?.addEventListener('click', () => aturMenu(false));
    laci?.addEventListener('click', (peristiwa) => {
        if (peristiwa.target.closest('a') && !peristiwa.target.closest('[data-tema-toggle]')) aturMenu(false);
    });

    /* Dropdown navigasi ----------------------------------------------------- */
    const semuaDropdown = pilihSemua('[data-dropdown]');

    const tutupDropdown = (kecuali = null) => {
        semuaDropdown.forEach((dropdown) => {
            if (dropdown === kecuali) return;
            const tombol = pilih('[data-dropdown-tombol]', dropdown);
            const panel = pilih('[data-dropdown-panel]', dropdown);
            tombol?.setAttribute('aria-expanded', 'false');
            panel?.classList.remove('terbuka');
        });
    };

    semuaDropdown.forEach((dropdown) => {
        const tombol = pilih('[data-dropdown-tombol]', dropdown);
        const panel = pilih('[data-dropdown-panel]', dropdown);
        if (!tombol || !panel) return;

        tombol.addEventListener('click', (peristiwa) => {
            peristiwa.stopPropagation();
            const buka = tombol.getAttribute('aria-expanded') !== 'true';
            tutupDropdown(dropdown);
            tombol.setAttribute('aria-expanded', String(buka));
            panel.classList.toggle('terbuka', buka);
        });

        panel.addEventListener('click', (peristiwa) => {
            if (peristiwa.target.closest('a, button[type="submit"]')) tutupDropdown();
        });
    });

    document.addEventListener('click', (peristiwa) => {
        if (!peristiwa.target.closest('[data-dropdown]')) tutupDropdown();
    });

    /* Dialog keluar --------------------------------------------------------- */
    const dialogKeluar = pilih('[data-dialog-keluar]');
    let formKeluar = null;

    pilihSemua('[data-form-keluar]').forEach((form) => {
        form.addEventListener('submit', (peristiwa) => {
            if (!dialogKeluar || typeof dialogKeluar.showModal !== 'function') return;
            peristiwa.preventDefault();
            formKeluar = form;
            dialogKeluar.showModal();
            window.setTimeout(() => fokusTanpaGulir(pilih('[data-batal-keluar]', dialogKeluar)), 30);
        });
    });

    pilih('[data-batal-keluar]')?.addEventListener('click', () => dialogKeluar?.close());
    pilih('[data-lanjut-keluar]')?.addEventListener('click', () => {
        dialogKeluar?.close();
        formKeluar?.submit();
    });
    dialogKeluar?.addEventListener('click', (peristiwa) => {
        if (peristiwa.target === dialogKeluar) dialogKeluar.close();
    });
    dialogKeluar?.addEventListener('close', () => {
        formKeluar = null;
        fokusTanpaGulir(pilih('.tombol-akun, [data-menu-toggle]'));
    });

    /* Escape menutup lapisan yang terbuka ---------------------------------- */
    document.addEventListener('keydown', (peristiwa) => {
        if (peristiwa.key !== 'Escape') return;
        if (panelCari && !panelCari.hidden) { tutupCari(); return; }
        if (laci?.classList.contains('terbuka')) { aturMenu(false); fokusTanpaGulir(tombolMenu); return; }
        tutupDropdown();
    });

    /* Tombol "/" membuka pencarian ----------------------------------------- */
    document.addEventListener('keydown', (peristiwa) => {
        if (peristiwa.key !== '/' || peristiwa.metaKey || peristiwa.ctrlKey || peristiwa.altKey) return;
        const aktif = document.activeElement;
        if (aktif && (aktif.matches('input, textarea, select') || aktif.isContentEditable)) return;
        peristiwa.preventDefault();
        bukaCari();
    });

    /* Bayangan header saat menggulir --------------------------------------- */
    const kepala = pilih('[data-kepala]');
    const perbaruiKepala = () => kepala?.classList.toggle('melayang', window.scrollY > 8);
    window.addEventListener('scroll', perbaruiKepala, { passive: true });
    perbaruiKepala();

    /* Progres halaman, tombol atas, dan sorotan navigasi ------------------- */
    const garisGulir = pilih('[data-progres-gulir]');
    const tombolAtas = pilih('[data-kembali-atas]');
    const visualParalaks = pilih('[data-paralaks]');
    let permintaanFrame = 0;

    const perbaruiGulir = () => {
        if (permintaanFrame) return;
        permintaanFrame = window.requestAnimationFrame(() => {
            const maksimal = akar.scrollHeight - window.innerHeight;
            const progres = maksimal > 0 ? Math.min(1, Math.max(0, window.scrollY / maksimal)) : 0;
            if (garisGulir) garisGulir.style.transform = `scaleX(${progres})`;
            if (tombolAtas) tombolAtas.hidden = window.scrollY < 520;
            if (visualParalaks) {
                const geser = layarLebar.matches && !gerakDikurangi.matches
                    ? Math.min(window.scrollY * 0.08, 32)
                    : 0;
                visualParalaks.style.setProperty('--paralaks', `${geser.toFixed(1)}px`);
            }
            perbaruiKepala();
            permintaanFrame = 0;
        });
    };

    window.addEventListener('scroll', perbaruiGulir, { passive: true });
    window.addEventListener('resize', perbaruiGulir, { passive: true });
    perbaruiGulir();

    tombolAtas?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: gerakDikurangi.matches ? 'auto' : 'smooth' });
    });

    /* Animasi masuk --------------------------------------------------------- */
    if ('IntersectionObserver' in window && !gerakDikurangi.matches) {
        tubuh.classList.add('js-gerak');
        const pengamat = new IntersectionObserver((entri, pengamat) => {
            entri.forEach((entri) => {
                if (!entri.isIntersecting) return;
                entri.target.classList.add('terlihat');
                pengamat.unobserve(entri.target);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });

        pilihSemua('.akan-muncul').forEach((elemen, indeks) => {
            if (!elemen.style.getPropertyValue('--jeda')) {
                elemen.style.setProperty('--jeda', `${(indeks % 6) * 65}ms`);
            }
            pengamat.observe(elemen);
        });
    }

    /* Angka berjalan -------------------------------------------------------- */
    const angkaBerjalan = pilihSemua('[data-angka]');
    if (angkaBerjalan.length && 'IntersectionObserver' in window && !gerakDikurangi.matches) {
        const pengamatAngka = new IntersectionObserver((entri, pengamat) => {
            entri.forEach((entri) => {
                if (!entri.isIntersecting) return;
                const elemen = entri.target;
                const tujuan = Number.parseInt(elemen.dataset.angka || '0', 10);
                const durasi = 700;
                const mulai = performance.now();
                const langkah = (sekarang) => {
                    const bagian = Math.min(1, (sekarang - mulai) / durasi);
                    const halus = 1 - Math.pow(1 - bagian, 3);
                    elemen.textContent = String(Math.round(tujuan * halus));
                    if (bagian < 1) requestAnimationFrame(langkah);
                };
                requestAnimationFrame(langkah);
                pengamat.unobserve(elemen);
            });
        }, { threshold: 0.5 });
        angkaBerjalan.forEach((elemen) => pengamatAngka.observe(elemen));
    }

    /* Jam layanan berjalan ---------------------------------------------------- */
    const elemenJamWaktu = pilih('[data-jam-waktu]');
    const elemenJamStatus = pilih('[data-jam-status]');

    const keMenit = (teks) => {
        const nilai = parseFloat(String(teks || '').replace(/[^0-9.]/g, ''));

        if (Number.isNaN(nilai)) return null;

        return Math.floor(nilai) * 60;
    };

    const hitungStatusJam = () => {
        const daftarJam = Array.isArray(window.SITUS_LAYANAN) ? window.SITUS_LAYANAN : [];
        const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][new Date().getDay()];
        const baris = daftarJam.find((item) => Array.isArray(item) && String(item[0] || '').toLowerCase() === namaHari.toLowerCase()) || daftarJam[0];
        const bagian = String(baris?.[1] || '').split(' - ');
        const mulai = keMenit(bagian[0]);
        const akhir = keMenit(bagian[1]);

        if (mulai === null || akhir === null) {
            return 'belum-diketahui';
        }

        const waktuSekarang = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Jakarta' })
            .formatToParts(new Date())
            .filter((bagianWaktu) => bagianWaktu.type === 'hour' || bagianWaktu.type === 'minute')
            .map((bagianWaktu) => bagianWaktu.value)
            .join(':');
        const [jamSekarang, menitSekarang] = waktuSekarang.split(':');
        const menitTotal = Number(jamSekarang) * 60 + Number(menitSekarang);

        return menitTotal >= mulai && menitTotal < akhir ? 'buka' : 'tutup';
    };

    const perbaruiJamLayanan = () => {
        const elemenWaktu = pilih('[data-jam-waktu]');

        if (!elemenWaktu) return;

        try {
            const waktu = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', hourCycle: 'h23', timeZone: 'Asia/Jakarta' }).format(new Date());
            elemenWaktu.textContent = `${waktu} WIB`;
        } catch (_) {
            return;
        }

        const status = hitungStatusJam();
        const teksStatus = pilih('[data-jam-status]');

        if (!teksStatus) return;

        if (status === 'buka') {
            teksStatus.classList.remove('jam-status-tutup');
            teksStatus.classList.add('jam-status-buka');
            teksStatus.textContent = 'Buka sekarang';
        } else if (status === 'tutup') {
            teksStatus.classList.remove('jam-status-buka');
            teksStatus.classList.add('jam-status-tutup');
            teksStatus.textContent = 'Tutup sekarang';
        } else {
            teksStatus.classList.remove('jam-status-buka', 'jam-status-tutup');
            teksStatus.textContent = 'Jam layanan belum diisi';
        }
    };

    window.setInterval(perbaruiJamLayanan, 15000);
    perbaruiJamLayanan();

    /* Formulir pengajuan ---------------------------------------------------- */
    const pasangPratinjauBerkas = (isian, saatBerubah = () => {}) => {
        const kotak = isian.closest('[data-unggah-kotak]');
        const catatan = kotak && pilih('[data-file-terpilih]', kotak);
        if (!kotak || !catatan) return;

        const maksKb = Number(isian.dataset.maksKb || 20480);
        const maksLabel = maksKb >= 1024 ? `${Math.round(maksKb / 1024)} MB` : `${maksKb} KB`;

        let tombolHapus = pilih('.file-hapus', kotak);
        if (!tombolHapus) {
            tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'file-hapus';
            tombolHapus.textContent = 'Hapus pilihan';
            kotak.appendChild(tombolHapus);
        }

        const aturBerkas = () => {
            const file = isian.files && isian.files[0];
            if (!file) {
                catatan.textContent = 'Belum ada berkas baru dipilih';
                kotak.classList.remove('has-file');
                tombolHapus.hidden = true;
                isian.setCustomValidity('');
            } else if (file.size > maksKb * 1024) {
                catatan.textContent = `${file.name} — ukuran melebihi batas ${maksLabel}`;
                kotak.classList.add('has-file');
                tombolHapus.hidden = false;
                isian.setCustomValidity(`Pilih berkas berukuran maksimal ${maksLabel}.`);
            } else {
                const ukuran = file.size < 1024 * 1024
                    ? `${Math.max(1, Math.round(file.size / 1024))} KB`
                    : `${(file.size / (1024 * 1024)).toFixed(1).replace('.', ',')} MB`;
                catatan.textContent = `${file.name} · ${ukuran}`;
                kotak.classList.add('has-file');
                tombolHapus.hidden = false;
                isian.setCustomValidity('');
            }
            saatBerubah();
        };

        isian.addEventListener('change', aturBerkas);
        tombolHapus.addEventListener('click', () => {
            isian.value = '';
            isian.dispatchEvent(new Event('change', { bubbles: true }));
            isian.focus();
        });
        aturBerkas();
    };

    pilihSemua('form[data-kirim-sekali] [data-file-input]').forEach((isian) => pasangPratinjauBerkas(isian));

    pilihSemua('form[data-kirim-sekali]').forEach((form) => {
        form.addEventListener('submit', () => {
            const tombol = pilih('button[type="submit"]', form);
            if (!tombol || tombol.disabled) return;
            tombol.disabled = true;
            tombol.setAttribute('aria-busy', 'true');
            tombol.textContent = 'Menyimpan…';
        });
    });

    pilihSemua('[data-form-pengajuan]').forEach((form) => {
        const wajib = pilihSemua('[required]:not([type="hidden"])', form);
        const hitung = pilih('[data-progress-count]', form);
        const persen = pilih('[data-progress-percent]', form);
        const bar = pilih('[data-progress-bar]', form);
        const progress = pilih('.progres-form', form);

        const perbaruiKelengkapan = () => {
            if (!hitung) return;
            if (wajib.length === 0) {
                hitung.textContent = 'Tidak ada isian wajib tambahan';
                if (persen) persen.textContent = '100%';
                if (bar) bar.style.width = '100%';
                progress?.classList.add('lengkap');
                return;
            }
            const lengkap = wajib.filter((isian) => isian.validity.valid).length;
            const nilai = Math.round((lengkap / wajib.length) * 100);
            hitung.textContent = `${lengkap} dari ${wajib.length} isian wajib lengkap`;
            if (persen) persen.textContent = `${nilai}%`;
            if (bar) bar.style.width = `${nilai}%`;
            const jalur = progress?.querySelector('[role="progressbar"]');
            if (jalur) jalur.setAttribute('aria-valuenow', String(nilai));
            progress?.classList.toggle('lengkap', lengkap === wajib.length);
        };

        wajib.forEach((isian) => {
            isian.addEventListener('input', perbaruiKelengkapan);
            isian.addEventListener('change', perbaruiKelengkapan);
        });

        pilihSemua('[data-file-input]', form).forEach((isian) => pasangPratinjauBerkas(isian, perbaruiKelengkapan));

        pilihSemua('[data-pilih-dokumen]', form).forEach((pilihan) => {
            const berkas = document.getElementById(pilihan.dataset.fileTarget || '');
            if (!berkas) return;

            const aturWajib = () => {
                // Dokumen tersimpan yang dipilih menggantikan kewajiban unggah.
                // Pada perbaikan, dokumen lama tetap dipakai bila tidak ada pengganti.
                berkas.required = pilihan.dataset.wajib === '1'
                    && pilihan.value === ''
                    && pilihan.dataset.adaTersimpan !== '1';
            };

            pilihan.addEventListener('change', aturWajib);
            aturWajib();
        });

        form.addEventListener('submit', () => {
            const tombol = pilih('[data-tombol-kirim]', form);
            if (!tombol) return;
            tombol.disabled = true;
            tombol.classList.add('sedang-kirim');
            tombol.setAttribute('aria-busy', 'true');
            const teks = pilih('[data-teks-kirim]', tombol);
            if (teks) teks.textContent = 'Mengirim…';
        });

        perbaruiKelengkapan();
    });

    /* Sorot isian galat pertama -------------------------------------------- */
    const galatPertama = pilih('form [aria-invalid="true"]');
    if (galatPertama && document.activeElement === tubuh) {
        requestAnimationFrame(() => fokusTanpaGulir(galatPertama));
    }

    /* Salin ke papan klip --------------------------------------------------- */
    pilihSemua('[data-salin]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const nilai = tombol.getAttribute('data-salin') || '';
            const teksAwal = tombol.innerHTML;
            const berhasil = () => {
                tombol.innerHTML = '<span aria-hidden="true">✓</span> Tersalin';
                tombol.classList.add('sudah-disalin');
                window.setTimeout(() => {
                    tombol.innerHTML = teksAwal;
                    tombol.classList.remove('sudah-disalin');
                }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(nilai).then(berhasil).catch(() => { tombol.textContent = nilai; });
                return;
            }

            const sementara = document.createElement('textarea');
            sementara.value = nilai;
            sementara.setAttribute('readonly', '');
            sementara.style.position = 'fixed';
            sementara.style.opacity = '0';
            tubuh.appendChild(sementara);
            sementara.select();
            try {
                if (document.execCommand('copy')) berhasil(); else tombol.textContent = nilai;
            } catch (_) {
                tombol.textContent = nilai;
            }
            sementara.remove();
        });
    });

    /* Tampilkan / sembunyikan kata sandi ----------------------------------- */
    pilihSemua('[data-lihat-sandi]').forEach((tombol) => {
        const label = tombol.getAttribute('data-label-sandi') || 'kata sandi';
        const teks = tombol.querySelector('[data-teks-sandi]');

        const perbarui = (tampil) => {
            const keterangan = `${tampil ? 'Sembunyikan' : 'Tampilkan'} ${label}`;
            tombol.setAttribute('aria-pressed', String(tampil));
            tombol.setAttribute('aria-label', keterangan);
            tombol.setAttribute('title', keterangan);
            if (teks) teks.textContent = keterangan;
        };

        tombol.addEventListener('click', () => {
            const isian = document.getElementById(tombol.getAttribute('data-lihat-sandi'));
            if (!isian) return;
            const tampil = isian.type === 'password';
            isian.type = tampil ? 'text' : 'password';
            perbarui(tampil);
        });
    });

    /* Penghitung NIK -------------------------------------------------------- */
    const nik = pilih('[data-nik]');
    const hitungNik = pilih('[data-nik-hitung]');
    if (nik) {
        const perbaruiNik = () => {
            nik.value = nik.value.replace(/\D/g, '').slice(0, 16);
            if (hitungNik) hitungNik.textContent = `${nik.value.length} / 16 Digit`;
        };
        nik.addEventListener('input', perbaruiNik);
        perbaruiNik();
    }

    /* Kode OTP: hanya angka dan maksimal 6 digit --------------------------- */
    pilihSemua('[data-kode-otp]').forEach((isian) => {
        isian.addEventListener('input', () => {
            const bersih = isian.value.replace(/\D/g, '').slice(0, 6);
            if (isian.value !== bersih) isian.value = bersih;
        });
    });

    /* Kekuatan kata sandi --------------------------------------------------- */
    pilihSemua('[data-kekuatan-sandi]').forEach((wadah) => {
        const isian = pilih('input', wadah.parentElement) || pilih('input', wadah.closest('.bidang') || document);
        if (!isian) return;
        const label = pilih('[data-kekuatan-label]', wadah);
        const nilaiKekuatan = (nilai) => {
            let skor = 0;
            if (nilai.length >= 8) skor += 1;
            if (/[a-z]/.test(nilai) && /[A-Z]/.test(nilai)) skor += 1;
            if (/\d/.test(nilai)) skor += 1;
            if (/[^A-Za-z0-9]/.test(nilai)) skor += 1;
            return nilai.length === 0 ? 0 : Math.max(1, skor);
        };
        const perbarui = () => {
            const skor = nilaiKekuatan(isian.value);
            wadah.dataset.kekuatan = String(skor);
            if (label) label.textContent = ['Ketik kata sandi', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'][skor];
        };
        isian.addEventListener('input', perbarui);
        perbarui();
    });

    /* Tutup modal pendaftaran dengan Escape -------------------------------- */
    const modalAkun = pilih('[data-modal-akun]');
    if (modalAkun) {
        const tutup = () => modalAkun.remove();
        pilih('[data-tutup-modal]', modalAkun)?.addEventListener('click', tutup);
        modalAkun.addEventListener('click', (peristiwa) => {
            if (peristiwa.target === modalAkun) tutup();
        });
        document.addEventListener('keydown', (peristiwa) => {
            if (peristiwa.key === 'Escape') tutup();
        });
        fokusTanpaGulir(pilih('a, button', modalAkun));
    }

    /* Filter cepat daftar permohonan (di sisi klien) ------------------------ */
    const cariPermohonan = pilih('[data-cari-permohonan]');
    if (cariPermohonan) {
        const kartu = pilihSemua('[data-kartu-permohonan]');
        const kosong = pilih('[data-kosong-cari]');
        const jumlah = pilih('[data-jumlah-permohonan]');
        cariPermohonan.addEventListener('input', () => {
            const kata = cariPermohonan.value.trim().toLowerCase();
            let tampil = 0;
            kartu.forEach((item) => {
                const cocok = kata === '' || (item.dataset.kartuPermohonan || '').includes(kata);
                item.hidden = !cocok;
                if (cocok) tampil += 1;
            });
            if (jumlah) jumlah.textContent = `${tampil} pengajuan`;
            if (kosong) kosong.hidden = tampil !== 0 || kata === '';
        });
    }

    /* Tautan jangkar dengan offset header ---------------------------------- */
    document.addEventListener('click', (peristiwa) => {
        const tautan = peristiwa.target.closest('a[href^="#"]');
        if (!tautan) return;
        const id = tautan.getAttribute('href');
        if (!id || id === '#') return;
        const tujuan = document.querySelector(id);
        if (!tujuan) return;
        peristiwa.preventDefault();
        const tinggi = kepala?.offsetHeight || 0;
        const posisi = tujuan.getBoundingClientRect().top + window.scrollY - tinggi - 16;
        window.scrollTo({ top: posisi, behavior: gerakDikurangi.matches ? 'auto' : 'smooth' });
        history.pushState(null, '', id);
        tujuan.setAttribute('tabindex', '-1');
        fokusTanpaGulir(tujuan);
    });

    /* Konfirmasi tindakan yang tidak dapat dibatalkan ---------------------- */
    pilihSemua('form[data-konfirmasi]').forEach((form) => {
        form.addEventListener('submit', (peristiwa) => {
            const pesan = form.getAttribute('data-konfirmasi') || 'Lanjutkan tindakan ini?';
            if (!window.confirm(pesan)) {
                peristiwa.preventDefault();
            }
        });
    });

    /* Gulir mendatar bagan struktur ---------------------------------------- */
    pilihSemua('[data-bagan-gulir]').forEach((wadah) => {
        const bagian = wadah.closest('.bagian-struktur');
        const petunjuk = bagian?.querySelector('[data-bagan-petunjuk]');
        let sudahDipusatkan = false;
        let bingkai = 0;

        const bisaDigulir = () => wadah.scrollWidth > wadah.clientWidth + 4;

        const pusatkan = () => {
            if (!bisaDigulir()) return;
            wadah.scrollLeft = Math.max(0, (wadah.scrollWidth - wadah.clientWidth) / 2);
            sudahDipusatkan = true;
        };

        const perbaruiPetunjuk = () => {
            const mendatar = bisaDigulir();
            wadah.dataset.bisaGulir = String(mendatar);

            if (petunjuk) petunjuk.hidden = !mendatar;

            if (mendatar && !sudahDipusatkan) pusatkan();
            if (!mendatar) sudahDipusatkan = false;
        };

        const jadwalkan = () => {
            if (bingkai) return;
            bingkai = window.requestAnimationFrame(() => {
                bingkai = 0;
                perbaruiPetunjuk();
            });
        };

        wadah.addEventListener('keydown', (peristiwa) => {
            if (!bisaDigulir()) return;
            if (peristiwa.key !== 'ArrowLeft' && peristiwa.key !== 'ArrowRight') return;
            peristiwa.preventDefault();
            const langkah = Math.max(180, wadah.clientWidth * 0.55);
            wadah.scrollBy({
                left: peristiwa.key === 'ArrowRight' ? langkah : -langkah,
                behavior: gerakDikurangi.matches ? 'auto' : 'smooth',
            });
        });

        wadah.addEventListener('scroll', () => {
            if (bisaDigulir()) sudahDipusatkan = true;
        }, { passive: true });

        window.addEventListener('resize', jadwalkan, { passive: true });
        if ('ResizeObserver' in window) {
            new ResizeObserver(jadwalkan).observe(wadah);
        }

        requestAnimationFrame(() => {
            perbaruiPetunjuk();
            pusatkan();
        });
    });

    /* Detail bagan struktur pelayanan -------------------------------------- */
    const unitStruktur = pilihSemua('[data-unit-struktur]');
    if (unitStruktur.length > 0) {
        let unitTerbuka = null;
        let detailDipilih = false;
        let jedaTutup = null;

        const panelUnit = (unit) => unit.querySelector('[data-detail-panel]');
        const tombolUnit = (unit) => unit.querySelector('[data-detail-tombol]');
        const tombolTutupUnit = (unit) => unit.querySelector('[data-detail-tutup]');

        const bukaUnit = (unit, { pilih = false, fokus = false } = {}) => {
            if (!unit) return;
            if (unitTerbuka && unitTerbuka !== unit) tutupUnit(unitTerbuka);
            clearTimeout(jedaTutup);
            unitTerbuka = unit;
            detailDipilih = pilih;
            unit.dataset.detailTerbuka = 'true';
            const panel = panelUnit(unit);
            if (panel) {
                panel.hidden = false;
                panel.setAttribute('aria-hidden', 'false');
            }
            tombolUnit(unit)?.setAttribute('aria-expanded', 'true');
            if (fokus) {
                const kepala = document.querySelector('[data-kepala]');
                const batasAtas = (kepala?.offsetHeight ?? 0) + 16;
                const atasPanel = panel?.getBoundingClientRect().top ?? batasAtas;

                if (panel && atasPanel < batasAtas) {
                    window.scrollBy({
                        top: atasPanel - batasAtas,
                        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    });
                }

                fokusTanpaGulir(tombolTutupUnit(unit));
            }
        };

        const tutupUnit = (unit = unitTerbuka, { fokus = false } = {}) => {
            if (!unit) return;
            unit.dataset.detailTerbuka = 'false';
            if (fokus) fokusTanpaGulir(tombolUnit(unit));
            const panel = panelUnit(unit);
            if (panel) {
                panel.setAttribute('aria-hidden', 'true');
                panel.hidden = true;
            }
            tombolUnit(unit)?.setAttribute('aria-expanded', 'false');
            if (unitTerbuka === unit) {
                unitTerbuka = null;
                detailDipilih = false;
            }
        };

        unitStruktur.forEach((unit) => {
            const tombol = tombolUnit(unit);
            const penutup = tombolTutupUnit(unit);

            tombol?.addEventListener('click', () => {
                const terbukaTetap = unitTerbuka === unit
                    && detailDipilih
                    && unit.dataset.detailTerbuka === 'true';

                if (terbukaTetap) {
                    tutupUnit(unit, { fokus: true });
                } else {
                    bukaUnit(unit, { pilih: true, fokus: true });
                }
            });

            penutup?.addEventListener('click', () => tutupUnit(unit, { fokus: true }));

            unit.addEventListener('pointerenter', (peristiwa) => {
                if (peristiwa.pointerType !== 'mouse') return;
                if (unit.dataset.detailTerbuka !== 'true') bukaUnit(unit);
            });

            unit.addEventListener('pointerleave', (peristiwa) => {
                if (peristiwa.pointerType !== 'mouse' || detailDipilih) return;
                jedaTutup = setTimeout(() => {
                    if (unitTerbuka !== unit || unit.matches(':hover')) return;
                    if (!unit.contains(document.activeElement)) tutupUnit(unit);
                }, 160);
            });

            unit.addEventListener('focusout', () => {
                setTimeout(() => {
                    if (unitTerbuka !== unit || unit.contains(document.activeElement)) return;
                    tutupUnit(unit);
                }, 0);
            });
        });

        document.addEventListener('click', (peristiwa) => {
            if (unitTerbuka && detailDipilih && !unitTerbuka.contains(peristiwa.target)) tutupUnit(unitTerbuka);
        });

        document.addEventListener('keydown', (peristiwa) => {
            if (peristiwa.key !== 'Escape' || !unitTerbuka) return;
            const unit = unitTerbuka;
            const fokusDiDalam = unit.contains(document.activeElement);
            tutupUnit(unit, { fokus: fokusDiDalam });
        });
    }

    /* Foto berita potret --------------------------------------------------- */
    pilihSemua('.kartu-berita-media img, .berita-sorotan-media img').forEach((gambar) => {
        const tandai = () => {
            if (gambar.naturalHeight <= gambar.naturalWidth) return;
            const media = gambar.parentElement;
            media.style.setProperty('--gambar-latar', `url("${CSS.escape(gambar.currentSrc || gambar.src)}")`);
            media.classList.add('gambar-potret');
        };

        if (gambar.complete) tandai();
        else gambar.addEventListener('load', tandai, { once: true });
    });

    /* Jeda info berjalan ---------------------------------------------------- */
    const pitaBerjalan = pilih('[data-pita-berjalan]');
    const tombolJeda = pilih('[data-pita-jeda]');
    tombolJeda?.addEventListener('click', () => {
        tombolJeda.setAttribute('aria-pressed', String(pitaBerjalan.classList.toggle('dijeda')));
    });

    /* Tutup laci saat layar membesar --------------------------------------- */
    const tanganiLebar = (peristiwa) => {
        if (peristiwa.matches && laci?.classList.contains('terbuka')) aturMenu(false);
    };
    if (typeof layarLebar.addEventListener === 'function') layarLebar.addEventListener('change', tanganiLebar);
})();
