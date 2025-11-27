@extends('layouts.master')

@section('title', 'Edit Produk')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Produk</h3>
                </div>

                <form action="{{ route('produk.update', $produk->ProdukID) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="ProdukID">ID Produk</label>
                            <input type="text" class="form-control" value="{{ $produk->ProdukID }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="NamaProduk">Nama Produk</label>
                            <input type="text" name="NamaProduk" class="form-control" value="{{ $produk->NamaProduk }}" required>
                        </div>

                        <div class="form-group">
                            <label for="Harga">Harga</label>
                            <input type="number" step="0.01" name="Harga" class="form-control" value="{{ $produk->Harga }}" required>
                        </div>

                        <div class="form-group">
                            <label for="Stok">Stok</label>
                            <input type="number" name="Stok" class="form-control" value="{{ $produk->Stok }}" required>
                        </div>

                        <!-- Hapus input Deskripsi -->
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
