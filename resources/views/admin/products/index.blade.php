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
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .custom-scroll::-webkit-scrollbar { height: 6px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-sm text-gray-700">

    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col z-20 shadow-sm">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-gray-800 tracking-tight">DongTam<span class="text-blue-600">Admin</span></span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Tổng quan
            </a>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="shield-check" class="w-5 h-5"></i> Nhân sự
            </a>
            @else
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="user" class="w-5 h-5"></i> Hồ sơ cá nhân
            </a>
            @endif
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Đơn hàng
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
                <i data-lucide="package" class="w-5 h-5"></i> Sản phẩm
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="users" class="w-5 h-5"></i> Khách hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#f8fafc]">
        
        <header class="h-16 bg-white border-b border-gray-200 flex justify-between items-center px-6 sticky top-0 z-10">
            <div class="flex items-center gap-2 text-gray-500">
                <span class="font-semibold text-gray-800">Sản phẩm</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span>Kho hàng</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] uppercase font-bold {{ Auth::user()->role === 'admin' ? 'text-red-600' : 'text-blue-600' }}">
                        {{ Auth::user()->role === 'admin' ? 'Quản trị viên' : 'Nhân viên' }}
                    </p>
                </div>
                <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold border border-gray-200">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors" title="Đăng xuất">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Kho Hàng</h1>
                    <p class="text-gray-500 text-sm mt-1">Quản lý danh sách sản phẩm và tồn kho</p>
                </div>

                @if(Auth::user()->role === 'admin')
                <button onclick="openCreateProductModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-100 transition-all flex items-center gap-2 active:scale-95">
                    <i data-lucide="plus" class="w-5 h-5"></i> <span>Thêm sản phẩm</span>
                </button>
                @endif
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col h-[calc(100%-100px)]">
                
                <div class="flex border-b border-gray-100 overflow-x-auto custom-scroll px-2">
                    @php
                        $total = $inStockCount + $outStockCount;
                        $tabs = [
                            ['id' => '', 'label' => 'Tất cả', 'count' => $total, 'color' => 'gray'],
                            ['id' => 'instock', 'label' => 'Còn hàng', 'count' => $inStockCount, 'color' => 'green'],
                            ['id' => 'outstock', 'label' => 'Hết hàng', 'count' => $outStockCount, 'color' => 'red'],
                        ];
                    @endphp

                    @foreach($tabs as $tab)
                        @php
                            $isActive = request('status') == $tab['id'];
                            $url = route('products.index', array_merge(request()->query(), ['status' => $tab['id']]));
                            
                            $activeClass = $isActive 
                                ? "border-blue-500 text-blue-600 bg-blue-50/50" 
                                : "border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50";
                            
                            $badgeClass = $isActive
                                ? "bg-blue-100 text-blue-700"
                                : "bg-gray-100 text-gray-500 group-hover:bg-gray-200";
                        @endphp
                        <a href="{{ $url }}" class="group flex items-center gap-2 px-5 py-4 border-b-2 font-medium text-sm whitespace-nowrap transition-all {{ $activeClass }}">
                            {{ $tab['label'] }}
                            <span class="text-xs px-2 py-0.5 rounded-full font-bold {{ $badgeClass }}">{{ $tab['count'] }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="p-3 bg-gray-50/50 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div class="hidden sm:block text-xs text-gray-400 font-medium pl-2">
                        Danh sách sản phẩm trong hệ thống
                    </div>

                    <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        <input type="hidden" name="status" value="{{ request('status') }}">
                        
                        <div class="relative min-w-[160px]">
                            <select name="date_filter" onchange="this.form.submit()" class="w-full appearance-none pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer hover:border-blue-300 transition-all">
                                <option value="this_month" {{ $dateFilter == 'this_month' ? 'selected' : '' }}>📂 Tháng này</option>
                                <option value="all" {{ $dateFilter == 'all' ? 'selected' : '' }}>♾️ Tất cả</option>
                            </select>
                            <i data-lucide="calendar" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5 pointer-events-none"></i>
                            <i data-lucide="chevron-down" class="w-3 h-3 text-gray-400 absolute right-2.5 top-3 pointer-events-none"></i>
                        </div>

                        <div class="relative w-full sm:w-64">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="🔍 Tìm tên, mã SKU..." 
                                   class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all shadow-sm">
                            
                            @if(request('keyword'))
                                <a href="{{ route('products.index', ['status' => request('status')]) }}" class="absolute right-2 top-2 text-gray-400 hover:text-red-500 p-0.5 rounded-full hover:bg-red-50">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="flex-1 overflow-auto custom-scroll relative">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider sticky top-0 z-10 shadow-sm">
                            <tr>
                                <th class="pl-6 py-3 border-b border-gray-100">Sản phẩm</th> 
                                <th class="px-6 py-3 border-b border-gray-100">Thuộc tính</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-right">Giá bán</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-center">Tồn kho</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($products as $product)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                
                                <td class="pl-6 py-4 align-top">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-lg border border-gray-100 bg-white flex-shrink-0 overflow-hidden shadow-sm">
                                            @if($product->image) 
                                                <img src="{{ asset($product->image) }}" class="w-full h-full object-cover"> 
                                            @else 
                                                <div class="w-full h-full flex items-center justify-center text-gray-300"><i data-lucide="image" class="w-6 h-6"></i></div> 
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800 text-sm line-clamp-2" title="{{ $product->name }}">{{ $product->name }}</div>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="bg-gray-100 text-gray-600 text-[10px] font-mono px-1.5 py-0.5 rounded border border-gray-200">
                                                    {{ $product->sku }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-col gap-1.5">
                                        <div class="flex items-center gap-2 text-xs text-gray-600">
                                            <i data-lucide="ruler" class="w-3 h-3 text-gray-400"></i> 
                                            Size: <span class="font-semibold text-gray-800">{{ $product->size }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs text-gray-600">
                                            <i data-lucide="palette" class="w-3 h-3 text-gray-400"></i> 
                                            Màu: <span class="font-semibold text-gray-800">{{ $product->color }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right align-top">
                                    <span class="font-bold text-blue-600 text-sm">{{ number_format($product->price, 0, ',', '.') }} đ</span>
                                </td>

                                <td class="px-6 py-4 text-center align-top">
                                    @if($product->stock_quantity > 0)
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Còn {{ $product->stock_quantity }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 border border-red-100 px-2.5 py-1 rounded-full text-xs font-bold">
                                            <i data-lucide="alert-circle" class="w-3 h-3"></i> Hết hàng
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right align-top">
                                    <div class="flex justify-end items-center gap-2">
                                        <button onclick="openStockModal({{ $product->id }}, '{{ $product->sku }}', {{ $product->stock_quantity }})" 
                                                class="flex items-center gap-1 px-3 py-1.5 bg-orange-50 text-orange-700 hover:bg-orange-100 rounded-lg text-xs font-bold transition-all border border-orange-100" 
                                                title="Cập nhật số lượng">
                                            <i data-lucide="package-plus" class="w-3.5 h-3.5"></i> Nhập kho
                                        </button>
                                        
                                        @if(Auth::user()->role === 'admin')
                                            <div class="h-4 w-[1px] bg-gray-200 mx-1"></div>
                                            <button onclick="openEditProduct({{ $product->id }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Sửa thông tin">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </button>
                                            <button onclick="deleteProduct({{ $product->id }})" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Xóa">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-300">
                                        <div class="bg-gray-50 p-4 rounded-full mb-3">
                                            <i data-lucide="package-open" class="w-8 h-8 text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Không tìm thấy sản phẩm nào</p>
                                        <p class="text-xs mt-1">Thử thay đổi bộ lọc hoặc tìm kiếm từ khóa khác</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    @include('admin.products.edit_modal')

    <div id="stockModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-2xl transform transition-all scale-100">
            <h3 class="text-lg font-bold text-gray-800 mb-1 flex items-center gap-2">
                <i data-lucide="package-plus" class="w-5 h-5 text-orange-600"></i> Cập nhật kho
            </h3>
            <p class="text-sm text-gray-500 mb-4 font-mono bg-gray-50 px-2 py-1 rounded inline-block" id="stock_sku_display">SKU: ...</p>
            
            <form id="stockForm" onsubmit="event.preventDefault(); submitStockUpdate();">
                <input type="hidden" id="stock_product_id">
                <div class="mb-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Số lượng hiện có</label>
                        <div class="relative">
                            <input type="text" id="current_stock_display" readonly 
                                class="w-full px-4 py-2.5 bg-gray-100 border border-gray-300 rounded-lg text-gray-500 font-bold text-center cursor-not-allowed focus:outline-none">
                            <div class="absolute right-3 top-2.5 text-gray-400 text-xs font-medium">sản phẩm</div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-2">Số lượng nhập thêm</label>
                        <div class="relative flex items-center">
                            <button type="button" onclick="adjustStock(-1)" class="w-12 h-11 flex items-center justify-center bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-l-lg text-gray-600 font-bold text-xl transition-colors select-none">-</button>
                            
                            <input type="number" id="stock_input" required min="1" value="0"
                                class="w-full h-11 border-y border-gray-300 text-center text-2xl font-bold text-blue-600 focus:ring-0 outline-none" 
                                placeholder="0">
                            
                            <button type="button" onclick="adjustStock(1)" class="w-12 h-11 flex items-center justify-center bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-r-lg text-gray-600 font-bold text-xl transition-colors select-none">+</button>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('stockModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg font-medium transition-colors">Hủy</button>
                    <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-lg shadow-lg shadow-orange-200 transition-all">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
        const appUrl = "{{ url('/') }}";

        // === 1. XÓA SẢN PHẨM ===
        function deleteProduct(id) {
            if(!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`${appUrl}/admin/products/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token } })
            .then(r => r.json()).then(d => { alert(d.message); if(d.success) location.reload(); })
            .catch(() => alert('Lỗi kết nối!'));
        }

        // === 2. NHẬP KHO NHANH ===
        function openStockModal(id, sku, currentStock) {
            document.getElementById('stock_product_id').value = id;
            
            // Hiển thị thông tin SKU
            document.getElementById('stock_sku_display').innerText = 'SKU: ' + sku;
            
            // 1. Điền số lượng hiện tại vào ô chỉ đọc
            document.getElementById('current_stock_display').value = currentStock;
            
            // 2. Reset ô nhập thêm về 0 hoặc trống
            document.getElementById('stock_input').value = ''; 
            document.getElementById('stock_input').focus();

            document.getElementById('stockModal').classList.remove('hidden');
        }

        // Hàm tăng giảm (Giữ nguyên, chỉ cần đảm bảo ID stock_input khớp)
        function adjustStock(amount) {
            const input = document.getElementById('stock_input');
            let val = parseInt(input.value) || 0;
            val = Math.max(0, val + amount); // Không cho âm
            input.value = val;
        }

        function submitStockUpdate() {
            const id = document.getElementById('stock_product_id').value;
            const stock = document.getElementById('stock_input').value;
            const token = document.querySelector('meta[name="csrf-token"]').content;

            fetch(`${appUrl}/admin/products/${id}/update-stock`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ stock_quantity: stock })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) { alert(data.message); location.reload(); } 
                else { alert('Lỗi: ' + data.message); }
            })
            .catch(err => { console.error(err); alert('Lỗi hệ thống!'); });
        }
    </script>
</body>
</html>