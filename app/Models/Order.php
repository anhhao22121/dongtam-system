<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 
        'subtotal', 
        'shipping_fee', 
        'is_free_ship', 
        'vat_amount', 
        'total_amount', 
        'delivery_date', 
        'status',
        'note' // Đừng quên cái này sếp nhé, form có nhập mà không lưu thì phí
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}