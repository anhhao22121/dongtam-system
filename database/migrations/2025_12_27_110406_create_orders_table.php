<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // --- MỚI: LIÊN KẾT NHÂN VIÊN XỬ LÝ ---
            // nullable(): Vì đơn mới tạo có thể chưa có nhân viên nhận
            // onDelete('set null'): Nếu nhân viên nghỉ việc (xóa nick), đơn hàng vẫn còn đó, chỉ mất người phụ trách
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            // --- CŨ: LIÊN KẾT KHÁCH HÀNG (Giữ nguyên) ---
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            
            // --- CŨ: CÁC CỘT TIỀN TỆ (Giữ nguyên tuyệt đối để không lỗi hệ thống) ---
            $table->decimal('subtotal', 15, 0)->default(0);     // Tổng tiền hàng
            $table->decimal('shipping_fee', 15, 0)->default(0); // Phí ship
            $table->boolean('is_free_ship')->default(false);    
            $table->decimal('vat_amount', 15, 0)->default(0);   // Tiền thuế
            $table->decimal('total_amount', 15, 0)->default(0); // Tổng thanh toán
            
            // --- CÁC CỘT KHÁC (Giữ nguyên) ---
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