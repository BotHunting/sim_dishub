@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
@php $ret = urlencode((string) request()->getRequestUri()); @endphp
<div class="container-fluid">
    @if (session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-arrow-left-right me-2"></i>Peminjaman Barang</h5>
                <span class="badge bg-warning text-dark">{{ $statAktif }} Belum Dikembalikan</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div class="btn-group btn-group-sm">
                    <a href="{{ url('/umum/admin/peminjaman') }}?status=aktif&return={{ $ret }}" class="btn btn-{{ $mode === 'aktif' ? 'primary' : 'outline-primary' }}">Aktif</a>
                    <a href="{{ url('/umum/admin/peminjaman') }}?status=riwayat&return={{ $ret }}" class="btn btn-{{ $mode === 'riwayat' ? 'primary' : 'outline-primary' }}">Riwayat</a>
                </div>
                <input type="search" id="cariPinjam" class="form-control form-control-sm" placeholder="Cari barang / pegawai..." style="max-width:220px">
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/pinjam-barang') }}?return={{ $ret }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Pinjam</a>
                    <a href="{{ url('/umum/admin/riwayat-pinjam') }}?return={{ $ret }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Log</a>
                    <a href="{{ safe_return_url(request('return'), '/umum/admin/pengelolaan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPinjam">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nama Barang</th>
                            <th>Pegawai</th>
                            <th>Waktu Pinjam</th>
                            <th>Waktu Kembali</th>
                            <th>Status</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($rows->currentPage() - 1) * $rows->perPage(); @endphp
                        @forelse ($rows as $row)
                            @php
                                $no++;
                                $teks = mb_strtolower($row->nama_barang . ' ' . $row->nama_pegawai . ' ' . $row->status);
                            @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $no }}</td>
                                <td>{{ $row->nama_barang }}</td>
                                <td>{{ $row->nama_pegawai }}</td>
                                <td class="text-nowrap">{{ $row->waktu_pinjam }}</td>
                                <td class="text-nowrap">{{ $row->waktu_kembali }}</td>
                                <td>@include('umum.admin.partials.badge', ['status' => $row->status])</td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        @if ($row->status === 'Belum Dikembalikan')
                                            <form method="POST" action="{{ url('/umum/admin/peminjaman/' . (int) $row->id . '/kembalikan') }}" class="d-inline" onsubmit="return confirm('Tandai barang sudah dikembalikan?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="return" value="{{ request()->getRequestUri() }}">
                                                <button type="submit" class="btn btn-warning btn-sm" title="Kembalikan"><i class="bi bi-arrow-counterclockwise"></i></button>
                                            </form>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $isStaff ? 6 : 7 }}" class="text-center text-muted py-4">Tidak ada data {{ $mode === 'riwayat' ? 'riwayat' : 'peminjaman aktif' }}.</td></tr>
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
    var input = document.getElementById('cariPinjam');
    var rows = document.querySelectorAll('#tabelPinjam tbody tr[data-teks]');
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
