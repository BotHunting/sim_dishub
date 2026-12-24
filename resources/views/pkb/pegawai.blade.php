@extends('layouts.admin')

@section('title', 'Data Pegawai PKB')
@section('breadcrumb', 'Data Pegawai PKB')

@php
    $warnaJabatan = function (string $jabatan): string {
        $j = strtolower($jabatan);
        if (str_contains($j, 'pensiun')) return 'secondary';
        if (str_contains($j, 'kepala') || str_contains($j, 'kadis') || str_contains($j, 'upt')) return 'primary';
        if (str_contains($j, 'penguji') || str_contains($j, ' teknisi') || str_contains($j, 'teknis')) return 'success';
        if (str_contains($j, 'administrasi') || str_contains($j, 'tata usaha') || str_contains($j, 'tu')) return 'info text-dark';
        return 'warning text-dark';
    };
    // foto bisa berupa URL http(s) (input link gambar) atau nama file lokal legacy
    $resolveFoto = function ($foto) {
        $foto = trim((string) $foto);
        if ($foto === '') return '';
        if (preg_match('~^https?://~i', $foto)) return $foto;
        return is_file(public_path('assets/img/trainers/' . basename($foto)))
            ? asset('assets/img/trainers/' . basename($foto)) : '';
    };
@endphp

@section('content')
<div class="container-fluid">
    @if(!empty($flash_success))
        <div class="alert alert-success alert-dismissible fade show">{{ $flash_success }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(!empty($flash_error))
        <div class="alert alert-danger alert-dismissible fade show">{{ $flash_error }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Daftar Pegawai &amp; Penguji {{ $instansi->nama_singkat }}</h5>
                <span class="badge bg-primary">{{ $pegawai->count() }} Pegawai</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ safe_return_url(request('return'), '/pkb/dashboard') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                <input type="search" id="filterPegawai" class="form-control form-control-sm" placeholder="Cari nama / jabatan..." style="max-width:220px">
                <a href="{{ url('/pkb/tambah-pegawai') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pegawai</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelPegawai">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">No</th>
                            <th style="width:8%">Foto</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan / Tugas</th>
                            <th style="width:14%" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($pegawai as $i => $p)
                        @php
                            $fotoUrl = $resolveFoto($p->foto);
                            $inisial  = mb_strtoupper(mb_substr(trim((string) $p->nama), 0, 1));
                        @endphp
                        <tr data-teks="{{ mb_strtolower($p->nama . ' ' . $p->jabatan) }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if($fotoUrl !== '')
                                    <img src="{{ $fotoUrl }}" alt="" class="foto-pegawai-sm border" onerror="this.onerror=null;this.src='{{ asset('assets/img/placeholder.svg') }}';this.classList.add('img-fallback');">
                                @else
                                    <span class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:45px;height:45px">{{ $inisial }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $p->nama }}</div>
                                <div class="text-muted small text-truncate" style="max-width:280px">{{ $p->deskripsi }}</div>
                            </td>
                            <td><span class="badge bg-{{ $warnaJabatan((string) $p->jabatan) }}">{{ $p->jabatan }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ url('/pkb/edit-pegawai') }}?id={{ (int) $p->id }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ url('/pkb/proses') }}?aksi=hapus" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pegawai ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ (int) $p->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($pegawai->isEmpty())
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pegawai.</td></tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('filterPegawai');
    var rows = document.querySelectorAll('#tabelPegawai tbody tr[data-teks]');
    if (input) {
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            rows.forEach(function (tr) {
                tr.style.display = tr.dataset.teks.indexOf(q) === -1 ? 'none' : '';
            });
        });
    }
});
</script>
@endpush
@endsection
