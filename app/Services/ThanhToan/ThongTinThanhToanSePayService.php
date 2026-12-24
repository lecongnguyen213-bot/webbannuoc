<?php

namespace App\Services\ThanhToan;

use App\Services\VietQrService;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ThongTinThanhToanSePayService
{
    public function __construct(
        private VietQrService $vietQr,
        private HetHanThanhToanService $hetHan
    ) {
    }

    /**
     * Lay thong tin thanh toan cua don hang.
     */
    public function layThongTin(object $donHang): ?array
    {
        if (
            $donHang->phuong_thuc_thanh_toan
                !== 'chuyen_khoan'
            || str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            )
        ) {
            return null;
        }

        $giaoDichs = DB::table('giaodich_sepay')
            ->where('don_hang_id', $donHang->id)
            ->orderBy('id')
            ->get();

        $thanhToan = DB::table('thanhtoan')
            ->where('don_hang_id', $donHang->id)
            ->where('loai_giao_dich', 'thanh_toan')
            ->where('phuong_thuc', 'chuyen_khoan')
            ->orderBy('id')
            ->first();

        $tongYeuCau = $donHang->sepay_tong_yeu_cau
            ?? null;

        // Don dang cho lay so tien tu yeu cau ban dau.
        if (
            $tongYeuCau === null
            && $thanhToan
            && in_array(
                $thanhToan->trang_thai,
                ['cho_xu_ly', 'da_huy'],
                true
            )
        ) {
            $tongYeuCau = $thanhToan->so_tien;
        }

        $tongYeuCau = $tongYeuCau === null
            ? null
            : (float) $tongYeuCau;

        $daNhan = (float) $giaoDichs->sum(
            'so_tien'
        );

        $daApDung = (float) $giaoDichs->sum(
            'so_tien_ap_dung'
        );

        $canDoiSoat = $giaoDichs->filter(
            fn ($gd) =>
                (float) $gd->so_tien_doi_soat > 0
        )->values();

        $soTienConThieu = $tongYeuCau !== null
            ? max(0, $tongYeuCau - $daApDung)
            : null;

        $daThanhToan =
            $donHang->trang_thai_thanh_toan
                === 'da_thanh_toan';

        $daHuy =
            $donHang->trang_thai === 'da_huy';

        $thoiDiemHetHan = $this->hetHan
            ->thoiDiemHetHan($donHang);

        $soGiayConLai = max(
            0,
            $thoiDiemHetHan->getTimestamp()
                - now()->getTimestamp()
        );

        $coTheChuyen = !$daThanhToan
            && !$daHuy
            && $donHang->trang_thai === 'cho_xac_nhan'
            && $donHang->trang_thai_thanh_toan
                === 'chua_thanh_toan'
            && $thanhToan?->trang_thai === 'cho_xu_ly'
            && $soGiayConLai > 0
            && $soTienConThieu !== null
            && $soTienConThieu > 0
            && $canDoiSoat->isEmpty();

        $qr = null;
        $loiQr = null;

        if ($coTheChuyen) {

            // VietQR yeu cau so tien VND nguyen.
            if (
                floor($soTienConThieu)
                    !== $soTienConThieu
            ) {
                $loiQr =
                    'Số tiền thanh toán cần được cửa hàng kiểm tra.';

                $coTheChuyen = false;

            } else {

                try {
                    $qr = $this->vietQr->taoUrl(
                        $donHang->ma_don_hang,
                        (int) $soTienConThieu
                    );

                } catch (InvalidArgumentException $exception) {

                    $loiQr =
                        'Chưa thể tạo mã QR. Vui lòng liên hệ cửa hàng.';
                }
            }
        }

        return [
            'tong_yeu_cau' => $tongYeuCau,

            'da_nhan' => $daNhan,

            'da_ap_dung' => $daApDung,

            'con_thieu' => $daThanhToan
                ? 0
                : $soTienConThieu,

            'da_thanh_toan' => $daThanhToan,

            'trang_thai_thanh_toan' =>
                $donHang->trang_thai_thanh_toan,

            'da_huy' => $daHuy,

            'so_giay_con_lai' => $soGiayConLai,

            'het_han_at' => $thoiDiemHetHan,

            'co_the_chuyen' => $coTheChuyen,

            'qr' => $qr,

            'loi_qr' => $loiQr,

            'doi_soat' => $canDoiSoat,

            'giao_dichs' => $giaoDichs,
        ];
    }
}