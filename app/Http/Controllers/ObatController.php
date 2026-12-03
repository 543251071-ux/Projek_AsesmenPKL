<?php

namespace App\Http\Controllers;

use App\Models\obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $obat = obat::all();
        return view('obat', compact('obat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambahobat');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        Obat::create(
            $request->all()
        );
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $obat = Obat::findOrFail($id);
        return view('show', compact('obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('editobat', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat->update($request->all());

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(obat $obat)
    {
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
