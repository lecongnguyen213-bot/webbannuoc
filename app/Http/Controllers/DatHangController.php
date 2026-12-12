<?php

namespace App\Http\Controllers;

use App\Models\KhuVucGiaoHang;
use App\Services\TinhKhuyenMaiService;
use App\Services\KiemTraCongNoService;
use App\Services\QuyTacDuyetService;
use App\Services\VietQrService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DatHangController extends Controller
{
    public function store(
        Request $request,
        TinhKhuyenMaiService $khuyenMaiService,
        GioHangController $gioHangController
    ): RedirectResponse {
        $data = $request->validate([
            'ten_nguoi_nhan' => ['required', 'string', 'max:150'],
            'so_dien_thoai_nhan' => [
                'required',
                'regex:/^0[0-9]{9}$/'
            ],
            'email' => ['required', 'email', 'max:255'],
            'khu_vuc_giao_hang_id' => [
                'required',
                'integer',
                'exists:khu_vuc_giao_hang,id'
            ],
            'dia_chi_giao' => [
                'required',
                'string',
                'max:500'
            ],

            'ghi_chu' => [
                'nullable',
                'string',
                'max:2000'
            ],
            'phuong_thuc_thanh_toan' => [
                'required',
                'in:cod,chuyen_khoan'
            ],
        ]);

        $gioHang = $request->session()->get('gio_hang', []);

        if (!$gioHang) {
            return redirect()
                ->route('gio-hang.index')
                ->with('loi', 'Giỏ hàng trống.');
        }

        $idDonHang = DB::transaction(function () use ($data, $gioHang, $request, $khuyenMaiService, $gioHangController) {
            // Khoa khach hang truoc khi kiem tra no va tao don.
            $khachHang = DB::table('users')
                ->where('id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (!$khachHang) {
                abort(401);
            }
            $congNoService = app(KiemTraCongNoService::class);

            // Kiem tra no cu tai thoi diem dat hang.
            $tongNoCu = $congNoService->tinhTongCongNo(
                (int) $khachHang->id
            );

            // Khach dang no chi duoc thanh toan qua SePay.
            if (
                $tongNoCu > 0 &&
                $data['phuong_thuc_thanh_toan'] !== 'chuyen_khoan'
            ) {
                throw ValidationException::withMessages([
                    'phuong_thuc_thanh_toan' =>
                        'Bạn đang có công nợ '
                        . number_format($tongNoCu, 0, ',', '.')
                        . ' VNĐ. Vui lòng chọn chuyển khoản SePay '
                        . 'để thanh toán công nợ cũ và đơn hàng mới.',
                ]);
            }
            $khuVuc = KhuVucGiaoHang::query()
                ->whereKey($data['khu_vuc_giao_hang_id'])
                ->where('trang_thai', true)
                ->lockForUpdate()
                ->first();

            if (!$khuVuc) {
                throw ValidationException::withMessages([
                    'khu_vuc_giao_hang_id' =>
                        'Khu vực này hiện không hỗ trợ giao hàng.',
                ]);
            }

            // Khóa tồn kho để tránh hai đơn dùng cùng lượng hàng.
            $ids = array_map('intval', array_keys($gioHang));

            $khuyenMaiHienTai =
                $khuyenMaiService->layKhuyenMaiHienTai();

            if (
                $khuyenMaiHienTai &&
                $khuyenMaiHienTai->san_pham_tang_id
            ) {
                $ids[] = (int) $khuyenMaiHienTai->san_pham_tang_id;
            }

            $ids = array_values(array_unique($ids));
            sort($ids, SORT_NUMERIC);

            $tonKho = DB::table('tonkho')
                ->whereIn('san_pham_id', $ids)
                ->orderBy('san_pham_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('san_pham_id');

            $ketQua =
                $khuyenMaiService->tinhKhuyenMaiGioHang($gioHang);

            if (
                empty($ketQua['danh_sach']) ||
                !empty($ketQua['san_pham_thieu_kho'])
            ) {
                throw ValidationException::withMessages([
                    'gio_hang' =>
                        'Giỏ hàng đã thay đổi hoặc không đủ hàng. '
                        . 'Vui lòng kiểm tra lại.',
                ]);
            }

            if (
                (int) ($ketQua['so_luong_qua_thieu_kho'] ?? 0) > 0
            ) {
                throw ValidationException::withMessages([
                    'gio_hang' =>
                        'Quà tặng hiện không đủ số lượng. '
                        . 'Vui lòng kiểm tra lại giỏ hàng.',
                ]);
            }

            $soLuongTheoId = [];

            foreach ($ketQua['danh_sach'] as $item) {
                $id = (int) $item['san_pham']->id;

                $soLuongTheoId[$id] =
                    ($soLuongTheoId[$id] ?? 0)
                    + (int) $item['so_luong'];
            }

            $qua = $ketQua['san_pham_tang'] ?? null;
            $soQua = (int) (
                $ketQua['so_luong_qua_tang'] ?? 0
            );

            if ($qua && $soQua > 0) {
                $id = (int) $qua->id;

                $soLuongTheoId[$id] =
                    ($soLuongTheoId[$id] ?? 0) + $soQua;
            }

            foreach ($soLuongTheoId as $id => $soLuong) {
                $dong = $tonKho->get($id);

                if (
                    !$dong ||
                    $soLuong > (
                        (int) $dong->so_luong_ton
                        - (int) $dong->so_luong_giu
                    )
                ) {
                    throw ValidationException::withMessages([
                        'gio_hang' =>
                            'Sản phẩm hoặc quà tặng vừa hết hàng. '
                            . 'Vui lòng tải lại giỏ hàng.',
                    ]);
                }
            }

            // Dùng lại quy tắc đổi vỏ đang hoạt động.
            $vo = $gioHangController->thongTinVoBinh(
                $ketQua['danh_sach'],
                $request->session()->get(
                    'gio_hang_vo_doi',
                    []
                ),
                $qua,
                $soQua
            );

            $tienNuoc = round(
                (float) $ketQua['tong_tien_sau_giam'],
                2
            );

            $tienCoc = round(
                (float) $vo['tong_tien_coc'],
                2
            );

            $phiGoc = (float) $khuVuc->phi_giao_hang;

            $phi = !empty($ketQua['duoc_mien_phi_ship'])
                ? 0
                : $phiGoc;

            $tong = $tienNuoc + $tienCoc + $phi;

            // Tong gia tri don hang moi, khong bao gom no cu.
            $tongThanhToanDonMoi = $tong;

            // Tong tien khach can chuyen khoan qua SePay.
            $tongThanhToanSepay = $tongThanhToanDonMoi + $tongNoCu;
            $ma = 'MDH'
                . now()->format('ymd')
                . strtoupper(Str::random(10));

            $now = now();

            $idDonHang = DB::table('donhang')->insertGetId([
                'ma_don_hang' => $ma,
                'khach_hang_id' => $request->user()->id,
                'ten_nguoi_nhan' =>
                    $data['ten_nguoi_nhan'],
                'so_dien_thoai_nhan' =>
                    $data['so_dien_thoai_nhan'],
                'email_khach_hang' =>
                    $data['email'],
                'dia_chi_giao' =>
                    $data['dia_chi_giao'],
                'khu_vuc_giao_hang_id' => $khuVuc->id,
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
                'ghi_chu' => $data['ghi_chu'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Chi tiết sản phẩm mua.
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

            // Chi tiết quà tặng, giá nước bằng 0.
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

            // Lưu chương trình khuyến mãi áp dụng.
            $km = $ketQua['khuyen_mai'] ?? null;

            if (
                $km &&
                ($ketQua['tong_so_luong_hop_le'] ?? 0) > 0
            ) {
                DB::table('khuyenmaidonhang')->insert([
                    'don_hang_id' => $idDonHang,
                    'khuyen_mai_id' => $km->id,
                    'ten_khuyen_mai' => $km->tieu_de,
                    'loai_khuyen_mai' =>
                        $km->loai_khuyen_mai,
                    'so_luong_mua' =>
                        $km->so_luong_mua,
                    'so_luong_tang' =>
                        $km->so_luong_tang,
                    'phan_tram_giam' =>
                        $km->phan_tram_giam,
                    'so_tien_giam' =>
                        $ketQua['so_tien_giam'],
                    'phi_giao_hang_giam' =>
                        $phiGoc - $phi,
                    'san_pham_tang_id' =>
                        $soQua > 0 ? $qua->id : null,
                    'so_luong_qua_tang' => $soQua,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Chưa xác nhận đã nhận tiền.
            DB::table('thanhtoan')->insert([
                'ma_giao_dich' =>
                    'TT' . strtoupper(Str::random(20)),
                'don_hang_id' => $idDonHang,
                'loai_giao_dich' => 'thanh_toan',
                'phuong_thuc' =>
                    $data['phuong_thuc_thanh_toan'],

                'so_tien' => $data['phuong_thuc_thanh_toan']
                    === 'chuyen_khoan'
                    ? $tongThanhToanSepay
                    : $tong,

                'trang_thai' => 'cho_xu_ly',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Giữ kho cho đơn vừa tạo.
            foreach ($soLuongTheoId as $id => $soLuong) {
                DB::table('tonkho')
                    ->where('san_pham_id', $id)
                    ->increment('so_luong_giu', $soLuong);
            }

            // Tu duyet COD duoi 500000 dong sau khi giu kho thanh cong.
            // Chuyen khoan chi duyet sau khi SePay xac nhan tien.
            if (
                $data['phuong_thuc_thanh_toan'] === 'cod'
                && app(QuyTacDuyetService::class)->donHangTuDuyet($tong)
            ) {
                DB::table('donhang')
                    ->where('id', $idDonHang)
                    ->where('trang_thai', 'cho_xac_nhan')
                    ->update([
                        'trang_thai' => 'da_xac_nhan',
                        'nhan_vien_xac_nhan_id' => null,
                        'ngay_xac_nhan' => $now,
                        'updated_at' => $now,
                    ]);
            }

            return $idDonHang;
        }, 3);

        // Tu dong xuat kho va phan cong cho don COD da tu duyet.
        if (
            DB::table('donhang')->where('id', $idDonHang)
                ->where('trang_thai', 'da_xac_nhan')->exists()
        ) {
            $xuLy = \App\Http\Controllers\QuanLy\DonHangController::tuDongChuanBi($idDonHang);
            if ((is_array($xuLy) ? $xuLy['trangthai'] : $xuLy) !== 'thanh_cong') {
                \Log::warning('Don COD chua xuat kho', ['don_hang_id' => $idDonHang, 'ket_qua' => $xuLy]);
            }
        }

        $request->session()->forget([
            'gio_hang',
            'gio_hang_vo_doi',
        ]);

        return redirect()->route(
            'thanh-toan.thanh-cong',
            ['donHangId' => $idDonHang]
        );
    }

    public function thanhCong(
        Request $request,
        int $donHangId,
        VietQrService $vietQr
    ): View {
        $don = DB::table('donhang')
            ->where('id', $donHangId)
            ->where('khach_hang_id', $request->user()->id)
            ->first();

        abort_if($don === null, 404);

        $qr = null;
        $loiQr = null;

        if (
            $don->phuong_thuc_thanh_toan ===
            'chuyen_khoan' &&
            $don->trang_thai_thanh_toan ===
            'chua_thanh_toan'
        ) {
            try {

                // Lay so tien dang cho thanh toan qua SePay.
                $thanhToanCho = DB::table('thanhtoan')
                    ->where('don_hang_id', $don->id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('phuong_thuc', 'chuyen_khoan')
                    ->where('trang_thai', 'cho_xu_ly')
                    ->first();

                if (!$thanhToanCho) {
                    throw new \InvalidArgumentException(
                        'Không tìm thấy yêu cầu thanh toán SePay.'
                    );
                }

                $qr = $vietQr->taoUrl(
                    $don->ma_don_hang,
                    (int) round($thanhToanCho->so_tien)
                );

            } catch (\InvalidArgumentException $e) {
                $loiQr =
                    'Cửa hàng chưa cấu hình QR hợp lệ. '
                    . 'Vui lòng liên hệ cửa hàng.';
            }
        }

        return view(
            'trangchu.thanhtoan.thanh-cong',
            compact('don', 'qr', 'loiQr')
        );
    }
}