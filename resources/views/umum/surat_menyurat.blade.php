@extends('layouts.admin', ['activeMenu' => 'tu-surat', 'breadcrumb' => 'Surat Menyurat'])

@section('title', 'Kelola Surat')

@section('content')
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Surat Menyurat</h1>
    <p class="text-muted mb-0">Surat masuk dan keluar yang telah dikirim (status Sent).</p>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Subjek</th>
                    <th>Isi</th>
                    <th>Status</th>
                    <th>Lampiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratMenyurat as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->nomor_surat }}</td>
                        <td>{{ $data->tanggal }}</td>
                        <td>{{ $data->pengirim }}</td>
                        <td>{{ $data->penerima }}</td>
                        <td>{{ $data->subjek }}</td>
                        <td>{{ $data->isi }}</td>
                        <td><span class="badge bg-primary">{{ $data->status }}</span></td>
                        <td>
                            @if(!empty($data->file_google_drive))
                                <a href="{{ $data->file_google_drive }}" class="btn btn-info btn-sm" target="_blank" rel="noopener">Lihat Lampiran</a>
                            @else
                                <span class="text-muted">Tidak ada lampiran</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Tidak ada data surat menyurat dengan status "Sent".</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
