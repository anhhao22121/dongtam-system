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
            
            // --- CẬP NHẬT: Dùng cú pháp này để liên kết chặt chẽ với bảng customers ---
            // Nếu xóa khách hàng -> Xóa luôn đơn hàng của khách đó (cascade)
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            
            // Các cột tiền nong (Giữ nguyên như của bạn là OK)
            $table->decimal('subtotal', 15, 0)->default(0);     // Tổng tiền hàng
            $table->decimal('shipping_fee', 15, 0)->default(0); // Phí ship
            $table->boolean('is_free_ship')->default(false);    
            $table->decimal('vat_amount', 15, 0)->default(0);   // Tiền thuế
            $table->decimal('total_amount', 15, 0)->default(0); // Tổng thanh toán
            
            $table->date('delivery_date')->nullable();
            $table->string('status')->default('new');
            
            $table->text('note')->nullable(); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
