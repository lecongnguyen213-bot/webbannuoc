<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // 1. Nhan dien HTTPS qua Cloudflare Tunnel.
        $middleware->trustProxies(
            at: '*',
            headers:
            Request::HEADER_X_FORWARDED_FOR
            | Request::HEADER_X_FORWARDED_HOST
            | Request::HEADER_X_FORWARDED_PORT
            | Request::HEADER_X_FORWARDED_PROTO
        );

        // Chuyen huong khach chua dang nhap ve route dang-nhap thay vi login.
        $middleware->redirectGuestsTo(fn (Request $request) => route('dang-nhap'));

        // 2. Giu nguyen middleware phan quyen.
        $middleware->alias([
            'vai_tro' => \App\Http\Middleware\KiemTraVaiTro::class,
        ]);

        // Theo doi luot xem trang cong khai.
        $middleware->web(append: [
            \App\Http\Middleware\GhiNhanLuotTruyCap::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->create();