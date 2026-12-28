<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $peralatans = Peralatan::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_peralatan', 'like', "%{$search}%")->orWhereHas('kategori', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('kode_peralatan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.peralatan.index', compact('peralatans'));
    }

    public function show($id)
    {
        $peralatan = Peralatan::with('kategori')->findOrFail($id);

        return view('customer.peralatan.show', compact('peralatan'));
    }
}
