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
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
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
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Quản lý Đơn Hàng</h1>
                    <p class="text-sm text-gray-500 mt-1">Tổng quan và xử lý đơn hàng</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <form action="{{ route('orders.index') }}" method="GET" class="flex items-center">
                        @if(request('keyword')) <input type="hidden" name="keyword" value="{{ request('keyword') }}"> @endif
                        @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-500">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                            </div>
                            <select name="date_filter" onchange="this.form.submit()" class="pl-10 pr-8 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer hover:border-blue-400 transition-colors appearance-none">
                                <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>📅 Hôm nay</option>
                                <option value="yesterday" {{ $dateFilter == 'yesterday' ? 'selected' : '' }}>⏮️ Hôm qua</option>
                                <option value="this_week" {{ $dateFilter == 'this_week' ? 'selected' : '' }}>cw Tuần này</option>
                                <option value="this_month" {{ $dateFilter == 'this_month' ? 'selected' : '' }}>🗓️ Tháng này</option>
                                <option value="last_month" {{ $dateFilter == 'last_month' ? 'selected' : '' }}>⏪ Tháng trước</option>
                                <option value="this_year" {{ $dateFilter == 'this_year' ? 'selected' : '' }}>📊 Năm nay</option>
                                <option value="all" {{ $dateFilter == 'all' ? 'selected' : '' }}>♾️ Tất cả</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </form>

                    <button onclick="toggleOrderModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i> <span class="hidden sm:inline">Tạo đơn</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 flex justify-between items-start hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('orders.index', ['status' => 'new', 'date_filter' => $dateFilter]) }}'">
                    <div>
                        <p class="text-blue-500 font-bold text-xs uppercase tracking-wider group-hover:text-blue-600">Đơn Mới</p>
                        <p class="text-3xl font-black text-blue-700 mt-1">{{ $metrics['new'] }}</p>
                        
                        @if($dateFilter != 'all')
                            <div class="flex items-center gap-1 mt-2 text-xs font-medium">
                                @if($growth['new'] > 0)
                                    <span class="text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> {{ number_format($growth['new'], 0) }}%</span>
                                @elseif($growth['new'] < 0)
                                    <span class="text-red-600 bg-red-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-down" class="w-3 h-3 mr-1"></i> {{ number_format(abs($growth['new']), 0) }}%</span>
                                @else
                                    <span class="text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">--</span>
                                @endif
                                <span class="text-gray-400 ml-1">{{ $compareText }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-white rounded-xl text-blue-600 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="file-plus" class="w-6 h-6"></i></div>
                </div>

                <div class="bg-yellow-50 p-6 rounded-2xl border border-yellow-100 flex justify-between items-start hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('orders.index', ['status' => 'processing', 'date_filter' => $dateFilter]) }}'">
                    <div>
                        <p class="text-yellow-600 font-bold text-xs uppercase tracking-wider group-hover:text-yellow-700">Đang Xử Lý</p>
                        <p class="text-3xl font-black text-yellow-700 mt-1">{{ $metrics['processing'] }}</p>
                        
                        @if($dateFilter != 'all')
                            <div class="flex items-center gap-1 mt-2 text-xs font-medium">
                                @if($growth['processing'] > 0)
                                    <span class="text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> {{ number_format($growth['processing'], 0) }}%</span>
                                @elseif($growth['processing'] < 0)
                                    <span class="text-red-600 bg-red-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-down" class="w-3 h-3 mr-1"></i> {{ number_format(abs($growth['processing']), 0) }}%</span>
                                @else
                                    <span class="text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">--</span>
                                @endif
                                <span class="text-gray-400 ml-1">{{ $compareText }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-white rounded-xl text-yellow-600 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="loader" class="w-6 h-6 animate-spin-slow"></i></div>
                </div>

                <div class="bg-green-50 p-6 rounded-2xl border border-green-100 flex justify-between items-start hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('orders.index', ['status' => 'done', 'date_filter' => $dateFilter]) }}'">
                    <div>
                        <p class="text-green-600 font-bold text-xs uppercase tracking-wider group-hover:text-green-700">Hoàn Thành</p>
                        <p class="text-3xl font-black text-green-700 mt-1">{{ $metrics['done'] }}</p>
                        
                        @if($dateFilter != 'all')
                            <div class="flex items-center gap-1 mt-2 text-xs font-medium">
                                @if($growth['done'] > 0)
                                    <span class="text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> {{ number_format($growth['done'], 0) }}%</span>
                                @elseif($growth['done'] < 0)
                                    <span class="text-red-600 bg-red-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-down" class="w-3 h-3 mr-1"></i> {{ number_format(abs($growth['done']), 0) }}%</span>
                                @else
                                    <span class="text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">--</span>
                                @endif
                                <span class="text-gray-400 ml-1">{{ $compareText }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-white rounded-xl text-green-600 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="check-circle" class="w-6 h-6"></i></div>
                </div>

                <div class="bg-red-50 p-6 rounded-2xl border border-red-100 flex justify-between items-start hover:shadow-md transition-all cursor-pointer group" onclick="window.location.href='{{ route('orders.index', ['status' => 'cancel', 'date_filter' => $dateFilter]) }}'">
                    <div>
                        <p class="text-red-500 font-bold text-xs uppercase tracking-wider group-hover:text-red-600">Đơn Hủy</p>
                        <p class="text-3xl font-black text-red-700 mt-1">{{ $metrics['cancel'] }}</p>
                        
                        @if($dateFilter != 'all')
                            <div class="flex items-center gap-1 mt-2 text-xs font-medium">
                                @if($growth['cancel'] > 0)
                                    <span class="text-red-600 bg-red-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-up" class="w-3 h-3 mr-1"></i> {{ number_format($growth['cancel'], 0) }}%</span>
                                @elseif($growth['cancel'] < 0)
                                    <span class="text-emerald-600 bg-emerald-100 px-1.5 py-0.5 rounded flex"><i data-lucide="trending-down" class="w-3 h-3 mr-1"></i> {{ number_format(abs($growth['cancel']), 0) }}%</span>
                                @else
                                    <span class="text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">--</span>
                                @endif
                                <span class="text-gray-400 ml-1">{{ $compareText }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-white rounded-xl text-red-500 shadow-sm group-hover:scale-110 transition-transform"><i data-lucide="x-circle" class="w-6 h-6"></i></div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-50 bg-white">
                    <form action="{{ route('orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full">
                        <input type="hidden" name="date_filter" value="{{ $dateFilter }}">
                        <div class="relative flex-1">
                            <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-blue-500">
                                <i data-lucide="search" class="w-4 h-4"></i>
                            </button>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm theo Mã đơn, SĐT, Tên khách..." class="w-full pl-10 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            @if(request('keyword'))
                            <a href="{{ route('orders.index', ['status' => request('status'), 'date_filter' => $dateFilter]) }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500"><i data-lucide="x" class="w-4 h-4"></i></a>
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
                            <th class="px-6 py-4">Ngày tạo</th>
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
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-700">{{ $order->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                            </td>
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
                                <button onclick="openOrderDetailModal({{ $order->id }})" class="p-1.5 text-gray-500 bg-gray-50 hover:bg-blue-50 hover:text-blue-600 rounded transition-colors" title="Xem chi tiết">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>

                                @if($order->status != 'done' && $order->status != 'cancel')
                                    <button onclick="openEditOrder({{ $order->id }})" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded" title="Sửa đơn"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                                @endif
                                
                                @if($order->status == 'new')
                                    <button onclick="approveOrder({{ $order->id }})" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded" title="Duyệt đơn"><i data-lucide="check-circle" class="w-4 h-4"></i></button>
                                    <button onclick="cancelOrder({{ $order->id }})" class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Hủy đơn hàng"><i data-lucide="x-circle" class="w-4 h-4"></i></button>
                                
                                @elseif($order->status == 'processing')
                                    @php
                                        $canExport = true;
                                        $missingItems = [];
                                        foreach($order->items as $item) {
                                            $currentStock = $item->product ? $item->product->stock_quantity : 0;
                                            if($item->quantity > $currentStock) {
                                                $canExport = false;
                                                $pName = $item->product ? $item->product->name : 'SP lỗi';
                                                $missingItems[] = "$pName (Thiếu " . ($item->quantity - $currentStock) . ")";
                                            }
                                        }
                                        $tooltipText = $canExport ? "Xuất kho" : "Không đủ hàng: " . implode(', ', $missingItems);
                                    @endphp

                                    @if($canExport)
                                        <button onclick="exportOrder({{ $order->id }})" class="p-1.5 text-orange-600 hover:bg-orange-50 rounded" title="{{ $tooltipText }}">
                                            <i data-lucide="truck" class="w-4 h-4"></i>
                                        </button>
                                    @else
                                        <button disabled class="p-1.5 text-gray-300 cursor-not-allowed" title="{{ $tooltipText }}">
                                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                        </button>
                                    @endif

                                @elseif($order->status == 'done')
                                    <span class="p-1.5 text-gray-400"><i data-lucide="check-check" class="w-4 h-4"></i></span>
                                @elseif($order->status == 'cancel')
                                    <span class="p-1.5 text-gray-300"><i data-lucide="ban" class="w-4 h-4"></i></span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-6 py-20 text-center text-gray-400">Không tìm thấy đơn hàng nào.</td></tr>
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
    @include('admin.orders.view_modal') 
    <script>
        const allProducts = @json($products); 
        
        lucide.createIcons();
        const appUrl = "{{ url('/') }}"; 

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

        function cancelOrder(id) {
            if(!confirm('CẢNH BÁO: Bạn có chắc chắn muốn HỦY đơn hàng này không?')) return;
            callStatusApi(id, 'cancel');
        }

        function callStatusApi(id, action) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`${appUrl}/admin/orders/${id}/${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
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
                alert('Lỗi kết nối hệ thống!'); 
            });
        }
    </script>
</body>
</html>