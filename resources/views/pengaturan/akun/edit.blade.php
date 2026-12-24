@extends('layouts.admin')

@section('title', 'Edit Akun Admin')
@section('breadcrumb', 'Edit Akun Admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Akun Admin</h5>
                    <a href="{{ route('pengaturan.akun') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form action="{{ route('pengaturan.akun.update', $admin->username) }}" method="post">
                    @csrf @method('PUT')
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nip" class="form-label fw-semibold">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $admin->nip) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" value="{{ old('nama', $admin->nama) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $admin->username) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                                <div class="form-text">Minimal 6 karakter. Wajib diisi ulang untuk keamanan.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="rules" class="form-label fw-semibold">Role</label>
                                <select name="rules" id="rules" class="form-select" required>
                                    <option value="">— Pilih Role —</option>
                                    <option value="Staff" @selected(old('rules', $admin->rules) === 'Staff')>Staff</option>
                                    <option value="Kepala" @selected(old('rules', $admin->rules) === 'Kepala')>Kepala</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="{{ route('pengaturan.akun') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
