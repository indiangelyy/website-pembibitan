<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProductSeeder extends Seeder {
    public function run(){
        Produk::create([
            'nama' => 'Bibit Sengon',
            'deskripsi' => 'Bibit sengon siap tanam',
            'harga' => 15000,
            'stok' => 100,
            'foto' => null
        ]);

        Produk::create([
            'nama' => 'Bibit Cengkeh',
            'deskripsi' => 'Bibit cengkeh unggul',
            'harga' => 50000,
            'stok' => 50,
            'foto' => null
        ]);

        Produk::create([
            'nama' => 'Bibit Jati',
            'deskripsi' => 'Bibit jati berkualitas',
            'harga' => 25000,
            'stok' => 30,
            'foto' => null
        ]);
    }
}
