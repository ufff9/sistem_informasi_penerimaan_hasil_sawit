@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-5">
    Input Timbangan
</h1>

<form action="{{ route('timbangan.store') }}"
      method="POST">

@csrf

<div class="bg-white p-6 rounded shadow">

<div class="mb-4">

<label>Data Panen</label>

<select name="panen_id"
        class="border w-full p-2">

@foreach($panens as $panen)

<option value="{{ $panen->id }}">

{{ $panen->no_transaksi }}
-
{{ $panen->petani->nama_petani }}

</option>

@endforeach

</select>

</div>

<div class="mb-4">

<label>Berat Bruto</label>

<input type="number"
       name="berat_bruto"
       class="border w-full p-2">

</div>

<div class="mb-4">

<label>Berat Tara</label>

<input type="number"
       name="berat_tara"
       class="border w-full p-2">

</div>

<button class="bg-green-600 text-white px-5 py-2 rounded">

Simpan

</button>

</div>

</form>

@endsection