@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Edit Data Petani
    </h1>

    <a href="{{ route('petani.index') }}"
       class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
        Kembali
    </a>

</div>

<div class="bg-white p-6 rounded-lg shadow">

    <form action="{{ route('petani.update', $petani->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Kode Petani
            </label>

            <input type="text"
                   name="kode_petani"
                   value="{{ $petani->kode_petani }}"
                   class="w-full border rounded-lg p-3 focus:outline-none focus:ring focus:ring-green-300">

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Nama Petani
            </label>

            <input type="text"
                   name="nama_petani"
                   value="{{ $petani->nama_petani }}"
                   class="w-full border rounded-lg p-3 focus:outline-none focus:ring focus:ring-green-300">

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Alamat
            </label>

            <textarea name="alamat"
                      rows="4"
                      class="w-full border rounded-lg p-3 focus:outline-none focus:ring focus:ring-green-300">{{ $petani->alamat }}</textarea>

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Telepon
            </label>

            <input type="text"
                   name="telepon"
                   value="{{ $petani->telepon }}"
                   class="w-full border rounded-lg p-3 focus:outline-none focus:ring focus:ring-green-300">

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Desa
            </label>

            <input type="text"
                   name="desa"
                   value="{{ $petani->desa }}"
                   class="w-full border rounded-lg p-3 focus:outline-none focus:ring focus:ring-green-300">

        </div>

        <div class="flex gap-3">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Update Data
            </button>

            <a href="{{ route('petani.index') }}"
               class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection