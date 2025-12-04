<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'foto'
    ];
}
