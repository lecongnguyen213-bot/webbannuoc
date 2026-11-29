<?php

namespace App\Services;

use InvalidArgumentException;

class VietQrService
{
    public function taoUrl(string $maDonHang, int $soTien): string
    {
        $nganHang = 'MB';

        $soTaiKhoan = trim(
            (string) config('services.vietqr.account_number', '')
        );

        $tenChuTaiKhoan = trim(
            (string) config('services.vietqr.account_name', '')
        );

        if (!preg_match('/^[0-9]{6,20}$/', $soTaiKhoan)) {
            throw new InvalidArgumentException(
                'Chưa cấu hình số tài khoản MB Bank hợp lệ.'
            );
        }

        if ($soTien <= 0) {
            throw new InvalidArgumentException(
                'Số tiền chuyển khoản phải lớn hơn 0.'
            );
        }

        if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $maDonHang)) {
            throw new InvalidArgumentException(
                'Mã đơn hàng không hợp lệ.'
            );
        }

        $noiDung = $maDonHang;

        $thamSo = http_build_query([
            'amount' => $soTien,
            'addInfo' => $noiDung,
            'accountName' => $tenChuTaiKhoan,
        ], '', '&', PHP_QUERY_RFC3986);

        return 'https://img.vietqr.io/image/'
            . $nganHang . '-'
            . $soTaiKhoan
            . '-compact2.png?'
            . $thamSo;
    }
}