<?php

use App\Services\DieuHuongTaiKhoanService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
        // Nhan dien HTTPS qua Cloudflare Tunnel.
        $middleware->trustProxies(
            at: '*',
            headers:
                Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
        );

        // Chuyen huong khi chua dang nhap.
        $middleware->redirectGuestsTo(
            fn (Request $request) => route('dang-nhap')
        );

        // Dieu huong khi da dang nhap ma mo trang dang nhap, dang ky.
        $middleware->redirectUsersTo(
            fn (Request $request) =>
                app(DieuHuongTaiKhoanService::class)
                    ->duongDanMacDinh($request->user())
        );

        // Middleware phan quyen.
        $middleware->alias([
            'vai_tro' =>
                \App\Http\Middleware\KiemTraVaiTro::class,
        ]);

        // Theo doi luot truy cap.
        $middleware->web(append: [
            \App\Http\Middleware\GhiNhanLuotTruyCap::class,
        ]);
    })

    ->withExceptions(function (
        Exceptions $exceptions
    ): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*')
                || $request->expectsJson(),
        );
    })

    ->create();