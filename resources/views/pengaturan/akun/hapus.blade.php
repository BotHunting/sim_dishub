@extends('layouts.admin')

@section('title', 'Hapus Admin')
@section('breadcrumb', 'Hapus Admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Hapus Admin</h2>
        <a href="{{ route('pengaturan.akun') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card border-0 shadow-sm mt-3" style="max-width:560px">
        <div class="card-body">
            <p>Apakah Anda yakin ingin menghapus admin dengan username: <strong>{{ $admin->username }}</strong>?</p>
            <p class="text-muted small mb-3">Nama: {{ $admin->nama }} — NIP: {{ $admin->nip }} — Role: {{ $admin->rules }}</p>
            <form action="{{ route('pengaturan.akun.destroy', $admin->username) }}" method="post">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
                <a href="{{ route('pengaturan.akun') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
