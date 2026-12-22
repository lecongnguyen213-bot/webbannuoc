@extends('layouts.trangchu')

@section('title', 'Giới thiệu - ' . ($cauHinhTrangChu?->ten_website ?: 'Lê Gia Phát Water'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gioithieu.css') }}">
@endpush

@section('content')

    @php
        $tenWebsite = $cauHinhTrangChu?->ten_website ?: 'Lê Gia Phát Water';

        $banner = collect(
            $cauHinhTrangChu?->banner_thuong_hieu ?? []
        )->filter()->first();

        $hotline = $cauHinhTrangChu?->hotline;

        $soDienThoai = preg_replace(
            '/[^0-9+]/',
            '',
            $hotline ?? ''
        );
    @endphp

    <div class="gioithieu">

        {{-- Gioi thieu doanh nghiep --}}
        <section class="gt-dau">

            {{-- Hieu ung bong nuoc --}}
            <div class="gt-bongnuoc" aria-hidden="true">

                <span></span>
                <span></span>
                <span></span>
                <span></span>

            </div>

            {{-- Noi dung gioi thieu --}}
            <div class="gt-noidungdau">

                <nav class="gt-duongdan" aria-label="Đường dẫn">

                    <a href="{{ route('trang-chu') }}">
                        Trang chủ
                    </a>

                    <span aria-hidden="true">/</span>

                    <span aria-current="page">
                        Giới thiệu
                    </span>

                </nav>

                <h1>
                    Về {{ $tenWebsite }}
                </h1>

                <p class="gt-mota">

                    {{ $cauHinhTrangChu?->gioi_thieu_footer
        ?: 'Cung cấp nước uống đóng chai và nước bình cho gia đình và doanh nghiệp.' }}

                </p>

                {{-- Nut dieu huong --}}
                <div class="gt-thaotac">

                    <a class="gt-nut" href="{{ route('san-pham.index') }}">

                        Xem sản phẩm

                        <span aria-hidden="true">→</span>

                    </a>

                    <a class="gt-nut gt-nutvien" href="#gt-lienhe">

                        Liên hệ cửa hàng

                    </a>

                </div>

            </div>

            {{-- Hinh anh thuong hieu --}}
            <div class="gt-hinhanh">

                @if($banner)

                    <img src="{{ asset('storage/' . $banner) }}" alt="Banner thương hiệu {{ $tenWebsite }}" class="gt-banner">

                @elseif($cauHinhTrangChu?->logo)

                    <img src="{{ asset('storage/' . $cauHinhTrangChu->logo) }}" alt="Logo {{ $tenWebsite }}" class="gt-logo">

                @else

                    <span class="gt-giotnuoc" aria-hidden="true">
                        💧
                    </span>

                @endif

            </div>

        </section>

        {{-- Dich vu cua cua hang --}}
        <section class="gt-phan">

            <h2>Dịch vụ của chúng tôi</h2>

            <div class="gt-luoi">

                {{-- San pham --}}
                <article class="gt-the">

                    <span class="gt-bieutuong" aria-hidden="true">
                        💧
                    </span>

                    <h3>Đa dạng sản phẩm</h3>

                    <p>

                        Cung cấp nước đóng chai, nước thùng và nước bình
                        phù hợp với các nhu cầu sử dụng.

                    </p>

                    <a href="{{ route('san-pham.index') }}">
                        Khám phá sản phẩm →
                    </a>

                </article>

                {{-- Giao hang --}}
                <article class="gt-the">

                    <span class="gt-bieutuong" aria-hidden="true">
                        🚚
                    </span>

                    <h3>Giao hàng tận nơi</h3>

                    <p>

                        Đặt nước trực tuyến và giao hàng tại
                        các khu vực được cửa hàng hỗ trợ.

                    </p>

                    <a href="{{ route('san-pham.index') }}">
                        Đặt nước ngay →
                    </a>

                </article>

                {{-- Quan ly vo binh --}}
                <article class="gt-the">

                    <span class="gt-bieutuong" aria-hidden="true">
                        ♻️
                    </span>

                    <h3>Quản lý vỏ bình</h3>

                    <p>

                        Hỗ trợ quản lý vỏ bình, tiền cọc vỏ
                        và theo dõi thông tin đơn hàng.

                    </p>

                    <a href="{{ route('khach-hang.don-hang.index') }}">
                        Đơn hàng của tôi →
                    </a>

                </article>

            </div>

        </section>

        {{-- Cam ket voi khach hang --}}
        <section class="gt-phan">

            <h2>Cam kết với khách hàng</h2>

            <div class="gt-camket">

                {{-- Banner cam ket lay tu database --}}
                @if($cauHinhTrangChu?->banner_cam_ket)

                    <div class="gt-anhcamket">

                        <img src="{{ asset('storage/' . $cauHinhTrangChu->banner_cam_ket) }}"
                            alt="Cam kết của {{ $tenWebsite }}" loading="lazy">

                    </div>

                @endif

                <div class="gt-luoicamket">

                    <div class="gt-loiich">

                        <span aria-hidden="true">✓</span>

                        <div>

                            <h3>Sản phẩm chính hãng</h3>

                            <p>
                                Ưu tiên nguồn gốc rõ ràng
                                và thông tin sản phẩm đầy đủ.
                            </p>

                        </div>

                    </div>

                    <div class="gt-loiich">

                        <span aria-hidden="true">✓</span>

                        <div>

                            <h3>Chi phí minh bạch</h3>

                            <p>
                                Hiển thị giá bán, khuyến mãi,
                                phí giao hàng và tiền cọc dự kiến
                                khi đặt hàng.
                            </p>

                        </div>

                    </div>

                    <div class="gt-loiich">

                        <span aria-hidden="true">✓</span>

                        <div>

                            <h3>Hỗ trợ khách hàng</h3>

                            <p>
                                Tư vấn lựa chọn sản phẩm,
                                theo dõi và hỗ trợ xử lý đơn hàng.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- Thong tin lien he --}}
        <section class="gt-phan gt-lienhe" id="gt-lienhe">

            <div>

                <h2>
                    Liên hệ {{ $tenWebsite }}
                </h2>

                <p>
                    Bạn cần tư vấn sản phẩm hoặc hỗ trợ đặt nước?
                    Hãy liên hệ với cửa hàng.
                </p>

                {{-- Mang xa hoi --}}
                <div class="gt-xahoi">

                    @if($cauHinhTrangChu?->facebook_url)

                        <a href="{{ $cauHinhTrangChu->facebook_url }}" target="_blank" rel="noopener noreferrer">
                            Facebook ↗
                        </a>

                    @endif

                    @if($cauHinhTrangChu?->zalo_url)

                        <a href="{{ $cauHinhTrangChu->zalo_url }}" target="_blank" rel="noopener noreferrer">
                            Zalo ↗
                        </a>

                    @endif

                </div>

            </div>

            {{-- Thong tin lay tu database --}}
            <div class="gt-thongtin">

                {{-- Hotline --}}
                <div class="gt-hanglienhe">

                    <span aria-hidden="true">☎</span>

                    <div>

                        <small>Hotline</small>

                        @if($soDienThoai)

                            <a href="tel:{{ $soDienThoai }}">

                                {{ $hotline }}

                            </a>

                        @else

                            <strong>

                                {{ $hotline ?: 'Đang cập nhật' }}

                            </strong>

                        @endif

                    </div>

                </div>

                {{-- Email --}}
                <div class="gt-hanglienhe">

                    <span aria-hidden="true">✉</span>

                    <div>

                        <small>Email</small>

                        @if($cauHinhTrangChu?->email)

                            <a href="mailto:{{ $cauHinhTrangChu->email }}">

                                {{ $cauHinhTrangChu->email }}

                            </a>

                        @else

                            <strong>Đang cập nhật</strong>

                        @endif

                    </div>

                </div>

                {{-- Dia chi --}}
                <div class="gt-hanglienhe">

                    <span aria-hidden="true">📍</span>

                    <div>

                        <small>Địa chỉ</small>

                        <strong>

                            {{ $cauHinhTrangChu?->dia_chi ?: 'Đang cập nhật' }}

                        </strong>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection