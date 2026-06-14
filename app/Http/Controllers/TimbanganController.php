<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\Timbangan;
use Illuminate\Http\Request;

class TimbanganController extends Controller
{
    public function index()
    {
        $timbangans = Timbangan::with('panen.petani')
                        ->latest()
                        ->get();

        return view('timbangan.index',
            compact('timbangans'));
    }

    public function create()
    {
        $panens = Panen::all();

        return view('timbangan.create',
            compact('panens'));
    }

    public function store(Request $request)
    {
        $bersih =
            $request->berat_bruto -
            $request->berat_tara;

        Timbangan::create([

            'panen_id' => $request->panen_id,

            'berat_bruto' => $request->berat_bruto,

            'berat_tara' => $request->berat_tara,

            'berat_bersih' => $bersih

        ]);

        return redirect()
            ->route('timbangan.index');
    }
}