<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $fillable = ['id_user', 'total', 'status'];

    public function items()
    {
        return $this->hasMany(PembelianItem::class, 'pembelian_id', 'id');
    }

    // Tambahkan relasi ini
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}

