<?php

namespace App\Services\ThanhToan;

use Illuminate\Support\Facades\DB;

class EmailXacNhanDonHangService
{
    public function taoYeuCauGui(int $donHangId): void
    {
        // 1. Lấy email khách (ưu tiên email nhập lúc thanh toán) và Admin.
        $don = DB::table('donhang as d')
            ->leftJoin('users as u', 'u.id', '=', 'd.khach_hang_id')
            ->where('d.id', $donHangId)
            ->where('d.trang_thai_thanh_toan', 'da_thanh_toan')
            ->select(DB::raw('COALESCE(NULLIF(d.email_khach_hang, \'\'), u.email) as email'))
            ->first();
        if (!$don)
            return;

        $admin = DB::table('users as u')
            ->join('vaitro as v', 'v.id', '=', 'u.vai_tro_id')
            ->where('v.ma_vai_tro', 'admin')
            ->orderBy('u.id')->value('u.email');

        // 2. Ghi yêu cầu gửi trong cùng transaction webhook.
        foreach (['khach' => $don->email, 'admin' => $admin] as $vaiTro => $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                continue;
            DB::table('email_don_hang')->insertOrIgnore([
                'don_hang_id' => $donHangId,
                'nguoi_nhan' => $vaiTro,
                'email' => $email,
                'trang_thai' => 'cho_gui',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}