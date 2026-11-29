
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vai trò người dùng
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('vai_tro_id')
                ->references('id')->on('vaitro')
                ->nullOnDelete();
        });

        // Sản phẩm
        Schema::table('sanpham', function (Blueprint $table) {
            $table->foreign('danh_muc_id')
                ->references('id')->on('danhmuc')
                ->restrictOnDelete();
        });

        // Nhập kho
        Schema::table('phieunhap', function (Blueprint $table) {
            $table->foreign('nha_cung_cap_id')
                ->references('id')->on('nhacungcap')
                ->restrictOnDelete();

            $table->foreign('nguoi_tao_id')
                ->references('id')->on('users')
                ->restrictOnDelete();
        });

        Schema::table('chitietphieunhap', function (Blueprint $table) {
            $table->foreign('phieu_nhap_id')
                ->references('id')->on('phieunhap')
                ->cascadeOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Tồn kho
        Schema::table('tonkho', function (Blueprint $table) {
            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Đơn hàng
        Schema::table('donhang', function (Blueprint $table) {
            $table->foreign('khach_hang_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('nhan_vien_xac_nhan_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        Schema::table('chitietdonhang', function (Blueprint $table) {
            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->cascadeOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Giao hàng
        Schema::table('giaohang', function (Blueprint $table) {
            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->restrictOnDelete();

            $table->foreign('nhan_vien_giao_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('nguoi_phan_cong_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        // Hóa đơn
        Schema::table('hoadon', function (Blueprint $table) {
            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->restrictOnDelete();

            $table->foreign('nguoi_lap_id')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->foreign('nguoi_tai_anh_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        Schema::table('chitiethoadon', function (Blueprint $table) {
            $table->foreign('hoa_don_id')
                ->references('id')->on('hoadon')
                ->cascadeOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Thanh toán
        Schema::table('thanhtoan', function (Blueprint $table) {
            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->restrictOnDelete();

            $table->foreign('nguoi_xac_nhan_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        // Số dư vỏ bình
        Schema::table('soduvobinh', function (Blueprint $table) {
            $table->foreign('khach_hang_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Giao dịch vỏ bình
        Schema::table('giaodichvobinh', function (Blueprint $table) {
            $table->foreign('khach_hang_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();

            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->nullOnDelete();

            $table->foreign('giao_hang_id')
                ->references('id')->on('giaohang')
                ->nullOnDelete();

            $table->foreign('nguoi_xac_nhan_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        // Giao dịch tiền cọc
        Schema::table('giaodichtiencoc', function (Blueprint $table) {
            $table->foreign('khach_hang_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();

            $table->foreign('giao_dich_vo_binh_id')
                ->references('id')->on('giaodichvobinh')
                ->nullOnDelete();

            $table->foreign('nguoi_xac_nhan_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        // Yêu cầu trả vỏ
        Schema::table('yeucautravo', function (Blueprint $table) {
            $table->foreign('khach_hang_id')
                ->references('id')->on('users')
                ->restrictOnDelete();

            $table->foreign('nhan_vien_thu_hoi_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });

        Schema::table('chitietyeucautravo', function (Blueprint $table) {
            $table->foreign('yeu_cau_tra_vo_id')
                ->references('id')->on('yeucautravo')
                ->cascadeOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();
        });

        // Lịch sử kho
        Schema::table('lichsukho', function (Blueprint $table) {
            $table->foreign('san_pham_id')
                ->references('id')->on('sanpham')
                ->restrictOnDelete();

            $table->foreign('nguoi_thuc_hien_id')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->foreign('phieu_nhap_id')
                ->references('id')->on('phieunhap')
                ->nullOnDelete();

            $table->foreign('don_hang_id')
                ->references('id')->on('donhang')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        $cacBang = [
            'lichsukho' => [
                'san_pham_id', 'nguoi_thuc_hien_id',
                'phieu_nhap_id', 'don_hang_id',
            ],
            'chitietyeucautravo' => [
                'yeu_cau_tra_vo_id', 'san_pham_id',
            ],
            'yeucautravo' => [
                'khach_hang_id', 'nhan_vien_thu_hoi_id',
            ],
            'giaodichtiencoc' => [
                'khach_hang_id', 'san_pham_id',
                'giao_dich_vo_binh_id', 'nguoi_xac_nhan_id',
            ],
            'giaodichvobinh' => [
                'khach_hang_id', 'san_pham_id',
                'don_hang_id', 'giao_hang_id',
                'nguoi_xac_nhan_id',
            ],
            'soduvobinh' => [
                'khach_hang_id', 'san_pham_id',
            ],
            'thanhtoan' => [
                'don_hang_id', 'nguoi_xac_nhan_id',
            ],
            'chitiethoadon' => [
                'hoa_don_id', 'san_pham_id',
            ],
            'hoadon' => [
                'don_hang_id', 'nguoi_lap_id',
                'nguoi_tai_anh_id',
            ],
            'giaohang' => [
                'don_hang_id', 'nhan_vien_giao_id',
                'nguoi_phan_cong_id',
            ],
            'chitietdonhang' => [
                'don_hang_id', 'san_pham_id',
            ],
            'donhang' => [
                'khach_hang_id', 'nhan_vien_xac_nhan_id',
            ],
            'tonkho' => ['san_pham_id'],
            'chitietphieunhap' => [
                'phieu_nhap_id', 'san_pham_id',
            ],
            'phieunhap' => [
                'nha_cung_cap_id', 'nguoi_tao_id',
            ],
            'sanpham' => ['danh_muc_id'],
            'users' => ['vai_tro_id'],
        ];

        foreach ($cacBang as $tenBang => $cacCot) {
            Schema::table($tenBang, function (Blueprint $table) use ($cacCot) {
                foreach ($cacCot as $tenCot) {
                    $table->dropForeign([$tenCot]);
                }
            });
        }
    }
};
