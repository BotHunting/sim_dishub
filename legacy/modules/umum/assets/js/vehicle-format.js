/**
 * SIM Dishub — Auto-format input identitas kendaraan.
 * Nomor kendaraan / plat / nomor uji / rangka / mesin selalu
 * HURUF KAPITAL dan TANPA SPASI (mis. "l 1401 zf" -> "L1401ZF").
 * Berjalan di input, paste, dan blur untuk semua field yang cocok.
 */
(function () {
    'use strict';

    var SELECTOR = [
        'input[name="nomor_kendaraan"]',
        'input[name="no_kendaraan"]',
        'input[name="nopol"]',
        'input[name="plat"]',
        'input[name="plat_nomor"]',
        'input[name="no_polisi"]',
        'input[name="nomor_polisi"]',
        'input[name="nomor_uji"]',
        'input[name="no_uji"]',
        'input[name="nomor_rangka"]',
        'input[name="no_rangka"]',
        'input[name="nomor_mesin"]',
        'input[name="no_mesin"]',
        'input.input-kendaraan'
    ].join(',');

    // Field yang hanya di-uppercase TANPA menghapus spasi (trayek, tujuan, dll.)
    var SELECTOR_UC = [
        'input[name="trayek"]',
        'input[name="tujuan"]',
        'input[name="tujuan_terminal"]',
        'input[name="asal_terminal"]',
        'input[name="lokasi"]'
    ].join(',');

    function bersihkan(el) {
        var v = el.value.toUpperCase().replace(/\s+/g, '');
        if (el.value !== v) el.value = v;
    }

    function bersihkan_uc(el) {
        var v = el.value.toUpperCase().replace(/\s{2,}/g, ' ').trim();
        if (el.value !== v) el.value = v;
    }

    function pasang(el, fn) {
        el.addEventListener('input', function () { fn(el); });
        el.addEventListener('paste', function () {
            // format setelah paste selesai
            setTimeout(function () { fn(el); }, 0);
        });
        el.addEventListener('blur', function () { fn(el); });
        // rapikan nilai awal (mis. dari old input / DB)
        fn(el);
    }

    function init() {
        document.querySelectorAll(SELECTOR).forEach(function (el) { pasang(el, bersihkan); });
        document.querySelectorAll(SELECTOR_UC).forEach(function (el) { pasang(el, bersihkan_uc); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
