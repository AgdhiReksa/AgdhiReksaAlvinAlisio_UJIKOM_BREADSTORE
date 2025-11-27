@extends('layouts.master')

@section('title', 'Struk Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h3>Struk Penjualan</h3></div>
                <div class="card-body" id="struk-content">
                    <div class="text-center">
                        <h4>BREAD STORE</h4>
                        <p>Bandung</p>
                        <p>Telp: (021) 12345678</p>
                        <hr>
                    </div>
                    <p><strong>ID Penjualan:</strong> {{ $penjualan->PenjualanID }}</p>
                    <p><strong>Tanggal Penjualan:</strong> {{ $penjualan->TanggalPenjualan }}</p>
                    <hr>
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Nama Pelanggan</th>
                                <th>Jumlah</th>
                                <th>Diskon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan->details as $detail)
                                <tr>
                                    <td>{{ $detail->produk->NamaProduk }}</td>
                                    <td>{{ $detail->nama_pelanggan }}</td>
                                    <td>{{ $detail->penjualan->JumlahProduk }}</td>
                                    <td>{{ $detail->penjualan->Diskon, 2}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <hr>
                    @php
                        $total = 0;
                        foreach ($penjualan->details as $detail) {
                            $total += $detail->TotalHarga;
                        }
                    @endphp
                    <p class="text-right"><strong>Total: {{ number_format($detail->penjualan->TotalHarga, 2) }}</strong></p>
                    <p><strong>Status Pembayaran:</strong> {{ $penjualan->Status }}</p>
                    <div class="text-center">
                        <p>Terima Kasih atas Kunjungan Anda!</p>
                    </div>
                </div>
                <div class="card-footer">
                    <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
                    <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #struk-content, #struk-content * {
        visibility: visible;
    }
    #struk-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
@endsection
