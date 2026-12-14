<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $peralatans = Peralatan::when($request->search, function ($query, $search) {
            $query->where('kode_peralatan', 'like', "%{$search}%")->orWhere('nama_peralatan', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('peralatan.index', compact('peralatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peralatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'kode_peralatan' => 'required|string|max:20|unique:peralatans,kode_peralatan',
            'nama_peralatan' => 'required|string|max:100',
            // 'kategori_id' => 'required|exsists:kategoris,id',
            'kategori' => 'string',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:30',
            'keterangan' => 'nullable|string',
        ]);

        Peralatan::create($request->all());

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peralatan $peralatan)
    {
        return view('peralatan.show', compact('peralatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'kode_peralatan' => 'required|string|max:20|unique:peralatans, kode_peralatan,'.$peralatan->id,
            'nama_peralatan' => 'required|string|max:100',
            'kategori_id' => 'required|excists:kategoris,id',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:30',
            'keterangan' => 'nullable|string',
        ]);

        $peralatan->update($request->all());

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diperbarui!');
    }
}
