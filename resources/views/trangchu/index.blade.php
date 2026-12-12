@extends('layouts.trangchu')

@section('title', 'Trang chủ - Lê Gia Phát Water')

@push('styles')
<style>
    /* SLIDESHOW THƯƠNG HIỆU */
    .brand-banner-section { padding-top: 24px; }
    .brand-slider { position: relative; width: 100%; aspect-ratio: 16 / 5; min-height: 180px; overflow: hidden; border-radius: 18px; background: #e7f5fd; box-shadow: 0 12px 30px rgba(8,116,185,.10); }
    .brand-slide { position: absolute; inset: 0; opacity: 0; visibility: hidden; transition: opacity .45s ease, visibility .45s ease; }
    .brand-slide.active { opacity: 1; visibility: visible; }
    .brand-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .brand-arrow { position: absolute; z-index: 2; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; border: 0; border-radius: 50%; background: rgba(255,255,255,.88); color: #075b98; font-size: 22px; cursor: pointer; }
    .brand-prev { left: 14px; } .brand-next { right: 14px; }
    .brand-dots { position: absolute; z-index: 2; bottom: 13px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; }
    .brand-dots button { width: 10px; height: 10px; padding: 0; border: 0; border-radius: 50%; background: rgba(255,255,255,.55); cursor: pointer; }
    .brand-dots button.active { background: #fff; width: 24px; border-radius: 8px; }
    @media (max-width: 600px) { .brand-slider { aspect-ratio: 16 / 9; min-height: 140px; } .brand-arrow { width: 32px; height: 32px; font-size: 17px; } }
    @media (prefers-reduced-motion: reduce) { .brand-slide { transition: none; } }

    /* HERO BANNER */

    .hero {
        background:
            radial-gradient(circle at 85% 20%,
                rgba(255,255,255,.25), transparent 35%),
            linear-gradient(125deg, #0874b9, #08a6d2);
        color: white;
        overflow: hidden;
    }

    .hero-inner {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        align-items: center;
        gap: 50px;
        min-height: 430px;
        padding-top: 55px;
        padding-bottom: 55px;
    }

    .hero-label {
        display: inline-block;
        padding: 8px 14px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
    }

    .hero h1 {
        font-size: clamp(34px, 4vw, 55px);
        line-height: 1.2;
        letter-spacing: -1.5px;
        margin: 22px 0;
    }

    .hero p {
        color: #e0f6ff;
        max-width: 500px;
        font-size: 16px;
    }

    .hero-button {
        display: inline-block;
        margin-top: 20px;
        padding: 14px 25px;
        background: white;
        color: #0874b9;
        border-radius: 10px;
        font-weight: bold;
        transition: transform .25s, box-shadow .25s;
    }

    .hero-button:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,.16);
    }

    .hero-visual {
        display: grid;
        place-items: center;
        min-height: 300px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.09);
        box-shadow: 0 20px 50px rgba(0,0,0,.1);
    }

    .hero-visual span {
        font-size: 125px;
        filter: drop-shadow(0 15px 20px rgba(0,0,0,.1));
    }

    /* SECTIONS */

    .section {
        padding-top: 75px;
    }

    .section-header {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
    }

    .section-kicker {
        color: #087ac4;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 2px;
        font-weight: bold;
    }

    .section-title {
        margin: 8px 0;
        font-size: clamp(25px, 3vw, 34px);
        letter-spacing: -.8px;
    }

    .section-description {
        color: #718296;
        margin: 0;
    }

    /* PRODUCT GRID */

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .product-card {
        background: white;
        border: 1px solid #e4edf5;
        border-radius: 18px;
        overflow: hidden;
        transition:
            transform .3s ease,
            box-shadow .3s ease,
            border-color .3s ease;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 35px rgba(17, 80, 120, .12);
        border-color: #a6d9f2;
    }

    .product-image {
        position: relative;
        height: 205px;
        background: linear-gradient(145deg, #eaf7ff, #d9f0fb);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image-link {
        text-decoration: none;
        color: inherit;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 15px;
        transition: transform .35s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.07);
    }

    .product-placeholder {
        font-size: 75px;
        transition: transform .35s ease;
    }

    .product-card:hover .product-placeholder {
        transform: scale(1.12) rotate(-5deg);
    }

    .product-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 11px;
        background: white;
        color: #0874b9;
        border-radius: 30px;
        font-size: 11px;
        font-weight: bold;
        box-shadow: 0 3px 10px rgba(0,0,0,.06);
    }

    .product-body {
        padding: 19px;
    }

    .product-brand {
        font-size: 12px;
        color: #087ac4;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .product-name {
        margin: 8px 0;
        font-size: 16px;
        min-height: 48px;
        line-height: 1.5;
    }

    .product-name-link {
        color: inherit;
        text-decoration: none;
        transition: color .2s ease;
    }

    .product-name-link:hover {
        color: #0874b9;
    }

    .product-meta {
        color: #718296;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .product-bottom {
        padding-top: 15px;
        border-top: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .product-price {
        color: #e05a32;
        font-size: 19px;
        font-weight: 800;
        white-space: nowrap;
    }

    .product-action {
        padding: 9px 13px;
        border-radius: 9px;
        background: #e7f4fc;
        color: #0874b9;
        font-size: 12px;
        font-weight: bold;
    }

    /* GIỚI THIỆU - LỢI ÍCH NỔI BẬT */

    .benefits-section {
        padding-top: 85px;
    }

    .benefits {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .benefit {
        position: relative;
        background: linear-gradient(180deg, #ffffff 0%, #f7fcff 100%);
        border: 1px solid #dbeefa;
        border-radius: 22px;
        padding: 30px 28px;
        box-shadow: 0 10px 28px rgba(8, 116, 185, .05);
        transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
    }

    .benefit::before {
        content: "";
        position: absolute;
        top: 0;
        left: 28px;
        right: 28px;
        height: 3px;
        border-radius: 0 0 8px 8px;
        background: linear-gradient(90deg, #0874b9, #08a6d2);
        opacity: .75;
        transition: opacity .28s ease;
    }

    .benefit:hover {
        transform: translateY(-6px);
        border-color: #9dd4f0;
        box-shadow: 0 18px 38px rgba(8, 116, 185, .12);
    }

    .benefit:hover::before {
        opacity: 1;
    }

    .benefit-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .benefit-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: linear-gradient(135deg, #e0f3fe, #c9ebfc);
        border: 1px solid #b9e2f8;
        display: grid;
        place-items: center;
        font-size: 26px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .8);
    }

    .benefit-tag {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #0874b9;
        background: #edf7fd;
        padding: 6px 11px;
        border-radius: 999px;
    }

    .benefit h3 {
        margin: 0 0 10px;
        font-size: 21px;
        font-weight: 700;
        color: #123d63;
        line-height: 1.35;
    }

    .benefit p {
        margin: 0;
        color: #5b7086;
        font-size: 15.5px;
        line-height: 1.65;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {
        .product-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 800px) {
        .hero-inner {
            grid-template-columns: 1fr;
        }

        .hero-visual {
            min-height: 200px;
        }

        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .benefits {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .benefit {
            padding: 24px 22px;
        }
    }

    @media (max-width: 520px) {
        .product-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            align-items: start;
            flex-direction: column;
        }

        .hero-visual span {
            font-size: 85px;
        }
    }
    
/* KHU VỰC KHUYẾN MÃI */

.promo-section {
    padding-top: 55px;
}

.promo-card {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(120deg, #e8f7ff, #ffffff);
    border: 1px solid #cde9f9;
    box-shadow: 0 12px 35px rgba(8, 116, 185, .09);
    transition: transform .3s ease, box-shadow .3s ease;
}

.promo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 42px rgba(8, 116, 185, .14);
}

.promo-content {
    padding: 42px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.promo-label {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    padding: 9px 15px;
    border-radius: 30px;
    background: #dbeafe;
    color: #075985;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 18px;
}

.promo-title {
    margin: 0 0 14px;
    color: #123d63;
    font-size: clamp(26px, 3vw, 36px);
    line-height: 1.25;
}

.promo-description {
    margin: 0 0 20px;
    color: #52677b;
    font-size: 16px;
    line-height: 1.75;
    white-space: pre-line;
}

.promo-offer {
    padding: 15px 18px;
    background: white;
    border-left: 4px solid #0284c7;
    border-radius: 10px;
    color: #075985;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.6;
}

.promo-details {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 18px;
    color: #64748b;
    font-size: 14px;
}

.promo-image {
    min-height: 320px;
    background: linear-gradient(135deg, #b8e6fa, #dff5ff);
    display: flex;
    align-items: center;
    justify-content: center;
}

.promo-image img {
    display: block;
    width: 100%;
    height: 100%;
    max-height: 460px;
    object-fit: cover;
}

.promo-placeholder {
    font-size: 110px;
    filter: drop-shadow(0 15px 18px rgba(0, 80, 130, .12));
}

.promo-button {
    display: inline-block;
    align-self: flex-start;
    margin-top: 24px;
    padding: 13px 22px;
    border-radius: 10px;
    background: #0284c7;
    color: white;
    text-decoration: none;
    font-size: 16px;
    font-weight: 700;
    transition: background .25s, transform .25s;
}

.promo-button:hover {
    background: #0369a1;
    transform: translateY(-3px);
}

@media (max-width: 800px) {
    .promo-card {
        grid-template-columns: 1fr;
    }

    .promo-content {
        padding: 28px;
    }

    .promo-image {
        min-height: 220px;
    }

    .promo-image img {
        max-height: 300px;
    }
}

@media (max-width: 520px) {
    .promo-content {
        padding: 22px;
    }

    .promo-title {
        font-size: 26px;
    }

    .promo-placeholder {
        font-size: 75px;
    }
}

/* HIỂN THỊ KHUYẾN MÃI TRÊN THẺ SẢN PHẨM */

.product-promo-badge {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 2;
    max-width: 65%;
    padding: 8px 11px;
    background: #e11d48;
    color: #ffffff;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    text-align: center;
    box-shadow: 0 5px 15px rgba(225, 29, 72, .2);
}

.product-price-group {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}

.product-original-price {
    font-size: 13px;
    color: #94a3b8;
    text-decoration: line-through;
}

.product-discount-price {
    color: #e11d48;
    font-size: 21px;
    font-weight: 800;
    white-space: nowrap;
}

.product-saving {
    color: #15803d;
    font-size: 12px;
    font-weight: 600;
}

.product-bottom {
    align-items: flex-end;
}

@media (max-width: 520px) {
    .product-promo-badge {
        font-size: 11px;
        padding: 7px 9px;
    }
}

.product-action {
    border: none;
    cursor: pointer;
    font-family: inherit;
    transition: background .25s, transform .25s;
}

.product-action:hover {
    background: #ccecff;
    transform: translateY(-2px);
}

/* THÔNG BÁO THÊM GIỎ HÀNG */

.gh-toast {
    position: fixed;
    top: 90px;
    right: 24px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: min(380px, calc(100vw - 32px));
    padding: 16px 20px;
    border-radius: 13px;
    background: #ffffff;
    border: 1px solid #bbf7d0;
    border-left: 5px solid #16a34a;
    color: #166534;
    box-shadow: 0 15px 35px rgba(15, 76, 120, .18);
    font-size: 16px;
    font-weight: 700;
    opacity: 0;
    visibility: hidden;
    transform: translateX(30px);
    transition: opacity .25s, transform .25s, visibility .25s;
    pointer-events: none;
}

.gh-toast.hien {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.gh-toast.loi {
    border-color: #fecdd3;
    border-left-color: #e11d48;
    color: #be123c;
}

.product-action:disabled {
    opacity: .65;
    cursor: wait;
}

@media (max-width: 520px) {
    .gh-toast {
        top: 75px;
        right: 16px;
        left: 16px;
        max-width: none;
    }
}

/* ===== ĐIỀU CHỈNH KÍCH THƯỚC TRANG CHỦ ===== */

/* Banner thương hiệu */
.brand-banner-section {
    padding-top: 30px;
}

.brand-slider {
    aspect-ratio: 16 / 5;
    border-radius: 20px;
}

.brand-arrow {
    width: 50px;
    height: 50px;
    font-size: 26px;
}

/* Khoảng cách các khu vực */
.section {
    padding-top: 85px;
}

.section-kicker {
    font-size: 14px;
    letter-spacing: 1.6px;
}

.section-title {
    font-size: clamp(30px, 3vw, 40px);
}

.section-description {
    font-size: 17px;
}

.section-header {
    margin-bottom: 34px;
}

/* Lưới sản phẩm */
.product-grid {
    gap: 24px;
}

.product-card {
    border-radius: 20px;
}

.product-image {
    height: 255px;
}

.product-image img {
    padding: 20px;
}

.product-placeholder {
    font-size: 90px;
}

.product-body {
    padding: 23px;
}

.product-brand {
    font-size: 14px;
}

.product-name {
    font-size: 19px;
    line-height: 1.45;
    min-height: 55px;
}

.product-meta {
    font-size: 15px;
}

.product-badge {
    font-size: 13px;
    padding: 8px 12px;
}

.product-promo-badge {
    font-size: 13px;
}

.product-price {
    font-size: 23px;
}

.product-original-price {
    font-size: 15px;
}

.product-discount-price {
    font-size: 24px;
}

.product-saving {
    font-size: 14px;
}

.product-action {
    padding: 12px 15px;
    font-size: 14px;
    white-space: nowrap;
}

/* Khuyến mãi */
.promo-section {
    padding-top: 65px;
}

.promo-title {
    font-size: clamp(30px, 3vw, 40px);
}

.promo-description {
    font-size: 17px;
}

/* Responsive */
@media (max-width: 1100px) {
    .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-image {
        height: 220px;
    }
}
@media (max-width: 520px) {
    .product-grid {
        grid-template-columns: 1fr;
    }

    .product-image {
        height: 260px;
    }

    .brand-slider {
        aspect-ratio: 16 / 9;
    }

    .brand-arrow {
        width: 36px;
        height: 36px;
        font-size: 19px;
    }

    .section {
        padding-top: 55px;
    }

    .section-title {
        font-size: 29px;
    }
}

</style>
@endpush

@section('content')

    {{-- SLIDESHOW BANNER THƯƠNG HIỆU TỪ ADMIN --}}
    @php
        $bannerThuongHieu = $cauHinhTrangChu?->banner_thuong_hieu ?? [];
    @endphp
    @if (count($bannerThuongHieu) > 0)
        <section class="brand-banner-section container" aria-label="Banner thương hiệu">
            <div class="brand-slider" data-brand-slider tabindex="0" aria-roledescription="carousel">
                @foreach ($bannerThuongHieu as $viTri => $duongDan)
                    <div class="brand-slide {{ $viTri === 0 ? 'active' : '' }}" data-brand-slide aria-hidden="{{ $viTri === 0 ? 'false' : 'true' }}">
                        <img src="{{ asset('storage/' . $duongDan) }}" alt="Banner thương hiệu {{ $viTri + 1 }}" {{ $viTri > 0 ? 'loading=lazy' : '' }}>
                    </div>
                @endforeach
                @if (count($bannerThuongHieu) > 1)
                    <button type="button" class="brand-arrow brand-prev" data-brand-prev aria-label="Banner trước">&#10094;</button>
                    <button type="button" class="brand-arrow brand-next" data-brand-next aria-label="Banner tiếp theo">&#10095;</button>
                    <div class="brand-dots" aria-label="Chọn banner">
                        @foreach ($bannerThuongHieu as $viTri => $duongDan)
                            <button type="button" data-brand-dot="{{ $viTri }}" class="{{ $viTri === 0 ? 'active' : '' }}" aria-label="Xem banner {{ $viTri + 1 }}" aria-current="{{ $viTri === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @else
        {{-- Chưa tải banner: giữ nội dung giới thiệu để trang chủ không bị trống --}}
        <section class="hero"><div class="container hero-inner">
            <div><span class="hero-label">💧 Nước sạch mỗi ngày</span>
                <h1>Nguồn nước tinh khiết<br>Cho cuộc sống khỏe mạnh</h1>
                <p>Khám phá các sản phẩm nước uống đóng chai và nước bình phù hợp với gia đình, văn phòng và doanh nghiệp.</p>
                <a href="#san-pham" class="hero-button">Khám phá sản phẩm →</a>
            </div><div class="hero-visual" aria-hidden="true"><span>💧</span></div>
        </div></section>
    @endif

    {{-- BANNER CHƯƠNG TRÌNH KHUYẾN MÃI: ảnh do admin quản lý trong bảng khuyenmai --}}
    @if ($khuyenMai)
        <section class="promo-section container" id="khuyen-mai">

            <div class="section-header">
                <div>
                    <span class="section-kicker">
                        Ưu đãi dành cho bạn
                    </span>

                    <h2 class="section-title">
                        Khuyến mãi đang diễn ra
                    </h2>

                    <p class="section-description">
                        Banner ưu đãi được cập nhật từ trang quản trị Lê Gia Phát Water.
                    </p>
                </div>
            </div>

            <div class="promo-card">

                <div class="promo-content">

                    <span class="promo-label">
                        🎁 Ưu đãi có thời hạn
                    </span>

                    <h3 class="promo-title">
                        {{ $khuyenMai->tieu_de }}
                    </h3>

                    @if ($khuyenMai->noi_dung)
                        <p class="promo-description">{{ $khuyenMai->noi_dung }}</p>
                    @endif

                    <div class="promo-offer">

                        @switch($khuyenMai->loai_khuyen_mai)

                            @case('tang_san_pham')
                                Mua {{ $khuyenMai->so_luong_mua }}
                                sản phẩm, tặng
                                {{ $khuyenMai->so_luong_tang }}
                                {{ $tenQuaTang ?? 'sản phẩm' }}
                                @break

                            @case('tang_phu_kien')
                                Mua {{ $khuyenMai->so_luong_mua }}
                                sản phẩm, tặng
                                {{ $khuyenMai->so_luong_tang }}
                                {{ $tenQuaTang ?? 'phụ kiện' }}
                                @break

                            @case('giam_phan_tram')
                                Giảm
                                {{ number_format($khuyenMai->phan_tram_giam, 2, ',', '.') }}%
                                giá sản phẩm
                                @break

                            @case('mien_phi_ship')
                                Mua từ {{ $khuyenMai->so_luong_mua }}
                                sản phẩm để được miễn phí giao hàng
                                @break

                        @endswitch

                    </div>

                    <div class="promo-details">
                        <span>
                            <strong>Áp dụng cho:</strong>
                            {{ $tenPhamVi }}
                        </span>

                        <span>
                            <strong>Thời gian:</strong>
                            {{ \Carbon\Carbon::parse($khuyenMai->ngay_bat_dau)->format('d/m/Y H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($khuyenMai->ngay_ket_thuc)->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <a href="#san-pham" class="promo-button">
                        Xem sản phẩm →
                    </a>

                </div>

                <div class="promo-image">
                    @if ($khuyenMai->hinh_anh)
                        <img
                            src="{{ asset('storage/' . $khuyenMai->hinh_anh) }}"
                            alt="{{ $khuyenMai->tieu_de }}"
                            loading="lazy"
                        >
                    @else
                        <span class="promo-placeholder" aria-hidden="true">
                            🎁
                        </span>
                    @endif

                </div>

            </div>
        </section>
    @endif

    {{-- DANH SÁCH 8 SẢN PHẨM (chờ controller chọn theo doanh số) --}}
    <section class="section container" id="san-pham">

        <div class="section-header">
            <div>
                <span class="section-kicker">
                    Sản phẩm của chúng tôi
                </span>

                <h2 class="section-title">
                    Các sản phẩm nổi bật
                </h2>

                <p class="section-description">
                    Lựa chọn nước uống phù hợp với nhu cầu của bạn.
                </p>
            </div>
        </div>

        
<style>
.product-card.as-het-hang { position: relative; }
.product-card.as-het-hang > :not(.as-het-hang-overlay) { opacity: .20; filter: grayscale(75%); }
.as-het-hang-overlay { position: absolute; inset: 0; z-index: 10; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.22); cursor: not-allowed; pointer-events: auto; overflow: hidden; }
.as-het-hang-overlay span { display: block; width: max-content; max-width: 90%; padding: 9px 15px 7px; border: 5px solid #c91622; outline: 2px dashed rgba(201,22,34,.7); outline-offset: -10px; border-radius: 5px; color: #c91622; background: transparent; font-family: Georgia, 'Times New Roman', serif; font-weight: 900; font-size: clamp(21px, 3vw, 39px); line-height: 1; letter-spacing: -1.5px; text-align: center; white-space: nowrap; transform: rotate(-12deg); text-shadow: 1px 1px 0 rgba(201,22,34,.25); opacity: .91; box-shadow: 0 0 0 1px rgba(201,22,34,.25) inset; }
.as-het-hang-overlay span::after { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(105deg, transparent 0 5px, rgba(255,255,255,.65) 6px 7px, transparent 8px 13px); pointer-events: none; mix-blend-mode: screen; }

</style>
<div class="product-grid">

           
@forelse ($sanPhams->take(8) as $sanPham)

    @php
        $thongTin = $thongTinKhuyenMaiSanPham[$sanPham->id];

        $gia = (float) $thongTin['gia'];

    $giaGoc = (float) $sanPham->gia_ban;

    $soTienGiam = max(0, $giaGoc - $gia);

    $coGiamGia = $soTienGiam > 0;

    $nhanKhuyenMai = $thongTin['nhan'];
    @endphp

    @php $hetHang = (int) $sanPham->ton_kha_dung <= 0; @endphp
    <article class="product-card {{ $hetHang ? 'as-het-hang' : '' }}">
        @if ($hetHang)
            <div class="as-het-hang-overlay"><span>HET HANG</span></div>
        @endif

        <a href="{{ route('san-pham.show', $sanPham->id) }}"
           class="product-image product-image-link"
           aria-label="Xem chi tiết {{ $sanPham->ten_san_pham }}">
            {{-- Nhãn khuyến mãi --}}
            @if ($nhanKhuyenMai)
                <span class="product-promo-badge">
                    {{ $nhanKhuyenMai }}
                </span>
            @endif
            @if ($sanPham->co_vo_binh)
                <span class="product-badge">
                    Nước bình
                </span>
            @else
                <span class="product-badge">
                    Nước đóng chai
                </span>
            @endif

            @if ($sanPham->hinh_anh)
                <img
                    src="{{ asset('storage/' . $sanPham->hinh_anh) }}"
                    alt="{{ $sanPham->ten_san_pham }}"
                    loading="lazy"
                >
            @else
                <span
                    class="product-placeholder"
                    aria-hidden="true"
                >
                    💧
                </span>
            @endif
        </a>
  <div class="product-body">

    <span class="product-brand">
        {{ $sanPham->thuong_hieu }}
    </span>

    <h3 class="product-name">
        <a href="{{ route('san-pham.show', $sanPham->id) }}" class="product-name-link">
            {{ $sanPham->ten_san_pham }}
        </a>
    </h3>

            <div class="product-meta">
                Dung tích: {{ $sanPham->dung_tich }}
                · {{ $sanPham->don_vi_tinh }}
            </div>

            <div class="product-bottom">

                
<div class="product-price-group">

    @if ($coGiamGia)

        {{-- Giá gốc --}}
        <span class="product-original-price">
            {{ number_format($giaGoc, 0, ',', '.') }}đ
        </span>

        {{-- Giá sau khuyến mãi --}}
        <span class="product-discount-price">
            {{ number_format($gia, 0, ',', '.') }}đ
        </span>

        {{-- Số tiền tiết kiệm --}}
        <span class="product-saving">
            Tiết kiệm
            {{ number_format($soTienGiam, 0, ',', '.') }}đ
        </span>

    @else

        {{-- Giá bán bình thường --}}
        <span class="product-price">
            {{ number_format($giaGoc, 0, ',', '.') }}đ
        </span>

    @endif

</div>


                

<form
    action="{{ route('gio-hang.them') }}"
    method="POST"
    class="form-them-gio-hang"
>
    @csrf

    <input
        type="hidden"
        name="san_pham_id"
        value="{{ $sanPham->id }}"
    >

    <input
        type="hidden"
        name="so_luong"
        value="1"
    >

    <button type="submit" class="product-action" @disabled($hetHang)>
        {{ $hetHang ? "Hết hàng" : "+ Giỏ hàng" }}
    </button>
</form>



            </div>

        </div>

    </article>

@empty

    <p>Hiện chưa có sản phẩm để hiển thị.</p>

@endforelse


        </div>
    </section>

    {{-- GIỚI THIỆU --}}
    <section class="benefits-section container" id="gioi-thieu">

        <div class="section-header">
            <div>
                <span class="section-kicker">
                    Vì sao chọn chúng tôi?
                </span>

                <h2 class="section-title">
                    Nước uống tiện lợi cho mọi nhà
                </h2>

                <p class="section-description">
                    Cam kết nguồn nước chính hãng, giao nhanh đúng hẹn và quản lý vỏ bình minh bạch.
                </p>
            </div>
        </div>

        <div class="benefits">

            <div class="benefit">
                <div class="benefit-top">
                    <div class="benefit-icon" aria-hidden="true">💧</div>
                    <span class="benefit-tag">Chất lượng</span>
                </div>
                <h3>Đa dạng sản phẩm</h3>
                <p>
                    Nhiều lựa chọn nước đóng chai và nước bình
                    phù hợp với từng nhu cầu sử dụng.
                </p>
            </div>

            <div class="benefit">
                <div class="benefit-top">
                    <div class="benefit-icon" aria-hidden="true">🚚</div>
                    <span class="benefit-tag">Nhanh chóng</span>
                </div>
                <h3>Giao hàng tận nơi</h3>
                <p>
                    Đặt hàng trực tuyến và theo dõi
                    quá trình xử lý đơn hàng.
                </p>
            </div>

            <div class="benefit">
                <div class="benefit-top">
                    <div class="benefit-icon" aria-hidden="true">♻️</div>
                    <span class="benefit-tag">Minh bạch</span>
                </div>
                <h3>Quản lý vỏ bình</h3>
                <p>
                    Hỗ trợ theo dõi vỏ bình, tiền cọc
                    và yêu cầu thu hồi vỏ.
                </p>
            </div>

        </div>
    </section>

{{-- THÔNG BÁO THÊM VÀO GIỎ HÀNG --}}
<div
    id="thong-bao-gio-hang"
    class="gh-toast"
    role="status"
    aria-live="polite"
>
    <span id="bieu-tuong-thong-bao">✓</span>
    <span id="noi-dung-thong-bao">
        Đã thêm vào giỏ hàng!
    </span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cacForm = document.querySelectorAll('.form-them-gio-hang');

    const toast = document.getElementById('thong-bao-gio-hang');
    const noiDung = document.getElementById('noi-dung-thong-bao');
    const bieuTuong = document.getElementById('bieu-tuong-thong-bao');

    let boDemThongBao;

    function hienThongBao(thongBao, laLoi = false) {
        clearTimeout(boDemThongBao);

        noiDung.textContent = thongBao;
        bieuTuong.textContent = laLoi ? '!' : '✓';

        toast.classList.toggle('loi', laLoi);
        toast.classList.add('hien');

        boDemThongBao = setTimeout(function () {
            toast.classList.remove('hien');
        }, 3000);
    }

    cacForm.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const nutThem = form.querySelector('button[type="submit"]');

            if (nutThem.disabled) {
                return;
            }

            nutThem.disabled = true;

            try {
                const phanHoi = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                const duLieu = await phanHoi.json();

                if (!phanHoi.ok || !duLieu.thanh_cong) {
                    let thongBaoLoi = duLieu.thong_bao
                        || duLieu.message
                        || 'Không thể thêm sản phẩm vào giỏ hàng.';

                    hienThongBao(thongBaoLoi, true);
                    return;
                }

                hienThongBao(duLieu.thong_bao);

                // Cập nhật số lượng trên biểu tượng giỏ hàng.
                document.querySelectorAll('[data-so-luong-gio-hang]')
                    .forEach(function (phanTu) {
                        phanTu.textContent = duLieu.tong_so_luong;
                    });

            } catch (loi) {
                hienThongBao(
                    'Có lỗi kết nối. Vui lòng thử lại.',
                    true
                );
            } finally {
                nutThem.disabled = false;
            }
        });
    });
});
</script>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('[data-brand-slider]');
    if (!slider) return;
    const slides = Array.from(slider.querySelectorAll('[data-brand-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-brand-dot]'));
    if (slides.length < 2) return;
    let current = 0;
    let timer = null;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === current);
            slide.setAttribute('aria-hidden', i === current ? 'false' : 'true');
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
            dot.setAttribute('aria-current', i === current ? 'true' : 'false');
        });
    }
    function stop() { if (timer !== null) { clearInterval(timer); timer = null; } }
    function start() {
        stop();
        if (!reducedMotion && !document.hidden) timer = setInterval(() => show(current + 1), 5000);
    }
    slider.querySelector('[data-brand-prev]')?.addEventListener('click', () => { show(current - 1); start(); });
    slider.querySelector('[data-brand-next]')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', (event) => { if (!slider.contains(event.relatedTarget)) start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
});
</script>
@endpush