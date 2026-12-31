<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class DonHangController extends Controller
{
    public function index(Request $request): View
    {
        $tuKhoa = trim((string) $request->query('q', ''));
        $trangThai = $request->query('trang_thai', '');
        $thanhToan = $request->query('thanh_toan', '');

        $query = DB::table('donhang');

        // Tìm kiếm theo mã đơn, tên hoặc số điện thoại.
        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('ma_don_hang', 'like', "%{$tuKhoa}%")
                    ->orWhere('ten_nguoi_nhan', 'like', "%{$tuKhoa}%")
                    ->orWhere('so_dien_thoai_nhan', 'like', "%{$tuKhoa}%");
            });
        }

        $trangThaiHopLe = [
            'cho_xac_nhan',
            'da_xac_nhan',
            'dang_chuan_bi',
            'dang_giao',
            'da_giao',
            'da_huy',
        ];

        if (in_array($trangThai, $trangThaiHopLe, true)) {
            $query->where('trang_thai', $trangThai);
        }

        $thanhToanHopLe = [
            'chua_thanh_toan',
            'da_thanh_toan',
            'hoan_tien',
        ];

        if (in_array($thanhToan, $thanhToanHopLe, true)) {
            $query->where('trang_thai_thanh_toan', $thanhToan);
        }

        $tongTienDonHang = (clone $query)->sum('tong_tien');

        $donHangs = $query
            ->orderByDesc('ngay_dat')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('quanly.donhang.index', compact(
            'donHangs',
            'tuKhoa',
            'trangThai',
            'thanhToan',
            'tongTienDonHang'
        ));
    }

    public function show(int $id): View
    {
        $donHang = DB::table('donhang')
            ->where('id', $id)
            ->first();

        abort_if($donHang === null, 404);

        $chiTiet = DB::table('chitietdonhang')
            ->where('don_hang_id', $id)
            ->orderBy('id')
            ->get();

        $giaoDich = DB::table('thanhtoan')
            ->where('don_hang_id', $id)
            ->orderByDesc('id')
            ->get();

        $khuyenMai = DB::table('khuyenmaidonhang')
            ->where('don_hang_id', $id)
            ->first();

        // Danh sách nhân viên có vai trò giao hàng.
        $nhanVienGiao = DB::table('users')
            ->join('vaitro', 'users.vai_tro_id', '=', 'vaitro.id')
            ->where('vaitro.ten_vai_tro', 'Nhân viên giao hàng')
            ->select('users.id', 'users.name')
            ->orderBy('users.name')
            ->get();

        // Thông tin phân công hiện tại.
        $phanCong = DB::table('giaohang')
            ->join(
                'users',
                'giaohang.nhan_vien_giao_id',
                '=',
                'users.id'
            )
            ->where('giaohang.don_hang_id', $id)
            ->select(
                'giaohang.*',
                'users.name as ten_nhan_vien_giao'
            )
            ->orderByDesc('giaohang.id')
            ->first();

        $lichSuXuLy = collect();

        // 1. Lịch sử xác nhận đơn hàng.
        if ($donHang->ngay_xac_nhan) {
            $nguoiXacNhan = DB::table('users')
                ->where('id', $donHang->nhan_vien_xac_nhan_id)
                ->value('name');

            $lichSuXuLy->push([
                'hanh_dong' => 'Xác nhận đơn hàng',
                'nguoi_thuc_hien' => $nguoiXacNhan ?? 'Hệ thong tự động',
                'thoi_gian' => $donHang->ngay_xac_nhan,
            ]);
        }

        // 2. Lịch sử xác nhận thanh toán.
        $thanhToanDaXacNhan = DB::table('thanhtoan as tt')
            ->leftJoin('users as u', 'u.id', '=', 'tt.nguoi_xac_nhan_id')
            ->where('tt.don_hang_id', $id)
            ->where('tt.loai_giao_dich', 'thanh_toan')
            ->where('tt.trang_thai', 'thanh_cong')
            ->whereNotNull('tt.ngay_thanh_toan')
            ->select(
                'tt.phuong_thuc',
                'tt.ngay_thanh_toan',
                'u.name as ten_nguoi_xac_nhan'
            )
            ->orderBy('tt.ngay_thanh_toan')
            ->get();

        foreach ($thanhToanDaXacNhan as $tt) {
            $nguoiThucHien = $tt->ten_nguoi_xac_nhan;

            // Webhook SePay không có nhân viên xác nhận.
            if (!$nguoiThucHien && $tt->phuong_thuc === 'chuyen_khoan') {
                $nguoiThucHien = 'Hệ thống thanh toán';
            }

            $lichSuXuLy->push([
                'hanh_dong' => $tt->phuong_thuc === 'cod'
                    ? 'Xác nhận đã thu tiền COD'
                    : 'Xác nhận thanh toán chuyển khoản',
                'nguoi_thuc_hien' => $nguoiThucHien ?? 'Không xác định',
                'thoi_gian' => $tt->ngay_thanh_toan,
            ]);
        }

        // 3. Lịch sử chuẩn bị và xuất kho.
        $lichSuXuatKho = DB::table('lichsukho as ls')
            ->leftJoin('users as u', 'u.id', '=', 'ls.nguoi_thuc_hien_id')
            ->where('ls.don_hang_id', $id)
            ->where('ls.loai_bien_dong', 'xuat_ban')
            ->select(
                'ls.nguoi_thuc_hien_id',
                'u.name as ten_nguoi_xuat',
                DB::raw('MIN(ls.created_at) as thoi_gian')
            )
            ->groupBy('ls.nguoi_thuc_hien_id', 'u.name')
            ->get();

        foreach ($lichSuXuatKho as $xuatKho) {
            if ($xuatKho->thoi_gian) {
                $lichSuXuLy->push([
                    'hanh_dong' => 'Chuẩn bị đơn và xuất kho',
                    'nguoi_thuc_hien' => 'hệ thống tự động',
                    'thoi_gian' => $xuatKho->thoi_gian,
                ]);
            }
        }

        // 4. Lịch sử giao hàng.
        $lichSuGiaoHang = DB::table('giaohang as gh')
            ->leftJoin(
                'users as nguoi_phan_cong',
                'nguoi_phan_cong.id',
                '=',
                'gh.nguoi_phan_cong_id'
            )
            ->leftJoin(
                'users as nguoi_giao',
                'nguoi_giao.id',
                '=',
                'gh.nhan_vien_giao_id'
            )
            ->where('gh.don_hang_id', $id)
            ->select(
                'gh.ngay_phan_cong',
                'gh.ngay_bat_dau',
                'gh.ngay_hoan_thanh',
                'nguoi_phan_cong.name as ten_nguoi_phan_cong',
                'nguoi_giao.name as ten_nguoi_giao'
            )
            ->orderBy('gh.id')
            ->get();

        foreach ($lichSuGiaoHang as $gh) {
            if ($gh->ngay_phan_cong) {
                $lichSuXuLy->push([
                    'hanh_dong' => 'Phân công giao hàng',
                    'nguoi_thuc_hien' =>
                        $gh->ten_nguoi_phan_cong ?? 'Hệ thống tự động',
                    'thoi_gian' => $gh->ngay_phan_cong,
                ]);
            }

            if ($gh->ngay_bat_dau) {
                $lichSuXuLy->push([
                    'hanh_dong' => 'Bắt đầu giao hàng',
                    'nguoi_thuc_hien' =>
                        $gh->ten_nguoi_giao ?? 'Không xác định',
                    'thoi_gian' => $gh->ngay_bat_dau,
                ]);
            }

            if ($gh->ngay_hoan_thanh) {
                $lichSuXuLy->push([
                    'hanh_dong' => 'Hoàn thành giao hàng',
                    'nguoi_thuc_hien' =>
                        $gh->ten_nguoi_giao ?? 'Không xác định',
                    'thoi_gian' => $gh->ngay_hoan_thanh,
                ]);
            }
        }

        $lichSuXuLy = $lichSuXuLy
            ->sortBy('thoi_gian')
            ->values();

        // Chỉ đọc tổng tiền cọc đã xác nhận gắn với giao dịch vỏ của đơn.
        // Không thay đổi dữ liệu cọc dự kiến đã chốt khi đặt hàng.
        $tienCocThucTe = null;

        if ($donHang->trang_thai === 'da_giao') {
            $tienCocThucTe = (float) DB::table('giaodichtiencoc as c')
                ->join(
                    'giaodichvobinh as v',
                    'v.id',
                    '=',
                    'c.giao_dich_vo_binh_id'
                )
                ->where('v.don_hang_id', $id)
                ->where('c.trang_thai', 'da_xac_nhan')
                ->selectRaw(
                    "COALESCE(SUM(CASE WHEN c.loai_giao_dich IN ('thu_coc', 'dieu_chinh_tang') THEN c.so_tien ELSE -c.so_tien END), 0) AS tong"
                )
                ->value('tong');
        }
        $congNoPos = null;

        if (
            str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            )
        ) {

            $congNoPos = DB::table('congno')
                ->where('don_hang_id', $id)
                ->first();
        }
        return view('quanly.donhang.show', compact(
            'donHang',
            'chiTiet',
            'giaoDich',
            'khuyenMai',
            'nhanVienGiao',
            'phanCong',
            'lichSuXuLy',
            'tienCocThucTe',
            'congNoPos'
        ));
    }

    /**
     * Xác nhận đơn hàng.
     *
     * - COD:
     *   - Chỉ xác nhận đơn.
     *   - Không ghi nhận thanh toán tại đây.
     *   - Thu tiền khi nhân viên hoàn thành giao hàng.
     *
     * - Chuyển khoản:
     *   - Chỉ xác nhận đơn khi thanh toán đã thành công.
     *   - Không cập nhật bảng thanhtoan.
     *   - Không tự thay đổi trạng thái thanh toán.
     */
    public function xacNhan(Request $request, int $id): RedirectResponse
    {
        $ketQua = DB::transaction(function () use ($id) {

            // Khóa đơn hàng, tránh xác nhận đồng thời.
            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }

            if ($donHang->trang_thai !== 'cho_xac_nhan') {
                return 'khong_hop_le';
            }

            $phuongThuc = strtolower(
                trim((string) $donHang->phuong_thuc_thanh_toan)
            );

            $laChuyenKhoan = in_array(
                $phuongThuc,
                ['chuyen_khoan', 'chuyenkhoan'],
                true
            );

            $laCod = $phuongThuc === 'cod';

            if (!$laChuyenKhoan && !$laCod) {
                return 'phuong_thuc_khong_hop_le';
            }

            $laDonPos = str_starts_with((string) $donHang->ma_don_hang, 'POS-');
            if ($laDonPos) {
                return 'pos_sai_luong';
            }

            if ($laChuyenKhoan) {

                // Chỉ cho phép xác nhận đơn đã thanh toán.
                if ($donHang->trang_thai_thanh_toan !== 'da_thanh_toan') {
                    return 'chua_thanh_toan';
                }

                // Kiểm tra bản ghi thanh toán tương ứng.
                $cacThanhToan = DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('phuong_thuc', 'chuyen_khoan')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($cacThanhToan->count() !== 1) {
                    return 'giao_dich_khong_hop_le';
                }

                $thanhToan = $cacThanhToan->first();

                if (
                    $thanhToan->trang_thai !== 'thanh_cong' ||
                    $thanhToan->ngay_thanh_toan === null
                ) {
                    return 'thanh_toan_khong_hop_le';
                }

                // Không ghi nhận tiền lần thứ hai.
                // Không thay đổi trạng thái thanh toán.
            } elseif (!$laDonPos) {
                // Với đơn COD thường, kiểm tra có giao dịch COD chờ xử lý nếu đã tạo.
                $cacCodChoXuLy = DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('phuong_thuc', 'cod')
                    ->where('trang_thai', 'cho_xu_ly')
                    ->lockForUpdate()
                    ->get();

                if ($cacCodChoXuLy->count() > 1) {
                    return 'giao_dich_khong_hop_le';
                }
            }

            $now = now();

            DB::table('donhang')
                ->where('id', $id)
                ->update([
                    'trang_thai' => 'da_xac_nhan',
                    'nhan_vien_xac_nhan_id' => Auth::id(),
                    'ngay_xac_nhan' => $now,
                    'updated_at' => $now,
                ]);

            return $laChuyenKhoan
                ? 'thanh_cong_chuyen_khoan'
                : 'thanh_cong_cod';

        }, 3);

        if (in_array($ketQua, ['thanh_cong_chuyen_khoan', 'thanh_cong_cod'], true)) {
            $xuLy = self::tuDongChuanBi($id);
            $trangThai = is_array($xuLy) ? $xuLy['trangthai'] : $xuLy;

            if ($trangThai !== 'thanh_cong') {
                return redirect()
                    ->route('quan-ly.don-hang.show', $id)
                    ->with('error', 'Đơn đã xác nhận nhưng chưa xuất kho/phân công: ' . $trangThai);
            }
        }

        if ($ketQua === 'khong_ton_tai') {
            abort(404, 'Không tìm thấy đơn hàng.');
        }

        $thongBaoLoi = [
            'pos_sai_luong' =>
                'Đơn POS phải được duyệt tại phân hệ công nợ, không sử dụng quy trình giao hàng online.',
            'khong_hop_le' =>
                'Đơn hàng không còn ở trạng thái chờ xác nhận.',

            'phuong_thuc_khong_hop_le' =>
                'Phương thức thanh toán chưa được hỗ trợ.',

            'chua_thanh_toan' =>
                'Đơn hàng chưa được xác nhận thanh toán. '
                . 'Vui lòng chờ hệ thống SePay đối chiếu giao dịch.',

            'giao_dich_khong_hop_le' =>
                'Không tìm thấy duy nhất một giao dịch thanh toán '
                . 'chuyển khoản hợp lệ.',

            'thanh_toan_khong_hop_le' =>
                'Trạng thái giao dịch thanh toán chưa hợp lệ. '
                . 'Vui lòng kiểm tra lại.',
        ];

        if (isset($thongBaoLoi[$ketQua])) {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with('error', $thongBaoLoi[$ketQua]);
        }

        $thongBao = $ketQua === 'thanh_cong_chuyen_khoan'
            ? 'Đã xác nhận đơn hàng đã thanh toán chuyển khoản. '
            . 'Có thể tiếp tục chuẩn bị và giao hàng.'
            : 'Đã xác nhận đơn hàng COD. '
            . 'Thanh toán sẽ được ghi nhận khi hoàn thành giao hàng.';

        return redirect()
            ->route('quan-ly.don-hang.show', $id)
            ->with('success', $thongBao);
    }

    /**
     * Chuẩn bị đơn hàng và xuất kho.
     * Hỗ trợ cả đơn POS chưa giữ hàng trước đó và đơn thường đã giữ hàng.
     */
    public static function tuDongChuanBi(int $id): array|string
    {
        return DB::transaction(function () use ($id) {

            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }

            if ($donHang->trang_thai !== 'da_xac_nhan') {
                return 'khong_hop_le';
            }

            $phuongThuc = strtolower(
                trim((string) $donHang->phuong_thuc_thanh_toan)
            );

            if (
                in_array(
                    $phuongThuc,
                    ['chuyen_khoan', 'chuyenkhoan'],
                    true
                ) &&
                $donHang->trang_thai_thanh_toan !== 'da_thanh_toan'
            ) {
                return 'chua_thanh_toan';
            }

            $laDonPos = str_starts_with((string) $donHang->ma_don_hang, 'POS-');
            if ($laDonPos) {
                return 'pos_sai_luong';
            }
            // Lấy tổng số lượng cần xuất theo sản phẩm.
            $sanPhamCanXuat = DB::table('chitietdonhang')
                ->where('don_hang_id', $id)
                ->select(
                    'san_pham_id',
                    DB::raw('SUM(so_luong) as tong_so_luong')
                )
                ->groupBy('san_pham_id')
                ->orderBy('san_pham_id')
                ->get();

            if ($sanPhamCanXuat->isEmpty()) {
                return 'khong_co_san_pham';
            }

            // Khóa các dòng tồn kho.
            $ids = $sanPhamCanXuat
                ->pluck('san_pham_id')
                ->all();

            $tonKho = DB::table('tonkho')
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('san_pham_id');

            // Kiểm tra số lượng tồn và số lượng đã giữ.
            foreach ($sanPhamCanXuat as $item) {
                $soLuong = (int) $item->tong_so_luong;
                $dongKho = $tonKho->get($item->san_pham_id);

                if (!$dongKho || $soLuong <= 0) {
                    return 'khong_du_kho';
                }

                $tonHienTai = (int) $dongKho->so_luong_ton;
                $giuHienTai = (int) $dongKho->so_luong_giu;

                // Đơn POS chờ xác nhận chưa giữ hàng trước đó (trừ khi đã có so_luong_giu đủ).
                $daGiuDu = $giuHienTai >= $soLuong;
                $khaDungDu = ($tonHienTai - $giuHienTai) >= $soLuong;

                if ($tonHienTai < $soLuong || (!$daGiuDu && (!$laDonPos || !$khaDungDu))) {
                    return 'khong_du_kho';
                }
            }

            $now = now();

            // Xuất kho và giải phóng số lượng giữ (nếu đã giữ).
            foreach ($sanPhamCanXuat as $item) {

                $sanPhamId = (int) $item->san_pham_id;
                $soLuong = (int) $item->tong_so_luong;

                $dongKho = $tonKho->get($sanPhamId);

                $tonTruoc = (int) $dongKho->so_luong_ton;
                $tonSau = $tonTruoc - $soLuong;
                $giuTruoc = (int) $dongKho->so_luong_giu;
                $giuSau = $giuTruoc >= $soLuong ? ($giuTruoc - $soLuong) : $giuTruoc;

                DB::table('tonkho')
                    ->where('san_pham_id', $sanPhamId)
                    ->update([
                        'so_luong_ton' => $tonSau,
                        'so_luong_giu' => $giuSau,
                        'updated_at' => $now,
                    ]);

                DB::table('lichsukho')->insert([
                    'san_pham_id' => $sanPhamId,
                    'nguoi_thuc_hien_id' => Auth::id(),
                    'loai_bien_dong' => 'xuat_ban',
                    'so_luong' => $soLuong,
                    'ton_truoc' => $tonTruoc,
                    'ton_sau' => $tonSau,
                    'don_hang_id' => $id,
                    'ma_tham_chieu' => $donHang->ma_don_hang,
                    'ghi_chu' =>
                        'Xuất kho khi bắt đầu chuẩn bị đơn hàng '
                        . $donHang->ma_don_hang,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('donhang')
                ->where('id', $id)
                ->update([
                    'trang_thai' => 'dang_chuan_bi',
                    'updated_at' => $now,
                ]);

            // Tự phân công sau khi xuất kho thành công.
            $phanCong = app(
                \App\Services\PhanCongGiaoHangService::class
            )->tuDongPhanCong($id);

            return [
                'trangthai' => 'thanh_cong',
                'phancong' => $phanCong,
            ];

        }, 3);
    }

    public function chuanBi(int $id): RedirectResponse
    {
        $ketQua = self::tuDongChuanBi($id);

        $phanCong = is_array($ketQua)
            ? $ketQua['phancong']
            : null;

        $ketQua = is_array($ketQua)
            ? $ketQua['trangthai']
            : $ketQua;

        if ($ketQua === 'khong_ton_tai') {
            abort(404, 'Không tìm thấy đơn hàng.');
        }

        if ($ketQua === 'khong_hop_le') {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(
                    'error',
                    'Chỉ có thể chuẩn bị đơn hàng đã được xác nhận.'
                );
        }

        if ($ketQua === 'khong_co_san_pham') {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(
                    'error',
                    'Đơn hàng không có sản phẩm để xuất kho.'
                );
        }

        if ($ketQua === 'khong_du_kho') {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(
                    'error',
                    'Không đủ tồn kho hoặc số lượng hàng đã giữ để xuất.'
                );
        }

        if ($ketQua === 'chua_thanh_toan') {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(
                    'error',
                    'Đơn chuyển khoản chưa được xác nhận thanh toán, '
                    . 'không thể chuẩn bị và xuất kho.'
                );
        }
        if ($ketQua === 'pos_sai_luong') {

            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(
                    'error',
                    'Đơn POS phải được bàn giao tại quầy.'
                );
        }
        return redirect()
            ->route('quan-ly.don-hang.show', $id)
            ->with(
                'success',
                $phanCong === 'thanhcong'
                ? 'Đã xuất kho và tự động phân công nhân viên giao hàng.'
                : 'Đã xuất kho. Chưa tự phân công được nhân viên; vui lòng phân công thủ công.'
            );
    }

    /**
     * Phân công nhân viên giao hàng thủ công.
     */
    public function phanCongGiao(
        Request $request,
        int $id
    ): RedirectResponse {
        $data = $request->validate([
            'nhan_vien_giao_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        $ketQua = DB::transaction(function () use ($id, $data) {

            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }

            if ($donHang->trang_thai !== 'dang_chuan_bi') {
                return 'khong_hop_le';
            }

            $nhanVien = DB::table('users')
                ->join(
                    'vaitro',
                    'users.vai_tro_id',
                    '=',
                    'vaitro.id'
                )
                ->where('users.id', $data['nhan_vien_giao_id'])
                ->where(
                    'vaitro.ten_vai_tro',
                    'Nhân viên giao hàng'
                )
                ->select('users.id')
                ->first();

            if (!$nhanVien) {
                return 'nhan_vien_khong_hop_le';
            }

            $daPhanCong = DB::table('giaohang')
                ->where('don_hang_id', $id)
                ->exists();

            if ($daPhanCong) {
                return 'da_phan_cong';
            }

            $now = now();

            DB::table('giaohang')->insert([
                'don_hang_id' => $id,
                'nhan_vien_giao_id' => $nhanVien->id,
                'nguoi_phan_cong_id' => Auth::id(),
                'trang_thai' => 'cho_giao',
                'ngay_phan_cong' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return 'thanh_cong';

        }, 3);

        if ($ketQua === 'khong_ton_tai') {
            abort(404, 'Không tìm thấy đơn hàng.');
        }

        $thongBao = [
            'khong_hop_le' =>
                'Chỉ có thể phân công đơn hàng đang chuẩn bị.',

            'nhan_vien_khong_hop_le' =>
                'Nhân viên được chọn không có vai trò giao hàng.',

            'da_phan_cong' =>
                'Đơn hàng này đã được phân công giao hàng.',
        ];

        if ($ketQua !== 'thanh_cong') {
            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with('error', $thongBao[$ketQua]);
        }

        return redirect()
            ->route('quan-ly.don-hang.show', $id)
            ->with(
                'success',
                'Đã phân công nhân viên giao hàng thành công.'
            );
    }
}