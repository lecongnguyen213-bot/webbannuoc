<?php

namespace App\Http\Controllers;

use App\Models\KhuVucGiaoHang;
use App\Services\TinhKhuyenMaiService;
use App\Services\KiemTraCongNoService;
use App\Services\KiemTraDonHangService;
use App\Services\QuyTacDuyetService;
use App\Services\VietQrService;
use App\Http\Controllers\QuanLy\DonHangController as QuanLyDonHangController;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DatHangController extends Controller
{
    /**
     * Xu ly tao don hang online.
     */
    public function store(
        Request $request,
        TinhKhuyenMaiService $khuyenMaiService,
        GioHangController $gioHangController,
        KiemTraDonHangService $kiemTraDonHang,
        KiemTraCongNoService $congNoService,
        QuyTacDuyetService $quyTacDuyet
    ): RedirectResponse {

        if (!$request->user()) {
            return redirect()->route('dang-nhap');
        }

        if (!$request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        // Kiem tra ma yeu cau dat hang.
        $request->validate([
            'ma_yeu_cau' => [
                'required',
                'string',
                'regex:/^MDH[0-9]{6}[A-Z0-9]{10}$/',
            ],
        ]);

        $khachHangId = (int) $request->user()->id;

        $maYeuCau = $request->input('ma_yeu_cau');

        // Neu ma nay da tao don thi tra ve don cu.
        $donDaTao = DB::table('donhang')
            ->where('ma_don_hang', $maYeuCau)
            ->where('khach_hang_id', $khachHangId)
            ->first(['id']);

        if ($donDaTao) {
            $this->xoaGioHangDaDat(
                $request,
                $maYeuCau
            );

            return redirect()->route(
                'thanh-toan.thanh-cong',
                ['donHangId' => $donDaTao->id]
            );
        }

        // Kiem tra phien thanh toan.
        $phien = $request->session()->get(
            'phien_dat_hang',
            []
        );

        if (
            ($phien['ma'] ?? null) !== $maYeuCau
            || ($phien['khach_hang_id'] ?? null)
                !== $khachHangId
        ) {
            return redirect()
                ->route('thanh-toan.index')
                ->withErrors([
                    'gio_hang' =>
                        'Phiên đặt hàng đã thay đổi. Vui lòng kiểm tra lại thông tin thanh toán.',
                ]);
        }

        // Kiem tra thong tin nhan hang.
        $data = $request->validate([
            'ten_nguoi_nhan' => [
                'required',
                'string',
                'max:150',
            ],

            'so_dien_thoai_nhan' => [
                'required',
                'regex:/^0[0-9]{9}$/',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'khu_vuc_giao_hang_id' => [
                'required',
                'integer',
                'exists:khu_vuc_giao_hang,id',
            ],

            'dia_chi_giao' => [
                'required',
                'string',
                'max:500',
            ],

            'ghi_chu' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'phuong_thuc_thanh_toan' => [
                'required',
                'in:cod,chuyen_khoan',
            ],
        ], [
            'ten_nguoi_nhan.required' =>
                'Vui lòng nhập tên người nhận.',

            'so_dien_thoai_nhan.required' =>
                'Vui lòng nhập số điện thoại.',

            'so_dien_thoai_nhan.regex' =>
                'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.',

            'email.required' =>
                'Vui lòng nhập email nhận thông tin đơn hàng.',

            'email.email' =>
                'Email không đúng định dạng.',

            'khu_vuc_giao_hang_id.required' =>
                'Vui lòng chọn khu vực giao hàng.',

            'dia_chi_giao.required' =>
                'Vui lòng nhập địa chỉ giao hàng.',
        ]);

        $gioHang = $request->session()->get(
            'gio_hang',
            []
        );

        $voDoi = $request->session()->get(
            'gio_hang_vo_doi',
            []
        );

        if (empty($gioHang)) {
            return redirect()
                ->route('gio-hang.index')
                ->with('loi', 'Giỏ hàng đang trống.');
        }

        try {
            $idDonHang = DB::transaction(function () use (
                $data,
                $gioHang,
                $voDoi,
                $phien,
                $maYeuCau,
                $khachHangId,
                $khuyenMaiService,
                $gioHangController,
                $kiemTraDonHang,
                $congNoService,
                $quyTacDuyet
            ) {

                // Khoa khach hang de tranh tao don trung.
                $khachHang = DB::table('users')
                    ->where('id', $khachHangId)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$khachHang, 401);

                // Kiem tra lai sau khi da khoa.
                $donDaTao = DB::table('donhang')
                    ->where('ma_don_hang', $maYeuCau)
                    ->where('khach_hang_id', $khachHangId)
                    ->first(['id']);

                if ($donDaTao) {
                    return (int) $donDaTao->id;
                }

                // Kiem tra email trong transaction.
                if (!$khachHang->email_verified_at) {
                    throw ValidationException::withMessages([
                        'email' =>
                            'Vui lòng xác thực email trước khi đặt hàng.',
                    ]);
                }

                // Kiem tra cong no tai thoi diem dat hang.
                $tongNoCu = $congNoService
                    ->tinhTongCongNo($khachHangId);

                if (
                    $tongNoCu > 0
                    && $data['phuong_thuc_thanh_toan']
                        !== 'chuyen_khoan'
                ) {
                    throw ValidationException::withMessages([
                        'phuong_thuc_thanh_toan' =>
                            'Bạn còn công nợ '
                            . number_format(
                                $tongNoCu,
                                0,
                                ',',
                                '.'
                            )
                            . 'đ. Vui lòng chọn thanh toán SePay.',
                    ]);
                }

                // Kiem tra khu vuc giao hang.
                $khuVuc = KhuVucGiaoHang::query()
                    ->whereKey(
                        $data['khu_vuc_giao_hang_id']
                    )
                    ->where('trang_thai', true)
                    ->lockForUpdate()
                    ->first();

                if (!$khuVuc) {
                    throw ValidationException::withMessages([
                        'khu_vuc_giao_hang_id' =>
                            'Khu vực này hiện không hỗ trợ giao hàng.',
                    ]);
                }

                // Kiem tra phi giao hang da thay doi hay chua.
                $phiCu = $phien['phi_giao_hang'][
                    (int) $khuVuc->id
                ] ?? null;

                $phiMoi = $kiemTraDonHang->chuanHoaTien(
                    $khuVuc->phi_giao_hang
                );

                if ($phiCu === null || $phiCu !== $phiMoi) {
                    $kiemTraDonHang->baoLoi(
                        'Phí giao hàng đã thay đổi. Vui lòng kiểm tra lại tổng tiền.'
                    );
                }

                // Xac dinh san pham va qua tang can khoa kho.
                $ids = array_map(
                    'intval',
                    array_keys($gioHang)
                );

                $khuyenMaiHienTai =
                    $khuyenMaiService
                        ->layKhuyenMaiHienTai();

                if ($khuyenMaiHienTai?->san_pham_tang_id) {
                    $ids[] = (int)
                        $khuyenMaiHienTai->san_pham_tang_id;
                }

                $ids = array_values(
                    array_unique($ids)
                );

                sort($ids, SORT_NUMERIC);

                // Khoa ton kho trong transaction.
                $tonKho = DB::table('tonkho')
                    ->whereIn('san_pham_id', $ids)
                    ->orderBy('san_pham_id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('san_pham_id');

                // Tinh lai gio hang tai thoi diem dat.
                $ketQua = $khuyenMaiService
                    ->tinhKhuyenMaiGioHang($gioHang);

                $kiemTraDonHang->kiemTraGioHang(
                    $gioHang,
                    $ketQua
                );

                $qua = $ketQua['san_pham_tang'] ?? null;

                $soQua = (int) (
                    $ketQua['so_luong_qua_tang'] ?? 0
                );

                // Tinh lai vo binh va tien coc.
                $vo = $gioHangController->thongTinVoBinh(
                    $ketQua['danh_sach'],
                    $voDoi,
                    $qua,
                    $soQua
                );

                // So sanh gia, khuyen mai va cong no.
                $chuKyMoi = $kiemTraDonHang->taoChuKy(
                    $ketQua,
                    $vo,
                    $tongNoCu
                );

                if (
                    !hash_equals(
                        (string) $phien['chu_ky'],
                        $chuKyMoi
                    )
                ) {
                    $kiemTraDonHang->baoLoi(
                        'Giá bán, khuyến mãi, tiền cọc hoặc công nợ đã thay đổi. Vui lòng kiểm tra lại tổng tiền trước khi đặt hàng.'
                    );
                }

                // Tong hop san pham mua va qua tang.
                $soLuongTheoId = [];

                foreach ($ketQua['danh_sach'] as $item) {
                    $id = (int) $item['san_pham']->id;

                    $soLuongTheoId[$id] =
                        ($soLuongTheoId[$id] ?? 0)
                        + (int) $item['so_luong'];
                }

                if ($qua && $soQua > 0) {
                    $id = (int) $qua->id;

                    $soLuongTheoId[$id] =
                        ($soLuongTheoId[$id] ?? 0)
                        + $soQua;
                }

                ksort($soLuongTheoId);

                // Kiem tra so luong kha dung thuc te.
                foreach ($soLuongTheoId as $id => $soLuong) {
                    $dong = $tonKho->get($id);

                    if (!$dong) {
                        $kiemTraDonHang->baoLoi(
                            'Không tìm thấy tồn kho của sản phẩm.'
                        );
                    }

                    $soLuongKhaDung =
                        (int) $dong->so_luong_ton
                        - (int) $dong->so_luong_giu;

                    if (
                        $soLuong <= 0
                        || $soLuong > $soLuongKhaDung
                    ) {
                        $kiemTraDonHang->baoLoi(
                            'Sản phẩm hoặc quà tặng vừa hết hàng. Vui lòng kiểm tra lại giỏ hàng.'
                        );
                    }
                }

                // Tinh gia tri don moi.
                $tienNuoc = round(
                    (float) $ketQua['tong_tien_sau_giam'],
                    2
                );

                $tienCoc = round(
                    (float) $vo['tong_tien_coc'],
                    2
                );

                $phiGoc = (float)
                    $khuVuc->phi_giao_hang;

                $phi = !empty(
                    $ketQua['duoc_mien_phi_ship']
                ) ? 0 : $phiGoc;

                $tong = round(
                    $tienNuoc + $tienCoc + $phi,
                    2
                );

                if (
                    $tienNuoc < 0
                    || $tienCoc < 0
                    || $phi < 0
                    || $tong < 0
                ) {
                    $kiemTraDonHang->baoLoi(
                        'Giá trị đơn hàng không hợp lệ.'
                    );
                }

                // So tien can chuyen khoan gom cong no cu.
                $tongThanhToanSepay =
                    $tong + $tongNoCu;

                // SePay can co so tien thanh toan duong.
                if (
                    $data['phuong_thuc_thanh_toan']
                        === 'chuyen_khoan'
                    && (int) round($tongThanhToanSepay) <= 0
                ) {
                    throw ValidationException::withMessages([
                        'phuong_thuc_thanh_toan' =>
                            'Đơn không phát sinh tiền chuyển khoản. Vui lòng chọn COD.',
                    ]);
                }

                $now = now();

                // Tao don hang.
                $idDonHang = DB::table('donhang')
                    ->insertGetId([
                        'ma_don_hang' => $maYeuCau,

                        'khach_hang_id' => $khachHangId,

                        'ten_nguoi_nhan' =>
                            $data['ten_nguoi_nhan'],

                        'so_dien_thoai_nhan' =>
                            $data['so_dien_thoai_nhan'],

                        'email_khach_hang' =>
                            $data['email'],

                        'dia_chi_giao' =>
                            $data['dia_chi_giao'],

                        'khu_vuc_giao_hang_id' =>
                            $khuVuc->id,

                        'ten_khu_vuc_giao' =>
                            $khuVuc->ten_phuong_xa
                            . ', '
                            . $khuVuc->ten_tinh_thanh,

                        'ngay_dat' => $now,

                        'trang_thai' => 'cho_xac_nhan',

                        'phuong_thuc_thanh_toan' =>
                            $data['phuong_thuc_thanh_toan'],

                        'trang_thai_thanh_toan' =>
                            'chua_thanh_toan',

                        'tong_tien_hang' => $tienNuoc,

                        'so_tien_giam' =>
                            $ketQua['so_tien_giam'],

                        'tien_coc_vo_du_kien' => $tienCoc,

                        'vo_doi_du_kien' => json_encode(
                            $vo['nhom'],
                            JSON_UNESCAPED_UNICODE
                        ),

                        'phi_giao_hang' => $phi,

                        'tong_tien' => $tong,

                        'ghi_chu' => $data['ghi_chu']
                            ?? null,

                        'created_at' => $now,

                        'updated_at' => $now,
                    ]);

                // Luu chi tiet san pham.
                foreach ($ketQua['danh_sach'] as $item) {
                    $sp = $item['san_pham'];

                    DB::table('chitietdonhang')->insert([
                        'don_hang_id' => $idDonHang,

                        'san_pham_id' => $sp->id,

                        'ten_san_pham' =>
                            $sp->ten_san_pham,

                        'don_vi_tinh' =>
                            $sp->don_vi_tinh,

                        'so_luong' => $item['so_luong'],

                        'don_gia' => $item['don_gia'],

                        'thanh_tien' =>
                            $item['thanh_tien'],

                        'la_qua_tang' => false,

                        'created_at' => $now,

                        'updated_at' => $now,
                    ]);
                }

                // Luu chi tiet qua tang.
                if ($qua && $soQua > 0) {
                    DB::table('chitietdonhang')->insert([
                        'don_hang_id' => $idDonHang,

                        'san_pham_id' => $qua->id,

                        'ten_san_pham' =>
                            $qua->ten_san_pham,

                        'don_vi_tinh' =>
                            $qua->don_vi_tinh,

                        'so_luong' => $soQua,

                        'don_gia' => 0,

                        'thanh_tien' => 0,

                        'la_qua_tang' => true,

                        'created_at' => $now,

                        'updated_at' => $now,
                    ]);
                }

                // Luu thong tin khuyen mai da ap dung.
                $km = $ketQua['khuyen_mai'] ?? null;

                if (
                    $km
                    && ($ketQua['tong_so_luong_hop_le'] ?? 0)
                        > 0
                ) {
                    DB::table('khuyenmaidonhang')->insert([
                        'don_hang_id' => $idDonHang,

                        'khuyen_mai_id' => $km->id,

                        'ten_khuyen_mai' => $km->tieu_de,

                        'loai_khuyen_mai' =>
                            $km->loai_khuyen_mai,

                        'so_luong_mua' => $km->so_luong_mua,

                        'so_luong_tang' =>
                            $km->so_luong_tang,

                        'phan_tram_giam' =>
                            $km->phan_tram_giam,

                        'so_tien_giam' =>
                            $ketQua['so_tien_giam'],

                        'phi_giao_hang_giam' =>
                            $phiGoc - $phi,

                        'san_pham_tang_id' =>
                            $soQua > 0 ? $qua?->id : null,

                        'so_luong_qua_tang' => $soQua,

                        'created_at' => $now,

                        'updated_at' => $now,
                    ]);
                }

                // Tao giao dich thanh toan cho xu ly.
                DB::table('thanhtoan')->insert([
                    'ma_giao_dich' =>
                        'TT' . Str::upper(Str::random(20)),

                    'don_hang_id' => $idDonHang,

                    'loai_giao_dich' => 'thanh_toan',

                    'phuong_thuc' =>
                        $data['phuong_thuc_thanh_toan'],

                    'so_tien' =>
                        $data['phuong_thuc_thanh_toan']
                            === 'chuyen_khoan'
                        ? $tongThanhToanSepay
                        : $tong,

                    'trang_thai' => 'cho_xu_ly',

                    'created_at' => $now,

                    'updated_at' => $now,
                ]);

                // Giu kho cho don vua tao.
                foreach ($soLuongTheoId as $id => $soLuong) {
                    DB::table('tonkho')
                        ->where('san_pham_id', $id)
                        ->increment(
                            'so_luong_giu',
                            $soLuong,
                            ['updated_at' => $now]
                        );
                }

                // COD duoi 500000 duoc tu dong duyet.
                if (
                    $data['phuong_thuc_thanh_toan']
                        === 'cod'
                    && $quyTacDuyet->donHangTuDuyet($tong)
                ) {
                    DB::table('donhang')
                        ->where('id', $idDonHang)
                        ->where(
                            'trang_thai',
                            'cho_xac_nhan'
                        )
                        ->update([
                            'trang_thai' => 'da_xac_nhan',

                            'nhan_vien_xac_nhan_id' => null,

                            'ngay_xac_nhan' => $now,

                            'updated_at' => $now,
                        ]);
                }

                // Don chuyen khoan van cho SePay.
                return (int) $idDonHang;

            }, 3);

        } catch (ValidationException $exception) {
            return redirect()
                ->route('thanh-toan.index')
                ->withErrors($exception->errors())
                ->withInput();
        }

        // Chi xoa gio hang cua phien vua dat thanh cong.
        $this->xoaGioHangDaDat(
            $request,
            $maYeuCau
        );

        // Tu dong chuan bi doi voi COD da duyet.
        try {
            $canChuanBi = DB::table('donhang')
                ->where('id', $idDonHang)
                ->where('trang_thai', 'da_xac_nhan')
                ->where('phuong_thuc_thanh_toan', 'cod')
                ->exists();

            if ($canChuanBi) {
                $xuLy = QuanLyDonHangController
                    ::tuDongChuanBi($idDonHang);

                $trangThai = is_array($xuLy)
                    ? ($xuLy['trangthai'] ?? null)
                    : $xuLy;

                if ($trangThai !== 'thanh_cong') {
                    Log::warning(
                        'Don hang da tao nhung chua chuan bi thanh cong',
                        [
                            'don_hang_id' => $idDonHang,
                            'ket_qua' => $xuLy,
                        ]
                    );
                }
            }
        } catch (Throwable $exception) {
            // Don hang da luu thanh cong, khong tao lai don.
            report($exception);
        }

        return redirect()->route(
            'thanh-toan.thanh-cong',
            ['donHangId' => $idDonHang]
        );
    }

    /**
     * Chi xoa gio hang thuoc phien da dat thanh cong.
     */
    private function xoaGioHangDaDat(
        Request $request,
        string $maYeuCau
    ): void {
        $phien = $request->session()->get(
            'phien_dat_hang',
            []
        );

        if (($phien['ma'] ?? null) === $maYeuCau) {
            $request->session()->forget([
                'gio_hang',
                'gio_hang_vo_doi',
                'phien_dat_hang',
            ]);
        }
    }

    /**
     * Hien thi ket qua dat hang.
     */
    public function thanhCong(
        Request $request,
        int $donHangId,
        VietQrService $vietQr
    ): View {

        // Chi cho khach xem don cua minh.
        $don = DB::table('donhang')
            ->where('id', $donHangId)
            ->where(
                'khach_hang_id',
                $request->user()->id
            )
            ->first();

        abort_if(!$don, 404);

        $qr = null;
        $loiQr = null;

        // Chi hien QR khi don con cho thanh toan.
        if (
            $don->phuong_thuc_thanh_toan
                === 'chuyen_khoan'
            && $don->trang_thai_thanh_toan
                === 'chua_thanh_toan'
            && $don->trang_thai
                === 'cho_xac_nhan'
        ) {
            try {
                $thanhToanCho = DB::table('thanhtoan')
                    ->where('don_hang_id', $don->id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('phuong_thuc', 'chuyen_khoan')
                    ->where('trang_thai', 'cho_xu_ly')
                    ->first();

                if (!$thanhToanCho) {
                    throw new \InvalidArgumentException(
                        'Không tìm thấy yêu cầu thanh toán.'
                    );
                }

                $qr = $vietQr->taoUrl(
                    $don->ma_don_hang,
                    (int) round($thanhToanCho->so_tien)
                );

            } catch (\InvalidArgumentException $exception) {
                $loiQr =
                    'Chưa thể tạo mã QR hợp lệ. Vui lòng liên hệ cửa hàng.';
            }
        }

        return view(
            'trangchu.thanhtoan.thanh-cong',
            compact('don', 'qr', 'loiQr')
        );
    }
}