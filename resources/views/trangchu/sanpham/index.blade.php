@extends('layouts.trangchu')

@section('title', 'Tất cả sản phẩm - Lê Gia Phát Water')

@push('styles')
    <style>
        .as-catalog-page {
            width: min(1320px, calc(100% - 48px));
            max-width: 1320px;
            margin: 0 auto;
            padding: 42px 0 80px;
            box-sizing: border-box;
        }

        .as-catalog-page *,
        .as-catalog-page *::before,
        .as-catalog-page *::after {
            box-sizing: border-box;
        }

        .as-catalog-heading {
            margin-bottom: 30px;
        }

        .as-catalog-title {
            color: #123c5a;
            font-size: clamp(28px, 3vw, 38px);
            font-weight: 800;
            line-height: 1.3;
            margin: 0 0 10px;
        }

        .as-catalog-description {
            color: #64748b;
            font-size: 16px;
            line-height: 1.6;
            margin: 0;
        }

        .as-catalog-layout {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            gap: 28px;
            align-items: start;
        }

        .as-catalog-sidebar {
            background: #fff;
            border: 1px solid #dce7f0;
            border-radius: 16px;
            padding: 22px 16px;
            box-shadow: 0 6px 20px rgba(18, 60, 90, .04);
        }

        .as-catalog-sidebar-title {
            color: #17324d;
            font-size: 19px;
            font-weight: 800;
            margin: 0 0 18px;
            padding: 0 8px 14px;
            border-bottom: 1px solid #e6edf3;
        }

        .as-catalog-categories {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .as-catalog-category {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            padding: 13px 14px;
            color: #38566b;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.5;
            transition: background .2s, color .2s;
        }

        .as-catalog-category:hover {
            background: #eef8ff;
            color: #0874b9;
        }

        .as-catalog-category.is-active {
            color: #0874b9;
            background: #e5f4ff;
            border-color: #c5e6fb;
            font-weight: 800;
        }

        .as-catalog-content {
            min-width: 0;
        }

        .as-catalog-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 17px 20px;
            margin-bottom: 24px;
            background: #fff;
            border: 1px solid #dce7f0;
            border-radius: 14px;
        }

        .as-catalog-count {
            color: #64748b;
            font-size: 15px;
            margin: 0;
        }

        .as-catalog-count strong {
            color: #0874b9;
        }

        .as-catalog-sort {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .as-catalog-sort label {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .as-catalog-sort select {
            min-width: 165px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #17324d;
            font-size: 14px;
            cursor: pointer;
        }

        .as-catalog-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .as-catalog-card {
            min-width: 0;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: transform .2s, box-shadow .2s;
        }

        .as-catalog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 55, 85, .10);
        }

        .as-catalog-image {
            position: relative;
            width: 100%;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f9ff;
            overflow: hidden;
        }

        .as-catalog-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 16px;
        }

        .as-catalog-promo-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            max-width: 72%;
            padding: 6px 10px;
            background: #e11d48;
            color: #ffffff;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.35;
            text-align: center;
            box-shadow: 0 4px 12px rgba(225, 29, 72, .22);
        }

        .as-catalog-no-image {
            font-size: 58px;
        }

        .as-catalog-body {
            padding: 18px;
        }

        .as-catalog-brand {
            display: block;
            margin-bottom: 8px;
            color: #0874b9;
            font-size: 13px;
            font-weight: 700;
        }

        .as-catalog-name {
            margin: 0 0 12px;
            color: #17324d;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.5;
            min-height: 51px;
            overflow-wrap: anywhere;
        }

        .as-catalog-detail {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 12px;
        }

        .as-catalog-price {
            color: #e05a32;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .as-catalog-cart {
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-radius: 10px;
            background: #0874b9;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .as-catalog-cart:hover {
            background: #075e97;
        }

        .as-catalog-empty {
            padding: 60px 20px;
            text-align: center;
            background: #fff;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            color: #64748b;
        }

        .as-catalog-pagination {
            margin-top: 32px;
            overflow-x: auto;
        }

        @media (max-width: 1100px) {
            .as-catalog-layout {
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 20px;
            }

            .as-catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .as-catalog-page {
                padding: 26px 0 55px;
            }

            .as-catalog-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .as-catalog-sidebar {
                padding: 18px 14px;
            }

            .as-catalog-categories {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .as-catalog-category {
                width: auto;
                padding: 10px 13px;
                font-size: 14px;
            }

            .as-catalog-toolbar {
                padding: 14px;
            }
        }

        @media (max-width: 480px) {
            .as-catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .as-catalog-image {
                height: 155px;
            }

            .as-catalog-body {
                padding: 12px;
            }

            .as-catalog-name {
                font-size: 14px;
                min-height: 42px;
            }

            .as-catalog-price {
                font-size: 17px;
            }

            .as-catalog-cart {
                font-size: 13px;
                padding: 11px 8px;
            }

            .as-catalog-sort {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* GIÁ KHUYẾN MÃI */
        .as-catalog-old-price {
            color: #94a3b8;
            font-size: 14px;
            font-weight: 500;
            text-decoration: line-through;
            margin-bottom: 3px;
        }

        .as-catalog-sale-price {
            color: #e05a32;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.4;
        }

        /* LIÊN KẾT CHI TIẾT VÀ GIÁ NHƯ THẺ TRANG CHỦ */
        .as-catalog-image-link {
            text-decoration: none;
        }

        .as-catalog-name-link {
            color: inherit;
            text-decoration: none;
        }

        .as-catalog-name-link:hover {
            color: #0874b9;
        }

        .as-catalog-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 8px;
            border-top: 1px solid #edf2f7;
            padding-top: 14px;
        }

        .as-catalog-bottom .as-catalog-price {
            margin: 0;
            min-width: 0;
            color: #e11d48;
            font-size: 20px;
            line-height: 1.3;
        }

        .as-catalog-bottom .as-catalog-old-price {
            color: #94a3b8;
            font-size: 13px;
            text-decoration: line-through;
            margin-bottom: 7px;
        }

        .as-catalog-bottom .as-catalog-sale-price {
            color: #e11d48;
            font-size: clamp(16px, 1.7vw, 23px);
            font-weight: 800;
            white-space: nowrap;
        }

        .as-catalog-saving {
            color: #16803c;
            font-size: 12px;
            font-weight: 700;
            margin-top: 6px;
            white-space: nowrap;
        }

        .as-catalog-cart-form {
            flex-shrink: 0;
        }

        .as-catalog-bottom .as-catalog-cart {
            width: auto;
            padding: 11px 12px;
            background: #e7f4ff;
            color: #0874b9;
            font-size: 13px;
            white-space: nowrap;
        }

        .as-catalog-bottom .as-catalog-cart:hover {
            background: #cdeaff;
        }

        @media (max-width: 480px) {
            .as-catalog-bottom {
                align-items: stretch;
                flex-direction: column;
            }

            .as-catalog-bottom .as-catalog-cart {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
<style>
.as-catalog-card.as-het-hang { position: relative; }
.as-catalog-card.as-het-hang > :not(.as-het-hang-overlay) { opacity: .38; filter: grayscale(75%); }
.as-het-hang-overlay { position: absolute; inset: 0; z-index: 10; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.22); cursor: not-allowed; pointer-events: auto; overflow: hidden; }
.as-het-hang-overlay span { display: block; width: max-content; max-width: 90%; padding: 9px 15px 7px; border: 5px solid #c91622; outline: 2px dashed rgba(201,22,34,.7); outline-offset: -10px; border-radius: 5px; color: #c91622; background: transparent; font-family: Georgia, 'Times New Roman', serif; font-weight: 900; font-size: clamp(21px, 3vw, 39px); line-height: 1; letter-spacing: -1.5px; text-align: center; white-space: nowrap; transform: rotate(-12deg); text-shadow: 1px 1px 0 rgba(201,22,34,.25); opacity: .91; box-shadow: 0 0 0 1px rgba(201,22,34,.25) inset; }
.as-het-hang-overlay span::after { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(105deg, transparent 0 5px, rgba(255,255,255,.65) 6px 7px, transparent 8px 13px); pointer-events: none; mix-blend-mode: screen; }
</style>

    <section class="container as-catalog-page">

        <div class="as-catalog-heading">
            <h1 class="as-catalog-title">Tất cả sản phẩm</h1>
            <p class="as-catalog-description">
                Khám phá các sản phẩm nước uống chất lượng tại Lê Gia Phát Water.
            </p>
        </div>

        <div class="as-catalog-layout">

            {{-- DANH MỤC BÊN TRÁI --}}
            <aside class="as-catalog-sidebar">
                <h2 class="as-catalog-sidebar-title">
                    Danh mục sản phẩm
                </h2>

                <nav class="as-catalog-categories" aria-label="Danh mục sản phẩm">

                    <a href="{{ route('san-pham.index', ['sap_xep' => $sapXep]) }}"
                        class="as-catalog-category {{ $danhMucId === null ? 'is-active' : '' }}">
                        <span>Tất cả sản phẩm</span>
                        <span>›</span>
                    </a>

                    @foreach ($danhMucs as $danhMuc)
                        @php $dangChon = (string) $danhMucId === (string) $danhMuc->id; @endphp
                        <a href="{{ route('san-pham.index', ['danh_muc' => $danhMuc->id, 'sap_xep' => $sapXep]) }}"
                            class="as-catalog-category {{ $dangChon ? 'is-active' : '' }}">
                            <span>{{ $danhMuc->ten_danh_muc }}</span>
                            <span>›</span>
                        </a>
                    @endforeach

                </nav>
            </aside>

            {{-- NỘI DUNG SẢN PHẨM --}}
            <div class="as-catalog-content">

                <div class="as-catalog-toolbar">
                    <p class="as-catalog-count">
                        Hiển thị
                        <strong>{{ $sanPhams->total() }}</strong>
                        sản phẩm
                    </p>

                    <form method="GET" action="{{ route('san-pham.index') }}" class="as-catalog-sort">
                        @if ($danhMucId !== null)
                            <input type="hidden" name="danh_muc" value="{{ $danhMucId }}">
                        @endif

                        <label for="as-sap-xep">
                            Sắp xếp:
                        </label>

                        <select name="sap_xep" id="as-sap-xep" onchange="this.form.submit()">
                            <option value="moi_nhat" @selected($sapXep === 'moi_nhat')>
                                Mới nhất
                            </option>

                            <option value="gia_tang" @selected($sapXep === 'gia_tang')>
                                Giá thấp đến cao
                            </option>

                            <option value="gia_giam" @selected($sapXep === 'gia_giam')>
                                Giá cao đến thấp
                            </option>

                            <option value="ten_az" @selected($sapXep === 'ten_az')>
                                Tên A - Z
                            </option>
                        </select>

                        <noscript>
                            <button type="submit">Áp dụng</button>
                        </noscript>
                    </form>
                </div>

                @if ($sanPhams->count() > 0)
                    <div class="as-catalog-grid">

                        @foreach ($sanPhams as $sanPham)
                            @php
                                $hetHang = (int) $sanPham->ton_kha_dung <= 0;
                                $thongTinKM = $thongTinKhuyenMaiSanPham[$sanPham->id] ?? [];
                                $nhanKhuyenMai = $thongTinKM['nhan'] ?? null;
                                $giaGoc = (float) $sanPham->gia_ban;
                                $giaSauGiam = (float) ($thongTinKM['gia'] ?? $giaGoc);
                                $soTienGiam = max(0, $giaGoc - $giaSauGiam);
                                $coGiamGia = $soTienGiam > 0;
                            @endphp
                            <article class="as-catalog-card {{ $hetHang ? 'as-het-hang' : '' }}">
                                @if ($hetHang)
                                    <div class="as-het-hang-overlay"><span>HET HANG</span></div>
                                @endif

                                <a href="{{ route('san-pham.show', $sanPham->id) }}" class="as-catalog-image as-catalog-image-link"
                                    aria-label="Xem chi tiết {{ $sanPham->ten_san_pham }}">
                                    @if (filled($nhanKhuyenMai))
                                        <span class="as-catalog-promo-badge">
                                            {{ $nhanKhuyenMai }}
                                        </span>
                                    @endif

                                    @if ($sanPham->hinh_anh)
                                        <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}" alt="{{ $sanPham->ten_san_pham }}"
                                            loading="lazy">
                                    @else
                                        <span class="as-catalog-no-image">💧</span>
                                    @endif
                                </a>

                                <div class="as-catalog-body">

                                    <span class="as-catalog-brand">
                                        {{ $sanPham->thuong_hieu }}
                                    </span>

                                    <h3 class="as-catalog-name">
                                        <a href="{{ route('san-pham.show', $sanPham->id) }}" class="as-catalog-name-link">
                                            {{ $sanPham->ten_san_pham }}
                                        </a>
                                    </h3>

                                    <p class="as-catalog-detail">
                                        Dung tích:
                                        {{ $sanPham->dung_tich }}
                                        {{ $sanPham->don_vi_tinh }}
                                    </p>

                                    <div class="as-catalog-bottom">
                                        <div class="as-catalog-price">
                                            @if ($coGiamGia)
                                                <div class="as-catalog-old-price">
                                                    {{ number_format($giaGoc, 0, ',', '.') }}đ
                                                </div>
                                                <div class="as-catalog-sale-price">
                                                    {{ number_format($giaSauGiam, 0, ',', '.') }}đ
                                                </div>
                                                <div class="as-catalog-saving">
                                                    Tiết kiệm {{ number_format($soTienGiam, 0, ',', '.') }}đ
                                                </div>
                                            @else
                                                <div class="as-catalog-sale-price">
                                                    {{ number_format($giaGoc, 0, ',', '.') }}đ
                                                </div>
                                            @endif
                                        </div>

                                        <form action="{{ route('gio-hang.them') }}" method="POST" class="as-catalog-cart-form">
                                            @csrf
                                            <input type="hidden" name="san_pham_id" value="{{ $sanPham->id }}">
                                            <input type="hidden" name="so_luong" value="1">
                                            <button type="submit" class="as-catalog-cart" @disabled($hetHang)>{{ $hetHang ? "Hết hàng" : "+ Giỏ hàng" }}</button>
                                        </form>
                                    </div>

                                </div>
                            </article>
                        @endforeach

                    </div>
                @else
                    <div class="as-catalog-empty">
                        <h3>Chưa có sản phẩm</h3>
                        <p>
                            Hiện chưa có sản phẩm đang kinh doanh
                            trong danh mục này.
                        </p>
                    </div>
                @endif

                {{-- PHÂN TRANG SẢN PHẨM --}}
                @if ($sanPhams->hasPages())
                    <nav class="as-catalog-pagination" aria-label="Phân trang sản phẩm">

                        {{-- Trang trước --}}
                        @if ($sanPhams->onFirstPage())
                            <span class="as-page-btn is-disabled">‹ Trước</span>
                        @else
                            <a href="{{ $sanPhams->previousPageUrl() }}" class="as-page-btn">
                                ‹ Trước
                            </a>
                        @endif

                        {{-- Danh sách số trang --}}
                        @foreach ($sanPhams->getUrlRange(1, $sanPhams->lastPage()) as $page => $url)
                            @if ($page == $sanPhams->currentPage())
                                <span class="as-page-btn is-active" aria-current="page">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="as-page-btn">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Trang sau --}}
                        @if ($sanPhams->hasMorePages())
                            <a href="{{ $sanPhams->nextPageUrl() }}" class="as-page-btn">
                                Sau ›
                            </a>
                        @else
                            <span class="as-page-btn is-disabled">Sau ›</span>
                        @endif

                    </nav>
                @endif

            </div>
        </div>
    </section>
@endsection