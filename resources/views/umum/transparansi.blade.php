@extends('layouts.public')

@section('module_nav')
<li class="{{ request()->is('umum') ? 'active' : '' }}"><a href="{{ url('/umum') }}">Beranda</a></li>
<li class="{{ request()->is('umum/pelayanan') ? 'active' : '' }}"><a href="{{ url('/umum/pelayanan') }}">Pelayanan Masyarakat</a></li>
<li class="{{ request()->is('umum/transparansi') ? 'active' : '' }}"><a href="{{ url('/umum/transparansi') }}">Transparansi Data</a></li>
<li class="{{ request()->is('publik/kontak') ? 'active' : '' }}"><a href="{{ url('/publik/kontak') }}">Kontak</a></li>
@endsection

@section('title', 'Data Publik & Transparansi — ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . '')
@section('meta_description', 'Rekapitulasi data terbuka ' . $instansi->nama_dinas . ' ' . $instansi->nama_daerah . ' — kepegawaian, struktur jabatan, aset/inventaris, dan statistik pelayanan.')

@section('content')
    <!-- Hero dengan gambar latar -->
    <section class="hero section">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" class="hero-banner-img" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100">Data Publik &amp; Transparansi</h2>
            <p data-aos="fade-up" data-aos-delay="200">Rekapitulasi data terbuka {{ $instansi->nama_dinas . ' ' . $instansi->nama_daerah }} — kepegawaian, struktur jabatan, aset/inventaris, dan statistik pelayanan. Seluruh data bersifat <strong>read-only</strong>.</p>
        </div>
    </section><!-- /Hero -->

    <!-- Statistik Ringkas -->
    <section class="section counts">
        <div class="container" data-aos="fade-up">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_pegawai }}" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Total Pegawai</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="{{ (int) $stat_pelayanan['total'] }}" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Pengajuan Pelayanan</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="{{ (int) $stat_pelayanan['approved'] }}" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Pelayanan Selesai</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="{{ (int) $total_inventaris }}" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Jenis Aset Tercatat</p>
                </div></div>
            </div>
        </div>
    </section>

    <!-- Tabs Konten -->
    <section class="section">
        <div class="container">
            <ul class="nav nav-tabs mb-4" id="tabTransparansi" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-stat-tab" data-bs-toggle="tab" data-bs-target="#tab-stat" type="button" role="tab">Statistik &amp; Pegawai</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-jabatan-tab" data-bs-toggle="tab" data-bs-target="#tab-jabatan" type="button" role="tab">Struktur Jabatan &amp; Anjab</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-inventaris-tab" data-bs-toggle="tab" data-bs-target="#tab-inventaris" type="button" role="tab">Aset &amp; Inventaris</button>
                </li>
            </ul>
            <div class="tab-content" id="tabTransparansiContent">

                <!-- Tab 1: Statistik & Pegawai per Bidang -->
                <div class="tab-pane fade show active" id="tab-stat" role="tabpanel">
                    <div class="row gy-4 mb-4">
                        <div class="col-md-6">
                            <h4>Pengajuan Pelayanan Masyarakat</h4>
                            <ul>
                                <li>Total masuk: <strong>{{ (int) $stat_pelayanan['total'] }}</strong></li>
                                <li>Diproses: <strong>{{ (int) $stat_pelayanan['pending'] }}</strong></li>
                                <li>Selesai/Disetujui: <strong>{{ (int) $stat_pelayanan['approved'] }}</strong></li>
                                <li>Ditolak: <strong>{{ (int) $stat_pelayanan['rejected'] }}</strong></li>
                            </ul>
                            <p><a href="{{ url('/umum/tambah-pelayanan') }}">Ajukan layanan baru</a> · <a href="{{ url('/publik/transparansi') }}">Statistik lintas modul</a></p>
                        </div>
                        <div class="col-md-6">
                            <h4>SPT / Pengawasan</h4>
                            <ul>
                                <li>Total: <strong>{{ (int) $stat_pengawasan['total'] }}</strong></li>
                                <li>Selesai/Disetujui: <strong>{{ (int) $stat_pengawasan['approved'] }}</strong></li>
                            </ul>
                        </div>
                    </div>
                    <h4>Pegawai per Bidang</h4>
                    <div class="row gy-4">
                        @foreach($pegawai_per_bidang as $p)
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="icon-box text-center">
                                <h4>{{ (int) $p->total }}</h4>
                                <p>{{ $p->bidang }}</p>
                            </div>
                        </div>
                        @endforeach
                        @if($pegawai_per_bidang->isEmpty())
                        <div class="col-12"><p class="text-muted">Belum ada data pegawai.</p></div>
                        @endif
                    </div>
                </div>

                <!-- Tab 2: Struktur Jabatan & Anjab -->
                <div class="tab-pane fade" id="tab-jabatan" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" id="filterJabatan" class="form-control" placeholder="Cari jabatan / seksi...">
                        </div>
                        <div class="col-md-4">
                            <select id="filterBidang" class="form-select">
                                <option value="">Semua Bidang</option>
                                @foreach($daftar_bidang as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle" id="tabelJabatan">
                            <thead><tr><th>Bidang</th><th>Seksi</th><th>Jabatan</th><th>Jumlah Pegawai</th><th>Anjab</th></tr></thead>
                            <tbody>
                            @foreach($struktur_jabatan as $j)
                                <tr data-bidang="{{ $j->bidang }}" data-teks="{{ mb_strtolower($j->nama_jabatan . ' ' . $j->seksi . ' ' . $j->bidang) }}">
                                    <td>{{ $j->bidang }}</td>
                                    <td>{{ $j->seksi }}</td>
                                    <td>{{ $j->nama_jabatan }}</td>
                                    <td>{{ (int) $j->jumlah_pegawai }}</td>
                                    <td class="cell-anjab">
                                        @if(!empty($j->anjab))
                                            @if(preg_match('#^https?://#i', $j->anjab))
                                                <a href="{{ $j->anjab }}" target="_blank" rel="noopener">Lihat Dokumen</a>
                                            @elseif(in_array(basename($j->anjab), $anjab_files, true))
                                                <a href="{{ url('/umum/templates/anjab/' . rawurlencode(basename($j->anjab))) }}" target="_blank" rel="noopener">Lihat Dokumen</a>
                                            @else
                                                <span class="text-muted" title="Berkas belum diunggah">Belum tersedia</span>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if($struktur_jabatan->isEmpty())
                                <tr><td colspan="5" class="text-muted">Belum ada data jabatan.</td></tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Aset & Inventaris -->
                <div class="tab-pane fade" id="tab-inventaris" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead><tr><th>No. Inventaris</th><th>Nama Barang</th><th>Jumlah</th><th>Kondisi</th><th>Tahun</th></tr></thead>
                            <tbody>
                            @foreach($inventaris as $b)
                                <tr>
                                    <td>{{ $b->nomor_inventaris }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>{{ (int) $b->jumlah }}</td>
                                    <td>{{ $b->kondisi }}</td>
                                    <td>{{ $b->tahun }}</td>
                                </tr>
                            @endforeach
                            @if($inventaris->isEmpty())
                                <tr><td colspan="5" class="text-muted">Belum ada data inventaris.</td></tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('filterJabatan');
    var select = document.getElementById('filterBidang');
    var rows = document.querySelectorAll('#tabelJabatan tbody tr[data-bidang]');
    function filterTable() {
        var q = (input.value || '').toLowerCase();
        var b = select.value;
        rows.forEach(function (tr) {
            var okBidang = !b || tr.dataset.bidang === b;
            var okTeks = !q || tr.dataset.teks.indexOf(q) !== -1;
            tr.style.display = (okBidang && okTeks) ? '' : 'none';
        });
    }
    if (input) input.addEventListener('input', filterTable);
    if (select) select.addEventListener('change', filterTable);
});
</script>
@endpush
