<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AquaStoreFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * FT-01: Trang chủ tải thành công (HTTP 200) khi đã có schema bảng sanpham
     */
    public function test_ft01_trang_chu_tra_ve_200(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * FT-02: Middleware ghi nhận lượt truy cập lưu bản ghi vào bảng luottruycap
     */
    public function test_ft02_ghi_nhan_luot_truy_cap_khi_truy_cap_trang(): void
    {
        if (!Schema::hasTable('luottruycap')) {
            $this->markTestSkipped('Bảng luottruycap chưa tồn tại trong migration môi trường test.');
        }

        $this->get('/');

        $this->assertGreaterThan(0, DB::table('luottruycap')->count());
    }

    /**
     * FT-03: Kiểm tra danh sách sản phẩm / tìm kiếm sản phẩm hoạt động
     */
    public function test_ft03_trang_san_pham_hoat_dong(): void
    {
        $response = $this->get('/san-pham');

        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * FT-04: Trang giỏ hàng truy cập được
     */
    public function test_ft04_trang_gio_hang_hoat_dong(): void
    {
        $response = $this->get('/gio-hang');

        $this->assertContains($response->status(), [200, 302]);
    }

    /**
     * FT-05: Người dùng chưa đăng nhập bị chặn hoặc chuyển hướng khi vào khu vực quản trị
     */
    public function test_ft05_khach_chua_dang_nhap_khong_vao_duoc_quan_tri(): void
    {
        $response = $this->get('/quan-ly/don-hang');

        $this->assertContains($response->status(), [302, 401, 403, 404]);
    }

    /**
     * FT-06: Kiểm tra route thống kê truy cập / quản lý bảo vệ phân quyền
     */
    public function test_ft06_route_thong_ke_truy_cap_khong_lo_du_lieu_khi_chua_dang_nhap(): void
    {
        $response = $this->get('/quan-ly/truy-cap');

        $this->assertContains($response->status(), [302, 401, 403, 404]);
    }

    /**
     * FT-07: Kiểm tra endpoint đặt hàng / giỏ hàng từ chối request thiếu dữ liệu hợp lệ
     */
    public function test_ft07_dat_hang_khong_hop_le_khong_tra_loi_500(): void
    {
        $response = $this->post('/dat-hang', []);

        $this->assertNotEquals(500, $response->status());
    }

    /**
     * FT-08: Kiểm tra route nhập kho / tồn kho không trả lỗi 500 khi truy cập chưa xác thực
     */
    public function test_ft08_route_kho_va_ton_kho_duoc_bao_ve(): void
    {
        $response = $this->get('/quan-ly/phieu-nhap');

        $this->assertContains($response->status(), [302, 401, 403, 404]);
    }
}