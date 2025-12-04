<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\User;

class Keranjang extends Model
{
    protected $table = 'carts';

    protected $fillable = [
        'id_user',
        'product_id',
        'jumlah'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
