<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // <--- 1. NHỚ THÊM DÒNG NÀY

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Dọn sạch dữ liệu cũ (Cách chuẩn cho mọi Database: SQLite, MySQL...)
        Schema::disableForeignKeyConstraints(); // Tắt kiểm tra khóa ngoại
        
        User::truncate();
        Customer::truncate();
        Product::truncate();
        Order::truncate();
        OrderItem::truncate();
        
        Schema::enableForeignKeyConstraints(); // Bật lại

        // 2. Tạo Tài khoản quản trị & Nhân viên
        $admin = User::create([
            'name' => 'Sếp Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'phone' => '0909123456',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Nhân Viên Sale',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'staff',
            'phone' => '0909111222',
            'is_active' => true,
        ]);

        // 3. Tạo 50 Khách hàng (Đã bỏ email để tránh lỗi)
        $customers = [];
        $ho = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Huỳnh', 'Hoàng', 'Phan', 'Vũ', 'Võ', 'Đặng'];
        $ten = ['Huy', 'Khang', 'Bảo', 'Minh', 'Phúc', 'Anh', 'Khoa', 'Phát', 'Đạt', 'Dũng', 'Lan', 'Hương', 'Thảo'];
        
        for ($i = 1; $i <= 50; $i++) {
            $fullName = $ho[array_rand($ho)] . ' ' . $ten[array_rand($ten)];
            
            $customers[] = Customer::create([
                'name' => $fullName,
                'phone' => '09' . rand(10000000, 99999999),
                'address' => 'Quận ' . rand(1, 12) . ', TP.HCM',
            ]);
        }

        // 4. Tạo 20 Sản phẩm Thời trang
        $products = [];
        $items = [
            ['name' => 'Áo Thun Polo', 'price' => 250000],
            ['name' => 'Sơ Mi Công Sở', 'price' => 350000],
            ['name' => 'Quần Jean Slimfit', 'price' => 550000],
            ['name' => 'Váy Dạ Hội', 'price' => 1200000],
            ['name' => 'Áo Khoác Bomber', 'price' => 650000],
            ['name' => 'Quần Tây Âu', 'price' => 450000],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $item = $items[array_rand($items)];
            $products[] = Product::create([
                'sku' => 'SP-' . strtoupper(uniqid()),
                'name' => $item['name'] . ' Mẫu ' . $i,
                'price' => $item['price'],
                'stock_quantity' => rand(10, 100),
                'image' => null, 
                'size' => ['S', 'M', 'L', 'XL'][rand(0, 3)],
                'color' => ['Đen', 'Trắng', 'Xanh Navy', 'Be'][rand(0, 3)],
                'material' => ['Cotton', 'Kaki', 'Jeans', 'Lụa'][rand(0, 3)],
                'gender' => ['nam', 'nu', 'unisex'][rand(0, 2)],
            ]);
        }

        // 5. Tạo 100 Đơn hàng
        for ($i = 1; $i <= 100; $i++) {
            $createdAt = Carbon::now()->subDays(rand(0, 60))->setHour(rand(8, 20));
            $statusList = ['new', 'processing', 'done', 'cancel'];
            $status = $statusList[rand(0, 3)];

            $order = Order::create([
                'customer_id' => $customers[array_rand($customers)]->id,
                'user_id' => $admin->id,
                'total_amount' => 0, 
                'status' => $status,
                'note' => 'Đơn hàng demo #' . $i,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'delivery_date' => $createdAt->copy()->addDays(3),
            ]);

            $totalAmount = 0;
            $itemCount = rand(1, 3);
            
            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products[array_rand($products)];
                $qty = rand(1, 2);
                $price = $product->price;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                    'total_price' => $qty * $price,
                ]);

                $totalAmount += ($qty * $price);
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }
}