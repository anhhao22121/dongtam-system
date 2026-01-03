<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // 1. INDEX
    public function index(Request $request)
    {
        // 1. XỬ LÝ NGÀY THÁNG (KỲ HIỆN TẠI & KỲ TRƯỚC)
        $dateFilter = $request->get('date_filter', 'this_month');
        $now = \Carbon\Carbon::now();

        // Khởi tạo khoảng thời gian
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

        // Helper Query
        $applyDate = function($q) use ($currStart, $currEnd, $dateFilter) {
            if($dateFilter != 'all') $q->whereBetween('created_at', [$currStart, $currEnd]);
        };
        $applyPrevDate = function($q) use ($prevStart, $prevEnd, $dateFilter) {
            if($dateFilter != 'all') $q->whereBetween('created_at', [$prevStart, $prevEnd]);
        };

        // 2. TÍNH TOÁN METRICS (Hiện tại & Quá khứ)
        $statuses = ['new', 'processing', 'done', 'cancel'];
        $metrics = [];
        $growth = [];

        foreach ($statuses as $status) {
            // Đếm kỳ này
            $curr = \App\Models\Order::where('status', $status)->where($applyDate)->count();
            // Đếm kỳ trước
            $prev = \App\Models\Order::where('status', $status)->where($applyPrevDate)->count();
            
            $metrics[$status] = $curr;

            // Tính % tăng trưởng
            if ($prev > 0) $growth[$status] = (($curr - $prev) / $prev) * 100;
            elseif ($curr > 0) $growth[$status] = 100;
            else $growth[$status] = 0;
        }

        // 3. QUERY DANH SÁCH (QUAN TRỌNG: Đã thêm 'user' vào with)
        // Thêm 'user' vào mảng dưới đây để lấy thông tin người tạo đơn
        $query = \App\Models\Order::with(['customer', 'items.product', 'user'])->latest();
        
        $applyDate($query); // Lọc theo ngày

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'like', "%{$keyword}%")
                  ->orWhereHas('customer', function ($subQ) use ($keyword) {
                      $subQ->where('name', 'like', "%{$keyword}%")
                           ->orWhere('phone', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->appends($request->query());
        $customers = \App\Models\Customer::all();
        $products = \App\Models\Product::all();

        return view('admin.orders.index', compact(
            'orders', 'customers', 'products', 
            'metrics', 'growth', 'compareText', 'dateFilter'
        ));
    }

    // 2. EDIT
    public function edit($id)
    {
        $order = Order::with(['items', 'items.product'])->findOrFail($id);
        return response()->json(['success' => true, 'order' => $order]);
    }

    // 3. STORE (SỬA: KHÔNG TRỪ KHO Ở ĐÂY)
    public function store(Request $request)
    {
        $request->validate(['customer_id' => 'required', 'products' => 'required|array']);

        try {
            DB::beginTransaction();

            // 1. Tính toán Subtotal trước
            $subtotal = 0;
            foreach ($request->products as $prod) {
                $price = (float) str_replace('.', '', $prod['price']);
                $qty = (int) str_replace('.', '', $prod['qty']);
                $discount = (float) ($prod['discount'] ?? 0);
                $subtotal += ($price * $qty) * ((100 - $discount) / 100);
            }

            // 2. Tính các phí khác
            $shippingFee = (float) str_replace('.', '', $request->shipping_fee ?? 0);
            $vatAmount = $request->has('vat_check') ? $subtotal * 0.08 : 0;
            $totalAmount = $subtotal + $shippingFee + $vatAmount;

            // 3. TẠO ĐƠN HÀNG (HEADER)
            $order = \App\Models\Order::create([
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(), // <--- QUAN TRỌNG: Lưu ID người tạo đơn
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount,
                'status' => 'new',
                'delivery_date' => $request->delivery_date,
                'note' => $request->note,
            ]);

            // 4. TẠO CHI TIẾT (ITEMS)
            foreach ($request->products as $key => $prod) {
                if (empty($prod['id'])) continue;

                $price = (float) str_replace('.', '', $prod['price']);
                $qty = (int) str_replace('.', '', $prod['qty']);
                $discount = (float) ($prod['discount'] ?? 0);
                $lineTotal = ($price * $qty) * ((100 - $discount) / 100);

                // Upload File (Logic cũ của bạn)
                $attachmentPath = null;
                if ($request->hasFile("products.$key.attachment")) {
                    $file = $request->file("products.$key.attachment");
                    $filename = "order_{$order->id}_item_{$key}_" . time() . "." . $file->getClientOriginalExtension();
                    $path = public_path('uploads/attachments');
                    if (!\File::exists($path)) \File::makeDirectory($path, 0755, true);
                    $file->move($path, $filename);
                    $attachmentPath = 'uploads/attachments/' . $filename;
                }

                $order->items()->create([
                    'product_id' => $prod['id'],
                    'quantity' => $qty,
                    'price' => $price,
                    'discount' => $discount,
                    'total_price' => $lineTotal,
                    'note' => $prod['note'] ?? null,
                    'attachment' => $attachmentPath
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Tạo đơn thành công!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // 4. UPDATE (SỬA: CHỈ CẬP NHẬT, KHÔNG ĐỤNG ĐẾN KHO)
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        try {
            DB::beginTransaction();

            // Xóa Items cũ
            $order->items()->delete(); 

            // Tính toán và Tạo Items mới
            $subtotal = 0;
            
            if ($request->has('products')) {
                foreach ($request->products as $key => $prod) {
                    if (empty($prod['id'])) continue; 
                    
                    $price = (float) str_replace('.', '', $prod['price']);
                    $qty = (int) str_replace('.', '', $prod['qty']);
                    $discount = (float) ($prod['discount'] ?? 0);
                    $lineTotal = ($price * $qty) * ((100 - $discount) / 100);
                    $subtotal += $lineTotal;

                    // Xử lý File
                    $attachmentPath = null;
                    if ($request->hasFile("products.$key.attachment")) {
                        $file = $request->file("products.$key.attachment");
                        $filename = "order_{$order->id}_item_" . time() . "_$key." . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads/attachments'), $filename);
                        $attachmentPath = 'uploads/attachments/' . $filename;
                    } elseif (isset($prod['old_attachment'])) {
                        $attachmentPath = $prod['old_attachment'];
                    }

                    $order->items()->create([
                        'product_id' => $prod['id'],
                        'quantity' => $qty,
                        'price' => $price,
                        'discount' => $discount,
                        'total_price' => $lineTotal,
                        'note' => $prod['note'] ?? null,
                        'attachment' => $attachmentPath
                    ]);
                }
            }

            // Update Header
            $shippingFee = (float) str_replace('.', '', $request->shipping_fee ?? 0);
            $vatAmount = $request->has('vat_check') ? $subtotal * 0.08 : 0;
            $totalAmount = $subtotal + $shippingFee + $vatAmount;

            $order->update([
                'customer_id' => $request->customer_id,
                'status' => $request->status,
                'delivery_date' => $request->delivery_date,
                'note' => $request->note,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // 5. APPROVE
    public function approve($id)
    {
        $order = Order::findOrFail($id);
        if ($order->status != 'new') return response()->json(['success'=>false, 'message'=>'Chỉ duyệt được đơn mới!'], 400);
        $order->update(['status' => 'processing']);
        return response()->json(['success' => true, 'message' => 'Đã duyệt đơn!']);
    }

    // 6. EXPORT (SỬA: THÊM KIỂM TRA & TRỪ KHO TẠI ĐÂY)
    public function export($id)
    {
        try {
            DB::beginTransaction();
            // LockForUpdate để tránh xung đột khi nhiều người cùng xuất kho
            $order = Order::with('items.product')->lockForUpdate()->findOrFail($id);

            if ($order->status != 'processing') return response()->json(['success'=>false, 'message'=>'Trạng thái không hợp lệ!'], 400);

            // --- KIỂM TRA & TRỪ KHO ---
            foreach ($order->items as $item) {
                $product = $item->product;
                if (!$product) continue;

                // Kiểm tra xem có đủ hàng không
                if ($item->quantity > $product->stock_quantity) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Sản phẩm '{$product->name}' không đủ tồn kho! (Hiện có: {$product->stock_quantity}, Cần: {$item->quantity})"
                    ], 400);
                }

                // Tiến hành trừ kho
                $product->decrement('stock_quantity', $item->quantity);
                $product->increment('sold_quantity', $item->quantity);
            }

            $order->update(['status' => 'done']);
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Xuất kho & Trừ tồn kho thành công!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // 7. SHOW
    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->find($id);
        if (!$order) return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng']);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    // 8. PRINT
    public function printOrder($id)
    {
        $order = Order::with('customer', 'items.product')->findOrFail($id);
        return view('admin.orders.print', compact('order'));
    }

    // 9. PDF
    public function exportPdf($id)
    {
        $order = Order::with('customer', 'items.product')->findOrFail($id);
        $pdf = Pdf::loadView('admin.orders.print', compact('order'));
        return $pdf->download('hoadon_'.$order->id.'.pdf');
    }
    // 10. HỦY ĐƠN (CANCEL)
    public function cancel($id)
    {
        try {
            $order = Order::findOrFail($id);
            
            // Chỉ cho phép hủy khi đơn còn mới
            if ($order->status != 'new') {
                return response()->json(['success' => false, 'message' => 'Chỉ có thể hủy đơn hàng Mới tạo!'], 400);
            }

            $order->update(['status' => 'cancel']);

            return response()->json(['success' => true, 'message' => 'Đã hủy đơn hàng thành công!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
}