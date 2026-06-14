@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-5">
    Tambah Petani
</h1>

<form action="{{ route('petani.store') }}" method="POST">

@csrf

<div class="bg-white p-6 rounded-lg shadow">

    <div class="mb-3">
        <label>Kode Petani</label>
        <input type="text"
               name="kode_petani"
               class="border w-full p-2">
    </div>

    <div class="mb-3">
        <label>Nama Petani</label>
        <input type="text"
               name="nama_petani"
               class="border w-full p-2">
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat"
                  class="border w-full p-2"></textarea>
    </div>

    <div class="mb-3">
        <label>Telepon</label>
        <input type="text"
               name="telepon"
               class="border w-full p-2">
    </div>

    <div class="mb-3">
        <label>Desa</label>
        <input type="text"
               name="desa"
               class="border w-full p-2">
    </div>

    <button class="bg-green-600 text-white px-5 py-2 rounded">
        Simpan
    </button>

</div>

</form>

@endsection