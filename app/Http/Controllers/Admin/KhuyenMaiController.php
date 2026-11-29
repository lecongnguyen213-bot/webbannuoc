<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use App\Models\KhuyenMai;
use App\Models\SanPham;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KhuyenMaiController extends Controller
{
    public function index(): View
    {
        $khuyenMais = KhuyenMai::query()
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.khuyenmai.index', compact('khuyenMais'));
    }

    private function duLieuDanhMucSanPham(): array
    {
        return [
            'danhMucs' => DanhMuc::query()
                ->where('trang_thai', 1)
                ->orderBy('ten_danh_muc')
                ->get(),

            'sanPhams' => SanPham::query()
                ->where('trang_thai', 1)
                ->orderBy('ten_san_pham')
                ->get(),
        ];
    }

    public function create(): View
    {
        return view(
            'admin.khuyenmai.them',
            $this->duLieuDanhMucSanPham()
        );
    }

    public function edit(KhuyenMai $khuyenMai): View
    {
        $duLieu = $this->duLieuDanhMucSanPham();

        $duLieu['khuyenMai'] = $khuyenMai;

        $duLieu['sanPhamIdsDaChon'] = DB::table('khuyenmai_sanpham')
            ->where('khuyen_mai_id', $khuyenMai->id)
            ->pluck('san_pham_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return view('admin.khuyenmai.sua', $duLieu);
    }

    private function kiemTraDuLieu(Request $request, ?KhuyenMai $khuyenMai = null): array
    {
        $duLieu = $request->validate([
            'ma_khuyen_mai' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('khuyenmai', 'ma_khuyen_mai')
                    ->ignore($khuyenMai?->id),
            ],

            'tieu_de' => ['required', 'string', 'max:200'],
            'noi_dung' => ['nullable', 'string', 'max:5000'],

            'hinh_anh' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'loai_khuyen_mai' => [
                'required',
                Rule::in([
                    'tang_san_pham',
                    'tang_phu_kien',
                    'giam_phan_tram',
                    'mien_phi_ship',
                ]),
            ],

            'pham_vi' => [
                'required',
                Rule::in([
                    'toan_bo',
                    'danh_muc',
                    'san_pham',
                    'nhieu_san_pham',
                ]),
            ],

            'danh_muc_id' => [
                'nullable',
                'integer',
                Rule::exists('danhmuc', 'id')
                    ->where('trang_thai', 1),
            ],

            'san_pham_id' => [
                'nullable',
                'integer',
                Rule::exists('sanpham', 'id')
                    ->where('trang_thai', 1),
            ],

            'san_pham_ids' => [
                'required_if:pham_vi,nhieu_san_pham',
                'array',
                'min:1',
            ],

            'san_pham_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('sanpham', 'id')
                    ->where('trang_thai', 1),
            ],

            'so_luong_mua' => [
                'nullable', 'integer', 'min:1', 'max:100000',
            ],

            'so_luong_tang' => [
                'nullable', 'integer', 'min:1', 'max:100000',
            ],

            'phan_tram_giam' => [
                'nullable', 'numeric', 'gt:0', 'lte:100',
            ],

            'san_pham_tang_id' => [
                'nullable',
                'integer',
                Rule::exists('sanpham', 'id')
                    ->where('trang_thai', 1),
            ],

            'ngay_bat_dau' => ['required', 'date'],

            'ngay_ket_thuc' => [
                'required',
                'date',
                'after:ngay_bat_dau',
            ],

            'trang_thai' => ['nullable', 'boolean'],
        ]);

        $phamVi = $duLieu['pham_vi'];
        $loai = $duLieu['loai_khuyen_mai'];

        if ($phamVi === 'danh_muc' && empty($duLieu['danh_muc_id'])) {
            throw ValidationException::withMessages([
                'danh_muc_id' => 'Vui lòng chọn danh mục.',
            ]);
        }

        if ($phamVi === 'san_pham' && empty($duLieu['san_pham_id'])) {
            throw ValidationException::withMessages([
                'san_pham_id' => 'Vui lòng chọn sản phẩm.',
            ]);
        }

        $sanPhamIds = $phamVi === 'nhieu_san_pham'
            ? array_map('intval', $duLieu['san_pham_ids'] ?? [])
            : [];

        unset($duLieu['san_pham_ids'], $duLieu['hinh_anh']);

        $duLieu['danh_muc_id'] = $phamVi === 'danh_muc'
            ? $duLieu['danh_muc_id']
            : null;

        $duLieu['san_pham_id'] = $phamVi === 'san_pham'
            ? $duLieu['san_pham_id']
            : null;

        $laTangQua = in_array($loai, [
            'tang_san_pham',
            'tang_phu_kien',
        ], true);

        if (
            ($laTangQua || $loai === 'mien_phi_ship')
            && empty($duLieu['so_luong_mua'])
        ) {
            throw ValidationException::withMessages([
                'so_luong_mua' => 'Vui lòng nhập số lượng mua M.',
            ]);
        }

        if ($laTangQua) {
            if (empty($duLieu['so_luong_tang'])) {
                throw ValidationException::withMessages([
                    'so_luong_tang' => 'Vui lòng nhập số lượng tặng N.',
                ]);
            }

            if (empty($duLieu['san_pham_tang_id'])) {
                throw ValidationException::withMessages([
                    'san_pham_tang_id' => 'Vui lòng chọn quà tặng.',
                ]);
            }
        }

        if (
            $loai === 'giam_phan_tram'
            && empty($duLieu['phan_tram_giam'])
        ) {
            throw ValidationException::withMessages([
                'phan_tram_giam' => 'Vui lòng nhập phần trăm giảm.',
            ]);
        }

        if ($loai === 'giam_phan_tram') {
            $duLieu['so_luong_mua'] = null;
        }

        if (!$laTangQua) {
            $duLieu['so_luong_tang'] = null;
            $duLieu['san_pham_tang_id'] = null;
        }

        if ($loai !== 'giam_phan_tram') {
            $duLieu['phan_tram_giam'] = null;
        }

        return [$duLieu, $sanPhamIds];
    }

    private function luuSanPhamApDung(
        int $khuyenMaiId,
        array $sanPhamIds
    ): void {
        DB::table('khuyenmai_sanpham')
            ->where('khuyen_mai_id', $khuyenMaiId)
            ->delete();

        if (empty($sanPhamIds)) {
            return;
        }

        $banGhi = [];

        foreach ($sanPhamIds as $sanPhamId) {
            $banGhi[] = [
                'khuyen_mai_id' => $khuyenMaiId,
                'san_pham_id' => $sanPhamId,
            ];
        }

        DB::table('khuyenmai_sanpham')->insert($banGhi);
    }

    public function store(Request $request): RedirectResponse
    {
        [$duLieu, $sanPhamIds] = $this->kiemTraDuLieu($request);

        $duLieu['trang_thai'] = $request->boolean('trang_thai');

        $banner = null;

        if ($request->hasFile('hinh_anh')) {
            $banner = $request->file('hinh_anh')
                ->store('khuyenmai', 'public');
        }

        $duLieu['hinh_anh'] = $banner;

        try {
            DB::transaction(function () use ($duLieu, $sanPhamIds) {
                DB::table('khuyenmai')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get(['id']);

                if ($duLieu['trang_thai']) {
                    KhuyenMai::query()
                        ->where('trang_thai', true)
                        ->update(['trang_thai' => false]);
                }

                $khuyenMai = KhuyenMai::create($duLieu);

                $this->luuSanPhamApDung(
                    $khuyenMai->id,
                    $sanPhamIds
                );
            });
        } catch (\Throwable $loi) {
            if ($banner !== null) {
                Storage::disk('public')->delete($banner);
            }

            throw $loi;
        }

        return redirect()
            ->route('quan-ly.khuyen-mai.index')
            ->with('thanh_cong', 'Thêm khuyến mãi thành công!');
    }

    public function update(
        Request $request,
        KhuyenMai $khuyenMai
    ): RedirectResponse {
        $daSuDung = DB::table('khuyenmaidonhang')
            ->where('khuyen_mai_id', $khuyenMai->id)
            ->exists();

        if ($daSuDung) {
            return back()->with(
                'loi',
                'Chương trình đã được áp dụng cho đơn hàng. '
                . 'Vui lòng tạo chương trình mới.'
            );
        }

        [$duLieu, $sanPhamIds] = $this->kiemTraDuLieu(
            $request,
            $khuyenMai
        );

        $bannerCu = $khuyenMai->hinh_anh;
        $bannerMoi = null;

        if ($request->hasFile('hinh_anh')) {
            $bannerMoi = $request->file('hinh_anh')
                ->store('khuyenmai', 'public');

            $duLieu['hinh_anh'] = $bannerMoi;
        }

        try {
            DB::transaction(function () use (
                $khuyenMai,
                $duLieu,
                $sanPhamIds
            ) {
                $khuyenMai->update($duLieu);

                $this->luuSanPhamApDung(
                    $khuyenMai->id,
                    $sanPhamIds
                );
            });
        } catch (\Throwable $loi) {
            if ($bannerMoi !== null) {
                Storage::disk('public')->delete($bannerMoi);
            }

            throw $loi;
        }

        if ($bannerMoi !== null && $bannerCu !== null) {
            Storage::disk('public')->delete($bannerCu);
        }

        return redirect()
            ->route('quan-ly.khuyen-mai.index')
            ->with('thanh_cong', 'Cập nhật khuyến mãi thành công!');
    }

    public function toggle(KhuyenMai $khuyenMai): RedirectResponse
    {
        if ($khuyenMai->trang_thai) {
            $khuyenMai->update(['trang_thai' => false]);

            return back()->with(
                'thanh_cong',
                'Đã tắt chương trình khuyến mãi.'
            );
        }

        if ($khuyenMai->ngay_ket_thuc->isPast()) {
            return back()->with(
                'loi',
                'Chương trình đã hết hạn.'
            );
        }

        DB::transaction(function () use ($khuyenMai) {
            DB::table('khuyenmai')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            KhuyenMai::query()
                ->where('trang_thai', true)
                ->update(['trang_thai' => false]);

            $khuyenMai->update(['trang_thai' => true]);
        });

        return back()->with(
            'thanh_cong',
            'Đã bật chương trình khuyến mãi.'
        );
    }

    public function destroy(KhuyenMai $khuyenMai): RedirectResponse
    {
        $daSuDung = DB::table('khuyenmaidonhang')
            ->where('khuyen_mai_id', $khuyenMai->id)
            ->exists();

        if ($daSuDung) {
            return back()->with(
                'loi',
                'Không thể xóa chương trình đã sử dụng.'
            );
        }

        $banner = $khuyenMai->hinh_anh;

        $khuyenMai->delete();

        if ($banner !== null) {
            Storage::disk('public')->delete($banner);
        }

        return redirect()
            ->route('quan-ly.khuyen-mai.index')
            ->with('thanh_cong', 'Xóa khuyến mãi thành công!');
    }
}
