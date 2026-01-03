<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File; // Thư viện xử lý file ảnh
use Illuminate\Support\Facades\DB;   // <--- QUAN TRỌNG: Thêm thư viện DB để check đơn hàng

class ProductController extends Controller
{
    // --- 1. DANH SÁCH ---
    public function index(Request $request)
    {
        // 1. XỬ LÝ NGÀY THÁNG (Cho bộ lọc)
        $dateFilter = $request->get('date_filter', 'this_month');
        $now = \Carbon\Carbon::now();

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
                $currStart = null; $currEnd = null; $prevStart = null; $prevEnd = null;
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

        // 2. TÍNH TOÁN METRICS (4 CARD)

        // CARD 1: TOP BÁN CHẠY (Dựa theo số lượng bán trong order_items của đơn hoàn thành)
        $bestSeller = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'done') // Chỉ tính đơn hoàn thành
            ->when($dateFilter != 'all', function($q) use ($currStart, $currEnd) {
                return $q->whereBetween('orders.created_at', [$currStart, $currEnd]);
            })
            ->select('products.sku', 'products.name', 'products.image', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.sku', 'products.name', 'products.image')
            ->orderByDesc('total_sold')
            ->first();

        // CARD 2 & 3: TỒN KHO (Snapshot hiện tại - không theo lịch sử)
        $inStockCount = Product::where('stock_quantity', '>', 0)->count();
        $outStockCount = Product::where('stock_quantity', '<=', 0)->count();

        // CARD 4: SẢN PHẨM MỚI (Có so sánh tăng trưởng)
        $currNew = Product::where($applyDate)->count();
        $prevNew = Product::where($applyPrevDate)->count();
        
        $newProdGrowth = 0;
        if ($prevNew > 0) $newProdGrowth = (($currNew - $prevNew) / $prevNew) * 100;
        elseif ($currNew > 0) $newProdGrowth = 100;

        // 3. QUERY DANH SÁCH SẢN PHẨM (BÊN DƯỚI)
        $query = Product::latest();

        // Nếu lọc ngày -> hiển thị sản phẩm được tạo trong ngày đó (hoặc giữ nguyên list tùy logic)
        // Ở đây tôi giữ nguyên list sản phẩm để quản lý kho, bộ lọc chỉ ảnh hưởng đến Metrics và Top bán chạy
        // (Nếu bạn muốn lọc list theo ngày tạo, uncomment dòng dưới)
        // $applyDate($query); 

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status == 'instock') $query->where('stock_quantity', '>', 0);
            elseif ($request->status == 'outstock') $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->paginate(15)->appends($request->query());

        return view('admin.products.index', compact(
            'products', 'dateFilter', 
            'bestSeller', 'inStockCount', 'outStockCount', 
            'currNew', 'newProdGrowth', 'compareText'
        ));
    }

    // --- 2. LẤY DỮ LIỆU SỬA ---
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return response()->json(['success' => true, 'product' => $product]);
    }

    // --- 3. CẬP NHẬT ---
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required',
            'stock' => 'required|integer|min:0',
            'gender' => 'required|in:nam,nu,unisex',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $product = Product::findOrFail($id);
            $price = (float) str_replace('.', '', $request->price);

            $data = [
                'name' => $request->name,
                'price' => $price,
                'stock_quantity' => $request->stock,
                'discount' => $request->discount ?? 0,
                'size' => $request->size,
                'color' => $request->color,
                'material' => $request->material,
                'gender' => $request->gender,
            ];

            // Xử lý Upload ảnh mới
            if ($request->hasFile('image')) {
                // Xóa ảnh cũ
                if ($product->image && File::exists(public_path($product->image))) {
                    File::delete(public_path($product->image));
                }
                
                // Lưu ảnh mới
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/products'), $filename);
                $data['image'] = 'uploads/products/' . $filename;
            }

            $product->update($data);

            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 4. XÓA (CÓ KIỂM TRA ĐƠN HÀNG & XÓA ẢNH) ---
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // A. KIỂM TRA RÀNG BUỘC (Logic bảo vệ dữ liệu)
            // Tìm xem sản phẩm này có đang nằm trong đơn hàng chưa hoàn thành không
            $existsInActiveOrders = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.product_id', $id)
                ->whereIn('orders.status', ['new', 'processing']) // Chặn xóa nếu đơn Mới hoặc Đang xử lý
                ->exists();

            if ($existsInActiveOrders) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Không thể xóa! Sản phẩm đang nằm trong đơn hàng chưa hoàn thành.'
                ], 400);
            }

            // B. XÓA ẢNH (Nếu thỏa điều kiện xóa)
            if ($product->image && File::exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }

            // C. XÓA DATABASE
            $product->delete();
            return response()->json(['success' => true, 'message' => 'Đã xóa sản phẩm thành công!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 5. TẠO NHANH ---
    public function quickStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $skuPart = strtoupper(substr(Str::slug($request->name), 0, 3));
        $colorPart = strtoupper(substr(Str::slug($request->color), 0, 3));
        $sku = "{$skuPart}-{$request->size}-{$colorPart}-" . time();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            if (!File::exists(public_path('uploads/products'))) {
                File::makeDirectory(public_path('uploads/products'), 0755, true);
            }
            $file->move(public_path('uploads/products'), $filename);
            $imagePath = 'uploads/products/' . $filename;
        }

        $product = Product::create([
            'sku' => $sku,
            'name' => $request->name,
            'gender' => $request->gender ?? 'unisex',
            'image' => $imagePath,
            'size' => $request->size,
            'color' => $request->color,
            'material' => $request->material ?? 'N/A',
            'price' => $request->price,
            'stock_quantity' => $request->stock ?? 0,
            'sold_quantity' => 0
        ]);

        return response()->json([
            'success' => true, 
            'data' => $product,
            'message' => 'Thêm sản phẩm thành công!'
        ]);
    }
    // --- 6. CẬP NHẬT TỒN KHO (Dành cho cả Nhân viên) ---
    public function updateStock(Request $request, $id)
    {
        // Validate số lượng nhập vào (phải là số nguyên dương)
        $request->validate([
            'stock_quantity' => 'required|integer|min:1' 
        ]);

        try {
            $product = Product::findOrFail($id);
            
            // LOGIC CŨ (SAI): Ghi đè
            // $product->update(['stock_quantity' => $request->stock_quantity]);

            // LOGIC MỚI (ĐÚNG): Cộng dồn
            // Cách 1: Dùng increment (tăng lên)
            $product->increment('stock_quantity', $request->stock_quantity);

            // Hoặc Cách 2: Cộng thủ công (nếu muốn kiểm soát kỹ hơn)
            // $newStock = $product->stock_quantity + $request->stock_quantity;
            // $product->update(['stock_quantity' => $newStock]);

            return response()->json([
                'success' => true, 
                'message' => 'Đã nhập thêm ' . $request->stock_quantity . ' sản phẩm vào kho. Tổng tồn: ' . $product->fresh()->stock_quantity
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
}