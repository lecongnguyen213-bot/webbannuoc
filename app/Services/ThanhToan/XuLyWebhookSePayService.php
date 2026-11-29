<?php

namespace App\Services\ThanhToan;

use App\Services\QuyTacDuyetService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class XuLyWebhookSePayService
{
    public function xuLy(array $duLieu): array
    {
        $sepayId = (int) $duLieu['id'];
        $soTien = (string) $duLieu['transferAmount'];
        $noiDung = trim((string) $duLieu['content']);

        $maThamChieu = isset($duLieu['referenceCode'])
            ? trim((string) $duLieu['referenceCode'])
            : null;

        $maDonHang = $this->layMaDonHang($noiDung);

        try {
            $ketQua = DB::transaction(function () use ($sepayId, $soTien, $noiDung, $maThamChieu, $maDonHang): array {
                // 1. Chong tiep nhan trung giao dich.
                $daTonTai = DB::table('giaodich_sepay')
                    ->where('sepay_id', $sepayId)
                    ->lockForUpdate()
                    ->first();

                if ($daTonTai) {
                    return $this->ketQuaDaTiepNhan();
                }

                $giaoDichId = DB::table('giaodich_sepay')
                    ->insertGetId([
                        'sepay_id' => $sepayId,
                        'don_hang_id' => null,
                        'so_tien' => $soTien,
                        'noi_dung' => $noiDung,
                        'ma_tham_chieu' => $maThamChieu ?: null,
                        'trang_thai' => 'cho_doi_soat',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                $canKiemTra = function (string $lyDo, ?int $donHangId = null) use ($giaoDichId): array {
                    DB::table('giaodich_sepay')
                        ->where('id', $giaoDichId)
                        ->update([
                            'don_hang_id' => $donHangId,
                            'trang_thai' => 'can_kiem_tra',
                            'ly_do' => $lyDo,
                            'updated_at' => now(),
                        ]);

                    return [
                        'success' => true,
                        'trang_thai' => 'can_kiem_tra',
                        'message' => $lyDo,
                    ];
                };

                // 2. Xac dinh don hang tu noi dung QR.
                if ($maDonHang === null) {
                    return $canKiemTra(
                        'Không xác định được duy nhất mã đơn hàng.'
                    );
                }

                $donHang = DB::table('donhang')
                    ->where('ma_don_hang', $maDonHang)
                    ->lockForUpdate()
                    ->first();

                if (!$donHang) {
                    return $canKiemTra(
                        'Không tìm thấy đơn hàng tương ứng.'
                    );
                }

                $donHangId = (int) $donHang->id;
                $tienNhan = $this->soTienNguyen($soTien);

                if ($tienNhan === null || $tienNhan <= 0) {
                    return $canKiemTra(
                        'Số tiền SePay không hợp lệ.',
                        $donHangId
                    );
                }

                // 3. Chon nhanh xu ly theo don hang.
                if (
                    $donHang->phuong_thuc_thanh_toan === 'cod'
                    && $donHang->trang_thai === 'da_giao'
                    && $donHang->trang_thai_thanh_toan
                    === 'chua_thanh_toan'
                ) {
                    return $this->thuCongNoQuaSePay(
                        $donHang,
                        $giaoDichId,
                        $sepayId,
                        $tienNhan,
                        $maThamChieu,
                        $canKiemTra
                    );
                }

                if (
                    $donHang->phuong_thuc_thanh_toan
                    === 'chuyen_khoan'
                    && $donHang->trang_thai_thanh_toan
                    === 'chua_thanh_toan'
                    && $donHang->trang_thai !== 'da_huy'
                ) {
                    return $this->thanhToanDonMoi(
                        $donHang,
                        $giaoDichId,
                        $sepayId,
                        $tienNhan,
                        $maThamChieu,
                        $canKiemTra
                    );
                }

                return $canKiemTra(
                    'Đơn hàng không thuộc trường hợp được tự động đối soát.',
                    $donHangId
                );
            }, 3);

            // Chi xuat kho sau khi SePay da ghi nhan va don duoc tu duyet.
            if (($ketQua['trang_thai'] ?? null) === 'da_ghi_nhan'
                && !empty($ketQua['don_hang_id'])) {
                $idDonHang = (int) $ketQua['don_hang_id'];
                if (DB::table('donhang')->where('id', $idDonHang)
                    ->where('trang_thai', 'da_xac_nhan')->exists()) {
                    $xuLy = \App\Http\Controllers\QuanLy\DonHangController::tuDongChuanBi($idDonHang);
                    if ((is_array($xuLy) ? $xuLy['trangthai'] : $xuLy) !== 'thanh_cong') {
                        \Log::warning('Don SePay chua xuat kho', ['don_hang_id' => $idDonHang, 'ket_qua' => $xuLy]);
                    }
                }
            }

            return $ketQua;

        } catch (QueryException $e) {
            $maLoi = (string) ($e->errorInfo[1] ?? '');

            if ($maLoi === '1062') {
                $daTonTai = DB::table('giaodich_sepay')
                    ->where('sepay_id', $sepayId)
                    ->first();

                if ($daTonTai) {
                    return $this->ketQuaDaTiepNhan();
                }
            }

            throw $e;
        }
    }

    /**
     * Thu cong no tu QR email nhac no.
     */
    private function thuCongNoQuaSePay(
        object $donHang,
        int $giaoDichId,
        int $sepayId,
        int $tienNhan,
        ?string $maThamChieu,
        callable $canKiemTra
    ): array {
        $donHangId = (int) $donHang->id;
        // Kiem tra giao dich SePay da ghi nhan cho don.
        $daCoSePay = DB::table('giaodich_sepay')
            ->where('don_hang_id', $donHangId)
            ->where('id', '<>', $giaoDichId)
            ->where('trang_thai', 'da_ghi_nhan')
            ->exists();

        if ($daCoSePay) {
            return $canKiemTra(
                'Đơn hàng đã có giao dịch SePay thành công.',
                $donHangId
            );
        }
        // 1. Tim khoan no dang mo cua don COD.
        $congNo = DB::table('congno')
            ->where('don_hang_id', $donHangId)
            ->where('khach_hang_id', $donHang->khach_hang_id)
            ->where('trang_thai', 'dang_no')
            ->lockForUpdate()
            ->first();

        if (!$congNo) {
            return $canKiemTra(
                'Đơn COD không có công nợ đã duyệt đang mở.',
                $donHangId
            );
        }

        // 2. Tinh so tien da thu va da hoan.
        $cacThanhToan = DB::table('thanhtoan')
            ->where('don_hang_id', $donHangId)
            ->where('trang_thai', 'thanh_cong')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $daThu = $this->tinhTienDaThu($cacThanhToan);

        $tongPhaiThu = $this->soTienNguyen(
            $congNo->tong_phai_thu
        );

        if ($daThu === null || $tongPhaiThu === null) {
            return $canKiemTra(
                'Dữ liệu công nợ không hợp lệ.',
                $donHangId
            );
        }

        $conNo = max(0, $tongPhaiThu - $daThu);

        // 3. Chi tu dong thu khi nhan du tien.
        if ($conNo <= 0 || $tienNhan !== $conNo) {
            return $canKiemTra(
                'Số tiền nhận không khớp công nợ còn lại.',
                $donHangId
            );
        }

        // 4. Ghi nhan tien thu cong no.
        DB::table('thanhtoan')->insert([
            'ma_giao_dich' => 'CNSEPAY' . $sepayId,
            'don_hang_id' => $donHangId,
            'loai_giao_dich' => 'thanh_toan',
            'phuong_thuc' => 'chuyen_khoan',
            'so_tien' => $tienNhan,
            'trang_thai' => 'thanh_cong',
            'ma_tham_chieu' => $maThamChieu ?: null,
            'nguoi_xac_nhan_id' => null,
            'ngay_thanh_toan' => now(),
            'ghi_chu' => 'Thu công nợ qua QR email SePay',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Tat toan cong no va thanh toan don.
        DB::table('congno')
            ->where('id', $congNo->id)
            ->update([
                'trang_thai' => 'da_thanh_toan',
                'updated_at' => now(),
            ]);

        DB::table('donhang')
            ->where('id', $donHangId)
            ->update([
                'trang_thai_thanh_toan' => 'da_thanh_toan',
                'updated_at' => now(),
            ]);

        // 6. Hoan tat doi soat SePay.
        $this->hoanTatSePay($giaoDichId, $donHangId);

        return [
            'success' => true,
            'trang_thai' => 'da_ghi_nhan',
            'message' => 'Đã tất toán công nợ qua SePay.',
            'don_hang_id' => $donHangId,
        ];
    }

    /**
     * Thanh toan don moi kem toan bo cong no cu.
     */
    private function thanhToanDonMoi(
        object $donHang,
        int $giaoDichId,
        int $sepayId,
        int $tienNhan,
        ?string $maThamChieu,
        callable $canKiemTra
    ): array {
        $donHangId = (int) $donHang->id;

        // 1. Chong ghi nhan SePay trung cho don.
        $daCoSePay = DB::table('giaodich_sepay')
            ->where('don_hang_id', $donHangId)
            ->where('id', '<>', $giaoDichId)
            ->where('trang_thai', 'da_ghi_nhan')
            ->exists();

        if ($daCoSePay) {
            return $canKiemTra(
                'Đơn hàng đã có giao dịch SePay thành công.',
                $donHangId
            );
        }

        // 2. Lay thanh toan dang cho.
        $cacThanhToan = DB::table('thanhtoan')
            ->where('don_hang_id', $donHangId)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($cacThanhToan->count() !== 1) {
            return $canKiemTra(
                'Số lượng giao dịch thanh toán không phù hợp.',
                $donHangId
            );
        }

        $thanhToan = $cacThanhToan->first();

        if (
            $thanhToan->loai_giao_dich !== 'thanh_toan'
            || $thanhToan->phuong_thuc !== 'chuyen_khoan'
            || $thanhToan->trang_thai !== 'cho_xu_ly'
        ) {
            return $canKiemTra(
                'Giao dịch thanh toán đang chờ không hợp lệ.',
                $donHangId
            );
        }

        $tienDonMoi = $this->soTienNguyen(
            $donHang->tong_tien
        );

        $tienYeuCau = $this->soTienNguyen(
            $thanhToan->so_tien
        );

        if (
            $tienDonMoi === null
            || $tienYeuCau === null
            || $tienNhan !== $tienYeuCau
            || $tienNhan < $tienDonMoi
        ) {
            return $canKiemTra(
                'Tiền SePay không khớp yêu cầu thanh toán.',
                $donHangId
            );
        }

        // 3. Truy van toan bo cong no cu.
        $cacKhoanNo = DB::table('congno')
            ->where('khach_hang_id', $donHang->khach_hang_id)
            ->whereIn('trang_thai', [
                'cho_duyet',
                'dang_no',
            ])
            ->where('don_hang_id', '<>', $donHangId)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $phanBo = [];
        $tongNoCu = 0;

        foreach ($cacKhoanNo as $khoanNo) {
            $giaoDichNo = DB::table('thanhtoan')
                ->where('don_hang_id', $khoanNo->don_hang_id)
                ->where('trang_thai', 'thanh_cong')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $daThu = $this->tinhTienDaThu($giaoDichNo);

            $phaiThu = $this->soTienNguyen(
                $khoanNo->tong_phai_thu
            );

            if ($daThu === null || $phaiThu === null) {
                return $canKiemTra(
                    'Dữ liệu thanh toán công nợ không hợp lệ.',
                    $donHangId
                );
            }

            $conNo = max(0, $phaiThu - $daThu);

            $phanBo[] = [
                'cong_no_id' => (int) $khoanNo->id,
                'don_hang_id' => (int) $khoanNo->don_hang_id,
                'so_tien' => $conNo,
            ];

            $tongNoCu += $conNo;
        }

        // 4. Doi chieu tien don moi va tong no cu.
        if ($tienDonMoi + $tongNoCu !== $tienNhan) {
            return $canKiemTra(
                'Tổng công nợ và tiền đơn mới không khớp.',
                $donHangId
            );
        }

        // 5. Ghi nhan rieng tien don moi.
        DB::table('thanhtoan')
            ->where('id', $thanhToan->id)
            ->update([
                'so_tien' => $tienDonMoi,
                'trang_thai' => 'thanh_cong',
                'ma_tham_chieu' => $maThamChieu ?: null,
                'ngay_thanh_toan' => now(),
                'updated_at' => now(),
            ]);

        // 6. Ghi nhan tien tra tung khoan no cu.
        foreach ($phanBo as $khoanNo) {
            if ($khoanNo['so_tien'] <= 0) {
                continue;
            }

            DB::table('thanhtoan')->insert([
                'ma_giao_dich' =>
                    'CNSEPAY' . $sepayId
                    . 'N' . $khoanNo['cong_no_id'],
                'don_hang_id' => $khoanNo['don_hang_id'],
                'loai_giao_dich' => 'thanh_toan',
                'phuong_thuc' => 'chuyen_khoan',
                'so_tien' => $khoanNo['so_tien'],
                'trang_thai' => 'thanh_cong',
                'ma_tham_chieu' => $maThamChieu ?: null,
                'nguoi_xac_nhan_id' => null,
                'ngay_thanh_toan' => now(),
                'ghi_chu' =>
                    'Thanh toán công nợ gộp với đơn '
                    . $donHang->ma_don_hang,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 7. Tat toan cac khoan no cu.
        foreach ($phanBo as $khoanNo) {
            DB::table('congno')
                ->where('id', $khoanNo['cong_no_id'])
                ->update([
                    'trang_thai' => 'da_thanh_toan',
                    'updated_at' => now(),
                ]);

            DB::table('donhang')
                ->where('id', $khoanNo['don_hang_id'])
                ->update([
                    'trang_thai_thanh_toan' => 'da_thanh_toan',
                    'updated_at' => now(),
                ]);
        }

        // 8. Xac nhan thanh toan don moi.
        DB::table('donhang')
            ->where('id', $donHangId)
            ->update([
                'trang_thai_thanh_toan' => 'da_thanh_toan',
                'updated_at' => now(),
            ]);

        $this->hoanTatSePay($giaoDichId, $donHangId);

        // 9. Tu duyet don nho sau khi SePay da doi soat du tien.
        // Chi duyet don moi; khong tinh cong no cu vao nguong duyet.
        if (
            $donHang->trang_thai === 'cho_xac_nhan'
            && app(QuyTacDuyetService::class)->donHangTuDuyet($tienDonMoi)
        ) {
            DB::table('donhang')
                ->where('id', $donHangId)
                ->where('trang_thai', 'cho_xac_nhan')
                ->where('trang_thai_thanh_toan', 'da_thanh_toan')
                ->update([
                    'trang_thai' => 'da_xac_nhan',
                    'nhan_vien_xac_nhan_id' => null,
                    'ngay_xac_nhan' => now(),
                    'updated_at' => now(),
                ]);
        }

        // 10. Giu nguyen co che gui email hien tai.
        app(EmailXacNhanDonHangService::class)
            ->taoYeuCauGui($donHangId);

        return [
            'success' => true,
            'trang_thai' => 'da_ghi_nhan',
            'message' => 'Đã xác nhận thanh toán thành công.',
            'don_hang_id' => $donHangId,
        ];
    }

    /**
     * Tinh tien da thu tu cac giao dich thanh cong.
     */
    private function tinhTienDaThu(
        iterable $cacGiaoDich
    ): ?int {
        $daThu = 0;

        foreach ($cacGiaoDich as $giaoDich) {
            $tien = $this->soTienNguyen(
                $giaoDich->so_tien
            );

            if ($tien === null) {
                return null;
            }

            if ($giaoDich->loai_giao_dich === 'thanh_toan') {
                $daThu += $tien;
            } elseif ($giaoDich->loai_giao_dich === 'hoan_tien') {
                $daThu -= $tien;
            }
        }

        return $daThu;
    }

    /**
     * Cap nhat nhat ky SePay thanh cong.
     */
    private function hoanTatSePay(
        int $giaoDichId,
        int $donHangId
    ): void {
        DB::table('giaodich_sepay')
            ->where('id', $giaoDichId)
            ->update([
                'don_hang_id' => $donHangId,
                'trang_thai' => 'da_ghi_nhan',
                'ly_do' => null,
                'updated_at' => now(),
            ]);
    }


    private function layMaDonHang(string $noiDung): ?string
    {
        // 1. Chuan hoa noi dung chuyen khoan.
        $noiDung = strtoupper(trim($noiDung));

        // 2. Nhan dien ma don dai va ma DH ngan.
        preg_match_all(
            '/(?<![A-Z0-9])(?:MDH[0-9]{6}[A-Z0-9]{10}|DH[0-9]+)(?![A-Z0-9])/',
            $noiDung,
            $ketQua
        );

        $cacMa = array_values(array_unique($ketQua[0] ?? []));

        // 3. Tu choi neu khong co hoac co nhieu ma khac nhau.
        if (count($cacMa) !== 1) {
            return null;
        }

        // 4. Chi chap nhan ma ton tai chinh xac trong database.
        $maDonHang = $cacMa[0];

        return DB::table('donhang')
            ->where('ma_don_hang', $maDonHang)
            ->exists()
            ? $maDonHang
            : null;
    }


    private function soTienNguyen(
        mixed $giaTri
    ): ?int {
        $giaTri = trim((string) $giaTri);

        if (!preg_match('/^\d+(?:\.0{1,2})?$/', $giaTri)) {
            return null;
        }

        $phanNguyen = ltrim(
            explode('.', $giaTri)[0],
            '0'
        );

        $phanNguyen = $phanNguyen === ''
            ? '0'
            : $phanNguyen;

        $gioiHan = (string) PHP_INT_MAX;

        if (
            strlen($phanNguyen) > strlen($gioiHan)
            || (
                strlen($phanNguyen) === strlen($gioiHan)
                && strcmp($phanNguyen, $gioiHan) > 0
            )
        ) {
            return null;
        }

        return (int) $phanNguyen;
    }

    private function ketQuaDaTiepNhan(): array
    {
        return [
            'success' => true,
            'trang_thai' => 'da_tiep_nhan',
            'message' =>
                'Giao dịch SePay đã được tiếp nhận trước đó.',
        ];
    }
}
