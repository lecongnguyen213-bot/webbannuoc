<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lê Gia Phát Water')</title>
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">

    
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
                        <div class="auth-actions">
                            <a href="{{ route('dang-nhap') }}" class="btn btn-primary">Đăng nhập</a>
                            <a href="{{ route('dang-ky') }}" class="btn btn-register">Đăng ký</a>
                        </div>
                    @endauth
                </div>
            </div>
        </header>

        <div class="navbar">
            <div class="container navbar-inner">
                <nav class="nav-links" aria-label="Điều hướng chính">
                    <a href="{{ route('trang-chu') }}" @class(['is-active' => request()->routeIs('trang-chu')]) @if (request()->routeIs('trang-chu')) aria-current="page" @endif>Trang chủ</a>
                    <a href="{{ route('san-pham.index') }}" @class(['is-active' => request()->routeIs('san-pham.*')]) @if (request()->routeIs('san-pham.*')) aria-current="page" @endif>Sản phẩm</a>
                    <!-- <span class="nav-placeholder" title="Sẽ kết nối trang khuyến mãi">Khuyến mãi</span> -->
                    <a href="{{ route('tin-tuc.index') }}" @class(['is-active' => request()->routeIs('tin-tuc.*')]) @if (request()->routeIs('tin-tuc.*')) aria-current="page" @endif>Tin tức</a>
                    <a href="{{ route('gioi-thieu') }}" @class(['is-active' => request()->routeIs('gioi-thieu')])
                        @if(request()->routeIs('gioi-thieu')) aria-current="page" @endif>
                        Giới thiệu
                    </a>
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
            <div class="copyright">© {{ date('Y') }} {{ $cauHinhTrangChu?->ten_website ?: 'LÊ Gia Phát Water' }}. Hệ
                thống bán
                nước uống trực tuyến.</div>
        </div>
    </footer>


    <button type="button" class="as-chat-btn" id="as-chat-toggle">💬 Tư vấn sản phẩm</button>

    <div class="as-chat-box" id="as-chat-box" aria-label="Chat tư vấn sản phẩm">
        <div class="as-chat-head">
            <span>Tư vấn sản phẩm</span>
            <button type="button" id="as-chat-close" aria-label="Đóng">×</button>
        </div>
        <div class="as-chat-messages" id="as-chat-messages">
            <div class="as-chat-msg bot">Xin chào! Tôi chỉ hỗ trợ tư vấn sản phẩm dựa trên dữ liệu cửa hàng.</div>
        </div>
        <form class="as-chat-form" id="as-chat-form" data-chat-url="{{ route('chat-tu-van.hoi') }}"
            data-csrf-token="{{ csrf_token() }}">
            <input type="text" id="as-chat-input" placeholder="Hỏi về sản phẩm, giá, tồn kho..." required
                autocomplete="off">
            <button type="submit">Gửi</button>
        </form>
    </div>

    <script src="{{ asset('js/storefront.js') }}" defer></script>
    @stack('scripts')
</body>

</html>