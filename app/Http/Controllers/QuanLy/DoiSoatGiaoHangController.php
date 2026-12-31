<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Services\DoiSoatGiaoHangService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DoiSoatGiaoHangController extends Controller
{
    private function cauHinhBang(string $loai): array
    {
        return $loai === 'tien_mat'
            ? [
                'bang' => 'doisoattienmat',
                'cot_nhan_vien' => 'nhan_vien_id',
                'cot_so_don' => 'so_don',
            ]
            : [
                'bang' => 'doisoatgiaohang',
                'cot_nhan_vien' => 'nhan_vien_giao_id',
                'cot_so_don' => 'so_don_thanh_cong',
            ];
    }

    public function index(
        Request $request,
        DoiSoatGiaoHangService $dich_vu
    ): View {

        abort_unless(
            $request->user()?->coVaiTro('admin'),
            403
        );

        $hom_nay = $dich_vu->homNay();

        $duLieu = $request->validate([
            'ngay' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:' . $hom_nay,
            ],
            'loai' => [
                'nullable',
                'in:giao_hang,tien_mat',
            ],
        ]);

        $ngay = $duLieu['ngay'] ?? $dich_vu->homNay();

        $loai = $duLieu['loai'] ?? 'giao_hang';

        $cauHinh = $this->cauHinhBang($loai);

        $duLieuNgay = $dich_vu->duLieuNgay($ngay);

        $thongKe = $duLieuNgay[$loai];

        $canh_bao_chung = $duLieuNgay['canh_bao'];

        $cacDoiSoat = DB::table($cauHinh['bang'])
            ->where('ngay_doi_soat', $ngay)
            ->get()
            ->keyBy($cauHinh['cot_nhan_vien']);

        // Lay ca nhan vien co phat sinh
        // va nhan vien da chot doi soat.

        $ids = collect(array_keys($thongKe))
            ->merge($cacDoiSoat->keys())
            ->unique()
            ->values();

        $nhanVien = DB::table('users')
            ->whereIn('id', $ids)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $danh_sach = $nhanVien->map(
            function ($nguoi) use (
                $thongKe,
                $cacDoiSoat,
                $dich_vu,
                $cauHinh
            ) {

                $tongHop = $thongKe[$nguoi->id]
                    ?? $dich_vu->thongKeRong();

                $doiSoat = $cacDoiSoat->get($nguoi->id);

                if ($doiSoat) {

                    $tongHop['so_don'] =
                        (int) $doiSoat->{$cauHinh['cot_so_don']};

                    $tongHop['tong_thu'] =
                        (float) $doiSoat->tong_tien_thu;

                    $tongHop['tong_hoan'] =
                        (float) $doiSoat->tong_tien_hoan;

                    $tongHop['tien_phai_nop'] =
                        (float) $doiSoat->tien_phai_nop;
                }

                return (object) array_merge(
                    $tongHop,
                    [
                        'nhan_vien_id' => (int) $nguoi->id,
                        'ten_nhan_vien' => $nguoi->name,
                        'doi_soat' => $doiSoat,
                    ]
                );
            }
        );

        return view(
            'quanly.doisoatgiaohang.index',
            compact(
                'ngay',
                'loai',
                'hom_nay',
                'danh_sach',
                'canh_bao_chung'
            )
        );
    }

    public function show(
        Request $request,
        int $nhan_vien_id,
        DoiSoatGiaoHangService $dich_vu
    ): View {

        abort_unless(
            $request->user()?->coVaiTro('admin'),
            403
        );

        $hom_nay = $dich_vu->homNay();

        $duLieu = $request->validate([
            'ngay' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:' . $hom_nay,
            ],
            'loai' => [
                'nullable',
                'in:giao_hang,tien_mat',
            ],
        ]);

        $ngay = $duLieu['ngay'] ?? $dich_vu->homQua();

        $loai = $duLieu['loai'] ?? 'giao_hang';

        $cauHinh = $this->cauHinhBang($loai);

        $nhan_vien = DB::table('users')
            ->where('id', $nhan_vien_id)
            ->first();

        abort_if(!$nhan_vien, 404);

        $duLieuNgay = $dich_vu->duLieuNgay($ngay);

        $thong_ke = $duLieuNgay[$loai][$nhan_vien_id]
            ?? $dich_vu->thongKeRong();

        $canh_bao_chung = $duLieuNgay['canh_bao'];

        $doi_soat = DB::table($cauHinh['bang'])
            ->where(
                $cauHinh['cot_nhan_vien'],
                $nhan_vien_id
            )
            ->where('ngay_doi_soat', $ngay)
            ->first();

        $du_lieu_chot = null;

        $du_lieu_thay_doi = false;

        if ($doi_soat && $doi_soat->du_lieu_chot) {

            $du_lieu_chot = json_decode(
                $doi_soat->du_lieu_chot,
                true
            );

            $du_lieu_thay_doi =
                $du_lieu_chot !== $thong_ke;
        }

        // Doi soat da chot thi hien ban chup,
        // khong thay bang du lieu moi.

        $chi_tiet = $doi_soat
            ? ($du_lieu_chot['chi_tiet'] ?? [])
            : $thong_ke['chi_tiet'];

        $so_don = $doi_soat
            ? (int) $doi_soat->{$cauHinh['cot_so_don']}
            : $thong_ke['so_don'];

        $co_the_chot =
            !$doi_soat
            && $ngay < $hom_nay
            && $thong_ke['so_don'] > 0
            && empty($thong_ke['canh_bao'])
            && empty($canh_bao_chung);

        return view(
            'quanly.doisoatgiaohang.show',
            compact(
                'ngay',
                'loai',
                'hom_nay',
                'nhan_vien',
                'doi_soat',
                'thong_ke',
                'chi_tiet',
                'so_don',
                'du_lieu_chot',
                'du_lieu_thay_doi',
                'canh_bao_chung',
                'co_the_chot'
            )
        );
    }

    public function xac_nhan(
        Request $request,
        int $nhan_vien_id,
        DoiSoatGiaoHangService $dich_vu
    ): RedirectResponse {

        abort_unless(
            $request->user()?->coVaiTro('admin'),
            403
        );

        $duLieu = $request->validate([
            'ngay_doi_soat' => [
                'required',
                'date_format:Y-m-d',
                'before:' . $dich_vu->homNay(),
            ],
            'loai' => [
                'required',
                'in:giao_hang,tien_mat',
            ],
            'tien_da_nop' => [
                'required',
                'integer',
                'between:-9999999999999,9999999999999',
            ],
            'ghi_chu' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'ngay_doi_soat.before' =>
                'Chỉ được đối soát sau khi ngày kinh doanh kết thúc.',
        ]);

        $ngay = $duLieu['ngay_doi_soat'];

        $loai = $duLieu['loai'];

        $cauHinh = $this->cauHinhBang($loai);

        DB::transaction(function () use (
            $duLieu,
            $nhan_vien_id,
            $dich_vu,
            $ngay,
            $loai,
            $cauHinh,
            $request
        ) {

            // Khoa nhan vien de chong chot dong thoi.

            $nhanVien = DB::table('users')
                ->where('id', $nhan_vien_id)
                ->lockForUpdate()
                ->first();

            abort_if(!$nhanVien, 404);

            $daChot = DB::table($cauHinh['bang'])
                ->where(
                    $cauHinh['cot_nhan_vien'],
                    $nhan_vien_id
                )
                ->where('ngay_doi_soat', $ngay)
                ->exists();

            if ($daChot) {

                throw ValidationException::withMessages([
                    'ngay_doi_soat' =>
                        'Nhân viên đã được đối soát trong ngày này.',
                ]);
            }

            // Tinh lai tu DB, khong tin so tien tu frontend.

            $duLieuNgay = $dich_vu->duLieuNgay($ngay);

            $thongKe = $duLieuNgay[$loai][$nhan_vien_id]
                ?? $dich_vu->thongKeRong();

            if (
                $thongKe['so_don'] === 0
                || !empty($thongKe['canh_bao'])
                || !empty($duLieuNgay['canh_bao'])
            ) {

                throw ValidationException::withMessages([
                    'doi_soat' =>
                        'Không có dữ liệu hoặc còn giao dịch cần kiểm tra.',
                ]);
            }

            $phaiNop = (int) $thongKe['tien_phai_nop'];

            $daNop = (int) $duLieu['tien_da_nop'];

            $chenhLech = $daNop - $phaiNop;

            $ghiChu = trim(
                (string) ($duLieu['ghi_chu'] ?? '')
            );

            if (
                $chenhLech !== 0
                && $ghiChu === ''
            ) {

                throw ValidationException::withMessages([
                    'ghi_chu' =>
                        'Phải nhập ghi chú khi số tiền thực nhận bị thiếu hoặc thừa.',
                ]);
            }

            $gioiHan = 9999999999999;

            if (
                abs($chenhLech) > $gioiHan
                || abs($phaiNop) > $gioiHan
                || $thongKe['tong_thu'] > $gioiHan
                || $thongKe['tong_hoan'] > $gioiHan
            ) {

                throw ValidationException::withMessages([
                    'tien_da_nop' =>
                        'Số tiền vượt giới hạn lưu trữ.',
                ]);
            }

            if ($chenhLech === 0) {

                $trangThai = 'du_tien';

            } elseif ($chenhLech < 0) {

                $trangThai = 'thieu_tien';

            } else {

                $trangThai = 'thua_tien';
            }

            DB::table($cauHinh['bang'])->insert([
                $cauHinh['cot_nhan_vien'] => $nhan_vien_id,
                $cauHinh['cot_so_don'] => $thongKe['so_don'],

                'ngay_doi_soat' => $ngay,

                'tong_tien_thu' => $thongKe['tong_thu'],

                'tong_tien_hoan' => $thongKe['tong_hoan'],

                'tien_phai_nop' => $phaiNop,

                'tien_da_nop' => $daNop,

                'chenh_lech' => $chenhLech,

                'trang_thai' => $trangThai,

                'nguoi_xac_nhan_id' => $request->user()->id,

                'ngay_xac_nhan' => now(),

                'ghi_chu' => $ghiChu !== ''
                    ? $ghiChu
                    : null,

                'du_lieu_chot' => json_encode(
                    $thongKe,
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),

                'created_at' => now(),
                'updated_at' => now(),
            ]);

        }, 3);

        return redirect()
            ->route(
                'quan-ly.doi_soat_giao_hang.show',
                [
                    'nhan_vien_id' => $nhan_vien_id,
                    'ngay' => $ngay,
                    'loai' => $loai,
                ]
            )
            ->with(
                'success',
                'Đã lưu kết quả đối soát thành công.'
            );
    }
}