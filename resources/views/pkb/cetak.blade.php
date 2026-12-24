<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rekomendasi {{ strtoupper($label) }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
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
            font-size: 1.5rem;
            color: #333;
            text-decoration: underline;
        }

        header h3 {
            margin: 4px 0 0 0;
            font-size: 1.05rem;
            color: #666;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px 0;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #ffd73f;
            color: #333;
            width: 38%;
        }

        .isi {
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 20px;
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

        .button-container button {
            padding: 10px 28px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.07);
        }

        .button-container button:hover {
            background-color: #45a049;
        }

        .button-container .btn-kembali {
            padding: 10px 28px;
            background-color: #6c757d;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
            font-size: 1rem;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .container {
                box-shadow: none;
                padding: 0;
                margin: 0;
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
                SEKSI PENGUJIAN KENDARAAN BERMOTOR
            </div>
            <h1>SURAT REKOMENDASI {{ strtoupper($label) }}</h1>
            <h3>Nomor: {{ $no_surat }}</h3>
        </header>

        <p class="isi">
            Yang bertanda tangan di bawah ini, menerangkan bahwa pengajuan rekomendasi
            <strong>{{ strtolower($label) }}</strong> kendaraan bermotor dengan data sebagai berikut
            telah diverifikasi dan direkomendasikan untuk diproses lebih lanjut:
        </p>

        <table>
            <tr><th>Nomor Uji</th><td>{{ $row['nomor_uji'] }}</td></tr>
            <tr><th>Nomor Kendaraan</th><td>{{ $row['nomor_kendaraan'] }}</td></tr>
            <tr><th>Nama Pemilik</th><td>{{ $row['nama_pemilik'] }}</td></tr>
            @if($kolom_khusus !== '')
                <tr><th>{{ $label_kolom }}</th><td>{{ $row[$kolom_khusus] }}</td></tr>
            @endif
            <tr><th>Tanggal Pengajuan</th><td>{{ $tanggal }}</td></tr>
        </table>

        <p class="isi">
            Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>

        <div class="signature-container">
            <span class="jabatan">{{ $penandatangan['jabatan'] !== '' ? $penandatangan['jabatan'] : 'Kepala {{ $instansi->nama_dinas }}' }}</span><br>
            <br>
            <br>
            <span class="nama">{{ $penandatangan['nama'] !== '' ? $penandatangan['nama'] : '____________________' }}</span><br>
            NIP. {{ $penandatangan['nip'] !== '' ? $penandatangan['nip'] : '____________________' }}<br>
            {{ $instansi->nama_daerah }}, {{ date('d F Y') }}
        </div>
    </div>

    <div class="button-container no-print">
        <button onclick="cetakSurat()">Cetak Surat</button>
        <a href="{{ url('/pkb/dashboard') }}" class="btn-kembali">Kembali ke Dashboard</a>
    </div>
    <script>
        function cetakSurat() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>
</body>

</html>
