@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="bg-white p-6 rounded-xl shadow">

        <h1 class="text-2xl font-bold mb-6">
            Edit Data Panen
        </h1>

        <form action="{{ route('panen.update', $panen->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Petani
                </label>

                <select name="petani_id"
                        class="w-full border rounded-lg p-3"
                        required>

                    <option value="">
                        -- Pilih Petani --
                    </option>

                    @foreach($petanis as $petani)

                        <option value="{{ $petani->id }}"
                            {{ $panen->petani_id == $petani->id ? 'selected' : '' }}>

                            {{ $petani->nama_petani }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Tanggal
                </label>

                <input type="date"
                       name="tanggal"
                       value="{{ $panen->tanggal }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Berat (Kg)
                </label>

                <input type="number"
                       id="berat"
                       name="berat"
                       value="{{ $panen->berat }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Harga per Kg
                </label>

                <input type="number"
                       id="harga"
                       name="harga_perkg"
                       value="{{ $panen->harga_perkg }}"
                       class="w-full border rounded-lg p-3"
                       required>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Total Bayar
                </label>

                <input type="text"
                       id="total"
                       value="{{ number_format($panen->total_bayar,0,',','.') }}"
                       class="w-full border rounded-lg p-3 bg-gray-100"
                       readonly>

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3">

                    <option value="Diterima"
                        {{ $panen->status == 'Diterima' ? 'selected' : '' }}>
                        Diterima
                    </option>

                    <option value="Pending"
                        {{ $panen->status == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                </select>

            </div>

            <div class="flex gap-3">

                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                    Update

                </button>

                <a href="{{ route('panen.index') }}"
                   class="bg-gray-500 text-white px-5 py-2 rounded-lg">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<script>

const berat = document.getElementById('berat');
const harga = document.getElementById('harga');
const total = document.getElementById('total');

function hitungTotal() {

    let b = parseFloat(berat.value) || 0;
    let h = parseFloat(harga.value) || 0;

    total.value = (b * h).toLocaleString('id-ID');

}

berat.addEventListener('input', hitungTotal);
harga.addEventListener('input', hitungTotal);

</script>

@endsection