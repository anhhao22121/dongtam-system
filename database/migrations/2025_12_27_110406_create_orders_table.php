<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            
            // Các cột tiền nong chi tiết
            $table->decimal('subtotal', 15, 0)->default(0);     // Tổng tiền hàng
            $table->decimal('shipping_fee', 15, 0)->default(0); // Phí ship
            $table->boolean('is_free_ship')->default(false);    // Có freeship không?
            $table->decimal('vat_amount', 15, 0)->default(0);   // Tiền thuế
            $table->decimal('total_amount', 15, 0)->default(0); // Tổng thanh toán cuối cùng
            
            $table->date('delivery_date')->nullable();
            $table->string('status')->default('new');
            
            $table->text('note')->nullable(); // Em vẫn giữ cột này để lưu cái Ghi chú trong Form
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
