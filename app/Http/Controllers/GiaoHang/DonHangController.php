<?php

namespace App\Http\Controllers\GiaoHang;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\VoBinh\XuLyVoBinhGiaoHangService;

class DonHangController extends Controller
{
    /**
     * Danh sách đơn hàng được phân công cho nhân viên đang đăng nhập.
     */
    public function index(): View
    {
        $donHangs = DB::table('giaohang as gh')
            ->join('donhang as dh', 'dh.id', '=', 'gh.don_hang_id')
            ->where('gh.nhan_vien_giao_id', Auth::id())
            ->where(
                'dh.ma_don_hang',
                'not like',
                'POS-%'
            )
            ->select(
                'gh.id as giao_hang_id',
                'gh.trang_thai as trang_thai_giao',
                'gh.ngay_phan_cong',
                'dh.id',
                'dh.ma_don_hang',
                'dh.ten_nguoi_nhan',
                'dh.so_dien_thoai_nhan',
                'dh.dia_chi_giao',
                'dh.tong_tien',
                'dh.trang_thai'
            )
            ->orderByDesc('gh.ngay_phan_cong')
            ->paginate(10);

        return view(
            'giaohang.donhang.index',
            compact('donHangs')
        );
    }

    /**
     * Xem chi tiết đơn được giao cho chính mình.
     */
    public function show(int $id): View
    {
        $donHang = DB::table('giaohang as gh')
            ->join('donhang as dh', 'dh.id', '=', 'gh.don_hang_id')
            ->where('dh.id', $id)
            ->where('gh.nhan_vien_giao_id', Auth::id())
            ->where(
                'dh.ma_don_hang',
                'not like',
                'POS-%'
            )
            ->select(
                'dh.*',
                'gh.id as giao_hang_id',
                'gh.trang_thai as trang_thai_giao',
                'gh.ngay_phan_cong',
                'gh.ngay_bat_dau',
                'gh.ngay_hoan_thanh'
            )
            ->first();

        abort_if(!$donHang, 404);

        $chiTiet = DB::table('chitietdonhang')
            ->where('don_hang_id', $id)
            ->orderBy('id')
            ->get();

        $giaoDichThanhCong = DB::table('thanhtoan')
            ->where('don_hang_id', $id)
            ->where('trang_thai', 'thanh_cong')
            ->get();

        $tongThu = (int) round((float) $giaoDichThanhCong
            ->where('loai_giao_dich', 'thanh_toan')
            ->sum('so_tien'));

        $tongHoan = (int) round((float) $giaoDichThanhCong
            ->where('loai_giao_dich', 'hoan_tien')
            ->sum('so_tien'));

        $daThuTruoc = max(0, $tongThu - $tongHoan);
        $tongTienDon = (int) round((float) $donHang->tong_tien);
        $soCanThu = max(0, $tongTienDon - $daThuTruoc);

        $voDuKienChuan = $this->chuanHoaVoDuKien(
            json_decode($donHang->vo_doi_du_kien ?? '[]', true)
        );

        return view(
            'giaohang.donhang.show',
            compact(
                'donHang',
                'chiTiet',
                'daThuTruoc',
                'soCanThu',
                'voDuKienChuan'
            )
        );
    }

    /**
     * Nhận đơn và bắt đầu giao.
     */
    public function batDau(int $id): RedirectResponse
    {
        $ketQua = DB::transaction(function () use ($id) {

            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }
            if (
                str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
            ) {
                return 'khong_hop_le';
            }

            if (
                $donHang->phuong_thuc_thanh_toan
                === 'chuyen_khoan'
                && $donHang->trang_thai_thanh_toan
                !== 'da_thanh_toan'
            ) {
                return 'chua_thanh_toan';
            }
            $giaoHang = DB::table('giaohang')
                ->where('don_hang_id', $id)
                ->where('nhan_vien_giao_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if (!$giaoHang) {
                return 'khong_duoc_phan_cong';
            }

            if (
                $donHang->trang_thai !== 'dang_chuan_bi' ||
                $giaoHang->trang_thai !== 'cho_giao'
            ) {
                return 'khong_hop_le';
            }

            $now = now();

            DB::table('giaohang')
                ->where('id', $giaoHang->id)
                ->update([
                    'trang_thai' => 'dang_giao',
                    'ngay_bat_dau' => $now,
                    'updated_at' => $now,
                ]);

            DB::table('donhang')
                ->where('id', $id)
                ->update([
                    'trang_thai' => 'dang_giao',
                    'updated_at' => $now,
                ]);

            return 'thanh_cong';

        }, 3);

        if ($ketQua === 'khong_ton_tai') {
            abort(404);
        }

        if ($ketQua === 'khong_duoc_phan_cong') {
            abort(403, 'Bạn không được phân công đơn hàng này.');
        }

        if ($ketQua === 'khong_hop_le') {
            return redirect()
                ->route('giao-hang.don-hang.show', $id)
                ->with(
                    'error',
                    'Đơn hàng không ở trạng thái chờ giao.'
                );
        }
        if ($ketQua === 'chua_thanh_toan') {

            return redirect()
                ->route('giao-hang.don-hang.show', $id)
                ->with(
                    'error',
                    'Đơn chuyển khoản chưa được thanh toán đầy đủ.'
                );
        }
        return redirect()
            ->route('giao-hang.don-hang.show', $id)
            ->with(
                'success',
                'Đã nhận đơn và bắt đầu giao hàng.'
            );
    }

    /**
     * Hoàn thành giao hàng.
     */
    public function hoanThanh(
        Request $request,
        int $id,
        XuLyVoBinhGiaoHangService $xuLyVo
    ): RedirectResponse {
        $ketQua = DB::transaction(function () use ($request, $id, $xuLyVo) {
            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }
            if (
                str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
            ) {
                return 'khong_hop_le';
            }
            $giaoHang = DB::table('giaohang')
                ->where('don_hang_id', $id)
                ->where('nhan_vien_giao_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if (!$giaoHang) {
                return 'khong_duoc_phan_cong';
            }

            if (
                $donHang->trang_thai !== 'dang_giao' ||
                $giaoHang->trang_thai !== 'dang_giao'
            ) {
                return 'khong_hop_le';
            }

            $phuongThuc = $donHang->phuong_thuc_thanh_toan;

            if (!in_array($phuongThuc, ['cod', 'chuyen_khoan'], true)) {
                return 'phuong_thuc_khong_hop_le';
            }

            $laDonPos = str_starts_with((string) $donHang->ma_don_hang, 'POS-');

            // Chọn một trong hai chế độ đối soát.
            $cheDo = $request->input('che_do_doi_soat');

            if (!in_array($cheDo, ['dung_du_kien', 'chenh_lech'], true)) {
                throw ValidationException::withMessages([
                    'che_do_doi_soat' =>
                        'Vui lòng chọn chế độ xác nhận giao hàng.',
                ]);
            }

            $duKienChuan = $this->chuanHoaVoDuKien(
                json_decode($donHang->vo_doi_du_kien ?? '[]', true)
            );

            $voThucNhan = [];

            if ($cheDo === 'dung_du_kien') {
                foreach ($duKienChuan as $ma => $nhom) {
                    $voThucNhan[$ma] = $nhom['so_vo_doi'];
                }
            } else {
                $voThucNhan = $request->input('vo_thuc_nhan', []);

                if (!is_array($voThucNhan)) {
                    throw ValidationException::withMessages([
                        'vo_thuc_nhan' =>
                            'Dữ liệu vỏ thực nhận không hợp lệ.',
                    ]);
                }
            }

            // Tính lại tiền cọc tại server.
            $ketQuaVo = $this->tinhLaiVoGiaoHang(
                $donHang,
                $duKienChuan,
                $voThucNhan
            );

            $coVoBinh = count($ketQuaVo['nhom']) > 0;

            $tongTienCu = (int) round((float) $donHang->tong_tien);
            $tongTienMoi = (int) round(
                (float) $ketQuaVo['tong_tien_moi']
            );

            $chenhLech = $tongTienMoi - $tongTienCu;

            if ($tongTienMoi < 0) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        'Tổng tiền sau đối soát không hợp lệ.',
                ]);
            }

            if ($cheDo === 'dung_du_kien' && $chenhLech !== 0) {
                throw ValidationException::withMessages([
                    'che_do_doi_soat' =>
                        'Số liệu dự kiến không khớp với đơn hàng.',
                ]);
            }

            $now = now();
            $nhanVienId = (int) Auth::id();
            $ma_tham_chieu_giao_hang = 'GH_' . $giaoHang->id;

            // Khóa toàn bộ giao dịch thanh toán của đơn.
            $cacGiaoDich = DB::table('thanhtoan')
                ->where('don_hang_id', $id)
                ->lockForUpdate()
                ->get();

            $soDuHienTai = 0;
            foreach ($cacGiaoDich as $gd) {
                if ($gd->trang_thai !== 'thanh_cong') {
                    continue;
                }
                $soTienGd = (int) round((float) $gd->so_tien);
                if ($gd->loai_giao_dich === 'thanh_toan') {
                    $soDuHienTai += $soTienGd;
                } elseif ($gd->loai_giao_dich === 'hoan_tien') {
                    $soDuHienTai -= $soTienGd;
                }
            }
            $daThuTruoc = max(0, $soDuHienTai);

            $giaoDichCod = null;
            $soTienThucThu = 0;
            $soTienThuThem = 0;

            if ($phuongThuc === 'cod') {
                $cod = $cacGiaoDich->filter(
                    fn($gd) =>
                        $gd->loai_giao_dich === 'thanh_toan' &&
                        $gd->phuong_thuc === 'cod'
                );

                $daThuTaiQuayPos = $laDonPos
                    && $cacGiaoDich->count() > 0
                    && $cacGiaoDich->every(
                        fn($gd) => $gd->trang_thai === 'thanh_cong' && $gd->phuong_thuc === 'cod'
                    );

                if (!$daThuTaiQuayPos) {
                    if ($cod->count() !== 1 || $cacGiaoDich->count() !== 1) {
                        return 'thieu_giao_dich';
                    }

                    $giaoDichCod = $cod->first();

                    if (
                        $donHang->trang_thai_thanh_toan !== 'chua_thanh_toan' ||
                        $giaoDichCod->trang_thai !== 'cho_xu_ly'
                    ) {
                        return 'thanh_toan_khong_hop_le';
                    }

                    // Nhân viên nhập tiền thực thu từ 0 đến tổng phải thu.
                    $soTienThucThu = $this->doiSoatTienCod(
                        $request,
                        $tongTienMoi
                    );
                } else {
                    $soCanThuLucGiao = max(0, $tongTienMoi - $daThuTruoc);
                    $soTienThuThem = $this->doiSoatTienCod(
                        $request,
                        $soCanThuLucGiao
                    );
                    $soTienThucThu = $daThuTruoc + $soTienThuThem;
                }
            } else {
                // Chuyển khoản: xác minh số tiền đã thanh toán.
                $tongChuyenKhoan = 0;

                foreach ($cacGiaoDich as $gd) {
                    if ($gd->trang_thai === 'cho_xu_ly') {
                        return 'chuyen_khoan_chua_xac_nhan';
                    }

                    if ($gd->trang_thai !== 'thanh_cong') {
                        continue;
                    }

                    if ($gd->phuong_thuc !== 'chuyen_khoan') {
                        return 'thanh_toan_khong_hop_le';
                    }

                    $soTien = (int) round((float) $gd->so_tien);

                    if ($soTien < 0) {
                        return 'thanh_toan_khong_hop_le';
                    }

                    if ($gd->loai_giao_dich === 'thanh_toan') {
                        $tongChuyenKhoan += $soTien;
                    } elseif ($gd->loai_giao_dich === 'hoan_tien') {
                        $tongChuyenKhoan -= $soTien;
                    }
                }

                if (
                    $donHang->trang_thai_thanh_toan !== 'da_thanh_toan' ||
                    $tongChuyenKhoan !== $tongTienCu
                ) {
                    return 'chuyen_khoan_chua_xac_nhan';
                }

                // Chênh lệch phải được xác nhận bằng tiền mặt.
                if ($chenhLech !== 0) {
                    if (!$request->boolean('xac_nhan_tien_mat')) {
                        throw ValidationException::withMessages([
                            'xac_nhan_tien_mat' =>
                                'Phải xác nhận đã thu hoặc hoàn tiền mặt.',
                        ]);
                    }

                    $tienNhap = $request->input('so_tien_tien_mat');

                    if (
                        !is_scalar($tienNhap) ||
                        !preg_match('/^\d+$/D', (string) $tienNhap) ||
                        (int) $tienNhap !== abs($chenhLech)
                    ) {
                        throw ValidationException::withMessages([
                            'so_tien_tien_mat' =>
                                'Số tiền mặt phải bằng khoản chênh lệch.',
                        ]);
                    }
                }
            }

            // Ghi vỏ, cọc và tồn kho trong cùng transaction.
            if ($coVoBinh) {
                $xuLyVo->ghiNhan(
                    $donHang,
                    $giaoHang,
                    $ketQuaVo['nhom'],
                    $nhanVienId
                );
            }

            if ($phuongThuc === 'cod') {
                if ($giaoDichCod !== null) {
                    DB::table('thanhtoan')
                        ->where('id', $giaoDichCod->id)
                        ->update([
                            'so_tien' => $soTienThucThu,
                            'trang_thai' => 'thanh_cong',
                            'nguoi_xac_nhan_id' => $nhanVienId,
                            'ngay_thanh_toan' => $now,
                            'ghi_chu' =>
                                'COD đã thu và đối soát khi giao hàng. ' .
                                'Tiền cọc thực tế: ' .
                                $ketQuaVo['tien_coc_thuc_te'],
                            'ma_tham_chieu' => $ma_tham_chieu_giao_hang,
                            'updated_at' => $now,
                        ]);
                } elseif ($soTienThuThem > 0) {
                    DB::table('thanhtoan')->insert([
                        'ma_giao_dich' => 'COD' . strtoupper(Str::random(23)),
                        'don_hang_id' => $id,
                        'loai_giao_dich' => 'thanh_toan',
                        'phuong_thuc' => 'cod',
                        'so_tien' => $soTienThuThem,
                        'trang_thai' => 'thanh_cong',
                        'ma_tham_chieu' => $ma_tham_chieu_giao_hang,
                        'nguoi_xac_nhan_id' => $nhanVienId,
                        'ngay_thanh_toan' => $now,
                        'ghi_chu' =>
                            'Thu thêm tiền COD khi giao hàng. ' .
                            'Tiền cọc thực tế: ' .
                            $ketQuaVo['tien_coc_thuc_te'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            } elseif ($chenhLech !== 0) {
                $loaiGiaoDich = $chenhLech > 0
                    ? 'thanh_toan'
                    : 'hoan_tien';

                DB::table('thanhtoan')->insert([
                    'ma_giao_dich' =>
                        'TM' . strtoupper(
                            Str::random(24)
                        ),
                    'don_hang_id' => $id,
                    'loai_giao_dich' => $loaiGiaoDich,
                    'phuong_thuc' => 'tien_mat',
                    'so_tien' => abs($chenhLech),
                    'trang_thai' => 'thanh_cong',
                    'ma_tham_chieu' => $ma_tham_chieu_giao_hang,
                    'nguoi_xac_nhan_id' => $nhanVienId,
                    'ngay_thanh_toan' => $now,
                    'ghi_chu' => $chenhLech > 0
                        ? 'Đã thu thêm tiền cọc khi giao hàng.'
                        : 'Đã hoàn tiền cọc bằng tiền mặt khi giao hàng.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $giaoDichDaXacNhan = DB::table('thanhtoan')
                ->where('don_hang_id', $id)
                ->where('trang_thai', 'thanh_cong')
                ->lockForUpdate()
                ->get();

            $soDuThanhToan = 0;

            foreach ($giaoDichDaXacNhan as $giaoDich) {
                $soTienGiaoDich = (float) $giaoDich->so_tien;

                if (
                    !is_finite($soTienGiaoDich) ||
                    $soTienGiaoDich < 0 ||
                    round($soTienGiaoDich) != $soTienGiaoDich
                ) {
                    throw ValidationException::withMessages([
                        'thanh_toan' =>
                            'Có giao dịch thanh toán với số tiền không hợp lệ.',
                    ]);
                }

                $soTienGiaoDich = (int) round($soTienGiaoDich);

                if ($giaoDich->loai_giao_dich === 'thanh_toan') {
                    $soDuThanhToan += $soTienGiaoDich;
                } elseif ($giaoDich->loai_giao_dich === 'hoan_tien') {
                    $soDuThanhToan -= $soTienGiaoDich;
                } else {
                    throw ValidationException::withMessages([
                        'thanh_toan' => 'Loại giao dịch thanh toán không hợp lệ.',
                    ]);
                }
            }

            if ($soDuThanhToan > $tongTienMoi || ($phuongThuc !== 'cod' && $soDuThanhToan !== $tongTienMoi)) {
                throw ValidationException::withMessages([
                    'thanh_toan' =>
                        'Đối soát thanh toán không khớp tổng tiền cuối cùng. '
                        . 'Vui lòng kiểm tra các khoản thu và hoàn tiền.',
                ]);
            }

            DB::table('donhang')
                ->where('id', $id)
                ->update([
                    'tong_tien' => $tongTienMoi,
                    'trang_thai_thanh_toan' => $soDuThanhToan === $tongTienMoi
                        ? 'da_thanh_toan' : 'chua_thanh_toan',
                    'trang_thai' => 'da_giao',
                    'ngay_giao_thanh_cong' => $now,
                    'updated_at' => $now,
                ]);

            // Công nợ COD được ghi nhận ngay khi giao thành công nếu chưa có công nợ.
            if ($phuongThuc === 'cod' && $soDuThanhToan < $tongTienMoi) {
                $daCoCongNo = DB::table('congno')
                    ->where('don_hang_id', $id)
                    ->exists();

                if (!$daCoCongNo) {
                    $soTienConNo = $tongTienMoi - $soDuThanhToan;
                    $tuDuyet = $soTienConNo < 500000;
                    $congNoId = DB::table('congno')->insertGetId([
                        'don_hang_id' => $id,
                        'khach_hang_id' => $donHang->khach_hang_id,
                        'tong_phai_thu' => $tongTienMoi,
                        'han_thanh_toan' => now()->addDay(),
                        'trang_thai' => $tuDuyet ? 'dang_no' : 'cho_duyet',
                        'nguoi_duyet_id' => $tuDuyet ? $nhanVienId : null,
                        'ngay_duyet' => $tuDuyet ? $now : null,
                        'ghi_chu' => 'Cong no COD phat sinh khi giao hang.',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    if ($tuDuyet) {
                        DB::afterCommit(function () use ($congNoId) {
                            app(\App\Services\ThongBaoCongNoService::class)
                                ->guiKhiPhatSinh((int) $congNoId);
                        });
                    }
                }
            }

            $ghiChuCu = trim((string) ($giaoHang->ghi_chu ?? ''));

            $tenCheDo = $cheDo === 'dung_du_kien'
                ? 'Đúng dự kiến'
                : 'Có chênh lệch';

            $ghiChuDoiSoat =
                'Đối soát giao hàng: ' . $tenCheDo
                . '. Tiền cọc thực tế: '
                . number_format(
                    (float) $ketQuaVo['tien_coc_thuc_te'],
                    0,
                    ',',
                    '.'
                )
                . ' VNĐ. Chênh lệch: '
                . number_format(
                    $chenhLech,
                    0,
                    ',',
                    '.'
                )
                . ' VNĐ.';

            if ($phuongThuc === 'cod') {
                $ghiChuDoiSoat .=
                    ' Đã thu COD: '
                    . number_format($soTienThucThu, 0, ',', '.')
                    . ' VNĐ.';
            } elseif ($chenhLech > 0) {
                $ghiChuDoiSoat .=
                    ' Đã thu thêm tiền mặt: '
                    . number_format($chenhLech, 0, ',', '.')
                    . ' VNĐ.';
            } elseif ($chenhLech < 0) {
                $ghiChuDoiSoat .=
                    ' Đã hoàn tiền mặt: '
                    . number_format(abs($chenhLech), 0, ',', '.')
                    . ' VNĐ.';
            }

            $ghiChuMoi = $ghiChuCu !== ''
                ? $ghiChuCu . "\n" . $ghiChuDoiSoat
                : $ghiChuDoiSoat;

            DB::table('giaohang')
                ->where('id', $giaoHang->id)
                ->update([
                    'trang_thai' => 'giao_thanh_cong',
                    'ngay_hoan_thanh' => $now,
                    'ghi_chu' => $ghiChuMoi,
                    'updated_at' => $now,
                ]);

            return 'thanh_cong';
        }, 3);

        if ($ketQua === 'khong_ton_tai') {
            abort(404);
        }

        if ($ketQua === 'khong_duoc_phan_cong') {
            abort(403, 'Bạn không được phân công đơn hàng này.');
        }

        $thongBao = [
            'khong_hop_le' =>
                'Đơn hàng không ở trạng thái đang giao.',
            'phuong_thuc_khong_hop_le' =>
                'Phương thức thanh toán chưa được hỗ trợ.',
            'thieu_giao_dich' =>
                'Giao dịch COD của đơn hàng không hợp lệ.',
            'thanh_toan_khong_hop_le' =>
                'Trạng thái hoặc dữ liệu thanh toán không hợp lệ.',
            'chuyen_khoan_chua_xac_nhan' =>
                'Chưa xác minh đủ tiền chuyển khoản ban đầu.',
        ];

        if ($ketQua !== 'thanh_cong') {
            return redirect()
                ->route('giao-hang.don-hang.show', $id)
                ->with(
                    'error',
                    $thongBao[$ketQua] ?? 'Không thể hoàn thành đơn.'
                );
        }

        return redirect()
            ->route('giao-hang.don-hang.show', $id)
            ->with(
                'success',
                'Đã hoàn thành giao hàng và đối soát thanh toán.'
            );
    }

    /**
     * Chuẩn hóa cấu trúc vo_doi_du_kien về dạng key sha1(thuong_hieu).
     */
    private function chuanHoaVoDuKien(mixed $nhom): array
    {
        if (!is_array($nhom)) {
            throw ValidationException::withMessages([
                'vo_thuc_nhan' =>
                    'Dữ liệu vỏ đơn hàng không hợp lệ.',
            ]);
        }

        if ($nhom === []) {
            return [];
        }

        if (array_is_list($nhom) && isset($nhom[0]['thuong_hieu'])) {
            $chuan = [];
            foreach ($nhom as $dong) {
                if (!is_array($dong)) {
                    throw ValidationException::withMessages([
                        'vo_thuc_nhan' => 'Dữ liệu vỏ POS không hợp lệ.',
                    ]);
                }

                $tenHang = trim((string) ($dong['thuong_hieu'] ?? ''));
                $soBinh = (int) ($dong['so_binh'] ?? 0);
                $soDoi = (int) ($dong['so_vo_tra'] ?? 0);
                $mucCoc = (float) ($dong['muc_coc_moi_vo'] ?? 0);

                if ($tenHang === '' || $soBinh <= 0) {
                    throw ValidationException::withMessages([
                        'vo_thuc_nhan' => 'Thiếu thương hiệu hoặc số bình vỏ POS.',
                    ]);
                }

                $maChuan = sha1(mb_strtolower($tenHang, 'UTF-8'));
                $chuan[$maChuan] = [
                    'thuong_hieu' => $tenHang,
                    'so_binh' => $soBinh,
                    'so_vo_doi' => $soDoi,
                    'muc_coc' => [
                        [
                            'so_luong' => $soBinh,
                            'tien_coc' => $mucCoc,
                        ],
                    ],
                ];
            }

            return $chuan;
        }

        return $nhom;
    }

    /**
     * Kiểm tra số vỏ thực nhận và tính lại tiền cọc.
     */
    private function tinhLaiVoGiaoHang(
        object $donHang,
        array $nhom,
        array $voThucNhan
    ): array {
        $ketQua = [];
        $tongCoc = 0;

        foreach ($nhom as $ma => $thongTin) {
            if (
                !is_array($thongTin) ||
                !isset(
                $thongTin['thuong_hieu'],
                $thongTin['so_binh'],
                $thongTin['so_vo_doi'],
                $thongTin['muc_coc']
            ) ||
                !is_array($thongTin['muc_coc'])
            ) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        'Đơn hàng thiếu dữ liệu mức cọc đã chốt. '
                        . 'Cần đối chiếu đơn trước khi giao.',
                ]);
            }

            $thuongHieu = trim(
                (string) $thongTin['thuong_hieu']
            );

            $maChuan = sha1(
                mb_strtolower($thuongHieu, 'UTF-8')
            );

            if ($thuongHieu === '' || $ma !== $maChuan) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        'Mã thương hiệu không hợp lệ.',
                ]);
            }

            $soBinh = filter_var(
                $thongTin['so_binh'],
                FILTER_VALIDATE_INT
            );

            $soDuKien = filter_var(
                $thongTin['so_vo_doi'],
                FILTER_VALIDATE_INT
            );

            if (
                $soBinh === false ||
                $soBinh <= 0 ||
                $soDuKien === false ||
                $soDuKien < 0 ||
                $soDuKien > $soBinh
            ) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        "Số bình {$thuongHieu} không hợp lệ.",
                ]);
            }

            $soNhap = $voThucNhan[$ma] ?? null;

            if (
                !is_scalar($soNhap) ||
                !preg_match('/^\d+$/D', (string) $soNhap)
            ) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        "Vui lòng nhập số vỏ {$thuongHieu} thực nhận.",
                ]);
            }

            $soThucNhan = filter_var(
                $soNhap,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 0,
                        'max_range' => $soBinh,
                    ],
                ]
            );

            if ($soThucNhan === false) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        "Số vỏ {$thuongHieu} vượt giới hạn.",
                ]);
            }

            $cacMuc = [];
            $tongSoLuong = 0;

            foreach ($thongTin['muc_coc'] as $dong) {
                if (
                    !is_array($dong) ||
                    !isset(
                    $dong['so_luong'],
                    $dong['tien_coc']
                )
                ) {
                    throw ValidationException::withMessages([
                        'vo_thuc_nhan' =>
                            'Dữ liệu mức cọc không hợp lệ.',
                    ]);
                }

                $soLuong = filter_var(
                    $dong['so_luong'],
                    FILTER_VALIDATE_INT
                );

                $tienCoc = $dong['tien_coc'];

                if (
                    $soLuong === false ||
                    $soLuong <= 0 ||
                    !is_numeric($tienCoc) ||
                    !is_finite((float) $tienCoc) ||
                    (float) $tienCoc < 0
                ) {
                    throw ValidationException::withMessages([
                        'vo_thuc_nhan' =>
                            'Số lượng hoặc mức cọc không hợp lệ.',
                    ]);
                }

                $tongSoLuong += $soLuong;

                $cacMuc[] = [
                    'so_luong' => $soLuong,
                    'tien_coc' => (float) $tienCoc,
                ];
            }

            if ($tongSoLuong !== $soBinh) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        "Chi tiết mức cọc {$thuongHieu} "
                        . 'không khớp số bình giao.',
                ]);
            }

            usort(
                $cacMuc,
                fn($a, $b) =>
                    $b['tien_coc'] <=> $a['tien_coc']
            );

            $voConDuocDoi = $soThucNhan;
            $tienCocMoi = 0;

            foreach ($cacMuc as $dong) {
                $soDuocDoi = min(
                    $voConDuocDoi,
                    $dong['so_luong']
                );

                $voConDuocDoi -= $soDuocDoi;

                $tienCocMoi +=
                    ($dong['so_luong'] - $soDuocDoi)
                    * $dong['tien_coc'];
            }

            $tienCocMoi = round($tienCocMoi, 2);

            $ketQua[$ma] = [
                'thuong_hieu' => $thuongHieu,
                'so_binh' => $soBinh,
                'so_vo_du_kien' => $soDuKien,
                'so_vo_thuc_nhan' => $soThucNhan,
                'so_vo_can_coc' => $soBinh - $soThucNhan,
                'tien_coc_moi' => $tienCocMoi,
            ];

            $tongCoc += $tienCocMoi;
        }

        foreach (array_keys($voThucNhan) as $ma) {
            if (!array_key_exists($ma, $nhom)) {
                throw ValidationException::withMessages([
                    'vo_thuc_nhan' =>
                        'Có thương hiệu không thuộc đơn hàng.',
                ]);
            }
        }

        $tongCoc = round($tongCoc, 2);

        $cocDuKien = (float) (
            $donHang->tien_coc_vo_du_kien ?? 0
        );

        return [
            'nhom' => $ketQua,
            'tien_coc_du_kien' => $cocDuKien,
            'tien_coc_thuc_te' => $tongCoc,
            'chenh_lech_tien_coc' =>
                round($tongCoc - $cocDuKien, 2),
            'tong_tien_moi' => round(
                (float) $donHang->tong_tien
                - $cocDuKien
                + $tongCoc,
                2
            ),
        ];
    }

    /**
     * Kiểm tra tiền COD nhập vào không vượt quá giới hạn tối đa cho phép.
     */
    private function doiSoatTienCod(
        Request $request,
        int $soTienToiDa
    ): int {
        if ($soTienToiDa < 0) {
            throw ValidationException::withMessages([
                'so_tien_thuc_thu' =>
                    'Tổng tiền sau khi tính lại cọc không hợp lệ.',
            ]);
        }

        $soTienNhap = $request->input('so_tien_thuc_thu');

        if (
            !is_scalar($soTienNhap) ||
            !preg_match('/^\d+$/D', (string) $soTienNhap)
        ) {
            throw ValidationException::withMessages([
                'so_tien_thuc_thu' =>
                    'Vui lòng nhập số tiền thực tế đã thu.',
            ]);
        }

        $soTienThucThu = filter_var(
            $soTienNhap,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                ],
            ]
        );

        if ($soTienThucThu === false) {
            throw ValidationException::withMessages([
                'so_tien_thuc_thu' =>
                    'Số tiền thực thu không hợp lệ.',
            ]);
        }

        if ($soTienThucThu > $soTienToiDa) {
            throw ValidationException::withMessages([
                'so_tien_thuc_thu' =>
                    'Tiền thực thu vượt số tiền phải thu. '
                    . 'Số tiền tối đa được thu là '
                    . number_format(
                        $soTienToiDa,
                        0,
                        ',',
                        '.'
                    )
                    . ' VNĐ.',
            ]);
        }

        return $soTienThucThu;
    }
    // Ghi nhan giao hang that bai.

    public function giaoThatBai(
        Request $request,
        int $id
    ): RedirectResponse {

        $data = $request->validate([

            'ly_do' => [
                'required',
                'string',
                'max:1000',
            ],

            'xac_nhan_chua_giao' => [
                'required',
                'accepted',
            ],
        ]);

        DB::transaction(function () use ($id, $data) {

            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$donHang, 404);

            $giaoHang = DB::table('giaohang')
                ->where('don_hang_id', $id)
                ->where('nhan_vien_giao_id', Auth::id())
                ->lockForUpdate()
                ->first();

            abort_if(!$giaoHang, 403);

            if (
                str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
                || $donHang->trang_thai !== 'dang_giao'
                || $giaoHang->trang_thai !== 'dang_giao'
            ) {

                throw ValidationException::withMessages([

                    'ly_do' =>
                        'Đơn hàng không ở trạng thái có thể báo giao thất bại.',
                ]);
            }

            $now = now();

            $ghiChu = trim(

                (string) $giaoHang->ghi_chu

                . "\n"

                . 'Giao thất bại lúc: '

                . $now->format('d/m/Y H:i:s')

                . "\n"

                . 'Tài xế: #' . Auth::id()

                . "\n"

                . 'Lý do: ' . $data['ly_do']
            );

            DB::table('giaohang')
                ->where('id', $giaoHang->id)
                ->update([

                    'trang_thai' =>
                        'giao_that_bai',

                    'ngay_hoan_thanh' => $now,

                    'ghi_chu' => $ghiChu,

                    'updated_at' => $now,
                ]);

            // Khong tu huy don.
            // Khong hoan tien.
            // Khong cap nhat ton kho.
            // Cho admin kiem tra hang quay ve.

        }, 3);

        return redirect()
            ->route('giao-hang.don-hang.show', $id)
            ->with(

                'success',

                'Đã ghi nhận giao hàng thất bại. '
                . 'Vui lòng bàn giao hàng về cửa hàng '
                . 'và chờ quản trị viên xử lý.'
            );
    }
}