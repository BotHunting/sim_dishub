@extends('layouts.public')

@section('content')
<section class="section" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">403</h1>
        <p class="lead">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</section>
@endsection
