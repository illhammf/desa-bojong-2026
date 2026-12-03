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
})();
