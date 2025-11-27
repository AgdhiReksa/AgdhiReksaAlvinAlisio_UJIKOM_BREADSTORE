<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tentukan kolom yang dapat diisi secara massal (hapus 'Deskripsi')
    protected $fillable = ['ProdukID', 'NamaProduk', 'Harga', 'Stok'];

    // Menentukan ID Produk akan menjadi primary key
    protected $primaryKey = 'ProdukID';

    // Menonaktifkan auto-increment karena primary key adalah string
    public $incrementing = false;

    // Tipe data primary key
    protected $keyType = 'string';

    // Menggunakan timestamps
    public $timestamps = true;

    // Method untuk generate ProdukID unik
    public static function generateProdukID()
    {
        // Generate ID unik, misalnya 'PRD' + timestamp + random
        // Pastikan panjang <= 10 sesuai migration
        do {
            $id = 'PRD' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6)); // Panjang total ~10
        } while (self::where('ProdukID', $id)->exists()); // Pastikan unik

        return $id;
    }
}
