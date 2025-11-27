@extends('layouts.master')

@section('title', 'Data Detail Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Detail Penjualan</h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID Penjualan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah Produk</th>
                                <th>Diskon</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detailPenjualans as $detailPenjualan)
                                <tr>
                                    <td>{{ $detailPenjualan->penjualan ? $detailPenjualan->penjualan->PenjualanID : '-' }}</td>
                                    <td>{{ $detailPenjualan->produk ? $detailPenjualan->produk->NamaProduk : '-' }}</td>
                                    <td>{{ $detailPenjualan->penjualan->JumlahProduk }}</td>
                                    <td>{{ $detailPenjualan->penjualan->Diskon }}</td>
                                    <td>{{ number_format($detailPenjualan->penjualan->TotalHarga, 2) }}</td>
                                    <td>{{ $detailPenjualan->Status }}</td>
                                    <td>
                                        <a href="{{ route('struk.penjualan', $detailPenjualan->PenjualanID) }}" class="btn btn-info btn-sm">Cetak Struk</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center">Belum ada data detail penjualan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
