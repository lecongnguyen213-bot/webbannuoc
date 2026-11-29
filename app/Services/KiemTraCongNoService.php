<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KiemTraCongNoService
{
    public function coCongNoDangMo(int $khachHangId): bool
    {
        return DB::table('congno')
            ->where('khach_hang_id', $khachHangId)
            ->whereIn('trang_thai', [
                'cho_duyet',
                'dang_no',
            ])
            ->exists();
    }

    public function kiemTraDuocMuaHang(int $khachHangId): void
    {
        if ($this->coCongNoDangMo($khachHangId)) {
            throw ValidationException::withMessages([
                'cong_no' =>
                    'Khách hàng đang có công nợ chưa tất toán. '
                    . 'Vui lòng thanh toán hết công nợ trước '
                    . 'khi đặt đơn mới.',
            ]);
        }
    }

    /**
     * Tinh tong so tien con no cua khach hang.
     */
    public function tinhTongCongNo(int $khachHangId): int
    {
        $cacKhoanNo = DB::table('congno')
            ->where('khach_hang_id', $khachHangId)
            ->whereIn('trang_thai', [
                'cho_duyet',
                'dang_no',
            ])
            ->orderBy('id')
            ->get([
                'don_hang_id',
                'tong_phai_thu',
            ]);

        $tongNo = 0;

        foreach ($cacKhoanNo as $khoanNo) {
            $daThanhToan = DB::table('thanhtoan')
                ->where('don_hang_id', $khoanNo->don_hang_id)
                ->where('loai_giao_dich', 'thanh_toan')
                ->where('trang_thai', 'thanh_cong')
                ->sum('so_tien');

            $daHoanTien = DB::table('thanhtoan')
                ->where('don_hang_id', $khoanNo->don_hang_id)
                ->where('loai_giao_dich', 'hoan_tien')
                ->where('trang_thai', 'thanh_cong')
                ->sum('so_tien');

            $soTienConNo = max(
                0,
                (int) round(
                    (float) $khoanNo->tong_phai_thu
                    - (float) $daThanhToan
                    + (float) $daHoanTien
                )
            );

            $tongNo += $soTienConNo;
        }

        return $tongNo;
    }

    /**
     * Tinh tong tien can thanh toan qua SePay.
     */
    public function tinhTongThanhToan(
        int $khachHangId,
        int $tienDonMoi
    ): array {
        if ($tienDonMoi < 0) {
            throw ValidationException::withMessages([
                'tong_tien' =>
                    'Tổng tiền đơn hàng không hợp lệ.',
            ]);
        }

        $tongNoCu = $this->tinhTongCongNo($khachHangId);

        return [
            'tong_no_cu' => $tongNoCu,
            'tien_don_moi' => $tienDonMoi,
            'tong_thanh_toan' => $tongNoCu + $tienDonMoi,
            'bat_buoc_sepay' => $tongNoCu > 0,
        ];
    }
}
