<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Services\DoiSoatGiaoHangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DoiSoatGiaoHangController extends Controller
{
    public function index(
        Request $request,
        DoiSoatGiaoHangService $dich_vu
    ): View {
        abort_unless($request->user()?->coVaiTro('admin'), 403);

        $du_lieu = $request->validate([
            'ngay' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $ngay = $du_lieu['ngay'] ?? now()->toDateString();

        // Lay nhan vien co don giao thanh cong trong ngay.
        $nhan_vien = DB::table('users as u')
            ->join(
                'giaohang as gh',
                'gh.nhan_vien_giao_id',
                '=',
                'u.id'
            )
            ->where('gh.trang_thai', 'giao_thanh_cong')
            ->whereDate('gh.ngay_hoan_thanh', $ngay)
            ->select('u.id', 'u.name')
            ->distinct()
            ->orderBy('u.name')
            ->get();

        // Tong hop tien va ket qua doi soat tung nhan vien.
        $danh_sach = $nhan_vien->map(
            function ($nguoi) use ($dich_vu, $ngay) {
                $tong_hop = $dich_vu->tong_hop(
                    (int) $nguoi->id,
                    $ngay
                );

                $doi_soat = DB::table('doisoatgiaohang')
                    ->where('nhan_vien_giao_id', $nguoi->id)
                    ->where('ngay_doi_soat', $ngay)
                    ->first();

                return (object) array_merge($tong_hop, [
                    'nhan_vien_id' => (int) $nguoi->id,
                    'ten_nhan_vien' => $nguoi->name,
                    'doi_soat' => $doi_soat,
                ]);
            }
        );

        return view(
            'quanly.doisoatgiaohang.index',
            compact('ngay', 'danh_sach')
        );
    }

    public function show(
        Request $request,
        int $nhan_vien_id,
        DoiSoatGiaoHangService $dich_vu
    ): View {
        abort_unless($request->user()?->coVaiTro('admin'), 403);

        $du_lieu = $request->validate([
            'ngay' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $ngay = $du_lieu['ngay'] ?? now()->toDateString();

        $nhan_vien = DB::table('users')
            ->where('id', $nhan_vien_id)
            ->first();

        abort_if(!$nhan_vien, 404);

        // Lay chi tiet don giao va tien thuc thu.
        $thong_ke = $dich_vu->tong_hop(
            $nhan_vien_id,
            $ngay
        );

        $doi_soat = DB::table('doisoatgiaohang')
            ->where('nhan_vien_giao_id', $nhan_vien_id)
            ->where('ngay_doi_soat', $ngay)
            ->first();

        $chi_tiet = collect($thong_ke['chi_tiet']);

        return view(
            'quanly.doisoatgiaohang.show',
            compact(
                'ngay',
                'nhan_vien',
                'doi_soat',
                'thong_ke',
                'chi_tiet'
            )
        );
    }
}
