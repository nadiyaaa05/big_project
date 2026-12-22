<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use App\Models\TransaksiPenyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiPaketController extends Controller
{
    public function create($id)
    {
        $paket = PaketPenyewaan::findOrFail($id);
        $peralatans = Peralatan::whereIn('id', $paket->peralatan_id ?? [])->get();

        return view('customer.paket.sewa', compact('paket', 'peralatans'));
    }

    public function store(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today']
        ]);

        $paket = PaketPenyewaan::findOrFail($id);

        $tanggalSewa = Carbon::parse($request->tanggal_sewa);
        $lamaSewa = (int) $paket->lama_sewa;

        $tanggalKembali = $tanggalSewa->copy()->addDays($lamaSewa);

        $totalBiaya = $paket->harga;

        TransaksiPenyewaan::create([
            'user_id' => Auth::id(),
            'nama_pelanggan' => Auth::user()->name,
            'nama_paket' => $paket->nama_paket,
            'tanggal_sewa' => $tanggalSewa->toDateString(),
            'tanggal_kembali' => $tanggalKembali->toDateString(),
            'harga_per_hari' => $paket->harga,
            'lama_sewa' => $lamaSewa,
            'total_biaya' => $totalBiaya,
            'status' => 'Menunggu'
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Penyewaan paket berhasil. Silahkan tunggu konfirmasi');
    }
}
