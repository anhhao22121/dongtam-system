<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // --- 1. DANH SÁCH + TÌM KIẾM + PHÂN TRANG ---
    public function index(Request $request)
    {
        $query = Customer::latest();

        // Tìm kiếm theo Tên hoặc Số điện thoại (Bỏ tìm theo Email)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        // Phân trang 15 dòng
        $customers = $query->paginate(15)->appends($request->query());

        return view('admin.customers.index', compact('customers'));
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
            // SĐT là duy nhất, nhưng trừ chính khách hàng này ra
            'phone' => 'required|string|max:20|unique:customers,phone,' . $id,
            'address' => 'nullable|string|max:500',
        ]);

        try {
            $customer->update([
                'name' => $request->name,
                'phone' => $request->phone,
                // Đã bỏ cập nhật email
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
            
            // Nếu khách đã có đơn hàng thì không cho xóa
            if ($customer->orders()->exists()) {
                return response()->json(['success' => false, 'message' => 'Không thể xóa khách hàng đã có đơn hàng!'], 400);
            }

            $customer->delete();
            return response()->json(['success' => true, 'message' => 'Đã xóa khách hàng thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 5. TẠO NHANH (Cho Modal Order) ---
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
            // Đã bỏ lưu email
        ]);

        return response()->json([
            'success' => true,
            'data' => $customer,
            'message' => 'Thêm khách hàng thành công!'
        ]);
    }
}