<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianItem extends Model
{
    protected $table = 'pembelian_items';

    protected $fillable = ['pembelian_id', 'product_id', 'jumlah', 'harga'];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id', 'id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_id', 'id');
    }
}
