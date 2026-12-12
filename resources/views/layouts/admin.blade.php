<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Trang quản lý') | {{ $tenCongTy ?? 'Lê Gia Phát Water' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 330px;
            --sidebar-bg: #212631;
            --sidebar-hover: #343b4a;
            --sidebar-active: #3b4252;
            --page-bg: #f3f4f7;
            --border-color: #dfe2e8;
            --primary-color: #5856d6;
            --header-height: 76px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            color: #303846;
            font: 18px/1.55 "Segoe UI", Arial, sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* Sidebar */
        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: #fff;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: var(--header-height);
            padding: 12px 18px;
            color: #fff;
            border-bottom: 1px solid #ffffff15;
        }

        .sidebar-brand:hover {
            color: #fff;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            flex: 0 0 48px;
            width: 48px;
            height: 48px;
            overflow: hidden;
            border: 1px solid #ffffff30;
            border-radius: 10px;
            background: #ffffff12;
            color: #7cc4ff;
            font-size: 25px;
        }

        .company-logo {
            display: block;
            width: 100%;
            height: 100%;
            padding: 3px;
            object-fit: contain;
        }

        .brand-name {
            min-width: 0;
            font-size: 23px;
            font-weight: 750;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 14px 12px;
        }

        .sidebar-heading {
            margin: 25px 12px 12px;
            color: #9ba5b5;
            font-size: 15px;
            font-weight: 750;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 58px;
            margin-bottom: 4px;
            padding: 12px 14px;
            border-radius: 8px;
            color: #c7cdd8;
            font-size: 22px;
            line-height: 1.3;
            transition: background .15s, color .15s;
        }

        .sidebar-link>i:first-child {
            flex: 0 0 26px;
            width: 26px;
            text-align: center;
            font-size: 23px;
        }

        .sidebar-link:hover {
            color: #fff;
            background: var(--sidebar-hover);
        }

        .sidebar-link.active {
            color: #fff;
            background: var(--sidebar-active);
            box-shadow: inset 3px 0 0 #7b91ff;
            font-weight: 600;
        }

        .sidebar-link.disabled-link {
            opacity: .5;
            cursor: default;
        }

        .sidebar-footer {
            padding: 14px 18px;
            border-top: 1px solid #ffffff15;
            color: #aeb6c4;
            font-size: 14px;
        }

        /* Header & content */
        .admin-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            transition: margin-left .25s ease;
        }

        .admin-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: var(--header-height);
            padding: 12px 26px;
            background: #fff;
            border-bottom: 1px solid var(--border-color);
        }

        .header-left,
        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .header-title {
            font-size: 21px;
            font-weight: 650;
            line-height: 1.3;
        }

        .sidebar-toggle {
            padding: 4px;
            border: 0;
            background: transparent;
            color: #697587;
            font-size: 25px;
        }

        .header-divider {
            height: 30px;
            border-left: 1px solid var(--border-color);
        }

        .user-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e7e7ff;
            color: var(--primary-color);
            font-size: 18px;
            font-weight: 700;
        }

        .user-name {
            font-size: 17px;
            font-weight: 650;
            line-height: 1.3;
        }

        .user-role {
            color: #7e8795;
            font-size: 14px;
        }

        .admin-breadcrumb {
            padding: 14px 26px;
            border-bottom: 1px solid var(--border-color);
            background: #fff;
            color: #7d8796;
            font-size: 17px;
        }

        .admin-breadcrumb a {
            color: var(--primary-color);
        }

        .admin-content {
            min-width: 0;
            padding: 26px;
            font-size: 18px;
        }

        /* Bootstrap elements inside content: consistent 18px */
        .admin-content :is(p, span, a, label, li, td, th, .table, .card, .card-body, .card-header,
            .form-control, .form-select, .btn, input, select, textarea, button, .page-subtitle) {
            font-size: 18px;
        }

        .admin-content :is(h1, .page-title) {
            font-size: 28px;
        }

        .admin-content h2 {
            font-size: 26px;
        }

        .admin-content h3 {
            font-size: 24px;
        }

        .admin-content h4 {
            font-size: 22px;
        }

        .admin-content :is(h5, h6) {
            font-size: 20px;
        }

        .admin-content .card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            box-shadow: 0 1px 2px #19233708;
        }

        .admin-content .card-header {
            padding: 16px 20px;
            background: #fff;
            font-weight: 650;
        }

        .admin-content .card-body {
            padding: 20px;
        }

        .admin-content :is(.form-control, .form-select) {
            min-height: 46px;
            border-color: #d8dce5;
            border-radius: 7px;
        }

        .admin-content :is(.form-control, .form-select):focus {
            border-color: #9694ee;
            box-shadow: 0 0 0 .2rem #5856d61f;
        }

        .admin-content .btn {
            border-radius: 7px;
            padding: 9px 15px;
        }

        .admin-content .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .admin-content .btn-primary:hover {
            background: #4846bd;
            border-color: #4846bd;
        }

        .admin-content .table {
            --bs-table-bg: transparent;
        }

        .admin-content .table thead th {
            padding: 15px 16px;
            background: #f8f9fb;
            color: #5a6474;
            font-weight: 650;
            white-space: nowrap;
        }

        .admin-content .table tbody td {
            padding: 15px 16px;
            vertical-align: middle;
        }

        .admin-content .table-hover tbody tr:hover {
            background: #f7f8fc;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .admin-sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .admin-main {
                margin-left: 0;
            }
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1040;
                background: #0007;
            }

            .admin-header,
            .admin-breadcrumb {
                padding-left: 16px;
                padding-right: 16px;
            }

            .admin-content {
                padding: 18px 15px;
            }
        }

        @media (max-width: 575.98px) {
            :root {
                --sidebar-width: min(330px, 88vw);
            }

            .header-title,
            .user-info {
                display: none;
            }

            .admin-header {
                gap: 8px;
            }

            .admin-content {
                padding: 16px 12px;
            }
        }

        /* Ẩn thanh cuộn sidebar nhưng vẫn cuộn được */
        .sidebar-scroll {
            overflow-y: auto;
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
        }

        .sidebar-scroll::-webkit-scrollbar {
            display: none;
            /* Chrome, Edge, Safari */
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $nguoiDung = auth()->user();
        $laAdmin = $nguoiDung?->coVaiTro('admin') ?? false;
        $laNhanVien = $nguoiDung?->coVaiTro('nhan_vien') ?? false;
        $laGiaoHang = $nguoiDung?->coVaiTro('giao_hang') ?? false;
        $tenNguoiDung = $nguoiDung->name ?? 'Người dùng';
        $chuCaiDau = mb_strtoupper(mb_substr($tenNguoiDung, 0, 1));
        $vaiTroHienThi = $laAdmin ? 'Quản trị viên' : ($laNhanVien ? 'Nhân viên' : ($laGiaoHang ? 'Giao hàng' : 'Người dùng'));
        $trangDau = $laGiaoHang ? route('giao-hang.don-hang.index') : route('quan-ly.trang-chu');

        $cauHinhWebsite = \Illuminate\Support\Facades\DB::table('quanlytrangchu')
            ->select('ten_website', 'logo')->orderBy('id')->first();
        $tenCongTy = $cauHinhWebsite->ten_website ?? 'Lê Gia Phát Water';
        $duongDanLogo = $cauHinhWebsite->logo ?? null;
        $urlLogo = $duongDanLogo ? asset('storage/' . ltrim($duongDanLogo, '/')) : null;
    @endphp

    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ $trangDau }}" class="sidebar-brand">
            <span class="brand-icon">
                @if ($urlLogo)
                    <img src="{{ $urlLogo }}" alt="Logo {{ $tenCongTy }}" class="company-logo"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <i class="bi bi-droplet-half" style="display:none"></i>
                @else
                    <i class="bi bi-droplet-half"></i>
                @endif
            </span>
            <span class="brand-name" title="{{ $tenCongTy }}">{{ $tenCongTy }}</span>
        </a>

        <nav class="sidebar-scroll" aria-label="Menu theo vai trò">
            @if ($laAdmin || $laNhanVien)
                <div class="sidebar-heading" style="margin-top:5px">Tổng quan</div>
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

            @if ($laGiaoHang)
                <div class="sidebar-heading" style="margin-top:5px">Giao hàng</div>
                <a href="{{ route('giao-hang.don-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('giao-hang.don-hang.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i><span>Đơn hàng được phân công</span>
                </a>
                <div class="sidebar-link disabled-link" title="Chức năng đang phát triển">
                    <i class="bi bi-arrow-repeat"></i><span>Thu hồi vỏ bình</span>
                </div>
            @endif

            @if ($laAdmin)
                <div class="sidebar-heading">Quản trị hệ thống</div>
                <a href="{{ route('quan-ly.sepay.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.sepay.*') ? 'active' : '' }}">
                    <i class="bi bi-bank"></i><span>Đối soát SePay</span>
                </a>
                <a href="{{ route('quan-ly.tin-tuc.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tin-tuc.*', 'quan-ly.danh-muc-tin-tuc.*') ? 'active' : '' }}"><i
                        class="bi bi-newspaper"></i><span>Quản lý tin tức</span></a>
                <a href="{{ route('quan-ly.tai-khoan.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tai-khoan.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i><span>Quản lý tài khoản</span>
                </a>
                <a href="{{ route('quan-ly.nhan-vien.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.nhan-vien.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i><span>Quản lý nhân viên</span>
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

            @if ($laAdmin || $laNhanVien)
                <div class="sidebar-heading">Nghiệp vụ bán hàng</div>
                <a href="{{ route('quan-ly.danh-muc.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.danh-muc.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Quản lý danh mục</span>
                </a>
                <a href="{{ route('quan-ly.san-pham.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.san-pham.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Quản lý sản phẩm</span>
                </a>
                <a href="{{ route('quan-ly.pos.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.pos.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i><span>POS bán hàng</span>
                </a>
                <a href="{{ route('quan-ly.tra-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.tra-hang.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i><span>Quản lý trả hàng</span>
                </a>
                @if ($laAdmin)
                    <a href="{{ route('quan-ly.khuyen-mai.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.khuyen-mai.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i><span>Quản lý khuyến mãi</span>
                    </a>
                    <a href="{{ route('quan-ly.phi-giao-hang.index') }}"
                        class="sidebar-link {{ request()->routeIs('quan-ly.phi-giao-hang.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i><span>Phí giao hàng</span>
                    </a>
                @endif
                <a href="{{ route('quan-ly.don-hang.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.don-hang.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i><span>Quản lý đơn hàng</span>
                </a>
                <a href="{{ route('quan-ly.cong-no.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.cong-no.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i><span>Quản lý công nợ</span>
                </a>
                <a href="{{ route('quan-ly.ton-kho.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.ton-kho.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i><span>Quản lý tồn kho</span>
                </a>
                <a href="{{ route('quan-ly.ton-kho-vo-binh.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.ton-kho-vo-binh.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Quản lý vỏ bình</span>
                </a>
                <a href="{{ route('quan-ly.phieu-nhap.index') }}"
                    class="sidebar-link {{ request()->routeIs('quan-ly.phieu-nhap.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i><span>Quản lý nhập kho</span>
                </a>
            @endif

            <div class="sidebar-heading">Liên kết</div>
            <a href="{{ route('trang-chu') }}" class="sidebar-link">
                <i class="bi bi-shop"></i><span>Về cửa hàng</span>
                <i class="bi bi-box-arrow-up-right ms-auto" style="font-size:14px"></i>
            </a>
        </nav>
        <div class="sidebar-footer"><i class="bi bi-shield-check me-1"></i>{{ $tenCongTy }} · Hệ thống quản lý</div>
    </aside>

    <div class="admin-main">
        <header class="admin-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Đóng hoặc mở menu"
                    aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
                <div class="header-title">{{ $laGiaoHang ? 'Giao hàng' : 'Hệ thống quản lý' }} {{ $tenCongTy }}</div>
            </div>
            <div class="header-right">
                <div class="header-divider"></div>
                <div class="user-avatar">{{ $chuCaiDau }}</div>
                <div class="user-info">
                    <div class="user-name">{{ $tenNguoiDung }}</div>
                    <div class="user-role">{{ $vaiTroHienThi }}</div>
                </div>
                <form method="POST" action="{{ route('dang-xuat') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary" title="Đăng xuất">
                        <i class="bi bi-box-arrow-right"></i><span class="d-none d-lg-inline ms-1">Đăng xuất</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="admin-breadcrumb">
            <a href="{{ $trangDau }}"><i
                    class="bi bi-house-door me-1"></i>{{ $laGiaoHang ? 'Đơn được phân công' : 'Trang quản lý' }}</a>
            <i class="bi bi-chevron-right mx-2" style="font-size:11px"></i>
            <span>@yield('title', 'Tổng quan')</span>
        </div>
        <main class="admin-content">@yield('content')</main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('sidebarToggle');
            const closeMobile = () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            };
            toggle.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                    toggle.setAttribute('aria-expanded', sidebar.classList.contains('show') ? 'true' : 'false');
                } else {
                    document.body.classList.toggle('sidebar-collapsed');
                    toggle.setAttribute('aria-expanded', document.body.classList.contains('sidebar-collapsed') ? 'false' : 'true');
                }
            });
            overlay.addEventListener('click', closeMobile);
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 992) closeMobile();
            });
        });
    </script>
    @stack('scripts')
</body>

</html>