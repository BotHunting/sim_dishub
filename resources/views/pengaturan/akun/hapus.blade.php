@extends('layouts.admin')

@section('title', 'Hapus Admin')
@section('breadcrumb', 'Hapus Admin')

@section('content')
<div class="container">
    <h2>Hapus Admin</h2>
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
