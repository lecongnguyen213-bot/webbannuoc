<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PhanCongGiaoHangService
{
    public function tuDongPhanCong(int $donHangId): string
    {
        return DB::transaction(function () use ($donHangId): string {
            // Kiem tra don hang va khoa de tranh phan cong trung.
            $donHang = DB::table('donhang')
                ->where('id', $donHangId)
                ->lockForUpdate()
                ->first([
                    'id',
                    'trang_thai',
                    'khu_vuc_giao_hang_id',
                ]);

            if (!$donHang) {
                return 'khongtontai';
            }

            if (DB::table('giaohang')
                ->where('don_hang_id', $donHangId)
                ->exists()) {
                return 'daphancong';
            }

            if ($donHang->trang_thai !== 'dang_chuan_bi') {
                return 'chuachuanbi';
            }

            if (!$donHang->khu_vuc_giao_hang_id) {
                return 'chuacokhuvuc';
            }

            // Lay nhan vien mac dinh cua khu vuc.
            $khuVuc = DB::table('khu_vuc_giao_hang')
                ->where('id', $donHang->khu_vuc_giao_hang_id)
                ->first(['nhanviengiaomacdinhid']);

            if (!$khuVuc || !$khuVuc->nhanviengiaomacdinhid) {
                return 'chuaconguoi';
            }

            // Xac nhan nhan vien van co vai tro giao hang.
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
                ->where('vaitro.ma_vai_tro', 'giao_hang')
                ->exists();

            if (!$hopLe) {
                return 'nhanvienkhonghople';
            }

            // Tao phan cong, khong thay doi ton kho hay thanh toan.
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
        }, 3);
    }
}
