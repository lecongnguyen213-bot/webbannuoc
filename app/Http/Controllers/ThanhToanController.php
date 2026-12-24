<?php

namespace App\Http\Controllers;

use App\Models\KhuVucGiaoHang;
use App\Services\TinhKhuyenMaiService;
use App\Services\KiemTraCongNoService;
use App\Services\KiemTraDonHangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ThanhToanController extends Controller
{
    /**
     * Hien thi trang thanh toan.
     */
    public function index(
        Request $request,
        TinhKhuyenMaiService $tinhKhuyenMai,
        GioHangController $gioHangController,
        KiemTraCongNoService $congNoService,
        KiemTraDonHangService $kiemTraDonHang
    ): View|RedirectResponse {

        // Kiem tra tai khoan.
        if (!$request->user()) {
            return redirect()->guest(
                route('dang-nhap')
            );
        }

        if (!$request->user()->hasVerifiedEmail()) {
            return redirect()->guest(
                route('verification.notice')
            );
        }

        $gioHang = $request->session()->get(
            'gio_hang',
            []
        );

        if (empty($gioHang)) {
            return redirect()
                ->route('gio-hang.index')
                ->with('loi', 'Giỏ hàng đang trống.');
        }

        // Tinh lai gia ban va khuyen mai.
        $ketQua = $tinhKhuyenMai
            ->tinhKhuyenMaiGioHang($gioHang);

        try {
            $kiemTraDonHang->kiemTraGioHang(
                $gioHang,
                $ketQua
            );
        } catch (ValidationException $exception) {
            return redirect()
                ->route('gio-hang.index')
                ->with(
                    'loi',
                    $exception->errors()['gio_hang'][0]
                );
        }

        // Tinh vo binh va tien coc du kien.
        $voBinh = $gioHangController->thongTinVoBinh(
            $ketQua['danh_sach'],

            $request->session()->get(
                'gio_hang_vo_doi',
                []
            ),

            $ketQua['san_pham_tang'] ?? null,

            (int) ($ketQua['so_luong_qua_tang'] ?? 0)
        );

        // Lay tong cong no cua khach hang.
        $tongNoCu = $congNoService->tinhTongCongNo(
            (int) $request->user()->id
        );

        // Lay khu vuc giao hang dang hoat dong.
        $khuVucGiaoHang = KhuVucGiaoHang::query()
            ->where('trang_thai', true)
            ->orderBy('ten_tinh_thanh')
            ->orderBy('ten_phuong_xa')
            ->get();

        $danhSachPhi = [];

        foreach ($khuVucGiaoHang as $khuVuc) {
            $danhSachPhi[(int) $khuVuc->id] =
                $kiemTraDonHang->chuanHoaTien(
                    $khuVuc->phi_giao_hang
                );
        }

        // Tao chu ky gia tri gio hang.
        $chuKy = $kiemTraDonHang->taoChuKy(
            $ketQua,
            $voBinh,
            $tongNoCu
        );

        // Tao ma yeu cau chong dat hang trung.
        $maYeuCau = $kiemTraDonHang->taoPhienDatHang(
            $request,
            $chuKy,
            $danhSachPhi
        );

        $mienPhiShip = (bool) (
            $ketQua['duoc_mien_phi_ship'] ?? false
        );

        $phiGiaoHang = $mienPhiShip ? 0 : null;

        $tongTienNuoc = (float)
            $ketQua['tong_tien_sau_giam'];

        $tongTienCoc = (float)
            $voBinh['tong_tien_coc'];

        return view('trangchu.thanhtoan.index', [
            'ketQuaKhuyenMai' => $ketQua,

            'khuVucGiaoHang' => $khuVucGiaoHang,

            'danhSach' => $ketQua['danh_sach'],

            'nhomVoBinh' => $voBinh['nhom'],

            'tongTienNuoc' => $tongTienNuoc,

            'tongTienCoc' => $tongTienCoc,

            'tongNoCu' => $tongNoCu,

            'batBuocSepay' => $tongNoCu > 0,

            'phiGiaoHang' => $phiGiaoHang,

            'tongThanhToan' => $phiGiaoHang === null
                ? null
                : $tongTienNuoc
                    + $tongTienCoc
                    + $phiGiaoHang
                    + $tongNoCu,

            'maYeuCau' => $maYeuCau,
        ]);
    }
}