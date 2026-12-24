/**
 * Searchable combobox (Tom Select) untuk <select data-searchable>.
 * Mengubah dropdown biasa menjadi 1 kolom yang langsung bisa diketik:
 * filter real-time case-insensitive ke teks opsi + atribut `data-cari`
 * (mis. nomor kendaraan, trayek, asal terminal, lokasi parkir).
 * Event `change` native tetap terpicu pada <select> asli sehingga
 * auto-fill existing tidak berubah. Butir kosong (placeholder) dijadikan
 * placeholder; plugin clear_button menyediakan tombol reset.
 */
(function () {
    'use strict';

    function norm(s) {
        return (s || '').toString().toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function init(select) {
        if (select.dataset.searchableInit === '1' || typeof TomSelect === 'undefined') return;
        select.dataset.searchableInit = '1';

        // Peta value -> teks pencarian (data-cari / textContent option)
        var cariMap = {};
        Array.prototype.forEach.call(select.options, function (opt) {
            if (opt.value !== '') {
                cariMap[opt.value] = opt.getAttribute('data-cari') || opt.textContent;
            }
        });

        var firstText = select.options.length ? select.options[0].textContent.trim() : '';
        // data-search-create="1" → user boleh mengetik nilai baru (mis. nama
        // pegawai yang belum ada di daftar); nilai teks jadi option value.
        var allowCreate = select.dataset.searchCreate === '1';

        new TomSelect(select, {
            create: allowCreate,
            createFilter: allowCreate ? function (input) { return input.trim() !== ''; } : undefined,
            allowEmptyOption: true,
            maxOptions: 1000,
            placeholder: select.dataset.searchPlaceholder || firstText || 'Pilih...',
            plugins: {
                clear_button: { title: 'Hapus pilihan' }
            },
            score: function (search) {
                var q = norm(search);
                return function (item) {
                    var hay = norm(
                        (item.text || '') + ' ' +
                        (item.value || '') + ' ' +
                        (cariMap[item.value] || cariMap[item.id] || '')
                    );
                    return hay.indexOf(q) !== -1 ? 1 : 0;
                };
            },
            render: {
                no_results: function () {
                    return '<div class="no-results">Tidak ada hasil untuk pencarian ini</div>';
                }
            }
        });
    }

    function scan() {
        document.querySelectorAll('select[data-searchable]').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scan);
    } else {
        scan();
    }
})();
