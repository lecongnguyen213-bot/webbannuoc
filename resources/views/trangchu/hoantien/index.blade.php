@extends('layouts.trangchu')

@section('title', 'Đơn hàng của tôi - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/donhang.css') }}">
@endpush

@section('content')

@php
    $tenTrangThai = [
        'cho_xac_nhan' => 'Chờ xác nhận',
        'da_xac_nhan' => 'Đã xác nhận',
        'dang_chuan_bi' => 'Đang chuẩn bị',
        'dang_giao' => 'Đang giao',
        'da_giao' => 'Đã giao',
        'da_huy' => 'Đã hủy',
    ];
@endphp

<div class="donhang">

    {{-- Tieu de --}}
    <header class="dh-tieude">
        <div>
            <nav class="dh-duongdan" aria-label="Đường dẫn">
                <a href="{{ route('trang-chu') }}">
                    Trang chủ
                </a>

                <span>/</span>

                <span aria-current="page">
                    Đơn hàng của tôi
                </span>
            </nav>

            <h1>Đơn hàng của tôi</h1>

            <p>Theo dõi đơn hàng và tình trạng thanh toán.</p>
        </div>

        <span class="dh-dem">
            {{ $donHangs->total() }} đơn hàng
        </span>
    </header>

    {{-- Danh sach don hang --}}
    <div class="dh-danhsach">

        @forelse($donHangs as $don)

            <article class="dh-khung dh-the">

                {{-- Thong tin dau the --}}
                <div class="dh-dauthe">

                    <div>
                        <h2>
                            {{ $don->ma_don_hang }}
                        </h2>

                        <small>
                            {{ \Carbon\Carbon::parse($don->ngay_dat)->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <span class="dh-trangthai {{ $don->trang_thai }}">
                        {{ $tenTrangThai[$don->trang_thai] ?? $don->trang_thai }}
                    </span>

                </div>

                <div class="dh-hang">
                    <span>Người nhận</span>

                    <strong>
                        {{ $don->ten_nguoi_nhan }}
                    </strong>
                </div>

                <div class="dh-hang">
                    <span>Phương thức thanh toán</span>

                    <strong>
                        {{ $don->phuong_thuc_thanh_toan === 'cod'
                            ? 'Thanh toán khi nhận hàng'
                            : 'Chuyển khoản ngân hàng' }}
                    </strong>
                </div>

                <div class="dh-hang">
                    <span>Trạng thái thanh toán</span>

                    <strong class="dh-trangthai {{ $don->trang_thai_thanh_toan }}">

                        @switch($don->trang_thai_thanh_toan)

                            @case('da_thanh_toan')
                                Đã thanh toán
                                @break

                            @case('hoan_tien')
                                Đã hoàn tiền
                                @break

                            @default
                                Chưa thanh toán

                        @endswitch

                    </strong>
                </div>

                {{-- Tong tien va nut chi tiet --}}
                <div class="dh-chanthe">

                    <div>
                        <small>Tổng thanh toán</small>

                        <strong class="dh-tien">
                            {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                        </strong>
                    </div>

                    <a
                        class="dh-nut"
                        href="{{ route('khach-hang.don-hang.show', $don->id) }}"
                    >
                        Xem chi tiết →
                    </a>

                </div>

            </article>

        @empty

            <div class="dh-khung dh-rong">

                <span aria-hidden="true">📦</span>

                <h2>Bạn chưa có đơn hàng nào</h2>

                <p>
                    Hãy khám phá các sản phẩm nước uống
                    của Lê Gia Phát Water.
                </p>

                <a
                    class="dh-nut"
                    href="{{ route('san-pham.index') }}"
                >
                    Xem sản phẩm
                </a>

            </div>

        @endforelse

    </div>

    {{-- Phan trang --}}
    <div class="dh-phantrang">
        {{ $donHangs->links('pagination::bootstrap-4') }}
    </div>

</div>
@endsection