@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
                <span class="badge bg-success">{{ $rows->total() }} Sudah Dikembalikan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariRiwayat" class="form-control form-control-sm" placeholder="Cari barang / pegawai..." style="max-width:220px">
                <a href="{{ url('/umum/admin/peminjaman') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Barang</th>
                            <th>Pegawai</th>
                            <th>Waktu Pinjam</th>
                            <th>Waktu Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($rows->currentPage() - 1) * $rows->perPage(); @endphp
                        @forelse ($rows as $row)
                            @php
                                $no++;
                                $teks = mb_strtolower($row->nama_barang . ' ' . $row->nama_pegawai);
                            @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $no }}</td>
                                <td>{{ $row->nama_barang }}</td>
                                <td>{{ $row->nama_pegawai }}</td>
                                <td class="text-nowrap">{{ $row->waktu_pinjam }}</td>
                                <td class="text-nowrap">{{ $row->waktu_kembali }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat peminjaman yang sudah dikembalikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($rows->hasPages())
            <div class="card-footer">{{ $rows->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariRiwayat');
    var rows = document.querySelectorAll('#tabelRiwayat tbody tr[data-teks]');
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
