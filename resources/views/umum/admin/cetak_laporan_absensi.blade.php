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
    <div class="header">
        <div class="logo-container">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="logo">
            <div class="header-text">
                <h2>PEMERINTAH KABUPATEN FAKFAK</h2>
                <h3>DINAS PERHUBUNGAN</h3>
                <p>Jl. Imam Bonjol No. 1 Telp. (0956) 22214 Fax. (0956) 222218</p>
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
            @php $noAbsen = 1; @endphp
            @forelse ($riwayat as $row)
                <tr>
                    <td>{{ $noAbsen++ }}</td>
                    <td>
                        {{ $row->nama }}<br>
                        {{ $row->pangkat ?? '' }}<br>
                        NIP. {{ $row->nip ?? '' }}
                    </td>
                    <td>{{ $row->jabatan }}</td>
                    <td>{{ $row->bidang }}</td>
                    <td>
                        @if ($row->keterangan === 'hadir')
                            <input type="checkbox" class="paraf-checkbox" name="hadir[]" checked disabled>
                        @endif
                    </td>
                    <td>{{ $row->waktu_pagi }}</td>
                    <td>{{ $row->waktu_sore }}</td>
                    <td>{{ $row->keterangan }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Tidak ada data absensi untuk tanggal ini</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="ttd">
        <p>KEPALA DINAS PERHUBUNGAN</p>
        <p>KABUPATEN FAKFAK</p>
        <br>
        <br>
        <p>T. HERU USWANAS, S.Sos. M.Si</p>
        <p>PEMBINA UTAMA MUDA (IV/c)</p>
        <p>NIP. 19670904 199610 1 002</p>
    </div>
    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary">Cetak</button>
        <a href="{{ url('/umum/admin/laporan-absensi') }}" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>
