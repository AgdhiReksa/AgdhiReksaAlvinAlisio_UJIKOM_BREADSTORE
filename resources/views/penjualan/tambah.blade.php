@extends('layouts.master')

@section('title', 'Tambah Penjualan')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Penjualan</h1>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Penjualan</h3>
                </div>

                <form action="{{ route('penjualan.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="PelangganID">Pelanggan</label>
                            <select name="PelangganID" class="form-control" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->PelangganID }}">{{ $pelanggan->NamaPelanggan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="TanggalPenjualan">Tanggal Penjualan</label>
                            <input type="date" name="TanggalPenjualan" class="form-control" value="{{ old('TanggalPenjualan', $today) }}" required>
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
                            <input type="number" name="JumlahProduk" class="form-control" placeholder="Jumlah" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="Diskon">Diskon</label>
                            <input type="number" step="0.01" placeholder="1-99%" name="Diskon" class="form-control" id="diskon" required>
                        </div>

                        <div class="form-group">
                            <label for="TotalHarga">Total Harga</label>
                            <input type="number" step="0.01" name="TotalHarga" class="form-control" id="total-harga" readonly required>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        function updateTotalHarga() {
            var selectedOption = $('select[name="ProdukID"] option:selected');
            var harga = selectedOption.data('harga') || 0;
            var jumlah = $('input[name="JumlahProduk"]').val() || 0;
            var total = harga * jumlah;
            $('#total-harga').val(total.toFixed(2));
        }

        $('select[name="ProdukID"]').change(updateTotalHarga);
        $('input[name="JumlahProduk"]').on('input', updateTotalHarga);
    });
</script>
@endsection
