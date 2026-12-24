@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
@php
    $ret = urlencode((string) request()->getRequestUri());
@endphp
<div class="container-fluid">
    @if (session('flash_success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('flash_success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('flash_error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <h5 class="mb-0"><i class="bi bi-boxes me-2"></i>Pengelolaan Inventaris</h5>
                    <span class="badge bg-primary">{{ $rows->total() }} Item</span>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="search" id="cariBarang" class="form-control form-control-sm" placeholder="Cari nama / nomor inventaris..." style="max-width:240px">
                    <a href="{{ url('/umum/admin/peminjaman') }}?return={{ $ret }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-left-right me-1"></i>Peminjaman</a>
                    @if (! $isStaff)
                        <a href="{{ url('/umum/admin/tambah-barang') }}?return={{ $ret }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
                        <a href="{{ url('/umum/admin/laporan-inventaris') }}?return={{ $ret }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBarang">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Tahun</th>
                            <th>Foto</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($rows->currentPage() - 1) * $rows->perPage(); @endphp
                        @forelse ($rows as $row)
                            @php
                                $no++;
                                $teks = mb_strtolower($row->nomor_inventaris . ' ' . $row->nama_barang . ' ' . $row->jumlah . ' ' . $row->kondisi . ' ' . $row->tahun);
                                $fotoUrl = $row->foto ? asset('assets/uploads/pengelolaan/' . basename($row->foto)) : null;
                                $fotoAlt = 'Foto ' . $row->nama_barang;
                            @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $no }}</td>
                                <td class="text-nowrap">{{ $row->nomor_inventaris }}</td>
                                <td>{{ $row->nama_barang }}</td>
                                <td>{{ (int) $row->jumlah }}</td>
                                <td>@include('umum.admin.partials.badge', ['status' => $row->kondisi])</td>
                                <td>{{ (int) $row->tahun }}</td>
                                <td>
                                    @if ($fotoUrl)
                                        <a href="{{ $fotoUrl }}" target="_blank" rel="noopener" class="d-inline-block" title="{{ $fotoAlt }}">
                                            <img src="{{ $fotoUrl }}" alt="{{ $fotoAlt }}" class="img-thumbnail admin-thumb admin-thumb-sm" style="cursor:zoom-in" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                        </a>
                                        <span class="text-muted small d-none">-</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/pinjam-barang') }}?id={{ (int) $row->id }}&return={{ $ret }}" class="btn btn-info btn-sm" title="Pinjam"><i class="bi bi-box-arrow-in-right"></i></a>
                                        <a href="{{ url('/umum/admin/edit-barang') }}?id={{ (int) $row->id }}&return={{ $ret }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/pengelolaan/' . (int) $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return" value="{{ request()->getRequestUri() }}">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $isStaff ? 7 : 8 }}" class="text-center text-muted py-4">Tidak ada data barang.</td></tr>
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
    var input = document.getElementById('cariBarang');
    var rows = document.querySelectorAll('#tabelBarang tbody tr[data-teks]');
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
