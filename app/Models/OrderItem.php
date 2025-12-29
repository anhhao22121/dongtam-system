<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'price', 
        'discount',      // Tên đúng theo migration (không phải discount_percent)
        'total_price',   // Bắt buộc có để lưu Thành tiền
        'note',
        'attachment'     // Cột mới để lưu file ảnh hoặc word
    ];

    // Quan hệ 1: Chi tiết này thuộc về Đơn hàng nào?
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Quan hệ 2: Chi tiết này là Sản phẩm nào?
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}