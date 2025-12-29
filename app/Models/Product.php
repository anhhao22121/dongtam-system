<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'size', 'color', 'material', 
        'stock_quantity', 'sold_quantity', 'price'
    ];

    // Logic OOP: Kiểm tra xem còn hàng không?
    public function isInStock($quantity)
    {
        return $this->stock_quantity >= $quantity;
    }
}