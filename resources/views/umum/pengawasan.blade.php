@extends('layouts.admin', ['activeMenu' => 'tu-spt', 'breadcrumb' => 'SPT / Pengawasan'])

@section('title', 'Surat Perintah Tugas')

@section('content')
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Surat Perintah Tugas</h1>
    <p class="text-muted mb-0">Daftar SPT/pengawasan yang telah disetujui, diurutkan dari yang terbaru.</p>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis Perintah</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Lampiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengawasan as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->tanggal }}</td>
                        <td>{{ $data->jenis_pengawasan }}</td>
                        <td>{{ $data->deskripsi }}</td>
                        <td><span class="badge bg-success">{{ $data->status }}</span></td>
                        <td>
                            @if(!empty($data->file_google_drive))
                                <a href="{{ $data->file_google_drive }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">View</a>
                            @else
                                <span class="text-muted">Tidak ada lampiran</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data SPT dengan status "Approved".</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
