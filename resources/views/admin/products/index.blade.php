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
                Product <i data-lucide="chevron-right" class="w-4 h-4"></i> Thống kê & Danh sách
            </div>
            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xs uppercase">A</div>
        </header>

        <div class="p-8">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Kho Hàng</h1>
                    <p class="text-sm text-gray-500 mt-1">Quản lý nhập xuất và tồn kho</p>
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="flex items-center">
                    @if(request('keyword')) <input type="hidden" name="keyword" value="{{ request('keyword') }}"> @endif
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                    
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-500">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                        </div>
                        <select name="date_filter" onchange="this.form.submit()" class="pl-10 pr-8 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer hover:border-blue-400 transition-colors appearance-none">
                            <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>📅 Hôm nay</option>
                            <option value="this_week" {{ $dateFilter == 'this_week' ? 'selected' : '' }}>cw Tuần này</option>
                            <option value="this_month" {{ $dateFilter == 'this_month' ? 'selected' : '' }}>🗓️ Tháng này</option>
                            <option value="this_year" {{ $dateFilter == 'this_year' ? 'selected' : '' }}>📊 Năm nay</option>
                            <option value="all" {{ $dateFilter == 'all' ? 'selected' : '' }}>♾️ Tất cả</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-400">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-yellow-50 p-6 rounded-2xl border border-yellow-100 flex justify-between items-start hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="z-10 relative w-full">
                        <p class="text-yellow-600 font-bold text-xs uppercase tracking-wider flex items-center gap-1">
                            <i data-lucide="crown" class="w-3 h-3"></i> Top Bán Chạy
                        </p>
                        @if($bestSeller)
                            <p class="text-2xl font-black text-gray-800 mt-1 truncate" title="{{ $bestSeller->name }}">
                                {{ $bestSeller->sku }}
                            </p>
                            <p class="text-xs text-yellow-700 mt-1 truncate">{{ $bestSeller->name }}</p>
                            <p class="text-xs font-bold bg-yellow-200 text-yellow-800 inline-block px-2 py-0.5 rounded-full mt-2">
                                Đã bán: {{ $bestSeller->total_sold }}
                            </p>
                        @else
                            <p class="text-lg font-bold text-gray-400 mt-2">Chưa có dữ liệu</p>
                        @endif
                    </div>
                    <div class="absolute -bottom-4 -right-4 text-yellow-100 opacity-50">
                        <i data-lucide="award" class="w-24 h-24"></i>
                    </div>
                </div>

                <div class="bg-green-50 p-6 rounded-2xl border border-green-100 flex justify-between items-center hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('products.index', ['status' => 'instock']) }}'">
                    <div>
                        <p class="text-green-600 font-bold text-xs uppercase tracking-wider group-hover:text-green-700">Còn Hàng</p>
                        <p class="text-3xl font-black text-green-700 mt-1">{{ $inStockCount }}</p>
                        <p class="text-xs text-green-500 mt-1">Sản phẩm sẵn sàng bán</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl text-green-600 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="package-check" class="w-6 h-6"></i></div>
                </div>

                <div class="bg-red-50 p-6 rounded-2xl border border-red-100 flex justify-between items-center hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('products.index', ['status' => 'outstock']) }}'">
                    <div>
                        <p class="text-red-500 font-bold text-xs uppercase tracking-wider group-hover:text-red-600">Hết Hàng</p>
                        <p class="text-3xl font-black text-red-700 mt-1">{{ $outStockCount }}</p>
                        <p class="text-xs text-red-400 mt-1">Cần nhập thêm</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl text-red-500 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="package-x" class="w-6 h-6"></i></div>
                </div>

                <div class="bg-purple-50 p-6 rounded-2xl border border-purple-100 flex justify-between items-start hover:shadow-md transition-shadow">
                    <div>
                        <p class="text-purple-500 font-bold text-xs uppercase tracking-wider">Mới Thêm</p>
                        <p class="text-3xl font-black text-purple-700 mt-1">+{{ $currNew }}</p>
                        
                        @if($dateFilter != 'all')
                            <div class="flex items-center gap-1 mt-2 text-xs font-medium">
                                @if($newProdGrowth > 0)
                                    <span class="text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> {{ number_format($newProdGrowth, 0) }}%</span>
                                @elseif($newProdGrowth < 0)
                                    <span class="text-red-600 bg-red-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-down" class="w-3 h-3 mr-1"></i> {{ number_format(abs($newProdGrowth), 0) }}%</span>
                                @else
                                    <span class="text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">--</span>
                                @endif
                                <span class="text-gray-400 ml-1">{{ $compareText }}</span>
                            </div>
                        @else
                            <p class="text-xs text-purple-400 mt-2">Tổng SP mới trong kỳ</p>
                        @endif
                    </div>
                    <div class="p-3 bg-white rounded-xl text-purple-600 shadow-sm"><i data-lucide="sparkles" class="w-6 h-6"></i></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-50 bg-white">
                    <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full">
                        <div class="relative flex-1">
                            <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-blue-500">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo Tên hoặc Mã SKU..." class="w-full pl-10 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            @if(request('keyword'))
                                <a href="{{ route('products.index', ['status' => request('status')]) }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-4 h-4"></i></a>
                            @endif
                        </div>
                        <div class="w-full sm:w-48 relative">
                            <select name="status" onchange="this.form.submit()" class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                                <option value="">-- Trạng thái --</option>
                                <option value="instock" {{ request('status') == 'instock' ? 'selected' : '' }}>✅ Còn hàng</option>
                                <option value="outstock" {{ request('status') == 'outstock' ? 'selected' : '' }}>⚠️ Hết hàng</option>
                            </select>
                        </div>
                    </form>
                </div>

                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-gray-500 text-[11px] uppercase font-bold tracking-widest border-b border-gray-50">
                        <tr>
                            <th class="pl-6 py-4">Ảnh</th>
                            <th class="px-6 py-4">SKU & Tên</th>
                            <th class="px-6 py-4">Phân loại</th>
                            <th class="px-6 py-4 text-right">Giá bán</th>
                            <th class="px-6 py-4 text-center">Kho</th>
                            <th class="px-6 py-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="pl-6 py-4">
                                <div class="w-12 h-12 rounded-lg border bg-white flex items-center justify-center overflow-hidden">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="image" class="text-gray-300 w-6 h-6"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-mono text-xs text-blue-600 font-bold">{{ $product->sku }}</div>
                                <div class="font-medium text-gray-800">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <div><span class="font-semibold text-gray-700">Size:</span> {{ $product->size }}</div>
                                <div><span class="font-semibold text-gray-700">Màu:</span> {{ $product->color }}</div>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-700">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->stock_quantity > 0)
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-lg text-xs font-bold">{{ $product->stock_quantity }}</span>
                                @else
                                    <span class="bg-red-100 text-red-600 px-2 py-1 rounded-lg text-xs font-bold">Hết hàng</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end items-center gap-2 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="openEditProduct({{ $product->id }})" class="p-1 text-blue-600 hover:bg-blue-50 rounded"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                                <button onclick="deleteProduct({{ $product->id }})" class="p-1 text-red-600 hover:bg-red-50 rounded"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-6 py-20 text-center text-gray-400">Không tìm thấy sản phẩm nào.</td></tr>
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

        // Hàm xóa sản phẩm
        function deleteProduct(id) {
            if(!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`${appUrl}/admin/products/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': token }
            }).then(r => r.json()).then(d => {
                if(d.success) {
                    alert(d.message);
                    location.reload();
                } else {
                    alert(d.message);
                }
            }).catch(err => alert('Lỗi kết nối!'));
        }

        // Hàm mở Edit Modal
        function openEditProduct(id) {
            // Reset form
            document.getElementById('editProductForm').reset();
            document.getElementById('img-preview-edit').classList.add('hidden');
            document.getElementById('preview-container-edit').classList.remove('hidden');

            fetch(`{{ url('/admin/products') }}/${id}/edit`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        const p = data.product;
                        document.getElementById('e_product_id').value = p.id;
                        document.getElementById('e_sku_title').innerText = '#' + p.sku;
                        
                        document.getElementById('e_name').value = p.name;
                        document.getElementById('e_price').value = new Intl.NumberFormat('vi-VN').format(p.price);
                        document.getElementById('e_stock').value = p.stock_quantity;
                        document.getElementById('e_size').value = p.size;
                        document.getElementById('e_color').value = p.color;
                        document.getElementById('e_material').value = p.material;

                        // Radio Gender
                        if(p.gender) {
                            const radio = document.getElementById(`e_gender_${p.gender}`);
                            if(radio) radio.checked = true;
                        }

                        // Image
                        if(p.image) {
                            const img = document.getElementById('img-preview-edit');
                            img.src = `{{ url('/') }}/${p.image}`;
                            img.classList.remove('hidden');
                            document.getElementById('preview-container-edit').classList.add('hidden');
                        }

                        document.getElementById('editProductModal').classList.remove('hidden');
                    }
                })
                .catch(err => alert('Lỗi tải dữ liệu sản phẩm'));
        }

        // Logic submit Edit Modal
        function submitEditProduct() {
            const id = document.getElementById('e_product_id').value;
            const form = document.getElementById('editProductForm');
            const formData = new FormData(form);
            
            const priceInput = formData.get('price');
            if(priceInput) formData.set('price', priceInput.replace(/\./g, ''));

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`{{ url('/admin/products') }}/${id}/update`, { 
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                body: formData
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
            .catch(err => { console.error(err); alert('Lỗi cập nhật!'); });
        }

        function closeEditModal() {
            document.getElementById('editProductModal').classList.add('hidden');
        }

        // Preview ảnh
        function previewImage(input, type) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(`img-preview-${type}`);
                    const container = document.getElementById(`preview-container-${type}`);
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    if(container) container.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        function formatCurrency(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) input.value = parseInt(value).toLocaleString('vi-VN');
        }
    </script>
</body>
</html>