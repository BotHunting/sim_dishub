@extends('layouts.public', ['breadcrumb' => 'Kendaraan'])

@section('module_nav')
<li class="{{ request()->is('parkir') ? 'active' : '' }}"><a href="{{ url('/parkir') }}">Beranda</a></li>
<li class="{{ request()->is('parkir/tampil-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-parkir') }}">Lokasi Parkir</a></li>
<li class="{{ request()->is('parkir/daftar-parkir') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-parkir') }}">Daftar Parkir</a></li>
<li class="{{ request()->is('parkir/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/parkir/tampil-petugas') }}">Daftar Petugas</a></li>
<li class="{{ request()->is('parkir/daftar-kendaraan') ? 'active' : '' }}"><a href="{{ url('/parkir/daftar-kendaraan') }}">Daftar Kendaraan</a></li>
@endsection

@section('title', 'Daftar Kendaraan — Parkir')
@section('meta_description', 'Informasi kendaraan yang parkir di lokasi-lokasi resmi ' . $instansi->nama_singkat . '.')

@section('content')
<div class="page-title" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>Daftar Kendaraan</h1>
                    <p class="mb-0">Informasi kendaraan yang parkir di lokasi-lokasi resmi {{ $instansi->nama_singkat }}.</p>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li class="current">Kendaraan</li>
            </ol>
        </div>
    </nav>
</div>

<section id="kendaraan" class="section">
    <div class="container">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nomor Kendaraan</th>
                        <th>Jenis Kendaraan</th>
                        <th>Waktu Masuk</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kendaraan as $k)
                        <tr>
                            <td>{{ $k->nomor_kendaraan }}</td>
                            <td>{{ $k->jenis_kendaraan }}</td>
                            <td>{{ $k->waktu_masuk }}</td>
                            <td>{{ $k->lokasi_parkir }}</td>
                            <td>{{ $k->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Tidak ada data kendaraan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
