<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        // Mengambil data detail penjualan beserta penjualan dan produk
        $detailPenjualans = DetailPenjualan::with(['penjualan', 'produk'])->get();
        return view('detailpenjualan.index', compact('detailPenjualans'));
    }

    public function showStruk($PenjualanID)
    {
        // Mengambil data penjualan berdasarkan ID
        $penjualan = Penjualan::with(['details', 'pelanggan'])->findOrFail($PenjualanID);
        return view('detailpenjualan.struk', compact('penjualan'));
    }
}
