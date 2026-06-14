<!DOCTYPE html>
<html>
<head>

    <title>Laporan Panen</title>

    <style>

        body{
            font-family: Arial;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,tr,th,td{
            border:1px solid black;
        }

        th,td{
            padding:8px;
            text-align:center;
        }

    </style>

</head>
<body>

<h2 align="center">

CV. BINAPUTRA

<br>

Laporan Penerimaan Hasil Panen Kelapa Sawit

</h2>

<table>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Petani</th>
<th>Berat</th>
<th>Total</th>

</tr>

@foreach($panens as $panen)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $panen->tanggal }}</td>

<td>{{ $panen->petani->nama_petani }}</td>

<td>{{ $panen->berat }} Kg</td>

<td>
Rp {{ number_format($panen->total_bayar) }}
</td>

</tr>

@endforeach

</table>

</body>
</html>