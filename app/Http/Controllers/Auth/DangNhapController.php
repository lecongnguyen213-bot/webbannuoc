<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DangNhapController extends Controller
{
    /**
     * Hiển thị trang đăng nhập.
     */
    public function hienThiDangNhap(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->chuyenTrangTheoVaiTro();
        }

        return view('auth.dang-nhap');
    }

    /**
     * Xử lý thông tin đăng nhập.
     */
    public function xuLyDangNhap(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        if (!Auth::attempt($duLieu)) {
            return back()
                ->withErrors([
                    'email' => 'Email hoặc mật khẩu không chính xác.',
                ])
                ->onlyInput('email');
        }

        // Tạo lại session ID để chống session fixation.
        $request->session()->regenerate();

        return $this->chuyenTrangTheoVaiTro();
    }

    /**
     * Đăng xuất khỏi hệ thống.
     */
    public function dangXuat(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('dang-nhap')
            ->with('thanh_cong', 'Bạn đã đăng xuất thành công.');
    }

    /**
     * Điều hướng người dùng theo vai trò.
     */

    /**
     * Sau khi đăng nhập, tất cả người dùng
     * đều quay về trang chủ chung.
     */
    private function chuyenTrangTheoVaiTro(): RedirectResponse
    {
        return redirect()->route('trang-chu');
    }

}
