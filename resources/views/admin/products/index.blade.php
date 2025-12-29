<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản lý Sản Phẩm - DongTam System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        /* Style cho phân trang */
        nav[role="navigation"] svg { width: 1.25rem; height: 1.25rem; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-gray-800">Laravel</span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Bảng Điều Khiển
            </a>

            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Đơn Hàng
            </a>

            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2 bg-blue-50 text-blue-600 font-medium rounded-lg">
                <i data-lucide="package" class="w-5 h-5"></i> Sản Phẩm
            </a>

            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
                <i data-lucide="users" class="w-5 h-5"></i> Khách Hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">
        <header class="h-16 bg-white border-b border-gray-200 flex justify-between items-center px-8 sticky top-0 z-10 shadow-sm">
            <div class="text-sm text-gray-500 flex items-center gap-2">
                Product <i data-lucide="chevron-right" class="w-4 h-4"></i> Danh sách
            </div>
            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xs uppercase">A</div>
        </header>

        <div class="p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Sản Phẩm</h1>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="p-4 border-b border-gray-50 bg-white">
                    <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full">
                        <div class="relative flex-1">
                            <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-blue-500">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                            <input type="text" 
                                   name="keyword" 
                                   value="{{ request('keyword') }}"
                                   placeholder="Tìm theo Tên hoặc mã SKU..." 
                                   class="w-full pl-10 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                            
                            @if(request('keyword'))
                                <a href="{{ route('products.index', ['status' => request('status')]) }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500" title="Xóa tìm kiếm">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </a>
                            @endif
                        </div>

                        <div class="w-full sm:w-48 relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-500">
                                <i data-lucide="filter" class="w-4 h-4"></i>
                            </div>
                            <select name="status" onchange="this.form.submit()" 
                                    class="w-full pl-10 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none appearance-none cursor-pointer hover:bg-gray-50">
                                <option value="">-- Tất cả kho --</option>
                                <option value="instock" {{ request('status') == 'instock' ? 'selected' : '' }}>✅ Còn hàng</option>
                                <option value="outstock" {{ request('status') == 'outstock' ? 'selected' : '' }}>❌ Hết hàng</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>

                        @if(request('keyword') || request('status'))
                        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200 flex items-center gap-2 whitespace-nowrap transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Làm mới
                        </a>
                        @endif
                    </form>
                </div>

                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-gray-500 text-[11px] uppercase font-bold tracking-widest border-b border-gray-50">
                        <tr>
                            <th class="pl-6 py-4">Mã SKU</th>
                            <th class="px-6 py-4">Sản phẩm</th>
                            <th class="px-6 py-4 text-right">Giá bán</th>
                            <th class="px-6 py-4 text-center">Tồn kho</th>
                            <th class="px-6 py-4 text-center">Trạng thái</th>
                            <th class="px-6 py-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($products as $prod)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="pl-6 py-4 font-mono text-gray-500 text-xs">
                                {{ $prod->sku ?? ('#' . $prod->id) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-800">{{ $prod->name }}</div>
                                <div class="text-xs text-gray-400 mt-1 flex gap-2">
                                    <span class="bg-gray-100 px-1.5 py-0.5 rounded">Size: {{ $prod->size ?? '--' }}</span>
                                    <span class="bg-gray-100 px-1.5 py-0.5 rounded">Màu: {{ $prod->color ?? '--' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-blue-600">
                                {{ number_format($prod->price, 0, ',', '.') }} đ
                            </td>
                            <td class="px-6 py-4 text-center font-medium text-gray-700">
                                {{ $prod->stock_quantity }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($prod->stock_quantity > 0)
                                    <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-bold border border-emerald-200">
                                        Còn hàng
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-bold border border-red-200">
                                        Hết hàng
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end items-center gap-2 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="openEditProduct({{ $prod->id }})" class="p-1 text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Sửa thông tin">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <button onclick="deleteProduct({{ $prod->id }})" class="p-1 text-red-600 hover:bg-red-50 rounded transition-colors" title="Xóa sản phẩm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="search-x" class="w-8 h-8 text-gray-300"></i>
                                    <p>Không tìm thấy sản phẩm nào.</p>
                                    @if(request('keyword') || request('status'))
                                    <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline text-xs">Xóa bộ lọc</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                @if($products->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    @include('admin.products.edit_modal')

    <script>
        lucide.createIcons();
        const appUrl = "{{ url('/') }}";

        function deleteProduct(id) {
            if(!confirm('Bạn có chắc chắn muốn xóa sản phẩm này? Hành động này không thể hoàn tác!')) return;

            const token = document.querySelector('meta[name="csrf-token"]').content;
            
            fetch(`${appUrl}/admin/products/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Lỗi: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Lỗi hệ thống khi xóa sản phẩm!');
            });
        }

        function formatCurrency(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) input.value = parseInt(value).toLocaleString('vi-VN');
        }
    </script>
</body>
</html>