/* SIM Dishub — fallback ringan untuk gambar rusak/kosong (publik & admin). */
(function () {
    'use strict';

    var body = document.body;
    var placeholder = body ? (body.getAttribute('data-img-placeholder') || '') : '';
    if (!placeholder) return;

    function applyFallback(img) {
        if (!img || img.tagName !== 'IMG' || img.getAttribute('data-fallback-applied') === '1') return;
        img.setAttribute('data-fallback-applied', '1');
        img.classList.add('img-fallback');
        img.src = placeholder;
    }

    document.addEventListener('error', function (event) {
        var target = event.target;
        if (!target || target.tagName !== 'IMG') return;
        // Gambar dengan onerror inline (mis. menyembunyikan preview) dibiarkan memakai handler sendiri.
        if (target.hasAttribute('onerror')) return;
        applyFallback(target);
    }, true);

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('img').forEach(function (img) {
            if (img.hasAttribute('onerror')) return;
            if (img.getAttribute('src') && img.complete && img.naturalWidth === 0) {
                applyFallback(img);
            }
        });
    });
})();
