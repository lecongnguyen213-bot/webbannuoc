<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class PosKhachHangController extends Controller
{
    public function luu(Request $request): JsonResponse
    {
        $duLieu = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'so_dien_thoai' => [
                'required',
                'string',
                'regex:/^0[0-9]{9}$/',
            ],
            'dia_chi' => ['nullable', 'string', 'max:500'],
            'ma_vai_tro' => [
                'required',
                Rule::in(['khach_hang', 'khach_si']),
            ],
        ]);

        $soDienThoai = $duLieu['so_dien_thoai'];

        $daTonTai = User::query()
            ->where('so_dien_thoai', $soDienThoai)
            ->exists();

        if ($daTonTai) {
            throw ValidationException::withMessages([
                'so_dien_thoai' =>
                    'Số điện thoại này đã có trong hệ thống.',
            ]);
        }

        $vaiTro = DB::table('vaitro')
            ->where('ma_vai_tro', $duLieu['ma_vai_tro'])
            ->first();

        if (!$vaiTro) {
            throw ValidationException::withMessages([
                'ma_vai_tro' => 'Vai trò khách hàng không tồn tại.',
            ]);
        }

        $khachHang = new User();

        $khachHang->name = trim($duLieu['name']);
        $khachHang->so_dien_thoai = $soDienThoai;
        $khachHang->dia_chi = $duLieu['dia_chi'] ?? null;
        $khachHang->vai_tro_id = $vaiTro->id;

        // Hồ sơ POS nội bộ, không phải email đăng nhập đã xác minh.
        $khachHang->email =
            'pos-' . Str::uuid() . '@example.invalid';

        $khachHang->password = Hash::make(
            Str::random(64)
        );

        $khachHang->save();

        return response()->json([
            'thanh_cong' => true,
            'thong_bao' => 'Đã thêm khách hàng.',
            'khach_hang' => [
                'id' => $khachHang->id,
                'name' => $khachHang->name,
                'so_dien_thoai' => $khachHang->so_dien_thoai,
                'ma_vai_tro' => $duLieu['ma_vai_tro'],
            ],
        ], 201);
    }
}
