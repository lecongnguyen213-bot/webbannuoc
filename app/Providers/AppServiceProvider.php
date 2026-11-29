<?php

namespace App\Providers;
use App\Models\QuanLyTrangChu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.trangchu', function ($view) {
            $cauHinhTrangChu = QuanLyTrangChu::query()->first();

            $view->with('cauHinhTrangChu', $cauHinhTrangChu);
        });
        Schema::defaultStringLength(191);
    }
}
