<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuanLy\LuuDonPosRequest;
use App\Services\PosDonHangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Throwable;

class PosDonHangController extends Controller
{
    public function __construct(
        private readonly PosDonHangService $posService
    ) {
    }

    /**
     * Tạo đơn bán hàng POS.
     */
    public function luuDon(
        LuuDonPosRequest $request
    ): JsonResponse {
        $donHang = $this->posService->luuDon(
            $request->validated(),
            (int) Auth::id()
        );

        $choDuyet = $donHang->trang_thai === 'cho_xac_nhan';

        return response()->json([
            'thanh_cong' => true,
            'thong_bao' => $choDuyet
                ? 'Đã tạo đơn, đang chờ duyệt công nợ.'
                : 'Đã hoàn tất đơn bán hàng.',
            'du_lieu' => [
                'don_hang_id' => $donHang->id,
                'ma_don_hang' => $donHang->ma_don_hang,
                'tong_tien' => $donHang->tong_tien,
                'trang_thai' => $donHang->trang_thai,
                'trang_thai_thanh_toan' =>
                    $donHang->trang_thai_thanh_toan,
                'can_duyet_cong_no' => $choDuyet,
            ],
        ], 201);
    }

    /**
     * Quản lý duyệt công nợ.
     */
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
                'ma_don_hang' => $donHang->ma_don_hang,
                'trang_thai' => $donHang->trang_thai,
            ],
        ]);
    }

    /**
     * Quản lý từ chối công nợ.
     */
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
            'thong_bao' => 'Đã từ chối yêu cầu công nợ.',
            'du_lieu' => [
                'don_hang_id' => $donHang->id,
                'ma_don_hang' => $donHang->ma_don_hang,
                'trang_thai' => $donHang->trang_thai,
            ],
        ]);
    }

    /**
     * Nhân viên bàn giao hàng sau khi công nợ được duyệt.
     */
    public function banGiaoHang(
        int $donHangId
    ): JsonResponse {
        $donHang = $this->posService->banGiaoHang(
            $donHangId,
            (int) Auth::id()
        );

        return response()->json([
            'thanh_cong' => true,
            'thong_bao' =>
                'Đã bàn giao hàng và cập nhật tồn kho.',
            'du_lieu' => [
                'don_hang_id' => $donHang->id,
                'ma_don_hang' => $donHang->ma_don_hang,
                'trang_thai' => $donHang->trang_thai,
            ],
        ]);
    }
}
