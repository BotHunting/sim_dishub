@extends('layouts.admin')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Form Cetak Absensi Harian</h5>
                    <a href="{{ url('/umum/admin/absensi') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url('/umum/admin/cetak-absensi') }}">@csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pilih Pegawai</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                    <label class="form-check-label fw-semibold" for="select-all">Pilih Semua</label>
                                </div>
                                <div class="row g-2">
                                    @foreach ($pegawaiList as $p)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="border rounded p-2 h-100 d-flex align-items-center gap-2">
                                                <input class="form-check-input mt-0" type="checkbox" name="pegawai[]" value="{{ (int) $p->id }}" id="pegawai_{{ (int) $p->id }}">
                                                <label class="form-check-label flex-grow-1" for="pegawai_{{ (int) $p->id }}">{{ $p->nama }}</label>
                                                <select class="form-select form-select-sm" style="max-width:130px" name="status_{{ (int) $p->id }}">
                                                    <option value="hadir">Hadir</option>
                                                    <option value="Izin">Izin</option>
                                                    <option value="Cuti">Cuti</option>
                                                    <option value="Sakit">Sakit</option>
                                                    <option value="Dinas Luar">Dinas Luar</option>
                                                    <option value="Tanpa Keterangan">Tanpa Keterangan</option>
                                                </select>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Cetak Absensi</button>
                            <a href="{{ url('/umum/admin/absensi') }}" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('select-all').addEventListener('change', function () {
    document.querySelectorAll('[name="pegawai[]"]').forEach(function (cb) { cb.checked = this.checked; }, this);
});
</script>
@endpush
