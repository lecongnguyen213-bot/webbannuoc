<?php

namespace App\Services\ThanhToan;

use App\Services\QuyTacDuyetService;
use App\Http\Controllers\QuanLy\DonHangController;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class XuLyThanhToanOnlineSePayService
{
    public function __construct(
        private XuLyWebhookSePayService $xuLyCu,
        private HetHanThanhToanService $hetHan,
        private QuyTacDuyetService $quyTacDuyet
    ) {
    }

    /**
     * Tiep nhan giao dich SePay.
     */
    public function xuLy(array $duLieu): array
    {
        $maDon = $this->layMaDonHang(
            (string) $duLieu['content']
        );

        $donHang = $maDon
            ? DB::table('donhang')
                ->where('ma_don_hang', $maDon)
                ->first()
            : null;

        // Giu quy trinh COD, POS va giao dich khong ro don.
        if (
            !$donHang
            || $donHang->phuong_thuc_thanh_toan
                !== 'chuyen_khoan'
            || str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            )
        ) {
            return $this->xuLyCu->xuLy($duLieu);
        }

        $sepayId = (int) $duLieu['id'];

        try {

            $ketQua = DB::transaction(function () use (
                $duLieu,
                $donHang,
                $sepayId
            ) {

                // Khoa khach hang va don hang.
                DB::table('users')
                    ->where('id', $donHang->khach_hang_id)
                    ->lockForUpdate()
                    ->first();

                $don = DB::table('donhang')
                    ->where('id', $donHang->id)
                    ->lockForUpdate()
                    ->first();

                if (!$don) {
                    throw new RuntimeException(
                        'Không tìm thấy đơn hàng.'
                    );
                }

                // Kiem tra giao dich da ton tai.
                $daTonTai = DB::table('giaodich_sepay')
                    ->where('sepay_id', $sepayId)
                    ->first();

                if ($daTonTai) {
                    return $this->ketQua(
                        'da_tiep_nhan',
                        'Giao dịch đã được tiếp nhận trước đó.',
                        (int) $don->id
                    );
                }

                $soTien = (string) $duLieu['transferAmount'];

                // Luu giao dich ngan hang truoc khi doi soat.
                $giaoDichId = DB::table('giaodich_sepay')
                    ->insertGetId([
                        'sepay_id' => $sepayId,

                        'don_hang_id' => $don->id,

                        'so_tien' => $soTien,

                        'noi_dung' =>
                            trim((string) $duLieu['content']),

                        'ma_tham_chieu' =>
                            $duLieu['referenceCode'] ?? null,

                        'trang_thai' => 'cho_doi_soat',

                        'created_at' => now(),

                        'updated_at' => now(),
                    ]);

                $tienNhan = $this->soTienNguyen(
                    $soTien
                );

                if ($tienNhan === null || $tienNhan <= 0) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $soTien,
                        'Số tiền giao dịch không hợp lệ để tự động đối soát.'
                    );
                }

                // Don da huy: khong khoi phuc don.
                if ($don->trang_thai === 'da_huy') {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Khách chuyển tiền cho đơn đã hủy.'
                    );
                }

                // Don da thanh toan: ghi nhan khoan chuyen them.
                if (
                    $don->trang_thai_thanh_toan
                        === 'da_thanh_toan'
                ) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Phát sinh chuyển khoản thêm sau khi đơn đã thanh toán.'
                    );
                }

                // Chi chap nhan don dang cho xac nhan.
                if (
                    $don->trang_thai !== 'cho_xac_nhan'
                    || $don->trang_thai_thanh_toan
                        !== 'chua_thanh_toan'
                ) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Trạng thái đơn không đủ điều kiện tự động thanh toán.'
                    );
                }

                // Kiem tra thoi han.
                if ($this->hetHan->daHetHan($don)) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Giao dịch được tiếp nhận sau thời hạn thanh toán.'
                    );
                }

                // Lay yeu cau thanh toan ban dau.
                $cacThanhToan = DB::table('thanhtoan')
                    ->where('don_hang_id', $don->id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('phuong_thuc', 'chuyen_khoan')
                    ->lockForUpdate()
                    ->get();

                if ($cacThanhToan->count() !== 1) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Số lượng yêu cầu thanh toán không hợp lệ.'
                    );
                }

                $thanhToan = $cacThanhToan->first();

                if ($thanhToan->trang_thai !== 'cho_xu_ly') {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Yêu cầu thanh toán không còn hiệu lực.'
                    );
                }

                $tienDonMoi = $this->soTienNguyen(
                    $don->tong_tien
                );

                $tienYeuCau = $this->soTienNguyen(
                    $don->sepay_tong_yeu_cau
                    ?? $thanhToan->so_tien
                );

                if (
                    $tienDonMoi === null
                    || $tienYeuCau === null
                    || $tienYeuCau <= 0
                    || $tienDonMoi > $tienYeuCau
                ) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Giá trị yêu cầu thanh toán cần kiểm tra thủ công.'
                    );
                }

                // Luu nguyen so tien yeu cau ban dau.
                DB::table('donhang')
                    ->where('id', $don->id)
                    ->update([
                        'sepay_tong_yeu_cau' => $tienYeuCau,
                    ]);

                // Neu don dang co bat thuong thi khong tu dong tat toan.
                $canKiemTra = DB::table('giaodich_sepay')
                    ->where('don_hang_id', $don->id)
                    ->where('id', '<>', $giaoDichId)
                    ->where('so_tien_doi_soat', '>', 0)
                    ->exists();

                if ($canKiemTra) {
                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Đơn đang có giao dịch cần đối soát thủ công.'
                    );
                }

                // Cong don cac khoan da nhan hop le.
                $daApDung = (int) DB::table('giaodich_sepay')
                    ->where('don_hang_id', $don->id)
                    ->where('id', '<>', $giaoDichId)
                    ->where('trang_thai', 'cho_doi_soat')
                    ->sum('so_tien_ap_dung');

                $conThieu = max(
                    0,
                    $tienYeuCau - $daApDung
                );

                $apDungLanNay = min(
                    $tienNhan,
                    $conThieu
                );

                $tienDu = max(
                    0,
                    $tienNhan - $apDungLanNay
                );

                // Truong hop chuyen thieu.
                if ($daApDung + $apDungLanNay < $tienYeuCau) {

                    DB::table('giaodich_sepay')
                        ->where('id', $giaoDichId)
                        ->update([
                            'so_tien_ap_dung' => $apDungLanNay,

                            'ly_do' =>
                                'Đã nhận thanh toán một phần, chờ chuyển bổ sung.',

                            'updated_at' => now(),
                        ]);

                    return $this->ketQua(
                        'chuyen_thieu',
                        'Đã ghi nhận một phần tiền thanh toán.',
                        (int) $don->id
                    );
                }

                // Da nhan du tien: kiem tra cong no cu.
                $phanBo = $this->layPhanBoCongNo(
                    (int) $don->khach_hang_id,
                    (int) $don->id
                );

                $tongNoCu = $phanBo === null
                    ? null
                    : array_sum(
                        array_column($phanBo, 'so_tien')
                    );

                // Neu cong no da thay doi thi doi soat thu cong.
                if (
                    $tongNoCu === null
                    || $tienDonMoi + $tongNoCu
                        !== $tienYeuCau
                ) {
                    $this->hetHan
                        ->chuyenTienTamGiuSangDoiSoat(
                            (int) $don->id
                        );

                    return $this->canDoiSoat(
                        $giaoDichId,
                        (int) $don->id,
                        $tienNhan,
                        'Công nợ đã thay đổi so với yêu cầu thanh toán ban đầu.'
                    );
                }

                $now = now();

                // Ghi nhan tien don moi vao thanhtoan.
                DB::table('thanhtoan')
                    ->where('id', $thanhToan->id)
                    ->update([
                        'so_tien' => $tienDonMoi,

                        'trang_thai' => 'thanh_cong',

                        'ma_tham_chieu' =>
                            $duLieu['referenceCode'] ?? null,

                        'ngay_thanh_toan' => $now,

                        'updated_at' => $now,
                    ]);

                // Tat toan cac khoan cong no cu.
                foreach ($phanBo as $khoanNo) {

                    if ($khoanNo['so_tien'] > 0) {

                        DB::table('thanhtoan')->insert([
                            'ma_giao_dich' =>
                                'CNSEPAY' . $sepayId
                                . 'N'
                                . $khoanNo['cong_no_id'],

                            'don_hang_id' =>
                                $khoanNo['don_hang_id'],

                            'loai_giao_dich' => 'thanh_toan',

                            'phuong_thuc' => 'chuyen_khoan',

                            'so_tien' =>
                                $khoanNo['so_tien'],

                            'trang_thai' => 'thanh_cong',

                            'ma_tham_chieu' =>
                                $duLieu['referenceCode'] ?? null,

                            'nguoi_xac_nhan_id' => null,

                            'ngay_thanh_toan' => $now,

                            'ghi_chu' =>
                                'Thanh toán công nợ cùng đơn '
                                . $don->ma_don_hang,

                            'created_at' => $now,

                            'updated_at' => $now,
                        ]);
                    }

                    DB::table('congno')
                        ->where(
                            'id',
                            $khoanNo['cong_no_id']
                        )
                        ->update([
                            'trang_thai' => 'da_thanh_toan',

                            'updated_at' => $now,
                        ]);

                    DB::table('donhang')
                        ->where(
                            'id',
                            $khoanNo['don_hang_id']
                        )
                        ->update([
                            'trang_thai_thanh_toan' =>
                                'da_thanh_toan',

                            'updated_at' => $now,
                        ]);
                }

                // Danh dau cac khoan chuyen thieu truoc do
                // da duoc tat toan.
                DB::table('giaodich_sepay')
                    ->where('don_hang_id', $don->id)
                    ->where('id', '<>', $giaoDichId)
                    ->where('trang_thai', 'cho_doi_soat')
                    ->where('so_tien_ap_dung', '>', 0)
                    ->update([
                        'trang_thai' => 'da_ghi_nhan',

                        'ly_do' => 'Đã tất toán đơn hàng.',

                        'updated_at' => $now,
                    ]);

                // Ghi nhan giao dich cuoi cung.
                DB::table('giaodich_sepay')
                    ->where('id', $giaoDichId)
                    ->update([
                        'so_tien_ap_dung' => $apDungLanNay,

                        'so_tien_doi_soat' => $tienDu,

                        'trang_thai' => $tienDu > 0
                            ? 'can_kiem_tra'
                            : 'da_ghi_nhan',

                        'ly_do' => $tienDu > 0
                            ? 'Đã thanh toán đủ, phần tiền dư chờ admin đối soát.'
                            : 'Đã xác nhận thanh toán đủ.',

                        'updated_at' => $now,
                    ]);

                // Xac nhan trang thai thanh toan.
                $duLieuCapNhat = [
                    'trang_thai_thanh_toan' =>
                        'da_thanh_toan',

                    'updated_at' => $now,
                ];

                // Khong cong no cu vao nguong tu duyet.
                if (
                    $this->quyTacDuyet->donHangTuDuyet(
                        $tienDonMoi
                    )
                ) {
                    $duLieuCapNhat['trang_thai'] =
                        'da_xac_nhan';

                    $duLieuCapNhat['ngay_xac_nhan'] = $now;

                    $duLieuCapNhat[
                        'nhan_vien_xac_nhan_id'
                    ] = null;
                }

                DB::table('donhang')
                    ->where('id', $don->id)
                    ->update($duLieuCapNhat);

                // Giu co che email hien tai.
                app(EmailXacNhanDonHangService::class)
                    ->taoYeuCauGui((int) $don->id);

                return $this->ketQua(
                    $tienDu > 0
                        ? 'chuyen_du'
                        : 'da_ghi_nhan',

                    $tienDu > 0
                        ? 'Thanh toán thành công, phần dư chờ đối soát.'
                        : 'Thanh toán thành công.',

                    (int) $don->id
                );

            }, 3);

        } catch (UniqueConstraintViolationException $exception) {

            // Kiem tra trung SePay ID.
            if (
                DB::table('giaodich_sepay')
                    ->where('sepay_id', $sepayId)
                    ->exists()
            ) {
                return $this->ketQua(
                    'da_tiep_nhan',
                    'Giao dịch đã được tiếp nhận trước đó.',
                    (int) $donHang->id
                );
            }

            throw $exception;
        }

        // Xu ly chuan bi sau khi transaction thanh cong.
        if (
            in_array(
                $ketQua['trang_thai'],
                ['da_ghi_nhan', 'chuyen_du'],
                true
            )
        ) {
            try {

                $canChuanBi = DB::table('donhang')
                    ->where('id', $donHang->id)
                    ->where('trang_thai', 'da_xac_nhan')
                    ->where(
                        'trang_thai_thanh_toan',
                        'da_thanh_toan'
                    )
                    ->exists();

                if ($canChuanBi) {

                    $xuLy = DonHangController::tuDongChuanBi(
                        (int) $donHang->id
                    );

                    $trangThai = is_array($xuLy)
                        ? ($xuLy['trangthai'] ?? null)
                        : $xuLy;

                    if ($trangThai !== 'thanh_cong') {
                        Log::warning(
                            'Don SePay da thanh toan nhung chua chuan bi',
                            [
                                'don_hang_id' => $donHang->id,
                                'ket_qua' => $xuLy,
                            ]
                        );
                    }
                }

            } catch (Throwable $exception) {

                // Khong dao nguoc giao dich da ghi nhan.
                report($exception);
            }
        }

        return $ketQua;
    }

    /**
     * Tinh va khoa cac khoan cong no cu.
     */
    private function layPhanBoCongNo(
        int $khachHangId,
        int $donHangId
    ): ?array {

        $cacKhoanNo = DB::table('congno')
            ->where('khach_hang_id', $khachHangId)
            ->where('don_hang_id', '<>', $donHangId)
            ->whereIn(
                'trang_thai',
                ['cho_duyet', 'dang_no']
            )
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $phanBo = [];

        foreach ($cacKhoanNo as $khoanNo) {

            $phaiThu = $this->soTienNguyen(
                $khoanNo->tong_phai_thu
            );

            if ($phaiThu === null) {
                return null;
            }

            $giaoDich = DB::table('thanhtoan')
                ->where(
                    'don_hang_id',
                    $khoanNo->don_hang_id
                )
                ->where('trang_thai', 'thanh_cong')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $daThu = 0;

            foreach ($giaoDich as $dong) {

                $tien = $this->soTienNguyen(
                    $dong->so_tien
                );

                if ($tien === null) {
                    return null;
                }

                if (
                    $dong->loai_giao_dich === 'thanh_toan'
                ) {
                    $daThu += $tien;
                } elseif (
                    $dong->loai_giao_dich === 'hoan_tien'
                ) {
                    $daThu -= $tien;
                }
            }

            $phanBo[] = [
                'cong_no_id' => (int) $khoanNo->id,

                'don_hang_id' =>
                    (int) $khoanNo->don_hang_id,

                'so_tien' => max(
                    0,
                    $phaiThu - $daThu
                ),
            ];
        }

        return $phanBo;
    }

    /**
     * Ghi nhan giao dich can doi soat thu cong.
     */
    private function canDoiSoat(
        int $giaoDichId,
        int $donHangId,
        int|float|string $soTien,
        string $lyDo
    ): array {

        DB::table('giaodich_sepay')
            ->where('id', $giaoDichId)
            ->update([
                'don_hang_id' => $donHangId,

                'so_tien_ap_dung' => 0,

                'so_tien_doi_soat' => $soTien,

                'trang_thai' => 'can_kiem_tra',

                'ly_do' => $lyDo,

                'updated_at' => now(),
            ]);

        return $this->ketQua(
            'can_kiem_tra',
            $lyDo,
            $donHangId
        );
    }

    /**
     * Nhan dien ma don hang.
     */
    private function layMaDonHang(
        string $noiDung
    ): ?string {

        preg_match_all(
            '/(?<![A-Z0-9])(?:MDH[0-9]{6}[A-Z0-9]{10}|DH[0-9]+)(?![A-Z0-9])/',
            strtoupper(trim($noiDung)),
            $ketQua
        );

        $cacMa = array_values(
            array_unique($ketQua[0] ?? [])
        );

        return count($cacMa) === 1
            ? $cacMa[0]
            : null;
    }

    /**
     * Kiem tra so tien VND nguyen.
     */
    private function soTienNguyen(
        mixed $giaTri
    ): ?int {

        $giaTri = trim((string) $giaTri);

        if (
            !preg_match(
                '/^\d{1,13}(?:\.0{1,2})?$/',
                $giaTri
            )
        ) {
            return null;
        }

        return (int) $giaTri;
    }

    /**
     * Tao ket qua webhook.
     */
    private function ketQua(
        string $trangThai,
        string $thongBao,
        int $donHangId
    ): array {

        return [
            'success' => true,

            'trang_thai' => $trangThai,

            'message' => $thongBao,

            'don_hang_id' => $donHangId,
        ];
    }
}