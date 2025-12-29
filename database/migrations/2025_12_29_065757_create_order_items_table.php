<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            $table->integer('quantity');
            $table->decimal('price', 15, 0);
            $table->integer('discount')->default(0);
            $table->decimal('total_price', 15, 0);
            
            $table->string('note')->nullable(); // Ghi chú text
            
            // --- QUAN TRỌNG: PHẢI CÓ DÒNG NÀY ---
            $table->string('attachment')->nullable(); // Để lưu file ảnh/word upload thêm
            // ------------------------------------

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};