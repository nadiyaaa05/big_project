<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaketPenyewaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $pakets = PaketPenyewaan::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_paket', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.paket_sewa.index', compact('pakets', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peralatans = Peralatan::OrderBy('nama_peralatan')->get();

        return view('admin.paket_sewa.create', compact('peralatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_penyewaans,nama_paket',
            'peralatan_id' => 'required|array|min:1',
            'peralatan_id.*' => 'required|exists:peralatans,id',
            'harga' => 'required|numeric|min:0',
            'lama_sewa' => 'required|integer|min:1',
        ]);

        PaketPenyewaan::create($validatedData);

        return redirect()->route('admin.paket.index')->with('success', 'Paket penyewaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        $paket = PaketPenyewaan::findOrFail($id);

        $peralatanIds = $paket->peralatan_id;

        if (is_string($peralatanIds)) {
            $peralatanIds = json_decode($peralatanIds, true) ?? [];
        }

        $peralatans = Peralatan::whereIn('id', $peralatanIds)->get();

        return view('admin.paket_sewa.show', compact('paket', 'peralatans', 'user'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();

        $paket = PaketPenyewaan::findOrFail($id);

        $peralatans = Peralatan::all();

        return view('admin.paket_sewa.edit', compact('paket', 'peralatans', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $paket = PaketPenyewaan::findOrFail($id);

        $validatedData = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_penyewaans,nama_paket,' . $id,
            'peralatan_id' => 'required|array|min:1',
            'peralatan_id.*' => 'required|exists:peralatans,id',
            'harga' => 'required|numeric|min:0',
            'lama_sewa' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $paket->update([
            'nama_paket' => $validatedData['nama_paket'],
            'peralatan_id' => $validatedData['peralatan_id'],
            'harga' => $validatedData['harga'],
            'lama_sewa' => $validatedData['lama_sewa'],
            'keterangan' => $validatedData['keterangan'] ?? null,
        ]);

        return redirect()->route('admin.paket.index')->with('success', 'Paket penyewaan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaketPenyewaan $paket)
    {
        $paket->delete();

        return redirect()->route('admin.paket.index')->with('success', 'Paket penyewaan berhasil dihapus.');
    }
}
