<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tài khoản - DongTam Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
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
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
                <i data-lucide="shield-check" class="w-5 h-5"></i> Nhân sự
            </a>
            @else
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-bold rounded-lg shadow-sm">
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
                <span class="font-semibold text-gray-800">Hệ thống</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                <span>{{ Auth::user()->role === 'admin' ? 'Nhân sự' : 'Hồ sơ' }}</span>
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
            
            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl mb-6 flex items-center gap-3 border border-emerald-200 shadow-sm animate-fade-in-down">
                    <i data-lucide="check-circle" class="w-5 h-5"></i> {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 border border-red-200 shadow-sm">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @if(Auth::user()->role === 'admin')
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Quản lý Nhân sự</h1>
                        <p class="text-gray-500 text-sm mt-1">Cấp tài khoản và phân quyền truy cập</p>
                    </div>
                    <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-100 transition-all flex items-center gap-2 active:scale-95">
                        <i data-lucide="user-plus" class="w-5 h-5"></i> <span>Thêm nhân viên</span>
                    </button>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden flex flex-col h-[calc(100%-100px)]">
                    <div class="flex-1 overflow-auto custom-scroll relative">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider sticky top-0 z-10 shadow-sm">
                                <tr>
                                    <th class="pl-6 py-3 border-b border-gray-100">Nhân viên</th>
                                    <th class="px-6 py-3 border-b border-gray-100">Liên hệ</th>
                                    <th class="px-6 py-3 border-b border-gray-100">Vai trò</th>
                                    <th class="px-6 py-3 border-b border-gray-100 text-center">Trạng thái</th>
                                    <th class="px-6 py-3 border-b border-gray-100 text-right">Ngày tạo</th>
                                    <th class="px-6 py-3 border-b border-gray-100 text-right">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($users as $user)
                                <tr class="hover:bg-blue-50/30 transition-colors group">
                                    
                                    <td class="pl-6 py-4 align-top">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full {{ $user->role == 'admin' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600' }} flex items-center justify-center font-bold text-sm border border-white shadow-sm">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-800 text-sm">{{ $user->name }}</div>
                                                <div class="text-[10px] font-mono text-gray-400 bg-gray-50 px-1.5 rounded inline-block mt-0.5">ID: #{{ $user->id }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                                <i data-lucide="mail" class="w-3.5 h-3.5 text-gray-400"></i> {{ $user->email }}
                                            </div>
                                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                                <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i> {{ $user->phone ?? '---' }}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        @if($user->role == 'admin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-100">
                                                Quản trị viên
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                                Nhân viên
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center align-top">
                                        @if($user->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Đã khóa
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right align-top text-xs text-gray-500">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-right align-top">
                                        <div class="flex justify-end items-center gap-2 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button onclick="openEditModal({{ json_encode($user) }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Sửa thông tin">
                                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                                            </button>
                                            @if(Auth::id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này? Hành động không thể hoàn tác!')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Xóa tài khoản">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="px-6 py-20 text-center text-gray-400">Chưa có nhân viên nào khác.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($users->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">{{ $users->links() }}</div>
                    @endif
                </div>

            @else

                <div class="max-w-2xl mx-auto mt-10">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden relative">
                        
                        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
                        
                        <div class="px-8 pb-8">
                            <div class="relative -mt-12 mb-6 flex justify-between items-end">
                                <div class="w-24 h-24 rounded-full border-4 border-white bg-blue-500 text-white flex items-center justify-center text-4xl font-bold shadow-md">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold border border-blue-100 mb-2">
                                    Nhân viên chính thức
                                </span>
                            </div>

                            <div class="mb-8">
                                <h1 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h1>
                                <p class="text-gray-500 flex items-center gap-2 mt-1"><i data-lucide="mail" class="w-4 h-4"></i> {{ Auth::user()->email }}</p>
                            </div>

                            <form action="{{ route('users.update', Auth::user()->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="role" value="staff"> 
                                
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Họ và Tên</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i data-lucide="user" class="w-4 h-4"></i></div>
                                                <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số điện thoại</label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i data-lucide="phone" class="w-4 h-4"></i></div>
                                                <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email đăng nhập</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i data-lucide="mail" class="w-4 h-4"></i></div>
                                            <input type="email" name="email" value="{{ Auth::user()->email }}" readonly class="w-full pl-10 pr-4 py-2.5 border border-gray-200 bg-gray-50 text-gray-500 rounded-xl cursor-not-allowed">
                                        </div>
                                        <p class="text-xs text-gray-400 mt-1 pl-1">Không thể tự thay đổi email hệ thống.</p>
                                    </div>

                                    <div class="pt-6 border-t border-gray-100">
                                        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                                            <i data-lucide="lock" class="w-4 h-4 text-gray-400"></i> Đổi mật khẩu
                                        </h3>
                                        <div class="bg-orange-50 p-3 rounded-lg border border-orange-100 mb-4 flex gap-2 items-start">
                                            <i data-lucide="info" class="w-4 h-4 text-orange-500 mt-0.5 flex-shrink-0"></i>
                                            <p class="text-xs text-orange-700 leading-snug">Chỉ nhập ô dưới đây nếu bạn muốn đổi mật khẩu mới. Nếu không, hãy để trống.</p>
                                        </div>
                                        <input type="password" name="password" placeholder="Nhập mật khẩu mới..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-end">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all flex items-center gap-2 active:scale-95">
                                        <i data-lucide="save" class="w-4 h-4"></i> Lưu thay đổi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @endif
        </div>
    </main>

    <div id="createModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform transition-all scale-100">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="user-plus" class="w-6 h-6 text-blue-600"></i> Thêm nhân viên mới
            </h3>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Họ và Tên</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email đăng nhập</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                            <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                            <input type="text" name="phone" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                        <select name="role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            <option value="staff">Nhân viên (Chỉ bán hàng)</option>
                            <option value="admin">Quản trị viên (Full quyền)</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">Hủy</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md">Tạo tài khoản</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="settings" class="w-6 h-6 text-blue-600"></i> Cập nhật thông tin
            </h3>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Họ và Tên</label>
                        <input type="text" name="name" id="e_name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email (Không thể sửa)</label>
                        <input type="email" name="email" id="e_email" readonly class="w-full px-4 py-2 border bg-gray-100 text-gray-500 rounded-lg cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới (Để trống nếu không đổi)</label>
                        <input type="password" name="password" placeholder="Nhập để đổi mật khẩu..." class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                            <input type="text" name="phone" id="e_phone" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                            <select name="role" id="e_role" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                                <option value="staff">Nhân viên</option>
                                <option value="admin">Quản trị viên</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 mt-2 bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <input type="checkbox" name="is_active" id="e_active" value="1" class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <label for="e_active" class="text-sm font-medium text-gray-700 cursor-pointer select-none">Tài khoản đang hoạt động</label>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">Hủy</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
        }

        function openEditModal(user) {
            document.getElementById('editForm').action = `{{ url('/admin/users') }}/${user.id}`;
            document.getElementById('e_name').value = user.name;
            document.getElementById('e_email').value = user.email;
            document.getElementById('e_phone').value = user.phone || '';
            document.getElementById('e_role').value = user.role;
            document.getElementById('e_active').checked = user.is_active == 1;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>