<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Services\PhanCongGiaoHangService;
use App\Services\QuyTacDuyetService;
use Illuminate\Support\Facades\Log;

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
            ->where('vaitro.ma_vai_tro', 'giao_hang')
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
            // Don lon chi cho phep admin xac nhan.

            if (
                !app(QuyTacDuyetService::class)
                    ->donHangTuDuyet(
                        (float) $donHang->tong_tien
                    )
                && !Auth::user()?->coVaiTro('admin')
            ) {
                return 'can_admin';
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
            'can_admin' =>
                'Đơn hàng từ 500.000đ phải được quản trị viên xác nhận.',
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
    public static function tuDongChuanBi(
        int $id
    ): array|string {

        // Giai doan 1: Xu ly ton kho.

        $ketQua = DB::transaction(function () use ($id) {

            $donHang = DB::table('donhang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$donHang) {
                return 'khong_ton_tai';
            }

            // Chan don POS.

            if (
                str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
            ) {
                return 'pos_sai_luong';
            }

            // Chuyen khoan phai thanh toan thanh cong.

            if (
                $donHang->phuong_thuc_thanh_toan
                === 'chuyen_khoan'
                && $donHang->trang_thai_thanh_toan
                !== 'da_thanh_toan'
            ) {
                return 'chua_thanh_toan';
            }

            // Don da chuan bi thi khong xuat kho lan hai.

            if ($donHang->trang_thai === 'dang_chuan_bi') {

                return [

                    'trangthai' => 'thanh_cong',

                    'da_xuat_kho_truoc' => true,
                ];
            }

            if ($donHang->trang_thai !== 'da_xac_nhan') {
                return 'khong_hop_le';
            }

            // Tong hop san pham va qua tang.

            $sanPhamCanXuat = DB::table('chitietdonhang')
                ->where('don_hang_id', $id)
                ->selectRaw(
                    'san_pham_id, SUM(so_luong) as tong_so_luong'
                )
                ->groupBy('san_pham_id')
                ->orderBy('san_pham_id')
                ->get();

            if ($sanPhamCanXuat->isEmpty()) {
                return 'khong_co_san_pham';
            }

            $ids = $sanPhamCanXuat
                ->pluck('san_pham_id')
                ->all();

            // Khoa ton kho.

            $tonKho = DB::table('tonkho')
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('san_pham_id');

            // Kiem tra toan bo san pham truoc khi xuat.

            foreach ($sanPhamCanXuat as $item) {

                $soLuong = (int) $item->tong_so_luong;

                $dongKho = $tonKho->get(
                    $item->san_pham_id
                );

                if (!$dongKho || $soLuong <= 0) {
                    return 'khong_du_kho';
                }

                if (
                    (int) $dongKho->so_luong_ton < $soLuong
                    || (int) $dongKho->so_luong_giu < $soLuong
                ) {
                    return 'khong_du_kho';
                }
            }

            $now = now();

            // He thong tu dong thi khong gan ID khach
            // hang vao nguoi thuc hien xuat kho.

            $nguoiDung = Auth::user();

            $nguoiThucHienId = (
                $nguoiDung
                && (
                    $nguoiDung->coVaiTro('admin')
                    || $nguoiDung->coVaiTro('nhan_vien')
                )
            ) ? $nguoiDung->id : null;

            foreach ($sanPhamCanXuat as $item) {

                $sanPhamId = (int) $item->san_pham_id;

                $soLuong = (int) $item->tong_so_luong;

                $dongKho = $tonKho->get($sanPhamId);

                $tonTruoc = (int) $dongKho->so_luong_ton;

                $tonSau = $tonTruoc - $soLuong;

                $giuSau =
                    (int) $dongKho->so_luong_giu
                    - $soLuong;

                // Xuat hang va giai phong so luong giu.

                DB::table('tonkho')
                    ->where('san_pham_id', $sanPhamId)
                    ->update([

                        'so_luong_ton' => $tonSau,

                        'so_luong_giu' => $giuSau,

                        'updated_at' => $now,
                    ]);

                // Luu lich su kho.

                DB::table('lichsukho')->insert([

                    'san_pham_id' => $sanPhamId,

                    'nguoi_thuc_hien_id' =>
                        $nguoiThucHienId,

                    'loai_bien_dong' => 'xuat_ban',

                    'so_luong' => $soLuong,

                    'ton_truoc' => $tonTruoc,

                    'ton_sau' => $tonSau,

                    'don_hang_id' => $id,

                    'ma_tham_chieu' =>
                        $donHang->ma_don_hang,

                    'ghi_chu' =>
                        'Xuất kho chuẩn bị đơn hàng '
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

            return [

                'trangthai' => 'thanh_cong',

                'da_xuat_kho_truoc' => false,
            ];

        }, 3);

        if (!is_array($ketQua)) {
            return $ketQua;
        }

        // Giai doan 2: Phan cong sau khi xuat kho
        // thanh cong va transaction da ket thuc.

        try {

            $phanCong = app(PhanCongGiaoHangService::class)
                ->tuDongPhanCong($id);

            if (
                !in_array(
                    $phanCong,
                    [
                        'thanhcong',
                        'daphancong',
                        'canphancongthucong'
                    ],
                    true
                )
            ) {

                Log::warning(
                    'Tu dong phan cong giao hang chua thanh cong',
                    [
                        'don_hang_id' => $id,

                        'ket_qua' => $phanCong,

                        'ly_do' =>
                            PhanCongGiaoHangService::thongBao(
                                $phanCong
                            ),
                    ]
                );
            }

        } catch (\Throwable $exception) {

            // Loi phan cong khong dao nguoc viec xuat kho.

            report($exception);

            $phanCong = 'loiphancong';
        }

        $ketQua['phancong'] = $phanCong;

        return $ketQua;
    }

    public function chuanBi(
        int $id
    ): RedirectResponse {

        $ketQua = self::tuDongChuanBi($id);

        if ($ketQua === 'khong_ton_tai') {
            abort(404, 'Không tìm thấy đơn hàng.');
        }

        if (!is_array($ketQua)) {

            $thongBao = match ($ketQua) {

                'khong_hop_le' =>
                    'Trạng thái đơn hàng không hợp lệ.',

                'khong_co_san_pham' =>
                    'Đơn hàng không có sản phẩm.',

                'khong_du_kho' =>
                    'Không đủ tồn kho hoặc số lượng hàng đã giữ.',

                'chua_thanh_toan' =>
                    'Đơn chuyển khoản chưa thanh toán đủ.',

                'pos_sai_luong' =>
                    'Đơn POS phải bàn giao tại quầy.',

                default =>
                    'Không thể chuẩn bị đơn hàng.',
            };

            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with('error', $thongBao);
        }

        $phanCong = $ketQua['phancong'] ?? null;

        $tienTo = !empty(
            $ketQua['da_xuat_kho_truoc']
        )

            ? 'Đơn đã xuất kho trước đó. '

            : 'Đã xuất kho thành công. ';

        $thongBao = $tienTo
            . PhanCongGiaoHangService::thongBao($phanCong);

        $loai = in_array(
            $phanCong,
            [
                'thanhcong',
                'daphancong',
                'canphancongthucong'
            ],
            true
        ) ? 'success' : 'error';

        return redirect()
            ->route('quan-ly.don-hang.show', $id)
            ->with($loai, $thongBao);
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

            'xac_nhan_hang_ve' => [
                'nullable',
                'boolean',
            ],
        ]);

        $laAdmin = Auth::user()?->coVaiTro('admin');

        $ketQua = DB::transaction(
            function () use ($id, $data, $laAdmin) {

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

                // Don lon chi admin duoc phan cong.
    
                if (
                    !app(QuyTacDuyetService::class)
                        ->donHangTuDuyet(
                            (float) $donHang->tong_tien
                        )
                    && !$laAdmin
                ) {
                    return 'can_admin';
                }

                if (
                    $donHang->phuong_thuc_thanh_toan
                    === 'chuyen_khoan'
                    && $donHang->trang_thai_thanh_toan
                    !== 'da_thanh_toan'
                ) {
                    return 'chua_thanh_toan';
                }

                $cacPhanCong = DB::table('giaohang')
                    ->where('don_hang_id', $id)
                    ->lockForUpdate()
                    ->get();

                if ($cacPhanCong->count() > 1) {
                    return 'trung_phan_cong';
                }

                $phanCong = $cacPhanCong->first();

                $giaoLai = $phanCong
                    && $phanCong->trang_thai
                    === 'giao_that_bai';

                // Kiem tra dieu kien giao lai.
    
                if ($giaoLai) {

                    if (!$laAdmin) {
                        return 'can_admin';
                    }

                    if ($donHang->trang_thai !== 'dang_giao') {
                        return 'khong_hop_le';
                    }

                    if (empty($data['xac_nhan_hang_ve'])) {
                        return 'chua_nhan_hang_ve';
                    }

                    // Khong tu giao lai neu lan giao cu
                    // da ghi nhan tien hoac vo binh.
    
                    $coGiaoDichTien = DB::table('thanhtoan')
                        ->where('don_hang_id', $id)
                        ->where(
                            'ma_tham_chieu',
                            'GH_' . $phanCong->id
                        )
                        ->where('trang_thai', 'thanh_cong')
                        ->exists();

                    $coGiaoDichVo = DB::table('giaodichvobinh')
                        ->where('don_hang_id', $id)
                        ->exists();

                    if ($coGiaoDichTien || $coGiaoDichVo) {
                        return 'can_doi_soat_truoc';
                    }

                } else {

                    if (
                        $donHang->trang_thai
                        !== 'dang_chuan_bi'
                    ) {
                        return 'khong_hop_le';
                    }

                    if ($phanCong) {
                        return 'da_phan_cong';
                    }
                }

                // Xac minh nhan vien bang ma vai tro.
    
                $nhanVien = DB::table('users')
                    ->join(
                        'vaitro',
                        'users.vai_tro_id',
                        '=',
                        'vaitro.id'
                    )
                    ->where(
                        'users.id',
                        $data['nhan_vien_giao_id']
                    )
                    ->where(
                        'vaitro.ma_vai_tro',
                        'giao_hang'
                    )
                    ->select('users.id')
                    ->first();

                if (!$nhanVien) {
                    return 'nhan_vien_khong_hop_le';
                }

                $now = now();

                if ($giaoLai) {

                    // Giu lich su cu trong ghi chu.
    
                    $ghiChu = trim(
                        (string) $phanCong->ghi_chu
                        . "\n"
                        . 'Admin xác nhận hàng đã về kho.'
                        . "\n"
                        . 'Tài xế lần trước: #'
                        . $phanCong->nhan_vien_giao_id
                        . "\n"
                        . 'Phân công giao lại lúc: '
                        . $now->format('d/m/Y H:i:s')
                    );

                    // Su dung phan cong hien tai,
                    // khong tao them giao hang trung.
    
                    DB::table('giaohang')
                        ->where('id', $phanCong->id)
                        ->update([

                            'nhan_vien_giao_id' =>
                                $nhanVien->id,

                            'nguoi_phan_cong_id' =>
                                Auth::id(),

                            'trang_thai' => 'cho_giao',

                            'ngay_phan_cong' => $now,

                            'ngay_bat_dau' => null,

                            'ngay_hoan_thanh' => null,

                            'ghi_chu' => $ghiChu,

                            'updated_at' => $now,
                        ]);

                    DB::table('donhang')
                        ->where('id', $id)
                        ->update([

                            'trang_thai' => 'dang_chuan_bi',

                            'updated_at' => $now,
                        ]);

                    return 'giao_lai_thanh_cong';
                }

                // Phan cong lan dau.
    
                DB::table('giaohang')->insert([

                    'don_hang_id' => $id,

                    'nhan_vien_giao_id' =>
                        $nhanVien->id,

                    'nguoi_phan_cong_id' =>
                        Auth::id(),

                    'trang_thai' => 'cho_giao',

                    'ngay_phan_cong' => $now,

                    'created_at' => $now,

                    'updated_at' => $now,
                ]);

                return 'thanh_cong';

            },
            3
        );

        if ($ketQua === 'khong_ton_tai') {
            abort(404);
        }

        if ($ketQua === 'can_admin') {
            abort(
                403,
                'Chỉ quản trị viên được thực hiện thao tác này.'
            );
        }

        $thongBao = [

            'khong_hop_le' =>
                'Trạng thái đơn hàng không hợp lệ.',

            'chua_thanh_toan' =>
                'Đơn chuyển khoản chưa thanh toán đủ.',

            'da_phan_cong' =>
                'Đơn hàng đã được phân công.',

            'trung_phan_cong' =>
                'Đơn có nhiều bản ghi giao hàng, cần kiểm tra.',

            'chua_nhan_hang_ve' =>
                'Phải xác nhận đã nhận đủ hàng quay về.',

            'can_doi_soat_truoc' =>
                'Lần giao trước có giao dịch tiền hoặc vỏ bình. Cần đối soát trước khi giao lại.',

            'nhan_vien_khong_hop_le' =>
                'Người được chọn không có vai trò giao hàng.',

        ];

        if (
            $ketQua === 'thanh_cong'
            || $ketQua === 'giao_lai_thanh_cong'
        ) {

            return redirect()
                ->route('quan-ly.don-hang.show', $id)
                ->with(

                    'success',

                    $ketQua === 'giao_lai_thanh_cong'

                    ? 'Đã phân công giao lại thành công.'

                    : 'Đã phân công tài xế thành công.'
                );
        }

        return redirect()
            ->route('quan-ly.don-hang.show', $id)
            ->with(
                'error',
                $thongBao[$ketQua]
                ?? 'Không thể phân công giao hàng.'
            );
    }
}