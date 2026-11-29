<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TraHangController extends Controller
{
    public function index(Request $request)
    {
        $trangThai = $request->query('trang_thai');

        $query = DB::table('yeucautrahang as yc')
            ->join('donhang as dh', 'dh.id', '=', 'yc.don_hang_id')
            ->join('users as u', 'u.id', '=', 'yc.khach_hang_id')
            ->select(
                'yc.*',
                'dh.ma_don_hang',
                'dh.tong_tien',
                'u.name as ten_khach_hang'
            );

        if ($trangThai && in_array($trangThai, [
            'cho_duyet', 'da_duyet', 'tu_choi',
            'cho_nhan_hang', 'cho_hoan_tien', 'da_hoan_tien'
        ], true)) {
            $query->where('yc.trang_thai', $trangThai);
        }

        $yeuCaus = $query->orderByDesc('yc.id')
            ->paginate(10)
            ->withQueryString();

        return view('quanly.trahang.index', compact('yeuCaus', 'trangThai'));
    }

    public function show(int $id)
    {
        $yeuCau = DB::table('yeucautrahang as yc')
            ->join('donhang as dh', 'dh.id', '=', 'yc.don_hang_id')
            ->join('users as u', 'u.id', '=', 'yc.khach_hang_id')
            ->where('yc.id', $id)
            ->select(
                'yc.*',
                'dh.ma_don_hang',
                'dh.tong_tien',
                'dh.trang_thai as trang_thai_don_hang',
                'u.name as ten_khach_hang'
            )
            ->first();

        abort_if(!$yeuCau, 404);

        $chiTiet = DB::table('chitietdonhang')
            ->where('don_hang_id', $yeuCau->don_hang_id)
            ->orderBy('id')
            ->get();

        return view('quanly.trahang.show', compact('yeuCau', 'chiTiet'));
    }

    public function duyet(Request $request, int $id)
    {
        $data = $request->validate([
            'so_tien_duoc_duyet' => ['required', 'numeric', 'gt:0'],
        ]);

        try {
            DB::transaction(function () use ($id, $data) {
                $yc = DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$yc, 404);

                if ($yc->trang_thai !== 'cho_duyet') {
                    throw new \DomainException('Yêu cầu đã được xử lý.');
                }

                if ((float) $data['so_tien_duoc_duyet'] >
                    (float) $yc->so_tien_de_nghi) {
                    throw ValidationException::withMessages([
                        'so_tien_duoc_duyet' =>
                            'Số tiền duyệt không được vượt số tiền khách đề nghị.'
                    ]);
                }

                DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->update([
                        'so_tien_duoc_duyet' => $data['so_tien_duoc_duyet'],
                        'trang_thai' => 'cho_nhan_hang',
                        'nguoi_duyet_id' => Auth::id(),
                        'ngay_duyet' => now(),
                        'updated_at' => now(),
                    ]);
            }, 3);

            return back()->with('success',
                'Đã duyệt yêu cầu. Chờ nhận và kiểm tra hàng trả.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tuChoi(Request $request, int $id)
    {
        $data = $request->validate([
            'ly_do_tu_choi' => ['required', 'string', 'max:3000'],
        ]);

        try {
            DB::transaction(function () use ($id, $data) {
                $yc = DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$yc, 404);

                if ($yc->trang_thai !== 'cho_duyet') {
                    throw new \DomainException('Yêu cầu đã được xử lý.');
                }

                DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->update([
                        'trang_thai' => 'tu_choi',
                        'ly_do_tu_choi' => $data['ly_do_tu_choi'],
                        'nguoi_duyet_id' => Auth::id(),
                        'ngay_duyet' => now(),
                        'updated_at' => now(),
                    ]);
            }, 3);

            return back()->with('success', 'Đã từ chối yêu cầu trả hàng.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function xacNhanNhanHang(int $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $yc = DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$yc, 404);

                if ($yc->trang_thai !== 'cho_nhan_hang') {
                    throw new \DomainException(
                        'Yêu cầu chưa ở bước nhận hàng trả.'
                    );
                }

                DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->update([
                        'trang_thai' => 'cho_hoan_tien',
                        'updated_at' => now(),
                    ]);

                // Chưa nhập lại kho tại đây:
                // cần xác định hàng trả còn đủ điều kiện bán.
            }, 3);

            return back()->with('success',
                'Đã xác nhận nhận và kiểm tra hàng. Chờ hoàn tiền.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function xacNhanHoanTien(Request $request, int $id)
    {
        $data = $request->validate([
            'ma_tham_chieu' => ['nullable', 'string', 'max:100'],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($id, $data) {
                $yc = DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$yc, 404);

                if ($yc->trang_thai !== 'cho_hoan_tien') {
                    throw new \DomainException(
                        'Yêu cầu chưa đủ điều kiện xác nhận hoàn tiền.'
                    );
                }

                $soTien = (float) $yc->so_tien_duoc_duyet;

                if ($soTien <= 0) {
                    throw new \DomainException('Số tiền hoàn không hợp lệ.');
                }

                // Khóa đơn hàng để đồng bộ với các giao dịch khác.
                $donHang = DB::table('donhang')
                    ->where('id', $yc->don_hang_id)
                    ->lockForUpdate()
                    ->first();

                if (!$donHang || $donHang->trang_thai !== 'da_giao') {
                    throw new \DomainException(
                        'Trạng thái đơn hàng không hợp lệ.'
                    );
                }

                // Không ghi hoàn tiền vượt số tiền đã thực thu.
                $daThu = DB::table('thanhtoan')
                    ->where('don_hang_id', $donHang->id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('trang_thai', 'thanh_cong')
                    ->sum('so_tien');

                $daHoanHoacChoHoan = DB::table('thanhtoan')
                    ->where('don_hang_id', $donHang->id)
                    ->where('loai_giao_dich', 'hoan_tien')
                    ->whereIn('trang_thai', ['thanh_cong', 'cho_xu_ly'])
                    ->sum('so_tien');

                if (
                    round($soTien, 2) >
                    round((float) $daThu - (float) $daHoanHoacChoHoan, 2)
                ) {
                    throw new \DomainException(
                        'Số tiền hoàn vượt số tiền thực thu còn lại.'
                    );
                }

                DB::table('thanhtoan')->insert([
                    'ma_giao_dich' => 'HT-' . Str::upper(Str::random(20)),
                    'don_hang_id' => $donHang->id,
                    'loai_giao_dich' => 'hoan_tien',
                    'phuong_thuc' => $yc->phuong_thuc_hoan_tien,
                    'so_tien' => $soTien,
                    'trang_thai' => 'thanh_cong',
                    'ma_tham_chieu' => $data['ma_tham_chieu'] ?? null,
                    'nguoi_xac_nhan_id' => Auth::id(),
                    'ngay_thanh_toan' => now(),
                    'ghi_chu' => 'Hoàn tiền yêu cầu trả hàng #' . $yc->id
                        . '. ' . ($data['ghi_chu'] ?? ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('yeucautrahang')
                    ->where('id', $id)
                    ->update([
                        'trang_thai' => 'da_hoan_tien',
                        'nguoi_hoan_tien_id' => Auth::id(),
                        'ngay_hoan_tien' => now(),
                        'updated_at' => now(),
                    ]);
            }, 3);

            return back()->with('success',
                'Đã ghi nhận giao dịch hoàn tiền thành công.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
