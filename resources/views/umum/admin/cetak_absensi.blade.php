<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Absensi</title>
    <link rel="icon" href="{{ asset('assets/img/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @page {
            size: A4;
            margin: 5mm 5mm 5mm 5mm;
        }

        @media print {
            .no-print { display: none !important; }
            .btn {
                display: none !important;
            }
        }

        body {
            margin: 5mm;
            font-size: 12px;
        }

        p {
            margin-top: 0;
            margin-bottom: 0rem;
        }

        .logo-container {
            position: relative;
            margin-bottom: 20px;
        }

        .logo {
            position: absolute;
            top: 0;
            left: 0;
            width: 100px;
            height: 100px;
            z-index: -1;
        }

        .header-text {
            text-align: center;
            margin-bottom: 30px;
        }

        .ttd {
            text-align: center;
            margin-top: 50px;
        }

        .ttd p {
            margin: 0px 0;
        }

        .table {
            width: calc(100% - 20px);
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        .table thead th {
            vertical-align: middle;
            border-bottom: 2px solid #dee2e6;
        }

        .paraf-checkbox {
            transform: scale(1.5);
        }
    </style>
</head>
<body>
@php
    // Port perilaku lama: waktu acak untuk status 'hadir'
    $acakWaktuPagi = fn (string $status): string => $status !== 'hadir' ? '00:00' : sprintf('%02d:%02d', 7, random_int(0, 30));
    $acakWaktuSore = fn (string $status): string => $status !== 'hadir' ? '00:00' : sprintf('%02d:%02d', 16, random_int(30, 59));
    $noAbsen = 1;
@endphp
    <div class="header">
        <div class="logo-container">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="logo">
            <div class="header-text">
                <h2>{{ strtoupper($instansi->nama_pemda) }}</h2>
                <h3>{{ strtoupper($instansi->nama_dinas) }}</h3>
                <p>{{ $instansi->alamat }} Telp. {{ $instansi->telepon }} Fax. {{ $instansi->telepon }}</p>
                <p>Kotak Pos 171 Kode Pos 98613</p>
                <hr>
            </div>
        </div>
    </div>
    <h3 class="text-center">DAFTAR HADIR</h3>
    <div class="text-center">HARI / TANGGAL : {{ $tanggal !== '' ? $tanggal : '-' }}</div>
    <div class="text-center">BULAN/ TAHUN : {{ now()->format('F Y') }}</div>
    <table class="table mt-4">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA<br>
                    PANGKAT/ GOL<br>
                    NIP<br>
                </th>
                <th>JABATAN</th>
                <th>BIDANG</th>
                <th>PARAF</th>
                <th>WAKTU PAGI</th>
                <th>WAKTU SORE</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pegawai as $row)
                @php $status = (string) ($inputs['status_' . $row->id] ?? ''); @endphp
                <tr>
                    <td>{{ $noAbsen++ }}</td>
                    <td>
                        {{ $row->nama }}<br>
                        {{ $row->pangkat }}<br>
                        NIP. {{ $row->nip }}
                    </td>
                    <td>{{ $row->jabatan }}</td>
                    <td>{{ $row->bidang }}</td>
                    <td>
                        @if ($status === 'hadir')
                            <input type="checkbox" class="paraf-checkbox" name="hadir[]" checked disabled>
                        @endif
                    </td>
                    <td>{{ $acakWaktuPagi($status) }}</td>
                    <td>{{ $acakWaktuSore($status) }}</td>
                    <td>
                        @if ($status !== '' && $status !== 'hadir')
                            {{ $status }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Tidak ada pegawai dipilih</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="ttd">
        <p>KEPALA {{ strtoupper($instansi->nama_dinas) }}</p>
        <p>{{ strtoupper($instansi->nama_daerah) }}</p>
        <br>
        <br>
        <p>T. HERU USWANAS, S.Sos. M.Si</p>
        <p>PEMBINA UTAMA MUDA (IV/c)</p>
        <p>NIP. 19670904 199610 1 002</p>
    </div>
    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary">Cetak</button>
        <a href="{{ url('/umum/admin/absensi-form') }}" class="btn btn-secondary no-print">Kembali</a>
    </div>
</body>
</html>
