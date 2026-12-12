<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TonKhoController extends Controller
{
    // Ngưỡng cảnh báo đã thống nhất
    private const NGUONG_CANH_BAO = 50;
    private const GIOI_HANG_NHAP=100000;
    public function index(Request $request): View
    {
        $tuKhoa = trim((string) $request->query('q', ''));
        $danhMucId = $request->query('danh_muc_id');
        $tinhTrang = $request->query('tinh_trang');

        // Chỉ chấp nhận các giá trị bộ lọc hợp lệ
        if (
            $danhMucId !== null &&
            $danhMucId !== '' &&
            (!ctype_digit((string) $danhMucId) || (int) $danhMucId < 1)
        ) {
            $danhMucId = null;
        }

        if (!in_array($tinhTrang, [
            'con_hang',
            'sap_het',
            'het_hang',
            'thieu_du_lieu',
        ], true)) {
            $tinhTrang = null;
        }

        $danhMucs = DB::table('danhmuc')
            ->orderBy('ten_danh_muc')
            ->get();

        // CAST AS SIGNED tránh lỗi trừ hai cột UNSIGNED
        // khi dữ liệu số lượng giữ lớn hơn số lượng tồn.
        $bieuThucKhaDung = '
            GREATEST(
                CAST(COALESCE(tk.so_luong_ton, 0) AS SIGNED)
                -
                CAST(COALESCE(tk.so_luong_giu, 0) AS SIGNED),
                0
            )
        ';

        // Thống kê toàn bộ kho
        $thongKe = DB::table('sanpham as sp')
            ->leftJoin(
                'tonkho as tk',
                'tk.san_pham_id',
                '=',
                'sp.id'
            )
            ->selectRaw('COUNT(*) AS tong_san_pham')
            ->selectRaw(
                'COALESCE(SUM(tk.so_luong_ton), 0) AS tong_ton_kho'
            )
            ->selectRaw(
                'COALESCE(SUM(tk.so_luong_giu), 0) AS tong_dang_giu'
            )
            ->selectRaw("
                SUM(
                    CASE
                        WHEN tk.id IS NOT NULL
                             AND $bieuThucKhaDung = 0
                        THEN 1 ELSE 0
                    END
                ) AS so_san_pham_het
            ")
            ->selectRaw("
                SUM(
                    CASE
                        WHEN tk.id IS NOT NULL
                             AND $bieuThucKhaDung BETWEEN 1 AND ?
                        THEN 1 ELSE 0
                    END
                ) AS so_san_pham_sap_het
            ", [self::NGUONG_CANH_BAO])
            ->selectRaw("
                SUM(
                    CASE WHEN tk.id IS NULL
                    THEN 1 ELSE 0 END
                ) AS so_san_pham_thieu_ton_kho
            ")
            ->first();

        // Danh sách tồn kho
        $truyVan = DB::table('sanpham as sp')
            ->leftJoin(
                'danhmuc as dm',
                'dm.id',
                '=',
                'sp.danh_muc_id'
            )
            ->leftJoin(
                'tonkho as tk',
                'tk.san_pham_id',
                '=',
                'sp.id'
            )
            ->select([
                'sp.id',
                'sp.ma_san_pham',
                'sp.ten_san_pham',
                'sp.thuong_hieu',
                'sp.don_vi_tinh',
                'sp.hinh_anh',
                'sp.trang_thai',
                'dm.ten_danh_muc',
            ])
            ->selectRaw(
                'COALESCE(tk.so_luong_ton, 0) AS so_luong_ton'
            )
            ->selectRaw(
                'COALESCE(tk.so_luong_giu, 0) AS so_luong_giu'
            )
            ->selectRaw(
                "$bieuThucKhaDung AS so_luong_kha_dung"
            )
            ->selectRaw(
                'CASE WHEN tk.id IS NULL THEN 1 ELSE 0 END
                 AS thieu_du_lieu'
            );

        // Tìm kiếm
        if ($tuKhoa !== '') {
            $truyVan->where(function ($query) use ($tuKhoa) {
                $query
                    ->where(
                        'sp.ten_san_pham',
                        'like',
                        "%{$tuKhoa}%"
                    )
                    ->orWhere(
                        'sp.ma_san_pham',
                        'like',
                        "%{$tuKhoa}%"
                    )
                    ->orWhere(
                        'sp.thuong_hieu',
                        'like',
                        "%{$tuKhoa}%"
                    );
            });
        }

        // Lọc danh mục
        if ($danhMucId !== null && $danhMucId !== '') {
            $truyVan->where(
                'sp.danh_muc_id',
                (int) $danhMucId
            );
        }

        // Lọc tình trạng tồn kho
        switch ($tinhTrang) {
            case 'het_hang':
                $truyVan
                    ->whereNotNull('tk.id')
                    ->whereRaw("$bieuThucKhaDung = 0");
                break;

            case 'sap_het':
                $truyVan
                    ->whereNotNull('tk.id')
                    ->whereRaw(
                        "$bieuThucKhaDung BETWEEN 1 AND ?",
                        [self::NGUONG_CANH_BAO]
                    );
                break;

            case 'con_hang':
                $truyVan
                    ->whereNotNull('tk.id')
                    ->whereRaw(
                        "$bieuThucKhaDung > ?",
                        [self::NGUONG_CANH_BAO]
                    );
                break;

            case 'thieu_du_lieu':
                $truyVan->whereNull('tk.id');
                break;
        }

        $tonKhos = $truyVan
            ->orderBy('sp.ten_san_pham')
            ->orderBy('sp.id')
            ->paginate(15)
            ->withQueryString();

        $nguongCanhBao = self::NGUONG_CANH_BAO;

        return view('quanly.tonkho.index', compact(
            'tonKhos',
            'thongKe',
            'danhMucs',
            'tuKhoa',
            'danhMucId',
            'tinhTrang',
            'nguongCanhBao'
        ));
    }
}