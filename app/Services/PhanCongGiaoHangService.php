<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PhanCongGiaoHangService
{
    // Tu dong phan cong nhan vien theo khu vuc.

    public function tuDongPhanCong(
        int $donHangId
    ): string {

        return DB::transaction(function () use ($donHangId) {

            // Khoa don hang.

            $donHang = DB::table('donhang')
                ->where('id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khongtontai';
            }

            // Khong ap dung cho POS tai quay.

            if (
                str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
            ) {
                return 'donpos';
            }

            // Kiem tra phan cong hien tai.

            $cacPhanCong = DB::table('giaohang')
                ->where('don_hang_id', $donHangId)
                ->lockForUpdate()
                ->get();

            if ($cacPhanCong->count() > 1) {
                return 'trungphancong';
            }

            $phanCong = $cacPhanCong->first();

            if ($phanCong) {

                if (
                    $phanCong->trang_thai
                    === 'giao_that_bai'
                ) {
                    return 'canphancongthucong';
                }

                return 'daphancong';
            }

            // Chi phan cong don da xuat kho.

            if (
                $donHang->trang_thai
                !== 'dang_chuan_bi'
            ) {
                return 'chuachuanbi';
            }

            // Kiem tra phuong thuc thanh toan.

            if (!in_array(
                $donHang->phuong_thuc_thanh_toan,
                ['cod', 'chuyen_khoan'],
                true
            )) {
                return 'phuongthuckhonghople';
            }

            // SePay phai thanh toan du.

            if (
                $donHang->phuong_thuc_thanh_toan
                === 'chuyen_khoan'
                && $donHang->trang_thai_thanh_toan
                !== 'da_thanh_toan'
            ) {
                return 'chuathanhtoan';
            }

            // Chi tu dong phan cong don duoi nguong.

            if (
                !app(QuyTacDuyetService::class)
                    ->donHangTuDuyet(
                        (float) $donHang->tong_tien
                    )
            ) {
                return 'canphancongthucong';
            }

            if (!$donHang->khu_vuc_giao_hang_id) {
                return 'chuacokhuvuc';
            }

            // Lay cau hinh khu vuc.

            $khuVuc = DB::table('khu_vuc_giao_hang')
                ->where(
                    'id',
                    $donHang->khu_vuc_giao_hang_id
                )
                ->lockForUpdate()
                ->first();

            if (!$khuVuc) {
                return 'chuacokhuvuc';
            }

            if (!$khuVuc->trang_thai) {
                return 'khuvucngunghoatdong';
            }

            if (!$khuVuc->nhanviengiaomacdinhid) {
                return 'chuaconguoi';
            }

            // Kiem tra ma vai tro cua tai xe.

            $nhanVien = DB::table('users')
                ->join(
                    'vaitro',
                    'vaitro.id',
                    '=',
                    'users.vai_tro_id'
                )
                ->where(
                    'users.id',
                    $khuVuc->nhanviengiaomacdinhid
                )
                ->where(
                    'vaitro.ma_vai_tro',
                    'giao_hang'
                )
                ->select('users.id')
                ->first();

            if (!$nhanVien) {
                return 'nhanvienkhonghople';
            }

            $now = now();

            // Tao phan cong.

            DB::table('giaohang')->insert([

                'don_hang_id' => $donHangId,

                'nhan_vien_giao_id' =>
                    $nhanVien->id,

                // Null la he thong tu phan cong.

                'nguoi_phan_cong_id' => null,

                'trang_thai' => 'cho_giao',

                'ngay_phan_cong' => $now,

                'ghi_chu' =>
                    'Hệ thống tự động phân công theo khu vực giao hàng.',

                'created_at' => $now,

                'updated_at' => $now,

            ]);

            return 'thanhcong';

        }, 3);
    }

    // Chuyen ma ket qua thanh thong bao.

    public static function thongBao(
        ?string $ketQua
    ): string {

        return match ($ketQua) {

            'thanhcong' =>
                'Đã tự động phân công tài xế.',

            'daphancong' =>
                'Đơn hàng đã được phân công.',

            'canphancongthucong' =>
                'Đơn hàng cần được phân công thủ công.',

            'chuacokhuvuc' =>
                'Đơn hàng chưa có khu vực giao hàng hợp lệ.',

            'chuaconguoi' =>
                'Khu vực chưa được cài đặt tài xế mặc định.',

            'khuvucngunghoatdong' =>
                'Khu vực giao hàng đã ngừng hoạt động.',

            'nhanvienkhonghople' =>
                'Tài xế mặc định không có vai trò giao hàng hợp lệ.',

            'chuathanhtoan' =>
                'Đơn chuyển khoản chưa thanh toán đủ.',

            'chuachuanbi' =>
                'Đơn hàng chưa được chuẩn bị.',

            'donpos' =>
                'Đơn POS không cần phân công giao hàng.',

            'trungphancong' =>
                'Phát hiện nhiều bản ghi phân công, cần kiểm tra.',

            'khongtontai' =>
                'Không tìm thấy đơn hàng.',

            'phuongthuckhonghople' =>
                'Phương thức thanh toán không hợp lệ.',

            default =>
                'Chưa thể tự động phân công. Vui lòng thử lại.',

        };
    }
}