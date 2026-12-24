{{--
    Fragmen HTML: riwayat kronologis satu nomor uji (lintas 6 tabel).
    Akses: ?layanan=<key>&id=<id>  atau  ?nomor_uji=<nilai>
    Read-only, aman untuk publik (data sama dengan cek_status).
    Dirender TANPA layout — di-fetch via JS ke dalam modal.
--}}
@php
    $fmtTgl = fn ($t) => $t ? date('d-m-Y H:i', strtotime((string) $t)) : '-';
@endphp
@if($nomor_uji === '')
    <div class="alert alert-warning mb-0">Parameter tidak valid.</div>
@elseif(!$riwayat)
    <div class="alert alert-warning mb-0">Tidak ada riwayat untuk nomor uji <strong>{{ $nomor_uji }}</strong>.</div>
@else
    <p class="text-muted small mb-2">
        Riwayat pengajuan untuk nomor uji <strong>{{ $nomor_uji }}</strong> — {{ count($riwayat) }} permohonan.
    </p>
    @if($blokir !== null)
        <div class="alert alert-warning py-2 small mb-2">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>Aturan 3 bulan aktif:</strong> nomor uji ini memiliki permohonan
            <strong>{{ $blokir['layanan'] }}</strong> berstatus
            <strong>{{ strtoupper($blokir['status_verifikasi']) }}</strong>
            pada {{ date('d-m-Y', strtotime((string) $blokir['created_at'])) }}.
            Pengajuan baru hanya dapat dilakukan setelah 3 bulan (kecuali status REJECT).
        </div>
    @else
        <div class="alert alert-success py-2 small mb-2">
            <i class="bi bi-check-circle"></i>
            Nomor uji ini <strong>tidak terkunci</strong> aturan 3 bulan — pengajuan baru diizinkan.
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Nomor Kendaraan</th>
                    <th>Nama Pemilik</th>
                    <th>Nomor Surat</th>
                    <th>Status</th>
                    <th>Verifikasi Oleh</th>
                    <th>Penandatangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $i => $r)
                    @php
                        $sv = $r->status_verifikasi ?? 'pending';
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-nowrap">{{ $fmtTgl($r->created_at) }}</td>
                        <td><span class="badge bg-primary">{{ $r->layanan }}</span></td>
                        <td>{{ $r->nomor_kendaraan }}</td>
                        <td>{{ $r->nama_pemilik }}</td>
                        <td>{{ $r->nomor_surat }}</td>
                        <td>
                            {!! \App\Services\PkbService::badgeStatus($sv) !!}
                            @if(!empty($r->ditandatangani))
                                <span class="badge bg-dark"><i class="bi bi-pen"></i> TTD</span>
                            @endif
                            @if(!empty($r->alasan_status))
                                <div class="text-muted" style="font-size:.72rem">{{ $r->alasan_status }}</div>
                            @endif
                            @if(!empty($r->updated_status_at))
                                <div class="text-muted" style="font-size:.72rem">update: {{ $fmtTgl($r->updated_status_at) }}</div>
                            @endif
                        </td>
                        <td class="small">{{ $r->verified_by ?: '-' }}</td>
                        <td class="small">{{ $r->penandatangan ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
