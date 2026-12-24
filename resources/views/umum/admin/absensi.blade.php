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
            <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Input Absensi Pegawai</h5>
            <div class="d-flex gap-2">
                <a href="{{ url('/umum/admin/absensi-form') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-text me-1"></i>Lembar Absen</a>
                <a href="{{ url('/umum/admin/laporan-absensi') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan Absensi</a>
            </div>
        </div>
        <div class="card-body">
            <form method="post" action="{{ url('/umum/admin/absensi') }}">@csrf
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
                                            <option value="Tanpa Keterangan">Keterangan</option>
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary" name="simpan"><i class="bi bi-check-lg me-1"></i>Simpan Absensi</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapusModal"><i class="bi bi-trash me-1"></i>Hapus per Tanggal</button>
                    <a href="{{ url('/umum/admin/pegawai') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data Absen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="post" action="{{ url('/umum/admin/absensi') }}">@csrf
                <div class="modal-body">
                    <label for="tanggal_hapus" class="form-label fw-semibold">Tanggal untuk Menghapus Data</label>
                    <input type="date" class="form-control" id="tanggal_hapus" name="tanggal_hapus" required>
                    <p class="text-muted small mt-2 mb-0">Semua data absensi pada tanggal tersebut akan dihapus.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" name="hapus">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('select-all').addEventListener('change', function () {
    document.querySelectorAll('[name="pegawai[]"]').forEach(function (cb) { cb.checked = this.checked; }, this);
});
document.getElementById('hapusModal').addEventListener('show.bs.modal', function () {
    document.getElementById('tanggal_hapus').value = document.getElementById('tanggal').value;
});
</script>
@endpush
