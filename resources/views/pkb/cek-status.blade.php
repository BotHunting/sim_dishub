@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('pkb') ? 'active' : '' }}"><a href="{{ url('/pkb') }}">Beranda</a></li>
<li class="{{ request()->is('pkb/pengajuan') ? 'active' : '' }}"><a href="{{ url('/pkb/pengajuan') }}">Pengajuan</a></li>
<li class="{{ request()->is('pkb/cek-status') ? 'active' : '' }}"><a href="{{ url('/pkb/cek-status') }}">Cek Status</a></li>
@endsection

@section('title', 'Cek Status Berkas — PKB ' . $instansi->nama_singkat . '')
@section('meta_description', 'Lacak status pengajuan rekomendasi PKB ' . $instansi->nama_singkat . ' dengan Nomor Uji atau Nomor Kendaraan.')

@php
    use App\Services\PkbService;
    $fmtTgl = fn ($t) => $t ? date('d-m-Y H:i', strtotime((string) $t)) : '-';
@endphp

@section('content')
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Cek Status Berkas</h1>
                        <p class="mb-0">Masukkan <strong>Nomor Uji</strong> atau <strong>Nomor Kendaraan</strong> untuk melihat status pengajuan rekomendasi Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container" style="max-width: 860px;">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ url('/pkb/cek-status') }}" class="row g-2">
                        <div class="col-md-10">
                            <input type="text" class="form-control form-control-lg" name="q" value="{{ $keyword }}" placeholder="Contoh: 001/PKB/X/2025 atau B 1234 ABC" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-search"></i> Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            @if($searched)
                @if(!$hasil)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Tidak ditemukan pengajuan dengan kata kunci <strong>{{ $keyword }}</strong>. Periksa kembali Nomor Uji/Kendaraan Anda.
                    </div>
                @else
                    <p class="text-muted">Ditemukan {{ count($hasil) }} data untuk <strong>{{ $keyword }}</strong>:</p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover bg-white">
                            <thead class="table-light">
                                <tr>
                                    <th>Layanan</th>
                                    <th>Nomor Uji</th>
                                    <th>Nomor Kendaraan</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nomor Surat</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Status</th>
                                    <th style="width:90px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hasil as $row)
                                    @php
                                        $sv = $row['status_verifikasi'] ?? 'pending';
                                        if ($sv === 'approve' && !empty($row['ditandatangani'])) {
                                            $badge = '<span class="badge bg-dark"><i class="bi bi-pen"></i> Disetujui &amp; Ditandatangani</span>';
                                        } elseif ($sv === 'approve') {
                                            $badge = '<span class="badge bg-info text-dark">Disetujui — Menunggu Tanda Tangan</span>';
                                        } else {
                                            $badge = PkbService::badgeStatus($sv);
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $row['layanan'] }}</td>
                                        <td><strong>{{ $row['nomor_uji'] }}</strong></td>
                                        <td>{{ $row['nomor_kendaraan'] }}</td>
                                        <td>{{ $row['nama_pemilik'] }}</td>
                                        <td>{{ $row['nomor_surat'] }}</td>
                                        <td>{{ $fmtTgl($row['created_at']) }}</td>
                                        <td>
                                            {!! $badge !!}
                                            @if(!empty($row['alasan_status']))
                                                <div class="text-muted small mt-1">{{ $row['alasan_status'] }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-info btn-sm" title="Riwayat Nomor Uji"
                                                data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                onclick="pkbRiwayat(this)"><i class="bi bi-clock-history"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i>
                        <strong>Pending</strong> = menunggu verifikasi petugas ·
                        <strong>Approve</strong> = disetujui, menunggu tanda tangan Kepala ·
                        <strong>Ditandatangani</strong> = dokumen rekomendasi siap diterbitkan ·
                        <strong>Reject</strong> = ditolak (lihat alasan di kolom Status).
                    </div>
                @endif
            @endif

            <div class="text-center mt-4">
                <a href="{{ url('/pkb/pengajuan') }}" class="btn btn-outline-primary"><i class="bi bi-plus-circle"></i> Buat Pengajuan Baru</a>
            </div>
        </div>
    </section>

<!-- Modal riwayat nomor uji -->
<div class="modal fade" id="modalRiwayat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clock-history me-1"></i> Riwayat Nomor Uji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="isiRiwayat">
                <div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>
            </div>
        </div>
    </div>
</div>
<script>
function pkbRiwayat(btn) {
    var isi = document.getElementById('isiRiwayat');
    isi.innerHTML = '<div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>';
    var url = '{{ url('/pkb/riwayat') }}?layanan=' + encodeURIComponent(btn.dataset.layanan) + '&id=' + encodeURIComponent(btn.dataset.id);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRiwayat')).show();
    fetch(url).then(function (r) { return r.text(); }).then(function (html) {
        isi.innerHTML = html;
    }).catch(function () {
        isi.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat riwayat.</div>';
    });
}
</script>
@endsection
