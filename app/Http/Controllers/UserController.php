<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // 1. Danh sách (Logic phân quyền hiển thị)
    public function index()
    {
        // Nếu là Admin: Lấy danh sách tất cả mọi người
        if (auth()->user()->role === 'admin') {
            $users = User::orderBy('created_at', 'desc')->paginate(10);
        } 
        // Nếu là Nhân viên: Chỉ lấy duy nhất bản thân mình
        else {
            $users = User::where('id', auth()->id())->paginate(10);
        }

        return view('admin.users.index', compact('users'));
    }

    // 2. Lưu nhân viên mới (Create)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,staff',
            'phone' => 'nullable|string|max:20',
        ], [
            'email.unique' => 'Email này đã được sử dụng!',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự!',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        return back()->with('success', 'Đã tạo tài khoản thành công!');
    }

    // 3. Cập nhật thông tin (Update)
    public function update(Request $request, $id)
    {
        // BẢO MẬT: Nếu không phải Admin VÀ đang cố sửa ID của người khác -> Chặn ngay
        if (auth()->user()->role !== 'admin' && auth()->id() != $id) {
            abort(403, 'Bạn không được phép sửa thông tin người khác!');
        }

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            // Chỉ Admin mới được quyền tích 'is_active', nhân viên ko được tự khóa mình
            'is_active' => auth()->user()->role === 'admin' ? $request->has('is_active') : $user->is_active,
        ];

        // Chỉ Admin mới được quyền đổi Role. Nhân viên sửa thì giữ nguyên Role cũ.
        if (auth()->user()->role === 'admin') {
            $data['role'] = $request->role;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // 4. Xóa tài khoản (Delete)
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
             return back()->with('error', 'Không thể xóa Admin cuối cùng!');
        }

        $user->delete();
        return back()->with('success', 'Đã xóa tài khoản!');
    }
}