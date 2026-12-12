<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TinhToanNghiepVuTest extends TestCase
{
    public function test_tinh_ton_kha_dung_dung(): void
    {
        // Arrange
        $soLuongTon = 50;
        $soLuongGiu = 12;

        // Act
        $tonKhaDung = max(0, $soLuongTon - $soLuongGiu);

        // Assert
        $this->assertSame(38, $tonKhaDung);
    }

    public function test_tinh_tien_coc_vo_binh_khi_tra_thieu_va_tra_du(): void
    {
        $phiCocMoiVo = 50000;

        // Trường hợp đổi 10 bình, trả đủ 10 vỏ -> cọc thêm = 0
        $cocTraDu = max(0, 10 - 10) * $phiCocMoiVo;
        $this->assertSame(0, $cocTraDu);

        // Trường hợp đổi 10 bình, chỉ trả 7 vỏ -> thiếu 3 vỏ -> cọc thêm = 150.000
        $cocTraThieu = max(0, 10 - 7) * $phiCocMoiVo;
        $this->assertSame(150000, $cocTraThieu);
    }

    public function test_tinh_du_no_sau_thanh_toan_mot_phan(): void
    {
        $tongNo = 450000;
        $daTra = 200000;

        $conNo = max(0, $tongNo - $daTra);

        $this->assertSame(250000, $conNo);
    }
}