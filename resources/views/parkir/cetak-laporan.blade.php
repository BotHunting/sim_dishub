<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Bulanan Parkir</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            padding: 30px 40px 20px 40px;
            border-radius: 8px;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header .kop {
            font-size: 0.85rem;
            color: #555;
            line-height: 1.5;
        }

        header h1 {
            margin: 8px 0 4px 0;
            font-size: 1.4rem;
            color: #333;
            text-decoration: underline;
        }

        header h3 {
            margin: 4px 0 0 0;
            font-size: 1rem;
            color: #666;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 7px 6px;
            text-align: center;
            font-size: 0.85rem;
        }

        th {
            background-color: #ffd73f;
            color: #333;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        .signature-container {
            margin-top: 40px;
            text-align: right;
            font-size: 1rem;
        }

        .signature-container .jabatan {
            font-weight: bold;
        }

        .signature-container .nama {
            margin-top: 40px;
            font-weight: bold;
            text-decoration: underline;
        }

        .button-container {
            text-align: center;
            margin-top: 30px;
        }

        .button-container button,
        .button-container a {
            padding: 10px 28px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            margin: 0 6px;
        }

        .button-container a {
            background-color: #6c757d;
        }

        .button-container button:hover,
        .button-container a:hover {
            background-color: #45a049;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .container {
                box-shadow: none;
                padding: 0;
                margin: 0;
                max-width: none;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="kop">
                {{ strtoupper($instansi->nama_pemda) }}<br>
                {{ strtoupper($instansi->nama_dinas) }}<br>
                BIDANG PENGEMBANGAN DAN KESELAMATAN
            </div>
            <h1>LAPORAN BULANAN RETRIBUSI PARKIR</h1>
            <h3>Periode: {{ $nama_bulan }} {{ $tahun }}@if($lokasi !== '') — Lokasi: {{ $lokasi }}@endif</h3>
            <h3>Dicetak pada: {{ $tanggal_cetak }}</h3>
        </header>
        <table>
            <thead>
                <tr>
                    <th style="width:4%">No.</th>
                    <th>Nomor Kendaraan</th>
                    <th>Jenis Kendaraan</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Biaya Parkir</th>
                    <th>Lokasi Parkir</th>
                    <th>Status</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nomor_kendaraan }}</td>
                        <td>{{ $row->jenis_kendaraan }}</td>
                        <td>{{ $row->waktu_masuk }}</td>
                        <td>{{ $row->waktu_keluar }}</td>
                        <td>Rp {{ number_format((float) $row->biaya_parkir, 0, ',', '.') }}</td>
                        <td>{{ $row->lokasi_parkir }}</td>
                        <td>{{ $row->status }}</td>
                        <td>{{ $row->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9">Tidak ada data laporan</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right;"><strong>Total Pendapatan</strong></td>
                    <td colspan="4" style="text-align:left;"><strong>Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="signature-container">
            <span class="jabatan">{{ $jabatan_petugas }}</span><br>
            {{ $jadwal_petugas }}<br>
            <br>
            <span class="nama">{{ $nama_petugas }}</span><br>
            NIP. {{ $nip_petugas }}<br>
            {{ $tanggal_cetak }}
        </div>
    </div>
    <div class="button-container no-print">
        <button onclick="window.print()">Cetak Laporan</button>
        <a href="{{ route('parkir.laporan') }}">Kembali</a>
    </div>
</body>

</html>
