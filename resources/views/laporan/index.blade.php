@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-5">

    <h1 class="text-3xl font-bold">
        Laporan Panen
    </h1>

    <a href="{{ route('laporan.pdf') }}"
       class="bg-red-600 text-white px-4 py-2 rounded">

        Download PDF

    </a>
</div>

<div class="bg-white p-5 rounded shadow">

<table class="w-full">

<thead>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Petani</th>
<th>Berat</th>
<th>Harga</th>
<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($panens as $panen)

<tr class="border-b text-center">

<td>{{ $loop->iteration }}</td>

<td>{{ $panen->tanggal }}</td>

<td>{{ $panen->petani->nama_petani }}</td>

<td>{{ $panen->berat }} Kg</td>

<td>
Rp {{ number_format($panen->harga_perkg) }}
</td>

<td>
Rp {{ number_format($panen->total_bayar) }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection