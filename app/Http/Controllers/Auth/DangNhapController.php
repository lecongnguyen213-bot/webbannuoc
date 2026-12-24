<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\DieuHuongTaiKhoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class DangNhapController extends Controller
{
    public function __construct(
        private DieuHuongTaiKhoanService $dieuHuongTaiKhoan
    ) {
    }

    /**
     * Hien thi trang dang nhap.
     */
    public function hienThiDangNhap(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to(
                $this->dieuHuongTaiKhoan
                    ->duongDanMacDinh(Auth::user())
            );
        }

        return view('auth.dang-nhap');
    }

    /**
     * Xu ly dang nhap.
     */
    public function xuLyDangNhap(
        Request $request
    ): RedirectResponse {
        // Chuan hoa dia chi email.
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => mb_strtolower(
                    trim($request->input('email'))
                ),
            ]);
        }

        $duLieu = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:191',
            ],

            'password' => [
                'required',
                'string',
                'max:191',
            ],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        // Gioi han dang nhap sai theo email va IP.
        $khoaGioiHan = 'dang-nhap:' . hash(
            'sha256',
            $duLieu['email'] . '|' . $request->ip()
        );

        if (
            RateLimiter::tooManyAttempts($khoaGioiHan, 5)
        ) {
            $soGiay = RateLimiter::availableIn(
                $khoaGioiHan
            );

            return back()
                ->withErrors([
                    'email' => "Bạn đã đăng nhập sai quá nhiều lần. Vui lòng thử lại sau {$soGiay} giây.",
                ])
                ->onlyInput('email');
        }

        // Kiem tra email va mat khau.
        if (!Auth::attempt($duLieu)) {
            RateLimiter::hit($khoaGioiHan, 60);

            return back()
                ->withErrors([
                    'email' => 'Email hoặc mật khẩu không chính xác.',
                ])
                ->onlyInput('email');
        }

        // Xoa gioi han khi dang nhap thanh cong.
        RateLimiter::clear($khoaGioiHan);

        // Chong session fixation.
        $request->session()->regenerate();

        return $this->dieuHuongTaiKhoan
            ->sauDangNhap(Auth::user());
    }

    /**
     * Xu ly dang xuat.
     */
    public function dangXuat(
        Request $request
    ): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('dang-nhap')
            ->with(
                'thanh_cong',
                'Bạn đã đăng xuất thành công.'
            );
    }
}