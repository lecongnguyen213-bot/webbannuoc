<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuanLyCongNoService
{
    public function thu(
        int $id,
        int $nguoiThuId,
        int $soTien,
        string $maYeuCau,
        ?string $ghiChu = null
    ): void {
        DB::transaction(function () use ($id, $nguoiThuId, $soTien, $maYeuCau, $ghiChu) {
            // 1. Khoa cong no de tranh thu dong thoi.
            $congNo = DB::table('congno')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$congNo || $congNo->trang_thai !== 'dang_no') {
                $this->baoLoi('cong_no', 'Công nợ không còn được phép thu.');
            }

            $maGiaoDich = 'CN-' . strtoupper($maYeuCau);

            // 2. Chong ghi nhan trung yeu cau.
            if (
                DB::table('thanhtoan')
                    ->where('ma_giao_dich', $maGiaoDich)
                    ->exists()
            ) {
                $this->baoLoi('ma_yeu_cau', 'Yêu cầu thu tiền đã được xử lý.');
            }

            // 3. Tinh tong tien da thu tru tien hoan.
            $cacGiaoDich = DB::table('thanhtoan')
                ->where('don_hang_id', $congNo->don_hang_id)
                ->where('trang_thai', 'thanh_cong')
                ->lockForUpdate()
                ->get();

            $daThu = 0;

            foreach ($cacGiaoDich as $giaoDich) {
                $tien = (int) round((float) $giaoDich->so_tien);

                if ($giaoDich->loai_giao_dich === 'thanh_toan') {
                    $daThu += $tien;
                } elseif ($giaoDich->loai_giao_dich === 'hoan_tien') {
                    $daThu -= $tien;
                }
            }

            $conLai = max(
                0,
                (int) round((float) $congNo->tong_phai_thu) - $daThu
            );

            if ($soTien <= 0 || $soTien > $conLai) {
                $this->baoLoi(
                    'so_tien',
                    'Số tiền thu phải lớn hơn 0 và không vượt số nợ còn lại.'
                );
            }

            // 4. Ghi nhan khoan tien mat da thuc nhan.
            DB::table('thanhtoan')->insert([
                'ma_giao_dich' => $maGiaoDich,
                'don_hang_id' => $congNo->don_hang_id,
                'loai_giao_dich' => 'thanh_toan',
                'phuong_thuc' => 'tien_mat',
                'so_tien' => $soTien,
                'trang_thai' => 'thanh_cong',
                'nguoi_xac_nhan_id' => $nguoiThuId,
                'ngay_thanh_toan' => now(),
                'ghi_chu' => $ghiChu,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 5. Chi tat toan khi da thu du.
            if ($soTien === $conLai) {
                DB::table('congno')
                    ->where('id', $id)
                    ->update([
                        'trang_thai' => 'da_thanh_toan',
                        'updated_at' => now(),
                    ]);

                DB::table('donhang')
                    ->where('id', $congNo->don_hang_id)
                    ->update([
                        'trang_thai_thanh_toan' => 'da_thanh_toan',
                        'updated_at' => now(),
                    ]);
            }
        }, 3);
    }

    public function capNhatHan(int $id, string $hanThanhToan): void
    {
        DB::transaction(function () use ($id, $hanThanhToan) {
            // 1. Kiem tra trang thai cong no.
            $congNo = DB::table('congno')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (
                !$congNo
                || !in_array(
                    $congNo->trang_thai,
                    ['cho_duyet', 'dang_no'],
                    true
                )
            ) {
                $this->baoLoi(
                    'cong_no',
                    'Không thể điều chỉnh hạn của công nợ này.'
                );
            }

            // 2. Cap nhat han do Admin xac dinh.
            DB::table('congno')
                ->where('id', $id)
                ->update([
                    'han_thanh_toan' => Carbon::parse($hanThanhToan),
                    'updated_at' => now(),
                ]);
        }, 3);
    }

    private function baoLoi(string $truong, string $noiDung): never
    {
        throw ValidationException::withMessages([
            $truong => $noiDung,
        ]);
    }
    public function danhSachDonDuDieuKien(?int $khachHangId = null)
    {
        return DB::table('donhang as dh')
            ->join('users as u', 'u.id', '=', 'dh.khach_hang_id')
            ->leftJoin('congno as cn', 'cn.don_hang_id', '=', 'dh.id')
            ->whereNull('cn.id')
            ->where('dh.phuong_thuc_thanh_toan', 'cod')
            ->where('dh.trang_thai_thanh_toan', 'chua_thanh_toan')
            ->where('dh.trang_thai', 'da_giao')
            ->when($khachHangId, function ($query) use ($khachHangId) {
                $query->where('dh.khach_hang_id', $khachHangId);
            })
            ->select(
                'dh.id',
                'dh.ma_don_hang',
                'dh.khach_hang_id',
                'dh.tong_tien',
                'u.name as ten_khach_hang'
            )
            ->orderByDesc('dh.id')
            ->get();
    }

    public function taoCongNo(
        int $donHangId,
        int $nguoiTaoId,
        string $hanThanhToan,
        ?string $ghiChu = null
    ): int {
        return DB::transaction(function () use ($donHangId, $nguoiTaoId, $hanThanhToan, $ghiChu) {
            // 1. Khoa don hang va kiem tra dieu kien.
            $donHang = DB::table('donhang')
                ->where('id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (
                !$donHang
                || $donHang->phuong_thuc_thanh_toan !== 'cod'
                || $donHang->trang_thai !== 'da_giao'
                || $donHang->trang_thai_thanh_toan !== 'chua_thanh_toan'
            ) {
                $this->baoLoi(
                    'don_hang_id',
                    'Chỉ được tạo công nợ cho đơn COD đã giao và chưa thanh toán.'
                );
            }

            // 2. Khong tao trung cong no.
            if (
                DB::table('congno')
                    ->where('don_hang_id', $donHangId)
                    ->exists()
            ) {
                $this->baoLoi(
                    'don_hang_id',
                    'Đơn hàng đã có bản ghi công nợ.'
                );
            }

            // 3. Tinh so tien con phai thu.
            $daThu = DB::table('thanhtoan')
                ->where('don_hang_id', $donHangId)
                ->where('trang_thai', 'thanh_cong')
                ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN loai_giao_dich = 'thanh_toan' THEN so_tien
                        WHEN loai_giao_dich = 'hoan_tien' THEN -so_tien
                        ELSE 0
                    END
                ), 0) as da_thu
            ")
                ->value('da_thu');

            $tongPhaiThu = (int) round((float) $donHang->tong_tien);
            $conLai = $tongPhaiThu - (int) round((float) $daThu);

            if ($conLai <= 0) {
                $this->baoLoi(
                    'don_hang_id',
                    'Đơn hàng không còn số tiền phải thu.'
                );
            }

            // 4. Tao cong no va ghi nhan nguoi duyet.
            return DB::table('congno')->insertGetId([
                'don_hang_id' => $donHangId,
                'khach_hang_id' => $donHang->khach_hang_id,
                'tong_phai_thu' => $tongPhaiThu,
                'han_thanh_toan' => Carbon::parse($hanThanhToan),
                'trang_thai' => $conLai < 500000 ? 'dang_no' : 'cho_duyet',
                'nguoi_duyet_id' => $conLai < 500000 ? $nguoiTaoId : null,
                'ngay_duyet' => $conLai < 500000 ? now() : null,
                'ghi_chu' => $ghiChu,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }, 3);
    }
}
