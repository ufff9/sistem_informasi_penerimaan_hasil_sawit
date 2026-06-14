@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-5">
    Tambah Panen
</h1>

<form action="{{ route('panen.store') }}"
      method="POST">

@csrf

<div class="bg-white p-6 rounded shadow">

    <div class="mb-3">

        <label>Petani</label>

        <select name="petani_id"
                class="border w-full p-2">

            @foreach($petanis as $petani)

            <option value="{{ $petani->id }}">
                {{ $petani->nama_petani }}
            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Tanggal</label>

        <input type="date"
               name="tanggal"
               class="border w-full p-2">

    </div>

    <div class="mb-3">

        <label>Berat (Kg)</label>

        <input type="number"
               name="berat"
               class="border w-full p-2">

    </div>

    <div class="mb-3">

        <label>Harga Per Kg</label>

        <input type="number"
               name="harga_perkg"
               class="border w-full p-2">

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="status"
                class="border w-full p-2">

            <option>Diterima</option>
            <option>Pending</option>

        </select>

    </div>

    <button class="bg-green-600 text-white px-5 py-2 rounded">
        Simpan
    </button>

</div>

</form>

@endsection