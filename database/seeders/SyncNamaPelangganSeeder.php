<?php

namespace Database\Seeders;

use App\Models\DetailPenjualan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SyncNamaPelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DetailPenjualan::with('penjualan.pelanggan')->get()->each(function ($detail) {
            if ($detail->penjualan && $detail->penjualan->pelanggan) {
                $detail->update(['nama_pelanggan' => $detail->penjualan->pelanggan->NamaPelanggan]);
            }
        });
    }
}
