@extends('layouts.admin', ['activeMenu' => 'terminal-data', 'breadcrumb' => 'Edit Armada Keluar'])

@section('title', 'Edit Armada Keluar')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Armada Keluar</h5>
                    <a href="{{ $returnUrl }}" class="btn btn-sm btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    @if(session('flash_error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('flash_error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    <form method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $row->id }}">
                        <input type="hidden" name="return" value="{{ $returnUrl }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nomor Kendaraan</label>
                                <input type="text" class="form-control" name="nomor_kendaraan" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="{{ $row->nomor_kendaraan }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Angkutan</label>
                                <select class="form-select" name="jenis_angkutan">
                                    <option value="">— Tidak Diketahui —</option>
                                    @foreach($jenis_list as $j)
                                        <option value="{{ $j }}" {{ $j === $row->jenis_angkutan ? 'selected' : '' }}>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Trayek</label>
                                <input type="text" class="form-control" name="trayek" style="text-transform:uppercase" value="{{ $row->trayek }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Waktu Keberangkatan</label>
                                <input type="datetime-local" class="form-control" name="waktu_keberangkatan" value="{{ \Carbon\Carbon::parse($row->waktu_keberangkatan)->format('Y-m-d\TH:i') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Penumpang Keluar</label>
                                <input type="number" class="form-control" name="jumlah_penumpang_keluar" value="{{ (int) $row->jumlah_penumpang_keluar }}" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tujuan Terminal</label>
                                <select class="form-select" name="tujuan_terminal" required>
                                    @foreach($tujuan_list as $lok)
                                        <option value="{{ $lok }}" {{ $lok === $row->tujuan_terminal ? 'selected' : '' }}>{{ $lok }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Asal Terminal</label>
                                <select class="form-select" name="asal_terminal" required>
                                    @foreach($lokasi_list as $lok)
                                        <option value="{{ $lok }}" {{ $lok === $row->asal_terminal ? 'selected' : '' }}>{{ $lok }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Retribusi (Rp)</label>
                                <input type="number" class="form-control" name="retribusi" value="{{ $row->retribusi }}" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Waktu Kedatangan <small class="text-muted">(opsional)</small></label>
                                <input type="datetime-local" class="form-control" name="waktu_kedatangan" value="{{ $row->waktu_kedatangan ? \Carbon\Carbon::parse($row->waktu_kedatangan)->format('Y-m-d\TH:i') : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Penumpang Masuk <small class="text-muted">(opsional)</small></label>
                                <input type="number" class="form-control" name="jumlah_penumpang_masuk" value="{{ $row->jumlah_penumpang_masuk !== null ? (int) $row->jumlah_penumpang_masuk : '' }}" min="0">
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="{{ $returnUrl }}" class="btn btn-outline-secondary ms-2" onclick="if (window.history.length > 1) { window.history.back(); return false; }">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
