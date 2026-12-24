@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('terminal') ? 'active' : '' }}"><a href="{{ url('/terminal') }}">Beranda</a></li>
<li class="{{ request()->is('terminal/tampil-terminal') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-terminal') }}">Daftar Terminal</a></li>
<li class="{{ request()->is('terminal/tampil-kendaraan') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-kendaraan') }}">Armada Masuk/Keluar</a></li>
<li class="{{ request()->is('terminal/tampil-petugas') ? 'active' : '' }}"><a href="{{ url('/terminal/tampil-petugas') }}">Petugas</a></li>
@endsection

@section('title', 'Data Kendaraan')

@section('content')

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Data Kendaraan</h1>
                        <p class="mb-0">Informasi kendaraan yang masuk dan keluar terminal secara real-time.</p>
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
    </div><!-- End Page Title -->

    <section id="kendaraan" class="section">
        <div class="container">
            <h3>Kendaraan Masuk</h3>
            <div class="table-responsive">
                <table id="kendaraan_masuk" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nomor Kendaraan</th>
                            <th>Trayek</th>
                            <th>Waktu Kedatangan</th>
                            <th>Jumlah Penumpang Masuk</th>
                            <th>Asal Terminal</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <h3 class="mt-4">Kendaraan Keluar (5 Terakhir)</h3>
            <div class="table-responsive">
                <table id="kendaraan_keluar" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nomor Kendaraan</th>
                            <th>Trayek</th>
                            <th>Waktu Kedatangan</th>
                            <th>Jumlah Penumpang Masuk</th>
                            <th>Asal Terminal</th>
                            <th>Waktu Keberangkatan</th>
                            <th>Jumlah Penumpang Keluar</th>
                            <th>Tujuan Terminal</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    function updateData() {
        // Memperbarui data kendaraan masuk
        var xhrKendaraanMasuk = new XMLHttpRequest();
        xhrKendaraanMasuk.open('GET', '{{ url('/terminal/get-kendaraan-masuk') }}', true);
        xhrKendaraanMasuk.onload = function() {
            if (xhrKendaraanMasuk.status === 200) {
                document.querySelector('#kendaraan_masuk tbody').innerHTML = xhrKendaraanMasuk.responseText;
            }
        };
        xhrKendaraanMasuk.send();
        // Memperbarui data kendaraan keluar
        var xhrKendaraanKeluar = new XMLHttpRequest();
        xhrKendaraanKeluar.open('GET', '{{ url('/terminal/get-kendaraan-keluar') }}', true);
        xhrKendaraanKeluar.onload = function() {
            if (xhrKendaraanKeluar.status === 200) {
                document.querySelector('#kendaraan_keluar tbody').innerHTML = xhrKendaraanKeluar.responseText;
            }
        };
        xhrKendaraanKeluar.send();
    }
    // Memanggil fungsi updateData setiap 5 detik
    setInterval(updateData, 5000);
    // Memanggil fungsi updateData untuk pertama kali
    updateData();
</script>
@endpush
