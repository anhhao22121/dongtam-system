<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển - DongTam Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }</style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-gray-800">Laravel</span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 bg-blue-50 text-blue-600 font-medium rounded-lg">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Bảng Điều Khiển
            </a>
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50 transition-all">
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
        <div class="p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Tổng quan hôm nay</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Doanh thu</p>
                            <h3 class="text-xl font-bold text-gray-800 mt-1">{{ number_format($revenueToday, 0, ',', '.') }} đ</h3>
                        </div>
                        <div class="p-1.5 bg-blue-50 rounded text-blue-600"><i data-lucide="dollar-sign" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-2 text-xs {{ $revenueGrowth >= 0 ? 'text-green-500' : 'text-red-500' }} font-bold flex items-center">
                        <i data-lucide="{{ $revenueGrowth >= 0 ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 mr-1"></i> {{ abs($revenueGrowth) }}% <span class="text-gray-400 font-normal ml-1">vs hôm qua</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Đơn phát sinh</p>
                            <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $ordersToday }}</h3>
                        </div>
                        <div class="p-1.5 bg-purple-50 rounded text-purple-600"><i data-lucide="shopping-bag" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-2 text-xs {{ $ordersGrowth >= 0 ? 'text-green-500' : 'text-red-500' }} font-bold flex items-center">
                        <i data-lucide="{{ $ordersGrowth >= 0 ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 mr-1"></i> {{ abs($ordersGrowth) }}% <span class="text-gray-400 font-normal ml-1">vs hôm qua</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Khách mới</p>
                            <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $customersToday }}</h3>
                        </div>
                        <div class="p-1.5 bg-orange-50 rounded text-orange-600"><i data-lucide="user-plus" class="w-5 h-5"></i></div>
                    </div>
                    <div class="mt-2 text-xs {{ $customersGrowth >= 0 ? 'text-green-500' : 'text-red-500' }} font-bold flex items-center">
                        <i data-lucide="{{ $customersGrowth >= 0 ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 mr-1"></i> {{ abs($customersGrowth) }}% <span class="text-gray-400 font-normal ml-1">vs hôm qua</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">Khách cũ quay lại</p>
                            <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $returningCustomersToday }}</h3>
                        </div>
                        <div class="p-1.5 bg-pink-50 rounded text-pink-600"><i data-lucide="repeat" class="w-5 h-5"></i></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-400">Mua hàng hôm nay</p>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-16 h-16 bg-yellow-100 rounded-bl-full -mr-2 -mt-2 opacity-50"></div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Top 1 Hôm nay 🔥</p>
                    @if($bestSellingProduct)
                        <h3 class="text-lg font-bold text-gray-800 mt-1 truncate" title="{{ $bestSellingProduct->name }}">{{ $bestSellingProduct->name }}</h3>
                        <p class="text-xs text-yellow-600 font-bold mt-1">Đã bán: {{ $bestSellingProduct->total_qty }}</p>
                    @else
                        <h3 class="text-base font-bold text-gray-400 mt-1">Chưa có số liệu</h3>
                    @endif
                </div>
            </div>

            <h2 class="text-sm font-bold text-gray-800 mb-3 uppercase tracking-wide">Trạng thái đơn hàng hôm nay</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-blue-500 uppercase">Đơn Mới</p><h3 class="text-xl font-bold text-blue-800">{{ $countNewToday }}</h3></div>
                    <i data-lucide="file-plus" class="w-8 h-8 text-blue-200"></i>
                </div>
                <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-100 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-yellow-500 uppercase">Đang Xử Lý</p><h3 class="text-xl font-bold text-yellow-800">{{ $countProcessingToday }}</h3></div>
                    <i data-lucide="loader" class="w-8 h-8 text-yellow-200"></i>
                </div>
                <div class="bg-green-50 p-4 rounded-xl border border-green-100 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-green-500 uppercase">Hoàn Thành</p><h3 class="text-xl font-bold text-green-800">{{ $countDoneToday }}</h3></div>
                    <i data-lucide="check-circle" class="w-8 h-8 text-green-200"></i>
                </div>
                <div class="bg-red-50 p-4 rounded-xl border border-red-100 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-red-500 uppercase">Đơn Hủy</p><h3 class="text-xl font-bold text-red-800">{{ $countCancelToday }}</h3></div>
                    <i data-lucide="x-circle" class="w-8 h-8 text-red-200"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Doanh thu theo Tháng ({{ date('Y') }})</h3>
                    <canvas id="monthlyChart" height="120"></canvas>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Top 5 Sản phẩm bán chạy</h3>
                    <div class="relative h-64 flex justify-center"><canvas id="pieChart"></canvas></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Doanh thu theo Năm</h3>
                    <canvas id="yearlyChart" height="100"></canvas>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-base font-bold text-gray-800">Top Khách Hàng ({{ date('Y') }})</h3>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Đã hoàn thành</span>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($topCustomers as $index => $topCus)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                    {{ substr($topCus->customer->name ?? '?', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $topCus->customer->name ?? 'Khách lẻ' }}</p>
                                    <p class="text-xs text-gray-500">{{ $topCus->total_orders }} đơn hàng</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-blue-600">{{ number_format($topCus->total_spent, 0, ',', '.') }} đ</p>
                                @if($index == 0) <span class="text-[10px] text-yellow-500 font-bold">👑 Top 1</span> @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-gray-400 py-4 text-sm">Chưa có dữ liệu</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        lucide.createIcons();

        // 1. Biểu đồ Tháng
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                datasets: [{ label: 'Doanh thu', data: @json($chartDataMonth), backgroundColor: '#3b82f6', borderRadius: 4 }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        // 2. Biểu đồ Tròn
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: @json($pieLabels),
                datasets: [{ data: @json($pieData), backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'], borderWidth: 0 }]
            },
            options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
        });

        // 3. Biểu đồ Năm
        new Chart(document.getElementById('yearlyChart'), {
            type: 'bar',
            data: {
                labels: @json($chartDataYearKeys),
                datasets: [{ label: 'Doanh thu', data: @json($chartDataYearValues), backgroundColor: '#10b981', borderRadius: 4 }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    </script>
</body>
</html>