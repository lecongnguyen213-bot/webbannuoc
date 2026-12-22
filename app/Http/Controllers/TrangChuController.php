<?php

namespace App\Http\Controllers;

use App\Models\QuanLyTrangChu;
use App\Models\SanPham;
use App\Services\TinhKhuyenMaiService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrangChuController extends Controller
{
    public function index(TinhKhuyenMaiService $tinhKhuyenMai): View
    {
        // Lấy 8 sản phẩm đang hoạt động.
        $sanPhams = SanPham::query()
            ->leftJoin('tonkho', 'tonkho.san_pham_id', '=', 'sanpham.id')
            ->select('sanpham.*')
            ->selectRaw('COALESCE(tonkho.so_luong_ton, 0) - COALESCE(tonkho.so_luong_giu, 0) AS ton_kha_dung')
            ->where('sanpham.trang_thai', 1)
            ->orderByDesc('sanpham.id')
            ->limit(10)
            ->get();

        // Lấy chương trình đang bật và còn hiệu lực.
        $khuyenMai = $tinhKhuyenMai->layKhuyenMaiHienTai();

        // Tính giá và nhãn ưu đãi cho từng sản phẩm.
        $thongTinKhuyenMaiSanPham = [];

        foreach ($sanPhams as $sanPham) {
            $thongTinKhuyenMaiSanPham[$sanPham->id] = [
                'gia' => $tinhKhuyenMai->tinhGiaSanPham(
                    $sanPham,
                    $khuyenMai
                ),
                'nhan' => $tinhKhuyenMai->layNhanKhuyenMai(
                    $sanPham,
                    $khuyenMai
                ),
            ];
        }

        // Thông tin phạm vi áp dụng trên banner.
        $tenPhamVi = 'Toàn bộ sản phẩm';

        if ($khuyenMai) {
            if ($khuyenMai->pham_vi === 'danh_muc') {
                $tenPhamVi = DB::table('danhmuc')
                    ->where('id', $khuyenMai->danh_muc_id)
                    ->value('ten_danh_muc') ?? 'Danh mục được chọn';
            } elseif ($khuyenMai->pham_vi === 'san_pham') {
                $tenPhamVi = DB::table('sanpham')
                    ->where('id', $khuyenMai->san_pham_id)
                    ->value('ten_san_pham') ?? 'Sản phẩm được chọn';
            } elseif ($khuyenMai->pham_vi === 'nhieu_san_pham') {
                $danhSachTen = DB::table('khuyenmai_sanpham as kmsp')
                    ->join('sanpham as sp', 'sp.id', '=', 'kmsp.san_pham_id')
                    ->where('kmsp.khuyen_mai_id', $khuyenMai->id)
                    ->orderBy('sp.ten_san_pham')
                    ->pluck('sp.ten_san_pham')
                    ->all();

                $tenPhamVi = count($danhSachTen) > 0
                    ? implode(', ', $danhSachTen)
                    : 'Nhiều sản phẩm được chọn';
            }
        }

        // Tên sản phẩm hoặc phụ kiện được tặng.
        $tenQuaTang = null;

        if (
            $khuyenMai
            && in_array($khuyenMai->loai_khuyen_mai, [
                'tang_san_pham',
                'tang_phu_kien',
            ], true)
            && $khuyenMai->san_pham_tang_id
        ) {
            $tenQuaTang = DB::table('sanpham')
                ->where('id', $khuyenMai->san_pham_tang_id)
                ->value('ten_san_pham');
        }

        $cauHinhTrangChu = QuanLyTrangChu::query()->first();

        return view('trangchu.index', [
            'sanPhams' => $sanPhams,
            'khuyenMai' => $khuyenMai,
            'tenPhamVi' => $tenPhamVi,
            'tenQuaTang' => $tenQuaTang,
            'thongTinKhuyenMaiSanPham' => $thongTinKhuyenMaiSanPham,
            'cauHinhTrangChu' => $cauHinhTrangChu,
        ]);
    }
}