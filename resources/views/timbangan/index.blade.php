@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Data Timbangan
        </h1>

        <p class="text-gray-500">
            Daftar data hasil penimbangan kelapa sawit
        </p>
    </div>

    <a href="{{ route('timbangan.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">

        + Input Timbangan

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>

                <th class="p-3 text-center">No</th>
                <th class="p-3 text-center">No Transaksi</th>
                <th class="p-3 text-center">Petani</th>
                <th class="p-3 text-center">Bruto</th>
                <th class="p-3 text-center">Tara</th>
                <th class="p-3 text-center">Bersih</th>
                <th class="p-3 text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($timbangans as $item)

            <tr class="border-b hover:bg-gray-50">

                <td class="p-3 text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="p-3 text-center">
                    {{ $item->panen->no_transaksi }}
                </td>

                <td class="p-3">
                    {{ $item->panen->petani->nama_petani }}
                </td>

                <td class="p-3 text-center">
                    {{ number_format($item->berat_bruto,0,',','.') }} Kg
                </td>

                <td class="p-3 text-center">
                    {{ number_format($item->berat_tara,0,',','.') }} Kg
                </td>

                <td class="p-3 text-center font-bold text-green-600">
                    {{ number_format($item->berat_bersih,0,',','.') }} Kg
                </td>

                <td class="p-3 text-center">

                    <div class="flex justify-center gap-2">

                        <a href="{{ route('timbangan.cetak', $item->id) }}"
                           target="_blank"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">

                            Cetak

                        </a>

                        <form action="{{ route('timbangan.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">

                                Hapus

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7"
                    class="text-center py-8 text-gray-500">

                    Belum ada data timbangan

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection