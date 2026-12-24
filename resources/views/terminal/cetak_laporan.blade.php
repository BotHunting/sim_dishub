<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Pendapatan Terminal — {{ $periode }}</title>
<link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/png">
<style>
    @page { size: A4 landscape; margin: 12mm; }
    * { box-sizing: border-box; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        color: #1f2937;
        margin: 0;
        padding: 16px;
        background: #f3f4f6;
        font-size: 11pt;
    }
    .sheet {
        max-width: 297mm;
        margin: 0 auto;
        background: #fff;
        padding: 10mm 12mm;
        box-shadow: 0 2px 10px rgba(0,0,0,.08);
    }
    .kop { text-align: center; border-bottom: 3px double #1f2937; padding-bottom: 10px; margin-bottom: 14px; }
    .kop h1 { font-size: 15pt; margin: 0; letter-spacing: .5px; }
    .kop h2 { font-size: 11pt; margin: 4px 0 0; font-weight: 600; color: #374151; }
    .kop .alamat { font-size: 9pt; color: #6b7280; margin-top: 4px; }
    .judul { text-align: center; margin: 12px 0 4px; }
    .judul h3 { font-size: 12pt; margin: 0; text-transform: uppercase; letter-spacing: .5px; }
    .meta { display: flex; justify-content: space-between; font-size: 10pt; color: #374151; margin-bottom: 10px; }
    .meta span b { color: #111827; }
    table.laporan { width: 100%; border-collapse: collapse; }
    table.laporan th, table.laporan td {
        border: 1px solid #374151;
        padding: 5px 6px;
        font-size: 9pt;
        text-align: center;
        vertical-align: middle;
    }
    table.laporan thead th { background: #e5e7eb; font-weight: 700; }
    table.laporan tbody tr:nth-child(even) td { background: #f9fafb; }
    table.laporan tfoot td, table.laporan tfoot th { font-weight: 700; background: #f3f4f6; }
    .ttd { display: flex; justify-content: flex-end; margin-top: 24px; }
    .ttd .isi { text-align: center; font-size: 10pt; }
    .ttd .isi .nama { font-weight: 700; text-decoration: underline; margin-top: 64px; }
    .ttd .isi .nip { margin-top: 2px; }
    .no-print { margin-top: 18px; text-align: center; }
    .no-print button, .no-print a {
        padding: 9px 26px; border-radius: 6px; border: none; cursor: pointer;
        font-size: 11pt; text-decoration: none; margin: 0 6px;
    }
    .no-print button { background: #1d4ed8; color: #fff; }
    .no-print a { background: #6b7280; color: #fff; }
    @media print {
        body { background: #fff; padding: 0; }
        .sheet { box-shadow: none; max-width: none; padding: 0; }
        .no-print { display: none !important; }
        tr { page-break-inside: avoid; }
    }
</style>
</head>
<body>
@php
    $petugas_jabatan = $petugas_data->jabatan ?? null;
    $petugas_terminal = $petugas_data->jadwal_kerja ?? null;
    $petugas_nama    = $petugas_data->nama ?? null;
    $petugas_nip     = $petugas_data->nip ?? null;
@endphp
<div class="sheet">
    <div class="kop">
        <h1>{{ strtoupper($instansi->nama_pemda) }}</h1>
        <h2>{{ strtoupper($instansi->nama_dinas) }}</h2>
        <div class="alamat">{{ $instansi->alamat . ', ' . $instansi->kode_pos }} &nbsp;|&nbsp; Telp. {{ $instansi->telepon }}</div>
    </div>

    <div class="judul"><h3>Laporan Pendapatan Terminal</h3></div>
    <div class="meta">
        <span>Periode: <b>{{ $periode }}</b>@if($asal_terminal !== '') &nbsp;—&nbsp; Terminal: <b>{{ $asal_terminal }}</b>@endif</span>
        <span>Dicetak: <b>{{ now()->format('d/m/Y H:i') }}</b></span>
    </div>

    <table class="laporan">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th>Nomor Kendaraan</th>
                <th>Jenis Angkutan</th>
                <th>Trayek</th>
                <th>Waktu Kedatangan</th>
                <th>Penumpang Masuk</th>
                <th>Waktu Keberangkatan</th>
                <th>Penumpang Keluar</th>
                <th>Tujuan Terminal</th>
                <th style="width:14%">Retribusi</th>
            </tr>
        </thead>
        <tbody>
        @if($rows->isEmpty())
            <tr><td colspan="10">Tidak ada data pendapatan untuk periode ini.</td></tr>
        @else
            @foreach($rows as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->nomor_kendaraan }}</td>
                <td>{{ $row->jenis_angkutan ?? '-' }}</td>
                <td>{{ $row->trayek }}</td>
                <td>{{ $row->waktu_kedatangan }}</td>
                <td>{{ (int) $row->jumlah_penumpang_masuk }}</td>
                <td>{{ $row->waktu_keberangkatan }}</td>
                <td>{{ (int) $row->jumlah_penumpang_keluar }}</td>
                <td>{{ $row->tujuan_terminal }}</td>
                <td style="text-align:right">Rp {{ number_format((float) $row->retribusi, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right">Total</td>
                <td>{{ number_format($total_penumpang, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td style="text-align:right">Rp {{ number_format($total_retribusi, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd">
        <div class="isi">
            <div>{{ $petugas_jabatan ?: '____________________' }}@if($petugas_terminal)<br>{{ $petugas_terminal }}@endif</div>
            <div class="nama">{{ $petugas_nama ?: '____________________' }}</div>
            <div class="nip">NIP. {{ $petugas_nip ?: '____________________' }}</div>
        </div>
    </div>
</div>
<div class="no-print">
    <button type="button" onclick="window.print()">Cetak Laporan</button>
    <a href="{{ url('/terminal/laporan') }}">Kembali</a>
</div>
</body>
</html>
