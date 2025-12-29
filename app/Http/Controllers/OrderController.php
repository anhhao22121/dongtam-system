<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;

class OrderController extends Controller
{
    // 1. Index (Đã cập nhật Phân trang)
    public function index(Request $request)
    {
        // Load items.product để View check tồn kho
        $query = Order::with(['customer', 'items.product'])->latest();

        // Logic Tìm kiếm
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

        // Logic Bộ lọc
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // --- THAY ĐỔI: Sử dụng paginate(15) thay vì get() ---
        // appends() giúp giữ lại các tham số tìm kiếm/lọc khi chuyển trang
        $orders = $query->paginate(10)->appends($request->query());
        
        $customers = Customer::all();
        $products = Product::all();

        return view('admin.orders.index', compact('orders', 'customers', 'products'));
    }

    // 2. Edit
    public function edit($id)
    {
        $order = Order::with(['items', 'items.product'])->findOrFail($id);
        return response()->json(['success' => true, 'order' => $order]);
    }

    // 3. Store
    public function store(Request $request)
    {
        $request->validate(['customer_id' => 'required', 'products' => 'required|array']);

        try {
            DB::beginTransaction();
            $subtotal = 0; $itemsPayload = [];

            foreach ($request->products as $prod) {
                $price = (float) str_replace('.', '', $prod['price']);
                $qty = (int) str_replace('.', '', $prod['qty']);
                $discount = (float) ($prod['discount'] ?? 0);
                
                $lineTotal = ($price * $qty) * ((100 - $discount) / 100);
                $subtotal += $lineTotal;

                $itemsPayload[] = [
                    'product_id' => $prod['id'],
                    'quantity' => $qty,
                    'price' => $price,
                    'discount' => $discount,
                    'note' => $prod['note'] ?? null,
                ];
            }

            $shippingFee = (float) str_replace('.', '', $request->shipping_fee ?? 0);
            $vatAmount = $request->has('vat_check') ? $subtotal * 0.08 : 0;
            $totalAmount = $subtotal + $shippingFee + $vatAmount;

            $order = Order::create([
                'customer_id' => $request->customer_id,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount,
                'status' => 'new',
                'delivery_date' => $request->delivery_date,
                'note' => $request->note,
            ]);

            $order->items()->createMany($itemsPayload);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Tạo đơn thành công!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // 4. Update
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $order = Order::findOrFail($id);
            if (in_array($order->status, ['done', 'cancel'])) return response()->json(['success'=>false, 'message'=>'Không thể sửa đơn đã xong/hủy'], 403);

            $subtotal = 0; $itemsPayload = [];
            foreach ($request->products as $prod) {
                $price = (float) str_replace('.', '', $prod['price']);
                $qty = (int) str_replace('.', '', $prod['qty']);
                $discount = (float) ($prod['discount'] ?? 0);
                $subtotal += ($price * $qty) * ((100 - $discount) / 100);

                $itemsPayload[] = [
                    'product_id' => $prod['id'],
                    'quantity' => $qty,
                    'price' => $price,
                    'discount' => $discount,
                    'note' => $prod['note'] ?? null,
                ];
            }

            $shippingFee = (float) str_replace('.', '', $request->shipping_fee ?? 0);
            $vatAmount = $request->has('vat_check') ? $subtotal * 0.08 : 0;
            $totalAmount = $subtotal + $shippingFee + $vatAmount;

            $order->update([
                'customer_id' => $request->customer_id,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'vat_amount' => $vatAmount,
                'total_amount' => $totalAmount,
                'delivery_date' => $request->delivery_date,
                'status' => $request->status,
                'note' => $request->note,
            ]);

            $order->items()->delete(); 
            $order->items()->createMany($itemsPayload);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // 5. Approve
    public function approve($id)
    {
        $order = Order::findOrFail($id);
        if ($order->status != 'new') return response()->json(['success'=>false, 'message'=>'Chỉ duyệt được đơn mới!'], 400);
        $order->update(['status' => 'processing']);
        return response()->json(['success' => true, 'message' => 'Đã duyệt đơn!']);
    }

    // 6. Export
    public function export($id)
    {
        try {
            DB::beginTransaction();
            $order = Order::with('items.product')->lockForUpdate()->findOrFail($id);

            if ($order->status != 'processing') return response()->json(['success'=>false, 'message'=>'Trạng thái không hợp lệ!'], 400);

            foreach ($order->items as $item) {
                if (!$item->product) throw new \Exception("Sản phẩm ID {$item->product_id} lỗi!");

                if ($item->quantity > $item->product->stock_quantity) {
                    throw new \Exception("{$item->product->name} thiếu hàng! (Kho: {$item->product->stock_quantity})");
                }

                $item->product->decrement('stock_quantity', $item->quantity);
            }

            $order->update(['status' => 'done']);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Xuất kho thành công!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
}