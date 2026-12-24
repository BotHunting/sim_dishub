@extends('layouts.admin')

@section('title', 'Manajemen Akun Admin')
@section('breadcrumb', 'Manajemen Akun Admin')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-people fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['total'] }}</div><div class="text-muted small">Total Akun</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-star fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['kepala'] }}</div><div class="text-muted small">Role Kepala / Admin</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person fs-5"></i></div>
                <div><div class="fs-4 fw-bold">{{ $stat['staff'] }}</div><div class="text-muted small">Role Staff</div></div>
            </div></div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Tambah Akun -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Akun Pengguna</h5></div>
                <div class="card-body">
                    <form method="post" action="{{ route('pengaturan.akun.store') }}">@csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" value="{{ old('nama') }}" required>
                            @error('nama')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip') }}" required>
                            @error('nip')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required>
                            @error('username')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            @error('confirm_password')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="rules" class="form-label">Role</label>
                            <select name="rules" id="rules" class="form-select" required>
                                <option value="">— Pilih Role —</option>
                                <option value="Staff" @selected(old('rules') === 'Staff')>Staff</option>
                                <option value="Kepala" @selected(old('rules') === 'Kepala')>Kepala</option>
                            </select>
                            @error('rules')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i>Simpan Akun</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Akun -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0">Daftar Akun Pengguna <span class="badge bg-secondary">{{ $akunList->count() }} akun</span></h5>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" id="filterRole" style="width:auto">
                                <option value="">Semua Role</option>
                                <option value="Kepala">Kepala</option>
                                <option value="Staff">Staff</option>
                            </select>
                            <input type="search" class="form-control form-control-sm" id="cariAkun" placeholder="Cari nama/username..." style="width:200px">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelAkun">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Nama &amp; NIP</th><th>Username</th><th>Role</th><th style="width:18%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            @foreach ($akunList as $i => $a)
                                @php $teksCari = mb_strtolower($a->nama . ' ' . $a->username . ' ' . $a->nip); @endphp
                                <tr data-teks="{{ $teksCari }}" data-role="{{ $a->rules }}">
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $a->nama }}</div>
                                        <div class="text-muted small">NIP: {{ $a->nip }}</div>
                                    </td>
                                    <td><code>{{ $a->username }}</code>@if ($a->username === $currentUser) <span class="badge bg-success">Anda</span>@endif</td>
                                    <td><span class="badge bg-{{ $a->rules === 'Kepala' ? 'primary' : 'secondary' }}">{{ $a->rules }}</span></td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('pengaturan.akun.edit', $a->username) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        @if ($a->username !== $currentUser)
                                            <a href="{{ route('pengaturan.akun.hapus', $a->username) }}" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></a>
                                        @else
                                            <button class="btn btn-danger btn-sm" disabled title="Tidak dapat menghapus akun sendiri"><i class="bi bi-trash"></i></button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if ($akunList->isEmpty())
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun terdaftar.</td></tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cari = document.getElementById('cariAkun');
    var role = document.getElementById('filterRole');
    function filterAkun() {
        var q = (cari.value || '').toLowerCase();
        var r = role.value || '';
        document.querySelectorAll('#tabelAkun tbody tr[data-teks]').forEach(function (tr) {
            var okQ = tr.dataset.teks.indexOf(q) !== -1;
            var okR = r === '' || tr.dataset.role === r;
            tr.style.display = (okQ && okR) ? '' : 'none';
        });
    }
    cari.addEventListener('input', filterAkun);
    role.addEventListener('change', filterAkun);
});
</script>
@endpush
@endsection
