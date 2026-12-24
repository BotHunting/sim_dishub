@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => 'Disposisi & Surat'])

@section('title', 'Disposisi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Disposisi Surat</h1>
        <p class="text-muted mb-0">Disposisi berisi instruksi tentang tindak lanjut atas surat atau dokumen tertentu.</p>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Perihal</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Lampiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disposisi as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->tanggal }}</td>
                        <td>{{ $data->pengirim }}</td>
                        <td>{{ $data->penerima }}</td>
                        <td>{{ $data->judul }}</td>
                        <td>{{ $data->isi }}</td>
                        <td><span class="badge bg-success">{{ $data->status }}</span></td>
                        <td>
                            @if(!empty($data->file_google_drive))
                                <a href="{{ $data->file_google_drive }}" class="btn btn-info btn-sm" target="_blank" rel="noopener">View</a>
                            @else
                                <span class="text-muted">Tidak ada lampiran</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada data disposisi dengan status "Approved".</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
