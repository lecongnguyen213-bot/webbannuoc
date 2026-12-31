<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\LuuDonPosRequest;
use App\Services\PosDonHangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosDonHangController extends Controller
{
    public function __construct(
        private readonly PosDonHangService $posService
    ) {
    }

    // Tao don ban hang POS.

    public function luuDon(
        LuuDonPosRequest $request
    ): JsonResponse {

        $donHang = $this->posService->luuDon(
            $request->validated(),
            (int) Auth::id()
        );

        $choDuyet = $donHang->trang_thai
            === 'cho_xac_nhan';

        $thongBao = match ($donHang->trang_thai) {

            'cho_xac_nhan' =>
                'Đã tạo đơn POS, đang chờ duyệt công nợ.',

            'da_xac_nhan' =>
                'Đơn đã được duyệt, đang chờ bàn giao hàng.',

            'da_giao' =>
                $donHang->trang_thai_thanh_toan
                    === 'da_thanh_toan'
                    ? 'Đã hoàn tất bán hàng và thanh toán.'
                    : 'Đã hoàn tất bán hàng và ghi nhận công nợ.',

            'da_huy' =>
                'Đơn hàng này đã bị hủy.',

            default =>
                'Đã lưu đơn bán hàng POS.',
        };

        return response()->json([

            'thanh_cong' => true,

            'thong_bao' => $thongBao,

            'du_lieu' => [

                'don_hang_id' => $donHang->id,

                'ma_don_hang' =>
                    $donHang->ma_don_hang,

                'tong_tien' =>
                    $donHang->tong_tien,

                'trang_thai' =>
                    $donHang->trang_thai,

                'trang_thai_thanh_toan' =>
                    $donHang->trang_thai_thanh_toan,

                'can_duyet_cong_no' => $choDuyet,
            ],

        ], 201);
    }

    // Quan tri vien duyet cong no.

    public function duyetCongNo(
        int $donHangId
    ): JsonResponse {

        $donHang = $this->posService->duyetCongNo(
            $donHangId,
            (int) Auth::id()
        );

        return response()->json([

            'thanh_cong' => true,

            'thong_bao' =>
                'Đã duyệt công nợ và giữ hàng trong kho.',

            'du_lieu' => [

                'don_hang_id' => $donHang->id,

                'ma_don_hang' =>
                    $donHang->ma_don_hang,

                'trang_thai' =>
                    $donHang->trang_thai,
            ],
        ]);
    }

    // Quan tri vien tu choi cong no.

    public function tuChoiCongNo(
        Request $request,
        int $donHangId
    ): JsonResponse {

        $duLieu = $request->validate([

            'ly_do' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $donHang = $this->posService->tuChoiCongNo(
            $donHangId,
            (int) Auth::id(),
            $duLieu['ly_do']
        );

        return response()->json([

            'thanh_cong' => true,

            'thong_bao' =>
                'Đã từ chối yêu cầu công nợ.',

            'du_lieu' => [

                'don_hang_id' => $donHang->id,

                'ma_don_hang' =>
                    $donHang->ma_don_hang,

                'trang_thai' =>
                    $donHang->trang_thai,
            ],
        ]);
    }

    // Ban giao hang tai quay.

    public function banGiaoHang(
        Request $request,
        int $donHangId
    ): JsonResponse|RedirectResponse {

        $donHang = $this->posService->banGiaoHang(
            $donHangId,
            (int) Auth::id()
        );

        $thongBao =
            'Đã bàn giao hàng và cập nhật tồn kho.';

        // Ho tro ca form Blade va AJAX.

        if (!$request->expectsJson()) {

            return redirect()
                ->route(
                    'quan-ly.don-hang.show',
                    $donHang->id
                )
                ->with('success', $thongBao);
        }

        return response()->json([

            'thanh_cong' => true,

            'thong_bao' => $thongBao,

            'du_lieu' => [

                'don_hang_id' => $donHang->id,

                'ma_don_hang' =>
                    $donHang->ma_don_hang,

                'trang_thai' =>
                    $donHang->trang_thai,
            ],
        ]);
    }
}