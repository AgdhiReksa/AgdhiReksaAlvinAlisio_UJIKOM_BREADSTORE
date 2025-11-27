<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Menampilkan daftar pelanggan
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggan.index', compact('pelanggans'));
    }

    // Halaman tambah pelanggan
    public function create()
    {
    $lastPelanggan = Pelanggan::orderBy('PelangganID', 'desc')->first();
    $nextNumber = $lastPelanggan ? intval(substr($lastPelanggan->PelangganID, 2)) + 1 : 1;
    $PelangganID = 'P' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return view('pelanggan.tambah', compact('PelangganID'));
    }

    // Simpan data pelanggan baru
    public function store(Request $request)
    {
        $request->validate([
            'NamaPelanggan' => 'required',
            'Alamat' => 'required',
            'NomorTelepon' => 'required',
        ]);

    // Generate PelangganID
    $lastPelanggan = pelanggan::orderBy('PelangganID', 'desc')->first();
    $nextNumber = $lastPelanggan ? intval(substr($lastPelanggan->PelangganID, 2)) + 1 : 1;
    $PelangganID = 'P' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Pelanggan::create([
            'PelangganID'    => $PelangganID,
            'NamaPelanggan'  => $request->NamaPelanggan,
            'Alamat'         => $request->Alamat,
            'NomorTelepon'   => $request->NomorTelepon,
        ]);

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    // Halaman edit pelanggan
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Update data pelanggan
    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaPelanggan' => 'required',
            'Alamat'        => 'required',
            'NomorTelepon'  => 'required',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // Hapus data pelanggan
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
