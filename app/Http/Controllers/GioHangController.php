<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\SanPham;
use App\Services\TinhKhuyenMaiService;

class GioHangController extends Controller
{
    private function maThuongHieu(string $thuongHieu): string
    {
        return sha1(mb_strtolower(trim($thuongHieu), 'UTF-8'));
    }

    public function thongTinVoBinh(array $danhSach, array $soVoDaKhai, ?SanPham $quaTang = null, int $soLuongTang = 0): array
    {
        $nhom = [];

        foreach ($danhSach as $item) {
            $sanPham = $item['san_pham'];
            if (!(bool) $sanPham->co_vo_binh) {
                continue;
            }

            $thuongHieu = trim((string) $sanPham->thuong_hieu);
            $ma = $this->maThuongHieu($thuongHieu);
            if (!isset($nhom[$ma])) {
                $nhom[$ma] = [
                    'thuong_hieu' => $thuongHieu,
                    'so_binh' => 0,
                    'so_vo_doi' => 0,
                    'so_vo_coc' => 0,
                    'tien_coc' => 0,
                    'muc_coc' => [],
                ];
            }

            $soLuong = max(0, (int) $item['so_luong']);
            $mucCoc = max(0, (float) $sanPham->tien_coc_vo);
            $nhom[$ma]['so_binh'] += $soLuong;
            $nhom[$ma]['muc_coc'][] = ['so_luong' => $soLuong, 'tien_coc' => $mucCoc];
        }

        // Quà tặng dạng bình cũng cần đổi vỏ hoặc đặt cọc, dù tiền nước là 0đ.
        if ($quaTang && (bool) $quaTang->co_vo_binh && $soLuongTang > 0) {
            $thuongHieu = trim((string) $quaTang->thuong_hieu);
            $ma = $this->maThuongHieu($thuongHieu);
            if (!isset($nhom[$ma])) {
                $nhom[$ma] = [
                    'thuong_hieu' => $thuongHieu,
                    'so_binh' => 0,
                    'so_vo_doi' => 0,
                    'so_vo_coc' => 0,
                    'tien_coc' => 0,
                    'muc_coc' => [],
                ];
            }
            $soLuongTang = max(0, $soLuongTang);
            $nhom[$ma]['so_binh'] += $soLuongTang;
            $nhom[$ma]['muc_coc'][] = [
                'so_luong' => $soLuongTang,
                'tien_coc' => max(0, (float) $quaTang->tien_coc_vo),
            ];
        }

        $tongTienCoc = 0;
        foreach ($nhom as $ma => &$thongTin) {
            $soVoDoi = min($thongTin['so_binh'], max(0, (int) ($soVoDaKhai[$ma] ?? 0)));
            $thongTin['so_vo_doi'] = $soVoDoi;
            $thongTin['so_vo_coc'] = $thongTin['so_binh'] - $soVoDoi;

            // Nếu mức cọc khác nhau trong cùng thương hiệu, ưu tiên đổi vỏ
            // cho sản phẩm có mức cọc cao trước để không thu cọc dư.
            usort($thongTin['muc_coc'], fn($a, $b) => $b['tien_coc'] <=> $a['tien_coc']);
            $voConDuocDoi = $soVoDoi;
            foreach ($thongTin['muc_coc'] as $dong) {
                $voDoiChoDong = min($voConDuocDoi, $dong['so_luong']);
                $voConDuocDoi -= $voDoiChoDong;
                $thongTin['tien_coc'] += ($dong['so_luong'] - $voDoiChoDong) * $dong['tien_coc'];
            }
            // Giữ mức cọc từng nhóm sản phẩm để lưu vào đơn hàng.
// Đây là dữ liệu chốt tại thời điểm khách đặt hàng.
            $tongTienCoc += $thongTin['tien_coc'];
        }
        unset($thongTin);

        return ['nhom' => $nhom, 'tong_tien_coc' => $tongTienCoc];
    }

