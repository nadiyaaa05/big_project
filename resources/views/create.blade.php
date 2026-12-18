
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Transaksi Penyewaan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan"
                class="form-control" value="{{ old('nama_pelanggan') }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Penyewaan</label>
            <select name="jenis_pilihan" class="form-control" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="peralatan">Peralatan</option>
                <option value="paket">Paket Penyewaan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Pilih Peralatan / Paket</label>
            <select name="pilihan_id" class="form-control" required>
                <option value="">-- Pilih --</option>

                <optgroup label="Peralatan">
                    @foreach ($peralatans as $peralatan)
                        <option value="{{ $peralatan->id }}">
                            {{ $peralatan->nama_peralatan }} -
                            Rp{{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                        </option>
                    @endforeach
                </optgroup>

                <optgroup label="Paket Penyewaan">
                    @foreach ($pakets as $paket)
                        <option value="{{ $paket->id }}">
                            {{ $paket->nama_paket }} -
                            Rp{{ number_format($paket->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </optgroup>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Sewa</label>
            <input type="date" name="tanggal_sewa"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Transaksi
        </button>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
