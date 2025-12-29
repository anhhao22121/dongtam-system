<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo 50 Khách hàng
        $customers = Customer::factory(50)->create();

        // 2. Tạo 100 Sản phẩm
        $products = Product::factory(100)->create();

        // 3. Tạo 500 Đơn hàng
        Order::factory(500)->make()->each(function ($order) use ($customers, $products) {
            
            // Gán đơn hàng cho 1 khách bất kỳ
            $order->customer_id = $customers->random()->id;
            $order->save();

            // Tạo chi tiết đơn hàng
            $randomProducts = $products->random(rand(1, 5));
            $totalAmount = 0;

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $price = $product->price;
                
                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                    'total_price' => $qty * $price, // <--- SỬA LỖI TẠI ĐÂY: Thêm cột này vào
                    'created_at' => $order->created_at, 
                    'updated_at' => $order->created_at,
                ]);

                $totalAmount += ($qty * $price);
            }

            // Cập nhật lại tổng tiền cho đơn hàng
            $order->update(['total_amount' => $totalAmount]);
        });
    }
}