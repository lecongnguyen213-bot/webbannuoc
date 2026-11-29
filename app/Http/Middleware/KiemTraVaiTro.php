<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KiemTraVaiTro
{
    /**
     * Kiểm tra vai trò được phép truy cập.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$cacVaiTro
    ): Response {
        // Chưa đăng nhập thì chuyển đến trang đăng nhập.
        if (!auth()->check()) {
            return redirect()->route('dang-nhap');
        }

        $nguoiDung = auth()->user();

        // Kiểm tra người dùng có một trong các vai trò được phép.
        foreach ($cacVaiTro as $maVaiTro) {
            if ($nguoiDung->coVaiTro($maVaiTro)) {
                return $next($request);
            }
        }

        // Đã đăng nhập nhưng không có quyền truy cập.
        abort(403, 'Bạn không có quyền truy cập trang này.');
    }
}
