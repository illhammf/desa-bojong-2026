// Peningkatan bertahap: seluruh halaman tetap berfungsi tanpa berkas ini.
(function () {
    document.querySelectorAll('[data-lihat-sandi]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var isian = document.getElementById(tombol.getAttribute('data-lihat-sandi'));
            if (isian === null) { return; }
            var tampil = isian.type === 'password';
            isian.type = tampil ? 'text' : 'password';
            tombol.textContent = tampil ? 'Sembunyikan' : 'Lihat';
        });
    });

    var nik = document.querySelector('[data-nik]');
    var hitung = document.querySelector('[data-nik-hitung]');
    if (nik) {
        var perbarui = function () {
            nik.value = nik.value.replace(/\D/g, '').slice(0, 16);
            if (hitung) { hitung.textContent = nik.value.length + ' / 16 Digit'; }
        };
        nik.addEventListener('input', perbarui);
        perbarui();
    }

    var hamburger = document.querySelector('.tombol-hamburger');
    var navMobile = document.getElementById('nav-mobile');
    if (hamburger && navMobile) {
        hamburger.addEventListener('click', function () {
            var terbuka = hamburger.getAttribute('aria-expanded') !== 'true';
            hamburger.setAttribute('aria-expanded', String(terbuka));
            hamburger.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
            navMobile.classList.toggle('tersembunyi', !terbuka);
            navMobile.classList.toggle('terbuka', terbuka);
            navMobile.inert = !terbuka;
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && hamburger.getAttribute('aria-expanded') === 'true') {
                hamburger.click();
                hamburger.focus();
            }
        });
        navMobile.addEventListener('click', (event) => {
            if (event.target.closest('a')) hamburger.click();
        });
        document.addEventListener('click', (event) => {
            if (hamburger.getAttribute('aria-expanded') === 'true' && !event.target.closest('.header-utama')) hamburger.click();
        });
    }

    var tema = document.documentElement.dataset.tema === 'gelap' ? 'gelap' : 'terang';
    var tombolTema = document.querySelectorAll('[data-tema-toggle]');
    var terapkanTema = function (pilihan) {
        tema = pilihan === 'gelap' ? 'gelap' : 'terang';
        document.documentElement.dataset.tema = tema;
        tombolTema.forEach(function (tombol) {
            var gelap = tema === 'gelap';
            tombol.setAttribute('aria-pressed', String(gelap));
            tombol.setAttribute('aria-label', gelap ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            var ikon = tombol.querySelector('.tema-ikon');
            var label = tombol.querySelector('[data-tema-label]');
            if (ikon) { ikon.textContent = gelap ? '☀' : '☾'; }
            if (label) { label.textContent = gelap ? 'Terang' : (tombol.classList.contains('tema-seluler') ? 'Mode gelap' : 'Gelap'); }
        });
    };
    tombolTema.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var berikutnya = tema === 'gelap' ? 'terang' : 'gelap';
            terapkanTema(berikutnya);
            try { localStorage.setItem('tema-publik', berikutnya); } catch (e) { /* mode aktif tetap berlaku sampai halaman ditutup */ }
        });
    });
    terapkanTema(tema);

    document.querySelectorAll('[data-form-pengajuan]').forEach(function (form) {
        var wajib = Array.prototype.slice.call(form.querySelectorAll('[required]:not([type="hidden"])'));
        var hitung = form.querySelector('[data-progress-count]');
        var persen = form.querySelector('[data-progress-percent]');
        var bar = form.querySelector('[data-progress-bar]');
        var progress = form.querySelector('.progres-isian');

        var perbaruiKelengkapan = function () {
            if (!hitung) { return; }
            if (wajib.length === 0) {
                hitung.textContent = 'Tidak ada isian wajib tambahan';
                if (persen) { persen.textContent = '100%'; }
                if (bar) { bar.style.width = '100%'; }
                if (progress) { progress.classList.add('lengkap'); }
                return;
            }
            var lengkap = wajib.filter(function (isian) { return isian.validity.valid; }).length;
            var nilai = Math.round((lengkap / wajib.length) * 100);
            hitung.textContent = lengkap + ' dari ' + wajib.length + ' isian wajib lengkap';
            if (persen) { persen.textContent = nilai + '%'; }
            if (bar) { bar.style.width = nilai + '%'; }
            var jalur = progress && progress.querySelector('[role="progressbar"]');
            if (jalur) { jalur.setAttribute('aria-valuenow', String(nilai)); }
            if (progress) { progress.classList.toggle('lengkap', lengkap === wajib.length); }
        };

        wajib.forEach(function (isian) {
            isian.addEventListener('input', perbaruiKelengkapan);
            isian.addEventListener('change', perbaruiKelengkapan);
        });

        form.querySelectorAll('[data-file-input]').forEach(function (isian) {
            var kotak = isian.closest('[data-unggah-kotak]');
            var catatan = kotak && kotak.querySelector('[data-file-terpilih]');
            if (!kotak || !catatan) { return; }

            var tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'file-hapus';
            tombolHapus.textContent = 'Hapus pilihan';
            tombolHapus.hidden = true;
            kotak.appendChild(tombolHapus);

            isian.addEventListener('change', function () {
                var file = isian.files && isian.files[0];
                if (!file) {
                    catatan.textContent = 'Belum ada berkas baru dipilih';
                    kotak.classList.remove('has-file');
                    tombolHapus.hidden = true;
                    isian.setCustomValidity('');
                } else if (file.size > 5 * 1024 * 1024) {
                    catatan.textContent = file.name + ' — ukuran melebihi batas 5 MB';
                    kotak.classList.add('has-file');
                    tombolHapus.hidden = false;
                    isian.setCustomValidity('Pilih berkas berukuran maksimal 5 MB.');
                } else {
                    var ukuran = file.size < 1024 * 1024 ? Math.max(1, Math.round(file.size / 1024)) + ' KB' : (file.size / (1024 * 1024)).toFixed(1).replace('.', ',') + ' MB';
                    catatan.textContent = file.name + ' · ' + ukuran;
                    kotak.classList.add('has-file');
                    tombolHapus.hidden = false;
                    isian.setCustomValidity('');
                }
                perbaruiKelengkapan();
            });

            tombolHapus.addEventListener('click', function () {
                isian.value = '';
                isian.dispatchEvent(new Event('change', { bubbles: true }));
                isian.focus();
            });
        });

        form.addEventListener('submit', function () {
            var tombol = form.querySelector('[data-tombol-kirim]');
            if (tombol) {
                tombol.disabled = true;
                tombol.classList.add('sedang-kirim');
                tombol.setAttribute('aria-busy', 'true');
                var teks = tombol.querySelector('[data-teks-kirim]');
                if (teks) { teks.textContent = 'Mengirim permohonan…'; }
            }
        });

        perbaruiKelengkapan();
    });

    document.querySelectorAll('[data-salin]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var nilai = tombol.getAttribute('data-salin');
            var awal = tombol.textContent;
            var berhasil = function () {
                tombol.textContent = 'Tersalin ✓';
                tombol.classList.add('sudah-disalin');
                window.setTimeout(function () { tombol.textContent = awal; tombol.classList.remove('sudah-disalin'); }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(nilai).then(berhasil).catch(function () { tombol.textContent = nilai; });
            } else {
                var sementara = document.createElement('textarea');
                sementara.value = nilai;
                sementara.setAttribute('readonly', '');
                sementara.style.position = 'fixed';
                sementara.style.opacity = '0';
                document.body.appendChild(sementara);
                sementara.select();
                try { if (document.execCommand('copy')) { berhasil(); } else { tombol.textContent = nilai; } } catch (e) { tombol.textContent = nilai; }
                sementara.remove();
            }
        });
    });

    const preferensiGerak = window.matchMedia('(prefers-reduced-motion: reduce)');
    if ('IntersectionObserver' in window && !preferensiGerak.matches) {
        document.body.classList.add('js-gerak');
        const observer = new IntersectionObserver((items, pengamat) => {
            items.forEach((item) => {
                if (item.isIntersecting) {
                    item.target.classList.add('terlihat');
                    pengamat.unobserve(item.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -28px 0px' });
        const elemenAnimasi = document.querySelectorAll('.permohonan-ringkas, .form-bagian, .panel-rincian, .panel-riwayat, .section-kepala, .akses-cepat-item, .kartu-layanan, .profil-ringkas, .alur-publik > li, .profil-langkah > li, .info-jam-copy, .jam-grid > div, .profil-hero-copy, .profil-hero-gambar, .kontak-desa');
        elemenAnimasi.forEach((elemen, indeks) => {
            elemen.classList.add('masuk-gerak');
            elemen.style.setProperty('--jeda-animasi', `${(indeks % 5) * 70}ms`);
            observer.observe(elemen);
        });
    }

    const pointerPresisi = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (pointerPresisi) {
        document.querySelectorAll('.kartu-layanan, .akses-cepat-item').forEach((kartu) => {
            kartu.addEventListener('pointermove', (event) => {
                const batas = kartu.getBoundingClientRect();
                kartu.style.setProperty('--pos-x', `${event.clientX - batas.left}px`);
                kartu.style.setProperty('--pos-y', `${event.clientY - batas.top}px`);
            });
            kartu.addEventListener('pointerleave', () => {
                kartu.style.removeProperty('--pos-x');
                kartu.style.removeProperty('--pos-y');
            });
        });
    }

    const garisGulir = document.querySelector('[data-progres-gulir]');
    const tombolAtas = document.querySelector('[data-kembali-atas]');
    let permintaanFrame = 0;
    const perbaruiGulir = () => {
        if (permintaanFrame) return;
        permintaanFrame = window.requestAnimationFrame(() => {
            const jarakMaksimal = document.documentElement.scrollHeight - window.innerHeight;
            const progres = jarakMaksimal > 0 ? window.scrollY / jarakMaksimal : 0;
            if (garisGulir) garisGulir.style.transform = `scaleX(${Math.min(1, Math.max(0, progres))})`;

            if (tombolAtas) tombolAtas.hidden = window.scrollY < 520;
            permintaanFrame = 0;
        });
    };
    window.addEventListener('scroll', perbaruiGulir, { passive: true });
    window.addEventListener('resize', perbaruiGulir, { passive: true });
    perbaruiGulir();

    document.querySelector('[data-kembali-atas]')?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: preferensiGerak.matches ? 'auto' : 'smooth' });
    });

    var galatPertama = document.querySelector('.formulir-permohonan [aria-invalid="true"]');
    if (galatPertama && document.activeElement === document.body) {
        window.requestAnimationFrame(function () { galatPertama.focus({ preventScroll: true }); });
    }
})();
