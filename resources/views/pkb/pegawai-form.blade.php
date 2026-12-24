@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Pegawai PKB' : 'Edit Pegawai PKB')
@section('breadcrumb', $mode === 'create' ? 'Tambah Pegawai PKB' : 'Edit Pegawai PKB')

@section('content')
@php
    // Nilai terpilih: old() > data edit > kosong. Bila tidak ada di daftar
    // pegawai (nama manual / data lama), sisipkan option agar tetap tampil.
    $selectedNama = old('nama', $mode === 'edit' ? (string) $pegawai->nama : '');
    $adaOpsi = $daftarPegawai->contains(fn ($p) => (string) $p->nama === $selectedNama);
@endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-{{ $mode === 'create' ? 'person-plus' : 'pencil-square' }} me-2"></i>{{ $mode === 'create' ? 'Tambah Pegawai Baru' : 'Edit Pegawai' }}</h5>
                    <a href="{{ url('/pkb/pegawai') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pegawai</a>
                </div>
                <div class="card-body">
                    <form action="{{ url('/pkb/proses') }}?aksi={{ $mode === 'create' ? 'simpan' : 'update' }}" method="POST">@csrf
                        @if($mode === 'edit')
                            <input type="hidden" name="id" value="{{ (int) $pegawai->id }}">
                        @endif
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pegawai</label>
                            <select class="form-select" id="nama" name="nama" data-searchable data-search-create="1"
                                    data-search-placeholder="Ketik nama / NIP / jabatan pegawai...">
                                <option value="">— Pilih atau ketik nama pegawai —</option>
                                @if($selectedNama !== '' && ! $adaOpsi)
                                    <option value="{{ $selectedNama }}" selected>{{ $selectedNama }} (di luar daftar)</option>
                                @endif
                                @foreach($daftarPegawai as $pg)
                                    <option value="{{ $pg->nama }}"
                                            data-jabatan="{{ $pg->jabatan }}"
                                            data-nip="{{ $pg->nip }}"
                                            {{ $selectedNama === (string) $pg->nama ? 'selected' : '' }}>
                                        {{ $pg->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Pilih dari data pegawai atau ketik nama baru langsung — kolom Jabatan terisi otomatis bila memilih dari daftar.</div>
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $mode === 'edit' ? $pegawai->jabatan : '' }}" placeholder="mis. Kepala UPT, Penguji Kendaraan, Administrasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi / Keterangan</label>
                            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required>{{ $mode === 'edit' ? $pegawai->deskripsi : '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Link Gambar Pegawai <small class="text-muted">(opsional, URL http/https)</small></label>
                            <input type="url" class="form-control" id="foto" name="foto"
                                   placeholder="https://example.com/foto-pegawai.jpg"
                                   value="{{ $mode === 'edit' ? (string) $pegawai->foto : '' }}">
                            <div class="form-text">Tempel link gambar (URL) foto pegawai. Kosongkan untuk tidak memakai gambar.</div>
                            <div class="mt-2" id="fotoPreviewWrap" style="display:none">
                                <img id="fotoPreview" src="" alt="Preview" class="rounded border admin-thumb" width="90" height="90">
                                <div class="form-text">Preview gambar</div>
                            </div>
                            @if($mode === 'edit' && !empty($pegawai->foto))
                                <div class="mt-2" id="fotoLamaWrap">
                                    <img id="fotoLama" src="{{ \Illuminate\Support\Str::startsWith((string) $pegawai->foto, ['http://','https://']) ? e($pegawai->foto) : asset('assets/img/trainers/' . basename((string) $pegawai->foto)) }}" alt="Foto saat ini" class="rounded border admin-thumb" width="90" height="90" onerror="this.closest('#fotoLamaWrap').style.display='none'">
                                    <div class="form-text">Foto tersimpan saat ini</div>
                                </div>
                            @endif
                        </div>
                        <hr>
                        <h6 class="text-muted">Media Sosial (opsional)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="twitter" class="form-label">Twitter (URL)</label>
                                <input type="url" class="form-control" id="twitter" name="twitter" value="{{ $mode === 'edit' ? $pegawai->twitter : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="facebook" class="form-label">Facebook (URL)</label>
                                <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $mode === 'edit' ? $pegawai->facebook : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="instagram" class="form-label">Instagram (URL)</label>
                                <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $mode === 'edit' ? $pegawai->instagram : '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">LinkedIn (URL)</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin" value="{{ $mode === 'edit' ? $pegawai->linkedin : '' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $mode === 'create' ? 'Simpan Pegawai' : 'Simpan Perubahan' }}</button>
                        <a href="{{ url('/pkb/pegawai') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var nama = document.getElementById('nama');
    var jabatan = document.getElementById('jabatan');
    var form = nama ? nama.closest('form') : null;

    // Auto-fill Jabatan/Tugas dari data-jabatan option terpilih
    // (nama ketikan manual tidak punya data-jabatan → jabatan tidak diubah).
    if (nama && jabatan) {
        nama.addEventListener('change', function () {
            var opt = nama.options[nama.selectedIndex];
            var jab = opt ? opt.getAttribute('data-jabatan') : null;
            if (jab) jabatan.value = jab;
        });
    }

    // Preview link gambar secara langsung saat URL valid http/https.
    var foto = document.getElementById('foto');
    var prevWrap = document.getElementById('fotoPreviewWrap');
    var prev = document.getElementById('fotoPreview');
    var placeholder = @json(asset('assets/img/placeholder.svg'));
    if (foto && prevWrap && prev) {
        var updatePreview = function () {
            var v = (foto.value || '').trim();
            if (/^https?:\/\//i.test(v)) {
                prev.classList.remove('img-fallback');
                prev.onerror = function () {
                    this.onerror = null;
                    this.src = placeholder;
                    this.classList.add('img-fallback');
                };
                prev.src = v;
                prevWrap.style.display = '';
            } else {
                prev.onerror = null;
                prev.classList.remove('img-fallback');
                prevWrap.style.display = 'none';
                prev.removeAttribute('src');
            }
        };
        foto.addEventListener('input', updatePreview);
        updatePreview();
    }

    // Wajib pilih/ketik nama (select asli disembunyikan Tom Select sehingga
    // atribut required bawaan bisa memicu "form control not focusable").
    if (form && nama) {
        form.addEventListener('submit', function (e) {
            if (!nama.value) {
                e.preventDefault();
                alert('Nama pegawai wajib diisi — pilih dari daftar atau ketik nama baru.');
                nama.tomselect && nama.tomselect.focus();
            }
        });
    }
})();
</script>
@endpush
