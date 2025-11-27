<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        return view('produk.tambah');
    }

    public function store(Request $request)
    {
        // Validasi input (hapus 'Deskripsi')
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
        ]);

        // Membuat produk baru dengan ID yang digenerate otomatis
        $produk = new Produk();
        $produk->ProdukID = Produk::generateProdukID();  // Sekarang method ada
        $produk->NamaProduk = $request->NamaProduk;
        $produk->Harga = $request->Harga;
        $produk->Stok = $request->Stok;  // Perbaiki dari 'Stock' ke 'Stok'
        // Hapus assign Deskripsi
        $produk->save();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($ProdukID)
    {
        $produk = Produk::where('ProdukID', $ProdukID)->firstOrFail();
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $ProdukID)
    {
        // Tambahkan validasi (hapus 'Deskripsi')
        $request->validate([
            'NamaProduk' => 'required|string|max:255',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
        ]);

        $produk = Produk::where('ProdukID', $ProdukID)->firstOrFail();
        $produk->update($request->only(['NamaProduk', 'Harga', 'Stok']));  // Hapus 'Deskripsi'
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($ProdukID)
    {
        $produk = Produk::where('ProdukID', $ProdukID)->firstOrFail();
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
