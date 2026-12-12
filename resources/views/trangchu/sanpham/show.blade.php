@extends('layouts.trangchu')

@section('title', $sanPham->ten_san_pham . ' - Lê Gia Phát Water')

@push('styles')
    <style>
        .as-detail {
            padding-top: 40px;
            padding-bottom: 70px;
        }

        .as-detail-back {
            display: inline-block;
            margin-bottom: 24px;
            color: #0874b9;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .as-detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 42px;
            align-items: start;
        }

        .as-detail-image {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 420px;
            padding: 25px;
            background: #f3f9fd;
            border: 1px solid #e1edf5;
            border-radius: 18px;
            overflow: hidden;
        }

        .as-detail-image img {
            display: block;
            width: 100%;
            max-height: 420px;
            object-fit: contain;
        }

        .as-detail-promo-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 2;
            padding: 8px 13px;
            background: #e11d48;
            color: #ffffff;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(225, 29, 72, .22);
        }

        .as-detail-placeholder {
            font-size: 100px;
        }

        .as-detail-info h1 {
            margin: 0 0 14px;
            color: #123b59;
            font-size: 30px;
            line-height: 1.35;
        }

        .as-detail-promo-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding: 9px 14px;
            border-radius: 10px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            font-size: 14px;
            font-weight: 700;
        }

        .as-detail-price {
            margin-bottom: 25px;
            padding: 18px 20px;
            background: #edf8ff;
            border-radius: 12px;
            color: #0874b9;
            font-size: 28px;
            font-weight: 800;
        }

        .as-detail-old-price {
            display: block;
            margin-bottom: 4px;
            color: #94a3b8;
            font-size: 16px;
            font-weight: 500;
            text-decoration: line-through;
        }

        .as-detail-sale-price {
            color: #e11d48;
            font-size: 30px;
            font-weight: 800;
        }

        .as-detail-saving {
            display: block;
            margin-top: 4px;
            color: #15803d;
            font-size: 14px;
            font-weight: 700;
        }

        .as-detail-meta {
            margin-bottom: 25px;
        }

        .as-detail-meta p {
            margin: 10px 0;
            color: #475569;
            font-size: 15px;
        }

        .as-detail-meta strong {
            color: #123b59;
        }

        .as-detail-cart {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .as-detail-quantity {
            width: 90px;
            height: 46px;
            padding: 0 12px;
            border: 1px solid #cbdde9;
            border-radius: 9px;
            font-size: 16px;
        }

        .as-detail-submit {
            min-height: 46px;
            padding: 0 24px;
            border: 0;
            border-radius: 9px;
            background: #0874b9;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .as-detail-submit:hover {
            background: #075e96;
        }

        @media (max-width: 768px) {
            .as-detail-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .as-detail-image {
                min-height: 280px;
            }

            .as-detail-info h1 {
                font-size: 24px;
            }
        }

        .as-detail-description {
            margin-top: 42px;
            padding: 28px 32px;
            background: #fff;
            border: 1px solid #dce7f0;
            border-radius: 16px;
        }

        .as-detail-description h2 {
            margin: 0 0 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
            color: #123b59;
            font-size: 23px;
            font-weight: 800;
        }

        .as-detail-description-content {
            color: #475569;
            font-size: 15px;
            line-height: 1.9;
            overflow-wrap: anywhere;
            white-space: normal;
        }

        .as-detail-description-empty {
            color: #94a3b8;
            font-style: italic;
        }
    </style>
@endpush

@section('content')
    @php
        $giaGoc = (float) $sanPham->gia_ban;
        $giaSauGiam = (float) ($giaKhuyenMai ?? $giaGoc);
        $soTienGiam = max(0, $giaGoc - $giaSauGiam);
        $coGiamGia = $soTienGiam > 0;
    @endphp

    <section class="container as-detail">

        <a href="{{ route('san-pham.index') }}" class="as-detail-back">
            ← Quay lại danh sách sản phẩm
        </a>

        <div class="as-detail-layout">

            {{-- HÌNH ẢNH SẢN PHẨM --}}
            <div class="as-detail-image">
                @if (filled($nhanKhuyenMai ?? null))
                    <span class="as-detail-promo-badge">
                        {{ $nhanKhuyenMai }}
                    </span>
                @endif

                @if ($sanPham->hinh_anh)
                    <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}" alt="{{ $sanPham->ten_san_pham }}">
                @else
                    <span class="as-detail-placeholder">💧</span>
                @endif
            </div>

            {{-- THÔNG TIN SẢN PHẨM --}}
            <div class="as-detail-info">

                <h1>{{ $sanPham->ten_san_pham }}</h1>

                @if (filled($nhanKhuyenMai ?? null))
                    <div class="as-detail-promo-box">
                        🎁 Ưu đãi áp dụng: {{ $nhanKhuyenMai }}
                        @if (filled($khuyenMai?->tieu_de))
                            ({{ $khuyenMai->tieu_de }})
                        @endif
                    </div>
                @endif

                <div class="as-detail-price">
                    @if ($coGiamGia)
                        <span class="as-detail-old-price">
                            {{ number_format($giaGoc, 0, ',', '.') }}đ
                        </span>
                        <span class="as-detail-sale-price">
                            {{ number_format($giaSauGiam, 0, ',', '.') }}đ
                        </span>
                        <span class="as-detail-saving">
                            Tiết kiệm {{ number_format($soTienGiam, 0, ',', '.') }}đ
                        </span>
                    @else
                        {{ number_format($giaGoc, 0, ',', '.') }}đ
                    @endif
                </div>

                <div class="as-detail-meta">

                    @if ($sanPham->thuong_hieu)
                        <p>
                            <strong>Thương hiệu:</strong>
                            {{ $sanPham->thuong_hieu }}
                        </p>
                    @endif

                    @if ($sanPham->dung_tich)
                        <p>
                            <strong>Dung tích:</strong>
                            {{ $sanPham->dung_tich }}
                        </p>
                    @endif

                    @if ($sanPham->don_vi_tinh)
                        <p>
                            <strong>Đơn vị tính:</strong>
                            {{ $sanPham->don_vi_tinh }}
                        </p>
                    @endif

                    <p>
                        <strong>Tình trạng:</strong>
                        Đang kinh doanh
                    </p>

                </div>

                {{-- THÊM VÀO GIỎ HÀNG --}}
                <form action="{{ route('gio-hang.them') }}" method="POST" class="as-detail-cart">
                    @csrf

                    <input type="hidden" name="san_pham_id" value="{{ $sanPham->id }}">

                    <input type="number" name="so_luong" value="1" min="1" class="as-detail-quantity" aria-label="Số lượng"
                        required>

                    <button type="submit" class="as-detail-submit">
                        🛒 Thêm vào giỏ hàng
                    </button>
                </form>

            </div>
        </div>
        {{-- MÔ TẢ CHI TIẾT SẢN PHẨM --}}
        <div class="as-detail-description">
            <h2>Mô tả sản phẩm</h2>

            @if (filled($sanPham->mo_ta))
                <div class="as-detail-description-content">
                    {!! nl2br(e($sanPham->mo_ta)) !!}
                </div>
            @else
                <p class="as-detail-description-empty">
                    Sản phẩm hiện chưa có mô tả chi tiết.
                </p>
            @endif
        </div>
    </section>
@endsection