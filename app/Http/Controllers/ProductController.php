<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // --- 1. DANH SÁCH + TÌM KIẾM + PHÂN TRANG ---
    public function index(Request $request)
    {
        $query = Product::latest();

        // Tìm kiếm
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }

        // Lọc tồn kho
        if ($request->filled('status')) {
            if ($request->status == 'instock') {
                $query->where('stock_quantity', '>', 0);
            } elseif ($request->status == 'outstock') {
                $query->where('stock_quantity', '<=', 0);
            }
        }

        $products = $query->paginate(15)->appends($request->query());
        return view('admin.products.index', compact('products'));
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
            'size' => 'required|string',
            'color' => 'required|string',
        ]);

        try {
            $product = Product::findOrFail($id);
            $price = (float) str_replace('.', '', $request->price);

            $product->update([
                'name' => $request->name,
                'price' => $price,
                'stock_quantity' => $request->stock,
                'discount' => $request->discount ?? 0,
                'size' => $request->size,
                'color' => $request->color,
                'material' => $request->material,
            ]);

            return response()->json(['success' => true, 'message' => 'Cập nhật thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    // --- 4. XÓA ---
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return response()->json(['success' => true, 'message' => 'Đã xóa thành công!']);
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
            'size' => 'required|string',
            'color' => 'required|string',
        ]);

        $skuPart = strtoupper(substr(Str::slug($request->name), 0, 3));
        $colorPart = strtoupper(substr(Str::slug($request->color), 0, 3));
        $sku = "{$skuPart}-{$request->size}-{$colorPart}-" . time();

        $product = Product::create([
            'sku' => $sku,
            'name' => $request->name,
            'size' => $request->size,
            'color' => $request->color,
            'material' => $request->material ?? 'N/A',
            'price' => $request->price,
            'stock_quantity' => $request->stock ?? 0,
            'sold_quantity' => 0
        ]);

        return response()->json(['success' => true, 'data' => $product, 'message' => 'Thêm sản phẩm thành công!']);
    }
}