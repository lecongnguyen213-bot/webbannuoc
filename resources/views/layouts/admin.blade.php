@php
    $nguoiDung = auth()->user();

    $laAdmin = $nguoiDung?->coVaiTro('admin') ?? false;
    $laNhanVien = $nguoiDung?->coVaiTro('nhan_vien') ?? false;
    $laGiaoHang = $nguoiDung?->coVaiTro('giao_hang') ?? false;

    $tenNguoiDung = $nguoiDung->name ?? 'Người dùng';

    $chuCaiDau = mb_strtoupper(
        mb_substr($tenNguoiDung, 0, 1)
    );

    $vaiTroHienThi = $laAdmin
        ? 'Quản trị viên'
        : ($laNhanVien
            ? 'Nhân viên'
            : ($laGiaoHang ? 'Giao hàng' : 'Người dùng'));

    $trangDau = $laGiaoHang
        ? route('giao-hang.don-hang.index')
        : route('quan-ly.trang-chu');

    $cauHinhWebsite = \Illuminate\Support\Facades\DB::table('quanlytrangchu')
        ->select('ten_website', 'logo')
        ->orderBy('id')
        ->first();

    $tenCongTy = $cauHinhWebsite->ten_website ?? 'Lê Gia Phát Water';

    $duongDanLogo = $cauHinhWebsite->logo ?? null;

    $urlLogo = $duongDanLogo
        ? asset('storage/' . ltrim($duongDanLogo, '/'))
        : null;
@endphp

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Trang quản lý') | {{ $tenCongTy }}
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')

</head>

