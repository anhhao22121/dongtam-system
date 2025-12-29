<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku', 
        'name', 
        'gender', // <--- THÊM DÒNG NÀY (Giới tính)
        'image',  // <--- THÊM DÒNG NÀY (Hình ảnh)
        'size', 
        'color', 
        'material', 
        'price', 
        'stock_quantity', 
        'sold_quantity', 
        'discount'
    ];

    // Logic OOP: Kiểm tra xem còn hàng không?
    public function isInStock($quantity)
    {
        return $this->stock_quantity >= $quantity;
    }
}