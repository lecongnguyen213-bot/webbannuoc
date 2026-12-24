<?php

namespace App\Providers;

use App\Models\QuanLyTrangChu;
use App\Services\ThanhToan\ThongTinThanhToanSePayService;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nhan dien HTTPS tren moi truong production.
        if ($this->app->environment('production')) {

            \Illuminate\Support\Facades\URL::forceScheme(
                'https'
            );
        }

        // Gioi han truy cap hien tai.
        RateLimiter::for(
            'session-daily',
            function (Request $request) {

                return Limit::perDay(200)
                    ->by($request->session()->getId());
            }
        );

        // Cau hinh email xac thuc.
        VerifyEmail::toMailUsing(
            function (object $notifiable, string $url) {

                return (new MailMessage)
                    ->subject('Xác thực địa chỉ email tài khoản')

                    ->greeting(
                        'Xin chào ' . $notifiable->name . '!'
                    )

                    ->line(
                        'Cảm ơn bạn đã đăng ký tài khoản tại cửa hàng nước uống trực tuyến.'
                    )

                    ->line(
                        'Vui lòng nhấn vào nút bên dưới để xác thực địa chỉ email của bạn:'
                    )

                    ->action(
                        'Xác thực email ngay',
                        $url
                    )

                    ->line(
                        'Nếu bạn không thực hiện đăng ký tài khoản này, vui lòng bỏ qua email này.'
                    );
            }
        );

        // Chia se cau hinh trang chu cho cac view

        View::composer([
            'layouts.trangchu',
            'layouts.xacthuc',
            'trangchu.gioithieu',
        ], function ($view) {

            if (!array_key_exists('cauHinhTrangChu', $view->getData())) {

                $cauHinhTrangChu = QuanLyTrangChu::query()->first();

                $view->with('cauHinhTrangChu', $cauHinhTrangChu);
            }

        });
        // Thong tin thanh toan SePay dung chung.
        View::composer([
            'trangchu.thanhtoan.thanh-cong',
            'trangchu.hoantien.show',
        ], function ($view) {

            $duLieu = $view->getData();

            $donHang = $duLieu['don']
                ?? $duLieu['donHang']
                ?? null;

            $thongTinSePay = null;

            // Chi lay thong tin thanh toan cua chu don.
            if (
                $donHang
                && auth()->check()
                && (int) $donHang->khach_hang_id
                === (int) auth()->id()
            ) {
                $thongTinSePay = app(
                    ThongTinThanhToanSePayService::class
                )->layThongTin($donHang);
            }

            $view->with(
                'thongTinSePay',
                $thongTinSePay
            );
        });

        Schema::defaultStringLength(191);
    }
}