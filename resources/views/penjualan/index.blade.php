@extends('layouts.master')

@section('title', 'Data Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Penjualan</h3>
                    <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i>Tambah Penjualan</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Penjualan</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Diskon</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penjualans as $penjualan)
                                <tr>
                                    <td>{{ $penjualan->PenjualanID }}</td>
                                    <td>{{ $penjualan->pelanggan ? $penjualan->pelanggan->NamaPelanggan : '-' }}</td>
                                    <td>
                                        @foreach($penjualan->details as $detail)
                                            {{ $detail->produk ? $detail->produk->NamaProduk : '-' }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $penjualan->JumlahProduk }}</td>
                                    <td>{{ $penjualan->Diskon}}</td>
                                    <td>{{ number_format($penjualan->TotalHarga ,2) }}</td>
                                    <td>{{ $penjualan->TanggalPenjualan }}</td>
                                    <td>{{ $penjualan->Status }}</td>
                                    <td>
                                        @if($penjualan->Status == 'belum lunas')
                                            <a href="{{ route('penjualan.bayar', $penjualan->PenjualanID) }}" class="btn btn-success btn-sm">Bayar</a>
                                        @endif
                                        <a href="{{ route('penjualan.edit', $penjualan->PenjualanID) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i>Edit</a>
                                        <form action="{{ route('penjualan.destroy', $penjualan->PenjualanID) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i>Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center">Belum ada data penjualan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
