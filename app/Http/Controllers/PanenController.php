<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\Petani;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    /**
     * Menampilkan semua data panen
     */
    public function index()
    {
        $panens = Panen::with('petani')
            ->latest()
            ->get();

        return view('panen.index', compact('panens'));
    }

    /**
     * Form tambah panen
     */
    public function create()
    {
        $petanis = Petani::all();

        return view('panen.create', compact('petanis'));
    }

    /**
     * Simpan data panen
     */
    public function store(Request $request)
    {
        $request->validate([
            'petani_id'   => 'required',
            'tanggal'     => 'required',
            'berat'       => 'required|numeric',
            'harga_perkg' => 'required|numeric',
            'status'      => 'required'
        ]);

        // Nomor transaksi otomatis
        $last = Panen::count() + 1;

        $kode = 'TRX-' .
            date('Ymd') .
            '-' .
            str_pad($last, 3, '0', STR_PAD_LEFT);

        // Hitung total bayar
        $total = $request->berat * $request->harga_perkg;

        Panen::create([
            'no_transaksi' => $kode,
            'petani_id'    => $request->petani_id,
            'tanggal'      => $request->tanggal,
            'berat'        => $request->berat,
            'harga_perkg'  => $request->harga_perkg,
            'total_bayar'  => $total,
            'status'       => $request->status
        ]);

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil ditambahkan');
    }

    /**
     * Detail panen
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Form edit panen
     */
    public function edit(Panen $panen)
    {
        $petanis = Petani::all();

        return view('panen.edit', compact(
            'panen',
            'petanis'
        ));
    }

    /**
     * Update data panen
     */
    public function update(Request $request, Panen $panen)
    {
        $request->validate([
            'petani_id'   => 'required',
            'tanggal'     => 'required',
            'berat'       => 'required|numeric',
            'harga_perkg' => 'required|numeric',
            'status'      => 'required'
        ]);

        $total = $request->berat * $request->harga_perkg;

        $panen->update([
            'petani_id'    => $request->petani_id,
            'tanggal'      => $request->tanggal,
            'berat'        => $request->berat,
            'harga_perkg'  => $request->harga_perkg,
            'total_bayar'  => $total,
            'status'       => $request->status
        ]);

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil diperbarui');
    }

    /**
     * Hapus data panen
     */
    public function destroy(Panen $panen)
    {
        $panen->delete();

        return redirect()
            ->route('panen.index')
            ->with('success', 'Data panen berhasil dihapus');
    }
}