@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Absensi Harian</h5>
            <a href="{{ url('/umum/admin/laporan') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
        <div class="card-body">
            <form method="post" action="{{ url('/umum/admin/laporan-absensi') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal Absensi</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $tanggal }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary" name="tampilkan_harian"><i class="bi bi-search me-1"></i>Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if ($riwayat !== null)
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hasil — {{ $tanggal }}</h6>
            @if ($riwayat->isNotEmpty())
            <form method="post" action="{{ url('/umum/admin/cetak-laporan-absensi') }}">@csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
            </form>
            @endif
        </div>
        <div class="card-body p-0">
            @if ($riwayat->isEmpty())
                <p class="text-center text-muted py-4 mb-0">Tidak ada data absensi yang ditemukan.</p>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Nama</th><th>Pangkat</th><th>NIP</th><th>Jabatan</th><th>Bidang</th>
                            <th>Waktu Pagi</th><th>Waktu Sore</th><th>Keterangan</th><th>Tanggal</th><th>Dibuat Pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($riwayat as $d)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $d->nama }}</td>
                                <td>{{ $d->pangkat }}</td>
                                <td class="text-nowrap">{{ $d->nip }}</td>
                                <td>{{ $d->jabatan }}</td>
                                <td>{{ $d->bidang }}</td>
                                <td class="text-nowrap">{{ $d->waktu_pagi }}</td>
                                <td class="text-nowrap">{{ $d->waktu_sore }}</td>
                                <td>{{ $d->keterangan }}</td>
                                <td class="text-nowrap">{{ $d->tanggal_absensi }}</td>
                                <td class="text-nowrap small text-muted">{{ $d->created_at }}</td>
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
