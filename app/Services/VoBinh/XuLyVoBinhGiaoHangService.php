<?php

namespace App\Services\VoBinh;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class XuLyVoBinhGiaoHangService
{
    public function __construct(
        private TonKhoVoBinhService $tonKhoVoBinh
    ) {
    }

    /**
     * Ghi nhận vỏ sau khi đã đối soát thanh toán.
     *
     * Phải được gọi trong transaction đang khóa đơn hàng.
     *
     * $cacNhom lấy từ kết quả tính lại vỏ đã xác thực,
     * không lấy trực tiếp từ request.
     */
    public function ghiNhan(
        object $donHang,
        object $giaoHang,
        array $cacNhom,
        int $nhanVienId
    ): void {
        if (DB::transactionLevel() < 1) {
            $this->baoLoi(
                'Phải xử lý giao dịch vỏ trong transaction.'
            );
        }

        $donHangId = (int) $donHang->id;
        $giaoHangId = (int) $giaoHang->id;
        $khachHangId = (int) $donHang->khach_hang_id;

        // Không ghi nhận giao dịch vỏ cho đơn đã hoàn tất.
// Việc xác nhận vỏ phải diễn ra trước khi cập nhật
// trạng thái đơn hàng thành da_giao.
        if ($donHang->trang_thai !== 'dang_giao') {
            $this->baoLoi(
                'Chỉ được ghi nhận vỏ khi đơn đang giao.'
            );
        }

        if ($giaoHang->trang_thai !== 'dang_giao') {
            $this->baoLoi(
                'Phiếu giao hàng không ở trạng thái đang giao.'
            );
        }

        if (
            $donHangId <= 0 ||
            $giaoHangId <= 0 ||
            $khachHangId <= 0 ||
            $nhanVienId <= 0 ||
            (int) $giaoHang->don_hang_id !== $donHangId
        ) {
            $this->baoLoi(
                'Thông tin đơn hàng hoặc nhân viên không hợp lệ.'
            );
        }

        if (
            DB::table('giaodichvobinh')
                ->where('don_hang_id', $donHangId)
                ->exists()
        ) {
            $this->baoLoi(
                'Đơn hàng đã có giao dịch vỏ. '
                . 'Không được ghi nhận lần thứ hai.'
            );
        }

        // Không cho ghi nhận nếu danh sách nhóm vỏ không hợp lệ.
        if (empty($cacNhom)) {
            $this->baoLoi(
                'Không có dữ liệu vỏ bình để ghi nhận.'
            );
        }

        // Chỉ chấp nhận các nhóm vỏ đã được tính toán.
        foreach ($cacNhom as $nhom) {
            if (
                !is_array($nhom) ||
                !array_key_exists('thuong_hieu', $nhom) ||
                !array_key_exists('so_binh', $nhom) ||
                !array_key_exists('so_vo_thuc_nhan', $nhom) ||
                !array_key_exists('so_vo_can_coc', $nhom) ||
                !array_key_exists('tien_coc_moi', $nhom)
            ) {
                $this->baoLoi(
                    'Thiếu dữ liệu xác nhận vỏ bình.'
                );
            }
        }

        $daXuLy = [];

        foreach ($cacNhom as $nhom) {
            $thuongHieu = trim(
                (string) ($nhom['thuong_hieu'] ?? '')
            );

            $maHang = mb_strtolower(
                $thuongHieu,
                'UTF-8'
            );

            // Không ép kiểu trực tiếp: chuỗi không hợp lệ
            // như "2abc" có thể bị PHP chuyển thành số 2.
            $soBinh = filter_var(
                $nhom['so_binh'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            $soTra = filter_var(
                $nhom['so_vo_thuc_nhan'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0]]
            );
            $soThieu = filter_var(
                $nhom['so_vo_can_coc'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0]]
            );
            $tienCocNhap = $nhom['tien_coc_moi'] ?? null;
            $tienCoc = is_numeric($tienCocNhap)
                ? (float) $tienCocNhap
                : -1.0;

            if (
                $maHang === '' ||
                isset($daXuLy[$maHang]) ||
                $soBinh === false ||
                $soTra === false ||
                $soThieu === false ||
                $soTra + $soThieu !== $soBinh ||
                !is_finite($tienCoc) ||
                $tienCoc < 0 ||
                round($tienCoc, 2) != $tienCoc ||
                ($soThieu === 0 && $tienCoc != 0)
            ) {
                $this->baoLoi(
                    'Dữ liệu vỏ thực nhận không hợp lệ.'
                );
            }

            $daXuLy[$maHang] = true;

            // Tìm các sản phẩm thuộc cùng thương hiệu.
            $sanPhams = DB::table('sanpham')
                ->where('co_vo_binh', 1)
                ->whereRaw(
                    'LOWER(TRIM(thuong_hieu)) = ?',
                    [$maHang]
                )
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($sanPhams->isEmpty()) {
                $this->baoLoi(
                    "Không tìm thấy thương hiệu {$thuongHieu}."
                );
            }

            // Giữ cách chọn sản phẩm đại diện như POS.
            $daiDienId = (int) $sanPhams->first()->id;
            $ids = $sanPhams->pluck('id')->all();

            $cacSoDu = DB::table('soduvobinh')
                ->where('khach_hang_id', $khachHangId)
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get();

            // Không tự gộp công nợ lịch sử bị phân tán
            // giữa nhiều sản phẩm cùng thương hiệu.
            foreach ($cacSoDu as $dong) {
                if (
                    (int) $dong->san_pham_id !== $daiDienId &&
                    (
                        (int) $dong->so_vo_dang_giu !== 0 ||
                        (float) $dong->so_du_tien_coc != 0
                    )
                ) {
                    $this->baoLoi(
                        "Cần đối chiếu số dư vỏ {$thuongHieu}."
                    );
                }
            }

            $soDu = $cacSoDu->firstWhere(
                'san_pham_id',
                $daiDienId
            );

            // Vỏ khách trả trong đơn này dùng để đổi
            // số bình vừa giao, không tự trả nợ cũ.
            $soVoMoi = (int) (
                $soDu->so_vo_dang_giu ?? 0
            ) + $soThieu;

            $tienCocMoi = (float) (
                $soDu->so_du_tien_coc ?? 0
            ) + $tienCoc;

            $now = now();

            if ($soDu) {
                DB::table('soduvobinh')
                    ->where('id', $soDu->id)
                    ->update([
                        'so_vo_dang_giu' => $soVoMoi,
                        'so_du_tien_coc' => $tienCocMoi,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('soduvobinh')->insert([
                    'khach_hang_id' => $khachHangId,
                    'san_pham_id' => $daiDienId,
                    'so_vo_dang_giu' => $soVoMoi,
                    'so_du_tien_coc' => $tienCocMoi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Ghi nhận toàn bộ vỏ giao cho khách.
            $giaoVoId = DB::table('giaodichvobinh')
                ->insertGetId([
                    'khach_hang_id' => $khachHangId,
                    'san_pham_id' => $daiDienId,
                    'don_hang_id' => $donHangId,
                    'giao_hang_id' => $giaoHangId,
                    'loai_giao_dich' => 'giao_vo',
                    'so_luong' => $soBinh,
                    'trang_thai' => 'da_xac_nhan',
                    'nguoi_xac_nhan_id' => $nhanVienId,
                    'ngay_xac_nhan' => $now,
                    'ghi_chu' =>
                        "Giao {$soBinh} vỏ {$thuongHieu} "
                        . "theo đơn #{$donHangId}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

            // Ghi nhận số vỏ thực tế thu hồi.
            if ($soTra > 0) {
                $thuHoiId = DB::table('giaodichvobinh')
                    ->insertGetId([
                        'khach_hang_id' => $khachHangId,
                        'san_pham_id' => $daiDienId,
                        'don_hang_id' => $donHangId,
                        'giao_hang_id' => $giaoHangId,
                        'loai_giao_dich' => 'thu_hoi_vo',
                        'so_luong' => $soTra,
                        'trang_thai' => 'da_xac_nhan',
                        'nguoi_xac_nhan_id' => $nhanVienId,
                        'ngay_xac_nhan' => $now,
                        'ghi_chu' =>
                            "Thu hồi {$soTra} vỏ {$thuongHieu} "
                            . "khi giao đơn #{$donHangId}",
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                // Tăng tồn vỏ rỗng theo thương hiệu.
                $this->tonKhoVoBinh->bienDong(
                    $thuongHieu,
                    'thu_hoi_khach',
                    $soTra,
                    'WEB-THU-HOI-VO-' . $thuHoiId,
                    $nhanVienId,
                    "Thu hồi vỏ từ đơn website #{$donHangId}"
                );
            }

            // Ghi nhận tiền cọc phát sinh.
            if ($tienCoc > 0) {
                DB::table('giaodichtiencoc')->insert([
                    'khach_hang_id' => $khachHangId,
                    'san_pham_id' => $daiDienId,
                    'giao_dich_vo_binh_id' => $giaoVoId,
                    'loai_giao_dich' => 'thu_coc',
                    'so_tien' => $tienCoc,
                    'trang_thai' => 'da_xac_nhan',
                    'nguoi_xac_nhan_id' => $nhanVienId,
                    'ngay_xac_nhan' => $now,
                    'ghi_chu' =>
                        "Tiền cọc {$soThieu} vỏ "
                        . "{$thuongHieu}, đơn #{$donHangId}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function baoLoi(string $thongBao): never
    {
        throw ValidationException::withMessages([
            'vo_binh' => $thongBao,
        ]);
    }
}
