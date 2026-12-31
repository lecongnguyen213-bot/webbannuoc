<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class DoiSoatGiaoHangService
{
    public function homNay(): string
    {
        return CarbonImmutable::now('Asia/Ho_Chi_Minh')
            ->toDateString();
    }

    public function homQua(): string
    {
        return CarbonImmutable::now('Asia/Ho_Chi_Minh')
            ->subDay()
            ->toDateString();
    }

    public function thongKeRong(): array
    {
        return [
            'so_don' => 0,
            'tong_thu' => 0,
            'tong_hoan' => 0,
            'tien_phai_nop' => 0,
            'chi_tiet' => [],
            'canh_bao' => [],
        ];
    }

    public function tong_hop(
        int $nhan_vien_id,
        string $ngay,
        string $loai = 'giao_hang'
    ): array {
        $duLieu = $this->duLieuNgay($ngay);

        return $duLieu[$loai][$nhan_vien_id]
            ?? $this->thongKeRong();
    }

    public function duLieuNgay(string $ngay): array
    {
        // Xac dinh ngay kinh doanh theo gio Viet Nam.
        // Chuyen sang timezone dang su dung de luu DB.

        $batDau = CarbonImmutable::parse(
            $ngay,
            'Asia/Ho_Chi_Minh'
        )->startOfDay();

        $timezone = config('app.timezone', 'UTC');

        $tuNgay = $batDau
            ->setTimezone($timezone)
            ->format('Y-m-d H:i:s');

        $denNgay = $batDau
            ->addDay()
            ->setTimezone($timezone)
            ->format('Y-m-d H:i:s');

        $ketQua = [
            'giao_hang' => [],
            'tien_mat' => [],
            'canh_bao' => [],
        ];

        // 1. Lay cac don giao thanh cong trong ngay.

        $cacDonGiao = DB::table('giaohang as gh')
            ->join(
                'donhang as dh',
                'dh.id',
                '=',
                'gh.don_hang_id'
            )
            ->where('gh.trang_thai', 'giao_thanh_cong')
            ->where('dh.ma_don_hang', 'not like', 'POS-%')
            ->where('gh.ngay_hoan_thanh', '>=', $tuNgay)
            ->where('gh.ngay_hoan_thanh', '<', $denNgay)
            ->select(
                'gh.id as giao_hang_id',
                'gh.don_hang_id',
                'gh.nhan_vien_giao_id',
                'dh.ma_don_hang',
                'dh.phuong_thuc_thanh_toan'
            )
            ->orderBy('gh.id')
            ->get()
            ->keyBy('giao_hang_id');

        $dongGiaoHang = [];

        foreach ($cacDonGiao as $don) {

            $dongGiaoHang[$don->giao_hang_id] = [
                'don_hang_id' => (int) $don->don_hang_id,
                'giao_hang_id' => (int) $don->giao_hang_id,
                'ma_don_hang' => $don->ma_don_hang,
                'phuong_thuc' => $don->phuong_thuc_thanh_toan,
                'nguon' => 'Giao hàng',
                'tien_thu' => 0,
                'tien_hoan' => 0,
                'tien_phai_nop' => 0,
                'giao_dich' => [],
                'canh_bao' => [],
                'so_cod' => 0,
            ];
        }

        // 2. Chi lay giao dich tien mat thanh cong.
        // Khong lay tien chuyen khoan SePay.

        $giaoDich = DB::table('thanhtoan as tt')
            ->join(
                'donhang as dh',
                'dh.id',
                '=',
                'tt.don_hang_id'
            )
            ->where('tt.trang_thai', 'thanh_cong')
            ->whereIn(
                'tt.phuong_thuc',
                ['cod', 'tien_mat']
            )
            ->where(function ($query) use ($tuNgay, $denNgay) {

                $query->where(function ($q) use ($tuNgay, $denNgay) {

                    $q->where('tt.ngay_thanh_toan', '>=', $tuNgay)
                        ->where('tt.ngay_thanh_toan', '<', $denNgay);

                })->orWhere(function ($q) use ($tuNgay, $denNgay) {

                    // Giao dich cu thieu ngay thanh toan
                    // phai hien canh bao de kiem tra.

                    $q->whereNull('tt.ngay_thanh_toan')
                        ->where('tt.created_at', '>=', $tuNgay)
                        ->where('tt.created_at', '<', $denNgay);
                });
            })
            ->select(
                'tt.*',
                'dh.ma_don_hang'
            )
            ->orderBy('tt.id')
            ->get();

        foreach ($giaoDich as $gd) {

            if (
                !$gd->nguoi_xac_nhan_id
                || !$gd->ngay_thanh_toan
            ) {
                $ketQua['canh_bao'][] =
                    $gd->ma_giao_dich
                    . ': Thiếu người xác nhận hoặc ngày thanh toán.';

                continue;
            }

            $nhanVienId = (int) $gd->nguoi_xac_nhan_id;

            // 3. Nhan dien giao dich tai quay,
            // thu cong no va hoan tien.

            $nguonTienMat = $this->nguonTienMat($gd);

            if ($nguonTienMat !== null) {

                $dong = $this->taoDongTienMat(
                    $gd,
                    $nguonTienMat
                );

                $this->congTien($dong, $gd);

                $this->themDong(
                    $ketQua['tien_mat'],
                    $nhanVienId,
                    $dong
                );

                continue;
            }

            // 4. Nhan dien giao dich cua lan giao hang.

            $maThamChieu = (string) $gd->ma_tham_chieu;

            if (preg_match(
                '/^GH_([1-9][0-9]*)$/D',
                $maThamChieu,
                $matches
            )) {

                $giaoHangId = (int) $matches[1];

                $donGiao = $cacDonGiao->get($giaoHangId);

                if (
                    !$donGiao
                    || (int) $donGiao->don_hang_id
                        !== (int) $gd->don_hang_id
                    || (int) $donGiao->nhan_vien_giao_id
                        !== $nhanVienId
                ) {

                    $ketQua['canh_bao'][] =
                        $gd->ma_giao_dich
                        . ': Không khớp đơn giao, tài xế hoặc ngày giao.';

                    continue;
                }

                $dong = &$dongGiaoHang[$giaoHangId];

                if ($gd->phuong_thuc === 'cod') {

                    if ($gd->loai_giao_dich !== 'thanh_toan') {

                        $dong['canh_bao'][] =
                            'Loại giao dịch COD không hợp lệ.';

                    } else {

                        $dong['so_cod']++;
                    }
                }

                $this->congTien($dong, $gd);

                unset($dong);

                continue;
            }

            // 5. Giao dich cu khong du thong tin nguon.
            // Khong tu dong tinh vao so tien phai nop.

            $dong = $this->taoDongTienMat(
                $gd,
                'Chưa xác định nguồn'
            );

            $dong['canh_bao'][] =
                'Chưa xác định được nguồn giao dịch tiền mặt.';

            $this->congTien($dong, $gd);

            $this->themDong(
                $ketQua['tien_mat'],
                $nhanVienId,
                $dong
            );
        }

        // 6. Kiem tra giao dich COD cua cac don giao.

        foreach ($cacDonGiao as $don) {

            $dong = $dongGiaoHang[$don->giao_hang_id];

            if (
                $don->phuong_thuc_thanh_toan === 'cod'
                && $dong['so_cod'] !== 1
            ) {

                $dong['canh_bao'][] =
                    'Đơn COD phải có đúng một giao dịch thu COD.';
            }

            if (
                $don->phuong_thuc_thanh_toan === 'chuyen_khoan'
                && $dong['so_cod'] !== 0
            ) {

                $dong['canh_bao'][] =
                    'Đơn chuyển khoản có giao dịch COD bất thường.';
            }

            if (!in_array(
                $don->phuong_thuc_thanh_toan,
                ['cod', 'chuyen_khoan'],
                true
            )) {

                $dong['canh_bao'][] =
                    'Phương thức thanh toán không hợp lệ.';
            }

            unset($dong['so_cod']);

            $this->themDong(
                $ketQua['giao_hang'],
                (int) $don->nhan_vien_giao_id,
                $dong
            );
        }

        // 7. Tong hop theo nhan vien.
        // Mot don co nhieu giao dich chi tinh la mot don.

        foreach (['giao_hang', 'tien_mat'] as $loai) {

            foreach ($ketQua[$loai] as &$thongKe) {

                $thongKe['so_don'] = count(
                    array_unique(
                        array_column(
                            $thongKe['chi_tiet'],
                            'don_hang_id'
                        )
                    )
                );

                $thongKe['tien_phai_nop'] =
                    $thongKe['tong_thu']
                    - $thongKe['tong_hoan'];

                $thongKe['canh_bao'] = array_values(
                    array_unique($thongKe['canh_bao'])
                );
            }

            unset($thongKe);
        }

        $ketQua['canh_bao'] = array_values(
            array_unique($ketQua['canh_bao'])
        );

        return $ketQua;
    }

    private function nguonTienMat(object $gd): ?string
    {
        $maGiaoDich = (string) $gd->ma_giao_dich;

        // Giao dich tu POS.

        if (
            str_starts_with(
                (string) $gd->ma_don_hang,
                'POS-'
            )
            && str_starts_with($maGiaoDich, 'TT-')
        ) {
            return 'POS tại quầy';
        }

        // Thu cong no bang tien mat.

        if (
            str_starts_with($maGiaoDich, 'CN-')
            && $gd->phuong_thuc === 'tien_mat'
            && $gd->loai_giao_dich === 'thanh_toan'
        ) {
            return 'Thu công nợ';
        }

        // Hoan tien tai cua hang.

        if (
            str_starts_with($maGiaoDich, 'HT-')
            && $gd->loai_giao_dich === 'hoan_tien'
        ) {
            return 'Hoàn tiền tại cửa hàng';
        }

        return null;
    }

    private function taoDongTienMat(
        object $gd,
        string $nguon
    ): array {
        return [
            'don_hang_id' => (int) $gd->don_hang_id,
            'giao_hang_id' => null,
            'ma_don_hang' => $gd->ma_don_hang,
            'phuong_thuc' => $gd->phuong_thuc,
            'nguon' => $nguon,
            'tien_thu' => 0,
            'tien_hoan' => 0,
            'tien_phai_nop' => 0,
            'giao_dich' => [],
            'canh_bao' => [],
        ];
    }

    private function congTien(array &$dong, object $gd): void
    {
        $dong['giao_dich'][] = [
            'id' => (int) $gd->id,
            'ma_giao_dich' => $gd->ma_giao_dich,
        ];

        $soTien = (float) $gd->so_tien;

        if (
            !is_finite($soTien)
            || $soTien < 0
            || floor($soTien) != $soTien
        ) {

            $dong['canh_bao'][] =
                'Số tiền giao dịch không hợp lệ.';

            return;
        }

        if ($gd->loai_giao_dich === 'thanh_toan') {

            $dong['tien_thu'] += (int) $soTien;

        } elseif ($gd->loai_giao_dich === 'hoan_tien') {

            $dong['tien_hoan'] += (int) $soTien;

        } else {

            $dong['canh_bao'][] =
                'Loại giao dịch không hợp lệ.';
        }

        $dong['tien_phai_nop'] =
            $dong['tien_thu'] - $dong['tien_hoan'];
    }

    private function themDong(
        array &$danhSach,
        int $nhanVienId,
        array $dong
    ): void {
        if (!isset($danhSach[$nhanVienId])) {

            $danhSach[$nhanVienId] = $this->thongKeRong();
        }

        $thongKe = &$danhSach[$nhanVienId];

        $thongKe['chi_tiet'][] = $dong;

        if (!empty($dong['canh_bao'])) {

            foreach ($dong['canh_bao'] as $loi) {

                $thongKe['canh_bao'][] =
                    $dong['ma_don_hang'] . ': ' . $loi;
            }

        } else {

            $thongKe['tong_thu'] += $dong['tien_thu'];
            $thongKe['tong_hoan'] += $dong['tien_hoan'];
        }

        unset($thongKe);
    }
}