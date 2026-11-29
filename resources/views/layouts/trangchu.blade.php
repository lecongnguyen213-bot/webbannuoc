<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lê Gia Phát Water')</title>
    <style>
        :root {
            --primary: #087ac4;
            --primary-dark: #075b98;
            --secondary: #00b8d9;
            --text: #19344b;
            --muted: #718296;
            --background: #f5f9fd;
            --border: #e4edf5;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        /* size trang chu */
        .container {
            width: min(1320px, calc(100% - 48px));
            margin: 0 auto;
        }

        .site-logo-image {
            width: 50px;
            height: 50px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .commitment-image {
            display: block;
            width: 100%;
            max-height: 66px;
            object-fit: contain;
        }

        .header-hotline {
            color: var(--primary-dark);
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .footer p a {
            display: inline;
        }

        /* HEADER: logo | cam kết | hotline | tài khoản */
        .site-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
        }

        .header-top {
            display: grid;
            grid-template-columns: 1.15fr 1.8fr 1fr 1.65fr;
            align-items: stretch;
            min-height: 92px;
        }

        .header-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            min-width: 0;
        }

        .header-cell+.header-cell {
            border-left: 1px solid var(--border);
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-dark);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.6px;
            white-space: nowrap;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0b91df, #00c7d8);
            color: white;
            border-radius: 13px;
            font-size: 25px;
        }

        .header-symbol {
            color: var(--primary);
            font-size: 25px;
            flex-shrink: 0;
        }

        .header-heading {
            display: block;
            color: var(--text);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.35;
        }

        .header-description {
            display: block;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .header-account {
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 7px;
        }

        .nav-user {
            max-width: 160px;
            overflow-wrap: anywhere;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .logout-form {
            margin: 0;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 9px 13px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(8, 122, 196, .16);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border-color: #c9e4f5;
        }

        .btn-outline:hover {
            background: #eaf6fd;
        }

        .account-link {
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .account-link:hover {
            color: var(--primary);
        }

        /* Ghim chung header và menu khi cuộn */
        .site-sticky-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* MENU: hàng riêng bên dưới header */
        .navbar {
            position: static;
            background: var(--primary-dark);
            box-shadow: 0 5px 16px rgba(20, 60, 90, .12);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 58px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .nav-links a,
        .nav-placeholder {
            display: inline-flex;
            align-items: center;
            padding: 11px 13px;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            border-radius: 7px;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, .15);
        }

        .nav-placeholder {
            color: rgba(255, 255, 255, .75);
            cursor: default;
        }

        .nav-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 15px;
            flex-wrap: wrap;
        }

        .nav-gio-hang {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-gio-hang:hover {
            color: #bcefff;
        }

        .search-placeholder {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 185px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fff;
            color: var(--muted);
            font-size: 13px;
        }

        .search-placeholder span:first-child {
            font-size: 17px;
        }

        /* FOOTER */
        .footer {
            margin-top: 65px;
            padding: 55px 0 20px;
            background: #102d46;
            color: #cbd9e5;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 35px;
        }

        .footer h3 {
            margin: 0 0 15px;
            color: white;
        }

        .footer p {
            max-width: 370px;
            font-size: 14px;
        }

        .footer a {
            display: block;
            margin: 10px 0;
            color: #cbd9e5;
            font-size: 14px;
            transition: color .2s;
        }

        .footer a:hover {
            color: #5ad7f0;
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, .12);
            padding-top: 20px;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .header-top {
                grid-template-columns: 1fr 1.5fr;
            }

            .header-cell:nth-child(3) {
                border-left: 0;
                border-top: 1px solid var(--border);
            }

            .header-cell:nth-child(4) {
                border-top: 1px solid var(--border);
            }

            .navbar-inner {
                padding: 9px 0;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-right {
                justify-content: center;
            }
        }

        @media (max-width: 600px) {
            .container {
                width: min(100% - 24px, 1180px);
            }

            .header-top {
                grid-template-columns: 1fr;
            }

            .header-cell {
                padding: 12px 6px;
            }

            .header-cell+.header-cell {
                border-left: 0;
                border-top: 1px solid var(--border);
            }

            .header-account {
                justify-content: flex-start;
            }

            .logo {
                font-size: 19px;
            }

            .nav-links a,
            .nav-placeholder {
                padding: 7px 9px;
                font-size: 12px;
            }

            .nav-right {
                width: 100%;
            }

            .search-placeholder {
                flex: 1;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }

        /* ===== TĂNG KÍCH THƯỚC GIAO DIỆN KHÁCH HÀNG ===== */

        body {
            font-size: 16px;
            line-height: 1.65;
        }

        /* Header */
        .header-top {
            min-height: 108px;
            grid-template-columns: 1.2fr 1.65fr 1fr 1.6fr;
        }

        .header-cell {
            padding: 18px 20px;
            gap: 14px;
        }

        .site-logo-image {
            width: 65px;
            height: 65px;
        }

        .logo {
            font-size: 25px;
        }

        .commitment-image {
            max-height: 82px;
        }

        .header-heading {
            font-size: 15px;
        }

        .header-description,
        .nav-user,
        .account-link {
            font-size: 14px;
        }

        .header-hotline {
            font-size: 19px;
        }

        .btn {
            padding: 11px 17px;
            font-size: 14px;
        }

        /* Thanh điều hướng */
        .navbar-inner {
            min-height: 68px;
        }

        .nav-links a,
        .nav-placeholder {
            font-size: 15px;
            padding: 13px 16px;
        }

        .nav-gio-hang {
            font-size: 15px;
        }

        .search-placeholder {
            min-width: 230px;
            padding: 11px 15px;
            font-size: 14px;
        }

        /* Footer */
        .footer h3 {
            font-size: 21px;
        }

        .footer p,
        .footer a {
            font-size: 16px;
        }

        .copyright {
            font-size: 14px;
        }

        /* Máy tính bảng */
        @media (max-width: 1050px) {
            .header-top {
                grid-template-columns: 1fr 1.5fr;
            }

            .navbar-inner {
                flex-wrap: wrap;
            }
        }

        /* Điện thoại */
        @media (max-width: 600px) {
            .container {
                width: calc(100% - 28px);
            }

            .header-top {
                grid-template-columns: 1fr;
            }

            .header-cell {
                padding: 14px 8px;
            }

            .logo {
                font-size: 22px;
            }

            .nav-links a,
            .nav-placeholder {
                font-size: 14px;
                padding: 9px 11px;
            }

            .search-placeholder {
                min-width: 0;
            }
        }

        /* Tăng kích thước thanh menu */
        .navbar-inner {
            min-height: 76px;
        }

        /* Chữ các mục menu */
        .nav-links a,
        .nav-placeholder {
            font-size: 17px;
            font-weight: 600;
            padding: 14px 17px;
        }

        /* Giỏ hàng */
        .nav-gio-hang {
            font-size: 16px;
            font-weight: 600;
        }

        /* Ô tìm kiếm */
        .search-placeholder {
            font-size: 15px;
            padding: 13px 17px;
            min-width: 240px;
        }

        /* Giữ menu phù hợp trên điện thoại */
        @media (max-width: 768px) {
            .navbar-inner {
                min-height: 65px;
            }

            .nav-links a,
            .nav-placeholder {
                font-size: 15px;
                padding: 10px 12px;
            }

            .search-placeholder {
                min-width: 0;
                font-size: 14px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="site-sticky-wrapper">
        <header class="site-header">
            <div class="container header-top">
                <div class="header-cell">
                    <a href="{{ route('trang-chu') }}" class="logo"
                        aria-label="{{ $cauHinhTrangChu?->ten_website ?: 'LÊ Gia Phát Water' }} - Trang chủ">
                        @if ($cauHinhTrangChu?->logo)
                            <img src="{{ asset('storage/' . $cauHinhTrangChu->logo) }}" alt="Logo" class="site-logo-image">
                        @else
                            <span class="logo-icon">💧</span>
                        @endif
                        <span>{{ $cauHinhTrangChu?->ten_website ?: 'LÊ Gia Phát Water' }}</span>
                    </a>
                </div>
                <div class="header-cell">
                    @if ($cauHinhTrangChu?->banner_cam_ket)
                        <img class="commitment-image" src="{{ asset('storage/' . $cauHinhTrangChu->banner_cam_ket) }}"
                            alt="Cam kết chính hãng">
                    @else
                        <span class="header-symbol" aria-hidden="true">✓</span>
                        <span class="header-heading">Cam kết hàng chính hãng</span>
                    @endif
                </div>
                <div class="header-cell">
                    <span class="header-symbol" aria-hidden="true">☎</span>
                    <div>
                        <span class="header-heading">HOTLINE</span>
                        @if ($cauHinhTrangChu?->hotline)
                            <a class="header-hotline"
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $cauHinhTrangChu->hotline) }}">{{ $cauHinhTrangChu->hotline }}</a>
                        @else
                            <span class="header-description">Đang cập nhật</span>
                        @endif
                    </div>
                </div>
                <div class="header-cell header-account">
                    @auth
                        @if (auth()->user()->coVaiTro('admin') || auth()->user()->coVaiTro('nhan_vien') || auth()->user()->coVaiTro('giao_hang'))
                            <a href="{{ route('quan-ly.trang-chu') }}" class="btn btn-outline">Quản lý</a>
                        @endif
                        <span class="nav-user">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('dang-xuat') }}" class="logout-form">
                            @csrf
                            <button class="btn btn-primary" type="submit">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('dang-nhap') }}" class="btn btn-primary">Đăng nhập</a>
                        <span class="header-description">Đăng ký: sẽ bổ sung khi có route</span>
                    @endauth
                </div>
            </div>
        </header>

        <div class="navbar">
            <div class="container navbar-inner">
                <nav class="nav-links" aria-label="Điều hướng chính">
                    <a href="{{ route('trang-chu') }}">Trang chủ</a>
                    <a href="{{ route('san-pham.index') }}">Sản phẩm</a>
                    <!-- <span class="nav-placeholder" title="Sẽ kết nối trang khuyến mãi">Khuyến mãi</span> -->
                    <a href="{{ route('tin-tuc.index') }}">Tin tức</a>
                    <a href="{{ route('trang-chu') }}#gioi-thieu">Giới thiệu</a>
                </nav>
                <div class="nav-right">
                    <a href="{{ route('khach-hang.don-hang.index') }}" class="btn btn-outline">
                        Đơn hàng của tôi
                    </a>
                    <a href="{{ route('gio-hang.index') }}" class="btn btn-outline">
                        🛒 Giỏ hàng<span class="nav-gio-hang-count"
                            data-so-luong-gio-hang>({{ array_sum(array_map('intval', session('gio_hang', []))) }})</span>
                    </a>
                    <div class="search-placeholder" aria-label="Vị trí thanh tìm kiếm, chưa kích hoạt">
                        <span aria-hidden="true">⌕</span>
                        <span>Tìm kiếm sản phẩm...</span>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- /.site-sticky-wrapper -->

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>💧 {{ $cauHinhTrangChu?->ten_website ?: 'LÊ Gia Phát Water' }}</h3>
                    <p>{{ $cauHinhTrangChu?->gioi_thieu_footer ?: 'Cung cấp nước uống đóng chai và nước bình chất lượng cho gia đình và doanh nghiệp.' }}
                    </p>
                    @if ($cauHinhTrangChu?->dia_chi)
                    <p><strong>Địa chỉ:</strong> {{ $cauHinhTrangChu->dia_chi }}</p>@endif
                    @if ($cauHinhTrangChu?->email)
                        <p><strong>Email:</strong> <a
                    href="mailto:{{ $cauHinhTrangChu->email }}">{{ $cauHinhTrangChu->email }}</a></p>@endif
                </div>
                <div>
                    <h3>Khám phá</h3>
                    <a href="{{ route('trang-chu') }}">Trang chủ</a>
                    <a href="{{ route('trang-chu') }}#san-pham">Sản phẩm</a>
                    <a href="{{ route('trang-chu') }}#gioi-thieu">Giới thiệu</a>
                </div>
                <div>
                    <h3>Hỗ trợ</h3>
                    <p>Đặt hàng trực tuyến</p>
                    <p>Giao nước tận nơi</p>
                    <p>Thu hồi vỏ bình</p>
                    @if ($cauHinhTrangChu?->hotline)
                    <p>Hotline: {{ $cauHinhTrangChu->hotline }}</p>@endif
                    @if ($cauHinhTrangChu?->facebook_url)<a href="{{ $cauHinhTrangChu->facebook_url }}" target="_blank"
                    rel="noopener noreferrer">Facebook</a>@endif
                    @if ($cauHinhTrangChu?->zalo_url)<a href="{{ $cauHinhTrangChu->zalo_url }}" target="_blank"
                    rel="noopener noreferrer">Zalo</a>@endif
                </div>
            </div>
            <div class="copyright">© {{ date('Y') }} {{ $cauHinhTrangChu?->ten_website ?: 'LÊ Gia Phát Water' }}. Hệ thống bán
                nước uống trực tuyến.</div>
        </div>
    </footer>
    @stack('scripts')
</body>

</html> 