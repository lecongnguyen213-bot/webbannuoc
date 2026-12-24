@extends('layouts.trangchu')

@section('title', 'Thông tin đặt hàng - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/thanhtoan.css') }}">
@endpush

@section('content')

    @php
        $laChuyenKhoan =
            $don->phuong_thuc_thanh_toan === 'chuyen_khoan';

        $daThanhToan =
            $don->trang_thai_thanh_toan === 'da_thanh_toan';

        $tenTrangThai = [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_xac_nhan' => 'Đã xác nhận',
            'dang_chuan_bi' => 'Đang chuẩn bị',
            'dang_giao' => 'Đang giao',
            'da_giao' => 'Đã giao',
            'da_huy' => 'Đã hủy',
        ];
    @endphp

    <div class="tc-container">

        <div class="tc-heading">

            <span class="tc-bieutuong" aria-hidden="true">
                {{ $don->trang_thai === 'da_huy' ? '!' : '✓' }}
            </span>

            <h1>
                {{ $don->trang_thai === 'da_huy'
        ? 'Đơn hàng đã bị hủy'
        : 'Đặt hàng thành công' }}
            </h1>

            <p class="tc-muted">
                Lê Gia Phát Water
            </p>

        </div>

        <div class="tc-layout">

            <div class="tc-card">

                <h2>Thông tin đơn hàng</h2>

                <div class="tc-row">

                    <span>Mã đơn hàng</span>

                    <strong>{{ $don->ma_don_hang }}</strong>

                </div>

                <div class="tc-row">

                    <span>Trạng thái</span>

                    <strong>
                        {{ $tenTrangThai[$don->trang_thai]
        ?? $don->trang_thai }}
                    </strong>

                </div>

                <div class="tc-row">

                    <span>Người nhận</span>

                    <strong>
                        {{ $don->ten_nguoi_nhan }}
                    </strong>

                </div>

                <div class="tc-row">

                    <span>Số điện thoại</span>

                    <strong>
                        {{ $don->so_dien_thoai_nhan }}
                    </strong>

                </div>

                <div class="tc-row">

                    <span>Địa chỉ giao hàng</span>

                    <strong>
                        {{ $don->dia_chi_giao }},
                        {{ $don->ten_khu_vuc_giao }}
                    </strong>

                </div>

                <div class="tc-section-title">
                    Giá trị đơn hàng mới
                </div>

                <div class="tc-row">

                    <span>Tiền nước sau giảm</span>

                    <strong>
                        {{ number_format(
        $don->tong_tien_hang,
        0,
        ',',
        '.'
    ) }}đ
                    </strong>

                </div>

                <div class="tc-row">

                    <span>Tiền cọc vỏ dự kiến</span>

                    <strong>
                        {{ number_format(
        $don->tien_coc_vo_du_kien,
        0,
        ',',
        '.'
    ) }}đ
                    </strong>

                </div>

                <div class="tc-row">

                    <span>Phí giao hàng</span>

                    <strong>
                        {{ number_format(
        $don->phi_giao_hang,
        0,
        ',',
        '.'
    ) }}đ
                    </strong>

                </div>

                <div class="tc-total">

                    <span>Tổng tiền đơn mới</span>

                    <strong>
                        {{ number_format(
        $don->tong_tien,
        0,
        ',',
        '.'
    ) }}đ
                    </strong>

                </div>

                <p class="tc-muted">
                    Tiền cọc và số vỏ bình thực tế
                    sẽ được đối chiếu khi giao hàng.
                </p>

                <a href="{{ route(
        'khach-hang.don-hang.show',
        $don->id
    ) }}" class="tc-home">
                    Xem chi tiết đơn hàng
                </a>

                <a href="{{ route('trang-chu') }}" class="tc-home">
                    Về trang chủ
                </a>

            </div>

            <div class="tc-card">

                @if ($laChuyenKhoan)

                    @include(
                        'trangchu.thanhtoan.partials.sepay',
                        ['donSepay' => $don]
                    )

                @else

                    <h2>Phương thức thanh toán</h2>

                    <div class="tc-notice tc-info">
                        Thanh toán khi nhận hàng (COD)
                    </div>

                    @if ($don->trang_thai === 'da_huy')

                        <div class="tc-notice tc-error">
                            Đơn hàng đã bị hủy.
                        </div>

                    @elseif ($daThanhToan)

                        <div class="tc-notice tc-success">
                            Đã thanh toán thành công.
                        </div>

                    @else

                        <p>
                            Đơn hàng sẽ được thanh toán
                            khi giao hàng.
                        </p>

                    @endif

                @endif

            </div>

        </div>

    </div>

@endsection