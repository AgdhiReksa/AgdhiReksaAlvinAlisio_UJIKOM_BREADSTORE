<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    // Menampilkan daftar pelanggan
    public function index()
    {
        $kasirs = Kasir::all();
        return view('kasir.index', compact('kasirs'));
    }

    // Halaman tambah Kasir
    public function create()
    {
    $lastKasir = Kasir::orderBy('KasirID', 'desc')->first();
    $nextNumber = $lastKasir ? intval(substr($lastKasir->KasirID, 2)) + 1 : 1;
    $KasirID = 'ID' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return view('kasir.tambah', compact('KasirID'));
    }

    // Simpan data Kasir baru
    public function store(Request $request)
    {
        $request->validate([
            'NamaKasir' => 'required',
            'Password' => 'required',
        ]);

    // Untuk mengisi KasirID secara otomatis
    $lastKasir = Kasir::orderBy('KasirID', 'desc')->first();
    $nextNumber = $lastKasir ? intval(substr($lastKasir->KasirID, 2)) + 1 : 1;
    $KasirID = 'ID' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Kasir::create([
            'KasirID'    => $KasirID,
            'NamaKasir'  => $request->NamaKasir,
            'Password'   => $request->Password,
        ]);

        return redirect()->route('kasir.index')
                         ->with('success', 'Data Kasir berhasil ditambahkan.');
    }

    // Untuk halaman edit Kasir
    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('kasir.edit', compact('kasir'));
    }

    // Update data Kasir
    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaKasir' => 'required',
            'Password'  => 'required',
        ]);

        $kasir = Kasir::findOrFail($id);
        $kasir->update($request->all());

        return redirect()->route('kasir.index')
                         ->with('success', 'Data Kasir berhasil diperbarui.');
    }

    // Hapus data Kasir
    public function destroy($id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')
                         ->with('success', 'Data Kasir berhasil dihapus.');
    }
}
