@extends('layouts.public', ['breadcrumb' => 'Parkir'])

@section('module_nav')
<li class="{{ request()->is('parkir') ? 'active' : '' }}"><a href="{{ url('/parkir') }}">Beranda</a></li>
<li class="{{ request()->is('parkir/tampil-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-parkir') }}">Lokasi Parkir</a></li>
<li class="{{ request()->is('parkir/daftar-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-parkir') }}">Daftar Parkir</a></li>
<li class="{{ request()->is('parkir/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-petugas') }}">Daftar Petugas</a></li>
<li class="{{ request()->is('parkir/daftar-kendaraan') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-kendaraan') }}">Daftar Kendaraan</a></li>
@endsection

@section('title', 'Daftar Parkir — Lokasi & Tarif ' . $instansi->nama_singkat . '')
@section('meta_description', 'Daftar lokasi parkir resmi beserta alamat, kapasitas, dan informasi tarif retribusi ' . $instansi->nama_singkat . '.')

@section('content')
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Daftar Parkir</h1>
                    <p class="mb-0">Lokasi parkir resmi {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} beserta alamat, kapasitas, dan tarif retribusi.</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li class="current">Daftar Parkir</li>
            </ol>
        </div>
    </nav>
</div>

<section id="daftar-parkir" class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" id="cariParkir" class="form-control" placeholder="Cari nama lokasi atau alamat parkir..." autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="tabelParkir">
                        <thead>
                            <tr>
                                <th style="width:60px;">No</th>
                                <th>Nama Lokasi</th>
                                <th>Alamat</th>
                                <th>Kapasitas</th>
                                <th>Informasi Tarif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parkir as $i => $p)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td><strong>{{ $p->lokasi }}</strong></td>
                                    <td>{{ $p->alamat }}</td>
                                    <td>{{ $p->keterangan }}</td>
                                    <td>{{ $tarif_ringkas !== '' ? $tarif_ringkas : 'Belum ada tarif' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Tidak ada data lokasi parkir.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small" id="infoCari" style="display:none;"></p>
            </div>
        </div>

        @if($tarif->isNotEmpty())
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <h3 class="mb-3">Tarif Retribusi Parkir</h3>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Jenis Kendaraan</th>
                                <th>Jam Pertama</th>
                                <th>Per Jam Berikutnya</th>
                                <th>Maksimal 24 Jam</th>
                                <th>Lebih dari 24 Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tarif as $t)
                                <tr>
                                    <td>{{ $t->jenis_kendaraan }}</td>
                                    <td>Rp{{ number_format((float) $t->tarif_jam_pertama, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format((float) $t->tarif_per_jam, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format((float) $t->batas_maksimal_24jam, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format((float) $t->tarif_lebih_24jam, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('cariParkir');
    var rows = document.querySelectorAll('#tabelParkir tbody tr');
    var info = document.getElementById('infoCari');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.trim().toLowerCase();
        var tampil = 0;
        rows.forEach(function (tr) {
            var cocok = q === '' || tr.textContent.toLowerCase().indexOf(q) !== -1;
            tr.style.display = cocok ? '' : 'none';
            if (cocok) tampil++;
        });
        if (info) {
            info.style.display = q === '' ? 'none' : '';
            info.textContent = tampil + ' lokasi ditemukan untuk "' + input.value.trim() + '"';
        }
    });
});
</script>
@endpush
