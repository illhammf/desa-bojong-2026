/* Halaman daftar akun: formulir dibagi tiga tahap dan kartu akun terisi sambil diketik.
   Aturan di sini hanya untuk memberi tahu lebih awal; penentunya tetap RegistrasiService di server. */
(() => {
    'use strict';

    const form = document.querySelector('[data-form-daftar]');
    if (!form) return;

    const tahap = Array.from(form.querySelectorAll('[data-tahap]'));
    const penanda = form.querySelector('[data-penanda-tahap]');
    const tombolPenanda = Array.from(form.querySelectorAll('[data-ke-tahap]'));
    const kembali = form.querySelector('[data-tahap-kembali]');
    const lanjut = form.querySelector('[data-tahap-lanjut]');
    const kirim = form.querySelector('[data-tombol-daftar]');
    const teksKirim = form.querySelector('[data-teks-daftar]');
    const teksAwal = teksKirim.textContent;
    const kartu = document.querySelector('[data-kartu-akun]');
    const adaPapanKetik = window.matchMedia('(hover: hover) and (pointer: fine)');
    const isian = (nama) => form.elements.namedItem(nama);

    /* Aturan isian ---------------------------------------------------------- */
    const aturan = {
        nama: (v) => (v.trim() === '' ? 'Nama lengkap wajib diisi.' : v.trim().length < 2 ? 'Nama lengkap minimal 2 karakter.' : ''),
        nik: (v) => (v === '' ? 'NIK wajib diisi.' : /^\d{16}$/.test(v) ? '' : `NIK harus 16 angka, baru terisi ${v.length}.`),
        alamat: (v) => (v.trim() === '' ? 'Alamat wajib diisi.' : v.trim().length < 5 ? 'Alamat minimal 5 karakter.' : v.trim().length > 500 ? 'Alamat maksimal 500 karakter.' : ''),
        no_hp: (v) => {
            const nomor = v.replace(/[\s-]+/g, '');
            if (nomor === '') return 'Nomor WhatsApp wajib diisi.';
            return /^(\+62|62|0)8[0-9]{7,11}$/.test(nomor) ? '' : 'Nomor WhatsApp tidak valid. Contoh yang benar: 081234567890.';
        },
        email: (v) => (v.trim() === '' ? 'Email wajib diisi.' : /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Format email tidak valid. Contoh: nama@email.com.'),
        password: (v) => (v === '' ? 'Kata sandi wajib diisi.' : v.length < 8 ? 'Kata sandi minimal 8 karakter.' : v.length > 72 ? 'Kata sandi maksimal 72 karakter.' : ''),
        password_confirmation: (v) => (v === '' ? 'Ketik ulang kata sandi Anda.' : v === isian('password').value ? '' : 'Kata sandi yang diketik ulang belum sama.'),
        pernyataan: (_, el) => (el.checked ? '' : 'Pernyataan kebenaran data harus disetujui.'),
    };

    const periksa = (el) => {
        const pesan = aturan[el.name]?.(el.value, el) ?? '';
        const wadah = el.closest('.bidang');
        wadah.querySelectorAll('.galat').forEach((g) => g.remove());
        el.setAttribute('aria-invalid', String(pesan !== ''));

        const idGalat = `galat-${el.name}`;
        const keterangan = (el.getAttribute('aria-describedby') || '').split(' ').filter((id) => id && id !== idGalat);
        if (pesan) {
            const galat = document.createElement('p');
            galat.className = 'galat';
            galat.id = idGalat;
            galat.textContent = pesan;
            wadah.append(galat);
            keterangan.push(idGalat);
        }
        if (keterangan.length) el.setAttribute('aria-describedby', keterangan.join(' '));
        else el.removeAttribute('aria-describedby');
        return pesan === '';
    };

    const isianTahap = (i) => Array.from(tahap[i].querySelectorAll('input, textarea')).filter((el) => aturan[el.name]);
    const lengkap = (i) => isianTahap(i).every((el) => aturan[el.name](el.value, el) === '');

    const periksaTahap = (i) => {
        const salah = isianTahap(i).filter((el) => !periksa(el));
        if (salah.length === 0) return true;
        salah[0].focus();
        return false;
    };

    /* Tahap ----------------------------------------------------------------- */
    let kini = 0;

    const tampilkan = (tujuan, pindahFokus = true) => {
        const maju = tujuan > kini;
        kini = tujuan;
        const akhir = kini === tahap.length - 1;

        tahap.forEach((el, i) => el.classList.toggle('tampil', i === kini));
        form.classList.toggle('belum-akhir', !akhir);
        lanjut.hidden = akhir;
        kembali.hidden = kini === 0;
        segarkanPenanda();

        if (!pindahFokus) return;
        if (maju) ayunkan();

        // Di HP fokus ke judul tahap saja, agar papan ketik tidak langsung menutupi isian.
        const judul = tahap[kini].querySelector('legend');
        const pertama = tahap[kini].querySelector('input:not([readonly]), textarea');
        (adaPapanKetik.matches && pertama ? pertama : judul).focus({ preventScroll: true });
        const atas = penanda.getBoundingClientRect().top;
        if (atas < 90 || atas > window.innerHeight * .6) {
            penanda.scrollIntoView({ block: 'start' });
        }
    };

    const segarkanPenanda = () => {
        const beres = tahap.map((_, i) => lengkap(i));
        tombolPenanda.forEach((tombol, i) => {
            const terbuka = i <= kini || beres.slice(0, i).every(Boolean);
            tombol.disabled = !terbuka;
            tombol.parentElement.classList.toggle('selesai', beres[i]);
            if (i === kini) tombol.setAttribute('aria-current', 'step');
            else tombol.removeAttribute('aria-current');
        });
        kartu?.querySelectorAll('[data-kartu-tahap]').forEach((el, i) => el.classList.toggle('selesai', beres[i]));
    };

    const cobaLanjut = () => {
        if (periksaTahap(kini)) tampilkan(kini + 1);
    };

    /* Kartu ----------------------------------------------------------------- */
    const ayunkan = () => {
        if (!kartu) return;
        kartu.classList.remove('mengayun');
        void kartu.offsetWidth;
        kartu.classList.add('mengayun');
    };

    const tulisKartu = (pemilih, nilai) => {
        const el = kartu.querySelector(pemilih);
        el.textContent = nilai || el.dataset.kosong;
        el.classList.toggle('kartu-kosong', !nilai);
    };

    const segarkanKartu = () => {
        if (!kartu) return;
        const nama = isian('nama').value.trim().replace(/\s+/g, ' ');
        const kata = nama.split(' ').filter(Boolean);
        kartu.querySelector('[data-kartu-inisial]').textContent = (kata.length > 1 ? kata[0][0] + kata[kata.length - 1][0] : (kata[0] || '').slice(0, 1)).toUpperCase();
        tulisKartu('[data-kartu-nama]', nama);
        tulisKartu('[data-kartu-alamat]', isian('alamat').value.trim().replace(/\s+/g, ' '));
        kartu.querySelectorAll('[data-kartu-nik] i').forEach((kotak, i) => { kotak.textContent = isian('nik').value[i] || ''; });
    };

    /* Peristiwa ------------------------------------------------------------- */
    form.addEventListener('input', ({ target }) => {
        segarkanKartu();
        if (target.getAttribute('aria-invalid') === 'true') periksa(target);
        if (target.name === 'password' && isian('password_confirmation').getAttribute('aria-invalid') === 'true') periksa(isian('password_confirmation'));
        segarkanPenanda();
    });

    lanjut.addEventListener('click', cobaLanjut);
    kembali.addEventListener('click', () => tampilkan(kini - 1));
    tombolPenanda.forEach((tombol, i) => tombol.addEventListener('click', () => {
        if (i === kini || (i > kini && !periksaTahap(kini))) return;
        tampilkan(i);
    }));

    const aturSibuk = (sibuk) => {
        kartu?.classList.toggle('dicap', sibuk);
        kirim.classList.toggle('sedang-kirim', sibuk);
        kirim.disabled = sibuk;
        teksKirim.textContent = sibuk ? 'Mengirim…' : teksAwal;
    };

    // Tombol Enter memicu "submit" di tahap mana pun, jadi pindah tahap juga diurus di sini.
    form.addEventListener('submit', (peristiwa) => {
        if (kini < tahap.length - 1) {
            peristiwa.preventDefault();
            cobaLanjut();
            return;
        }

        const bermasalah = tahap.findIndex((_, i) => !lengkap(i));
        if (bermasalah !== -1) {
            peristiwa.preventDefault();
            if (bermasalah !== kini) tampilkan(bermasalah);
            periksaTahap(bermasalah);
            return;
        }
        aturSibuk(true);
    });

    window.addEventListener('pageshow', (peristiwa) => {
        if (peristiwa.persisted) aturSibuk(false);
    });

    const salahDariServer = tahap.findIndex((el) => el.querySelector('[aria-invalid="true"]'));
    if (salahDariServer !== -1) form.closest('.auth-grid').classList.add('daftar-langsung');

    form.classList.add('berlangkah');
    penanda.hidden = false;
    segarkanKartu();
    tampilkan(Math.max(0, salahDariServer), false);
    if (salahDariServer !== -1) tahap[salahDariServer].querySelector('[aria-invalid="true"]').focus({ preventScroll: true });
})();
