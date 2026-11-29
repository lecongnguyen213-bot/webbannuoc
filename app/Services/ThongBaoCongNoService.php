<?php

namespace App\Services;

use App\Models\CongNo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ThongBaoCongNoService
{
    public function guiKhiPhatSinh(int $congNoId): void
    {
        try {
            $congNo = CongNo::with(['khachHang', 'donHang', 'nguoiDuyet'])
                ->find($congNoId);

            if (!$congNo || $congNo->trang_thai !== 'dang_no') {
                return;
            }

            $soTien = (int) round($congNo->so_tien_con_no);

            if ($soTien <= 0 || !$congNo->donHang) {
                return;
            }

            $maDon = (string) $congNo->donHang->ma_don_hang;
            $qr = app(VietQrService::class)->taoUrl($maDon, $soTien);
            $emailKhach = $congNo->khachHang?->email;

            // 1. Gui email cho khach hang.
            if (filter_var($emailKhach, FILTER_VALIDATE_EMAIL)) {
                try {
                    Mail::send(
                        'emails.nhac-cong-no',
                        compact('congNo', 'soTien', 'qr'),
                        function ($mail) use ($emailKhach, $maDon) {
                            $mail->to($emailKhach)
                                ->subject('AquaStore - Thông báo công nợ ' . $maDon);
                        }
                    );
                } catch (Throwable $loi) {
                    Log::error('Gui email cong no cho khach that bai', [
                        'cong_no_id' => $congNoId,
                        'loi' => $loi->getMessage(),
                    ]);
                }
            }

            // 2. Lay email cac tai khoan Admin.
            $emailAdmins = DB::table('users as u')
                ->join('vaitro as v', 'v.id', '=', 'u.vai_tro_id')
                ->where('v.ma_vai_tro', 'admin')
                ->whereNotNull('u.email')
                ->pluck('u.email')
                ->unique();

            // 3. Gui email thong bao cho Admin.
            foreach ($emailAdmins as $emailAdmin) {
                if (!filter_var($emailAdmin, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                try {
                    Mail::send(
                        'emails.thong-bao-cong-no-admin',
                        compact('congNo', 'soTien'),
                        function ($mail) use ($emailAdmin, $maDon) {
                            $mail->to($emailAdmin)
                                ->subject('AquaStore - Công nợ mới ' . $maDon);
                        }
                    );
                } catch (Throwable $loi) {
                    Log::error('Gui email cong no cho admin that bai', [
                        'cong_no_id' => $congNoId,
                        'email' => $emailAdmin,
                        'loi' => $loi->getMessage(),
                    ]);
                }
            }
        } catch (Throwable $loi) {
            Log::error('Thong bao cong no that bai', [
                'cong_no_id' => $congNoId,
                'loi' => $loi->getMessage(),
            ]);
        }
    }
}
