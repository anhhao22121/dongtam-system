<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $currentYear = date('Y');

        // --- 1. KPI CARDS (So sánh Hôm nay vs Hôm qua) ---
        
        // Doanh thu
        $revenueToday = Order::whereDate('created_at', $today)->where('status', 'done')->sum('total_amount');
        $revenueYesterday = Order::whereDate('created_at', $yesterday)->where('status', 'done')->sum('total_amount');
        $revenueGrowth = $this->calculateGrowth($revenueToday, $revenueYesterday);

        // Đơn hàng (Trừ đơn hủy)
        $ordersToday = Order::whereDate('created_at', $today)->where('status', '!=', 'cancel')->count();
        $ordersYesterday = Order::whereDate('created_at', $yesterday)->where('status', '!=', 'cancel')->count();
        $ordersGrowth = $this->calculateGrowth($ordersToday, $ordersYesterday);

        // Khách mới
        $customersToday = Customer::whereDate('created_at', $today)->count();
        $customersYesterday = Customer::whereDate('created_at', $yesterday)->count();
        $customersGrowth = $this->calculateGrowth($customersToday, $customersYesterday);

        // Khách cũ quay lại (Mua hôm nay nhưng đăng ký trước hôm nay)
            // 1. Lấy danh sách tất cả ID khách hàng có đơn hàng (không tính đơn hủy) trong ngày hôm nay
            $todayCustomerIds = Order::whereDate('created_at', $today)
                ->where('status', '!=', 'cancel')
                ->pluck('customer_id')
                ->unique();

            // 2. Đếm xem trong danh sách đó, ai đã từng có đơn hàng hoàn thành TRƯỚC ngày hôm nay
            $returningCustomersToday = Order::whereIn('customer_id', $todayCustomerIds)
                ->where('status', 'done')
                ->whereDate('created_at', '<', $today) // Phải mua ở một ngày trong quá khứ
                ->distinct('customer_id')
                ->count('customer_id');
            

        // Top 1 Sản phẩm hôm nay
        $bestSellingProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereDate('orders.created_at', $today)
            ->where('orders.status', 'done')
            ->select('products.name', DB::raw('sum(order_items.quantity) as total_qty'))
            ->groupBy('products.name')
            ->orderByDesc('total_qty')
            ->first();

        // --- 2. BIỂU ĐỒ (CHARTS) ---

        // Biểu đồ Doanh thu 12 tháng (Logic điền số 0 cho tháng thiếu)
        $monthlyRevenue = Order::where('status', 'done')
            ->whereYear('created_at', $currentYear)
            ->select(
                DB::raw('sum(total_amount) as sum'), 
                DB::raw("strftime('%m', created_at) as month") // Lưu ý: Nếu dùng MySQL thì sửa thành DATE_FORMAT(created_at, '%m')
            )
            ->groupBy('month')
            ->pluck('sum', 'month')
            ->toArray();

        $chartDataMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            // Key tháng trả về có thể là '01', '02' hoặc '1', '2' tùy database
            $keyPad = str_pad($i, 2, '0', STR_PAD_LEFT); 
            // Thử cả 2 trường hợp key để chắc chắn lấy được dữ liệu
            $chartDataMonth[] = ($monthlyRevenue[$keyPad] ?? $monthlyRevenue[$i] ?? 0);
        }

        // Biểu đồ Tròn: Top 5 Sản phẩm bán chạy (Năm nay)
        $topProductsQuery = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'done')
            ->whereYear('orders.created_at', $currentYear)
            ->select('products.name', DB::raw('sum(order_items.quantity) as total_qty'))
            ->groupBy('products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();
            
        $pieLabels = $topProductsQuery->pluck('name');
        $pieData = $topProductsQuery->pluck('total_qty');

        // Biểu đồ Cột: Doanh thu theo Năm (5 năm gần nhất)
        $yearlyRevenue = Order::where('status', 'done')
            ->select(
                DB::raw('sum(total_amount) as sum'), 
                DB::raw("strftime('%Y', created_at) as year") // MySQL: DATE_FORMAT(created_at, '%Y')
            )
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->limit(5)
            ->pluck('sum', 'year')
            ->toArray();
            
        $chartDataYearKeys = array_reverse(array_keys($yearlyRevenue));
        $chartDataYearValues = array_reverse(array_values($yearlyRevenue));

        // --- 3. DANH SÁCH (TABLES) ---
        
        // Top 5 Khách hàng VIP
        $topCustomers = Customer::withSum(['orders' => function($q) {
                $q->where('status', 'done');
            }], 'total_amount')
            ->orderByDesc('orders_sum_total_amount')
            ->limit(5)
            ->get();

        // --- TRẢ VỀ VIEW (SỬA LẠI ĐƯỜNG DẪN Ở ĐÂY) ---
        return view('admin.dashboard.index', compact(
            'revenueToday', 'revenueGrowth',
            'ordersToday', 'ordersGrowth',
            'customersToday', 'customersGrowth',
            'returningCustomersToday', 'bestSellingProduct',
            'chartDataMonth', 'pieLabels', 'pieData',
            'chartDataYearKeys', 'chartDataYearValues',
            'topCustomers'
        ));
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 1);
    }
}