<?php

namespace App\Http\Controllers;

use App\Models\PaketPenyewaan;
use Illuminate\Http\Request;

class PaketPenyewaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $pakets = PaketPenyewaan::with('peralatan')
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
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
