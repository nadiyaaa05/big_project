<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TransaksiPenyewaan;
use App\Models\TransaksiPeralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatTransaksiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $transaksiPakets = TransaksiPenyewaan::where('user_id', $userId)->where('status', '!=', 'Selesai')->latest()->get();

        $transaksiPeralatans = TransaksiPeralatan::with('peralatan')->where('user_id', $userId)->where('status', '!=', 'Selesai')->latest()->get();

        $transaksis = $transaksiPakets->concat($transaksiPeralatans)->sortByDesc('created_at')->values();

        $totalTransaksi = $transaksis->count();
        $menunggu = $transaksis->where('status', 'Menunggu')->count();
        $berhasil = $transaksis->where('status', 'Berhasil')->count();
        $ditolak = $transaksis->where('status', 'Ditolak')->count();

        return view('customer.penyewaan.riwayat', compact('transaksis', 'totalTransaksi', 'menunggu', 'berhasil', 'ditolak'));
    }
}
