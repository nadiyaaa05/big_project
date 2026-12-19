<?php

namespace App\Http\Controllers;

use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use App\Models\TransaksiPenyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiPenyewaan::latest()->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $peralatans = Peralatan::all();
        $pakets = PaketPenyewaan::all();

        return view('transaksi.create', compact('peralatans', 'pakets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'jenis_pilihan' => 'required|in:peralatan,paket',
            'pilihan_id' => 'required|integer',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        if ($data['jenis_pilihan'] == 'peralatan') {
            $pilihan = Peralatan::findOrFail($data['pilihan_id']);
            $nama = $pilihan->nama_peralatan;
            $harga = $pilihan->harga_sewa;
        } else {
            $pilihan = PaketPenyewaan::findOrFail($data['pilihan_id']);
            $nama = $pilihan->nama_paket;
            $harga = $pilihan->harga;
        }

        $lamaSewa = max(1, Carbon::parse($data['tanggal_sewa'])
            ->diffInDays($data['tanggal_kembali']));

        TransaksiPenyewaan::create([
            'nama_pelanggan' => $data['nama_pelanggan'],
            'nama_paket' => $nama,
            'tanggal_sewa' => $data['tanggal_sewa'],
            'tanggal_kembali' => $data['tanggal_kembali'],
            'harga_per_hari' => $harga,
            'lama_sewa' => $lamaSewa,
            'total_biaya' => $harga * $lamaSewa,
            'status' => 'pending',
        ]);

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);

        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,gagal,berhasil',
        ]);

        $transaksi = TransaksiPenyewaan::findOrFail($id);
        $transaksi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Status transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
