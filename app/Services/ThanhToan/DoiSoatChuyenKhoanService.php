<?php

namespace App\Services\ThanhToan;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DoiSoatChuyenKhoanService
{
    /**
     * Đối chiếu tiền đã được xác nhận trong bảng thanhtoan.
     *
     * Không tự xác nhận giao dịch ngân hàng.
     * Phải gọi trong transaction đang khóa đơn hàng.
     */
    public function doiSoat(
        int $donHangId,
        int $tongTienPhaiThu
    ): array {
        if (DB::transactionLevel() < 1) {
            $this->baoLoi(
                'Đối soát phải thực hiện trong transaction.'
            );
        }

        if ($donHangId <= 0 || $tongTienPhaiThu < 0) {
            $this->baoLoi(
                'Thông tin đối soát không hợp lệ.'
            );
        }

        $giaoDich = DB::table('thanhtoan')
            ->where('don_hang_id', $donHangId)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $tongThu = 0;
        $tongHoan = 0;

        foreach ($giaoDich as $dong) {
            if ($dong->trang_thai !== 'thanh_cong') {
                continue;
            }

            if ($dong->phuong_thuc !== 'chuyen_khoan') {
                $this->baoLoi(
                    'Đơn chuyển khoản có giao dịch '
                    . 'thành công bằng phương thức khác.'
                );
            }

            $soTien = $this->soTienNguyen(
                $dong->so_tien
            );

            if ($dong->loai_giao_dich === 'thanh_toan') {
                $tongThu += $soTien;
            } elseif ($dong->loai_giao_dich === 'hoan_tien') {
                $tongHoan += $soTien;
            } else {
                $this->baoLoi(
                    'Loại giao dịch thanh toán không hợp lệ.'
                );
            }
        }

        $thucNhan = $tongThu - $tongHoan;
        $chenhLech = $thucNhan - $tongTienPhaiThu;

        return [
            'tong_da_thu' => $tongThu,
            'tong_da_hoan' => $tongHoan,
            'thuc_nhan' => $thucNhan,
            'tong_phai_thu' => $tongTienPhaiThu,
            'chenh_lech' => $chenhLech,
            'du_tien' => max(0, $chenhLech),
            'thieu_tien' => max(0, -$chenhLech),
            'da_doi_soat' => $chenhLech === 0,
        ];
    }

    private function soTienNguyen(mixed $giaTri): int
    {
        if (
            !is_numeric($giaTri) ||
            !is_finite((float) $giaTri) ||
            (float) $giaTri < 0 ||
            (float) $giaTri > PHP_INT_MAX ||
            floor((float) $giaTri) != (float) $giaTri
        ) {
            $this->baoLoi(
                'Số tiền giao dịch không hợp lệ.'
            );
        }

        return (int) $giaTri;
    }

    private function baoLoi(string $thongBao): never
    {
        throw ValidationException::withMessages([
            'doi_soat' => $thongBao,
        ]);
    }
}
