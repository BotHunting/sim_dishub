@extends('layouts.admin', ['activeMenu' => 'tu-kepegawaian', 'breadcrumb' => 'Struktur Jabatan'])

@section('title', 'Jabatan')

@section('content')
<div class="mb-3">
    <h1 class="h3 fw-bold mb-1">Daftar Jabatan</h1>
    <p class="text-muted mb-0">Struktur organisasi dan jabatan di {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }}.</p>
</div>

@if(empty($jabatanPerBidang))
    <p class="text-muted">Tidak ada data jabatan.</p>
@else
    @foreach($jabatanPerBidang as $bidang => $seksiList)
        <h2 class="h5 mt-4">{{ $bidang }}</h2>
        @foreach($seksiList as $seksi => $jabatanList)
            <h3 class="h6 text-muted">{{ $seksi }}</h3>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width:3rem">No.</th>
                            <th>Jabatan</th>
                            <th>Anjab</th>
                            <th>Jumlah Pegawai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jabatanList as $index => $jabatan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $jabatan->nama_jabatan }}</td>
                                <td>
                                    @if(!empty($jabatan->anjab))
                                        @if(preg_match('#^https?://#i', $jabatan->anjab))
                                            <a href="{{ $jabatan->anjab }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">View</a>
                                        @else
                                            <a href="{{ url('/umum/templates/anjab/' . rawurlencode(basename($jabatan->anjab))) }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">View</a>
                                        @endif
                                    @else
                                        <span class="text-muted">File Belum Upload</span>
                                    @endif
                                </td>
                                <td>{{ $jabatan->jumlah_pegawai }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @endforeach
@endif
@endsection
