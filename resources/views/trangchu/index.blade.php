@extends('layouts.trangchu')

@section('title', 'Trang chủ - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="/css/homepage.css">
@endpush

@section('content')
<div class="home-page">

    {{-- Banner thương hiệu lấy từ Admin --}}
    @php
        $bannerThuongHieu = $cauHinhTrangChu?->banner_thuong_hieu ?? [];
    @endphp

    {{-- Hiệu ứng bong bóng nước phía sau banner --}}
    @if (count($bannerThuongHieu) > 0 || $khuyenMai)
        <div class="home-banner-zone">
            <div class="home-water-bubbles" aria-hidden="true">
                @for ($i = 0; $i < 14; $i++)
                    <span class="water-bubble"></span>
                @endfor
            </div>
    @endif

    {{-- Slideshow thương hiệu --}}
    @if (count($bannerThuongHieu) > 0)
        <section class="brand-banner-section container" aria-label="Banner thương hiệu">

            <div class="brand-slider"
                 data-brand-slider
                 tabindex="0"
                 aria-roledescription="carousel">

                @foreach ($bannerThuongHieu as $viTri => $duongDan)

                    <div class="brand-slide {{ $viTri === 0 ? 'active' : '' }}"
                         data-brand-slide
                         aria-hidden="{{ $viTri === 0 ? 'false' : 'true' }}">

                        <img src="{{ asset('storage/' . $duongDan) }}"
                             alt="Banner thương hiệu {{ $viTri + 1 }}"
                             @if ($viTri === 0)
                                 fetchpriority="high"
                             @else
                                 loading="lazy"
                             @endif>
                    </div>

                @endforeach

                @if (count($bannerThuongHieu) > 1)

                    <button type="button"
                            class="brand-arrow brand-prev"
                            data-brand-prev
                            aria-label="Banner trước">
                        ❮
                    </button>

                    <button type="button"
                            class="brand-arrow brand-next"
                            data-brand-next
                            aria-label="Banner tiếp theo">
                        ❯
                    </button>

                    <div class="brand-dots" aria-label="Chọn banner">

                        @foreach ($bannerThuongHieu as $viTri => $duongDan)

                            <button type="button"
                                    data-brand-dot="{{ $viTri }}"
                                    class="{{ $viTri === 0 ? 'active' : '' }}"
                                    aria-label="Xem banner {{ $viTri + 1 }}"
                                    aria-current="{{ $viTri === 0 ? 'true' : 'false' }}">
                            </button>

                        @endforeach

                    </div>

                @endif

            </div>

        </section>
    @endif

    {{-- Chương trình khuyến mãi --}}
    @if ($khuyenMai)

        <section class="promo-section container" id="khuyen-mai">

            <div class="section-header">
                <div>
                    <span class="section-kicker">Ưu đãi dành cho bạn</span>
                    <h2 class="section-title">Khuyến mãi đang diễn ra</h2>
                </div>
            </div>

            <div class="promo-card">

                <div class="promo-content">

                    <span class="promo-label">
                        <span class="promo-gift" aria-hidden="true">🎁</span>
                        Ưu đãi có thời hạn
                    </span>

                    <h3 class="promo-title">
                        {{ $khuyenMai->tieu_de }}
                    </h3>

                    @if ($khuyenMai->noi_dung)
                        <p class="promo-description">
                            {{ $khuyenMai->noi_dung }}
                        </p>
                    @endif

                    <div class="promo-offer">

                        @switch($khuyenMai->loai_khuyen_mai)

                            @case('tang_san_pham')

                                Mua {{ $khuyenMai->so_luong_mua }} sản phẩm, tặng
                                {{ $khuyenMai->so_luong_tang }}
                                {{ $tenQuaTang ?? 'sản phẩm' }}

                                @break

                            @case('tang_phu_kien')

                                Mua {{ $khuyenMai->so_luong_mua }} sản phẩm, tặng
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

                    <a href="#san-pham"
                       class="home-button home-button-blue">

                        Xem sản phẩm
                        <span aria-hidden="true">→</span>

                    </a>

                </div>

                <div class="promo-image">

                    @if ($khuyenMai->hinh_anh)

                        <img src="{{ asset('storage/' . $khuyenMai->hinh_anh) }}"
                             alt="{{ $khuyenMai->tieu_de }}"
                             loading="lazy">

                    @else

                        <span class="promo-placeholder" aria-hidden="true">🎁</span>

                    @endif

                </div>

            </div>

        </section>

    @endif

    {{-- Kết thúc khu vực hiệu ứng nền banner --}}
    @if (count($bannerThuongHieu) > 0 || $khuyenMai)
        </div>
    @endif

    {{-- Danh sách toàn bộ sản phẩm --}}
    <section class="home-section container" id="san-pham">

        <div class="section-header">

            <div>

                <h2 class="section-title">Danh sách sản phẩm</h2>

                <p class="section-description">
                    Lựa chọn nước uống phù hợp với nhu cầu của bạn.
                </p>

            </div>

            <a class="home-view-all" href="{{ route('san-pham.index') }}">
                Xem danh mục
                <span aria-hidden="true">→</span>
            </a>

        </div>

        <div class="product-grid">

            @forelse ($sanPhams as $sanPham)

                @php
                    $thongTin = $thongTinKhuyenMaiSanPham[$sanPham->id];
                    $gia = (float) $thongTin['gia'];
                    $giaGoc = (float) $sanPham->gia_ban;
                    $soTienGiam = max(0, $giaGoc - $gia);
                    $coGiamGia = $soTienGiam > 0;
                    $nhanKhuyenMai = $thongTin['nhan'];
                    $hetHang = (int) $sanPham->ton_kha_dung <= 0;
                @endphp

                <article class="product-card {{ $hetHang ? 'as-het-hang' : '' }}">

                    @if ($hetHang)

                        <div class="as-het-hang-overlay">
                            <span>HẾT HÀNG</span>
                        </div>

                    @endif

                    {{-- Hình ảnh sản phẩm --}}
                    <a href="{{ route('san-pham.show', $sanPham->id) }}"
                       class="product-image product-image-link"
                       aria-label="Xem chi tiết {{ $sanPham->ten_san_pham }}">

                        <span class="product-badge">
                            {{ $sanPham->co_vo_binh ? 'Nước bình' : 'Nước đóng chai' }}
                        </span>

                        @if ($nhanKhuyenMai)

                            <span class="product-promo-badge">
                                {{ $nhanKhuyenMai }}
                            </span>

                        @endif

                        @if ($sanPham->hinh_anh)

                            <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}"
                                 alt="{{ $sanPham->ten_san_pham }}"
                                 loading="lazy">

                        @else

                            <span class="product-placeholder" aria-hidden="true">
                                💧
                            </span>

                        @endif

                    </a>

                    {{-- Thông tin sản phẩm --}}
                    <div class="product-body">

                        <span class="product-brand">
                            {{ $sanPham->thuong_hieu }}
                        </span>

                        <h3 class="product-name">

                            <a href="{{ route('san-pham.show', $sanPham->id) }}"
                               class="product-name-link">

                                {{ $sanPham->ten_san_pham }}

                            </a>

                        </h3>

                        <div class="product-meta">

                            Dung tích: {{ $sanPham->dung_tich }}
                            · {{ $sanPham->don_vi_tinh }}

                        </div>

                        <div class="product-bottom">

                            {{-- Giá bán --}}
                            <div class="product-price-group">

                                @if ($coGiamGia)

                                    <span class="product-original-price">
                                        {{ number_format($giaGoc, 0, ',', '.') }}đ
                                    </span>

                                    <span class="product-discount-price">
                                        {{ number_format($gia, 0, ',', '.') }}đ
                                    </span>

                                    <span class="product-saving">
                                        Tiết kiệm
                                        {{ number_format($soTienGiam, 0, ',', '.') }}đ
                                    </span>

                                @else

                                    <span class="product-price">
                                        {{ number_format($giaGoc, 0, ',', '.') }}đ
                                    </span>

                                @endif

                            </div>

                            {{-- Form thêm vào giỏ hàng --}}
                            <form action="{{ route('gio-hang.them') }}"
                                  method="POST"
                                  class="form-them-gio-hang">

                                @csrf

                                <input type="hidden"
                                       name="san_pham_id"
                                       value="{{ $sanPham->id }}">

                                {{-- Nhập số lượng, hỗ trợ Enter --}}
                                <input type="number"
                                       name="so_luong"
                                       class="product-quantity"
                                       value="0"
                                       min="1"
                                       max="100"
                                       step="1"
                                       required
                                       inputmode="numeric"
                                       aria-label="Số lượng {{ $sanPham->ten_san_pham }}"
                                       title="Nhập số lượng (1–100)"
                                       @disabled($hetHang)>

                                <button type="submit"
                                        class="product-action"
                                        @disabled($hetHang)>

                                    {{ $hetHang ? 'Hết hàng' : '+ Giỏ hàng' }}

                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <p class="home-empty">
                    Hiện chưa có sản phẩm để hiển thị.
                </p>

            @endforelse

        </div>

    </section>

    {{-- Lợi ích và giới thiệu --}}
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
                    Cam kết nguồn nước chính hãng, giao nhanh đúng hẹn
                    và quản lý vỏ bình minh bạch.
                </p>

            </div>

        </div>

        <div class="benefits">

            <article class="benefit">

                <div class="benefit-icon" aria-hidden="true">💧</div>

                <h3>Đa dạng sản phẩm</h3>

                <p>
                    Nhiều lựa chọn nước đóng chai và nước bình
                    phù hợp với từng nhu cầu sử dụng.
                </p>

            </article>

            <article class="benefit">

                <div class="benefit-icon" aria-hidden="true">🚚</div>

                <h3>Giao hàng tận nơi</h3>

                <p>
                    Đặt hàng trực tuyến và theo dõi quá trình xử lý đơn hàng.
                </p>

            </article>

            <article class="benefit">

                <div class="benefit-icon" aria-hidden="true">♻️</div>

                <h3>Quản lý vỏ bình</h3>

                <p>
                    Hỗ trợ theo dõi vỏ bình, tiền cọc và yêu cầu thu hồi vỏ.
                </p>

            </article>

        </div>

    </section>

    {{-- Thông báo thêm giỏ hàng AJAX --}}
    <div id="thong-bao-gio-hang"
         class="gh-toast"
         role="status"
         aria-live="polite">

        <span id="bieu-tuong-thong-bao">✓</span>

        <span id="noi-dung-thong-bao">
            Đã thêm vào giỏ hàng!
        </span>

    </div>

</div>
@endsection

@push('scripts')
    <script src="/js/homepage.js" defer></script>
@endpush