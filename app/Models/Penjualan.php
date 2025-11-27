<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $primaryKey = 'PenjualanID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'PenjualanID',
        'PelangganID',
        'JumlahProduk',
        'TanggalPenjualan',
        'Diskon',
        'TotalHarga',
        'Status'
    ];

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'PenjualanID', 'PenjualanID');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'PelangganID', 'PelangganID');
    }
}
