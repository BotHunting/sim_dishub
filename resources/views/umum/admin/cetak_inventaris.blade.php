<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Inventaris</title>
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
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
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
            width: 80px;
            height: 80px;
            z-index: -1;
        }

        .container {
            text-align: center;
            margin-bottom: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            vertical-align: middle;
            border-bottom: 2px solid #dee2e6;
        }

        img {
            max-width: 100px;
        }

        .ttd {
            text-align: center;
            margin-top: 50px;
        }

        .ttd p {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="logo">
            <div class="header-text">
                <h2>{{ strtoupper($instansi->nama_pemda) }}</h2>
                <h3>{{ strtoupper($instansi->nama_dinas) }}</h3>
                <p>{{ $instansi->alamat }} Telp. {{ $instansi->telepon }} Fax. {{ $instansi->telepon }}</p>
                <p>Kotak Pos 171 Kode Pos 98613</p>
                <hr>
            </div>
            <div class="header">
                <h3 class="text-center">Laporan Inventaris</h3>
                <p>Periode: {{ $periode }}</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Inventaris</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tahun</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @if ($laporan->isEmpty())
                        <tr><td colspan="7">Tidak ada data inventaris pada periode ini</td></tr>
                    @endif
                    @foreach ($laporan as $data)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $data->nomor_inventaris }}</td>
                            <td>{{ $data->nama_barang }}</td>
                            <td>{{ $data->jumlah }}</td>
                            <td>{{ $data->kondisi }}</td>
                            <td>{{ $data->tahun }}</td>
                            <td>
                                @if (! empty($data->foto))
                                    <img src="{{ asset('assets/uploads/pengelolaan/' . basename($data->foto)) }}" alt="Foto Barang">
                                @else
                                    Foto tidak tersedia
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="ttd">
                <p>{{ $jabatan !== '' ? strtoupper($jabatan) : 'KEPALA ' . strtoupper($instansi->nama_dinas) }}</p>
                <p>{{ strtoupper($instansi->nama_dinas . ' ' . $instansi->nama_daerah) }}</p>
                <br>
                <br>
                <br>
                <p>{{ $nama !== '' ? $nama : '____________________' }}</p>
                <p>{{ $pangkat }}</p>
                <p>NIP. {{ $nip !== '' ? $nip : '____________________' }}</p>
                <p>{{ now()->format('d F Y') }}</p>
            </div>
        </div>
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary">Cetak</button>
            <a href="{{ url('/umum/admin/laporan-inventaris') }}" class="btn btn-secondary no-print">Kembali</a>
        </div>
    </div>
</body>
</html>
