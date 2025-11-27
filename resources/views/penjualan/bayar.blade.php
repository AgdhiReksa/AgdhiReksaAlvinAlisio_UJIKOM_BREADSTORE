@extends('layouts.master')

@section('title', 'Pembayaran Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Pembayaran Penjualan</h3></div>
                <div class="card-body">
                    <p><strong>Penjualan ID:</strong> {{ $penjualan->PenjualanID }}</p>
                    <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->NamaPelanggan ?? '-' }}</p>
                    <p><strong>Diskon:</strong> {{ $penjualan->Diskon}}</p>
                    <p><strong>Total Harga:</strong> {{ number_format($penjualan->TotalHarga, 2) }}</p>

                    <h5>Detail Produk:</h5>
                    <ul>
                        @foreach($penjualan->details as $detail)
                            <li>{{ $detail->produk->NamaProduk }} x {{ $detail->JumlahProduk }} = {{ number_format($detail->SubTotal,2) }}</li>
                        @endforeach
                    </ul>

                    <form action="{{ route('penjualan.bayarStore', $penjualan->PenjualanID) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
