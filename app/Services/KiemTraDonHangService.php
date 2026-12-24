<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KiemTraDonHangService
{
    /**
     * Kiem tra san pham, so luong va ton kho.
     */
    public function kiemTraGioHang(
        array $gioHang,
        array $ketQua
    ): void {
        if (empty($gioHang) || empty($ketQua['danh_sach'])) {
            $this->baoLoi('Giỏ hàng đang trống.');
        }

        $gioHangChuan = [];

        foreach ($gioHang as $id => $soLuong) {
            if (
                !ctype_digit((string) $id)
                || filter_var(
                    $soLuong,
                    FILTER_VALIDATE_INT
                ) === false
                || (int) $soLuong <= 0
            ) {
                $this->baoLoi(
                    'Số lượng sản phẩm trong giỏ hàng không hợp lệ.'
                );
            }

            $gioHangChuan[(int) $id] = (int) $soLuong;
        }

        $danhSachHopLe = [];

        foreach ($ketQua['danh_sach'] as $item) {
            $id = (int) $item['san_pham']->id;

            $danhSachHopLe[$id] = (int) $item['so_luong'];

            if ((float) $item['don_gia'] < 0) {
                $this->baoLoi(
                    'Giá sản phẩm không hợp lệ.'
                );
            }
        }

        ksort($gioHangChuan);
        ksort($danhSachHopLe);

        // Khong cho phep bo qua san pham da ngung kinh doanh.
        if ($gioHangChuan !== $danhSachHopLe) {
            $this->baoLoi(
                'Một hoặc nhiều sản phẩm không còn khả dụng. Vui lòng kiểm tra lại giỏ hàng.'
            );
        }

        if (!empty($ketQua['san_pham_thieu_kho'])) {
            $this->baoLoi(
                'Số lượng sản phẩm trong giỏ vượt quá tồn kho hiện có.'
            );
        }

        if (
            (int) ($ketQua['so_luong_qua_thieu_kho'] ?? 0) > 0
        ) {
            $this->baoLoi(
                'Quà tặng khuyến mãi hiện không đủ số lượng. Vui lòng kiểm tra lại giỏ hàng.'
            );
        }
    }

    /**
     * Chuan hoa tien de so sanh giua cac lan tinh.
     */
    public function chuanHoaTien(
        int|float|string $soTien
    ): string {
        return number_format(
            (float) $soTien,
            2,
            '.',
            ''
        );
    }

    /**
     * Tao dau nhan dien thong tin thanh toan.
     */
    public function taoChuKy(
        array $ketQua,
        array $voBinh,
        int $tongNoCu
    ): string {
        $danhSach = [];

        foreach ($ketQua['danh_sach'] as $item) {
            $sp = $item['san_pham'];

            $danhSach[(int) $sp->id] = [
                'ten' => $sp->ten_san_pham,
                'don_vi' => $sp->don_vi_tinh,
                'so_luong' => (int) $item['so_luong'],
                'don_gia' => $this->chuanHoaTien(
                    $item['don_gia']
                ),
                'thanh_tien' => $this->chuanHoaTien(
                    $item['thanh_tien']
                ),
            ];
        }

        ksort($danhSach);

        $nhomVo = $voBinh['nhom'] ?? [];

        ksort($nhomVo);

        $quaTang = $ketQua['san_pham_tang'] ?? null;

        $duLieu = [
            'san_pham' => $danhSach,

            'khuyen_mai_id' =>
                $ketQua['khuyen_mai']?->id,

            'tien_nuoc' => $this->chuanHoaTien(
                $ketQua['tong_tien_sau_giam']
            ),

            'so_tien_giam' => $this->chuanHoaTien(
                $ketQua['so_tien_giam']
            ),

            'qua_tang_id' => $quaTang?->id,

            'so_luong_qua' =>
                (int) ($ketQua['so_luong_qua_tang'] ?? 0),

            'mien_phi_ship' =>
                (bool) ($ketQua['duoc_mien_phi_ship'] ?? false),

            'vo_binh' => $nhomVo,

            'tien_coc' => $this->chuanHoaTien(
                $voBinh['tong_tien_coc']
            ),

            'cong_no_cu' => $tongNoCu,
        ];

        return hash(
            'sha256',
            json_encode(
                $duLieu,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );
    }

    /**
     * Tao hoac tai su dung ma yeu cau dat hang.
     */
    public function taoPhienDatHang(
        Request $request,
        string $chuKy,
        array $phiGiaoHang
    ): string {
        ksort($phiGiaoHang);

        $phienCu = $request->session()->get(
            'phien_dat_hang',
            []
        );

        $khachHangId = (int) $request->user()->id;

        if (
            !empty($phienCu['ma'])
            && ($phienCu['khach_hang_id'] ?? null)
                === $khachHangId
            && ($phienCu['chu_ky'] ?? null) === $chuKy
            && ($phienCu['phi_giao_hang'] ?? []) === $phiGiaoHang
        ) {
            return $phienCu['ma'];
        }

        // Giu nguyen dinh dang ma don hang ma SePay dang dung.
        $ma = 'MDH'
            . now()->format('ymd')
            . Str::upper(Str::random(10));

        $request->session()->put('phien_dat_hang', [
            'ma' => $ma,
            'khach_hang_id' => $khachHangId,
            'chu_ky' => $chuKy,
            'phi_giao_hang' => $phiGiaoHang,
        ]);

        return $ma;
    }

    /**
     * Bao loi nghiep vu gio hang.
     */
    public function baoLoi(string $thongBao): never
    {
        throw ValidationException::withMessages([
            'gio_hang' => $thongBao,
        ]);
    }
}