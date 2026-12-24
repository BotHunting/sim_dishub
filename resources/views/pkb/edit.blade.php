@extends('layouts.admin')

@section('title', 'Edit ' . $label)
@section('breadcrumb', 'Edit ' . $label)

@section('content')
<main class="main">
    <section class="section">
        <div class="container" style="max-width: 760px;">
            <h3 class="mb-3">Edit {{ $label }}</h3>
            @if(!empty($error))<div class="alert alert-danger">{{ $error }}</div>@endif
            <div class="card shadow-sm"><div class="card-body">
                <form method="POST" action="{{ url('/pkb/edit') }}?layanan={{ $layanan }}&id={{ $id }}">@csrf
                    <div class="mb-3">
                        <label class="form-label">Nomor Kendaraan</label>
                        <input type="text" class="form-control" name="nomor_kendaraan" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="{{ $row['nomor_kendaraan'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Uji</label>
                        <input type="text" class="form-control" name="nomor_uji" style="text-transform:uppercase" placeholder="Contoh: 123456789012" value="{{ $row['nomor_uji'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" class="form-control" name="nama_pemilik" value="{{ $row['nama_pemilik'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ $kolom === 'tujuan' ? 'Daerah Tujuan / Asal' : ($kolom === 'rubah_bentuk_ke' ? 'Rubah Bentuk Ke' : 'Rubah Sifat Ke') }}</label>
                        <input type="text" class="form-control" name="{{ $kolom }}" value="{{ $row[$kolom] ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Surat</label>
                        <input type="text" class="form-control" name="nomor_surat" value="{{ $row['nomor_surat'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link File Google Drive</label>
                        <input type="url" class="form-control" name="link_file_gdrive" value="{{ $row['link_file_gdrive'] ?? '' }}">
                    </div>
                    <button type="submit" name="submit" value="1" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ url('/pkb/dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div></div>
        </div>
    </section>
</main>
@endsection
