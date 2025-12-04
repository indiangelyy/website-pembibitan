<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('carts', function (Blueprint $table) {
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('jumlah')->default(1);
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('carts');
    }
};
