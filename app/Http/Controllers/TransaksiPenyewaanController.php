<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenyewaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiPenyewaanController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiPenyewaan::latest()->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_paket' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'harga_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Menunggu,Berlangsung,Selesai',
        ]);

        $lamaSewa = max(
            1,
            (int) Carbon::parse($request->tanggal_sewa)
                ->diffInDays($request->tanggal_kembali)
        );

        $totalBiaya = $lamaSewa * $request->harga_per_hari;

        TransaksiPenyewaan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_paket' => $request->nama_paket,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'harga_per_hari' => $request->harga_per_hari,
            'lama_sewa' => $lamaSewa,
            'total_biaya' => $totalBiaya,
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        return redirect()->route('transaksi-penyewaan.index');
    }

    public function edit(string $id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);

        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_paket' => 'required|string|max:255',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'harga_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:Menunggu,Berlangsung,Selesai',
        ]);

        $lamaSewa = max(
            1,
            (int) Carbon::parse($request->tanggal_sewa)
                ->diffInDays($request->tanggal_kembali)
        );

        $transaksi = TransaksiPenyewaan::findOrFail($id);

        $transaksi->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nama_paket' => $request->nama_paket,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'harga_per_hari' => $request->harga_per_hari,
            'lama_sewa' => $lamaSewa,
            'total_biaya' => $lamaSewa * $request->harga_per_hari,
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}