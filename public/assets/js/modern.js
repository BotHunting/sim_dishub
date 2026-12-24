/* SIM Dishub — modern.js
   Interaksi ringan tema publik modern: navbar frosted saat scroll. */
(function () {
    'use strict';

    var header = document.querySelector('.header.sticky-top, header.sticky-top');
    if (!header) return;

    var onScroll = function () {
        header.classList.toggle('scrolled', window.scrollY > 24);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
})();
