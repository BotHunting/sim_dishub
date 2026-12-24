@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Data SDM'])

@section('title', 'Data SDM')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Data SDM</h1>
    <div class="d-flex flex-wrap gap-2 mt-2">
        <a href="{{ route('umum.sdm', ['sort' => 'nama_jabatan']) }}" class="btn btn-sm btn-primary">Sortir berdasarkan Jabatan</a>
        <a href="{{ route('umum.sdm', ['sort' => 'seksi']) }}" class="btn btn-sm btn-primary">Sortir berdasarkan Seksi</a>
        <a href="{{ route('umum.sdm', ['sort' => 'bidang']) }}" class="btn btn-sm btn-primary">Sortir berdasarkan Bidang</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <canvas id="pegawaiChart" height="120"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th style="width:3rem">No.</th>
                    <th>{{ $sortBy ? ucfirst($sortBy) : '-' }}</th>
                    <th>Jumlah Pegawai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $key => $value)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $key }}</td>
                        <td>{{ $value }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <a href="{{ url('/umum/laporan') }}" class="btn btn-primary">Kembali</a>
</div>
@endsection

@push('scripts')
<script>
    var ctx = document.getElementById('pegawaiChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($data)),
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json(array_map('intval', array_values($data))),
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
