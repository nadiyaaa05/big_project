<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TransaksiPenyewaan;
use App\Models\TransaksiPeralatan;
use Illuminate\Http\Request;

class RiwayatTransaksiController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Mengambil riwayat penyewaan paket
        $transaksiPakets = TransaksiPenyewaan::where('user_id', $userId)
            ->latest()
            ->get();

        // Mengambil riwayat penyewaan peralatan
        $transaksiPeralatans = TransaksiPeralatan::with('peralatan')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        // Menggabungkan kedua jenis transaksi
        $transaksis = $transaksiPakets
            ->concat($transaksiPeralatans)
            ->sortByDesc('created_at')
            ->values();

        // Menghitung statistik transaksi
        $totalTransaksi = $transaksis->count();

        $menunggu = $transaksis->where('status', 'Menunggu')->count();

        $berhasil = $transaksis->where('status', 'Berhasil')->count();

        $ditolak = $transaksis->where('status', 'Ditolak')->count();

        $selesai = $transaksis->where('status', 'Selesai')->count();

        return view('customer.penyewaan.riwayat', compact(
            'transaksis',
            'totalTransaksi',
            'menunggu',
            'berhasil',
            'ditolak',
            'selesai'
        ));
    }
}
