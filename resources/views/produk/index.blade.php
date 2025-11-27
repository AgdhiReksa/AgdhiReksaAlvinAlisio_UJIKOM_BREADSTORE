@extends('layouts.master')

@section('title', 'Data Produk')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Produk</h3>
                    <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i> Tambah Produk
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Produk</th>
                                <th>Nama Produk</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produks as $produk)
                            <tr>
                                <td>{{ $produk->ProdukID }}</td>
                                <td>{{ $produk->NamaProduk }}</td>
                                <td>{{ $produk->Stok }}</td>
                                <td>{{ number_format($produk->Harga, 2) }}</td>
                                <td>
                                    <a href="{{ route('produk.edit', $produk->ProdukID) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('produk.destroy', $produk->ProdukID) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center">Belum ada data produk</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- /.card-body -->
            </div>
        </div>
    </section>
</div>
@endsection
