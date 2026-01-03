<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản lý Khách Hàng - DongTam System</title>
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
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="package" class="w-5 h-5"></i> Sản phẩm
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
                <i data-lucide="users" class="w-5 h-5"></i> Khách hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#f8fafc]">
        
        <header class="h-16 bg-white border-b border-gray-200 flex justify-between items-center px-6 sticky top-0 z-10">
            <div class="flex items-center gap-2 text-gray-500">
                <span class="font-semibold text-gray-800">Khách hàng</span>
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
            
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Quản lý Khách Hàng</h1>
                <p class="text-gray-500 text-sm mt-1">Danh sách và lịch sử mua hàng</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col h-[calc(100%-100px)]">
                
                <div class="flex border-b border-gray-100 overflow-x-auto custom-scroll divide-x divide-gray-100 bg-white">
                    
                    <div class="px-6 py-4 min-w-[200px] flex items-center gap-4">
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-full">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Tổng khách</p>
                            <p class="text-xl font-bold text-gray-800">{{ $oldCustomersCount + $currNew }}</p>
                        </div>
                    </div>

                    <div class="px-6 py-4 min-w-[200px] flex items-center gap-4">
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-full">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Mới kỳ này</p>
                            <div class="flex items-center gap-2">
                                <p class="text-xl font-bold text-gray-800">+{{ $currNew }}</p>
                                @if($dateFilter != 'all' && $newCusGrowth != 0)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-bold {{ $newCusGrowth > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $newCusGrowth > 0 ? '+' : '' }}{{ number_format($newCusGrowth, 0) }}%
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    <div class="px-6 py-4 min-w-[250px] flex items-center gap-4">
                        <div class="p-2.5 bg-yellow-50 text-yellow-600 rounded-full">
                            <i data-lucide="crown" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Top Chi Tiêu</p>
                            @if($currTop && $currTop->customer)
                                <p class="text-sm font-bold text-gray-800 truncate w-32" title="{{ $currTop->customer->name }}">{{ $currTop->customer->name }}</p>
                                <p class="text-xs text-yellow-600 font-bold">{{ number_format($currTop->total_spent, 0, ',', '.') }} đ</p>
                            @else
                                <p class="text-sm text-gray-400 italic">Chưa có dữ liệu</p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <div class="p-3 bg-gray-50/50 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div class="hidden sm:block text-xs text-gray-400 font-medium pl-2">
                        Danh sách chi tiết
                    </div>

                    <form action="{{ route('customers.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                        <div class="relative min-w-[160px]">
                            <select name="date_filter" onchange="this.form.submit()" class="w-full appearance-none pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer hover:border-blue-300 transition-all">
                                <option value="this_month" {{ $dateFilter == 'this_month' ? 'selected' : '' }}>📂 Tháng này</option>
                                <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>📅 Hôm nay</option>
                                <option value="this_year" {{ $dateFilter == 'this_year' ? 'selected' : '' }}>📊 Năm nay</option>
                                <option value="all" {{ $dateFilter == 'all' ? 'selected' : '' }}>♾️ Tất cả</option>
                            </select>
                            <i data-lucide="calendar" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5 pointer-events-none"></i>
                            <i data-lucide="chevron-down" class="w-3 h-3 text-gray-400 absolute right-2.5 top-3 pointer-events-none"></i>
                        </div>

                        <div class="relative w-full sm:w-64">
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="🔍 Tìm tên, SĐT..." 
                                   class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all shadow-sm">
                            
                            @if(request('keyword'))
                                <a href="{{ route('customers.index', ['date_filter' => $dateFilter]) }}" class="absolute right-2 top-2 text-gray-400 hover:text-red-500 p-0.5 rounded-full hover:bg-red-50">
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
                                <th class="pl-6 py-3 border-b border-gray-100">Khách Hàng</th> <th class="px-6 py-3 border-b border-gray-100">Liên hệ</th> @if(Auth::user()->role === 'admin')
                                    <th class="px-6 py-3 border-b border-gray-100 text-right">Tổng chi tiêu</th>
                                @endif
                                <th class="px-6 py-3 border-b border-gray-100 text-right">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($customers as $cus)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                
                                <td class="pl-6 py-4 align-top">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 text-gray-600 flex items-center justify-center font-bold text-sm border border-gray-200">
                                            {{ substr($cus->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800 text-sm">{{ $cus->name }}</div>
                                            <div class="text-[10px] font-mono text-gray-400 mt-0.5 bg-gray-50 px-1.5 rounded inline-block">ID: #{{ $cus->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex items-center gap-2 text-sm font-medium text-blue-600">
                                            <i data-lucide="phone" class="w-3.5 h-3.5"></i> {{ $cus->phone }}
                                        </div>
                                        @if($cus->address)
                                        <div class="flex items-start gap-2 text-xs text-gray-500 max-w-xs">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 mt-0.5 text-gray-400"></i>
                                            <span class="line-clamp-1" title="{{ $cus->address }}">{{ $cus->address }}</span>
                                        </div>
                                        @else
                                        <div class="text-xs text-gray-300 italic pl-5">Chưa có địa chỉ</div>
                                        @endif
                                    </div>
                                </td>

                                @if(Auth::user()->role === 'admin')
                                <td class="px-6 py-4 text-right align-top">
                                    <span class="font-bold text-gray-800 text-base">{{ number_format($cus->orders_sum_total_amount ?? 0, 0, ',', '.') }} đ</span>
                                </td>
                                @endif

                                <td class="px-6 py-4 text-right align-top">
                                    <div class="flex justify-end items-center gap-2 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button onclick="openEditCustomer({{ $cus->id }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Sửa thông tin">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </button>
                                        
                                        @if(Auth::user()->role === 'admin')
                                            <button onclick="deleteCustomer({{ $cus->id }})" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Xóa hồ sơ">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role === 'admin' ? 4 : 3 }}" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-300">
                                        <div class="bg-gray-50 p-4 rounded-full mb-3">
                                            <i data-lucide="users" class="w-8 h-8 text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Không tìm thấy khách hàng nào</p>
                                        <p class="text-xs mt-1">Thử tìm kiếm với từ khóa khác</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($customers->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                    {{ $customers->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    @include('admin.customers.edit_modal')

    <script>
        lucide.createIcons();
        const appUrl = "{{ url('/') }}";

        function deleteCustomer(id) {
            if(!confirm('Bạn có chắc chắn muốn xóa khách hàng này? Mọi lịch sử đơn hàng cũng có thể bị ảnh hưởng!')) return;
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`${appUrl}/admin/customers/${id}`, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }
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