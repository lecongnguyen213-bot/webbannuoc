<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PhanCongGiaoHangService
{
    /**
     * Tu dong phan cong nhan vien giao hang.
     */
    public function tuDongPhanCong(
        int $donHangId
    ): string {

        return DB::transaction(
            function () use ($donHangId): string {

                // Khoa don hang.
                $donHang = DB::table('donhang')
                    ->where('id', $donHangId)
                    ->lockForUpdate()
                    ->first([
                        'id',
                        'ma_don_hang',
                        'trang_thai',
                        'tong_tien',
                        'phuong_thuc_thanh_toan',
                        'trang_thai_thanh_toan',
                        'khu_vuc_giao_hang_id',
                    ]);

                if (!$donHang) {
                    return 'khongtontai';
                }

                // Chan phan cong trung.
                if (
                    DB::table('giaohang')
                        ->where(
                            'don_hang_id',
                            $donHangId
                        )
                        ->exists()
                ) {
                    return 'daphancong';
                }

                // Chi phan cong sau khi da chuan bi.
                if (
                    $donHang->trang_thai
                        !== 'dang_chuan_bi'
                ) {
                    return 'chuachuanbi';
                }

                // Chuyen khoan phai thanh toan thanh cong.
                if (
                    $donHang->phuong_thuc_thanh_toan
                        === 'chuyen_khoan'
                    && $donHang->trang_thai_thanh_toan
                        !== 'da_thanh_toan'
                ) {
                    return 'chuathanhtoan';
                }

                // Giu nguyen quy trinh POS hien tai.
                $laDonPos = str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                );

                // Don online lon bat buoc phan cong thu cong.
                if (
                    !$laDonPos
                    && !app(QuyTacDuyetService::class)
                        ->donHangTuDuyet(
                            (float) $donHang->tong_tien
                        )
                ) {
                    return 'canphancongthucong';
                }

                if (!$donHang->khu_vuc_giao_hang_id) {
                    return 'chuacokhuvuc';
                }

                // Lay nguoi giao mac dinh cua khu vuc.
                $khuVuc = DB::table('khu_vuc_giao_hang')
                    ->where(
                        'id',
                        $donHang->khu_vuc_giao_hang_id
                    )
                    ->first([
                        'nhanviengiaomacdinhid',
                    ]);

                if (
                    !$khuVuc
                    || !$khuVuc->nhanviengiaomacdinhid
                ) {
                    return 'chuaconguoi';
                }

                // Kiem tra nhan vien co dung vai tro.
                $hopLe = DB::table('users')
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
                    ->exists();

                if (!$hopLe) {
                    return 'nhanvienkhonghople';
                }

                // Tao phan cong giao hang.
                $hienTai = now();

                DB::table('giaohang')->insert([
                    'don_hang_id' => $donHangId,

                    'nhan_vien_giao_id' =>
                        $khuVuc->nhanviengiaomacdinhid,

                    'nguoi_phan_cong_id' => null,

                    'trang_thai' => 'cho_giao',

                    'ngay_phan_cong' => $hienTai,

                    'created_at' => $hienTai,

                    'updated_at' => $hienTai,
                ]);

                return 'thanhcong';

            },
            3
        );
    }
}