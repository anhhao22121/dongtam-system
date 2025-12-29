<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'design_image', 
        'quantity', 'price', 'discount_percent', 'note'
    ];

    // Quan hệ: Chi tiết này thuộc về sản phẩm nào?
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}