@extends('layouts.admin', ['activeMenu' => 'tu-laporan', 'breadcrumb' => 'Laporan Tata Usaha'])

@section('title', 'Laporan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Laporan</h1>
        <p class="text-muted mb-0">Kelola dan simpan laporan terkait aktivitas {{ $instansi->nama_dinas }}.</p>
    </div>
    <a href="{{ url('/umum/sdm') }}" class="btn btn-primary"><i class="bi bi-people me-1"></i> Laporan SDM</a>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Jenis Laporan</th>
                    <th>Isi</th>
                    <th>Status</th>
                    <th>Lampiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->nomor_surat }}</td>
                        <td>{{ $data->tanggal }}</td>
                        <td>{{ $data->jenis_laporan }}</td>
                        <td>{{ $data->isi }}</td>
                        <td><span class="badge bg-success">{{ $data->status }}</span></td>
                        <td>
                            @if(!empty($data->file_google_drive))
                                <a href="{{ $data->file_google_drive }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">Lihat Lampiran</a>
                            @else
                                <span class="text-muted">Tidak ada lampiran</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data laporan yang telah disetujui.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
