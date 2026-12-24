@extends('layouts.admin')

@section('title', 'Audit Log Aktivitas')
@section('breadcrumb', 'Audit Log Aktivitas')

@section('content')
@php
    $badgeAksi = function (string $aksi): string {
        $map = [
            'status' => 'info', 'ttd' => 'dark', 'approve' => 'success',
            'hapus' => 'danger', 'tambah' => 'success', 'edit' => 'warning',
            'pinjam' => 'primary', 'kembalikan' => 'success', 'input' => 'primary',
        ];
        foreach ($map as $k => $c) {
            if (str_contains($aksi, $k)) { return $c; }
        }
        return 'secondary';
    };
    $badgeModul = fn (string $modul): string => ['pkb' => 'primary', 'umum' => 'success', 'sistem' => 'dark', 'pengaturan' => 'dark'][$modul] ?? 'secondary';
@endphp
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-journal-text me-2"></i>Audit Log Aktivitas Sistem</h5>
                <span class="badge bg-secondary">{{ $total }} catatan</span>
            </div>
            <form method="get" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="modul" class="form-select form-select-sm" style="width:auto">
                    <option value="">Semua Modul</option>
                    @foreach ($opsiModul as $m)
                        <option value="{{ $m }}" @selected($filterModul === $m)>{{ $m }}</option>
                    @endforeach
                </select>
                <select name="aksi" class="form-select form-select-sm" style="width:auto">
                    <option value="">Semua Aksi</option>
                    @foreach ($opsiAksi as $a)
                        <option value="{{ $a }}" @selected($filterAksi === $a)>{{ $a }}</option>
                    @endforeach
                </select>
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari user / ringkasan..." value="{{ $filterQ }}" style="width:220px">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                @if ($filterModul !== '' || $filterAksi !== '' || $filterQ !== '')
                    <a href="{{ route('pengaturan.audit-log') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:14%">Waktu</th>
                            <th style="width:14%">Pengguna</th>
                            <th style="width:9%">Modul</th>
                            <th style="width:11%">Aksi</th>
                            <th style="width:16%">Target</th>
                            <th>Ringkasan</th>
                            <th style="width:10%">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td class="text-nowrap small">{{ \Carbon\Carbon::parse($r->created_at)->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $r->username !== '' ? $r->username : '(publik)' }}</div>
                                    <div class="text-muted" style="font-size:.72rem">{{ $r->role }}</div>
                                </td>
                                <td><span class="badge bg-{{ $badgeModul($r->modul) }}">{{ $r->modul }}</span></td>
                                <td><span class="badge bg-{{ $badgeAksi($r->aksi) }}">{{ $r->aksi }}</span></td>
                                <td class="small">
                                    {{ $r->target_tabel ?? '-' }}
                                    @if (!empty($r->target_id))#{{ $r->target_id }}@endif
                                </td>
                                <td class="small">{{ $r->ringkasan ?? '' }}</td>
                                <td class="small text-muted">{{ $r->ip_address }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada catatan audit{{ ($filterModul !== '' || $filterAksi !== '' || $filterQ !== '') ? ' untuk filter ini' : '' }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($rows->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center">
            <span class="text-muted small">Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}</span>
            <nav>{{ $rows->links('pagination::bootstrap-5') }}</nav>
        </div>
        @endif
    </div>
</div>
@endsection
