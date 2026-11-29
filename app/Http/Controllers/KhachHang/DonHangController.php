<?php

namespace App\Http\Controllers\KhachHang;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
class DonHangController extends Controller
{
    // Danh sách đơn hàng
    public function index()
    {
        $donHangs = DB::table('donhang')
            ->where('khach_hang_id', Auth::id())
            ->orderByDesc('ngay_dat')
            ->orderByDesc('id')
            ->paginate(10);

        return view('trangchu.hoantien.index', compact('donHangs'));
    }

    // Chi tiết đơn hàng
    public function show(int $id)
    {
        $donHang = DB::table('donhang')
            ->where('id', $id)
            ->where('khach_hang_id', Auth::id())
            ->first();

        abort_if(!$donHang, 404);

        $chiTiet = DB::table('chitietdonhang')
            ->where('don_hang_id', $donHang->id)
            ->orderBy('id')
            ->get();
        $yeuCauTraHang = DB::table('yeucautrahang')
            ->where('don_hang_id', $donHang->id)
            ->first();
        return view('trangchu.hoantien.show', compact(
            'donHang',
            'chiTiet',
            'yeuCauTraHang'
        ));
    }

    public function huy(int $id)
    {
        try {
            DB::transaction(function () use ($id) {

                // Khóa đơn hàng để tránh hủy trùng hoặc
                // xung đột với thao tác của nhân viên.
                $donHang = DB::table('donhang')
                    ->where('id', $id)
                    ->where('khach_hang_id', Auth::id())
                    ->lockForUpdate()
                    ->first();

                abort_if(!$donHang, 404);

                if (
                    !in_array($donHang->trang_thai, [
                        'cho_xac_nhan',
                        'da_xac_nhan',
                    ], true)
                ) {
                    throw new \DomainException(
                        'Đơn hàng đã bắt đầu chuẩn bị hoặc không thể hủy.'
                    );
                }

                // Tổng số lượng cần giải phóng theo sản phẩm.
                // Bao gồm cả quà tặng đã được giữ trong kho.
                $sanPhams = DB::table('chitietdonhang')
                    ->where('don_hang_id', $id)
                    ->select(
                        'san_pham_id',
                        DB::raw('SUM(so_luong) as tong_so_luong')
                    )
                    ->groupBy('san_pham_id')
                    ->orderBy('san_pham_id')
                    ->get();

                foreach ($sanPhams as $sanPham) {
                    $tonKho = DB::table('tonkho')
                        ->where('san_pham_id', $sanPham->san_pham_id)
                        ->lockForUpdate()
                        ->first();

                    $soLuong = (int) $sanPham->tong_so_luong;

                    if (!$tonKho || $tonKho->so_luong_giu < $soLuong) {
                        throw new \DomainException(
                            'Số lượng giữ trong kho không khớp. '
                            . 'Vui lòng liên hệ cửa hàng.'
                        );
                    }

                    DB::table('tonkho')
                        ->where('id', $tonKho->id)
                        ->update([
                            'so_luong_giu' => $tonKho->so_luong_giu - $soLuong,
                            'updated_at' => now(),
                        ]);
                }

                // Kiểm tra giao dịch thanh toán đã thành công.
                $soTienDaThanhToan = DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('trang_thai', 'thanh_cong')
                    ->sum('so_tien');

                $soTienDaHoan = DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'hoan_tien')
                    ->where('trang_thai', 'thanh_cong')
                    ->sum('so_tien');

                $soTienChoHoan = DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'hoan_tien')
                    ->where('trang_thai', 'cho_xu_ly')
                    ->sum('so_tien');

                $soTienCanHoan = max(
                    0,
                    round(
                        (float) $soTienDaThanhToan
                        - (float) $soTienDaHoan
                        - (float) $soTienChoHoan,
                        2
                    )
                );

                // Chỉ ghi yêu cầu chờ hoàn tiền.
                // KHÔNG tự động xác nhận hoàn tiền thành công.
                if ($soTienCanHoan > 0) {
                    DB::table('thanhtoan')->insert([
                        'ma_giao_dich' => 'HT-' . Str::upper(Str::random(20)),
                        'don_hang_id' => $id,
                        'loai_giao_dich' => 'hoan_tien',
                        'phuong_thuc' => $donHang->phuong_thuc_thanh_toan,
                        'so_tien' => $soTienCanHoan,
                        'trang_thai' => 'cho_xu_ly',
                        'ghi_chu' => 'Chờ hoàn tiền do khách hủy đơn '
                            . $donHang->ma_don_hang,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Hủy các giao dịch thanh toán còn chờ xử lý.
                DB::table('thanhtoan')
                    ->where('don_hang_id', $id)
                    ->where('loai_giao_dich', 'thanh_toan')
                    ->where('trang_thai', 'cho_xu_ly')
                    ->update([
                        'trang_thai' => 'da_huy',
                        'updated_at' => now(),
                    ]);

                // Giữ nguyên trạng thái thanh toán nếu
                // tiền đã nhận nhưng chưa thực sự hoàn.
                DB::table('donhang')
                    ->where('id', $id)
                    ->update([
                        'trang_thai' => 'da_huy',
                        'updated_at' => now(),
                    ]);
            }, 3);

            return redirect()
                ->route('khach-hang.don-hang.show', $id)
                ->with(
                    'success',
                    'Đã hủy đơn hàng thành công. '
                    . 'Nếu đã thanh toán, cửa hàng sẽ xử lý hoàn tiền.'
                );

        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function taoYeuCauTraHang(int $id)
    {
        $donHang = DB::table('donhang')
            ->where('id', $id)
            ->where('khach_hang_id', Auth::id())
            ->first();

        abort_if(!$donHang, 404);

        if ($donHang->trang_thai !== 'da_giao') {
            return redirect()
                ->route('khach-hang.don-hang.show', $id)
                ->with('error', 'Đơn hàng chưa đủ điều kiện trả hàng.');
        }

        $daYeuCau = DB::table('yeucautrahang')
            ->where('don_hang_id', $id)
            ->exists();

        if ($daYeuCau) {
            return redirect()
                ->route('khach-hang.don-hang.show', $id)
                ->with('error', 'Đơn hàng đã có yêu cầu trả hàng.');
        }

        return view('trangchu.hoantien.tao-yeu-cau', compact('donHang'));
    }

    public function luuYeuCauTraHang(Request $request, int $id)
    {
        $duLieu = $request->validate([
            'ly_do' => ['required', 'string', 'max:255'],
            'mo_ta' => ['required', 'string', 'max:3000'],

            'so_tien_de_nghi' => [
                'required',
                'numeric',
                'gt:0'
            ],

            'phuong_thuc_hoan_tien' => [
                'required',
                'in:cod,chuyen_khoan'
            ],

            'ten_ngan_hang' => [
                'required_if:phuong_thuc_hoan_tien,chuyen_khoan',
                'nullable',
                'string',
                'max:100'
            ],
            'so_tai_khoan' => [
                'required_if:phuong_thuc_hoan_tien,chuyen_khoan',
                'nullable',
                'string',
                'max:50'
            ],
            'ten_chu_tai_khoan' => [
                'required_if:phuong_thuc_hoan_tien,chuyen_khoan',
                'nullable',
                'string',
                'max:150'
            ],

            'minh_chung' => [
                'required',
                'array',
                'min:1',
                'max:5'
            ],
            'minh_chung.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,mov',
                'max:20480'
            ],
        ], [
            'minh_chung.required' => 'Vui lòng tải lên ít nhất một minh chứng.',
            'minh_chung.max' => 'Chỉ được tải tối đa 5 tệp.',
            'minh_chung.*.max' => 'Mỗi tệp không được vượt quá 20 MB.',
            'so_tien_de_nghi.gt' => 'Số tiền đề nghị phải lớn hơn 0.',
        ]);

        // Kiểm tra đơn thuộc khách hàng và đã giao.
        $donHang = DB::table('donhang')
            ->where('id', $id)
            ->where('khach_hang_id', Auth::id())
            ->first();

        abort_if(!$donHang, 404);

        if ($donHang->trang_thai !== 'da_giao') {
            return back()->withInput()
                ->with('error', 'Đơn hàng chưa đủ điều kiện trả hàng.');
        }

        if ((float) $duLieu['so_tien_de_nghi'] > (float) $donHang->tong_tien) {
            throw ValidationException::withMessages([
                'so_tien_de_nghi' =>
                    'Số tiền đề nghị không được vượt quá tổng tiền đơn hàng.',
            ]);
        }

        // Lưu tệp lên storage/public, JSON chỉ lưu đường dẫn.
        $duongDanMinhChung = [];

        try {
            foreach ($request->file('minh_chung', []) as $tep) {
                $duongDanMinhChung[] = $tep->store(
                    'tra-hang/' . $id,
                    'public'
                );
            }

            DB::transaction(function () use ($id, $duLieu, $duongDanMinhChung) {
                // Khóa đơn để tránh tạo hai yêu cầu cùng lúc.
                $donHang = DB::table('donhang')
                    ->where('id', $id)
                    ->where('khach_hang_id', Auth::id())
                    ->lockForUpdate()
                    ->first();

                abort_if(!$donHang, 404);

                if ($donHang->trang_thai !== 'da_giao') {
                    throw new \DomainException(
                        'Đơn hàng không còn đủ điều kiện trả hàng.'
                    );
                }

                $daTonTai = DB::table('yeucautrahang')
                    ->where('don_hang_id', $id)
                    ->exists();

                if ($daTonTai) {
                    throw new \DomainException(
                        'Đơn hàng đã có yêu cầu trả hàng.'
                    );
                }

                $chuyenKhoan =
                    $duLieu['phuong_thuc_hoan_tien'] === 'chuyen_khoan';

                DB::table('yeucautrahang')->insert([
                    'don_hang_id' => $id,
                    'khach_hang_id' => Auth::id(),

                    'ly_do' => $duLieu['ly_do'],
                    'mo_ta' => $duLieu['mo_ta'],
                    'minh_chung' => json_encode(
                        $duongDanMinhChung,
                        JSON_UNESCAPED_UNICODE
                    ),

                    'so_tien_de_nghi' => $duLieu['so_tien_de_nghi'],
                    'so_tien_duoc_duyet' => null,

                    'phuong_thuc_hoan_tien' =>
                        $duLieu['phuong_thuc_hoan_tien'],

                    'ten_ngan_hang' => $chuyenKhoan
                        ? $duLieu['ten_ngan_hang'] : null,

                    'so_tai_khoan' => $chuyenKhoan
                        ? $duLieu['so_tai_khoan'] : null,

                    'ten_chu_tai_khoan' => $chuyenKhoan
                        ? $duLieu['ten_chu_tai_khoan'] : null,

                    'trang_thai' => 'cho_duyet',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }, 3);

        } catch (\Throwable $e) {
            // Nếu lưu DB thất bại, xóa các tệp đã tải lên.
            Storage::disk('public')->delete($duongDanMinhChung);

            if ($e instanceof \DomainException) {
                return back()->withInput()
                    ->with('error', $e->getMessage());
            }

            throw $e;
        }

        return redirect()
            ->route('khach-hang.don-hang.show', $id)
            ->with(
                'success',
                'Đã gửi yêu cầu trả hàng. '
                . 'Vui lòng chờ cửa hàng xét duyệt.'
            );
    }
}
