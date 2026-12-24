<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

class DieuHuongTaiKhoanService
{
    /**
     * Xac dinh trang mac dinh cua tai khoan.
     */
    public function duongDanMacDinh(?User $nguoiDung): string
    {
        if (
            $nguoiDung
            && $nguoiDung->laKhachHang()
            && !$nguoiDung->hasVerifiedEmail()
        ) {
            return route('verification.notice');
        }

        return route('trang-chu');
    }

    /**
     * Dieu huong sau khi dang nhap.
     */
    public function sauDangNhap(User $nguoiDung): RedirectResponse
    {
        // Khach hang chua xac thuc email.
        if (
            $nguoiDung->laKhachHang()
            && !$nguoiDung->hasVerifiedEmail()
        ) {
            return redirect()->route('verification.notice');
        }

        // Quay lai trang can truy cap truoc khi dang nhap.
        return redirect()->intended(
            $this->duongDanMacDinh($nguoiDung)
        );
    }
}