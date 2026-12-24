@extends('layouts.admin', ['activeMenu' => 'tu-inventaris', 'breadcrumb' => 'Inventaris Kantor'])

@section('title', 'Inventaris Kantor')

@section('content')
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Pengelolaan Inventaris</h1>
    <p class="text-muted mb-0">Catat dan kelola inventaris barang milik {{ $instansi->nama_dinas }}.</p>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Nomor Inventaris</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Tahun</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengelolaan as $data)
                    @php($fotoNama = basename(trim((string) $data->foto)))
                    <tr>
                        <td>{{ $data->nomor_inventaris }}</td>
                        <td>{{ $data->nama_barang }}</td>
                        <td>{{ $data->jumlah }}</td>
                        <td>{{ $data->kondisi }}</td>
                        <td>{{ $data->tahun }}</td>
                        <td>
                            @if($fotoNama !== '')
                                <img src="{{ url('/umum/templates/pengelolaan/' . rawurlencode($fotoNama)) }}" alt="Foto Barang" class="admin-thumb admin-thumb-sm" loading="lazy">
                            @else
                                <span class="text-muted">Foto tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data pengelolaan barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
