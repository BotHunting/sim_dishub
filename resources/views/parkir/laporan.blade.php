@extends('layouts.admin', ['activeMenu' => 'parkir-laporan', 'breadcrumb' => 'Laporan Retribusi Parkir'])

@section('title', 'Laporan Retribusi Parkir')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-3">
            <form method="get" action="{{ route('parkir.laporan') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="bulan" class="form-label small mb-1">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select form-select-sm">
                        @foreach ($bulan_id as $i => $nama)
                            <option value="{{ $i }}" {{ $i === $bulan ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="tahun" class="form-label small mb-1">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        @for ($i = $thn_sekarang; $i >= $thn_sekarang - 5; $i--)
                            <option value="{{ $i }}" {{ $i === $tahun ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="lokasi" class="form-label small mb-1">Lokasi Parkir</label>
                    <select name="lokasi" id="lokasi" class="form-select form-select-sm">
                        <option value="">Semua Lokasi</option>
                        @foreach ($lokasi_distinct as $lv)
                            <option value="{{ $lv }}" {{ $lv === $lokasi ? 'selected' : '' }}>{{ $lv }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel me-1"></i>Tampilkan Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Total Transaksi</div>
                <div class="fs-4 fw-bold">{{ $rows->count() }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Total Pemasukan</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">Periode</div>
                <div class="fw-bold">{{ $nama_bulan . ' ' . $tahun . ($lokasi !== '' ? ' — ' . $lokasi : '') }}</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">Rekapitulasi Retribusi Parkir</h5>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Nomor Kendaraan</th>
                            <th>Jenis</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th class="text-end">Biaya Parkir</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $row->nomor_kendaraan }}</td>
                            <td>{{ $row->jenis_kendaraan }}</td>
                            <td>{{ $row->waktu_masuk }}</td>
                            <td>{{ $row->waktu_keluar }}</td>
                            <td class="text-end">Rp {{ number_format((int) $row->biaya_parkir, 0, ',', '.') }}</td>
                            <td>{{ $row->lokasi_parkir }}</td>
                            <td><span class="badge bg-{{ $row->status === 'Keluar' ? 'secondary' : 'success' }}">{{ $row->status }}</span></td>
                            <td>{{ $row->nama }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data parkir untuk periode ini.</td></tr>
                    @endforelse
                    </tbody>
                    @if ($rows->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Total:</td>
                            <td class="text-end fw-bold">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('parkir.cetak-laporan') }}" method="get" target="_blank" class="row g-2 align-items-end">
                <input type="hidden" name="bulan" value="{{ (int) $bulan }}">
                <input type="hidden" name="tahun" value="{{ (int) $tahun }}">
                <input type="hidden" name="lokasi" value="{{ $lokasi }}">
                <div class="col-md-4">
                    <label for="petugas" class="form-label small mb-1">Pilih Petugas (untuk cetak resmi)</label>
                    <select name="petugas" id="petugas" class="form-select form-select-sm">
                        @foreach ($daftar_petugas as $p)
                            <option value="{{ (int) $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak Laporan Resmi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
