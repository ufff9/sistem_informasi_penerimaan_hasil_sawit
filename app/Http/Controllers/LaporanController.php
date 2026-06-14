<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Exports\PanenExport;
use Maatwebsite\Excel\Facades\Excel;


class LaporanController extends Controller
{
    public function index()
    {
        $panens = Panen::with('petani')
            ->latest()
            ->get();

        return view('laporan.index',
            compact('panens'));
    }

    public function pdf()
    {
        $panens = Panen::with('petani')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'laporan.pdf',
            compact('panens')
        );

        return $pdf->download(
            'laporan-panen.pdf'
        );
    }

}