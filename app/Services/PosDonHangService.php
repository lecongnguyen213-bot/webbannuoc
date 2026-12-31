<?php

namespace App\Services;

use App\Models\DonHang;
use App\Services\KiemTraCongNoService;
use App\Models\ChiTietDonHang;
use App\Models\SanPham;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\VoBinh\TonKhoVoBinhService;
class PosDonHangService
{
    // Tiền cọc lấy từ sanpham.tien_coc_vo theo thương hiệu.

    /*
    |--------------------------------------------------------------------------
    | 1. TẠO ĐƠN POS
    |--------------------------------------------------------------------------
    */
    public function luuDon(
        array $duLieu,
        int $nhanVienId
    ): DonHang {
        return DB::transaction(function () use ($duLieu, $nhanVienId) {

            $maYeuCau = $duLieu['ma_yeu_cau'] ?? null;
            if (
                !is_string($maYeuCau) ||
                !preg_match('/\A[a-f0-9]{32}\z/D', $maYeuCau)
            ) {
                $this->baoLoi('ma_yeu_cau', 'Mã yêu cầu POS không hợp lệ.');
            }

            // Khóa nhân viên để tuần tự hóa các lần gửi lại
            // cùng một yêu cầu từ cùng tài khoản.
            $nhanVien = User::with('vaitro')
                ->whereKey($nhanVienId)
                ->lockForUpdate()
                ->first();
            if (
                !$nhanVien ||
                !in_array(
                    $nhanVien->vaitro?->ma_vai_tro,
                    ['admin', 'nhan_vien'],
                    true
                )
            ) {
                $this->baoLoi('quyen', 'Không có quyền tạo đơn POS.');
            }

            $maDonTheoYeuCau = 'POS-' . strtoupper($maYeuCau);
            $donDaLuu = DonHang::where(
                'ma_don_hang',
                $maDonTheoYeuCau
            )->first();

            if ($donDaLuu) {
                return $donDaLuu;
            }

            $khachHang = User::with('vaitro')
                ->whereKey($duLieu['khach_hang_id'] ?? null)
                ->lockForUpdate()
                ->first();

            if (!$khachHang || !$khachHang->laKhachHang()) {
                $this->baoLoi(
                    'khach_hang_id',
                    'Khách hàng không hợp lệ.'
                );
            }

            // Cung quy tac chan no cho POS va dat hang online.
            app(KiemTraCongNoService::class)
                ->kiemTraDuocMuaHang((int) $khachHang->id);

            $gioHang = $duLieu['san_pham'] ?? [];

            if (!is_array($gioHang) || empty($gioHang)) {
                $this->baoLoi('san_pham', 'Giỏ hàng trống.');
            }

            $ids = [];

            foreach ($gioHang as $dong) {
                if (
                    !is_array($dong) ||
                    !filter_var($dong['id'] ?? null, FILTER_VALIDATE_INT) ||
                    filter_var(
                        $dong['so_luong'] ?? null,
                        FILTER_VALIDATE_INT
                    ) === false ||
                    (int) $dong['so_luong'] <= 0
                ) {
                    $this->baoLoi(
                        'san_pham',
                        'Dữ liệu giỏ hàng không hợp lệ.'
                    );
                }

                $ids[] = (int) $dong['id'];
            }

            if (count($ids) !== count(array_unique($ids))) {
                $this->baoLoi(
                    'san_pham',
                    'Giỏ hàng có sản phẩm trùng.'
                );
            }

            $sanPhams = SanPham::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $tonKho = DB::table('tonkho')
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('san_pham_id');

            $chiTiet = [];
            $nhomVo = [];
            $tongTienHang = 0;

            foreach ($gioHang as $dong) {
                $id = (int) $dong['id'];
                $soLuong = (int) $dong['so_luong'];

                $sanPham = $sanPhams->get($id);
                $ton = $tonKho->get($id);

                if (!$sanPham || !(bool) $sanPham->trang_thai) {
                    $this->baoLoi(
                        'san_pham',
                        'Có sản phẩm ngừng kinh doanh.'
                    );
                }

                if (!$ton) {
                    $this->baoLoi(
                        'san_pham',
                        "Chưa có tồn kho: {$sanPham->ten_san_pham}."
                    );
                }

                $khaDung = (int) $ton->so_luong_ton
                    - (int) $ton->so_luong_giu;

                if ($khaDung < $soLuong) {
                    $this->baoLoi(
                        'san_pham',
                        "Không đủ tồn kho: {$sanPham->ten_san_pham}."
                    );
                }

                $donGia = $this->soTien(
                    $sanPham->gia_ban,
                    'gia_ban'
                );

                $thanhTien = $donGia * $soLuong;

                $tongTienHang += $thanhTien;

                $chiTiet[] = [
                    'san_pham_id' => $id,
                    'ten_san_pham' => $sanPham->ten_san_pham,
                    'don_vi_tinh' => $sanPham->don_vi_tinh,
                    'so_luong' => $soLuong,
                    'don_gia' => $donGia,
                    'thanh_tien' => $thanhTien,
                ];

                if ((bool) $sanPham->co_vo_binh) {
                    $thuongHieu = trim(
                        (string) $sanPham->thuong_hieu
                    );

                    if ($thuongHieu === '') {
                        $this->baoLoi(
                            'san_pham',
                            'Nước bình phải có thương hiệu.'
                        );
                    }

                    $khoa = mb_strtolower(
                        $thuongHieu,
                        'UTF-8'
                    );

                    if (!isset($nhomVo[$khoa])) {
                        $nhomVo[$khoa] = [
                            'thuong_hieu' => $thuongHieu,
                            'so_binh' => 0,
                            'so_vo_tra' => 0,
                            'so_vo_thieu' => 0,
                            'tien_coc' => 0,
                            'muc_coc_moi_vo' => $this->soTien(
                                $sanPham->tien_coc_vo,
                                'tien_coc_vo'
                            ),
                        ];
                    }

                    $mucCoc = $this->soTien(
                        $sanPham->tien_coc_vo,
                        'tien_coc_vo'
                    );
                    if ($mucCoc <= 0) {
                        $this->baoLoi(
                            'tien_coc_vo',
                            "Chưa cấu hình mức cọc vỏ cho {$thuongHieu}."
                        );
                    }
                    if ($nhomVo[$khoa]['muc_coc_moi_vo'] !== $mucCoc) {
                        $this->baoLoi(
                            'tien_coc_vo',
                            "Các sản phẩm cùng hãng {$thuongHieu} có mức cọc khác nhau. Cần thống nhất giá cọc trước khi bán."
                        );
                    }
                    $nhomVo[$khoa]['so_binh'] += $soLuong;
                }
            }

            $giamGia = $this->soTien(
                $duLieu['so_tien_giam'] ?? 0,
                'so_tien_giam'
            );

            if ($giamGia > 0) {
                if ($khachHang->vaitro?->ma_vai_tro !== 'khach_si') {
                    $this->baoLoi(
                        'so_tien_giam',
                        'Chỉ áp dụng giảm giá cho đơn khách sỉ.'
                    );
                }

                if ($giamGia > $tongTienHang) {
                    $this->baoLoi(
                        'so_tien_giam',
                        'Số tiền giảm không được vượt quá tổng tiền hàng.'
                    );
                }
            }

            $tongTienCoc = $this->tinhTienCoc(
                $nhomVo,
                $duLieu['vo_khach_tra'] ?? []
            );

            $tienHangSauGiam = max(0, $tongTienHang - $giamGia);
            $tongPhaiThu = $tienHangSauGiam + $tongTienCoc;

            $daThanhToan = $this->soTien(
                $duLieu['tien_khach_thanh_toan'] ?? 0,
                'tien_khach_thanh_toan'
            );

            if ($daThanhToan > $tongPhaiThu) {
                $this->baoLoi(
                    'tien_khach_thanh_toan',
                    'Số tiền thanh toán vượt tổng phải thu.'
                );
            }

            $phuongThuc = $duLieu[
                'phuong_thuc_thanh_toan'
            ] ?? '';

            /*
- Chỉ xác nhận tiền mặt.
- Chuyển khoản cần tích hợp xác minh thực nhận.
             */
            if ($phuongThuc !== 'cod') {
                $this->baoLoi(
                    'phuong_thuc_thanh_toan',
                    'POS hiện chỉ hỗ trợ tiền mặt đã nhận.'
                );
            }

            // Tinh so tien thuc te con no.
            $soTienConNo = $tongPhaiThu - $daThanhToan;

            $coCongNo = $soTienConNo > 0;

            // Su dung quy tac duyet tap trung.
            $tuDuyetCongNo = $coCongNo
                && app(QuyTacDuyetService::class)
                    ->congNoTuDuyet($soTienConNo);

            $canDuyetCongNo = $coCongNo
                && !$tuDuyetCongNo;

            // Kiem soat dieu chinh gia tri lon.
            $coDieuChinhGiaLonHon500k = $giamGia > 0
                && (
                    $tongTienHang > 500000
                    || $tongPhaiThu > 500000
                );

            if (
                $coDieuChinhGiaLonHon500k
                && $nhanVien->vaitro?->ma_vai_tro !== 'admin'
            ) {
                $this->baoLoi(
                    'so_tien_giam',
                    'Đơn hàng có điều chỉnh giá trị lớn cần được quản trị viên trực tiếp xử lý tại POS.'
                );
            }

            // Chi tao don cho xac nhan khi cong no can duyet.
            $canChoXacNhan = $canDuyetCongNo;

            $hanCongNo = null;

            if ($coCongNo) {
                if (
                    $khachHang->vaitro?->ma_vai_tro
                    !== 'khach_si'
                ) {
                    $this->baoLoi(
                        'tien_khach_thanh_toan',
                        'Chỉ khách sỉ được đề nghị ghi nợ.'
                    );
                }

                $hanCongNo = (int) (
                    $duLieu['han_cong_no'] ?? 0
                );

                if (
                    !in_array(
                        $hanCongNo,
                        [7, 14, 30],
                        true
                    )
                ) {
                    $this->baoLoi(
                        'han_cong_no',
                        'Thời hạn công nợ phải là 7, 14 hoặc 30 ngày.'
                    );
                }

                if ($daThanhToan < $tongTienCoc) {
                    $this->baoLoi(
                        'tien_khach_thanh_toan',
                        'Khách phải trả đủ tiền cọc vỏ.'
                    );
                }
            }

            /*
- Chưa hỗ trợ khách vãng lai không có tài khoản.
- Khách được chọn phải có bản ghi users hợp lệ.
             */
            // Mã đơn gắn với một lần bấm Hoàn thành;
            // UNIQUE(ma_don_hang) là lớp bảo vệ thứ hai.
            $maDon = $maDonTheoYeuCau;

            $donHang = DonHang::create([
                'ma_don_hang' => $maDon,
                'khach_hang_id' => $khachHang->id,
                'ten_nguoi_nhan' => $khachHang->name,
                'so_dien_thoai_nhan' =>
                    $khachHang->so_dien_thoai
                    ?: 'Chưa cung cấp',
                'dia_chi_giao' => 'Mua trực tiếp tại quầy',
                'ngay_dat' => now(),

                'trang_thai' => $canChoXacNhan
                    ? 'cho_xac_nhan'
                    : 'da_giao',

                'phuong_thuc_thanh_toan' => $phuongThuc,
                'trang_thai_thanh_toan' => $coCongNo
                    ? 'chua_thanh_toan'
                    : 'da_thanh_toan',

                'tong_tien_hang' => $tongTienHang,
                'phi_giao_hang' => 0,
                'so_tien_giam' => $giamGia,
                'tien_coc_vo_du_kien' => $tongTienCoc,
                'vo_doi_du_kien' => array_values($nhomVo),
                'tong_tien' => $tongPhaiThu,
                'ghi_chu' => $duLieu['ghi_chu'] ?? null,

                'nhan_vien_xac_nhan_id' =>
                    $canChoXacNhan ? null : $nhanVienId,

                'ngay_xac_nhan' =>
                    $canChoXacNhan ? null : now(),

                'ngay_giao_thanh_cong' =>
                    $canChoXacNhan ? null : now(),
            ]);

            foreach ($chiTiet as $dong) {
                ChiTietDonHang::create([
                    'don_hang_id' => $donHang->id,
                    'san_pham_id' => $dong['san_pham_id'],
                    'ten_san_pham' => $dong['ten_san_pham'],
                    'don_vi_tinh' => $dong['don_vi_tinh'],
                    'so_luong' => $dong['so_luong'],
                    'don_gia' => $dong['don_gia'],
                    'thanh_tien' => $dong['thanh_tien'],
                    'la_qua_tang' => false,
                ]);
            }

            $congNoId = null;

            // Tao cong no cho ca don tu duyet va don cho duyet.

            if ($coCongNo) {

                $congNoId = DB::table('congno')->insertGetId([

                    'don_hang_id' => $donHang->id,

                    'khach_hang_id' => $khachHang->id,

                    // Luu tong don, so no duoc tinh tu giao dich.
                    'tong_phai_thu' => $tongPhaiThu,

                    'han_thanh_toan' =>
                        now()->addDays($hanCongNo),

                    'trang_thai' => $tuDuyetCongNo
                        ? 'dang_no'
                        : 'cho_duyet',

                    // Null nghia la he thong tu duyet.
                    'nguoi_duyet_id' => null,

                    'ngay_duyet' => $tuDuyetCongNo
                        ? now()
                        : null,

                    'ghi_chu' => $tuDuyetCongNo
                        ? 'Hệ thống tự duyệt công nợ dưới 500.000đ'
                        : 'Đề nghị công nợ POS chờ quản trị viên duyệt',

                    'created_at' => now(),

                    'updated_at' => now(),
                ]);
            }

            if ($daThanhToan > 0) {
                $this->ghiThanhToan(
                    $donHang->id,
                    $daThanhToan,
                    $nhanVienId,
                    'thanh_toan',
                    'Thu tiền mặt tại POS'
                );
            }

            // Don thanh toan du hoac cong no tu duyet
// duoc ban giao truc tiep tai quay.

            if (!$canChoXacNhan) {

                $this->xuatKho(
                    $donHang,
                    $nhanVienId,
                    false
                );

                $this->xuLyVoBinh(
                    $donHang,
                    $nhanVienId
                );
            }

            // Chi gui email sau khi transaction thanh cong.

            if ($tuDuyetCongNo && $congNoId !== null) {

                DB::afterCommit(function () use ($congNoId) {

                    app(ThongBaoCongNoService::class)
                        ->guiKhiPhatSinh((int) $congNoId);

                });
            }

            return $donHang->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DUYỆT CÔNG NỢ
    |--------------------------------------------------------------------------
    */
    public function duyetCongNo(
        int $donHangId,
        int $nguoiDuyetId
    ): DonHang {
        return DB::transaction(function () use ($donHangId, $nguoiDuyetId) {
            $this->kiemTraQuyenQuanLy($nguoiDuyetId);

            $donHang = DonHang::whereKey($donHangId)
                ->lockForUpdate()
                ->firstOrFail();

            $congNo = DB::table('congno')
                ->where('don_hang_id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (
                !$congNo ||
                $congNo->trang_thai !== 'cho_duyet' ||
                !in_array($donHang->trang_thai, ['cho_xac_nhan', 'da_giao'], true)
            ) {
                $this->baoLoi(
                    'cong_no',
                    'Đơn hàng không còn chờ duyệt.'
                );
            }

            // Cong no COD da giao: chi duyet khoan no, khong giu hang hay doi trang thai don.
            if ($donHang->trang_thai === 'da_giao' && $congNo->trang_thai === 'cho_duyet') {
                DB::table('congno')->where('id', $congNo->id)->update([
                    'trang_thai' => 'dang_no',
                    'nguoi_duyet_id' => $nguoiDuyetId,
                    'ngay_duyet' => now(),
                    'ghi_chu' => 'Admin da duyet cong no COD sau giao hang',
                    'updated_at' => now(),
                ]);
                $congNoId = (int) $congNo->id;
                DB::afterCommit(function () use ($congNoId) {
                    app(ThongBaoCongNoService::class)->guiKhiPhatSinh($congNoId);
                });
                return $donHang->refresh();
            }

            $chiTiet = $this->layChiTiet($donHang);

            $ids = $chiTiet
                ->pluck('san_pham_id')
                ->unique()
                ->sort()
                ->values()
                ->all();

            $tonKho = DB::table('tonkho')
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('san_pham_id');

            foreach ($chiTiet as $dong) {
                $ton = $tonKho->get($dong->san_pham_id);

                if (
                    !$ton ||
                    (int) $ton->so_luong_ton
                    - (int) $ton->so_luong_giu
                    < (int) $dong->so_luong
                ) {
                    $this->baoLoi(
                        'ton_kho',
                        "Không đủ hàng: {$dong->ten_san_pham}."
                    );
                }
            }

            // Giữ hàng sau khi đã kiểm tra tồn kho.
            foreach ($chiTiet as $dong) {
                DB::table('tonkho')
                    ->where('san_pham_id', $dong->san_pham_id)
                    ->increment(
                        'so_luong_giu',
                        (int) $dong->so_luong,
                        ['updated_at' => now()]
                    );
            }

            DB::table('congno')
                ->where('id', $congNo->id)
                ->update([
                    'trang_thai' => 'dang_no',
                    'nguoi_duyet_id' => $nguoiDuyetId,
                    'ngay_duyet' => now(),
                    'ghi_chu' =>
                        'Đã duyệt công nợ, chờ bàn giao',
                    'updated_at' => now(),
                ]);

            $donHang->update([
                'trang_thai' => 'da_xac_nhan',
                'nhan_vien_xac_nhan_id' => $nguoiDuyetId,
                'ngay_xac_nhan' => now(),
            ]);
            $congNoId = (int) $congNo->id;

            DB::afterCommit(function () use ($congNoId) {
                app(\App\Services\ThongBaoCongNoService::class)
                    ->guiKhiPhatSinh($congNoId);
            });
            return $donHang->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. TỪ CHỐI CÔNG NỢ
    |--------------------------------------------------------------------------
    |
    | Không tự đánh dấu đã hoàn tiền.
    | Nếu đã thu trước, phải có giao dịch hoàn tiền
    | thực tế được xác nhận trước khi từ chối.
    */
    public function tuChoiCongNo(
        int $donHangId,
        int $nguoiDuyetId,
        ?string $lyDo = null
    ): DonHang {
        return DB::transaction(function () use ($donHangId, $nguoiDuyetId, $lyDo) {
            $this->kiemTraQuyenQuanLy($nguoiDuyetId);

            $donHang = DonHang::whereKey($donHangId)
                ->lockForUpdate()
                ->firstOrFail();

            $congNo = DB::table('congno')
                ->where('don_hang_id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (
                !$congNo ||
                $congNo->trang_thai !== 'cho_duyet' ||
                $donHang->trang_thai !== 'cho_xac_nhan'
            ) {
                $this->baoLoi(
                    'cong_no',
                    'Đơn hàng không còn chờ duyệt.'
                );
            }

            $soDuDaNhan = $this->tinhTienThucNhan(
                $donHangId
            );

            if ($soDuDaNhan > 0) {
                $this->baoLoi(
                    'hoan_tien',
                    'Đơn đã nhận tiền trước. Phải hoàn tiền '
                    . 'và xác nhận giao dịch hoàn tiền trước khi từ chối.'
                );
            }

            DB::table('congno')
                ->where('id', $congNo->id)
                ->update([
                    'trang_thai' => 'tu_choi',
                    'nguoi_duyet_id' => $nguoiDuyetId,
                    'ngay_duyet' => now(),
                    'ghi_chu' =>
                        $lyDo ?: 'Quản lý từ chối công nợ',
                    'updated_at' => now(),
                ]);

            $donHang->update([
                'trang_thai' => 'da_huy',
                'ghi_chu' => trim(
                    ($donHang->ghi_chu ?? '')
                    . "\nTừ chối công nợ: "
                    . ($lyDo ?: 'Không được phê duyệt')
                ),
            ]);

            return $donHang->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 4. BÀN GIAO HÀNG SAU DUYỆT
    |--------------------------------------------------------------------------
    */
    public function banGiaoHang(
        int $donHangId,
        int $nhanVienId
    ): DonHang {
        return DB::transaction(function () use ($donHangId, $nhanVienId) {
            $nhanVien = User::with('vaitro')->find($nhanVienId);
            if (
                !$nhanVien ||
                !in_array(
                    $nhanVien->vaitro?->ma_vai_tro,
                    ['admin', 'nhan_vien'],
                    true
                )
            ) {
                $this->baoLoi('quyen', 'Không có quyền bàn giao đơn POS.');
            }

            $donHang = DonHang::whereKey($donHangId)
                ->lockForUpdate()
                ->firstOrFail();

            $congNo = DB::table('congno')
                ->where('don_hang_id', $donHangId)
                ->lockForUpdate()
                ->first();

            if (
                !str_starts_with(
                    (string) $donHang->ma_don_hang,
                    'POS-'
                )
                || !$congNo
                || !in_array(
                    $congNo->trang_thai,
                    ['dang_no', 'da_thanh_toan'],
                    true
                )
                || $donHang->trang_thai !== 'da_xac_nhan'
            ) {
                $this->baoLoi(
                    'don_hang',
                    'Đơn chưa được duyệt hoặc đã bàn giao.'
                );
            }

            // Xuất hàng đã giữ.
            $this->xuatKho(
                $donHang,
                $nhanVienId,
                true
            );

            // Giao vỏ và ghi nhận cọc thực tế.
            $this->xuLyVoBinh(
                $donHang,
                $nhanVienId
            );

            $donHang->update([
                'trang_thai' => 'da_giao',
                'ngay_giao_thanh_cong' => now(),
            ]);

            return $donHang->refresh();
        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | 5. TÍNH TIỀN CỌC THEO THƯƠNG HIỆU
    |--------------------------------------------------------------------------
    */
    private function tinhTienCoc(
        array &$nhomVo,
        array $voKhachTra
    ): int {
        $voTra = [];

        foreach ($voKhachTra as $tenHang => $soLuong) {
            $khoa = mb_strtolower(
                trim((string) $tenHang),
                'UTF-8'
            );

            if (
                $khoa === '' ||
                filter_var(
                    $soLuong,
                    FILTER_VALIDATE_INT
                ) === false ||
                (int) $soLuong < 0 ||
                array_key_exists($khoa, $voTra)
            ) {
                $this->baoLoi(
                    'vo_khach_tra',
                    'Thông tin vỏ trả không hợp lệ.'
                );
            }

            $voTra[$khoa] = (int) $soLuong;
        }

        foreach ($voTra as $khoa => $soLuong) {
            if ($soLuong > 0 && !isset($nhomVo[$khoa])) {
                $this->baoLoi(
                    'vo_khach_tra',
                    'Không được đổi vỏ khác thương hiệu.'
                );
            }
        }

        $tongCoc = 0;

        foreach ($nhomVo as $khoa => &$nhom) {
            $soTra = $voTra[$khoa] ?? 0;

            if ($soTra > $nhom['so_binh']) {
                $this->baoLoi(
                    'vo_khach_tra',
                    "Số vỏ trả vượt số bình bán: {$nhom['thuong_hieu']}."
                );
            }

            $nhom['so_vo_tra'] = $soTra;
            $nhom['so_vo_thieu'] =
                $nhom['so_binh'] - $soTra;

            $nhom['tien_coc'] =
                $nhom['so_vo_thieu']
                * $nhom['muc_coc_moi_vo'];

            $tongCoc += $nhom['tien_coc'];
        }

        unset($nhom);

        return $tongCoc;
    }

    /*
    |--------------------------------------------------------------------------
    | 6. XUẤT KHO
    |--------------------------------------------------------------------------
    */
    private function xuatKho(
        DonHang $donHang,
        int $nhanVienId,
        bool $hangDaGiu
    ): void {
        $chiTiet = $this->layChiTiet($donHang);

        $ids = $chiTiet
            ->pluck('san_pham_id')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $tonKho = DB::table('tonkho')
            ->whereIn('san_pham_id', $ids)
            ->orderBy('san_pham_id')
            ->lockForUpdate()
            ->get()
            ->keyBy('san_pham_id');

        // Kiểm tra toàn bộ trước khi trừ.
        foreach ($chiTiet as $dong) {
            $ton = $tonKho->get($dong->san_pham_id);
            $soLuong = (int) $dong->so_luong;

            if (!$ton) {
                $this->baoLoi(
                    'ton_kho',
                    'Không tìm thấy dòng tồn kho.'
                );
            }

            $hopLe = $hangDaGiu
                ? (
                    (int) $ton->so_luong_giu >= $soLuong &&
                    (int) $ton->so_luong_ton >= $soLuong
                )
                : (
                    (int) $ton->so_luong_ton
                    - (int) $ton->so_luong_giu
                    >= $soLuong
                );

            if (!$hopLe) {
                $this->baoLoi(
                    'ton_kho',
                    "Không đủ tồn kho: {$dong->ten_san_pham}."
                );
            }
        }

        foreach ($chiTiet as $dong) {
            $ton = $tonKho->get($dong->san_pham_id);
            $soLuong = (int) $dong->so_luong;

            $tonTruoc = (int) $ton->so_luong_ton;
            $tonSau = $tonTruoc - $soLuong;

            $capNhat = [
                'so_luong_ton' => $tonSau,
                'updated_at' => now(),
            ];

            if ($hangDaGiu) {
                $capNhat['so_luong_giu'] =
                    (int) $ton->so_luong_giu - $soLuong;
            }

            DB::table('tonkho')
                ->where('san_pham_id', $dong->san_pham_id)
                ->update($capNhat);

            DB::table('lichsukho')->insert([
                'san_pham_id' => $dong->san_pham_id,
                'nguoi_thuc_hien_id' => $nhanVienId,
                'loai_bien_dong' => 'xuat_ban',
                'so_luong' => $soLuong,
                'ton_truoc' => $tonTruoc,
                'ton_sau' => $tonSau,
                'don_hang_id' => $donHang->id,
                'ma_tham_chieu' => $donHang->ma_don_hang,
                'ghi_chu' => 'Xuất kho bán hàng POS',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 7. GIAO DỊCH VỎ BÌNH VÀ TIỀN CỌC
    |--------------------------------------------------------------------------
    */
    private function xuLyVoBinh(
        DonHang $donHang,
        int $nhanVienId
    ): void {
        $nhomVo = $donHang->vo_doi_du_kien;

        if (is_string($nhomVo)) {
            $nhomVo = json_decode(
                $nhomVo,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        }

        if ($nhomVo === null) {
            $nhomVo = [];
        }

        if (!is_array($nhomVo)) {
            $this->baoLoi(
                'vo_doi_du_kien',
                'Dữ liệu vỏ bình không hợp lệ.'
            );
        }

        if (
            DB::table('giaodichvobinh')
                ->where('don_hang_id', $donHang->id)
                ->exists()
        ) {
            $this->baoLoi(
                'vo_binh',
                'Đơn đã có giao dịch vỏ bình.'
            );
        }

        foreach ($nhomVo as $nhom) {
            $this->ghiNhanVoBinh(
                $donHang->khach_hang_id,
                $donHang->id,
                $nhanVienId,
                $nhom
            );
        }
    }

    private function ghiNhanVoBinh(
        int $khachHangId,
        int $donHangId,
        int $nhanVienId,
        array $nhom
    ): void {
        $thuongHieu = trim(
            (string) ($nhom['thuong_hieu'] ?? '')
        );

        $soBinh = (int) ($nhom['so_binh'] ?? -1);
        $soTra = (int) ($nhom['so_vo_tra'] ?? -1);
        $soThieu = (int) ($nhom['so_vo_thieu'] ?? -1);
        $tienCoc = (int) ($nhom['tien_coc'] ?? -1);

        if (
            $thuongHieu === '' ||
            $soBinh <= 0 ||
            $soTra < 0 ||
            $soThieu < 0 ||
            $soTra + $soThieu !== $soBinh ||
            $tienCoc !== $soThieu * (int) ($nhom['muc_coc_moi_vo'] ?? -1)
        ) {
            $this->baoLoi(
                'vo_binh',
                'Dữ liệu giao dịch vỏ không hợp lệ.'
            );
        }

        $sanPhams = DB::table('sanpham')
            ->where('co_vo_binh', 1)
            ->whereRaw(
                'LOWER(TRIM(thuong_hieu)) = ?',
                [mb_strtolower($thuongHieu, 'UTF-8')]
            )
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($sanPhams->isEmpty()) {
            $this->baoLoi(
                'vo_binh',
                "Không tìm thấy thương hiệu {$thuongHieu}."
            );
        }

        $ids = $sanPhams->pluck('id')->all();
        $daiDienId = (int) $sanPhams->first()->id;

        $cacSoDu = DB::table('soduvobinh')
            ->where('khach_hang_id', $khachHangId)
            ->whereIn('san_pham_id', $ids)
            ->orderBy('san_pham_id')
            ->lockForUpdate()
            ->get();

        /*
- Không tự gộp dữ liệu lịch sử nằm ở
- nhiều sản phẩm khác nhau cùng thương hiệu.
         */
        foreach ($cacSoDu as $dong) {
            if (
                (int) $dong->san_pham_id !== $daiDienId &&
                (
                    (int) $dong->so_vo_dang_giu !== 0 ||
                    (float) $dong->so_du_tien_coc != 0
                )
            ) {
                $this->baoLoi(
                    'vo_binh',
                    "Cần đối chiếu số dư vỏ {$thuongHieu}."
                );
            }
        }

        $soDu = $cacSoDu->firstWhere(
            'san_pham_id',
            $daiDienId
        );

        $soVoMoi = (int) (
            $soDu->so_vo_dang_giu ?? 0
        ) + $soThieu;

        $tienCocMoi = (int) (
            $soDu->so_du_tien_coc ?? 0
        ) + $tienCoc;

        if ($soDu) {
            DB::table('soduvobinh')
                ->where('id', $soDu->id)
                ->update([
                    'so_vo_dang_giu' => $soVoMoi,
                    'so_du_tien_coc' => $tienCocMoi,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('soduvobinh')->insert([
                'khach_hang_id' => $khachHangId,
                'san_pham_id' => $daiDienId,
                'so_vo_dang_giu' => $soVoMoi,
                'so_du_tien_coc' => $tienCocMoi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $giaoVoId = DB::table('giaodichvobinh')
            ->insertGetId([
                'khach_hang_id' => $khachHangId,
                'san_pham_id' => $daiDienId,
                'don_hang_id' => $donHangId,
                'loai_giao_dich' => 'giao_vo',
                'so_luong' => $soBinh,
                'trang_thai' => 'da_xac_nhan',
                'nguoi_xac_nhan_id' => $nhanVienId,
                'ngay_xac_nhan' => now(),
                'ghi_chu' =>
                    "POS giao vỏ {$thuongHieu}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);


        if ($soTra > 0) {
            // Ghi giao dịch thu hồi vỏ và lấy ID để
            // liên kết với lịch sử tồn kho vỏ rỗng.
            $giaoDichThuHoiId = DB::table('giaodichvobinh')
                ->insertGetId([
                    'khach_hang_id' => $khachHangId,
                    'san_pham_id' => $daiDienId,
                    'don_hang_id' => $donHangId,
                    'loai_giao_dich' => 'thu_hoi_vo',
                    'so_luong' => $soTra,
                    'trang_thai' => 'da_xac_nhan',
                    'nguoi_xac_nhan_id' => $nhanVienId,
                    'ngay_xac_nhan' => now(),
                    'ghi_chu' =>
                        "POS thu hồi vỏ {$thuongHieu}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            // Mỗi giao dịch thu hồi chỉ được cộng tồn một lần.
            $maNguon = 'POS-THU-HOI-VO-' . $giaoDichThuHoiId;

            app(TonKhoVoBinhService::class)->bienDong(
                $thuongHieu,
                'thu_hoi_khach',
                $soTra,
                $maNguon,
                $nhanVienId,
                "Thu hồi {$soTra} vỏ {$thuongHieu} "
                . "từ đơn POS #{$donHangId}; "
                . "giao dịch vỏ #{$giaoDichThuHoiId}"
            );
        }


        if ($tienCoc > 0) {
            DB::table('giaodichtiencoc')->insert([
                'khach_hang_id' => $khachHangId,
                'san_pham_id' => $daiDienId,
                'giao_dich_vo_binh_id' => $giaoVoId,
                'loai_giao_dich' => 'thu_coc',
                'so_tien' => $tienCoc,
                'trang_thai' => 'da_xac_nhan',
                'nguoi_xac_nhan_id' => $nhanVienId,
                'ngay_xac_nhan' => now(),
                'ghi_chu' =>
                    "Thu cọc vỏ {$thuongHieu}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 8. THANH TOÁN VÀ SỐ TIỀN THỰC NHẬN
    |--------------------------------------------------------------------------
    */
    private function ghiThanhToan(
        int $donHangId,
        int $soTien,
        int $nhanVienId,
        string $loaiGiaoDich,
        string $ghiChu
    ): void {
        if ($soTien <= 0) {
            $this->baoLoi(
                'so_tien',
                'Số tiền giao dịch phải lớn hơn 0.'
            );
        }

        DB::table('thanhtoan')->insert([
            'ma_giao_dich' =>
                'TT-' . strtoupper((string) Str::uuid()),
            'don_hang_id' => $donHangId,
            'loai_giao_dich' => $loaiGiaoDich,
            'phuong_thuc' => 'cod',
            'so_tien' => $soTien,
            'trang_thai' => 'thanh_cong',
            'nguoi_xac_nhan_id' => $nhanVienId,
            'ngay_thanh_toan' => now(),
            'ghi_chu' => $ghiChu,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function tinhTienThucNhan(
        int $donHangId
    ): int {
        $giaoDich = DB::table('thanhtoan')
            ->where('don_hang_id', $donHangId)
            ->where('trang_thai', 'thanh_cong')
            ->lockForUpdate()
            ->get();

        $tongThu = 0;
        $tongHoan = 0;

        foreach ($giaoDich as $dong) {
            $soTien = (int) round($dong->so_tien);

            if ($dong->loai_giao_dich === 'thanh_toan') {
                $tongThu += $soTien;
            }

            if ($dong->loai_giao_dich === 'hoan_tien') {
                $tongHoan += $soTien;
            }
        }

        return $tongThu - $tongHoan;
    }

    /*
    |--------------------------------------------------------------------------
    | 9. HÀM DÙNG CHUNG
    |--------------------------------------------------------------------------
    */
    private function layChiTiet(
        DonHang $donHang
    ) {
        $chiTiet = DB::table('chitietdonhang')
            ->where('don_hang_id', $donHang->id)
            ->orderBy('san_pham_id')
            ->get();

        if ($chiTiet->isEmpty()) {
            $this->baoLoi(
                'don_hang',
                'Đơn hàng không có sản phẩm.'
            );
        }

        return $chiTiet;
    }

    private function kiemTraQuyenQuanLy(
        int $nguoiDungId
    ): void {
        $nguoiDung = User::with('vaitro')
            ->find($nguoiDungId);

        if (
            !$nguoiDung ||
            $nguoiDung->vaitro?->ma_vai_tro !== 'admin'
        ) {
            $this->baoLoi(
                'quyen',
                'Chỉ quản trị viên được duyệt công nợ.'
            );
        }
    }

    private function soTien(
        mixed $giaTri,
        string $truong
    ): int {
        if (
            !is_numeric($giaTri) ||
            !is_finite((float) $giaTri) ||
            (float) $giaTri < 0 ||
            (float) $giaTri > PHP_INT_MAX ||
            floor((float) $giaTri) != (float) $giaTri
        ) {
            $this->baoLoi(
                $truong,
                'Số tiền phải là số nguyên không âm.'
            );
        }

        return (int) $giaTri;
    }

    private function baoLoi(
        string $truong,
        string $thongBao
    ): never {
        throw ValidationException::withMessages([
            $truong => $thongBao,
        ]);
    }
}