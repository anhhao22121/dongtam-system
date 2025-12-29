<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique(); // Mã sản phẩm
            $table->string('name');          // Tên sản phẩm
            
            // --- 2 CỘT MỚI THÊM VÀO ---
            $table->string('gender')->default('unisex'); // Nam/Nữ/Unisex
            $table->string('image')->nullable();         // Đường dẫn ảnh
            // ---------------------------

            $table->string('size');
            $table->string('color');
            $table->string('material')->nullable();
            $table->decimal('price', 15, 0); // Giá bán
            $table->integer('stock_quantity')->default(0); // Tồn kho
            $table->integer('sold_quantity')->default(0);  // Đã bán
            $table->integer('discount')->default(0);       // Giảm giá
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};