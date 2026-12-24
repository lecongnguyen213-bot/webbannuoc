<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Throwable;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DangKyController extends Controller
{
    /**
     * Hien thi form dang ky.
     */
    public function hienThiForm(): View
    {
        return view('dang-ky');
    }

    /**
     * Xu ly dang ky tai khoan khach hang.
     */
    public function xuLyDangKy(Request $request): RedirectResponse
    {
        // Chuan hoa email truoc khi kiem tra trung lap.
        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => mb_strtolower(
                    trim($request->input('email'))
                ),
            ]);
        }

        $duLieu = $request->validate([
            'name' => [
                'required',
                'string',
                'max:191',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:191',
                'unique:users,email',
            ],

            'so_dien_thoai' => [
                'nullable',
                'string',
                'max:20',
            ],

            'dia_chi' => [
                'nullable',
                'string',
                'max:500',
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',

                function (
                    string $attribute,
                    mixed $value,
                    Closure $fail
                ) {
                    if (
                        strlen($value) > 72
                        || str_contains($value, "\0")
                    ) {
                        $fail('Mật khẩu có độ dài hoặc ký tự không hợp lệ.');
                    }
                },
            ],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.max' => 'Họ và tên tối đa :max ký tự.',

            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'email.max' => 'Email tối đa :max ký tự.',
            'email.unique' => 'Email này đã được sử dụng.',

            'so_dien_thoai.max' => 'Số điện thoại tối đa :max ký tự.',
            'dia_chi.max' => 'Địa chỉ tối đa :max ký tự.',

            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.max' => 'Mật khẩu không được vượt quá 72 ký tự.',
        ]);

        // Chi cap vai tro khach hang khi dang ky cong khai.
        $vaiTroKhachHangId = DB::table('vaitro')
            ->where('ma_vai_tro', 'khach_hang')
            ->value('id');

        if (!$vaiTroKhachHangId) {
            throw ValidationException::withMessages([
                'email' => 'Hệ thống chưa cấu hình vai trò khách hàng. Vui lòng liên hệ quản trị viên.',
            ]);
        }

        // Tao tai khoan trong transaction.
        try {
            $nguoiDung = DB::transaction(function () use (
                $duLieu,
                $vaiTroKhachHangId
            ) {
                return User::create([
                    'name' => trim($duLieu['name']),

                    'email' => $duLieu['email'],

                    'password' => Hash::make(
                        $duLieu['password']
                    ),

                    'so_dien_thoai' => $duLieu['so_dien_thoai']
                        ?? null,

                    'dia_chi' => $duLieu['dia_chi']
                        ?? null,

                    'vai_tro_id' => $vaiTroKhachHangId,
                ]);
            });
        } catch (UniqueConstraintViolationException $exception) {
            if (
                User::where('email', $duLieu['email'])->exists()
            ) {
                throw ValidationException::withMessages([
                    'email' => 'Email này đã được sử dụng.',
                ]);
            }

            throw $exception;
        }

        // Dang nhap sau khi tao tai khoan thanh cong.
        Auth::login($nguoiDung);

        // Doi session ID nhung van giu du lieu gio hang.
        $request->session()->regenerate();

        // Gui email xac thuc sau khi da tao tai khoan.
        try {
            event(new Registered($nguoiDung));
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('verification.notice')
                ->withErrors([
                    'email' => 'Tài khoản đã được tạo nhưng chưa thể gửi email xác thực. Vui lòng thử gửi lại.',
                ]);
        }

        return redirect()
            ->route('verification.notice')
            ->with(
                'thanh_cong',
                'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.'
            );
    }
}