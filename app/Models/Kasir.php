<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    use HasFactory;

    protected $primaryKey = 'KasirID';
    public $incrementing = false; // ID manual seperti P001
    protected $keyType = 'string';

    protected $fillable = [
        'KasirID',
        'NamaKasir',
        'Password'
    ];
}
