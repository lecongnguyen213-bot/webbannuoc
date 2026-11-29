<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ThongKeTruyCapController extends Controller
{
    public function index(Request $request): View
    {
        // Route chi danh cho Admin.
        abort_unless(
            $request->user()?->coVaiTro('admin'),
            403
        );
        // 2. Xac dinh khoang thoi gian thong ke.
        $duLieu = $request->validate([
            'ky' => ['nullable', 'in:hom_nay,7_ngay,30_ngay,tuy_chon'],
            'tu_ngay' => ['nullable', 'date_format:Y-m-d'],
            'den_ngay' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $ky = $duLieu['ky'] ?? '7_ngay';
        $homNay = now()->startOfDay();

        [$tuNgay, $denNgay] = match ($ky) {
            'hom_nay' => [
                $homNay->copy(),
                $homNay->copy(),
            ],
            '30_ngay' => [
                $homNay->copy()->subDays(29),
                $homNay->copy(),
            ],
            'tuy_chon' => [
                Carbon::parse(
                    $duLieu['tu_ngay'] ?? $homNay->toDateString()
                )->startOfDay(),
                Carbon::parse(
                    $duLieu['den_ngay'] ?? $homNay->toDateString()
                )->startOfDay(),
            ],
            default => [
                $homNay->copy()->subDays(6),
                $homNay->copy(),
            ],
        };

        if ($tuNgay->gt($denNgay)) {
            $denNgay = $tuNgay->copy();
        }

        $batDau = $tuNgay->copy()->startOfDay();
        $ketThuc = $denNgay->copy()->endOfDay();

        // 3. Truy van du lieu trong ky.
        $truyCap = DB::table('luottruycap')
            ->whereBetween('thoi_diem', [$batDau, $ketThuc]);

        $tongLuotXem = (clone $truyCap)->count();

        $tongPhien = (clone $truyCap)
            ->distinct()
            ->count('ma_phien');

        $khachDuyNhat = (clone $truyCap)
            ->distinct()
            ->count('ma_khach');

        // 4. Uoc tinh phien dang hoat dong trong 5 phut.
        $dangHoatDong = DB::table('luottruycap')
            ->where('thoi_diem', '>=', now()->subMinutes(5))
            ->distinct()
            ->count('ma_phien');

        // 5. So sanh luot xem hom nay va hom qua.
        $luotHomNay = DB::table('luottruycap')
            ->whereBetween('thoi_diem', [
                now()->startOfDay(),
                now()->endOfDay(),
            ])
            ->count();

        $luotHomQua = DB::table('luottruycap')
            ->whereBetween('thoi_diem', [
                now()->subDay()->startOfDay(),
                now()->subDay()->endOfDay(),
            ])
            ->count();

        $tangTruong = $luotHomQua > 0
            ? round(
                (($luotHomNay - $luotHomQua) / $luotHomQua) * 100,
                1
            )
            : null;

        // 6. Tong hop luot xem va phien theo ngay.
        $theoNgay = (clone $truyCap)
            ->selectRaw('DATE(thoi_diem) as ngay')
            ->selectRaw('COUNT(*) as luot_xem')
            ->selectRaw('COUNT(DISTINCT ma_phien) as so_phien')
            ->groupByRaw('DATE(thoi_diem)')
            ->orderBy('ngay')
            ->get()
            ->keyBy('ngay');

        $nhanBieuDo = [];
        $luotXemBieuDo = [];
        $phienBieuDo = [];

        $ngay = $tuNgay->copy();

        while ($ngay->lte($denNgay)) {
            $khoa = $ngay->toDateString();
            $banGhi = $theoNgay->get($khoa);

            $nhanBieuDo[] = $ngay->format('d/m');
            $luotXemBieuDo[] = (int) ($banGhi->luot_xem ?? 0);
            $phienBieuDo[] = (int) ($banGhi->so_phien ?? 0);

            $ngay->addDay();
        }

        // 7. Trang duoc truy cap nhieu nhat.
        $trangPhoBien = (clone $truyCap)
            ->select('duong_dan', 'loai_trang')
            ->selectRaw('COUNT(*) as luot_xem')
            ->groupBy('duong_dan', 'loai_trang')
            ->orderByDesc('luot_xem')
            ->limit(10)
            ->get();

        // 8. San pham duoc xem nhieu nhat.

        // 8. Top san pham duoc xem nhieu nhat, kem ten san pham.
        $sanPhamPhoBien = (clone $truyCap)
            ->leftJoin(
                'sanpham',
                'luottruycap.san_pham_id',
                '=',
                'sanpham.id'
            )
            ->where('luottruycap.loai_trang', 'chi_tiet_san_pham')
            ->whereNotNull('luottruycap.san_pham_id')
            ->select(
                'luottruycap.san_pham_id',
                'sanpham.ten_san_pham'
            )
            ->selectRaw('COUNT(*) as luot_xem')
            ->groupBy(
                'luottruycap.san_pham_id',
                'sanpham.ten_san_pham'
            )
            ->orderByDesc('luot_xem')
            ->limit(10)
            ->get();
        // 9. Thong ke theo thiet bi.
        $thietBi = (clone $truyCap)
            ->select('thiet_bi')
            ->selectRaw('COUNT(*) as luot_xem')
            ->groupBy('thiet_bi')
            ->pluck('luot_xem', 'thiet_bi')
            ->all();

        return view('quanly.truycap.index', compact(
            'ky',
            'tuNgay',
            'denNgay',
            'tongLuotXem',
            'tongPhien',
            'khachDuyNhat',
            'dangHoatDong',
            'luotHomNay',
            'luotHomQua',
            'tangTruong',
            'nhanBieuDo',
            'luotXemBieuDo',
            'phienBieuDo',
            'trangPhoBien',
            'sanPhamPhoBien',
            'thietBi'
        ));
    }
}
