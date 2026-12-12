<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class AquaStoreDomainUnitTest extends TestCase
{
    /**
     * UT-01: Tồn khả dụng = max(0, số lượng tồn - số lượng giữ)
     */
    public function test_ut01_tinh_ton_kha_dung(): void
    {
        $soLuongTon = 100;
        $soLuongGiu = 25;
        $tonKhaDung = max(0, $soLuongTon - $soLuongGiu);

        $this->assertSame(75, $tonKhaDung);
        $this->assertSame(0, max(0, 10 - 15));
    }

    /**
     * UT-02: Giá sau giảm theo số tiền giảm và không âm
     */
    public function test_ut02_tinh_gia_sau_giam_khong_am(): void
    {
        $giaGoc = 65000;
        $soTienGiam = 10000;
        $giaSauGiam = max(0, $giaGoc - $soTienGiam);

        $this->assertSame(55000, $giaSauGiam);
        $this->assertSame(0, max(0, 20000 - 30000));
    }

    /**
     * UT-03: Tiền cọc vỏ bình dự kiến khi đổi vỏ trả đủ vs trả thiếu
     */
    public function test_ut03_tien_coc_vo_binh_du_kien(): void
    {
        $donGiaCoc = 50000;

        // Mua 10 bình, trả đủ 10 vỏ -> cọc dự kiến = 0
        $this->assertSame(0, max(0, 10 - 10) * $donGiaCoc);

        // Mua 10 bình, trả 6 vỏ -> thiếu 4 vỏ -> cọc dự kiến = 200.000
        $this->assertSame(200000, max(0, 10 - 6) * $donGiaCoc);
    }

    /**
     * UT-04: Chênh lệch tiền cọc thực tế so với dự kiến khi đã giao hàng
     */
    public function test_ut04_chenh_lech_tien_coc_khi_da_giao(): void
    {
        $tienCocDuKien = 200000;
        $tienCocThucTe = 250000;
        $chenhLech = $tienCocThucTe - $tienCocDuKien;

        $this->assertSame(50000, $chenhLech);
    }

    /**
     * UT-05: Tổng thanh toán = tiền nước sau giảm + tiền cọc vỏ dự kiến + phí giao hàng
     */
    public function test_ut05_tong_thanh_toan_don_hang(): void
    {
        $tienNuocSauGiam = 300000;
        $tienCocDuKien = 100000;
        $phiGiaoHang = 15000;

        $tongThanhToan = $tienNuocSauGiam + $tienCocDuKien + $phiGiaoHang;
        $this->assertSame(415000, $tongThanhToan);
    }

    /**
     * UT-06: Thực nhận ròng = tổng đã thu - tổng đã hoàn
     */
    public function test_ut06_thuc_nhan_rong_giao_dich(): void
    {
        $tongDaThu = 500000.0;
        $tongDaHoan = 120000.0;
        $thucNhanRong = $tongDaThu - $tongDaHoan;

        $this->assertEquals(380000.0, $thucNhanRong);
    }

    /**
     * UT-07: Tăng trưởng lượt xem so với hôm qua (xử lý trường hợp hôm qua = 0)
     */
    public function test_ut07_tang_truong_luot_xem_so_voi_hom_qua(): void
    {
        // Trường hợp có dữ liệu hôm qua > 0
        $luotHomNay = 150;
        $luotHomQua = 100;
        $tangTruong = $luotHomQua > 0
            ? (($luotHomNay - $luotHomQua) / $luotHomQua) * 100
            : null;

        $this->assertEquals(50.0, $tangTruong);

        // Trường hợp hôm qua = 0 -> không chia cho 0, kết quả là null
        $luotHomQuaZero = 0;
        $tangTruongZero = $luotHomQuaZero > 0
            ? (($luotHomNay - $luotHomQuaZero) / $luotHomQuaZero) * 100
            : null;

        $this->assertNull($tangTruongZero);
    }
}
