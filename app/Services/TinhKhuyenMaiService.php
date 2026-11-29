<?php

namespace App\Services;

use App\Models\KhuyenMai;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
class TinhKhuyenMaiService
{
    /**
     * Lấy chương trình đang bật và còn hiệu lực.
     */
    public function layKhuyenMaiHienTai(): ?KhuyenMai
    {
        return KhuyenMai::query()
            ->where('trang_thai', true)
            ->where('ngay_bat_dau', '<=', now())
            ->where('ngay_ket_thuc', '>=', now())
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Kiểm tra sản phẩm có thuộc phạm vi khuyến mãi không.
     */
    public function sanPhamDuDieuKien(
        SanPham $sanPham,
        ?KhuyenMai $khuyenMai
    ): bool {
        if (!$khuyenMai || !$sanPham->trang_thai) {
            return false;
        }

        return match ($khuyenMai->pham_vi) {
            'toan_bo' => true,

            'danh_muc' =>
                (int) $sanPham->danh_muc_id
                === (int) $khuyenMai->danh_muc_id,

            'san_pham' =>
                (int) $sanPham->id
                === (int) $khuyenMai->san_pham_id,

            'nhieu_san_pham' =>
                DB::table('khuyenmai_sanpham')
                    ->where('khuyen_mai_id', $khuyenMai->id)
                    ->where('san_pham_id', $sanPham->id)
                    ->exists(),

            default => false,
        };
    }

    /**
     * Tính giá hiển thị của một sản phẩm theo khuyến mãi.
     *
     * Chỉ giảm giá trực tiếp đối với chương trình
     * giảm phần trăm.
     *
     * Các chương trình tặng quà và miễn phí vận chuyển
     * không làm thay đổi đơn giá sản phẩm.
     */
    public function tinhGiaSanPham(
        SanPham $sanPham,
        ?KhuyenMai $khuyenMai
    ): float {
        $giaGoc = (float) $sanPham->gia_ban;

        if (!$this->sanPhamDuDieuKien($sanPham, $khuyenMai)) {
            return $giaGoc;
        }

        if ($khuyenMai->loai_khuyen_mai !== 'giam_phan_tram') {
            return $giaGoc;
        }

        $phanTramGiam = (float) $khuyenMai->phan_tram_giam;

        if ($phanTramGiam <= 0 || $phanTramGiam > 100) {
            return $giaGoc;
        }

        $soTienGiam = round(
            $giaGoc * $phanTramGiam / 100,
            2
        );

        return max(0, $giaGoc - $soTienGiam);
    }
    /**
     * Tạo nhãn khuyến mãi cho sản phẩm.
     */
    public function layNhanKhuyenMai(
        SanPham $sanPham,
        ?KhuyenMai $khuyenMai
    ): ?string {
        if (!$this->sanPhamDuDieuKien($sanPham, $khuyenMai)) {
            return null;
        }

        return match ($khuyenMai->loai_khuyen_mai) {
            'giam_phan_tram' =>
                'Giảm ' . number_format(
                    (float) $khuyenMai->phan_tram_giam,
                    2,
                    ',',
                    '.'
                ) . '%',

            'tang_san_pham' =>
                'Mua ' . $khuyenMai->so_luong_mua
                . ' tặng ' . $khuyenMai->so_luong_tang,

            'tang_phu_kien' =>
                'Mua ' . $khuyenMai->so_luong_mua
                . ' tặng ' . $khuyenMai->so_luong_tang
                . ' phụ kiện',

            'mien_phi_ship' =>
                'Mua ' . $khuyenMai->so_luong_mua
                . ' freeship',

            default => null,
        };
    }

    /**
     * Tính khuyến mãi cho toàn bộ giỏ hàng.
     *
     * $gioHang có dạng:
     * [
     *     san_pham_id => so_luong,
     * ]
     */

    /**
     * Tính giỏ hàng, khuyến mãi và kiểm tra tồn kho.
     * Chưa trừ kho hoặc giữ kho ở bước này.
     */
    public function tinhKhuyenMaiGioHang(array $gioHang): array
    {
        $khuyenMai = $this->layKhuyenMaiHienTai();

        $sanPhams = SanPham::query()
            ->whereIn('id', array_keys($gioHang))
            ->where('trang_thai', 1)
            ->get()
            ->keyBy('id');

        $danhSach = [];
        $tongTienHang = 0;
        $tongSoLuongHopLe = 0;
        $tongTienDuDieuKien = 0;
        $tongTienCocVo = 0;

        // Gom số lượng mua theo ID để đối chiếu tồn kho.
        $soLuongMuaTheoId = [];

        foreach ($gioHang as $sanPhamId => $soLuong) {
            $sanPham = $sanPhams->get($sanPhamId);
            $soLuong = (int) $soLuong;

            if (!$sanPham || $soLuong <= 0) {
                continue;
            }

            $giaBan = (float) $sanPham->gia_ban;
            $thanhTien = $giaBan * $soLuong;

            $duDieuKien = $this->sanPhamDuDieuKien(
                $sanPham,
                $khuyenMai
            );

            $soLuongMuaTheoId[(int) $sanPham->id] = $soLuong;

            $danhSach[] = [
                'san_pham' => $sanPham,
                'so_luong' => $soLuong,
                'don_gia' => $giaBan,
                'thanh_tien' => $thanhTien,
                'du_dieu_kien' => $duDieuKien,
            ];

            $tongTienHang += $thanhTien;

            if ($duDieuKien) {
                $tongSoLuongHopLe += $soLuong;
                $tongTienDuDieuKien += $thanhTien;
            }

            if ($sanPham->co_vo_binh) {
                $tongTienCocVo +=
                    (float) $sanPham->tien_coc_vo * $soLuong;
            }
        }

        $ketQua = [
            'danh_sach' => $danhSach,
            'khuyen_mai' => $khuyenMai,
            'tong_tien_hang' => $tongTienHang,
            'tong_so_luong_hop_le' => $tongSoLuongHopLe,
            'tong_tien_du_dieu_kien' => $tongTienDuDieuKien,
            'so_tien_giam' => 0,
            'so_luong_qua_tang' => 0,
            'san_pham_tang' => null,
            'duoc_mien_phi_ship' => false,
            'tong_tien_sau_giam' => $tongTienHang,
            'tien_coc_vo_du_kien' => $tongTienCocVo,
            'so_luong_con_thieu' => 0,

            // Các thông tin mới về tồn kho.
            'du_ton_kho' => true,
            'san_pham_thieu_kho' => [],
            'so_luong_qua_duoc_tang' => 0,
            'so_luong_qua_thieu_kho' => 0,
            'thong_bao_qua_tang' => null,
        ];

        // Lấy tồn kho của tất cả sản phẩm đang mua.
        $tonKhoTheoId = DB::table('tonkho')
            ->whereIn('san_pham_id', array_keys($soLuongMuaTheoId))
            ->get()
            ->keyBy('san_pham_id');

        foreach ($danhSach as $item) {
            $sanPham = $item['san_pham'];
            $soLuongMua = $item['so_luong'];

            $tonKho = $tonKhoTheoId->get($sanPham->id);

            // Không có bản ghi tồn kho thì xem như chưa có hàng.
            $soLuongKhaDung = $tonKho
                ? max(
                    0,
                    (int) $tonKho->so_luong_ton
                    - (int) $tonKho->so_luong_giu
                )
                : 0;

            if ($soLuongMua > $soLuongKhaDung) {
                $ketQua['du_ton_kho'] = false;

                $ketQua['san_pham_thieu_kho'][] = [
                    'san_pham_id' => $sanPham->id,
                    'ten_san_pham' => $sanPham->ten_san_pham,
                    'so_luong_mua' => $soLuongMua,
                    'so_luong_kha_dung' => $soLuongKhaDung,
                ];
            }
        }

        if (!$khuyenMai || $tongSoLuongHopLe <= 0) {
            return $ketQua;
        }

        switch ($khuyenMai->loai_khuyen_mai) {
            case 'giam_phan_tram':
                $phanTram = (float) $khuyenMai->phan_tram_giam;

                if ($phanTram > 0 && $phanTram <= 100) {
                    $ketQua['so_tien_giam'] = round(
                        $tongTienDuDieuKien * $phanTram / 100,
                        2
                    );
                }

                break;

            case 'tang_san_pham':
            case 'tang_phu_kien':
                $soLuongMua = (int) $khuyenMai->so_luong_mua;
                $soLuongTang = (int) $khuyenMai->so_luong_tang;

                if ($soLuongMua <= 0 || $soLuongTang <= 0) {
                    break;
                }

                $soLanDuocTang = intdiv(
                    $tongSoLuongHopLe,
                    $soLuongMua
                );

                $soLuongQuaTheoChuongTrinh =
                    $soLanDuocTang * $soLuongTang;

                if ($soLanDuocTang === 0) {
                    $ketQua['so_luong_con_thieu'] =
                        $soLuongMua - $tongSoLuongHopLe;
                }

                if (
                    $soLuongQuaTheoChuongTrinh <= 0
                    || !$khuyenMai->san_pham_tang_id
                ) {
                    break;
                }

                $sanPhamTang = SanPham::query()
                    ->where('id', $khuyenMai->san_pham_tang_id)
                    ->where('trang_thai', 1)
                    ->first();

                if (!$sanPhamTang) {
                    $ketQua['so_luong_qua_thieu_kho'] =
                        $soLuongQuaTheoChuongTrinh;

                    $ketQua['thong_bao_qua_tang'] =
                        'Quà tặng hiện không khả dụng. '
                        . 'Bạn vẫn có thể mua hàng bình thường.';

                    break;
                }

                $ketQua['san_pham_tang'] = $sanPhamTang;

                $tonKhoQua = $tonKhoTheoId->get($sanPhamTang->id);

                if (!$tonKhoQua) {
                    $tonKhoQua = DB::table('tonkho')
                        ->where('san_pham_id', $sanPhamTang->id)
                        ->first();
                }

                $soLuongQuaKhaDung = $tonKhoQua
                    ? max(
                        0,
                        (int) $tonKhoQua->so_luong_ton
                        - (int) $tonKhoQua->so_luong_giu
                    )
                    : 0;

                // Nếu quà trùng sản phẩm mua, dành hàng mua trước.
                $soLuongDaMuaCungSanPham =
                    $soLuongMuaTheoId[(int) $sanPhamTang->id] ?? 0;

                $soLuongQuaKhaDung = max(
                    0,
                    $soLuongQuaKhaDung - $soLuongDaMuaCungSanPham
                );

                $soLuongQuaThucTe = min(
                    $soLuongQuaTheoChuongTrinh,
                    $soLuongQuaKhaDung
                );

                $soLuongQuaThieu = max(
                    0,
                    $soLuongQuaTheoChuongTrinh - $soLuongQuaThucTe
                );

                // Giữ khóa cũ để giao diện hiện tại hoạt động.
                $ketQua['so_luong_qua_tang'] = $soLuongQuaThucTe;

                // Khóa mới để hiển thị thông báo chi tiết.
                $ketQua['so_luong_qua_duoc_tang'] =
                    $soLuongQuaTheoChuongTrinh;

                $ketQua['so_luong_qua_thieu_kho'] =
                    $soLuongQuaThieu;

                if ($soLuongQuaThieu > 0) {
                    $ketQua['thong_bao_qua_tang'] =
                        'Theo chương trình, bạn được tặng '
                        . $soLuongQuaTheoChuongTrinh
                        . ' sản phẩm, nhưng hiện kho chỉ đủ '
                        . $soLuongQuaThucTe
                        . ' sản phẩm quà tặng.';
                }

                break;

            case 'mien_phi_ship':
                $soLuongMua = (int) $khuyenMai->so_luong_mua;

                if ($soLuongMua <= 0) {
                    break;
                }

                if ($tongSoLuongHopLe >= $soLuongMua) {
                    $ketQua['duoc_mien_phi_ship'] = true;
                } else {
                    $ketQua['so_luong_con_thieu'] =
                        $soLuongMua - $tongSoLuongHopLe;
                }

                break;
        }

        $ketQua['tong_tien_sau_giam'] = max(
            0,
            $tongTienHang - $ketQua['so_tien_giam']
        );

        return $ketQua;
    }


}
