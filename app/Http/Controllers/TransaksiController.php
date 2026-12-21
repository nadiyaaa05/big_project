<?php

namespace App\Http\Controllers;

use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use App\Models\TransaksiPenyewaan;
use App\Models\TransaksiPeralatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksiPakets = TransaksiPenyewaan::with('user')
            ->latest()
            ->get();

        $transaksiPeralatans = TransaksiPeralatan::with(['user', 'peralatan'])
            ->latest()
            ->get();

        $transaksi = $transaksiPakets
            ->concat($transaksiPeralatans)
            ->sortByDesc('created_at')
            ->values();

        return view('admin.transaksi.index', compact('transaksi'));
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

        return redirect()->route('admin.transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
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
                    $transaksi = TransaksiPenyewaan::where('id', $id)
                        ->lockForUpdate()
                        ->firstOrFail();

                } elseif ($jenis === 'peralatan') {
                    $transaksi = TransaksiPeralatan::where('id', $id)
                        ->lockForUpdate()
                        ->firstOrFail();

                } else {
                    abort(404);
                }

                $statusLama = $transaksi->status;
                $statusBaru = $validated['status'];

                // Jika transaksi peralatan
                if ($jenis === 'peralatan') {

                    $peralatan = Peralatan::where('id', $transaksi->peralatan_id)
                        ->lockForUpdate()
                        ->firstOrFail();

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

        return redirect()->route('admin.transaksi-penyewaan.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
