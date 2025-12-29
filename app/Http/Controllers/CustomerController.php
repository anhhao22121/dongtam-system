<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order; 
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // --- 1. DANH SÁCH + TÍM KIẾM + PHÂN TRANG ---
    public function index(Request $request)
    {
        // 1. XỬ LÝ NGÀY THÁNG (KỲ HIỆN TẠI & KỲ TRƯỚC)
        $dateFilter = $request->get('date_filter', 'this_month');
        $now = \Carbon\Carbon::now();
        
        // Khởi tạo 2 khoảng thời gian: Hiện tại ($curr) và Quá khứ ($prev)
        switch ($dateFilter) {
            case 'today':
                $currStart = $now->copy()->startOfDay(); $currEnd = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDay()->startOfDay(); $prevEnd = $now->copy()->subDay()->endOfDay();
                $compareText = "so với hôm qua";
                break;
            case 'yesterday':
                $currStart = $now->copy()->subDay()->startOfDay(); $currEnd = $now->copy()->subDay()->endOfDay();
                $prevStart = $now->copy()->subDays(2)->startOfDay(); $prevEnd = $now->copy()->subDays(2)->endOfDay();
                $compareText = "so với hôm kia";
                break;
            case 'this_week':
                $currStart = $now->copy()->startOfWeek(); $currEnd = $now->copy()->endOfWeek();
                $prevStart = $now->copy()->subWeek()->startOfWeek(); $prevEnd = $now->copy()->subWeek()->endOfWeek();
                $compareText = "so với tuần trước";
                break;
            case 'this_month':
                $currStart = $now->copy()->startOfMonth(); $currEnd = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonth()->startOfMonth(); $prevEnd = $now->copy()->subMonth()->endOfMonth();
                $compareText = "so với tháng trước";
                break;
            case 'last_month':
                $currStart = $now->copy()->subMonth()->startOfMonth(); $currEnd = $now->copy()->subMonth()->endOfMonth();
                $prevStart = $now->copy()->subMonths(2)->startOfMonth(); $prevEnd = $now->copy()->subMonths(2)->endOfMonth();
                $compareText = "so với tháng trước nữa";
                break;
            case 'this_year':
                $currStart = $now->copy()->startOfYear(); $currEnd = $now->copy()->endOfYear();
                $prevStart = $now->copy()->subYear()->startOfYear(); $prevEnd = $now->copy()->subYear()->endOfYear();
                $compareText = "so với năm ngoái";
                break;
            case 'all':
            default:
                $currStart = null; $currEnd = null;
                $prevStart = null; $prevEnd = null;
                $compareText = "";
                break;
        }

        // Helper Query Date
        $applyDate = function($q) use ($currStart, $currEnd, $dateFilter) {
            if($dateFilter != 'all') $q->whereBetween('created_at', [$currStart, $currEnd]);
        };
        $applyPrevDate = function($q) use ($prevStart, $prevEnd, $dateFilter) {
            if($dateFilter != 'all') $q->whereBetween('created_at', [$prevStart, $prevEnd]);
        };

        // 2. TÍNH TOÁN METRICS
        
        // --- A. Khách mới ---
        $currNew = Customer::where($applyDate)->count();
        $prevNew = Customer::where($applyPrevDate)->count();
        
        // Tính % tăng trưởng khách
        $newCusGrowth = 0;
        if ($prevNew > 0) $newCusGrowth = (($currNew - $prevNew) / $prevNew) * 100;
        elseif ($currNew > 0) $newCusGrowth = 100; // Nếu trước là 0, giờ có thì là tăng 100%

        // --- B. Khách cũ ---
        $totalCustomers = Customer::count();
        $oldCustomersCount = $totalCustomers - $currNew;

        // --- C. Top Chi Tiêu ---
        // Top Hiện tại
        $currTop = Order::where('status', 'done')->where($applyDate)
            ->selectRaw('customer_id, sum(total_amount) as total_spent')->groupBy('customer_id')
            ->orderByDesc('total_spent')->with('customer')->first();
        
        // Top Kỳ trước (Để so sánh số tiền cao nhất kỳ trước là bao nhiêu)
        $prevTop = Order::where('status', 'done')->where($applyPrevDate)
            ->selectRaw('sum(total_amount) as total_spent')->groupBy('customer_id')
            ->orderByDesc('total_spent')->first();

        // Tính % chênh lệch Chi tiêu định (Top 1 kỳ này so với Top 1 kỳ trước)
        $currTopAmount = $currTop ? $currTop->total_spent : 0;
        $prevTopAmount = $prevTop ? $prevTop->total_spent : 0;
        
        $topSpenderGrowth = 0;
        if ($prevTopAmount > 0) $topSpenderGrowth = (($currTopAmount - $prevTopAmount) / $prevTopAmount) * 100;
        elseif ($currTopAmount > 0) $topSpenderGrowth = 100;

        // 3. QUERY DANH SÁCH KHÁCH HÀNG
        $query = Customer::withSum(['orders' => function($q) { $q->where('status', 'done'); }], 'total_amount')->latest();
        $applyDate($query); // Lọc danh sách theo ngày

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        $customers = $query->paginate(15)->appends($request->query());

        // Fix lỗi cộng tiền thủ công
        foreach ($customers as $cus) {
            if (!$cus->orders_sum_total_amount) {
                $orders = Order::where('customer_id', $cus->id)->where('status', 'done')->get();
                $total = 0;
                foreach ($orders as $od) $total += (float)str_replace(['.', ','], '', $od->total_amount);
                $cus->orders_sum_total_amount = $total;
            }
        }

        return view('admin.customers.index', compact(
            'customers', 'dateFilter', 
            'currNew', 'newCusGrowth', 
            'oldCustomersCount', 
            'currTop', 'topSpenderGrowth', 'compareText'
        ));
    }

    // --- 2. LẤY DỮ LIỆU SỬA (JSON) ---
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return response()->json([
            'success' => true,
            'customer' => $customer
        ]);
    }

    // --- 3. CẬP NHẬT KHÁCH HÀNG ---
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:customers,phone,' . $id,
            'address' => 'nullable|string|max:500',
        ]);

        try {
            $customer->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            return response()->json(['success' => true, 'message' => 'Cập nhật khách hàng thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 4. XÓA KHÁCH HÀNG ---
    public function destroy($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            
            if ($customer->orders()->exists()) {
                return response()->json(['success' => false, 'message' => 'Không thể xóa khách hàng đã có đơn hàng!'], 400);
            }

            $customer->delete();
            return response()->json(['success' => true, 'message' => 'Đã xóa khách hàng thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 5. TẠO NHANH ---
    public function quickStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string|unique:customers,phone',
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address ?? '',
        ]);

        return response()->json([
            'success' => true,
            'data' => $customer,
            'message' => 'Thêm khách hàng thành công!'
        ]);
    }
}