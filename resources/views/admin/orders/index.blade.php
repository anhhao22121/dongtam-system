<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản lý Đơn Hàng - DongTam System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .custom-scroll::-webkit-scrollbar { height: 6px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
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
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Đơn hàng
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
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
                <span class="font-semibold text-gray-800">Đơn hàng</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span>Danh sách</span>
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
                    <h1 class="text-2xl font-bold text-gray-800">Quản lý Đơn Hàng</h1>
                    <p class="text-gray-500 text-sm mt-1">Theo dõi và xử lý các đơn đặt hàng</p>
                </div>

                <button onclick="toggleOrderModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-100 transition-all flex items-center gap-2 active:scale-95">
                    <i data-lucide="plus" class="w-5 h-5"></i> <span>Tạo đơn mới</span>
                </button>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col h-[calc(100%-100px)]">
                
                <div class="flex border-b border-gray-100 overflow-x-auto custom-scroll px-2">
                    @php
                        $totalOrders = array_sum($metrics);
                        $tabs = [
                            ['id' => '', 'label' => 'Tất cả', 'count' => $totalOrders, 'color' => 'gray'],
                            ['id' => 'new', 'label' => 'Mới tạo', 'count' => $metrics['new'], 'color' => 'blue'],
                            ['id' => 'processing', 'label' => 'Đang xử lý', 'count' => $metrics['processing'], 'color' => 'yellow'],
                            ['id' => 'done', 'label' => 'Hoàn thành', 'count' => $metrics['done'], 'color' => 'green'],
                            ['id' => 'cancel', 'label' => 'Đã hủy', 'count' => $metrics['cancel'], 'color' => 'red'],
                        ];
                    @endphp

                    @foreach($tabs as $tab)
                        @php
                            $isActive = request('status') == $tab['id'];
                            $url = route('orders.index', array_merge(request()->query(), ['status' => $tab['id']]));
                            
                            $activeClass = $isActive 
                                ? "border-blue-500 text-blue-600 bg-blue-50/50" 
                                : "border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50";
                            
                            $badgeClass = $isActive
                                ? "bg-blue-100 text-blue-700"
                                : "bg-gray-100 text-gray-500 group-hover:bg-gray-200";
                        @endphp
                        <a href="{{ $url }}" class="group flex items-center gap-2 px-5 py-4 border-b-2 font-medium text-sm whitespace-nowrap transition-all {{ $activeClass }}">
                            {{ $tab['label'] }}
                            @if($tab['count'] > 0)
                                <span class="text-xs px-2 py-0.5 rounded-full font-bold {{ $badgeClass }}">{{ $tab['count'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="p-3 bg-gray-50/50 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    
                    <div class="hidden sm:block text-xs text-gray-400 font-medium pl-2">
                        Hiển thị danh sách đơn hàng
                    </div>

                    <form action="{{ route('orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        <input type="hidden" name="status" value="{{ request('status') }}">
                        
                        <div class="relative min-w-[160px]">
                            <select name="date_filter" onchange="this.form.submit()" class="w-full appearance-none pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer hover:border-blue-300 transition-all">
                                <option value="this_month" {{ $dateFilter == 'this_month' ? 'selected' : '' }}>📂 Tháng này</option>
                                <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>📅 Hôm nay</option>
                                <option value="yesterday" {{ $dateFilter == 'yesterday' ? 'selected' : '' }}>⏮️ Hôm qua</option>
                                <option value="this_year" {{ $dateFilter == 'this_year' ? 'selected' : '' }}>📊 Năm nay</option>
                                <option value="all" {{ $dateFilter == 'all' ? 'selected' : '' }}>♾️ Tất cả</option>
                            </select>
                            <i data-lucide="calendar" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5 pointer-events-none"></i>
                            <i data-lucide="chevron-down" class="w-3 h-3 text-gray-400 absolute right-2.5 top-3 pointer-events-none"></i>
                        </div>

                        <div class="relative w-full sm:w-64">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="🔍 Tìm mã đơn, SĐT..." 
                                   class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all shadow-sm">
                            
                            @if(request('keyword'))
                                <a href="{{ route('orders.index', ['status' => request('status'), 'date_filter' => $dateFilter]) }}" class="absolute right-2 top-2 text-gray-400 hover:text-red-500 p-0.5 rounded-full hover:bg-red-50">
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
                                <th class="pl-6 py-3 border-b border-gray-100 w-24">Đơn Hàng</th>
                                <th class="px-6 py-3 border-b border-gray-100">Khách Hàng</th>
                                <th class="px-6 py-3 border-b border-gray-100">Người tạo</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-right">Tổng tiền</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-center">Trạng thái</th>
                                <th class="px-6 py-3 border-b border-gray-100 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($orders as $order)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="pl-6 py-4 align-top">
                                    <span class="font-bold text-gray-800 text-md">#{{ $order->id }}</span>
                                    <div class="text-[11px] text-gray-400 mt-1 font-medium whitespace-nowrap" title="{{ $order->created_at->format('d/m/Y H:i') }}">
                                        {{ $order->created_at->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top">
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs border border-indigo-100 mt-0.5">
                                            {{ substr($order->customer->name ?? 'K', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800">{{ $order->customer->name ?? 'Khách lẻ' }}</div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-0.5 font-mono">
                                                <i data-lucide="phone" class="w-3 h-3 text-gray-400"></i> 
                                                {{ $order->customer->phone ?? '---' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top">
                                    @if($order->user)
                                        <div class="text-sm text-gray-700 font-medium">{{ $order->user->name }}</div>
                                        @if($order->user->role === 'admin')
                                            <span class="text-[9px] font-bold bg-red-50 text-red-600 px-1.5 py-0.5 rounded border border-red-100 inline-block mt-1">ADMIN</span>
                                        @else
                                            <span class="text-[9px] font-bold bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded border border-blue-100 inline-block mt-1">STAFF</span>
                                        @endif
                                    @else
                                        <div class="flex items-center gap-1 text-gray-400 text-xs italic mt-1">
                                            <i data-lucide="globe" class="w-3 h-3"></i> Hệ thống
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right align-top">
                                    <div class="font-bold text-blue-600 text-base">{{ number_format($order->total_amount, 0, ',', '.') }} đ</div>
                                    <div class="text-[10px] text-gray-400 mt-1">{{ count($order->items) }} sản phẩm</div>
                                </td>

                                <td class="px-6 py-4 text-center align-top">
                                    @php
                                        $badges = [
                                            'new'        => ['bg'=>'bg-blue-50', 'text'=>'text-blue-700', 'border'=>'border-blue-100', 'label'=>'Mới tạo', 'icon'=>'file-plus'],
                                            'processing' => ['bg'=>'bg-yellow-50', 'text'=>'text-yellow-700', 'border'=>'border-yellow-100', 'label'=>'Đang xử lý', 'icon'=>'loader'],
                                            'done'       => ['bg'=>'bg-emerald-50', 'text'=>'text-emerald-700', 'border'=>'border-emerald-100', 'label'=>'Hoàn thành', 'icon'=>'check'],
                                            'cancel'     => ['bg'=>'bg-red-50', 'text'=>'text-red-700', 'border'=>'border-red-100', 'label'=>'Đã hủy', 'icon'=>'x'],
                                        ];
                                        $b = $badges[$order->status] ?? $badges['new'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $b['bg'] }} {{ $b['text'] }} border {{ $b['border'] }}">
                                        {{ $b['label'] }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right align-top">
                                    <div class="flex justify-end gap-1">
                                        <button onclick="openOrderDetailModal({{ $order->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all border border-transparent hover:border-blue-100" title="Xem chi tiết">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </button>

                                        @if($order->status != 'done' && $order->status != 'cancel')
                                            <button onclick="openEditOrder({{ $order->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 transition-all" title="Sửa đơn hàng">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </button>
                                        @endif

                                        @if($order->status == 'new')
                                            <button onclick="approveOrder({{ $order->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg text-emerald-600 bg-emerald-50 hover:bg-emerald-100 transition-all" title="Duyệt đơn">
                                                <i data-lucide="check" class="w-4 h-4"></i>
                                            </button>
                                            @if(Auth::user()->role === 'admin')
                                            <button onclick="cancelOrder({{ $order->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg text-red-600 bg-red-50 hover:bg-red-100 transition-all" title="Hủy đơn">
                                                <i data-lucide="x" class="w-4 h-4"></i>
                                            </button>
                                            @endif
                                        @elseif($order->status == 'processing')
                                            <button onclick="exportOrder({{ $order->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg text-orange-600 bg-orange-50 hover:bg-orange-100 transition-all" title="Xuất kho">
                                                <i data-lucide="truck" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-300">
                                        <div class="bg-gray-50 p-4 rounded-full mb-3">
                                            <i data-lucide="inbox" class="w-8 h-8 text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Không tìm thấy đơn hàng nào</p>
                                        <p class="text-xs mt-1">Thử thay đổi bộ lọc hoặc tìm kiếm khác</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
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
            if(!confirm('Duyệt đơn hàng này?')) return;
            callApi(id, 'approve');
        }

        function exportOrder(id) {
            if(!confirm('Xác nhận xuất kho đơn hàng này?')) return;
            callApi(id, 'export');
        }

        function cancelOrder(id) {
            if(!confirm('Chắc chắn muốn HỦY đơn hàng này?')) return;
            callApi(id, 'cancel');
        }

        function callApi(id, action) {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`${appUrl}/admin/orders/${id}/${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
            }).then(r => r.json()).then(d => {
                if(d.success) { alert(d.message); location.reload(); }
                else alert('Lỗi: ' + d.message);
            }).catch(() => alert('Lỗi kết nối!'));
        }
    </script>
</body>
</html>