<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan', 'details.produk')->where('Status', 'belum lunas')->get();
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = \App\Models\Pelanggan::all();
        $produks = \App\Models\Produk::where('Stok', '>', 0)->get();
        $today = date('Y-m-d');
        return view('penjualan.tambah', compact('pelanggans', 'produks', 'today'));
    }

    public function store(Request $request)
{
    // Validasi input form
    $request->validate([
        'PelangganID' => 'required',
        'TanggalPenjualan' => 'required|date',
        'ProdukID' => 'required',
        'JumlahProduk' => 'required',
    ]);

    // Ambil data produk yang dipilih
    $produk = \App\Models\Produk::findOrFail($request->ProdukID);
    $pelanggan = \App\Models\Pelanggan::findOrFail($request->PelangganID);

    // Cek jika stok cukup
    if ($produk->Stok < $request->JumlahProduk) {
        return back()->withErrors(['JumlahProduk' => 'Stok tidak cukup untuk produk ' . $produk->NamaProduk]);
    }

    // Untuk mengisi PenjualanID Otomatis
    $lastPenjualan = Penjualan::orderBy('PenjualanID', 'desc')->first();
    $nextNumber = $lastPenjualan ? intval(substr($lastPenjualan->PenjualanID, 2)) + 1 : 1;
    $penjualanID = 'PJ' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

    // Hitung total harga dan diskon
    $diskon = $produk->Harga % $request->JumlahProduk;
    $totalHarga = $produk->Harga * $request->JumlahProduk;


    // Simpan data penjualan
    $penjualan = Penjualan::create([
        'PenjualanID' => $penjualanID,
        'PelangganID' => $request->PelangganID,
        'JumlahProduk' => $request->JumlahProduk,
        'TanggalPenjualan' => $request->TanggalPenjualan,
        'Diskon' => $diskon,
        'TotalHarga' => $totalHarga,
        'Status' => 'belum lunas'
    ]);

    // Simpan detail penjualan dan masukkan NamaProduk
    DetailPenjualan::create([
        'PenjualanID' => $penjualanID,
        'ProdukID' => $request->ProdukID,
        'JumlahProduk' => $request->JumlahProduk,
        'Diskon' => $diskon,
        'SubTotal' => $totalHarga,
        'NamaProduk' => $produk->NamaProduk,  // untuk menambahkan NamaProduk
        'nama_pelanggan' => $pelanggan->NamaPelanggan
    ]);

    // Mengurangi stok produk
    $produk->Stok -= $request->JumlahProduk;
    $produk->save();

    // respon
    return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dibuat');
}


    public function edit($id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);
        $pelanggans = \App\Models\Pelanggan::all();
        $produks = \App\Models\Produk::where('Stok', '>', 0)->get();
        return view('penjualan.edit', compact('penjualan', 'pelanggans', 'produks'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'PelangganID' => 'required',
        'TanggalPenjualan' => 'required|date',
        'ProdukID' => 'required',
        'JumlahProduk' => 'required',
    ]);

    // Ambil data produk yang dipilih
    $produk = \App\Models\Produk::findOrFail($request->ProdukID);
    $pelanggan = \App\Models\Pelanggan::findOrFail($request->PelangganID);

    // Cek jika stok cukup
    if ($produk->Stok < $request->JumlahProduk) {
        return back()->withErrors(['JumlahProduk' => 'Stok tidak cukup untuk produk ' . $produk->NamaProduk]);
    }

    // Mengurangi stok produk
    $produk->Stok -= $request->JumlahProduk;
    $produk->save();

        $penjualan = Penjualan::findOrFail($id);
        $penjualan->update($request->all());
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);

        // Untuk stok
        foreach ($penjualan->details as $detail) {
            $produk = \App\Models\Produk::findOrFail($detail->ProdukID);
            $produk->Stok += $detail->JumlahProduk;
            $produk->save();
        }

        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }

    // untuk melakukan pembayaran
    public function bayar($id)
    {
        $penjualan = Penjualan::with('details.produk', 'pelanggan')->findOrFail($id);
        return view('penjualan.bayar', compact('penjualan'));
    }

    public function bayarStore($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->Status = 'lunas';
        $penjualan->save();

        // Update status detail penjualan ke lunas
        DetailPenjualan::where('PenjualanID', $penjualan->PenjualanID)->update(['Status' => 'lunas']);

        // Hapus data pelanggan setelah pembayaran
        $pelanggan = $penjualan->pelanggan;
        if ($pelanggan) {
            $pelanggan->delete();
        }

        return redirect()->route('detailpenjualan.index')->with('success', 'Pembayaran berhasil dan data pelanggan dihapus');
    }
}
