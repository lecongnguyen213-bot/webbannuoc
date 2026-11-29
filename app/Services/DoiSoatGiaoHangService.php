<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DoiSoatGiaoHangService
{
    public function tong_hop(int $nhan_vien_id, string $ngay): array
    {
        // Chi lay cac don giao thanh cong trong ngay duoc chon.
        $cac_don = DB::table('giaohang as gh')
            ->join('donhang as dh', 'dh.id', '=', 'gh.don_hang_id')
            ->where('gh.nhan_vien_giao_id', $nhan_vien_id)
            ->where('gh.trang_thai', 'giao_thanh_cong')
            ->whereDate('gh.ngay_hoan_thanh', $ngay)
            ->select(
                'gh.id as giao_hang_id',
                'gh.don_hang_id',
                'dh.ma_don_hang',
                'dh.phuong_thuc_thanh_toan',
                'gh.ngay_hoan_thanh'
            )
            ->orderBy('gh.ngay_hoan_thanh')
            ->get();

        $chi_tiet = [];
        $canh_bao = [];
        $tong_thu = 0;
        $tong_hoan = 0;

        foreach ($cac_don as $don) {
            $ma_lan_giao = 'GH_' . $don->giao_hang_id;

            $giao_dich = DB::table('thanhtoan')
                ->where('don_hang_id', $don->don_hang_id)
                ->whereIn('phuong_thuc', ['cod', 'tien_mat'])
                ->get();

            $ly_do = [];
            $thu = 0;
            $hoan = 0;
            $so_cod = 0;

            // Giao dich cu khong co ma GH can kiem tra.
            foreach ($giao_dich as $dong) {
                if ($dong->ma_tham_chieu !== $ma_lan_giao) {
                    if ($dong->trang_thai === 'thanh_cong') {
                        $ly_do[] =
                            'Có giao dịch tiền mặt/COD chưa liên kết lần giao';
                    }

                    continue;
                }

                if ($dong->trang_thai !== 'thanh_cong') {
                    $ly_do[] =
                        'Giao dịch gắn lần giao chưa thành công';
                    continue;
                }

                if (
                    (int) $dong->nguoi_xac_nhan_id
                    !== $nhan_vien_id
                ) {
                    $ly_do[] =
                        'Người xác nhận giao dịch khác nhân viên giao';
                }

                $so_tien = (float) $dong->so_tien;

                if (
                    !is_finite($so_tien) ||
                    $so_tien < 0 ||
                    floor($so_tien) != $so_tien
                ) {
                    $ly_do[] = 'Số tiền giao dịch không hợp lệ';
                    continue;
                }

                if ($dong->phuong_thuc === 'cod') {
                    if ($dong->loai_giao_dich !== 'thanh_toan') {
                        $ly_do[] = 'Loại giao dịch COD bất thường';
                    } else {
                        $so_cod++;
                    }
                }

                if ($dong->loai_giao_dich === 'thanh_toan') {
                    $thu += (int) $so_tien;
                } elseif ($dong->loai_giao_dich === 'hoan_tien') {
                    $hoan += (int) $so_tien;
                } else {
                    $ly_do[] = 'Loại giao dịch không hợp lệ';
                }
            }

            if (
                $don->phuong_thuc_thanh_toan === 'cod'
                && $so_cod !== 1
            ) {
                $ly_do[] =
                    'Đơn COD chưa có đúng một khoản thu COD';
            }

            if (
                $don->phuong_thuc_thanh_toan === 'chuyen_khoan'
                && $so_cod !== 0
            ) {
                $ly_do[] =
                    'Đơn chuyển khoản có khoản thu COD bất thường';
            }

            if (!in_array(
                $don->phuong_thuc_thanh_toan,
                ['cod', 'chuyen_khoan'],
                true
            )) {
                $ly_do[] = 'Phương thức thanh toán không hợp lệ';
            }

            if (
                DB::table('giaohang')
                    ->where('don_hang_id', $don->don_hang_id)
                    ->count() !== 1
            ) {
                $ly_do[] = 'Đơn có nhiều lần giao';
            }

            $ly_do = array_values(array_unique($ly_do));

            if ($ly_do) {
                $canh_bao[] = $don->ma_don_hang
                    . ': ' . implode('; ', $ly_do);
            } else {
                $tong_thu += $thu;
                $tong_hoan += $hoan;
            }

            $chi_tiet[] = [
                'ma_don_hang' => $don->ma_don_hang,
                'giao_hang_id' => $don->giao_hang_id,
                'phuong_thuc' => $don->phuong_thuc_thanh_toan,
                'tien_thu' => $thu,
                'tien_hoan' => $hoan,
                'tien_phai_nop' => $thu - $hoan,
                'canh_bao' => $ly_do,
            ];
        }

        return [
            'so_don' => $cac_don->count(),
            'tong_thu' => $tong_thu,
            'tong_hoan' => $tong_hoan,
            'tien_phai_nop' => $tong_thu - $tong_hoan,
            'chi_tiet' => $chi_tiet,
            'canh_bao' => $canh_bao,
        ];
    }
}
