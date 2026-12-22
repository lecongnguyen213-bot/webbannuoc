@extends('layouts.trangchu')

@section('title', 'Tất cả sản phẩm - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="/css/homepage.css">
        <link rel="stylesheet" href="/css/danhsachsanpham.css">
@endpush

@section('content')

    <section class="container danhsachsanpham">

        {{-- Tieu de danh sach --}}
        <header class="tieudedanhsach">

            <div>
                <nav class="duongdan" aria-label="Đường dẫn">

                    <a href="{{ route('trang-chu') }}">Trang chủ</a>

                    <span aria-hidden="true">›</span>

                    <span aria-current="page">Sản phẩm</span>

                </nav>

                <h1 class="section-title">Tất cả sản phẩm</h1>
            </div>

            <span class="tongsoluong">
                {{ $sanPhams->total() }} sản phẩm
            </span>

        </header>

        <div class="bocucdanhsach">

            {{-- Danh muc ben trai --}}
            <aside class="khungdanhmuc">

                <h2>Danh mục sản phẩm</h2>

                <nav class="danhmuc" aria-label="Danh mục sản phẩm">

                    <a href="{{ route('san-pham.index', ['sap_xep' => $sapXep]) }}"
                       class="mucdanhmuc {{ $danhMucId === null ? 'dangchon' : '' }}"
                       @if ($danhMucId === null) aria-current="page" @endif>

                        <span>Tất cả sản phẩm</span>
                        <span aria-hidden="true">›</span>

                    </a>

                    @foreach ($danhMucs as $danhMuc)

                                        @php
                                            $dangChon = (string) $danhMucId === (string) $danhMuc->id;
                                        @endphp

                                        <a href="{{ route('san-pham.index', [
                            'danh_muc' => $danhMuc->id,
                            'sap_xep' => $sapXep
                        ]) }}"
                                           class="mucdanhmuc {{ $dangChon ? 'dangchon' : '' }}"
                                           @if ($dangChon) aria-current="page" @endif>

                                            <span>{{ $danhMuc->ten_danh_muc }}</span>

                                            <span aria-hidden="true">›</span>

                                        </a>

                    @endforeach

                </nav>

            </aside>

            {{-- Noi dung danh sach --}}
            <div class="noidungdanhsach">

                {{-- Thanh cong cu va sap xep --}}
                <div class="thanhcongcu">

                    <p class="soluonghienthi">

                        @if ($sanPhams->count())

                            Hiển thị

                            <strong>
                                {{ $sanPhams->firstItem() }}–{{ $sanPhams->lastItem() }}
                            </strong>

                            / {{ $sanPhams->total() }} sản phẩm

                        @else

                            0 sản phẩm

                        @endif

                    </p>

                    <form method="GET"
                          action="{{ route('san-pham.index') }}"
                          class="sapxep">

                        @if ($danhMucId !== null)

                            <input type="hidden"
                                   name="danh_muc"
                                   value="{{ $danhMucId }}">

                        @endif

                        <label for="sapxep">Sắp xếp:</label>

                        <select name="sap_xep"
                                id="sapxep"
                                onchange="this.form.submit()">

                            <option value="moi_nhat"
                                    @selected($sapXep === 'moi_nhat')>
                                Mới nhất
                            </option>

                            <option value="gia_tang"
                                    @selected($sapXep === 'gia_tang')>
                                Giá thấp đến cao
                            </option>

                            <option value="gia_giam"
                                    @selected($sapXep === 'gia_giam')>
                                Giá cao đến thấp
                            </option>

                            <option value="ten_az"
                                    @selected($sapXep === 'ten_az')>
                                Tên A - Z
                            </option>

                        </select>

                        <noscript>
                            <button type="submit">Áp dụng</button>
                        </noscript>

                    </form>

                </div>

                {{-- Danh sach the san pham --}}
                <div class="product-grid">

                    @forelse ($sanPhams as $sanPham)

                        @php
                            $hetHang = (int) $sanPham->ton_kha_dung <= 0;

                            $thongTinKM = $thongTinKhuyenMaiSanPham[$sanPham->id] ?? [];

                            $nhanKhuyenMai = $thongTinKM['nhan'] ?? null;

                            $giaGoc = (float) $sanPham->gia_ban;

                            $giaSauGiam = (float) ($thongTinKM['gia'] ?? $giaGoc);

                            $soTienGiam = max(0, $giaGoc - $giaSauGiam);

                            $coGiamGia = $soTienGiam > 0;
                        @endphp

                        <article class="product-card {{ $hetHang ? 'as-het-hang' : '' }}">

                            {{-- Trang thai het hang --}}
                            @if ($hetHang)

                                <div class="as-het-hang-overlay">

                                    <span>HẾT HÀNG</span>

                                </div>

                            @endif

                            {{-- Hinh anh san pham --}}
                            <a href="{{ route('san-pham.show', $sanPham->id) }}"
                               class="product-image product-image-link"
                               aria-label="Xem chi tiết {{ $sanPham->ten_san_pham }}">

                                <span class="product-badge">

                                    {{ $sanPham->co_vo_binh ? 'Nước bình' : 'Nước đóng chai' }}

                                </span>

                                @if (filled($nhanKhuyenMai))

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

                            {{-- Thong tin san pham --}}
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

                                    {{-- Gia san pham --}}
                                    <div class="product-price-group">

                                        @if ($coGiamGia)

                                            <span class="product-original-price">

                                                {{ number_format($giaGoc, 0, ',', '.') }}đ

                                            </span>

                                            <span class="product-discount-price">

                                                {{ number_format($giaSauGiam, 0, ',', '.') }}đ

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

                                    {{-- Nhap so luong va them gio hang --}}
                                    <form action="{{ route('gio-hang.them') }}"
                                          method="POST"
                                          class="form-them-gio-hang">

                                        @csrf

                                        <input type="hidden"
                                               name="san_pham_id"
                                               value="{{ $sanPham->id }}">

                                        <input type="number"
                                               name="so_luong"
                                               class="product-quantity"
                                               value="1"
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

                        <div class="home-empty">

                            <strong>Chưa có sản phẩm</strong>

                            <p>
                                Hiện chưa có sản phẩm đang kinh doanh trong danh mục này.
                            </p>

                            <a class="home-view-all"
                               href="{{ route('san-pham.index', ['sap_xep' => $sapXep]) }}">

                                Xem tất cả sản phẩm

                            </a>

                        </div>

                    @endforelse

                </div>

                {{-- Phan trang --}}
                @if ($sanPhams->hasPages())

                    <nav class="phantrang" aria-label="Phân trang sản phẩm">

                        @if ($sanPhams->onFirstPage())

                            <span class="nuttrang vohieuhoa">

                                ‹ Trước

                            </span>

                        @else

                            <a href="{{ $sanPhams->previousPageUrl() }}"
                               class="nuttrang">

                                ‹ Trước

                            </a>

                        @endif

                        @foreach ($sanPhams->getUrlRange(1, $sanPhams->lastPage()) as $page => $url)

                            @if ($page == $sanPhams->currentPage())

                                <span class="nuttrang dangchon" aria-current="page">

                                    {{ $page }}

                                </span>

                            @else

                                <a href="{{ $url }}" class="nuttrang">

                                    {{ $page }}

                                </a>

                            @endif

                        @endforeach

                        @if ($sanPhams->hasMorePages())

                            <a href="{{ $sanPhams->nextPageUrl() }}"
                               class="nuttrang">

                                Sau ›

                            </a>

                        @else

                            <span class="nuttrang vohieuhoa">

                                Sau ›

                            </span>

                        @endif

                    </nav>

                @endif

            </div>

        </div>

        {{-- Thong bao them gio hang AJAX --}}
        <div id="thong-bao-gio-hang"
             class="gh-toast"
             role="status"
             aria-live="polite">

            <span id="bieu-tuong-thong-bao">✓</span>

            <span id="noi-dung-thong-bao">

                Đã thêm vào giỏ hàng!

            </span>

        </div>

    </section>

@endsection

@push('scripts')
    <script src="/js/homepage.js" defer></script>
@endpush