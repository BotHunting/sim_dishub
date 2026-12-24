@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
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
                <h5 class="mb-1"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan</h5>
                <span class="badge bg-primary">{{ $rows->total() }} Belum Disetujui</span>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="search" id="cariLaporan" class="form-control form-control-sm" placeholder="Cari nomor / jenis..." style="max-width:220px">
                <a href="{{ url('/umum/admin/laporan') }}?ekspor=csv" class="btn btn-sm btn-outline-success" title="Ekspor CSV"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
                @if (! $isStaff)
                    <a href="{{ url('/umum/admin/tambah-laporan') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
                    <a href="{{ url('/umum/admin/riwayat-laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-clock-history me-1"></i>Riwayat</a>
                    <a href="{{ url('/umum/admin/sdm') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-people me-1"></i>SDM</a>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelLaporan">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal</th>
                            <th>Jenis Laporan</th>
                            <th>Isi</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            @if (! $isStaff)<th style="width:12%" class="text-end">Aksi</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = ($rows->currentPage() - 1) * $rows->perPage(); @endphp
                        @forelse ($rows as $row)
                            @php
                                $no++;
                                $teks = mb_strtolower($row->nomor_surat . ' ' . $row->tanggal . ' ' . $row->jenis_laporan . ' ' . $row->isi . ' ' . $row->status);
                            @endphp
                            <tr data-teks="{{ $teks }}">
                                <td>{{ $no }}</td>
                                <td class="text-nowrap">{{ $row->nomor_surat }}</td>
                                <td class="text-nowrap">{{ $row->tanggal }}</td>
                                <td>{{ $row->jenis_laporan }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($row->isi, 80) }}</td>
                                <td>@include('umum.admin.partials.badge', ['status' => $row->status])</td>
                                <td>
                                    @if (! empty($row->file_google_drive))
                                        <a href="{{ $row->file_google_drive }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener" title="Lihat Lampiran"><i class="bi bi-paperclip"></i></a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if (! $isStaff)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ url('/umum/admin/edit-laporan') }}?id={{ (int) $row->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ url('/umum/admin/laporan/' . (int) $row->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return" value="{{ request()->getRequestUri() }}">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $isStaff ? 7 : 8 }}" class="text-center text-muted py-4">Tidak ada laporan yang belum disetujui.</td></tr>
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
    var input = document.getElementById('cariLaporan');
    var rows = document.querySelectorAll('#tabelLaporan tbody tr[data-teks]');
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
