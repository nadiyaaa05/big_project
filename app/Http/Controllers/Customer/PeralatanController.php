<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatans = Peralatan::with('kategori')->latest()->paginate(10);

        return view('customer.peralatan.index', compact('peralatans'));
    }

    public function show($id)
    {
        $peralatan = Peralatan::with('kategori')->findOrFail($id);

        return view('customer.peralatan.show', compact('peralatan'));
    }
}
