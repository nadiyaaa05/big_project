<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // menampilkan seluruh kategori
    public function index(Request $request)
    {
        $user = auth()->user();
        $categories = kategori::when($request->search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('categories', 'user'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:kategoris,name'],
            'description' => ['nullable', 'string'],
        ]);

        kategori::create($validate);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, kategori $kategori)
    {
        $validate = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'name')->ignore($kategori->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $kategori->update($validate);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui');
    }

    // Menghapus kategori
    public function destroy(kategori $kategori)
    {
        $isUsed = DB::table('equitments')->where('kategori_id', $kategori->id)->exists();

        if (isUsed) {
            return redirect()->route('admin.kategori.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data peralatan');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!!');
    }
}
