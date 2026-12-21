<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\kategori;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = kategori::all();
        $peralatans = Peralatan::when($request->search, function ($query, $search) {
            $query->where('kode_peralatan', 'like', "%{$search}%")->orWhere('nama_peralatan', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('admin.peralatan.index', compact('peralatans', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = kategori::all();

        return view('admin.peralatan.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_peralatan' => 'required|string|max:20|unique:peralatans,kode_peralatan',
            'nama_peralatan' => 'required|string|max:100',
            'kategori_id' => 'exists:kategoris,id',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:30',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('peralatan', 'public');
        }

        Peralatan::create($data);

        return redirect()->route('admin.peralatan.index')->with('success', 'Data peralatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peralatan $peralatan)
    {
        return view('admin.peralatan.show', compact('peralatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
       public function edit(Peralatan $peralatan)
    {
        $categories = kategori::all();

        return view('admin.peralatan.edit', compact('peralatan', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'kode_peralatan' => 'required|string|max:20|unique:peralatans,kode_peralatan,'.$peralatan->id,
            'nama_peralatan' => 'required|string|max:100',
            'kategori_id' => 'exists:kategoris,id',
            'harga_sewa' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:30',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('peralatan', 'public');
        }

        $peralatan->update($data);

        return redirect()->route('admin.peralatan.index')->with('success', 'Data peralatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('admin.peralatan.index')->with('success', 'Data peralatan berhasil dihapus!');
    }
}
