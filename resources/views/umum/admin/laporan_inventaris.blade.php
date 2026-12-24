@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0"><i class="bi bi-boxes me-2"></i>Laporan Inventaris</h5>
            <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
        <div class="card-body">
            <form method="post" action="{{ url('/umum/admin/laporan-inventaris') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label for="start_date" class="form-label fw-semibold">Dari Tahun</label>
                    <select class="form-select" id="start_date" name="start_date" required>
                        @foreach ($tahun as $t)<option value="{{ (int) $t }}">{{ (int) $t }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label fw-semibold">Sampai Tahun</label>
                    <select class="form-select" id="end_date" name="end_date" required>
                        @foreach ($tahun as $t)<option value="{{ (int) $t }}">{{ (int) $t }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="pembuat_laporan" class="form-label fw-semibold">Pembuat Laporan</label>
                    <select class="form-select" id="pembuat_laporan" name="pembuat_laporan" required>
                        @foreach ($pegawai as $p)<option value="{{ (int) $p->id }}">{{ $p->nama }} — {{ $p->jabatan }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100" name="tampilkan_periode"><i class="bi bi-search me-1"></i>Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($laporan !== null)
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hasil — {{ (int) ($start ?? 0) }} s/d {{ (int) ($end ?? 0) }}</h6>
            @if ($laporan->isNotEmpty() && $pembuat)
            <form method="post" action="{{ url('/umum/admin/cetak-inventaris') }}">@csrf
                <input type="hidden" name="start_date" value="{{ (int) $start }}">
                <input type="hidden" name="end_date" value="{{ (int) $end }}">
                <input type="hidden" name="jabatan" value="{{ $pembuat->jabatan }}">
                <input type="hidden" name="nama" value="{{ $pembuat->nama }}">
                <input type="hidden" name="pangkat" value="{{ $pembuat->pangkat }}">
                <input type="hidden" name="nip" value="{{ $pembuat->nip }}">
                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
            </form>
            @endif
        </div>
        <div class="card-body p-0">
            @if ($laporan->isEmpty())
                <p class="text-center text-muted py-4 mb-0">Tidak ada data inventaris yang ditemukan.</p>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th><th>Nomor Inventaris</th><th>Nama Barang</th>
                            <th>Jumlah</th><th>Kondisi</th><th>Tahun</th><th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($laporan as $d)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td class="text-nowrap">{{ $d->nomor_inventaris }}</td>
                                <td>{{ $d->nama_barang }}</td>
                                <td>{{ (int) $d->jumlah }}</td>
                                <td>@include('umum.admin.partials.badge', ['status' => $d->kondisi])</td>
                                <td>{{ (int) $d->tahun }}</td>
                                <td>
                                    @if (! empty($d->foto))
                                        <img src="{{ asset('assets/uploads/pengelolaan/' . basename($d->foto)) }}" alt="" class="img-thumbnail" style="max-height:60px;max-width:80px;object-fit:cover">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
