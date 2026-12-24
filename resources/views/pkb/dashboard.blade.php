@extends('layouts.admin')

@section('title', $mode_label)
@section('breadcrumb', $mode_label)

@php
    use App\Services\PkbService;
    $fmtTgl = fn ($t) => $t ? date('d-m-Y H:i', strtotime((string) $t)) : '-';

    $kartu = [
        ['Mutasi',          $stat['mutasi_masuk'] + $stat['mutasi_keluar'], 'mutasi',       'bi-arrow-left-right', '#5578ff', null],
        ['Numpang Uji',     $stat['numpanguji_masuk'] + $stat['numpanguji_keluar'], 'numpang', 'bi-truck', '#47aeff', null],
        ['Rubah Bentuk',    $stat['rubah_bentuk'], 'rubah_bentuk', 'bi-tools', '#ffbb2c', null],
        ['Rubah Sifat',     $stat['rubah_sifat'],  'rubah_sifat',  'bi-gear',  '#e361ff', null],
        ['Pegawai PKB',     $stat['pegawai_pkb'],  '',             'bi-people', '#2ecc71', '/pkb/pegawai'],
        ['Total Pengajuan', array_sum($stat) - $stat['pegawai_pkb'], '', 'bi-inboxes', '#e80368', null],
    ];
@endphp

