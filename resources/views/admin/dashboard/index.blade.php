<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tổng Quan Chiến Lược - DongTam System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .custom-scroll::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-sm text-gray-700">

    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col z-20 shadow-sm">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-gray-800 tracking-tight">DongTam<span class="text-blue-600">Admin</span></span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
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
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-gray-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                <i data-lucide="users" class="w-5 h-5"></i> Khách hàng
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#f8fafc]">
        <header class="h-16 bg-white border-b border-gray-200 flex justify-between items-center px-6 sticky top-0 z-10">
            <div class="flex items-center gap-2 text-gray-500">
                <span class="font-semibold text-gray-800">Dashboard</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span>Tổng quan kinh doanh</span>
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
                <form action="{{ route('logout') }}" method="POST"> @csrf
                    <button class="p-2 text-gray-400 hover:text-red-600 transition-colors" title="Đăng xuất"><i data-lucide="log-out" class="w-5 h-5"></i></button>
                </form>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 custom-scroll">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Xin chào, {{ Auth::user()->name }}! 👋</h1>
                    <p class="text-gray-500 text-sm mt-1">Tình hình kinh doanh <span class="font-bold text-blue-600 lowercase">{{ $label }}</span> của bạn.</p>
                </div>
                <form action="{{ route('dashboard') }}" method="GET" class="bg-white border border-gray-200 rounded-lg p-1 flex shadow-sm">
                    @php $f = request('date_filter', 'this_month'); @endphp
                    <button type="submit" name="date_filter" value="today" class="px-3 py-1.5 rounded-md text-xs font-medium transition-all {{ $f=='today' ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">Hôm nay</button>
                    <button type="submit" name="date_filter" value="this_week" class="px-3 py-1.5 rounded-md text-xs font-medium transition-all {{ $f=='this_week' ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">Tuần này</button>
                    <button type="submit" name="date_filter" value="this_month" class="px-3 py-1.5 rounded-md text-xs font-medium transition-all {{ $f=='this_month' ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">Tháng này</button>
                    <button type="submit" name="date_filter" value="this_year" class="px-3 py-1.5 rounded-md text-xs font-medium transition-all {{ $f=='this_year' ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }}">Năm nay</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Doanh thu</p><h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($revenue, 0, ',', '.') }}<span class="text-sm text-gray-400 ml-1">đ</span></h3></div>
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="wallet" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs font-medium">
                        @if($revenueGrowth >= 0) <span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-up" class="w-3 h-3"></i> {{ $revenueGrowth }}%</span>
                        @else <span class="text-red-600 bg-red-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-down" class="w-3 h-3"></i> {{ $revenueGrowth }}%</span> @endif
                        <span class="text-gray-400 ml-2">so với kỳ trước</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đơn hàng</p><h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($ordersCount) }}</h3></div>
                        <div class="p-2.5 bg-orange-50 text-orange-600 rounded-lg"><i data-lucide="shopping-bag" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs font-medium">
                        @if($ordersGrowth >= 0) <span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-up" class="w-3 h-3"></i> {{ $ordersGrowth }}%</span>
                        @else <span class="text-red-600 bg-red-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-down" class="w-3 h-3"></i> {{ $ordersGrowth }}%</span> @endif
                        <span class="text-gray-400 ml-2">so với kỳ trước</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Khách mới</p><h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($newCustomers) }}</h3></div>
                        <div class="p-2.5 bg-purple-50 text-purple-600 rounded-lg"><i data-lucide="user-plus" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs font-medium">
                        @if($customerGrowth >= 0) <span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-up" class="w-3 h-3"></i> {{ $customerGrowth }}%</span>
                        @else <span class="text-red-600 bg-red-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="trending-down" class="w-3 h-3"></i> {{ $customerGrowth }}%</span> @endif
                        <span class="text-gray-400 ml-2">so với kỳ trước</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div><p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Khách quay lại</p><h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($returningCustomers) }}</h3></div>
                        <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg"><i data-lucide="repeat" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs font-medium">
                        <span class="text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded flex items-center gap-1"><i data-lucide="pie-chart" class="w-3 h-3"></i> {{ $retentionRate }}%</span>
                        <span class="text-gray-400 ml-2">tỷ lệ mua lại</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2"><i data-lucide="bar-chart-2" class="w-5 h-5 text-blue-600"></i> Xu hướng doanh thu</h3>
                    </div>
                    <div id="revenueChart" class="w-full flex-1 min-h-[300px]"></div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col">
                    <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2"><i data-lucide="pie-chart" class="w-5 h-5 text-purple-500"></i> Tỷ trọng doanh thu</h3>
                    <p class="text-xs text-gray-400 mb-6">Đóng góp của Top 5 sản phẩm</p>
                    <div id="productDonutChart" class="flex justify-center mb-6 min-h-[220px]"></div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-t pt-4">Chi tiết Top 5</h4>
                    <div class="space-y-4 overflow-y-auto custom-scroll pr-2 flex-1 max-h-[300px]">
                        @forelse($topProducts as $idx => $prod)
                        @php $colors = ['bg-blue-500', 'bg-emerald-500', 'bg-yellow-500', 'bg-orange-500', 'bg-purple-500']; $color = $colors[$idx] ?? 'bg-gray-400'; @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-8 rounded-full {{ $color }}"></div>
                            <div class="flex-1 min-w-0"><p class="text-sm font-semibold text-gray-800 truncate" title="{{ $prod->name }}">{{ $prod->name }}</p><p class="text-xs text-gray-500">SL: <span class="font-bold">{{ $prod->total_qty }}</span></p></div>
                            <div class="text-right"><p class="text-sm font-bold text-gray-700">{{ number_format($prod->total_revenue, 0, ',', '.') }}</p></div>
                        </div>
                        @empty <div class="text-center py-10 text-gray-400">Chưa có dữ liệu.</div> @endforelse
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2"><i data-lucide="clock" class="w-5 h-5 text-gray-400"></i> Đơn hàng vừa nhận</h3>
                        <a href="{{ route('orders.index') }}" class="text-sm text-blue-600 hover:underline font-medium">Xem tất cả -></a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                                <tr>
                                    <th class="px-6 py-3">Mã đơn</th>
                                    <th class="px-6 py-3">Khách hàng</th>
                                    <th class="px-6 py-3 text-right">Tổng tiền</th>
                                    <th class="px-6 py-3 text-center">Trạng thái</th>
                                    <th class="px-6 py-3 text-right">Thời gian</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm">
                                @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-3 font-bold text-gray-800">#{{ $order->id }}</td>
                                    <td class="px-6 py-3"><div class="font-medium text-gray-700">{{ $order->customer->name ?? 'Khách lẻ' }}</div><div class="text-xs text-gray-400">{{ $order->customer->phone ?? '---' }}</div></td>
                                    <td class="px-6 py-3 text-right font-bold text-blue-600">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                                    <td class="px-6 py-3 text-center">
                                        @php
                                            $st = ['new' => ['bg'=>'bg-blue-100', 'txt'=>'text-blue-700', 'lbl'=>'Mới'], 'processing' => ['bg'=>'bg-yellow-100', 'txt'=>'text-yellow-700', 'lbl'=>'Xử lý'], 'done' => ['bg'=>'bg-green-100', 'txt'=>'text-green-700', 'lbl'=>'Xong'], 'cancel' => ['bg'=>'bg-red-100', 'txt'=>'text-red-700', 'lbl'=>'Hủy']];
                                            $s = $st[$order->status] ?? $st['new'];
                                        @endphp
                                        <span class="{{ $s['bg'] }} {{ $s['txt'] }} px-2 py-1 rounded text-xs font-bold">{{ $s['lbl'] }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-right text-gray-500 text-xs">{{ $order->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Chưa có đơn hàng nào.</td></tr> @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col h-full">
                    <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <i data-lucide="medal" class="w-5 h-5 text-orange-500"></i> Top Sale
                    </h3>
                    <div class="space-y-6 overflow-y-auto custom-scroll pr-2">
                        @forelse($topEmployees as $idx => $emp)
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white shadow-md
                                    {{ $idx == 0 ? 'bg-gradient-to-br from-yellow-400 to-orange-500' : ($idx == 1 ? 'bg-gradient-to-br from-slate-300 to-slate-400' : ($idx == 2 ? 'bg-gradient-to-br from-orange-300 to-amber-600' : 'bg-blue-100 text-blue-600')) }}">
                                    @if($idx < 3) {{ $idx + 1 }} @else {{ substr($emp->user->name ?? 'U', 0, 1) }} @endif
                                </div>
                                @if($idx == 0) <div class="absolute -top-2 -right-1 bg-yellow-100 text-yellow-700 text-[10px] px-1 rounded border border-yellow-200">TOP 1</div> @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-gray-800">{{ $emp->user->name ?? 'Nhân viên đã xóa' }}</p>
                                <p class="text-xs text-gray-500">{{ $emp->total_orders }} đơn thành công</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-emerald-600">+{{ number_format($emp->revenue, 0, ',', '.') }}</p>
                                <p class="text-[10px] text-gray-400">doanh thu</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-10 text-gray-400 flex flex-col items-center">
                            <i data-lucide="user-x" class="w-10 h-10 mb-2 opacity-50"></i> <p>Chưa có dữ liệu nhân viên</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        lucide.createIcons();

        var revenueOptions = {
            series: [{ name: 'Doanh thu', data: @json($chartValues) }],
            chart: { height: 320, type: 'area', fontFamily: 'Inter, sans-serif', toolbar: { show: false }, zoom: { enabled: false } },
            colors: ['#2563eb'], dataLabels: { enabled: false }, stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
            xaxis: { categories: @json($chartLabels), axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#9ca3af', fontSize: '11px' } } },
            yaxis: { labels: { style: { colors: '#9ca3af', fontSize: '11px' }, formatter: function (value) { return new Intl.NumberFormat('vi-VN').format(value); } } },
            grid: { borderColor: '#f3f4f6', strokeDashArray: 4, yaxis: { lines: { show: true } } },
            tooltip: { y: { formatter: function (val) { return new Intl.NumberFormat('vi-VN').format(val) + " đ" } } }
        };
        new ApexCharts(document.querySelector("#revenueChart"), revenueOptions).render();

        var productNames = @json($topProducts->pluck('name'));
        var productRevenue = @json($topProducts->pluck('total_revenue'));
        if(productRevenue.length > 0) {
            var donutOptions = {
                series: productRevenue, labels: productNames,
                chart: { type: 'donut', height: 250, fontFamily: 'Inter, sans-serif' },
                colors: ['#3b82f6', '#10b981', '#eab308', '#f97316', '#a855f7'],
                plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'Tổng Top 5', formatter: function (w) { let total = w.globals.seriesTotals.reduce((a, b) => a + b, 0); if(total >= 1000000) return (total/1000000).toFixed(1) + 'M'; if(total >= 1000) return (total/1000).toFixed(1) + 'K'; return total; } } } } } },
                dataLabels: { enabled: false }, legend: { show: false },
                tooltip: { y: { formatter: function(val) { return new Intl.NumberFormat('vi-VN').format(val) + " đ"; } } }
            };
            new ApexCharts(document.querySelector("#productDonutChart"), donutOptions).render();
        } else {
            document.querySelector("#productDonutChart").innerHTML = '<div class="text-center text-gray-400 text-sm py-10">Chưa có dữ liệu để vẽ biểu đồ</div>';
        }
    </script>
</body>
</html>