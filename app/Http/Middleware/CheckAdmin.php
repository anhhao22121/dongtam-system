<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Nếu đã đăng nhập VÀ có quyền là 'admin' thì cho qua
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Nếu không phải admin -> Báo lỗi 403 (Cấm truy cập) hoặc chuyển hướng
        abort(403, 'BẠN KHÔNG CÓ QUYỀN TRUY CẬP TRANG NÀY!');
    }
}
