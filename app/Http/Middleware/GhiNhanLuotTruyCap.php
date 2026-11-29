<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class GhiNhanLuotTruyCap
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1. Chi ghi nhan trang cong khai tra ve HTML thanh cong.
        if (
            !$request->isMethod('GET') ||
            $response->getStatusCode() !== 200 ||
            !$request->route() ||
            !str_contains(
                strtolower($response->headers->get('Content-Type', '')),
                'text/html'
            )
        ) {
            return $response;
        }

        $tenRoute = $request->route()->getName();

        $loaiTrang = match ($tenRoute) {
            'trang-chu' => 'trang_chu',
            'san-pham.index' => 'danh_sach_san_pham',
            'san-pham.show' => 'chi_tiet_san_pham',
            'tin-tuc.index' => 'danh_sach_tin_tuc',
            'tin-tuc.show' => 'chi_tiet_tin_tuc',
            default => null,
        };

        if (!$loaiTrang) {
            return $response;
        }

        // 2. Khong thong ke tai khoan quan tri va nhan vien.
        $nguoiDung = $request->user();

        if (
            $nguoiDung &&
            (
                $nguoiDung->coVaiTro('admin') ||
                $nguoiDung->coVaiTro('nhan_vien') ||
                $nguoiDung->coVaiTro('giao_hang')
            )
        ) {
            return $response;
        }

        // 3. Ma khach an danh duoc luu bang cookie.
        $maKhach = $request->cookie('aquastore_khach');

        if (
            !is_string($maKhach) ||
            !Str::isUuid($maKhach)
        ) {
            $maKhach = (string) Str::uuid();

            $response->headers->setCookie(cookie(
                'aquastore_khach',
                $maKhach,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            ));
        }

        // 4. Ma phien thay doi sau 30 phut khong hoat dong.
        $maPhien = $request->session()->get('thongke_ma_phien');
        $hoatDongGanNhat = $request->session()->get('thongke_hoat_dong');

        if (
            !$maPhien ||
            !$hoatDongGanNhat ||
            now()->timestamp - (int) $hoatDongGanNhat > 1800
        ) {
            $maPhien = (string) Str::uuid();
        }

        $request->session()->put([
            'thongke_ma_phien' => $maPhien,
            'thongke_hoat_dong' => now()->timestamp,
        ]);

        // 5. Nhan dien nhom thiet bi.
        $userAgent = strtolower($request->userAgent() ?? '');

        $thietBi = match (true) {
            str_contains($userAgent, 'ipad'),
            str_contains($userAgent, 'tablet') => 'may_tinh_bang',

            str_contains($userAgent, 'mobile'),
            str_contains($userAgent, 'android'),
            str_contains($userAgent, 'iphone') => 'dien_thoai',

            $userAgent === '' => 'khac',

            default => 'may_tinh',
        };

        $sanPhamId = $tenRoute === 'san-pham.show'
            ? $request->route('id')
            : null;

        // 6. Luu mot ban ghi cho moi luot xem trang.
        try {
            DB::table('luottruycap')->insert([
                'ma_phien' => $maPhien,
                'ma_khach' => $maKhach,
                'user_id' => $nguoiDung?->id,
                'duong_dan' => Str::limit(
                    $request->path(),
                    500,
                    ''
                ),
                'loai_trang' => $loaiTrang,
                'san_pham_id' => $sanPhamId,
                'thiet_bi' => $thietBi,
                'thoi_diem' => now(),
            ]);
        } catch (\Throwable $loi) {
            Log::warning('Khong ghi duoc luot truy cap', [
                'loi' => $loi->getMessage(),
            ]);
        }

        return $response;
    }
}
