<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use Illuminate\Http\Request;

class PetaniController extends Controller
{
    public function index()
    {
        $petanis = Petani::latest()->get();
        return view('petani.index', compact('petanis'));
    }

    public function create()
    {
        return view('petani.create');
    }

    public function store(Request $request)
    {
        Petani::create([
            'kode_petani' => $request->kode_petani,
            'nama_petani' => $request->nama_petani,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'desa' => $request->desa,
        ]);

        return redirect()->route('petani.index')
            ->with('success', 'Data petani berhasil ditambahkan');
    }

    public function edit(Petani $petani)
    {
        return view('petani.edit', compact('petani'));
    }

    public function update(Request $request, Petani $petani)
    {
        $petani->update($request->all());

        return redirect()->route('petani.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Petani $petani)
    {
        $petani->delete();

        return redirect()->route('petani.index')
            ->with('success', 'Data berhasil dihapus');
    }
}