    public function index(Request $request, TinhKhuyenMaiService $tinhKhuyenMai): View
    {
        $gioHang = $request->session()->get('gio_hang', []);
        $ketQua = $tinhKhuyenMai->tinhKhuyenMaiGioHang($gioHang);
        $voBinh = $this->thongTinVoBinh(
            $ketQua['danh_sach'],
            $request->session()->get('gio_hang_vo_doi', []),
            $ketQua['san_pham_tang'] ?? null,
            (int) ($ketQua['so_luong_qua_tang'] ?? 0)
        );

        return view('trangchu.giohang', [
            'danhSach' => $ketQua['danh_sach'],
            'tongTien' => $ketQua['tong_tien_hang'],
            'ketQuaKhuyenMai' => $ketQua,
            'phiGiaoHang' => null,
            'nhomVoBinh' => $voBinh['nhom'],
            'tongTienCocVo' => $voBinh['tong_tien_coc'],
        ]);
    }

    public function capNhatVoBinh(Request $request, TinhKhuyenMaiService $tinhKhuyenMai): RedirectResponse
    {
        $duLieu = $request->validate([
            'vo_doi' => ['required', 'array'],
            'vo_doi.*' => ['required', 'integer', 'min:0'],
        ]);

        $gioHang = $request->session()->get('gio_hang', []);
        $ketQua = $tinhKhuyenMai->tinhKhuyenMaiGioHang($gioHang);
        $nhom = $this->thongTinVoBinh(
            $ketQua['danh_sach'],
            [],
            $ketQua['san_pham_tang'] ?? null,
            (int) ($ketQua['so_luong_qua_tang'] ?? 0)
        )['nhom'];
        $soVoMoi = [];

        foreach ($duLieu['vo_doi'] as $ma => $soLuong) {
            if (!isset($nhom[$ma])) {
                return back()->with('loi', 'Thương hiệu đổi vỏ không hợp lệ.');
            }
            if ((int) $soLuong > $nhom[$ma]['so_binh']) {
                return back()->with('loi', 'Số vỏ đổi không được vượt quá tổng số bình mua và bình tặng cùng thương hiệu.');
            }
            $soVoMoi[$ma] = (int) $soLuong;
        }

        $request->session()->put('gio_hang_vo_doi', $soVoMoi);

        return redirect()->route('gio-hang.index')
            ->with('thanh_cong', 'Đã cập nhật số vỏ bình dự kiến đổi.');
    }

    public function them(Request $request)
    {
        $duLieu = $request->validate([
            'san_pham_id' => ['required', 'integer', 'exists:sanpham,id'],
            'so_luong' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $sanPham = SanPham::query()
            ->where('id', $duLieu['san_pham_id'])
            ->where('trang_thai', 1)
            ->firstOrFail();

        $gioHang = $request->session()->get('gio_hang', []);
        $id = $sanPham->id;
        $soLuongHienTai = (int) ($gioHang[$id] ?? 0);
        $soLuongMoi = $soLuongHienTai + (int) $duLieu['so_luong'];

        if ($soLuongMoi > 100) {
            $thongBao = 'Mỗi sản phẩm chỉ được thêm tối đa 100 đơn vị.';
            if ($request->expectsJson()) {
                return response()->json([
                    'thanh_cong' => false,
                    'thong_bao' => $thongBao,
                ], 422);
            }
            return back()->with('loi', $thongBao);
        }

        $gioHang[$id] = $soLuongMoi;
        $request->session()->put('gio_hang', $gioHang);
        $tongSoLuong = array_sum(array_map('intval', $gioHang));

        if ($request->expectsJson()) {
            return response()->json([
                'thanh_cong' => true,
                'thong_bao' => 'Đã thêm vào giỏ hàng!',
                'tong_so_luong' => $tongSoLuong,
            ]);
        }

        return redirect()->route('gio-hang.index')
            ->with('thanh_cong', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function capNhat(Request $request, int $sanPhamId): RedirectResponse
    {
        $duLieu = $request->validate([
            'so_luong' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $gioHang = $request->session()->get('gio_hang', []);
        if (!array_key_exists($sanPhamId, $gioHang)) {
            return redirect()->route('gio-hang.index')
                ->with('loi', 'Sản phẩm không có trong giỏ hàng.');
        }
        $gioHang[$sanPhamId] = (int) $duLieu['so_luong'];
        $request->session()->put('gio_hang', $gioHang);
        return redirect()->route('gio-hang.index')
            ->with('thanh_cong', 'Đã cập nhật số lượng.');
    }

    public function xoa(Request $request, int $sanPhamId): RedirectResponse
    {
        $gioHang = $request->session()->get('gio_hang', []);
        unset($gioHang[$sanPhamId]);
        $request->session()->put('gio_hang', $gioHang);
        return redirect()->route('gio-hang.index')
            ->with('thanh_cong', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
