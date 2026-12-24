@extends('layouts.public')

@section('content')
<section class="section" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">404</h1>
        <p class="lead">Halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</section>
@endsection
