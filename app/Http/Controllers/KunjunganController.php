<?php

namespace App\Http\Controllers;

use App\Models\kunjungan;
use App\Models\siswa;
use App\Models\obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungan = Kunjungan::all();
        return view('kunjungan', compact('kunjungan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $obats = Obat::all();
        return view('tambahkunjungan', compact('siswas', 'obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $obat = Obat::query()->lockForUpdate()->findOrFail($validated['obat_id']);

            if ($validated['jumlah_obat'] > $obat->jumlah_stok) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obat->nama_obat} hanya tersisa {$obat->jumlah_stok}.",
                ]);
            }

            Kunjungan::create($validated);
            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        return view('show', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('editkunjungan', compact('kunjungan', 'siswas', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $kunjungan = Kunjungan::query()->lockForUpdate()->findOrFail($id);
            $obats = Obat::query()
                ->whereIn('id', array_unique([$kunjungan->obat_id, $validated['obat_id']]))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $obatLama = $obats->get($kunjungan->obat_id);
            $obatBaru = $obats->get($validated['obat_id']);
            $stokTersedia = $obatBaru->jumlah_stok;

            if ($obatLama->is($obatBaru)) {
                $stokTersedia += $kunjungan->jumlah_obat;
            }

            if ($validated['jumlah_obat'] > $stokTersedia) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obatBaru->nama_obat} hanya tersisa {$stokTersedia}.",
                ]);
            }

            if ($obatLama->is($obatBaru)) {
                $obatBaru->jumlah_stok = $stokTersedia - $validated['jumlah_obat'];
                $obatBaru->save();
            } else {
                $obatLama->increment('jumlah_stok', $kunjungan->jumlah_obat);
                $obatBaru->decrement('jumlah_stok', $validated['jumlah_obat']);
            }

            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $kunjungan = Kunjungan::query()->lockForUpdate()->findOrFail($id);
            $obat = Obat::query()->lockForUpdate()->findOrFail($kunjungan->obat_id);

            $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
