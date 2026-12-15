@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold">Tambah Paket Penyewaan</h1>
            <p class="text-gray-500">Masukkan informasi paket penyewaan baru.</p>
        </div>

        <div class="rounded-xl border bg-white p-6">
            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="mb-2 block font-medium">Nama Paket</label>
                    <input type="text" name="nama_paket" value="{{ old('nama_paket') }}" placeholder="Masukkan nama paket"
                        class="w-full rounded-lg border px-4 py-2">

                    @error('nama_paket')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="mb-2 block font-medium">Pilih Peralatan</label>
                    <select name="peralatan_id" class="w-full rounded-lg border px-4 py-2">
                        <option value="">Pilih Peralatan</option>

                        @foreach ($peralatans as $peralatan)
                            <option value="{{ $peralatan->id }}"
                                {{ old('peralatan_id') == $peralatan->id ? 'selected' : '' }}>
                                {{ $peralatan->nama_peralatan }}
                            </option>
                        @endforeach
                    </select>

                    @error('peralatan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="mb-2 block font-medium">Harga Paket</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" step="0.01"
                        placeholder="Masukkan harga paket" class="w-full rounded-lg border px-4 py-2">

                    @error('harga')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="mb-2 block font-medium">Lama Sewa (Hari)</label>
                    <input type="number" name="lama_sewa" value="{{ old('lama_sewa') }}" min="1"
                        placeholder="Contoh: 3" class="w-full rounded-lg border px-4 py-2">

                    @error('lama_sewa')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                        Simpan
                    </button>

                    <a href="{{ route('admin.paket.index') }}" class="rounded-lg bg-gray-200 px-5 py-2 text-gray-700">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
@endsection
