<?php

namespace App\Services\ThanhToan;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class HetHanThanhToanService
{
    public const SO_PHUT_THANH_TOAN = 30;

    /**
     * Lay thoi diem het han.
     */
    public function thoiDiemHetHan(object $donHang): Carbon
    {
        return Carbon::parse(
            $donHang->ngay_dat
        )->addMinutes(
            self::SO_PHUT_THANH_TOAN
        );
    }

    /**
     * Kiem tra thoi han thanh toan.
     */
    public function daHetHan(object $donHang): bool
    {
        return now()->greaterThanOrEqualTo(
            $this->thoiDiemHetHan($donHang)
        );
    }

    /**
     * Huy don het han va giai phong kho.
     */
    public function huyDonHetHan(int $donHangId): bool
    {
        return DB::transaction(function () use ($donHangId) {

            // Khoa don hang.
            $donHang = DB::table('donhang')
                ->where('id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (
                !$donHang
                || $donHang->phuong_thuc_thanh_toan
                    !== 'chuyen_khoan'
                || str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
                || $donHang->trang_thai !== 'cho_xac_nhan'
                || $donHang->trang_thai_thanh_toan
                    !== 'chua_thanh_toan'
                || !$this->daHetHan($donHang)
            ) {
                return false;
            }

            // Khong huy neu da co thanh toan thanh cong.
            $daThanhToan = DB::table('thanhtoan')
                ->where('don_hang_id', $donHangId)
                ->where('loai_giao_dich', 'thanh_toan')
                ->where('trang_thai', 'thanh_cong')
                ->exists();

            if ($daThanhToan) {
                return false;
            }

            // Tong hop san pham va qua tang da giu.
            $sanPhams = DB::table('chitietdonhang')
                ->where('don_hang_id', $donHangId)
                ->selectRaw(
                    'san_pham_id, SUM(so_luong) as tong_so_luong'
                )
                ->groupBy('san_pham_id')
                ->orderBy('san_pham_id')
                ->get();

            if ($sanPhams->isEmpty()) {
                throw new RuntimeException(
                    'Đơn hết hạn không có chi tiết sản phẩm.'
                );
            }

            // Kiem tra kho truoc khi giai phong.
            foreach ($sanPhams as $sanPham) {

                $tonKho = DB::table('tonkho')
                    ->where(
                        'san_pham_id',
                        $sanPham->san_pham_id
                    )
                    ->lockForUpdate()
                    ->first();

                $soLuong = (int)
                    $sanPham->tong_so_luong;

                if (
                    !$tonKho
                    || $soLuong <= 0
                    || (int) $tonKho->so_luong_giu < $soLuong
                ) {
                    throw new RuntimeException(
                        'Số lượng hàng giữ không khớp.'
                    );
                }

                DB::table('tonkho')
                    ->where('id', $tonKho->id)
                    ->decrement(
                        'so_luong_giu',
                        $soLuong,
                        ['updated_at' => now()]
                    );
            }

            // Luu tong tien yeu cau truoc khi huy.
            $thanhToanCho = DB::table('thanhtoan')
                ->where('don_hang_id', $donHangId)
                ->where('loai_giao_dich', 'thanh_toan')
                ->where('phuong_thuc', 'chuyen_khoan')
                ->where('trang_thai', 'cho_xu_ly')
                ->lockForUpdate()
                ->first();

            DB::table('donhang')
                ->where('id', $donHangId)
                ->update([
                    'sepay_tong_yeu_cau' =>
                        $donHang->sepay_tong_yeu_cau
                        ?? $thanhToanCho?->so_tien,

                    'trang_thai' => 'da_huy',

                    'updated_at' => now(),
                ]);

            // Huy yeu cau thanh toan dang cho.
            DB::table('thanhtoan')
                ->where('don_hang_id', $donHangId)
                ->where('loai_giao_dich', 'thanh_toan')
                ->where('trang_thai', 'cho_xu_ly')
                ->update([
                    'trang_thai' => 'da_huy',

                    'ghi_chu' =>
                        'Hết thời hạn thanh toán SePay 30 phút.',

                    'updated_at' => now(),
                ]);

            // Khong lam mat tien khach da chuyen thieu.
            $this->chuyenTienTamGiuSangDoiSoat(
                $donHangId
            );

            return true;

        }, 3);
    }

    /**
     * Chuyen khoan da nhan nhung chua tat toan
     * sang doi soat thu cong khi don da huy.
     *
     * Phai duoc goi trong transaction da khoa don.
     */
    public function chuyenTienTamGiuSangDoiSoat(
        int $donHangId
    ): void {

        DB::table('giaodich_sepay')
            ->where('don_hang_id', $donHangId)
            ->where('trang_thai', 'cho_doi_soat')
            ->where('so_tien_ap_dung', '>', 0)
            ->update([
                'so_tien_doi_soat' => DB::raw(
                    'so_tien_doi_soat + so_tien_ap_dung'
                ),

                'so_tien_ap_dung' => 0,

                'trang_thai' => 'can_kiem_tra',

                'ly_do' =>
                    'Đơn đã hủy nhưng khách có tiền chuyển khoản chưa được tất toán.',

                'updated_at' => now(),
            ]);
    }

    /**
     * Quet cac don het han.
     */
    public function quetDonHetHan(): int
    {
        $soDonDaHuy = 0;

        DB::table('donhang')
            ->where('phuong_thuc_thanh_toan', 'chuyen_khoan')
            ->where('ma_don_hang', 'not like', 'POS-%')
            ->where('trang_thai', 'cho_xac_nhan')
            ->where(
                'trang_thai_thanh_toan',
                'chua_thanh_toan'
            )
            ->where(
                'ngay_dat',
                '<=',
                now()->subMinutes(
                    self::SO_PHUT_THANH_TOAN
                )
            )
            ->select('id')
            ->chunkById(
                100,
                function ($donHangs) use (&$soDonDaHuy) {

                    foreach ($donHangs as $donHang) {

                        try {
                            if (
                                $this->huyDonHetHan(
                                    (int) $donHang->id
                                )
                            ) {
                                $soDonDaHuy++;
                            }
                        } catch (Throwable $exception) {

                            Log::error(
                                'Khong the huy don SePay het han',
                                [
                                    'don_hang_id' =>
                                        $donHang->id,

                                    'message' =>
                                        $exception->getMessage(),
                                ]
                            );
                        }
                    }
                }
            );

        // Xu ly them cac don do khach tu huy.
        $ids = DB::table('giaodich_sepay as gd')
            ->join(
                'donhang as dh',
                'dh.id',
                '=',
                'gd.don_hang_id'
            )
            ->where('dh.trang_thai', 'da_huy')
            ->where(
                'dh.trang_thai_thanh_toan',
                'chua_thanh_toan'
            )
            ->where('gd.trang_thai', 'cho_doi_soat')
            ->where('gd.so_tien_ap_dung', '>', 0)
            ->distinct()
            ->pluck('dh.id');

        foreach ($ids as $id) {

            DB::transaction(function () use ($id) {

                $donHang = DB::table('donhang')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                if (
                    $donHang
                    && $donHang->trang_thai === 'da_huy'
                    && $donHang->trang_thai_thanh_toan
                        === 'chua_thanh_toan'
                ) {
                    $this->chuyenTienTamGiuSangDoiSoat(
                        (int) $id
                    );
                }

            }, 3);
        }

        return $soDonDaHuy;
    }
}