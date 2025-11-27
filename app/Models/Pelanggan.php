<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $primaryKey = 'PelangganID';
    public $incrementing = false; // ID manual seperti P001
    protected $keyType = 'string';

    protected $fillable = [
        'PelangganID',
        'NamaPelanggan',
        'Alamat',
        'NomorTelepon'
    ];

    // Relasi ke penjualan
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'PelangganID', 'PelangganID');
    }
}
