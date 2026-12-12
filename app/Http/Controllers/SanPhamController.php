<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Services\TinhKhuyenMaiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SanPhamController extends Controller
{
    public function index(
        Request $request,
        TinhKhuyenMaiService $tinhKhuyenMai
    ): View {
        $duLieu = $request->validate([
            'danh_muc' => ['nullable', 'integer', 'min:1'],
            'sap_xep' => ['nullable', 'in:moi_nhat,gia_tang,gia_giam,ten_az'],
        ]);

        $danhMucId = $duLieu['danh_muc'] ?? null;
        $sapXep = $duLieu['sap_xep'] ?? 'moi_nhat';

        // Lấy các danh mục đang hoạt động.
        $danhMucs = DB::table('danhmuc')
            ->where('trang_thai', 1)
            ->orderBy('ten_danh_muc')
            ->get();

        // Chỉ hiển thị sản phẩm đang kinh doanh.
        $truyVan = SanPham::query()
            ->leftJoin('tonkho', 'tonkho.san_pham_id', '=', 'sanpham.id')
            ->select('sanpham.*')
            ->selectRaw('COALESCE(tonkho.so_luong_ton, 0) - COALESCE(tonkho.so_luong_giu, 0) AS ton_kha_dung')
            ->where('sanpham.trang_thai', 1);

        // Lọc theo danh mục được chọn.
        if ($danhMucId !== null) {
            $truyVan->where('sanpham.danh_muc_id', $danhMucId);
        }

        // Sắp xếp sản phẩm.
        switch ($sapXep) {
            case 'gia_tang':
                $truyVan->orderBy('sanpham.gia_ban', 'asc')
                    ->orderBy('sanpham.id', 'desc');
                break;

            case 'gia_giam':
                $truyVan->orderBy('sanpham.gia_ban', 'desc')
                    ->orderBy('sanpham.id', 'desc');
                break;

            case 'ten_az':
                $truyVan->orderBy('sanpham.ten_san_pham', 'asc')
                    ->orderBy('sanpham.id', 'desc');
                break;

            default:
                $truyVan->orderBy('sanpham.id', 'desc');
                break;
        }

        $sanPhams = $truyVan
            ->paginate(12)
            ->withQueryString();

        // Lấy chương trình khuyến mãi đang áp dụng.
        $khuyenMai = $tinhKhuyenMai->layKhuyenMaiHienTai();

        // Tính thông tin khuyến mãi cho sản phẩm trên trang hiện tại.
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

        return view('trangchu.sanpham.index', compact(
            'sanPhams',
            'danhMucs',
            'danhMucId',
            'sapXep',
            'khuyenMai',
            'thongTinKhuyenMaiSanPham'
        ));
    }

    public function show(int $id, TinhKhuyenMaiService $tinhKhuyenMai): View
    {
        $sanPham = SanPham::query()
            ->where('trang_thai', 1)
            ->findOrFail($id);

        $khuyenMai = $tinhKhuyenMai->layKhuyenMaiHienTai();
        $giaKhuyenMai = $tinhKhuyenMai->tinhGiaSanPham($sanPham, $khuyenMai);
        $nhanKhuyenMai = $tinhKhuyenMai->layNhanKhuyenMai($sanPham, $khuyenMai);

        return view('trangchu.sanpham.show', compact(
            'sanPham',
            'khuyenMai',
            'giaKhuyenMai',
            'nhanKhuyenMai'
        ));
    }
}