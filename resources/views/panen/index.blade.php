@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-5">

    <h1 class="text-3xl font-bold">
        Data Panen
    </h1>

    <a href="{{ route('panen.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded">
        + Tambah Panen
    </a>

</div>

<div class="bg-white p-5 rounded shadow">

<table class="w-full">

    <thead>

    <tr class="border-b">

        <th>No</th>
        <th>Transaksi</th>
        <th>Petani</th>
        <th>Berat</th>
        <th>Harga</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>

    </tr>

    </thead>

    <tbody>

    @foreach($panens as $panen)

    <tr class="border-b text-center">

        <td>{{ $loop->iteration }}</td>

        <td>{{ $panen->no_transaksi }}</td>

        <td>{{ $panen->petani->nama_petani }}</td>

        <td>{{ $panen->berat }} Kg</td>

        <td>Rp {{ number_format($panen->harga_perkg) }}</td>

        <td>Rp {{ number_format($panen->total_bayar) }}</td>

        <td>{{ $panen->status }}</td>

        <td>

            <a href="{{ route('panen.edit',$panen->id) }}"
               class="bg-blue-500 text-white px-3 py-1 rounded">
               Edit
            </a>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

</div>

@endsection