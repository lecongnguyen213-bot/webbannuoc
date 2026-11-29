<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuanLyTrangChu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuanLyTrangChuController extends Controller
{
    public function index(): View
    {
        $cauHinh = QuanLyTrangChu::query()->first();

        return view('admin.quanlytrangchu.index', compact('cauHinh'));
    }

    public function update(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten_website' => ['required', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner_cam_ket' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hotline' => ['nullable', 'string', 'max:30'],

            'banner_moi' => ['nullable', 'array', 'max:10'],
            'banner_moi.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'banner_xoa' => ['nullable', 'array'],
            'banner_xoa.*' => ['string'],

            'email' => ['nullable', 'email', 'max:150'],
            'dia_chi' => ['nullable', 'string', 'max:5000'],
            'gioi_thieu_footer' => ['nullable', 'string', 'max:5000'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:500'],
            'zalo_url' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        $cauHinh = QuanLyTrangChu::query()->first();

        if (!$cauHinh) {
            $cauHinh = new QuanLyTrangChu();
        }

        $anhCuCanXoa = [];
        $anhMoiDaLuu = [];

        try {
            // Lưu ảnh logo mới.
            if ($request->hasFile('logo')) {
                if ($cauHinh->logo) {
                    $anhCuCanXoa[] = $cauHinh->logo;
                }

                $duongDan = $request->file('logo')
                    ->store('trangchu/logo', 'public');

                $anhMoiDaLuu[] = $duongDan;
                $cauHinh->logo = $duongDan;
            }

            // Lưu ảnh cam kết mới.
            if ($request->hasFile('banner_cam_ket')) {
                if ($cauHinh->banner_cam_ket) {
                    $anhCuCanXoa[] = $cauHinh->banner_cam_ket;
                }

                $duongDan = $request->file('banner_cam_ket')
                    ->store('trangchu/camket', 'public');

                $anhMoiDaLuu[] = $duongDan;
                $cauHinh->banner_cam_ket = $duongDan;
            }

            // Lấy danh sách banner hiện tại.
            $danhSachBanner = $cauHinh->banner_thuong_hieu ?? [];

            // Chỉ cho phép xóa ảnh đang thuộc cấu hình.
            $bannerCanXoa = $duLieu['banner_xoa'] ?? [];

            foreach ($danhSachBanner as $duongDan) {
                if (in_array($duongDan, $bannerCanXoa, true)) {
                    $anhCuCanXoa[] = $duongDan;
                }
            }

            $danhSachBanner = array_values(
                array_filter(
                    $danhSachBanner,
                    fn ($duongDan) => !in_array(
                        $duongDan,
                        $bannerCanXoa,
                        true
                    )
                )
            );

            // Giới hạn tối đa 10 banner đang sử dụng.
            $soBannerMoi = count($request->file('banner_moi', []));

            if (count($danhSachBanner) + $soBannerMoi > 10) {
                throw ValidationException::withMessages([
                    'banner_moi' => 'Trang chủ chỉ được sử dụng tối đa 10 banner.',
                ]);
            }

            // Tải banner mới.
            foreach ($request->file('banner_moi', []) as $anh) {
                $duongDan = $anh->store(
                    'trangchu/banner',
                    'public'
                );

                $anhMoiDaLuu[] = $duongDan;
                $danhSachBanner[] = $duongDan;
            }

            // Cập nhật các trường văn bản.
            $cauHinh->fill([
                'ten_website' => $duLieu['ten_website'],
                'hotline' => $duLieu['hotline'] ?? null,
                'email' => $duLieu['email'] ?? null,
                'dia_chi' => $duLieu['dia_chi'] ?? null,
                'gioi_thieu_footer' => $duLieu['gioi_thieu_footer'] ?? null,
                'facebook_url' => $duLieu['facebook_url'] ?? null,
                'zalo_url' => $duLieu['zalo_url'] ?? null,
                'banner_thuong_hieu' => $danhSachBanner,
            ]);

            $cauHinh->save();

            // Chỉ xóa ảnh cũ sau khi lưu database thành công.
            foreach (array_unique($anhCuCanXoa) as $duongDan) {
                Storage::disk('public')->delete($duongDan);
            }

            return redirect()
                ->route('quan-ly.trang-chu-cau-hinh.index')
                ->with('success', 'Cập nhật trang chủ thành công!');
        } catch (\Throwable $loi) {
            // Nếu lưu thất bại, dọn các ảnh mới vừa tải lên.
            foreach ($anhMoiDaLuu as $duongDan) {
                Storage::disk('public')->delete($duongDan);
            }

            throw $loi;
        }
    }
}
