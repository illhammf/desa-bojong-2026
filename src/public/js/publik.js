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
    }
})();
