<?php

namespace App\Http\Controllers;

use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use App\Models\TransaksiPenyewaan;
use App\Models\TransaksiPeralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaketPenyewaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $pakets = PaketPenyewaan::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_paket', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.paket_sewa.index', compact('pakets', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peralatans = Peralatan::OrderBy('nama_peralatan')->get();

        return view('admin.paket_sewa.create', compact('peralatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_penyewaans,nama_paket',
            'peralatan_id' => 'required|array|min:1',
            'peralatan_id.*' => 'required|exists:peralatans,id',
            'harga' => 'required|numeric|min:0',
            'lama_sewa' => 'required|integer|min:1',
        ]);

        PaketPenyewaan::create($validatedData);

        return redirect()->route('paket.index')->with('success', 'Paket penyewaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = auth()->user();

        // $paket = PaketPenyewaan('peralatans')::findOrFail($id);

        // Mengambil data peralatan berdasarkan ID JSON
        $paket = PaketPenyewaan::findOrFail($id);

        $peralatanIds = $paket->peralatan_id;

        if (is_string($peralatanIds)) {
            $peralatanIds = json_decode($peralatanIds, true) ?? [];
        }

        $peralatans = Peralatan::whereIn('id', $peralatanIds)->get();

        return view('admin.paket_sewa.show', compact('paket', 'peralatans', 'user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = auth()->user();

        $paket = PaketPenyewaan::findOrFail($id);

        $peralatans = Peralatan::all();

        return view('admin.paket_sewa.edit', compact('paket', 'peralatans', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $paket = PaketPenyewaan::findOrFail($id);

        $validatedData = $request->validate([
            'nama_paket' => 'required|string|max:100|unique:paket_penyewaans,nama_paket,'.$id,
            'peralatan_id' => 'required|array|min:1',
            'peralatan_id.*' => 'required|exists:peralatans,id',
            'harga' => 'required|numeric|min:0',
            'lama_sewa' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $paket->update([
            'nama_paket' => $validatedData['nama_paket'],
            'peralatan_id' => $validatedData['peralatan_id'],
            'harga' => $validatedData['harga'],
            'lama_sewa' => $validatedData['lama_sewa'],
            'keterangan' => $validatedData['keterangan'] ?? null,
        ]);

        return redirect()->route('paket.index')->with('success', 'Paket penyewaan berhasil diperbarui.');
    }

    // customer melihat katalog dan detail
    public function katalogCustomer()
    {
        $pakets = PaketPenyewaan::latest()->paginate(9);
        $pakets->getCollection()->transform(function ($paket) {
            $paket->daftarPeralatan = Peralatan::whereIn('id', $paket->peralatan_id ?? [])->get();

            return $paket;
        });

        return view('customer.paket.index', compact('pakets'));
    }

    public function detailCustomer($id)
    {
        $paket = PaketPenyewaan::findOrFail($id);

        $peralatanIds = $paket->peralatan_id ?? [];

        $peralatan = Peralatan::with('kategori')->whereIn('id', $peralatanIds)->get();

        return view('customer.paket.detail', compact('paket', 'peralatan'));
    }

    public function sewa($id)
    {
        $paket = PaketPenyewaan::findOrFail($id);

        $peralatanIds = $paket->peralatan_id;

        if (is_string($peralatanIds)) {
            $peralatanIds = json_encode($peralatanIds, true) ?? [];
        }

        $peralatans = Peralatan::whereIn('id', $peralatanIds)->get();

        return view('customer.paket.sewa', compact('paket', 'peralatans'));
    }

    public function storeSewa(Request $request)
    {
        $validated = $request->validate([
            'paket_id' => ['required', 'exists:paket_penyewaans,id'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $paket = PaketPenyewaan::findOrFail($validated['paket_id']);

        $tanggalSewa = Carbon::parse($validated['tanggal_mulai']);

        $lamaSewa = (int) $paket->lama_sewa;

        $tanggalKembali = $tanggalSewa->copy()->addDays($lamaSewa);

        $harga = $paket->harga;

        TransaksiPenyewaan::create([
            'user_id' => auth()->id(),
            'nama_pelanggan' => auth()->user()->name,
            'nama_paket' => $paket->nama_paket,
            'tanggal_sewa' => $tanggalSewa,
            'tanggal_kembali' => $tanggalKembali,
            'harga_per_hari' => $harga,
            'lama_sewa' => $lamaSewa,
            'total_biaya' => $harga,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('transaksi-penyewaan.index')->with('success', 'Berhasil menyewa paket');
    }

    public function riwayat()
    {
        $userId = auth()->id();

        $transaksiPakets = TransaksiPenyewaan::where('user_id', $userId)
            ->get();

        $transaksiPeralatans = TransaksiPeralatan::with('peralatan')
            ->where('user_id', $userId)
            ->get();

        $transaksis = $transaksiPakets
            ->concat($transaksiPeralatans)
            ->sortByDesc('created_at')
            ->values();

        $totalTransaksi = $transaksis->count();

        $menunggu = $transaksis->where('status', 'Menunggu')->count();

        $berhasil = $transaksis->where('status', 'Berhasil')->count();

        return view('customer.penyewaan.riwayat', compact(
            'transaksis',
            'totalTransaksi',
            'menunggu',
            'berhasil'
        ));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $paket->peralatans()->detach();
        $paket->delete();
    }
}
