@php
    $s = strtolower(trim((string) $status));
    $map = [
        'pending' => 'warning', 'draft' => 'warning', 'belum dikembalikan' => 'warning',
        'diproses' => 'info', 'sent' => 'info', 'dalam proses' => 'info', 'progress' => 'info',
        'approved' => 'success', 'selesai' => 'success', 'disetujui' => 'success',
        'dikembalikan' => 'success', 'baik' => 'success', 'hadir' => 'success',
        'rejected' => 'danger', 'ditolak' => 'danger', 'rusak' => 'danger', 'rusak berat' => 'danger',
        'cancelled' => 'secondary', 'batal' => 'secondary',
    ];
    $cls = $map[$s] ?? 'secondary';
@endphp
<span class="badge bg-{{ $cls }}">{{ $status }}</span>
