@foreach($rows as $row)
<tr>
    <td>{{ $row->nomor_kendaraan }}</td>
    <td>{{ $row->trayek }}</td>
    <td>{{ $row->waktu_kedatangan }}</td>
    <td>{{ $row->jumlah_penumpang_masuk }}</td>
    <td>{{ $row->asal_terminal }}</td>
    <td>{{ $row->waktu_keberangkatan }}</td>
    <td>{{ $row->jumlah_penumpang_keluar }}</td>
    <td>{{ $row->tujuan_terminal }}</td>
</tr>
@endforeach
@if($rows->isEmpty())
<tr><td colspan="8">Tidak ada data kendaraan keluar.</td></tr>
@endif