@section('content')
<main>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $mode === 'ttd' ? 'Permohonan Siap Ditandatangani' : ($mode === 'selesai' ? 'Permohonan Sudah Ditandatangani' : 'Dashboard PKB') }}</h1>
            <p class="text-muted mb-0">Panel pengelolaan rekomendasi PKB — {{ $username }} ({{ ucfirst($rules) }})</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/pkb') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Portal Publik PKB
            </a>
        </div>
    </div>

    <section class="section">
        <div class="container">

            @php $st = request('status', ''); @endphp
            @if($st === 'deleted')
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Data berhasil dihapus.</div>
            @elseif($st === 'updated')
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Data berhasil diperbarui.</div>
            @elseif($st === 'ok')
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Status berhasil diperbarui.</div>
            @elseif($st === 'ttd')
                <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i>Dokumen berhasil ditandatangani.</div>
            @elseif($st === 'penandatangan_wajib')
                <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-1"></i>Pegawai penandatangan wajib dipilih.</div>
            @elseif($st === 'error')
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-1"></i>Gagal memproses. Silakan coba lagi.</div>
            @elseif($st === 'alasan_wajib')
                <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-1"></i>Alasan wajib diisi untuk status Reject.</div>
            @elseif($st === 'invalid' || $st === 'notfound')
                <div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-1"></i>Parameter tidak valid.</div>
            @endif

            <!-- Mode toggle -->
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ url('/pkb/dashboard') . ($filter !== '' ? '?layanan=' . urlencode($filter) : '') }}"
                   class="btn btn-sm {{ $mode === '' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-inboxes me-1"></i> Antrean Operasional
                </a>
                <a href="{{ url('/pkb/dashboard') . ($filter !== '' ? '?layanan=' . urlencode($filter) . '&' : '?') }}mode=ttd"
                   class="btn btn-sm {{ $mode === 'ttd' ? 'btn-warning' : 'btn-outline-warning' }}">
                    <i class="bi bi-pen me-1"></i> Siap Ditandatangani
                    <span class="badge {{ $mode === 'ttd' ? 'bg-dark' : 'bg-secondary' }}">{{ $stat_ttd['siap'] }}</span>
                </a>
                <a href="{{ url('/pkb/dashboard') . ($filter !== '' ? '?layanan=' . urlencode($filter) . '&' : '?') }}mode=selesai"
                   class="btn btn-sm {{ $mode === 'selesai' ? 'btn-dark' : 'btn-outline-dark' }}">
                    <i class="bi bi-check2-all me-1"></i> Sudah Ditandatangani
                    <span class="badge {{ $mode === 'selesai' ? 'bg-light text-dark' : 'bg-secondary' }}">{{ $stat_ttd['selesai'] }}</span>
                </a>
            </div>

            <!-- Kartu statistik (klik untuk filter) -->
            <div class="row g-3 mb-4">
                @foreach($kartu as [$label, $nilai, $layanan, $icon, $warna, $url])
                    @php
                        $url ??= $layanan !== ''
                            ? url('/pkb/dashboard') . '?layanan=' . $layanan . ($mode !== '' ? '&mode=' . $mode : '')
                            : url('/pkb/dashboard') . ($mode !== '' ? '?mode=' . $mode : '');
                        $aktif = $layanan !== ''
                            ? ($filter === $layanan || ($layanan === 'numpang' && $filter === 'numpanguji') || ($layanan === 'rubah_bentuk' && str_starts_with($filter, 'rubah')))
                            : ($filter === '' && $mode === '');
                    @endphp
                    <div class="col-6 col-lg-2">
                        <a href="{{ $url }}" class="text-decoration-none">
                            <div class="card border h-100 text-center p-3 {{ $aktif ? 'border-primary' : '' }}">
                                <i class="bi {{ $icon }}" style="font-size:1.8rem;color:{{ $warna }}"></i>
                                <div class="fs-3 fw-bold mt-1">{{ $nilai }}</div>
                                <div class="text-muted small">{{ $label }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Navigasi cepat -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Manajemen Sub-Modul</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ url('/pkb/pengajuan') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-circle"></i> Form Pengajuan</a>
                        <a href="{{ url('/pkb/cek-status') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Cek Status Publik</a>
                        <a href="{{ url('/pkb/pegawai') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people"></i> Pegawai PKB</a>
                    </div>
                </div>
            </div>

            <!-- Antrean pengajuan -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h5 class="card-title mb-0">
                            {{ $mode === 'ttd' ? 'Antrean Siap Ditandatangani' : ($mode === 'selesai' ? 'Data Sudah Ditandatangani' : 'Antrean Pengajuan') }}
                            <span class="badge bg-secondary">{{ count($antrean) }}</span>
                        </h5>
                        <input type="search" id="cariAntrean" class="form-control form-control-sm" placeholder="Cari nomor uji / plat / nama / surat..." style="width:280px">
                        @php
                            $eksporQs = array_filter([
                                'layanan' => $filter !== '' ? $filter : null,
                                'mode'    => $mode !== '' ? $mode : null,
                                'ekspor'  => 'csv',
                            ]);
                        @endphp
                        <a href="{{ url('/pkb/dashboard') . '?' . http_build_query($eksporQs) }}"
                           class="btn btn-sm btn-outline-success" title="Ekspor CSV sesuai filter aktif"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
                    </div>
                    <ul class="nav nav-pills gap-2 mb-3">
                        @foreach($pills as $key => $label)
                            <li class="nav-item">
                                @php
                                    $pillQs = [];
                                    if ($key !== '') $pillQs['layanan'] = $key;
                                    if ($mode !== '') $pillQs['mode'] = $mode;
                                @endphp
                                <a class="nav-link btn-sm py-1 {{ $filter === $key ? 'active' : '' }}"
                                   href="{{ url('/pkb/dashboard') . ($pillQs ? '?' . http_build_query($pillQs) : '') }}">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle" id="tabelAntrean">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th>Nomor Uji</th>
                                    <th>Nomor Kendaraan</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nomor Surat</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($antrean as $row)
                                    @php $sv = $row['status_verifikasi'] ?? 'pending'; @endphp
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $row['layanan'] }}</span></td>
                                        <td>{{ $row['nomor_uji'] }}</td>
                                        <td>{{ $row['nomor_kendaraan'] }}</td>
                                        <td>{{ $row['nama_pemilik'] }}</td>
                                        <td>{{ $row['nomor_surat'] }}</td>
                                        <td>
                                            {!! PkbService::badgeStatus($sv) !!}
                                            @if(!empty($row['ditandatangani']))
                                                <span class="badge bg-dark"><i class="bi bi-pen"></i> {{ $mode === 'selesai' ? 'Sudah Ditandatangani' : 'Ditandatangani' }}</span>
                                            @endif
                                            @if(!empty($row['alasan_status']))
                                                <div class="text-muted small mt-1" style="max-width:220px">{{ $row['alasan_status'] }}</div>
                                            @endif
                                            @if(!empty($row['penandatangan']))
                                                <div class="text-muted" style="font-size:.72rem"><i class="bi bi-person-badge"></i> Ditandatangani oleh: <strong>{{ $row['penandatangan'] }}</strong></div>
                                            @endif
                                            @if(!empty($row['verified_by']))
                                                <div class="text-muted" style="font-size:.72rem">oleh {{ $row['verified_by'] }}{{ !empty($row['updated_status_at']) ? ' · ' . $fmtTgl($row['updated_status_at']) : '' }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $fmtTgl($row['created_at']) }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ url('/pkb/cetak') }}?layanan={{ $row['layanan_key'] }}&id={{ (int) $row['id'] }}" class="btn btn-success btn-sm" title="Cetak Surat Rekomendasi (PDF)" target="_blank"><i class="bi bi-printer"></i></a>
                                            <button type="button" class="btn btn-info btn-sm" title="Riwayat Nomor Uji"
                                                data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                data-nomor="{{ $row['nomor_uji'] }}"
                                                onclick="pkbRiwayat(this)"><i class="bi bi-clock-history"></i></button>
                                            @if($mode !== 'selesai')
                                                <a href="{{ url('/pkb/edit') }}?layanan={{ $row['layanan_key'] }}&id={{ (int) $row['id'] }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <form method="POST" action="{{ url('/pkb/hapus') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="layanan" value="{{ $row['layanan_key'] }}">
                                                    <input type="hidden" name="id" value="{{ (int) $row['id'] }}">
                                                    <input type="hidden" name="kembali" value="{{ $kembali }}">
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endif
                                            @if($mode === 'ttd')
                                                <button type="button" class="btn btn-dark btn-sm" title="Setujui & Tandatangani"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'ttd')"><i class="bi bi-pen"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Kembalikan / Reject"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-arrow-counterclockwise"></i></button>
                                            @elseif($mode === 'selesai')
                                                <button type="button" class="btn btn-outline-warning btn-sm" title="Kembalikan ke Pending"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'pending')"><i class="bi bi-arrow-counterclockwise"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Reject"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-x-lg"></i></button>
                                            @else
                                                <button type="button" class="btn btn-success btn-sm" title="Approve"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'approve')"><i class="bi bi-check-lg"></i></button>
                                                <button type="button" class="btn btn-outline-warning btn-sm" title="Kembalikan ke Pending"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'pending')"><i class="bi bi-clock-history"></i></button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" title="Reject"
                                                    data-layanan="{{ $row['layanan_key'] }}" data-id="{{ (int) $row['id'] }}"
                                                    data-info="{{ $row['nomor_uji'] . ' — ' . $row['nama_pemilik'] }}"
                                                    onclick="pkbStatus(this, 'reject')"><i class="bi bi-x-lg"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data{{ $mode === 'ttd' ? ' siap ditandatangani' : ($mode === 'selesai' ? ' yang sudah ditandatangani' : '') }}.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- Modal aksi status tunggal -->
