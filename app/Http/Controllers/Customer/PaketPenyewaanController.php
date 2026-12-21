<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PaketPenyewaanController extends Controller
{
    public function index()
    {
        $pakets = PaketPenyewaan::latest()->paginate(10);

        return view('customer.paket.index', compact('pakets'));
    }
    public function show($id)
    {
        $paket = PaketPenyewaan::findOrFail($id);
        $peralatans = Peralatan::whereIn('id', $paket->peralatan_id ?? [])->get();

         return view('customer.paket.show', compact('paket', 'peralatans'));
    }
}
