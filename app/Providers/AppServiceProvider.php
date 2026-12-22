<?php

namespace App\Providers;

use App\Models\QuanLyTrangChu;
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
        if ($this->app->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        RateLimiter::for('session-daily', function (Request $request) {
            return Limit::perDay(200)->by($request->session()->getId());
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Xác thực địa chỉ email tài khoản')
                ->greeting('Xin chào ' . $notifiable->name . '!')
                ->line('Cảm ơn bạn đã đăng ký tài khoản tại cửa hàng nước uống trực tuyến.')
                ->line('Vui lòng nhấn vào nút bên dưới để xác thực địa chỉ email của bạn:')
                ->action('Xác thực email ngay', $url)
                ->line('Nếu bạn không thực hiện đăng ký tài khoản này, vui lòng bỏ qua email này.');
        });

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

        Schema::defaultStringLength(191);
    }
}