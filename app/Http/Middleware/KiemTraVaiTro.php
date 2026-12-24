<?php

namespace App\Http\Middleware;

use App\Services\QuyTacDuyetService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class KiemTraVaiTro
{
    /**
     * Kiem tra quyen truy cap.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$cacVaiTro
    ): Response {

        // Kiem tra dang nhap.
        if (!auth()->check()) {
            return redirect()->route('dang-nhap');
        }

        $nguoiDung = auth()->user();

        $duocPhep = false;

        // Kiem tra vai tro duoc phep.
        foreach ($cacVaiTro as $maVaiTro) {
            if ($nguoiDung->coVaiTro($maVaiTro)) {
                $duocPhep = true;
                break;
            }
        }

        if (!$duocPhep) {
            abort(
                403,
                'Bạn không có quyền truy cập trang này.'
            );
        }

        // Admin duoc thuc hien cac nghiep vu
        // trong pham vi vai tro da cho phep.
        if ($nguoiDung->coVaiTro('admin')) {
            return $next($request);
        }

        // Hai nghiep vu can kiem tra nguong don hang.
        $laNghiepVuCanDuyet = $request->routeIs(
            'quan-ly.don-hang.xac-nhan',
            'quan-ly.don-hang.phan-cong-giao'
        );

        if ($laNghiepVuCanDuyet) {

            $donHangId = $request->route('id');

            $donHang = DB::table('donhang')
                ->where('id', $donHangId)
                ->first([
                    'id',
                    'ma_don_hang',
                    'tong_tien',
                ]);

            abort_if(!$donHang, 404);

            // Khong thay doi quy trinh duyet POS.
            $laDonPos = str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            );

            // Don online lon chi admin duoc xac nhan
            // va phan cong nhan vien giao hang.
            if (
                !$laDonPos
                && !app(QuyTacDuyetService::class)
                    ->donHangTuDuyet(
                        (float) $donHang->tong_tien
                    )
            ) {
                return redirect()
                    ->route(
                        'quan-ly.don-hang.show',
                        $donHangId
                    )
                    ->with(
                        'error',
                        'Đơn hàng từ 500.000đ trở lên cần quản trị viên trực tiếp xác nhận và phân công giao hàng.'
                    );
            }
        }

        return $next($request);
    }
}