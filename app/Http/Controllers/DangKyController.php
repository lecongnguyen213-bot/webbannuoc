<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DangKyController extends Controller
{
    public function hienThiForm(): View
    {
        return view('dang-ky');
    }

    public function xuLyDangKy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'dia_chi' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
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
            'password.min' => 'Mật khẩu phải có ít nhất :min ký tự.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $vaiTroKhachHangId = DB::table('vaitro')
                ->where('ma_vai_tro', 'khach_hang')
                ->value('id') ?? 4;

            return User::create([
                'name' => trim($validated['name']),
                'email' => mb_strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'so_dien_thoai' => ! empty($validated['so_dien_thoai']) ? trim($validated['so_dien_thoai']) : null,
                'dia_chi' => ! empty($validated['dia_chi']) ? trim($validated['dia_chi']) : null,
                'vai_tro_id' => $vaiTroKhachHangId,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('verification.notice')
            ->with('thanh_cong', 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.');
    }
}