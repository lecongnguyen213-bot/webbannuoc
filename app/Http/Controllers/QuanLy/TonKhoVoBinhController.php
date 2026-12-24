<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Services\VoBinh\KiemKeVoBinhService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TonKhoVoBinhController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KIEM TRA QUYEN XEM TON KHO
    |--------------------------------------------------------------------------
    */

    private function kiemTraQuyenXem(): void
    {
        $nguoiDung = auth()->user();

        abort_unless(
            $nguoiDung &&
            (
                $nguoiDung->coVaiTro('admin') ||
                $nguoiDung->coVaiTro('nhan_vien')
            ),
            403,
            'Bạn không có quyền xem tồn kho vỏ bình.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIEM TRA QUYEN KIEM KE
    |--------------------------------------------------------------------------
    */

    private function kiemTraQuyenKiemKe(): void
    {
        $nguoiDung = auth()->user();

        abort_unless(
            $nguoiDung &&
            $nguoiDung->coVaiTro('admin'),
            403,
            'Chỉ quản trị viên được thực hiện kiểm kê vỏ bình.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SACH TON KHO VO BINH
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->kiemTraQuyenXem();

        $thuongHieu = DB::table('sanpham')
            ->where('co_vo_binh', 1)
            ->whereNotNull('thuong_hieu')
            ->selectRaw(
                'LOWER(TRIM(thuong_hieu)) as ma_thuong_hieu'
            )
            ->distinct()
            ->orderBy('ma_thuong_hieu')
            ->pluck('ma_thuong_hieu')
            ->filter()
            ->values();

        $tonKho = DB::table('tonkhovobinh')
            ->get()
            ->keyBy('thuong_hieu');

        $danhSach = $thuongHieu->map(function ($ma) use ($tonKho) {

            $ton = $tonKho->get($ma);

            return (object) [
                'thuong_hieu' => $ma,

                'so_vo_rong' => $ton
                    ? (int) $ton->so_vo_rong
                    : null,

                'da_kiem_ke' => $ton
                    ? (bool) $ton->da_kiem_ke
                    : false,
            ];
        });

        // Lay lich su bien dong ton vo.

        $lichSu = DB::table('lichsutonvobinh as ls')
            ->join(
                'tonkhovobinh as tk',
                'tk.id',
                '=',
                'ls.ton_kho_vo_binh_id'
            )
            ->select(
                'ls.*',
                'tk.thuong_hieu'
            )
            ->orderByDesc('ls.id')
            ->paginate(20);

        return view(
            'quanly.tonkhovobinh.index',
            compact('danhSach', 'lichSu')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIEM KE TON KHO VO BINH
    |--------------------------------------------------------------------------
    */

    public function kiemKe(
        Request $request,
        KiemKeVoBinhService $service
    ) {
        $this->kiemTraQuyenKiemKe();

        $duLieu = $request->validate([

            'thuong_hieu' => [
                'required',
                'string',
                'max:100',
            ],

            'so_vo_thuc_te' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'ghi_chu' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $service->kiemKeDauKy(
            $duLieu['thuong_hieu'],
            (int) $duLieu['so_vo_thuc_te'],
            (int) auth()->id(),
            $duLieu['ghi_chu'] ?? null
        );

        return redirect()
            ->route('quan-ly.ton-kho-vo-binh.index')
            ->with(
                'success',
                'Cập nhật kiểm kê tồn vỏ thành công.'
            );
    }
}