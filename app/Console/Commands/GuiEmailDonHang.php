<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class GuiEmailDonHang extends Command
{
    protected $signature = 'aquastore:gui-email-don-hang';
    protected $description = 'Gửi email xác nhận thanh toán SePay đang chờ hoặc cần thử lại';

    public function handle(): int
    {
        // 1. Lấy tối đa 30 email cần xử lý, kể cả email bị gián đoạn quá 10 phút.
        $ids = DB::table('email_don_hang')
            ->whereIn('trang_thai', ['cho_gui', 'loi'])
            ->orWhere(function ($q) {
                $q->where('trang_thai', 'dang_gui')
                    ->where('bat_dau_gui', '<', now()->subMinutes(10));
            })->orderBy('id')->limit(30)->pluck('id');

        foreach ($ids as $id) {
            // 2. Chiếm quyền gửi một cách nguyên tử để tránh hai tiến trình cùng gửi.
            $nhan = DB::table('email_don_hang')->where('id', $id)
                ->where(function ($q) {
                    $q->whereIn('trang_thai', ['cho_gui', 'loi'])
                        ->orWhere(function ($q) {
                            $q->where('trang_thai', 'dang_gui')
                                ->where('bat_dau_gui', '<', now()->subMinutes(10));
                        });
                })->update([
                    'trang_thai' => 'dang_gui', 'bat_dau_gui' => now(),
                    'so_lan_thu' => DB::raw('so_lan_thu + 1'), 'updated_at' => now(),
                ]);
            if (!$nhan) continue;

            $yeuCau = DB::table('email_don_hang')->where('id', $id)->first();
            try {
                // 3. Đọc lại đơn và chi tiết tại thời điểm gửi.
                $don = DB::table('donhang')->where('id', $yeuCau->don_hang_id)->first();
                if (!$don || $don->trang_thai_thanh_toan !== 'da_thanh_toan') {
                    throw new \RuntimeException('Đơn hàng không còn ở trạng thái đã thanh toán.');
                }
                $chiTiet = DB::table('chitietdonhang')
                    ->where('don_hang_id', $don->id)->orderBy('id')->get();

                // 4. Gửi HTML; email khách và Admin có tiêu đề riêng.
                $tieuDe = ($yeuCau->nguoi_nhan === 'admin' ? '[Admin] ' : '')
                    . 'AquaStore - Xác nhận thanh toán đơn ' . $don->ma_don_hang;
                Mail::send('emails.xac-nhan-thanh-toan', compact('don', 'chiTiet', 'yeuCau'),
                    function ($mail) use ($yeuCau, $tieuDe) {
                        $mail->to($yeuCau->email)->subject($tieuDe);
                    });

                // 5. Chỉ đánh dấu đã gửi khi Mail không báo lỗi.
                DB::table('email_don_hang')->where('id', $id)->update([
                    'trang_thai' => 'da_gui', 'da_gui_luc' => now(),
                    'loi_cuoi' => null, 'updated_at' => now(),
                ]);
                $this->info('Đã xử lý email #' . $id);
            } catch (Throwable $e) {
                // 6. Lưu lỗi để lần chạy sau thử lại, không thay đổi thanh toán.
                DB::table('email_don_hang')->where('id', $id)->update([
                    'trang_thai' => 'loi',
                    'loi_cuoi' => mb_substr($e->getMessage(), 0, 500),
                    'updated_at' => now(),
                ]);
                Log::warning('Không gửi được email đơn hàng', ['email_id' => $id, 'loi' => get_class($e)]);
            }
        }
        return self::SUCCESS;
    }
}
