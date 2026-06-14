@extends('layouts.app')

@section('content')

@php

$bulan = [];
$total = [];

foreach($grafik as $item){


$bulan[] = 'Bulan '.$item->bulan;
$total[] = $item->total;


}

@endphp

<div class="mb-6">

<h1 class="text-3xl font-bold text-gray-800">
    Dashboard
</h1>

<p class="text-gray-500">
    Selamat datang di Sistem Informasi Penerimaan Hasil Panen Kelapa Sawit
</p>

</div>

<!-- CARD STATISTIK -->

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

<div class="bg-green-500 text-white p-6 rounded-xl shadow">

    <h3 class="text-lg">
        Total Panen
    </h3>

    <div class="text-4xl font-bold mt-3">
        {{ number_format($totalPanen,0,',','.') }}
    </div>

    <div class="mt-2">
        Kg
    </div>

</div>

<div class="bg-blue-500 text-white p-6 rounded-xl shadow">

    <h3 class="text-lg">
        Total Transaksi
    </h3>

    <div class="text-4xl font-bold mt-3">
        {{ $totalTransaksi }}
    </div>

</div>

<div class="bg-orange-500 text-white p-6 rounded-xl shadow">

    <h3 class="text-lg">
        Total Petani
    </h3>

    <div class="text-4xl font-bold mt-3">
        {{ $totalPetani }}
    </div>

</div>

<div class="bg-purple-500 text-white p-6 rounded-xl shadow">

    <h3 class="text-lg">
        Total Pendapatan
    </h3>

    <div class="text-2xl font-bold mt-3">
        Rp {{ number_format($totalPendapatan,0,',','.') }}
    </div>

</div>

</div>

<!-- GRAFIK -->

<div class="bg-white p-6 rounded-xl shadow mt-8">

<h3 class="font-bold text-lg mb-4">
    Grafik Penerimaan Panen
</h3>

<canvas id="myChart"></canvas>

</div>

<!-- DATA TERBARU -->

<div class="bg-white p-6 rounded-xl shadow mt-8">

<h3 class="font-bold text-lg mb-4">
    Data Panen Terbaru
</h3>

<div class="overflow-x-auto">

    <table class="w-full border-collapse">

        <thead>

            <tr class="bg-gray-100">

                <th class="p-3 border">Tanggal</th>
                <th class="p-3 border">Petani</th>
                <th class="p-3 border">Berat</th>
                <th class="p-3 border">Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($panenTerbaru as $panen)

            <tr>

                <td class="border p-3 text-center">
                    {{ \Carbon\Carbon::parse($panen->tanggal)->format('d/m/Y') }}
                </td>

                <td class="border p-3">
                    {{ $panen->petani->nama_petani }}
                </td>

                <td class="border p-3 text-center">
                    {{ $panen->berat }} Kg
                </td>

                <td class="border p-3 text-center">

                    @if($panen->status == 'Diterima')

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            Diterima
                        </span>

                    @else

                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                            Pending
                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="4"
                    class="text-center p-5 text-gray-500">

                    Belum ada data panen

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

</div>

@php

$bulan = [];
$total = [];

foreach($grafik as $item){

    $bulan[] = date('d/m', strtotime($item->tanggal));

    $total[] = $item->berat;

}

@endphp

<script>

const bulan = @json($bulan);
const total = @json($total);

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: bulan,

        datasets: [{

            label: 'Total Panen (Kg)',

            data: total,

            borderWidth: 3,

            tension: 0.4,

            fill: true

        }]

    }

});

</script>

@endsection
