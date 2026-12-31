<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BaoCaoController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'ky' => ['nullable', 'in:ngay,tuan,thang,nam,tuy_chon'],
            'tu_ngay' => ['nullable', 'date_format:Y-m-d'],
            'den_ngay' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tu_ngay'],
        ]);

        $ky = $data['ky'] ?? 'thang';
        $homNay = now()->startOfDay();

        [$tuNgay, $denNgay] = match ($ky) {
            'ngay' => [$homNay->copy(), $homNay->copy()],
            'tuan' => [$homNay->copy()->startOfWeek(), $homNay->copy()->endOfWeek()],
            'nam' => [$homNay->copy()->startOfYear(), $homNay->copy()->endOfYear()],
            'tuy_chon' => [
                Carbon::parse($data['tu_ngay'] ?? $homNay->toDateString())->startOfDay(),
                Carbon::parse($data['den_ngay'] ?? $homNay->toDateString())->startOfDay()
            ],
            default => [$homNay->copy()->startOfMonth(), $homNay->copy()->endOfMonth()],
        };

        $batDau = $tuNgay->copy()->startOfDay();
        $ketThuc = $denNgay->copy()->endOfDay();

        // Doanh thu theo ngay thu tien, tru hoan tien thanh cong.
        $thanhToan = DB::table('thanhtoan')
            ->where('trang_thai', 'thanh_cong')
            ->whereBetween('ngay_thanh_toan', [$batDau, $ketThuc]);

        $tien = (clone $thanhToan)
            ->selectRaw("COALESCE(SUM(CASE WHEN loai_giao_dich = 'thanh_toan' THEN so_tien ELSE 0 END),0) as da_thu")
            ->selectRaw("COALESCE(SUM(CASE WHEN loai_giao_dich = 'hoan_tien' THEN so_tien ELSE 0 END),0) as da_hoan")
            ->selectRaw("COALESCE(SUM(CASE WHEN phuong_thuc = 'chuyen_khoan' THEN CASE WHEN loai_giao_dich = 'thanh_toan' THEN so_tien ELSE -so_tien END ELSE 0 END),0) as chuyen_khoan")
            ->selectRaw("COALESCE(SUM(CASE WHEN phuong_thuc IN ('cod','tien_mat') THEN CASE WHEN loai_giao_dich = 'thanh_toan' THEN so_tien ELSE -so_tien END ELSE 0 END),0) as tien_mat")
            ->first();

        $donTrongKy = DB::table('donhang')
            ->whereBetween('ngay_dat', [$batDau, $ketThuc]);

        $trangThai = (clone $donTrongKy)
            ->select('trang_thai')
            ->selectRaw('COUNT(*) as so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai')
            ->all();

        $thanhToanDon = (clone $donTrongKy)
            ->select('trang_thai_thanh_toan')
            ->selectRaw('COUNT(*) as so_luong')
            ->groupBy('trang_thai_thanh_toan')
            ->pluck('so_luong', 'trang_thai_thanh_toan')
            ->all();

        $tongDon = (int) (clone $donTrongKy)->count();

        $giaTriDon = (float) (clone $donTrongKy)
            ->where('trang_thai', '<>', 'da_huy')
            ->sum('tong_tien');

        // Tong tien don chua thanh toan tai thoi diem xem.
        $chuaThu = (float) DB::table('donhang as d')
            ->leftJoin('thanhtoan as t', function ($join) {
                $join->on('d.id', '=', 't.don_hang_id')
                    ->where('t.trang_thai', 'thanh_cong');
            })
            ->where('d.trang_thai', '<>', 'da_huy')
            ->where('d.trang_thai_thanh_toan', 'chua_thanh_toan')
            ->groupBy('d.id', 'd.tong_tien')
            ->selectRaw("GREATEST(d.tong_tien - COALESCE(SUM(CASE WHEN t.loai_giao_dich='thanh_toan' THEN t.so_tien ELSE -t.so_tien END),0),0) AS con_thieu")
            ->get()
            ->sum('con_thieu');

        // Cong no con lai sau khi tru cac giao dich thanh cong.
        $congNo = DB::table('congno as c')
            ->leftJoin('thanhtoan as t', function ($join) {
                $join->on('c.don_hang_id', '=', 't.don_hang_id')
                    ->where('t.trang_thai', '=', 'thanh_cong');
            })
            ->whereIn('c.trang_thai', ['cho_duyet', 'dang_no'])
            ->groupBy(
                'c.id',
                'c.khach_hang_id',
                'c.tong_phai_thu',
                'c.han_thanh_toan'
            )
            ->selectRaw("GREATEST(c.tong_phai_thu - COALESCE(SUM(CASE WHEN t.loai_giao_dich='thanh_toan' THEN t.so_tien ELSE -t.so_tien END),0),0) AS con_no")
            ->selectRaw('c.han_thanh_toan as han')
            ->addSelect('c.khach_hang_id')
            ->get();

        $congNoQuaHan = $congNo
            ->filter(fn($no) => $no->han && Carbon::parse($no->han)->isPast())
            ->sum('con_no');

        // Thong ke tai khoan theo vai tro.
        $vaiTro = DB::table('users as u')
            ->leftJoin('vaitro as v', 'v.id', '=', 'u.vai_tro_id')
            ->select('v.ma_vai_tro')
            ->selectRaw('COUNT(*) as so_luong')
            ->groupBy('v.ma_vai_tro')
            ->pluck('so_luong', 'ma_vai_tro')
            ->all();

        $tongTaiKhoan = (int) DB::table('users')->count();

        $tongNhanVien = (int) (
            ($vaiTro['nhan_vien'] ?? 0)
            + ($vaiTro['giao_hang'] ?? 0)
        );

        $tongKhach = (int) ($vaiTro['khach_hang'] ?? 0);

        $khachMoi = (int) DB::table('users as u')
            ->join('vaitro as v', 'v.id', '=', 'u.vai_tro_id')
            ->where('v.ma_vai_tro', 'khach_hang')
            ->whereBetween('u.created_at', [$batDau, $ketThuc])
            ->count();

        // Thong ke san pham va ton kho.
        $soSanPham = (int) DB::table('sanpham')->count();

        $kho = DB::table('tonkho')
            ->selectRaw('COALESCE(SUM(so_luong_ton),0) as tong_ton')
            ->selectRaw('COALESCE(SUM(so_luong_giu),0) as dang_giu')
            ->selectRaw('SUM(CASE WHEN so_luong_ton-so_luong_giu <= 0 THEN 1 ELSE 0 END) as het_hang')
            ->selectRaw('SUM(CASE WHEN so_luong_ton-so_luong_giu > 0 AND so_luong_ton-so_luong_giu < 50 THEN 1 ELSE 0 END) as sap_het')
            ->first();

        $giaoHang = DB::table('giaohang')
            ->whereBetween('ngay_phan_cong', [$batDau, $ketThuc])
            ->select('trang_thai')
            ->selectRaw('COUNT(*) as so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai')
            ->all();
        // Thong ke tra hang.

        $thongKeTraHang = DB::table('yeucautrahang')
            ->whereBetween('created_at', [$batDau, $ketThuc])
            ->select('trang_thai')
            ->selectRaw('COUNT(*) as so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai')
            ->all();
        // Top san pham ban chay, khong tinh qua tang.
        $banChay = DB::table('chitietdonhang as ct')
            ->join('donhang as d', 'd.id', '=', 'ct.don_hang_id')
            ->whereBetween('d.ngay_dat', [$batDau, $ketThuc])
            ->where('d.trang_thai', '<>', 'da_huy')
            ->where('ct.la_qua_tang', 0)
            ->groupBy('ct.san_pham_id', 'ct.ten_san_pham')
            ->select('ct.ten_san_pham')
            ->selectRaw('SUM(ct.so_luong) as so_luong')
            ->selectRaw('SUM(ct.thanh_tien) as thanh_tien')
            ->orderByDesc('so_luong')
            ->limit(10)
            ->get();

        $soLuongDaBan = (int) DB::table('chitietdonhang as ct')
            ->join('donhang as d', 'd.id', '=', 'ct.don_hang_id')
            ->whereBetween('d.ngay_dat', [$batDau, $ketThuc])
            ->where('d.trang_thai', '<>', 'da_huy')
            ->where('ct.la_qua_tang', 0)
            ->sum('ct.so_luong');

        // Du lieu bieu do doanh thu va don hang.
        $doanhThuNgay = (clone $thanhToan)
            ->selectRaw('DATE(ngay_thanh_toan) as ngay')
            ->selectRaw("SUM(CASE WHEN loai_giao_dich='thanh_toan' THEN so_tien ELSE -so_tien END) as tong")
            ->groupByRaw('DATE(ngay_thanh_toan)')
            ->orderBy('ngay')
            ->pluck('tong', 'ngay')
            ->all();

        $donNgay = (clone $donTrongKy)
            ->selectRaw('DATE(ngay_dat) as ngay')
            ->selectRaw('COUNT(*) as tong')
            ->groupByRaw('DATE(ngay_dat)')
            ->orderBy('ngay')
            ->pluck('tong', 'ngay')
            ->all();

        $nhanNgay = $tuNgay->diffInDays($denNgay) + 1;
        $buoc = $nhanNgay > 370
            ? 'month'
            : ($nhanNgay > 90 ? 'week' : 'day');

        $nhan = [];
        $doanhThuBieuDo = [];
        $donBieuDo = [];
        $cursor = $tuNgay->copy()->startOfDay();

        while ($cursor->lte($denNgay)) {
            $cuoi = $cursor->copy();

            if ($buoc === 'month') {
                $cuoi->endOfMonth();
            }

            if ($buoc === 'week') {
                $cuoi->endOfWeek();
            }

            if ($cuoi->gt($denNgay)) {
                $cuoi = $denNgay->copy();
            }

            $tongThu = 0;
            $tongDonNgay = 0;
            $d = $cursor->copy();

            while ($d->lte($cuoi)) {
                $k = $d->toDateString();

                $tongThu += (float) ($doanhThuNgay[$k] ?? 0);
                $tongDonNgay += (int) ($donNgay[$k] ?? 0);

                $d->addDay();
            }

            $nhan[] = $buoc === 'month'
                ? $cursor->format('m/Y')
                : ($buoc === 'week'
                    ? $cursor->format('d/m') . '–' . $cuoi->format('d/m')
                    : $cursor->format('d/m'));

            $doanhThuBieuDo[] = round($tongThu, 2);
            $donBieuDo[] = $tongDonNgay;

            $cursor = $cuoi->copy()->addDay()->startOfDay();
        }

        return view('quanly.baocao.index', compact(
            'ky',
            'tuNgay',
            'denNgay',
            'tien',
            'tongDon',
            'giaTriDon',
            'trangThai',
            'thanhToanDon',
            'chuaThu',
            'congNo',
            'congNoQuaHan',
            'vaiTro',
            'tongTaiKhoan',
            'tongNhanVien',
            'tongKhach',
            'khachMoi',
            'soSanPham',
            'kho',
            'giaoHang',
            'banChay',
            'soLuongDaBan',
            'nhan',
            'doanhThuBieuDo',
            'donBieuDo',
            'thongKeTraHang',
        ));
    }
}
