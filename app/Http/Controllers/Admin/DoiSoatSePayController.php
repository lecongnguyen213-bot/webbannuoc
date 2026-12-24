<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DoiSoatSePayController extends Controller
{
    /**
     * Danh sach giao dich SePay.
     */
    public function index(Request $request)
    {
        $trangThai = $request->query(
            'trang_thai',
            'can_kiem_tra'
        );

        if (
            !in_array(
                $trangThai,
                [
                    'can_kiem_tra',
                    'cho_doi_soat',
                    'da_ghi_nhan',
                    'tat_ca',
                ],
                true
            )
        ) {
            $trangThai = 'can_kiem_tra';
        }

        $timKiem = trim(
            (string) $request->query('tim_kiem', '')
        );

        $truyVan = DB::table('giaodich_sepay as gd')
            ->leftJoin(
                'donhang as dh',
                'dh.id',
                '=',
                'gd.don_hang_id'
            )
            ->select(
                'gd.*',
                'dh.ma_don_hang'
            );

        if ($trangThai !== 'tat_ca') {
            $truyVan->where(
                'gd.trang_thai',
                $trangThai
            );
        }

        if ($timKiem !== '') {

            $truyVan->where(function ($q) use ($timKiem) {

                $q->where(
                    'gd.noi_dung',
                    'like',
                    '%' . $timKiem . '%'
                )->orWhere(
                    'gd.ma_tham_chieu',
                    'like',
                    '%' . $timKiem . '%'
                )->orWhere(
                    'dh.ma_don_hang',
                    'like',
                    '%' . $timKiem . '%'
                );

                if (ctype_digit($timKiem)) {
                    $q->orWhere(
                        'gd.sepay_id',
                        $timKiem
                    );
                }
            });
        }

        $giaoDichs = $truyVan
            ->orderByDesc('gd.id')
            ->paginate(20)
            ->withQueryString();

        $thongKe = DB::table('giaodich_sepay')
            ->selectRaw(
                'trang_thai,
                 COUNT(*) as so_luong,
                 COALESCE(SUM(so_tien),0) as tong_tien'
            )
            ->groupBy('trang_thai')
            ->get()
            ->keyBy('trang_thai');

        return view('admin.sepay.index', compact(
            'giaoDichs',
            'thongKe',
            'trangThai',
            'timKiem'
        ));
    }

    /**
     * Hien thi chi tiet giao dich.
     */
    public function show(int $id)
    {
        $giaoDich = DB::table('giaodich_sepay as gd')
            ->leftJoin(
                'donhang as dh',
                'dh.id',
                '=',
                'gd.don_hang_id'
            )
            ->select(
                'gd.*',

                'dh.ma_don_hang',

                'dh.ten_nguoi_nhan',

                'dh.so_dien_thoai_nhan',

                'dh.email_khach_hang',

                'dh.trang_thai as trang_thai_don',

                'dh.phuong_thuc_thanh_toan',

                'dh.trang_thai_thanh_toan'
            )
            ->where('gd.id', $id)
            ->first();

        abort_if(!$giaoDich, 404);

        return view(
            'admin.sepay.show',
            compact('giaoDich')
        );
    }

    /**
     * Xu ly doi soat thu cong.
     */
    public function ghiNhanCongNo(
        Request $request,
        int $id
    ) {
        abort_unless(
            $request->user()?->coVaiTro('admin'),
            403
        );

        // Xu ly ket qua doi soat tien du hoac tien den muon.
        if ($request->has('ket_qua')) {
            return $this->xacNhanDoiSoat(
                $request,
                $id
            );
        }

        // Giu lai chuc nang ghi nhan cong no COD.
        $duLieu = $request->validate([
            'ma_don_hang' => [
                'required',
                'string',
                'max:60',
            ],

            'xac_nhan' => ['accepted'],

            'ghi_chu' => [
                'required',
                'string',
                'min:10',
                'max:500',
            ],
        ]);

        DB::transaction(function () use ($id, $duLieu) {

            $giaoDich = DB::table('giaodich_sepay')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (
                !$giaoDich
                || $giaoDich->trang_thai !== 'can_kiem_tra'
                || (float) $giaoDich->so_tien_doi_soat > 0
                || (float) $giaoDich->so_tien_ap_dung > 0
                || $giaoDich->ket_qua_doi_soat !== null
            ) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Giao dịch không đủ điều kiện ghi nhận công nợ COD.',
                ]);
            }

            $donHang = DB::table('donhang')
                ->where(
                    'ma_don_hang',
                    trim($duLieu['ma_don_hang'])
                )
                ->lockForUpdate()
                ->first();

            if (
                !$donHang
                || $donHang->phuong_thuc_thanh_toan
                    !== 'cod'
                || $donHang->trang_thai !== 'da_giao'
            ) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Chỉ hỗ trợ công nợ của đơn COD đã giao.',
                ]);
            }

            if (
                $giaoDich->don_hang_id !== null
                && (int) $giaoDich->don_hang_id
                    !== (int) $donHang->id
            ) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Giao dịch đã liên kết với đơn khác.',
                ]);
            }

            $congNo = DB::table('congno')
                ->where('don_hang_id', $donHang->id)
                ->where(
                    'khach_hang_id',
                    $donHang->khach_hang_id
                )
                ->where('trang_thai', 'dang_no')
                ->lockForUpdate()
                ->first();

            if (!$congNo) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Đơn không có công nợ đang mở đã duyệt.',
                ]);
            }

            $maGiaoDich =
                'CNSEPAY' . $giaoDich->sepay_id;

            if (
                DB::table('thanhtoan')
                    ->where(
                        'ma_giao_dich',
                        $maGiaoDich
                    )
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Giao dịch đã được ghi nhận.',
                ]);
            }

            $daThu = DB::table('thanhtoan')
                ->where('don_hang_id', $donHang->id)
                ->where('trang_thai', 'thanh_cong')
                ->lockForUpdate()
                ->get()
                ->sum(fn ($tt) =>
                    $tt->loai_giao_dich === 'hoan_tien'
                        ? -(float) $tt->so_tien
                        : (float) $tt->so_tien
                );

            $conLai = round(
                max(
                    0,
                    (float) $congNo->tong_phai_thu
                        - $daThu
                ),
                2
            );

            $tienNhan = round(
                (float) $giaoDich->so_tien,
                2
            );

            if (
                $tienNhan <= 0
                || $tienNhan > $conLai
            ) {
                throw ValidationException::withMessages([
                    'ma_don_hang' =>
                        'Tiền nhận không được vượt công nợ còn lại.',
                ]);
            }

            DB::table('thanhtoan')->insert([
                'ma_giao_dich' => $maGiaoDich,

                'don_hang_id' => $donHang->id,

                'loai_giao_dich' => 'thanh_toan',

                'phuong_thuc' => 'chuyen_khoan',

                'so_tien' => $tienNhan,

                'trang_thai' => 'thanh_cong',

                'ma_tham_chieu' =>
                    $giaoDich->ma_tham_chieu,

                'nguoi_xac_nhan_id' => auth()->id(),

                'ngay_thanh_toan' => now(),

                'ghi_chu' =>
                    'Admin đối soát SePay #'
                    . $giaoDich->sepay_id
                    . ': '
                    . $duLieu['ghi_chu'],

                'created_at' => now(),

                'updated_at' => now(),
            ]);

            if (
                round($conLai - $tienNhan, 2) === 0.0
            ) {
                DB::table('congno')
                    ->where('id', $congNo->id)
                    ->update([
                        'trang_thai' => 'da_thanh_toan',

                        'updated_at' => now(),
                    ]);

                DB::table('donhang')
                    ->where('id', $donHang->id)
                    ->update([
                        'trang_thai_thanh_toan' =>
                            'da_thanh_toan',

                        'updated_at' => now(),
                    ]);
            }

            DB::table('giaodich_sepay')
                ->where('id', $id)
                ->update([
                    'don_hang_id' => $donHang->id,

                    'trang_thai' => 'da_ghi_nhan',

                    'so_tien_ap_dung' => $tienNhan,

                    'ly_do' =>
                        'Admin #'
                        . auth()->id()
                        . ' đối soát: '
                        . $duLieu['ghi_chu'],

                    'updated_at' => now(),
                ]);

        }, 3);

        return redirect()
            ->route('quan-ly.sepay.show', $id)
            ->with(
                'success',
                'Đã ghi nhận tiền thu công nợ.'
            );
    }

    /**
     * Xac nhan ket qua doi soat.
     *
     * Khong tu dong hoan tien.
     * Khong ghi nhan thanh toan lan thu hai.
     */
    private function xacNhanDoiSoat(
        Request $request,
        int $id
    ) {

        $duLieu = $request->validate([
            'ket_qua' => [
                'required',
                'in:dung,khong_dung',
            ],

            'ghi_chu' => [
                'required',
                'string',
                'min:10',
                'max:500',
            ],

            'xac_nhan' => ['accepted'],
        ]);

        DB::transaction(function () use (
            $id,
            $duLieu
        ) {

            $giaoDich = DB::table('giaodich_sepay')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (
                !$giaoDich
                || $giaoDich->trang_thai
                    !== 'can_kiem_tra'
                || (float) $giaoDich->so_tien_doi_soat <= 0
                || $giaoDich->ket_qua_doi_soat !== null
            ) {
                throw ValidationException::withMessages([
                    'ket_qua' =>
                        'Giao dịch không còn đủ điều kiện đối soát.',
                ]);
            }

            DB::table('giaodich_sepay')
                ->where('id', $id)
                ->update([
                    'ket_qua_doi_soat' =>
                        $duLieu['ket_qua'],

                    'ghi_chu_doi_soat' =>
                        $duLieu['ghi_chu'],

                    'nguoi_doi_soat_id' => auth()->id(),

                    'ngay_doi_soat' => now(),

                    'trang_thai' =>
                        $duLieu['ket_qua'] === 'dung'
                            ? 'da_ghi_nhan'
                            : 'can_kiem_tra',

                    'updated_at' => now(),
                ]);

        }, 3);

        return redirect()
            ->route('quan-ly.sepay.show', $id)
            ->with(
                'success',
                'Đã lưu kết quả đối soát. Hệ thống không thực hiện hoàn tiền tự động.'
            );
    }
}