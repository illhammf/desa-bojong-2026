/* Beranda: jalan berkelok di belakang langkah pengajuan, dengan sepucuk surat yang berjalan mengikuti gulir. */
(() => {
    'use strict';

    const jalur = document.querySelector('[data-alur]');
    if (!jalur) return;

    const langkah = Array.from(jalur.querySelectorAll('[data-alur-langkah]'));
    const titik = Array.from(jalur.querySelectorAll('[data-alur-titik]'));
    if (langkah.length === 0 || langkah.length !== titik.length) return;

    const SVG = 'http://www.w3.org/2000/svg';
    const gerakDikurangi = window.matchMedia('(prefers-reduced-motion: reduce)');
    const mendatar = window.matchMedia('(min-width: 900px)');
    const buat = (nama, atribut, induk) => {
        const el = document.createElementNS(SVG, nama);
        Object.entries(atribut).forEach(([k, v]) => el.setAttribute(k, v));
        induk.append(el);
        return el;
    };

    const svg = document.createElementNS(SVG, 'svg');
    svg.setAttribute('class', 'alur-jalan');
    svg.setAttribute('aria-hidden', 'true');
    jalur.prepend(svg);

    const badan = buat('path', { class: 'jalan-badan' }, svg);
    const tengah = buat('path', { class: 'jalan-tengah' }, svg);
    const dilalui = buat('path', { class: 'jalan-dilalui' }, svg);
    const pembawa = buat('g', { class: 'jalan-pembawa' }, svg);
    buat('circle', { r: 21 }, pembawa);
    buat('rect', { x: -14, y: -10, width: 28, height: 20, rx: 3 }, pembawa);
    buat('path', { d: 'm-13-8 13 9.5L13-8' }, pembawa);

    let panjang = 0;
    let jarakLangkah = [];
    let kini = 0;
    let sasaran = 0;
    let bingkai = 0;

    // Tiap ruas dihitung sendiri supaya jarak tempuh sampai ke setiap langkah diketahui.
    const gambar = () => {
        const kotak = jalur.getBoundingClientRect();
        const pusat = titik.map((el) => {
            const k = el.getBoundingClientRect();
            return { x: k.left - kotak.left + (k.width / 2), y: k.top - kotak.top + (k.height / 2) };
        });

        const ruas = pusat.slice(1).map((ke, i) => {
            const dari = pusat[i];
            if (mendatar.matches) {
                const lengkung = (ke.x - dari.x) * .5;
                const ayun = i % 2 === 0 ? 54 : -54;
                return `C${dari.x + lengkung} ${dari.y + ayun} ${ke.x - lengkung} ${ke.y + ayun} ${ke.x} ${ke.y}`;
            }
            const lengkung = (ke.y - dari.y) * .62;
            return `C${dari.x} ${dari.y + lengkung} ${ke.x} ${ke.y - lengkung} ${ke.x} ${ke.y}`;
        });

        const mulai = `M${pusat[0].x} ${pusat[0].y}`;
        let sementara = mulai;
        jarakLangkah = [0];
        ruas.forEach((bagian) => {
            sementara += bagian;
            tengah.setAttribute('d', sementara);
            jarakLangkah.push(tengah.getTotalLength());
        });

        [badan, tengah, dilalui].forEach((el) => el.setAttribute('d', sementara));
        panjang = ruas.length ? tengah.getTotalLength() : 0;
        dilalui.style.strokeDasharray = `${panjang} ${panjang + 1}`;
    };

    const letakkan = () => {
        dilalui.style.strokeDashoffset = String(panjang * (1 - kini));
        dilalui.style.visibility = kini > 0 ? 'visible' : 'hidden';
        const lokasi = panjang ? dilalui.getPointAtLength(panjang * kini) : null;
        pembawa.style.visibility = lokasi && kini > 0 && kini < 1 ? 'visible' : 'hidden';
        if (lokasi) {
            const depan = dilalui.getPointAtLength(Math.min(panjang, (panjang * kini) + 4));
            const miring = Math.max(-16, Math.min(16, (depan.y - lokasi.y) * (depan.x < lokasi.x ? -4 : 4)));
            pembawa.setAttribute('transform', `translate(${lokasi.x} ${lokasi.y}) rotate(${miring})`);
        }

        langkah.forEach((el, i) => {
            const sampai = (panjang * kini) >= jarakLangkah[i] - 46 && (kini > 0 || sasaran > 0);
            if (!sampai) return;
            el.classList.remove('belum-sampai');
            el.classList.add('sampai');
        });
    };

    const hitungSasaran = () => {
        const kotak = jalur.getBoundingClientRect();
        const tinggi = window.innerHeight;
        const mulai = mendatar.matches ? tinggi * .82 : tinggi * .7;
        const selesai = mendatar.matches ? tinggi * .3 : (tinggi * .62) - kotak.height;
        return Math.max(0, Math.min(1, (mulai - kotak.top) / (mulai - selesai)));
    };

    const melangkah = () => {
        bingkai = 0;
        const beda = sasaran - kini;
        kini = Math.abs(beda) < .0008 ? sasaran : kini + (beda * .11);
        letakkan();
        if (kini !== sasaran) bingkai = requestAnimationFrame(melangkah);
    };

    // Surat hanya maju: menggulir balik ke atas tidak membatalkan langkah yang sudah dilewati.
    const perbarui = () => {
        sasaran = Math.max(sasaran, hitungSasaran());
        if (!bingkai && kini !== sasaran) bingkai = requestAnimationFrame(melangkah);
    };

    const susunUlang = () => {
        gambar();
        if (gerakDikurangi.matches) { kini = 1; sasaran = 1; }
        letakkan();
    };

    if (!gerakDikurangi.matches) langkah.forEach((el) => el.classList.add('belum-sampai'));
    susunUlang();
    perbarui();

    window.addEventListener('scroll', perbarui, { passive: true });
    if ('ResizeObserver' in window) new ResizeObserver(() => { susunUlang(); perbarui(); }).observe(jalur);
    else window.addEventListener('resize', susunUlang);
})();
