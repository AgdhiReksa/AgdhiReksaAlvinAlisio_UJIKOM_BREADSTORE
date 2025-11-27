@extends('layouts.master')

@section('title', 'Edit Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Edit Penjualan</h3></div>
                <div class="card-body">
                    <form action="{{ route('penjualan.update', $penjualan->PenjualanID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>ID Penjualan</label>
                            <input type="text" class="form-control" value="{{ $penjualan->PenjualanID }}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="PelangganID" class="form-control" required>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->PelangganID }}" {{ $pelanggan->PelangganID == $penjualan->PelangganID ? 'selected' : '' }}>
                                        {{ $pelanggan->NamaPelanggan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Penjualan</label>
                            <input type="date" name="TanggalPenjualan" class="form-control" value="{{ $penjualan->TanggalPenjualan }}" required>
                        </div>

                        <div class="form-group">
                            <label>Produk</label>
                            <select name="ProdukID" class="form-control" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($produks as $produk)
                                    <option value="{{ $produk->ProdukID }}" data-harga="{{ $produk->Harga }}" data-stok="{{ $produk->Stok }}">{{ $produk->NamaProduk }} (Stok: {{ $produk->Stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Produk</label>
                            <input type="number" name="JumlahProduk" class="form-control" placeholder="Jumlah" value="{{ $penjualan->JumlahProduk }}" required>
                        </div>

                        <div class="form-group">
                            <label for="Diskon">Diskon</label>
                            <input type="number" step="0.01" placeholder="1-99%" name="Diskon" class="form-control" value="{{ $penjualan->Diskon }}" required>
                        </div>

                        <div class="form-group">
                            <label for="TotalHarga">Total Harga</label>
                            <input type="number" step="0.01" name="TotalHarga" class="form-control" value="{{ $penjualan->TotalHarga }}" readonly required>
                        </div>
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
