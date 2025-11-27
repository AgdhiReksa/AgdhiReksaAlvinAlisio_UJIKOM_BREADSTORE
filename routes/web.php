<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;


// LOGIN
Route::get('/login', function () {
    return view('home.login');
Route::post('/home.dashboard', [LoginController::class, 'home.dashboard'])->name('login.submit');
});


Route::get('/', function () {
    return view('home.dashboard');
});

// KASIR
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::get('/kasir/create', [KasirController::class, 'create'])->name('kasir.create');
Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/kasir/{KasirID}/edit', [KasirController::class, 'edit'])->name('kasir.edit');
Route::put('/kasir/{KasirID}', [KasirController::class, 'update'])->name('kasir.update');
Route::delete('/kasir/{KasirID}', [KasirController::class, 'destroy'])->name('kasir.destroy');

// PELANGGAN
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{PelangganID}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/{PelangganID}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{PelangganID}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

// PENJUALAN
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{PenjualanID}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{PenjualanID}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{PenjualanID}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

// Halaman pembayaran
Route::get('/penjualan/{PenjualanID}/bayar', [PenjualanController::class, 'bayar'])->name('penjualan.bayar');
Route::post('/penjualan/{PenjualanID}/bayar', [PenjualanController::class, 'bayarStore'])->name('penjualan.bayarStore');

// PRODUK
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/{ProdukID}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{ProdukID}', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/{ProdukID}', [ProdukController::class, 'destroy'])->name('produk.destroy');

// DETAIL PENJUALAN
Route::get('/detailpenjualan', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
Route::get('/detailpenjualan/create', [DetailPenjualanController::class, 'create'])->name('detailpenjualan.tambah');
Route::post('/detailpenjualan', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
Route::get('/detailpenjualan/{id}/edit', [DetailPenjualanController::class, 'edit'])->name('detailpenjualan.edit');
Route::put('/detailpenjualan/{id}', [DetailPenjualanController::class, 'update'])->name('detailpenjualan.update');
Route::delete('/detailpenjualan/{id}', [DetailPenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');

// Struk
Route::get('/detailpenjualan', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
Route::get('/detailpenjualan/{PenjualanID}/struk', [DetailPenjualanController::class, 'showStruk'])->name('struk.penjualan');

// DISKON
Route::get('diskon', [DiskonController::class, 'index'])->name('diskon.index');
Route::get('diskon/create', [DiskonController::class, 'create'])->name('diskon.create');
Route::post('diskon', [DiskonController::class, 'store'])->name('diskon.store');
Route::get('/diskon/{id}/edit', [DiskonController::class, 'edit'])->name('diskon.edit');
Route::put('/diskon/{id}', [DiskonController::class, 'update'])->name('diskon.update');
Route::delete('/diskon/{id}', [DiskonController::class, 'destroy'])->name('diskon.destroy');
