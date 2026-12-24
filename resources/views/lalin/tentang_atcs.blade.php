@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('lalin') ? 'active' : '' }}"><a href="{{ url('/lalin') }}">Beranda</a></li>
<li class="{{ request()->is('lalin/live') ? 'active' : '' }}"><a href="{{ url('/lalin/live') }}">Live CCTV</a></li>
<li class="{{ request()->is('lalin/layanan') ? 'active' : '' }}"><a href="{{ url('/lalin/layanan') }}">Layanan</a></li>
<li class="{{ request()->is('lalin/kontak') ? 'active' : '' }}"><a href="{{ url('/lalin/kontak') }}">Kontak &amp; Pengaduan</a></li>
@endsection

@section('title', 'Tentang CCTV Pelayanan ' . $instansi->nama_singkat . '')

@section('content')
    <div class="banner text-white text-center py-5" style="background: linear-gradient(120deg, #0f172a 0%, #0f4c81 100%);">
        <div class="container">
            <h1 class="mb-3" style="color:#fff;text-shadow:0 1px 8px rgba(0,0,0,.3);">Tentang CCTV Pelayanan {{ $instansi->nama_singkat }}</h1>
        </div>
    </div>

    <div class="main-content py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Box 1: Apa itu CCTV Pelayanan {{ $instansi->nama_singkat }} -->
                    <div class="box bg-light p-4 mb-4 rounded">
                        <h2>Apa itu CCTV Pelayanan {{ $instansi->nama_singkat }}?</h2>
                        <p>CCTV Pelayanan di {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} adalah sistem pemantauan berbasis video yang digunakan untuk meningkatkan transparansi, efisiensi, dan keamanan dalam proses pengujian kendaraan bermotor. Sistem ini berfungsi untuk memantau aktivitas di berbagai area strategis seperti area pendaftaran, jalur uji kendaraan, ruang tunggu, dan kantor pelayanan secara real-time.</p>
                        <p>CCTV ini membantu untuk memantau kondisi lalu lintas kendaraan uji, memverifikasi keberadaan kendaraan, serta memberikan laporan visual kepada petugas yang berwenang. Sistem ini juga bertujuan untuk memberikan rasa aman dan nyaman kepada masyarakat yang menggunakan jasa pengujian kendaraan bermotor.</p>
                    </div>

                    <!-- Box 2: Tujuan dan Manfaat CCTV Pelayanan {{ $instansi->nama_singkat }} -->
                    <div class="box bg-light p-4 mb-4 rounded">
                        <h2>Tujuan dan Manfaat CCTV Pelayanan</h2>
                        <p>CCTV Pelayanan di {{ $instansi->nama_singkat }} memiliki berbagai tujuan penting, antara lain:</p>
                        <ul>
                            <li>Meningkatkan transparansi dalam proses pengujian kendaraan bermotor</li>
                            <li>Memastikan keamanan dan kenyamanan dalam pelayanan publik</li>
                            <li>Memantau kondisi lalu lintas kendaraan secara real-time</li>
                            <li>Mendukung efisiensi operasional pengujian kendaraan</li>
                        </ul>
                        <p>Manfaat yang dapat dirasakan dari penggunaan CCTV Pelayanan antara lain:</p>
                        <ul>
                            <li>Pengawasan lebih baik terhadap proses pengujian kendaraan</li>
                            <li>Memberikan kepercayaan kepada masyarakat atas proses yang dilakukan</li>
                            <li>Mempermudah monitoring dan evaluasi bagi petugas</li>
                            <li>Memastikan ketertiban dan keamanan di area pengujian</li>
                        </ul>
                    </div>

                    <!-- Box 3: Komponen Sistem CCTV Pelayanan -->
                    <div class="box bg-light p-4 mb-4 rounded">
                        <h2>Komponen Sistem CCTV Pelayanan</h2>
                        <p>Sistem CCTV Pelayanan di {{ $instansi->nama_singkat }} terdiri dari beberapa komponen utama yang bekerja bersama untuk memberikan pemantauan yang efektif dan efisien. Beberapa komponen tersebut antara lain:</p>
                        <ul>
                            <li><strong>Kamera CCTV</strong>: Kamera yang dipasang di berbagai titik strategis untuk memantau kondisi lalu lintas dan area pelayanan secara langsung.</li>
                            <li><strong>Pusat Kendali CCTV</strong>: Tempat dimana semua rekaman CCTV dikumpulkan dan dianalisis untuk memastikan proses pengujian berjalan sesuai dengan prosedur yang ditetapkan.</li>
                            <li><strong>Jaringan Komunikasi</strong>: Sistem komunikasi yang menghubungkan seluruh perangkat CCTV ke pusat kendali untuk memastikan data dan rekaman dapat dikirimkan dengan lancar.</li>
                            <li><strong>Perangkat Penyimpanan Video</strong>: Sistem penyimpanan yang menyimpan rekaman video untuk pemantauan ulang atau keperluan dokumentasi.</li>
                        </ul>
                        <p>Dengan komponen-komponen ini, CCTV Pelayanan di {{ $instansi->nama_singkat }} dapat memastikan bahwa setiap tahapan pengujian kendaraan dapat dipantau dengan cermat dan dilaksanakan dengan transparansi yang tinggi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
