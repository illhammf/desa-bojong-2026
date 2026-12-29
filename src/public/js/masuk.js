/* Menghidupkan surat di halaman login warga dan petugas (resources/views/components/surat-masuk.blade.php). */
(() => {
    'use strict';

    let lepasCap = () => {};

    const mulai = () => {
        const surat = document.querySelector('[data-surat]:not([data-siap])');
        const email = surat && document.getElementById(surat.dataset.email);
        const sandi = surat && document.getElementById(surat.dataset.sandi);
        const form = email?.form;
        if (!form || !sandi) return;
        surat.dataset.siap = '';

        const isi = surat.querySelector('[data-surat-isi]');
        const tombol = form.querySelector('[data-tombol-masuk]');
        const teksTombol = tombol?.querySelector('[data-teks-masuk]');
        const teksAwal = teksTombol?.textContent;

        const selaraskan = () => {
            isi.textContent = email.value.trim();
            surat.classList.toggle('terisi', isi.textContent !== '');
            surat.style.setProperty('--ttd', Math.min(1, sandi.value.length / 8));
        };

        const tandaiLangkah = () => {
            if (document.activeElement === email) surat.dataset.langkah = 'email';
            else if (document.activeElement === sandi) surat.dataset.langkah = 'sandi';
        };

        const aturSibuk = (sibuk) => {
            surat.classList.toggle('dicap', sibuk);
            if (!tombol) return;
            tombol.classList.toggle('sedang-masuk', sibuk);
            tombol.disabled = sibuk;
            teksTombol.textContent = sibuk ? 'Memeriksa akun…' : teksAwal;
        };

        lepasCap = () => {
            aturSibuk(false);
            selaraskan();
        };

        form.addEventListener('input', selaraskan);
        form.addEventListener('change', selaraskan);
        form.addEventListener('focusin', tandaiLangkah);
        form.addEventListener('submit', () => {
            selaraskan();
            if (email.value.trim() && sandi.value) aturSibuk(true);
        });

        selaraskan();
        tandaiLangkah();
    };

    /* Login petugas diproses Livewire tanpa memuat ulang halaman: angkat stempel bila masuk gagal. */
    const pantauLivewire = () => window.Livewire.hook('commit', ({ succeed, fail }) => {
        succeed(({ effects }) => {
            if (!effects?.redirect) setTimeout(() => lepasCap(), 450);
        });
        fail(() => lepasCap());
    });

    mulai();
    document.addEventListener('livewire:navigated', mulai);
    if (window.Livewire) pantauLivewire();
    else document.addEventListener('livewire:init', pantauLivewire, { once: true });

    // Kembali lewat tombol Back menampilkan halaman tersimpan, termasuk stempel dan tombol yang masih sibuk.
    window.addEventListener('pageshow', (peristiwa) => {
        if (peristiwa.persisted) lepasCap();
    });
})();