<body>

    {{-- Overlay mobile --}}

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true">
    </div>

    {{-- Sidebar --}}

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu quản lý">

        {{-- Logo website --}}

        <div class="sidebar-top">

            <a href="{{ $trangDau }}" class="sidebar-brand">

                <span class="brand-icon">

                    @if ($urlLogo)

                        <img src="{{ $urlLogo }}" alt="Logo {{ $tenCongTy }}" class="company-logo"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                        <i class="bi bi-droplet-half" style="display:none">
                        </i>

                    @else

                        <i class="bi bi-droplet-half"></i>

                    @endif

                </span>

                <span class="brand-name" title="{{ $tenCongTy }}">
                    {{ $tenCongTy }}
                </span>

            </a>

            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Đóng menu">

                <i class="bi bi-x-lg" aria-hidden="true"></i>

            </button>

        </div>

        {{-- Danh sach menu --}}

        <nav class="sidebar-scroll" aria-label="Menu theo vai trò">

            {{-- Bao cao chi danh cho Admin --}}

            @if ($laAdmin)

                <div class="sidebar-heading">
                    Tổng quan
                </div>

                <a href="{{ route('quan-ly.bao-cao.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.bao-cao.*') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart-line"></i>
                    <span>Báo cáo & Thống kê</span>

                </a>

                <a href="{{ route('quan-ly.truy-cap.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.truy-cap.*') ? 'active' : '' }}">

                    <i class="bi bi-eye"></i>
                    <span>Truy cập website</span>

                </a>

            @endif

            {{-- Nhan vien giao hang --}}

            @if ($laGiaoHang)

                <div class="sidebar-heading">
                    Giao hàng
                </div>

                <a href="{{ route('giao-hang.don-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('giao-hang.don-hang.*') ? 'active' : '' }}">

                    <i class="bi bi-truck"></i>
                    <span>Đơn hàng được phân công</span>

                </a>

                <div class="sidebar-link disabled-link" title="Chức năng đang phát triển">

                    <i class="bi bi-arrow-repeat"></i>
                    <span>Thu hồi vỏ bình</span>

                </div>

            @endif

            {{-- Quan tri he thong --}}

            @if ($laAdmin)

                <div class="sidebar-heading">
                    Quản trị hệ thống
                </div>

                <a href="{{ route('quan-ly.sepay.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.sepay.*') ? 'active' : '' }}">

                    <i class="bi bi-bank"></i>
                    <span>Đối soát SePay</span>

                </a>

                <a href="{{ route('quan-ly.tin-tuc.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tin-tuc.*', 'quan-ly.danh-muc-tin-tuc.*') ? 'active' : '' }}">

                    <i class="bi bi-newspaper"></i>
                    <span>Quản lý tin tức</span>

                </a>

                <a href="{{ route('quan-ly.tai-khoan.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tai-khoan.*') ? 'active' : '' }}">

                    <i class="bi bi-people"></i>
                    <span>Quản lý tài khoản</span>

                </a>

                <a href="{{ route('quan-ly.nhan-vien.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.nhan-vien.*') ? 'active' : '' }}">

                    <i class="bi bi-person-badge"></i>
                    <span>Quản lý nhân viên</span>

                </a>

                <a href="{{ route('quan-ly.doi_soat_giao_hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.doi_soat_giao_hang.*') ? 'active' : '' }}">

                    <i class="bi bi-cash-stack"></i>
                    <span>Đối soát tiền giao hàng</span>

                </a>

                @if (Route::has('quan-ly.trang-chu-cau-hinh.index'))

                    <a href="{{ route('quan-ly.trang-chu-cau-hinh.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.trang-chu-cau-hinh.*') ? 'active' : '' }}">

                        <i class="bi bi-window-stack"></i>
                        <span>Quản lý trang chủ</span>

                    </a>

                @endif

            @endif

            {{-- Nghiep vu ban hang --}}

            @if ($laAdmin || $laNhanVien)

                <div class="sidebar-heading">
                    Nghiệp vụ bán hàng
                </div>

                {{-- San pham va danh muc chi Admin --}}

                @if ($laAdmin)

                    <a href="{{ route('quan-ly.danh-muc.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.danh-muc.*') ? 'active' : '' }}">

                        <i class="bi bi-box-seam"></i>
                        <span>Quản lý danh mục</span>

                    </a>

                    <a href="{{ route('quan-ly.san-pham.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.san-pham.*') ? 'active' : '' }}">

                        <i class="bi bi-box-seam"></i>
                        <span>Quản lý sản phẩm</span>

                    </a>

                @endif

                {{-- POS ban hang --}}

                <a href="{{ route('quan-ly.pos.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.pos.*') ? 'active' : '' }}">

                    <i class="bi bi-receipt-cutoff"></i>
                    <span>POS bán hàng</span>

                </a>

                {{-- Quan ly tra hang --}}

                <a href="{{ route('quan-ly.tra-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tra-hang.*') ? 'active' : '' }}">

                    <i class="bi bi-arrow-return-left"></i>
                    <span>Quản lý trả hàng</span>

                </a>

                {{-- Khuyen mai va phi giao hang chi Admin --}}

                @if ($laAdmin)

                    <a href="{{ route('quan-ly.khuyen-mai.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.khuyen-mai.*') ? 'active' : '' }}">

                        <i class="bi bi-tags"></i>
                        <span>Quản lý khuyến mãi</span>

                    </a>

                    <a href="{{ route('quan-ly.phi-giao-hang.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.phi-giao-hang.*') ? 'active' : '' }}">

                        <i class="bi bi-geo-alt"></i>
                        <span>Phí giao hàng</span>

                    </a>

                @endif

                {{-- Quan ly don hang --}}

                <a href="{{ route('quan-ly.don-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.don-hang.*') ? 'active' : '' }}">

                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Quản lý đơn hàng</span>

                </a>

                {{-- Quan ly cong no --}}

                <a href="{{ route('quan-ly.cong-no.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.cong-no.*') ? 'active' : '' }}">

                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Quản lý công nợ</span>

                </a>

                {{-- Quan ly ton kho --}}

                <a href="{{ route('quan-ly.ton-kho.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.ton-kho.*') ? 'active' : '' }}">

                    <i class="bi bi-boxes"></i>
                    <span>Quản lý tồn kho</span>

                </a>

                {{-- Quan ly vo binh --}}

                <a href="{{ route('quan-ly.ton-kho-vo-binh.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.ton-kho-vo-binh.*') ? 'active' : '' }}">

                    <i class="bi bi-arrow-repeat"></i>
                    <span>Quản lý vỏ bình</span>

                </a>

                {{-- Quan ly nhap kho --}}

                <a href="{{ route('quan-ly.phieu-nhap.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.phieu-nhap.*') ? 'active' : '' }}">

                    <i class="bi bi-file-earmark-text"></i>
                    <span>Quản lý nhập kho</span>

                </a>

            @endif

            {{-- Lien ket chung --}}

            <div class="sidebar-heading">
                Liên kết
            </div>

            <a href="{{ route('trang-chu') }}" class="sidebar-link">

                <i class="bi bi-shop"></i>

                <span>Về cửa hàng</span>

                <i class="bi bi-box-arrow-up-right ms-auto sidebar-external"></i>

            </a>

        </nav>

        {{-- Footer sidebar --}}

        <div class="sidebar-footer">

            <i class="bi bi-shield-check me-1"></i>

            {{ $tenCongTy }} · Hệ thống quản lý

        </div>

    </aside>

    {{-- Noi dung chinh --}}

    <div class="admin-main">

        {{-- Header --}}

        <header class="admin-header">

            <div class="header-left">

                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Đóng hoặc mở menu"
                    aria-controls="adminSidebar" aria-expanded="false">

                    <i class="bi bi-list"></i>

                </button>

                <div class="header-title">

                    {{ $laGiaoHang ? 'Giao hàng' : 'Hệ thống quản lý' }}

                    {{ $tenCongTy }}

                </div>

            </div>

            <div class="header-right">

                <div class="header-divider"></div>

                <div class="user-avatar">
                    {{ $chuCaiDau }}
                </div>

                <div class="user-info">

                    <div class="user-name">
                        {{ $tenNguoiDung }}
                    </div>

                    <div class="user-role">
                        {{ $vaiTroHienThi }}
                    </div>

                </div>

                {{-- Dang xuat --}}

                <form method="POST" action="{{ route('dang-xuat') }}" class="m-0">

                    @csrf

                    <button type="submit" class="btn btn-outline-secondary admin-logout" title="Đăng xuất"
                        aria-label="Đăng xuất">

                        <i class="bi bi-box-arrow-right"></i>

                        <span class="d-none d-lg-inline ms-1">
                            Đăng xuất
                        </span>

                    </button>

                </form>

            </div>

        </header>

        {{-- Breadcrumb --}}

        <nav class="admin-breadcrumb" aria-label="Đường dẫn">

            <a href="{{ $trangDau }}">

                <i class="bi bi-house-door me-1"></i>

                {{ $laGiaoHang
    ? 'Đơn được phân công'
    : 'Trang quản lý' }}

            </a>

            <i class="bi bi-chevron-right" aria-hidden="true"></i>

            <span aria-current="page">

                @yield('title', 'Tổng quan')

            </span>

        </nav>

        {{-- Noi dung module --}}

        <main class="admin-content">

            @yield('content')

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script src="{{ asset('js/admin.js') }}" defer></script>

    @stack('scripts')

</body>

</html>