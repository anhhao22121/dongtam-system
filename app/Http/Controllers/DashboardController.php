<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // --- 1. CÁC CHỈ SỐ CƠ BẢN (Giữ nguyên) ---
        $revenueToday = Order::whereDate('created_at', $today)->where('status', 'done')->sum('total_amount');
        $revenueYesterday = Order::whereDate('created_at', $yesterday)->where('status', 'done')->sum('total_amount');
        $revenueGrowth = $this->calculateGrowth($revenueToday, $revenueYesterday);

        $ordersToday = Order::whereDate('created_at', $today)->where('status', '!=', 'cancel')->count();
        $ordersYesterday = Order::whereDate('created_at', $yesterday)->where('status', '!=', 'cancel')->count();
        $ordersGrowth = $this->calculateGrowth($ordersToday, $ordersYesterday);

        $customersToday = Customer::whereDate('created_at', $today)->count();
        $customersYesterday = Customer::whereDate('created_at', $yesterday)->count();
        $customersGrowth = $this->calculateGrowth($customersToday, $customersYesterday);

        $bestSellingProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereDate('orders.created_at', $today)
            ->where('orders.status', '!=', 'cancel')
            ->select('products.name', DB::raw('sum(order_items.quantity) as total_qty'))
            ->groupBy('products.name')
            ->orderByDesc('total_qty')->first();

        // --- 2. [MỚI] KHÁCH CŨ QUAY LẠI TRONG NGÀY ---
        // Logic: Lấy ID các khách mua hôm nay -> Kiểm tra xem họ có đơn hàng nào CŨ HƠN hôm nay không
        $buyersToday = Order::whereDate('created_at', $today)->pluck('customer_id')->unique();
        $returningCustomersToday = Order::whereIn('customer_id', $buyersToday)
            ->whereDate('created_at', '<', $today) // Đã từng mua trước hôm nay
            ->distinct('customer_id')
            ->count();

        // --- 3. TRẠNG THÁI ĐƠN HÀNG CHI TIẾT (Giữ nguyên) ---
        $countNewToday = Order::whereDate('created_at', $today)->where('status', 'new')->count();
        $countProcessingToday = Order::whereDate('created_at', $today)->where('status', 'processing')->count();
        $countDoneToday = Order::whereDate('created_at', $today)->where('status', 'done')->count();
        $countCancelToday = Order::whereDate('created_at', $today)->where('status', 'cancel')->count();

        // --- 4. BIỂU ĐỒ DOANH THU (Giữ nguyên) ---
        $monthlyRevenue = Order::where('status', 'done')
            ->whereYear('created_at', date('Y'))
            ->select(DB::raw('sum(total_amount) as sum'), DB::raw("strftime('%m', created_at) as month"))
            ->groupBy('month')->orderBy('month')->pluck('sum', 'month')->toArray();
        $chartDataMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $key = str_pad($i, 2, '0', STR_PAD_LEFT);
            $chartDataMonth[] = $monthlyRevenue[$key] ?? 0;
        }

        $yearlyRevenue = Order::where('status', 'done')
            ->select(DB::raw('sum(total_amount) as sum'), DB::raw("strftime('%Y', created_at) as year"))
            ->groupBy('year')->orderBy('year', 'desc')->limit(5)->pluck('sum', 'year')->toArray();
        $chartDataYearKeys = array_reverse(array_keys($yearlyRevenue));
        $chartDataYearValues = array_reverse(array_values($yearlyRevenue));

        // --- 5. BIỂU ĐỒ TRÒN (Giữ nguyên) ---
        $topProductsQuery = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'done')
            ->select('products.name', DB::raw('sum(order_items.quantity) as total_qty'))
            ->groupBy('products.name')->orderByDesc('total_qty')->limit(5)->get();
        $pieLabels = $topProductsQuery->pluck('name');
        $pieData = $topProductsQuery->pluck('total_qty');

        // --- 6. [MỚI] TOP KHÁCH HÀNG MUA NHIỀU NHẤT NĂM ---
        $topCustomers = Order::select('customer_id', DB::raw('sum(total_amount) as total_spent'), DB::raw('count(id) as total_orders'))
            ->where('status', 'done')
            ->whereYear('created_at', date('Y'))
            ->with('customer') // Load quan hệ customer
            ->groupBy('customer_id')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'revenueToday', 'revenueGrowth',
            'ordersToday', 'ordersGrowth',
            'customersToday', 'customersGrowth',
            'bestSellingProduct',
            'returningCustomersToday', // Biến mới
            'countNewToday', 'countProcessingToday', 'countDoneToday', 'countCancelToday',
            'chartDataMonth', 'chartDataYearKeys', 'chartDataYearValues',
            'pieLabels', 'pieData',
            'topCustomers' // Biến mới
        ));
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 1);
    }
}