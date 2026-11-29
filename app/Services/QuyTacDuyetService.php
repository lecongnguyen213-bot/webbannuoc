<?php

namespace App\Services;

class QuyTacDuyetService
{
    private const NGUONG_DUYET = 500000;

    // Don hang duoi nguong va khong co dieu khoan dac biet duoc tu duyet.
    public function donHangTuDuyet(
        int|float $tongTien,
        bool $coDieuKhoanDacBiet = false
    ): bool {
        return $tongTien >= 0
            && $tongTien < self::NGUONG_DUYET
            && !$coDieuKhoanDacBiet;
    }

    // Cong no duoi nguong duoc tu duyet theo so tien thuc te con no.
    public function congNoTuDuyet(int|float $soTienConNo): bool
    {
        return $soTienConNo > 0
            && $soTienConNo < self::NGUONG_DUYET;
    }
}
