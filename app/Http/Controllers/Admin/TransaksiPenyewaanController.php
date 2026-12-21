<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use App\Models\TransaksiPenyewaan;
use App\Models\TransaksiPeralatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPenyewaanController extends Controller
{
    public function index()
    {
        $transaksiPakets = TransaksiPenyewaan::with('user')->latest()->get();

        $transaksiPeralatans = TransaksiPeralatan::with(['user', 'peralatan'])
            ->latest()
            ->get();

        $transaksi = $transaksiPakets->concat($transaksiPeralatans)->sortByDesc('created_at')->values();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);

        return view('admin.transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $jenis, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Berhasil,Ditolak,Selesai',
        ]);

        try {
            DB::transaction(function () use ($validated, $jenis, $id) {
                // Mengambil transaksi berdasarkan jenis
                if ($jenis === 'paket') {
                    $transaksi = TransaksiPenyewaan::where('id', $id)->lockForUpdate()->firstOrFail();
                } elseif ($jenis === 'peralatan') {
                    $transaksi = TransaksiPeralatan::where('id', $id)->lockForUpdate()->firstOrFail();
                } else {
                    abort(404);
                }

                $statusLama = $transaksi->status;
                $statusBaru = $validated['status'];

                // Jika transaksi peralatan
                if ($jenis === 'peralatan') {
                    $peralatan = Peralatan::where('id', $transaksi->peralatan_id)->lockForUpdate()->firstOrFail();

                    // Jika status berubah menjadi Berhasil
                    if ($statusLama !== 'Berhasil' && $statusBaru === 'Berhasil') {
                        if ($peralatan->stok < $transaksi->jumlah) {
                            throw ValidationException::withMessages([
                                'status' => 'Stok peralatan tidak mencukupi untuk menyetujui transaksi ini.',
                            ]);
                        }

                        $peralatan->decrement('stok', $transaksi->jumlah);
                    }

                    // Jika transaksi sebelumnya Berhasil lalu status berubah
                    elseif ($statusLama === 'Berhasil' && $statusBaru !== 'Berhasil') {
                        $peralatan->increment('stok', $transaksi->jumlah);
                    }
                }

                // Memperbarui status transaksi
                $transaksi->update([
                    'status' => $statusBaru,
                ]);
            });

            return back()->with('success', 'Status transaksi berhasil diperbarui.');
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function destroy($id)
    {
        $transaksi = TransaksiPenyewaan::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
