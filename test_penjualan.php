<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Pelanggan;

// Get first pelanggan and produk
$pelanggan = Pelanggan::first();
$produk = Produk::where('Stok', '>', 0)->first();

if (!$pelanggan || !$produk) {
    echo "No pelanggan or produk with stock found.\n";
    exit;
}

// Generate PenjualanID
$lastPenjualan = Penjualan::orderBy('PenjualanID', 'desc')->first();
if ($lastPenjualan) {
    $lastNumber = intval(substr($lastPenjualan->PenjualanID, 2));
    $nextNumber = $lastNumber + 1;
} else {
    $nextNumber = 1;
}
$penjualanID = 'PJ' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

$totalHarga = $produk->Harga * 1; // JumlahProduk = 1

try {
    $penjualan = Penjualan::create([
        'PenjualanID' => $penjualanID,
        'PelangganID' => $pelanggan->PelangganID,
        'TanggalPenjualan' => date('Y-m-d'),
        'TotalHarga' => $totalHarga,
        'Status' => 'belum lunas'
    ]);

    DetailPenjualan::create([
        'PenjualanID' => $penjualanID,
        'ProdukID' => $produk->ProdukID,
        'JumlahProduk' => 1,
        'SubTotal' => $totalHarga,
        'NamaProduk' => $produk->NamaProduk,
        'nama_pelanggan' => $pelanggan->NamaPelanggan
    ]);

    $produk->Stok -= 1;
    $produk->save();

    echo "Penjualan created successfully!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