<div class="modal fade" id="modalStatusPkb" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ url('/pkb/status') }}" id="formStatusPkb">@csrf
                <input type="hidden" name="layanan" id="fs_layanan">
                <input type="hidden" name="id" id="fs_id">
                <input type="hidden" name="status" id="fs_status">
                <input type="hidden" name="aksi" id="fs_aksi">
                <input type="hidden" name="kembali" value="{{ $kembali }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="msTitle">Ubah Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="msIdentitas"></p>
                    <div id="msPenandatanganWrap" class="mb-3">
                        <label for="fs_penandatangan" class="form-label fw-semibold">Pegawai yang Menandatangani <span class="text-danger">*</span></label>
                        @if($daftar_penandatangan)
                            <select class="form-select" name="penandatangan" id="fs_penandatangan" required>
                                <option value="">— Pilih Pegawai —</option>
                                @foreach($daftar_penandatangan as $pg)
                                    <option value="{{ $pg['nama'] }}">{{ $pg['nama'] }}{{ $pg['jabatan'] !== '' ? ' — ' . $pg['jabatan'] : '' }}{{ $pg['nip'] !== '' ? ' (NIP ' . $pg['nip'] . ')' : '' }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" class="form-control" name="penandatangan" id="fs_penandatangan" maxlength="150" placeholder="Nama pegawai penandatangan" required>
                        @endif
                        <div class="form-text">Nama ini akan tercetak pada dokumen rekomendasi.</div>
                    </div>
                    <div id="msAlasanWrap">
                        <label for="fs_alasan" class="form-label fw-semibold" id="msAlasanLabel">Catatan / Alasan</label>
                        <textarea class="form-control" name="alasan" id="fs_alasan" rows="3"></textarea>
                        <div class="form-text" id="msAlasanHelp"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="msSubmit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cari = document.getElementById('cariAntrean');
    cari.addEventListener('input', function () {
        var q = cari.value.toLowerCase();
        document.querySelectorAll('#tabelAntrean tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
        });
    });

    var LABEL = {
        approve:  ['Setujui (Approve)', 'btn-success', 'Catatan persetujuan (opsional):'],
        pending:  ['Kembalikan ke Pending', 'btn-outline-warning', 'Catatan (opsional):'],
        reject:   ['Tolak (Reject)', 'btn-outline-danger', 'Alasan penolakan (wajib diisi):'],
        ttd:      ['Setujui & Tandatangani', 'btn-dark', 'Catatan tanda tangan (opsional):']
    };

    window.pkbStatus = function (btn, mode) {
        var d = btn.dataset;
        document.getElementById('fs_layanan').value = d.layanan;
        document.getElementById('fs_id').value = d.id;
        document.getElementById('fs_status').value = mode === 'ttd' ? 'approve' : mode;
        document.getElementById('fs_aksi').value = mode === 'ttd' ? 'ttd' : '';
        document.getElementById('msIdentitas').textContent = d.info || '';

        var penWrap = document.getElementById('msPenandatanganWrap');
        penWrap.style.display = (mode === 'ttd') ? '' : 'none';
        var penField = document.getElementById('fs_penandatangan');
        penField.required = (mode === 'ttd');
        penField.value = '';

        var cfg = LABEL[mode] || LABEL.pending;
        document.getElementById('msTitle').textContent = cfg[0];
        var submit = document.getElementById('msSubmit');
        submit.className = 'btn ' + cfg[1];
        submit.textContent = cfg[0];
        document.getElementById('msAlasanLabel').textContent = cfg[2];
        document.getElementById('msAlasanHelp').textContent = mode === 'reject'
            ? 'Alasan ini akan tampil kepada pemohon di halaman Cek Status.' : '';
        document.getElementById('fs_alasan').value = '';
        document.getElementById('fs_alasan').required = (mode === 'reject');

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalStatusPkb')).show();
    };

    window.pkbRiwayat = function (btn) {
        var isi = document.getElementById('isiRiwayat');
        isi.innerHTML = '<div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>';
        var url = '{{ url('/pkb/riwayat') }}?layanan=' + encodeURIComponent(btn.dataset.layanan) + '&id=' + encodeURIComponent(btn.dataset.id);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRiwayat')).show();
        fetch(url).then(function (r) { return r.text(); }).then(function (html) {
            isi.innerHTML = html;
        }).catch(function () {
            isi.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat riwayat.</div>';
        });
    };

    document.getElementById('formStatusPkb').addEventListener('submit', function (ev) {
        if (document.getElementById('fs_status').value === 'reject' && document.getElementById('fs_alasan').value.trim() === '') {
            ev.preventDefault();
            document.getElementById('fs_alasan').classList.add('is-invalid');
            alert('Alasan penolakan wajib diisi.');
            return;
        }
        if (document.getElementById('fs_aksi').value === 'ttd' && document.getElementById('fs_penandatangan').value.trim() === '') {
            ev.preventDefault();
            alert('Pegawai penandatangan wajib dipilih.');
            return;
        }
    });
});
</script>
@endpush
@endsection
