<?php

namespace App\Http\Controllers;

use App\Services\TinhKhuyenMaiService;
use App\Services\KiemTraCongNoService;
use App\Models\KhuVucGiaoHang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ThanhToanController extends Controller
{
    public function index(Request $request, TinhKhuyenMaiService $tinhKhuyenMai, GioHangController $gioHangController, KiemTraCongNoService $congNoService): View|RedirectResponse
    {
        $gioHang = $request->session()->get('gio_hang', []);
        if (empty($gioHang)) {
            return redirect()->route('gio-hang.index')->with('loi', 'Giỏ hàng đang trống.');
        }

        $ketQua = $tinhKhuyenMai->tinhKhuyenMaiGioHang($gioHang);
        if (empty($ketQua['danh_sach'])) {
            return redirect()->route('gio-hang.index')->with('loi', 'Không có sản phẩm hợp lệ để thanh toán.');
        }
        if (!empty($ketQua['san_pham_thieu_kho'])) {
            return redirect()->route('gio-hang.index')->with('loi', 'Vui lòng kiểm tra tồn kho trước khi thanh toán.');
        }

        $voBinh = $gioHangController->thongTinVoBinh(
            $ketQua['danh_sach'],
            $request->session()->get('gio_hang_vo_doi', []),
            $ketQua['san_pham_tang'] ?? null,
            (int) ($ketQua['so_luong_qua_tang'] ?? 0)
        );

        $tongNoCu = $congNoService->tinhTongCongNo((int) $request->user()->id);

        $mienPhiShip = (bool) ($ketQua['duoc_mien_phi_ship'] ?? false);
        $phiGiaoHang = $mienPhiShip ? 0 : null;
        $tongTienNuoc = (float) $ketQua['tong_tien_sau_giam'];
        $tongTienCoc = (float) $voBinh['tong_tien_coc'];

        return view('trangchu.thanhtoan.index', [
            'ketQuaKhuyenMai' => $ketQua,
            'khuVucGiaoHang' => KhuVucGiaoHang::where('trang_thai', true)->orderBy('ten_tinh_thanh')->orderBy('ten_phuong_xa')->get(),
            'danhSach' => $ketQua['danh_sach'],
            'nhomVoBinh' => $voBinh['nhom'],
            'tongTienNuoc' => $tongTienNuoc,
            'tongTienCoc' => $tongTienCoc,
            'tongNoCu' => $tongNoCu,
            'batBuocSepay' => $tongNoCu > 0,
            'phiGiaoHang' => $phiGiaoHang,
            'tongThanhToan' => $phiGiaoHang === null ? null : $tongTienNuoc + $tongTienCoc + $phiGiaoHang + $tongNoCu,
        ]);
    }
}
