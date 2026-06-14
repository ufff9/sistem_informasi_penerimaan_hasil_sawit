<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Models\Panen;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Dashboard
        $totalPetani = Petani::count();

        $totalPanen = Panen::sum('berat');

        $totalTransaksi = Panen::count();

        $totalPendapatan = Panen::sum('total_bayar');

        // Data Panen Terbaru
        $panenTerbaru = Panen::with('petani')
            ->latest()
            ->take(5)
            ->get();

        // Data Grafik Bulanan
        $grafik = Panen::all();

        return view('dashboard.index', compact(
            'totalPetani',
            'totalPanen',
            'totalTransaksi',
            'totalPendapatan',
            'panenTerbaru',
            'grafik'
        ));
    }
}