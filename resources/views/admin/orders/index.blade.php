<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Danh sách Đơn Hàng - DongTam System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        /* Tùy chỉnh phân trang Laravel cho đẹp hơn trên Tailwind */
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

            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2 bg-blue-50 text-blue-600 font-medium rounded-lg">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Đơn Hàng
            </a>

            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
                <i data-lucide="package" class="w-5 h-5"></i> Sản Phẩm
            </a>

            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
                <i data-lucide="users" class="w-5 h-5"></i> Khách Hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">
        <header class="h-16 bg-white border-b border-gray-200 flex justify-between items-center px-8 sticky top-0 z-10">
            <div class="text-sm text-gray-500 flex items-center gap-2">
                Order <i data-lucide="chevron-right" class="w-4 h-4"></i> Danh sách
            </div>
            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-xs uppercase">A</div>
        </header>

        <div class="p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Order</h1>
                <button onclick="toggleOrderModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Tạo mới order
                </button>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="p-4 border-b border-gray-50 bg-white">
                    <form action="{{ route('orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full">
                        <div class="relative flex-1">
                            <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-blue-500">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo Mã đơn, SĐT, Tên khách..." class="w-full pl-10 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            @if(request('keyword'))
                            <a href="{{ route('orders.index', ['status' => request('status')]) }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-4 h-4"></i></a>
                            @endif
                        </div>
                        <div class="w-full sm:w-48 relative">
                            <select name="status" onchange="this.form.submit()" class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                                <option value="">-- Trạng thái --</option>
                                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>🆕 Mới tạo</option>
                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>⚙️ Đang xử lý</option>
                                <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>✅ Hoàn thành</option>
                            </select>
                        </div>
                    </form>
                </div>

                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-gray-500 text-[11px] uppercase font-bold tracking-widest border-b border-gray-50">
                        <tr>
                            <th class="pl-6 py-4">Mã</th>
                            <th class="px-6 py-4">Khách hàng</th>
                            <th class="px-6 py-4">SĐT</th>
                            <th class="px-6 py-4 text-right">Tổng tiền</th>
                            <th class="px-6 py-4 text-center">Trạng thái</th>
                            <th class="px-6 py-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="pl-6 py-4 font-semibold text-gray-700">#{{ $order->id }}</td>
                            <td class="px-6 py-4 font-medium">{{ $order->customer->name ?? 'Khách lẻ' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->customer->phone ?? '---' }}</td>
                            <td class="px-6 py-4 text-right font-bold text-blue-600">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $st = [
                                        'new' => ['bg'=>'bg-blue-50', 'txt'=>'text-blue-600', 'lbl'=>'MỚI TẠO'],
                                        'processing' => ['bg'=>'bg-yellow-50', 'txt'=>'text-yellow-600', 'lbl'=>'ĐANG XỬ LÝ'],
                                        'done' => ['bg'=>'bg-green-50', 'txt'=>'text-green-600', 'lbl'=>'HOÀN THÀNH'],
                                        'cancel' => ['bg'=>'bg-red-50', 'txt'=>'text-red-600', 'lbl'=>'ĐÃ HỦY'],
                                    ];
                                    $s = $st[$order->status] ?? $st['new'];
                                @endphp
                                <span class="{{ $s['bg'] }} {{ $s['txt'] }} px-3 py-1 rounded-lg text-[10px] font-bold uppercase">{{ $s['lbl'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                <button onclick="openEditOrder({{ $order->id }})" class="p-1 text-blue-600 hover:bg-blue-50 rounded"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                                
                                @if($order->status == 'new')
                                    <button onclick="approveOrder({{ $order->id }})" class="p-1 text-emerald-600 hover:bg-emerald-50 rounded" title="Duyệt đơn"><i data-lucide="check-circle" class="w-4 h-4"></i></button>

                                @elseif($order->status == 'processing')
                                    @php
                                        $canExport = true;
                                        $missingItems = [];
                                        foreach($order->items as $item) {
                                            $currentStock = $item->product ? $item->product->stock_quantity : 0;
                                            if($item->quantity > $currentStock) {
                                                $canExport = false;
                                                $pName = $item->product ? $item->product->name : 'Sản phẩm lỗi';
                                                $missingItems[] = "$pName (Thiếu " . ($item->quantity - $currentStock) . ")";
                                            }
                                        }
                                        $missingText = implode(', ', $missingItems);
                                    @endphp

                                    @if($canExport)
                                        <button onclick="exportOrder({{ $order->id }})" class="p-1 text-orange-600 hover:bg-orange-50 rounded" title="Xuất kho"><i data-lucide="truck" class="w-4 h-4"></i></button>
                                    @else
                                        <button disabled class="p-1 text-gray-300 cursor-not-allowed" title="Không đủ hàng: {{ $missingText }}"><i data-lucide="alert-triangle" class="w-4 h-4"></i></button>
                                    @endif

                                @elseif($order->status == 'done')
                                    <span class="p-1 text-gray-400"><i data-lucide="check-check" class="w-4 h-4"></i></span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-6 py-20 text-center text-gray-400">Không tìm thấy đơn hàng nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                
                @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    @include('admin.orders.create_modal')
    @include('admin.orders.edit_modal')

    <script>
        lucide.createIcons();
        const appUrl = "{{ url('/') }}"; 
        const allProducts = @json($products ?? []);

        function toggleOrderModal() {
            const modal = document.getElementById('mainOrderModal');
            if(modal) {
                modal.classList.toggle('hidden');
                document.body.style.overflow = modal.classList.contains('hidden') ? 'auto' : 'hidden';
            }
        }

        function approveOrder(id) {
            if(!confirm('Duyệt đơn hàng này để bắt đầu xử lý?')) return;
            callStatusApi(id, 'approve');
        }

        function exportOrder(id) {
            if(!confirm('Xác nhận hàng đã đủ và tiến hành xuất kho?')) return;
            callStatusApi(id, 'export');
        }

        function callStatusApi(id, action) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`${appUrl}/admin/orders/${id}/${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) { alert(data.message); location.reload(); }
                else { alert('Lỗi: ' + data.message); }
            })
            .catch(err => { console.error(err); alert('Lỗi kết nối hệ thống!'); });
        }
        
        function formatCurrency(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) input.value = parseInt(value).toLocaleString('vi-VN');
        }
    </script>
</body>
</html>