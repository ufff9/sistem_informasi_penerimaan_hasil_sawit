@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-5">

    <h1 class="text-3xl font-bold">
        Data Petani
    </h1>

    <a href="{{ route('petani.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded">
        + Tambah Petani
    </a>

</div>

<div class="bg-white p-5 rounded-lg shadow">

<table class="w-full">

    <thead>
        <tr class="border-b">
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Desa</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($petanis as $petani)

        <tr class="border-b text-center">

            <td>{{ $loop->iteration }}</td>

            <td>{{ $petani->kode_petani }}</td>

            <td>{{ $petani->nama_petani }}</td>

            <td>{{ $petani->desa }}</td>

            <td>{{ $petani->telepon }}</td>

            <td>

                <a href="{{ route('petani.edit',$petani->id) }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded">
                    Edit
                </a>

                <form action="{{ route('petani.destroy',$petani->id) }}"
                      method="POST"
                      class="inline">

                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</div>

@endsection