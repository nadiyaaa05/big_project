<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Peralatan;
use App\Models\TransaksiPeralatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiPeralatanController extends Controller
{
    public function create($id)
    {
        $peralatan = Peralatan::findOrFail($id);

        return view('customer.peralatan.sewa', compact('peralatan'));
    }

    public function store(Request $request, $id)
    {

        // dd($request->metode_pembayaran);
        $request->validate([
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today'],
            'lama_sewa' => ['required', 'integer', 'min:1'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Transfer Bank,E-Wallet,Cash'],
        ]);

        $peralatan = Peralatan::findOrFail($id);

        if ($request->jumlah > $peralatan->stok) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah peralatan melebihi stok yang tersedia.',
                ]);
        }

        $tanggalSewa = Carbon::parse($request->tanggal_sewa);
        $lamaSewa = (int) $request->lama_sewa;
        $jumlah = (int) $request->jumlah;

        $tanggalKembali = $tanggalSewa->copy()->addDays($lamaSewa);

        $hargaPerhari = $peralatan->harga_sewa;
        $totalBiaya = $hargaPerhari * $lamaSewa * $jumlah;

        DB::transaction(function () use (
            $request,
            $peralatan,
            $tanggalSewa,
            $tanggalKembali,
            $lamaSewa,
            $jumlah,
            $hargaPerhari,
            $totalBiaya
        ) {
            TransaksiPeralatan::create([
                'user_id' => Auth::id(),
                'peralatan_id' => $peralatan->id,
                'nama_pelanggan' => Auth::user()->name,
                'tanggal_sewa' => $tanggalSewa->toDateString(),
                'tanggal_kembali' => $tanggalKembali->toDateString(),
                'lama_sewa' => $lamaSewa,
                'jumlah' => $jumlah,
                'harga_perhari' => $hargaPerhari,
                'total_biaya' => $totalBiaya,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'Menunggu',
            ]);
        });

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Penyewaan peralatan berhasil diajukan. Silakan tunggu konfirmasi admin.');
    }
}
