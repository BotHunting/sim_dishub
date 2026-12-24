{{-- Pencarian instan tabel (port tu_cari_script) — params: $inputId, $tableId --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById(@json($inputId));
    var rows = document.querySelectorAll('#{{ $tableId }} tbody tr[data-teks]');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        rows.forEach(function (tr) {
            tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
        });
    });
});
</script>
@endpush
