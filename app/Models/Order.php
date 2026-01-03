<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 
        'user_id', // --- MỚI: ID nhân viên xử lý đơn
        'subtotal', 
        'shipping_fee', 
        'is_free_ship', 
        'vat_amount', 
        'total_amount', 
        'delivery_date', 
        'status',
        'note' 
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // --- MỚI: Đơn hàng thuộc về 1 nhân viên xử lý ---
    public function user()
    {
        // Liên kết: 1 Đơn hàng thuộc về 1 User (người tạo/xử lý)
        return $this->belongsTo(User::class, 'user_id');
    }
}