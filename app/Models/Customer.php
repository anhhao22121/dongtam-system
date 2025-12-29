<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Các trường cho phép nhập liệu (An toàn dữ liệu)
    protected $fillable = ['name', 'phone', 'address'];

    // Quan hệ: Một khách hàng có nhiều đơn hàng
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
}