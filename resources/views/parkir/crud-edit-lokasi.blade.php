@extends('layouts.admin', ['activeMenu' => 'parkir-data', 'breadcrumb' => 'Edit Lokasi'])

@section('title', 'Edit Lokasi — Parkir')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header"><h5 class="mb-0">Edit Lokasi</h5></div>
            <div class="card-body">
                @if(!empty($errors))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @if(!empty($message))
                    <div class="alert alert-success">{{ $message }}</div>
                @endif
                <form method="POST" action="{{ url('/parkir/edit-lokasi?id=' . $row->id . '&return=' . urlencode($return_url)) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi:</label>
                        <input type="text" class="form-control" name="lokasi" id="lokasi" value="{{ $lokasi }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ safe_return_url(request('return'), '/parkir/daftar-lokasi') }}" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
