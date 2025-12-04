<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // nama produk (Bibit Sengon, Cengkeh, dll)
            $table->text('deskripsi')->nullable(); // deskripsi
            $table->decimal('harga', 12, 2)->default(0); // harga per satuan
            $table->integer('stok')->default(0); // stok
            $table->string('foto')->nullable(); // path gambar
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('products');
    }
};
