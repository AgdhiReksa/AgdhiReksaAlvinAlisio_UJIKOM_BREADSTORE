@extends('layouts.master')

@section('title', 'Tambah Produk')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Produk</h3>
                </div>

                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="NamaProduk">Nama Produk</label>
                            <input type="text" id="NamaProduk" name="NamaProduk" class="form-control" value="{{ old('NamaProduk') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="Harga">Harga</label>
                            <input type="number" id="Harga" step="0.01" name="Harga" class="form-control" value="{{ old('Harga') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="Stok">Stok</label>
                            <input type="number" id="Stok" name="Stok" class="form-control" value="{{ old('Stok') }}" required>
                        </div>

                        <!-- Hapus input Deskripsi -->
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
