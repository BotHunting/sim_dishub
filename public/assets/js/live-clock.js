/**
 * Live clock real-time untuk input bertanda `data-live-clock`.
 * - format="time"     -> HH:mm:ss (input teks)
 * - format="datetime" -> YYYY-MM-DDTHH:mm (input datetime-local)
 * - data-live-clock-locked -> readonly permanen (role non-privileged):
 *   jam tetap berjalan, tidak bisa diedit.
 * - Tanpa locked (admin/Kepala): input bisa diedit; saat user fokus/mengetik,
 *   update otomatis untuk input itu dihentikan agar nilai manual tidak tertimpa.
 */
(function () {
    'use strict';

    function pad(n) { return String(n).padStart(2, '0'); }

    // Waktu lokal perangkat setempat (new Date() — BUKAN toISOString/UTC)
    function nowParts() {
        var d = new Date();
        return {
            year: d.getFullYear(), month: pad(d.getMonth() + 1), day: pad(d.getDate()),
            hour: pad(d.getHours()), minute: pad(d.getMinutes()), second: pad(d.getSeconds())
        };
    }

    function nowValue(input) {
        var p = nowParts();
        var fmt = input.dataset.liveClockFormat || input.dataset.liveClock || '';
        if (fmt === 'datetime' || input.type === 'datetime-local') {
            return p.year + '-' + p.month + '-' + p.day + 'T' + p.hour + ':' + p.minute + ':' + p.second;
        }
        return p.hour + ':' + p.minute + ':' + p.second;
    }

    function init(input) {
        if (input.dataset.liveClockInit === '1') return;
        input.dataset.liveClockInit = '1';

        var locked = input.hasAttribute('data-live-clock-locked');
        var paused = false;

        if (locked) {
            input.readOnly = true;
            input.classList.add('bg-light');
            input.title = 'Waktu terkunci — hanya admin/Kepala yang dapat mengubah';
        } else {
            // Admin: berhenti auto-update saat user mulai mengedit
            ['focus', 'input', 'change'].forEach(function (evt) {
                input.addEventListener(evt, function () { paused = true; });
            });
        }

        input.value = nowValue(input);
        setInterval(function () {
            if (!paused) input.value = nowValue(input);
        }, 1000);
    }

    function scan() {
        document.querySelectorAll('[data-live-clock]').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scan);
    } else {
        scan();
    }
})();
