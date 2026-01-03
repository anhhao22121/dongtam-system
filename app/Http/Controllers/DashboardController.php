<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User; // Nhớ thêm model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. XÁC ĐỊNH THỜI GIAN
        $filter = $request->get('date_filter', 'this_month');
        $now = Carbon::now();

        switch ($filter) {
            case 'today':
                $start = $now->copy()->startOfDay(); $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDay()->startOfDay(); $prevEnd = $now->copy()->subDay()->endOfDay();
                $label = 'Hôm nay';
                break;
            case 'this_week':
                $start = $now->copy()->startOfWeek(); $end = $now->copy()->endOfWeek();
                $prevStart = $now->copy()->subWeek()->startOfWeek(); $prevEnd = $now->copy()->subWeek()->endOfWeek();
                $label = 'Tuần này';
                break;
            case 'this_year':
                $start = $now->copy()->startOfYear(); $end = $now->copy()->endOfYear();
                $prevStart = $now->copy()->subYear()->startOfYear(); $prevEnd = $now->copy()->subYear()->endOfYear();
                $label = 'Năm nay';
                break;
            case 'this_month':
            default:
                $start = $now->copy()->startOfMonth(); $end = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonth()->startOfMonth(); $prevEnd = $now->copy()->subMonth()->endOfMonth();
                $label = 'Tháng này';
                break;
        }

        // 2. TÍNH TOÁN KPI
        $revenue = Order::whereBetween('created_at', [$start, $end])->where('status', '!=', 'cancel')->sum('total_amount');
        $prevRevenue = Order::whereBetween('created_at', [$prevStart, $prevEnd])->where('status', '!=', 'cancel')->sum('total_amount');
        $revenueGrowth = $this->calcGrowth($revenue, $prevRevenue);

        $ordersCount = Order::whereBetween('created_at', [$start, $end])->count();
        $prevOrdersCount = Order::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $ordersGrowth = $this->calcGrowth($ordersCount, $prevOrdersCount);

        $newCustomers = Customer::whereBetween('created_at', [$start, $end])->count();
        $prevNewCustomers = Customer::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $customerGrowth = $this->calcGrowth($newCustomers, $prevNewCustomers);

        // 3. TÍNH KHÁCH QUAY LẠI
        $activeCustomerIds = Order::whereBetween('created_at', [$start, $end])
            ->where('status', 'done')
            ->distinct()->pluck('customer_id');
        
        $totalActiveBuyers = $activeCustomerIds->count();
        $returningCustomers = 0;

        if ($totalActiveBuyers > 0) {
            $returningCustomers = Order::whereIn('customer_id', $activeCustomerIds)
                ->where('status', 'done')
                ->select('customer_id')
                ->groupBy('customer_id')
                ->havingRaw('COUNT(*) > 1')
                ->get()->count();
        }
        $retentionRate = $totalActiveBuyers > 0 ? round(($returningCustomers / $totalActiveBuyers) * 100, 1) : 0;

        // 4. BIỂU ĐỒ DOANH THU
        $chartData = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->whereBetween('created_at', [$start, $end])->where('status', '!=', 'cancel')
            ->groupBy('date')->orderBy('date')->get();

        $chartLabels = $chartData->pluck('date')->map(function($date){ return Carbon::parse($date)->format('d/m'); })->toArray();
        $chartValues = $chartData->pluck('total')->toArray();

        // 5. TOP SẢN PHẨM
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('orders.status', 'done')
            ->select('products.name', 'products.image', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.total_price) as total_revenue'))
            ->groupBy('products.id', 'products.name', 'products.image')
            ->orderByDesc('total_qty') // Xếp theo số lượng bán
            ->limit(5)->get();

        // --- 6. MỚI: TOP NHÂN VIÊN (Fix lỗi: đưa lên trước return) ---
        $topEmployees = Order::whereBetween('created_at', [$start, $end])
            ->where('status', 'done')
            ->whereNotNull('user_id')
            ->select('user_id', DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(id) as total_orders'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('revenue') // Xếp theo doanh thu
            ->limit(5)
            ->get();

        // 7. ĐƠN HÀNG GẦN ĐÂY
        $recentOrders = Order::with('user', 'customer')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'revenue', 'revenueGrowth',
            'ordersCount', 'ordersGrowth',
            'newCustomers', 'customerGrowth',
            'returningCustomers', 'retentionRate',
            'chartLabels', 'chartValues',
            'topProducts', 'recentOrders', 
            'topEmployees', // Đã có biến này
            'filter', 'label'
        ));
    }

    private function calcGrowth($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 1);
    }
}