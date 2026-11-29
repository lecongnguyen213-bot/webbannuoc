
@extends('layouts.trangchu')

@section('title', 'Đơn hàng của tôi - Lê Gia Phát Water')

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

<div style="max-width:1100px;margin:35px auto;padding:0 16px;">
    <h1 style="margin-bottom:24px;">Đơn hàng của tôi</h1>

    @forelse($donHangs as $don)
        <div style="background:white;border:1px solid #e4edf5;
                    border-radius:14px;padding:22px;margin-bottom:16px;">

            <div style="display:flex;justify-content:space-between;
                        align-items:center;gap:12px;flex-wrap:wrap;">
                <div>
                    <strong>{{ $don->ma_don_hang }}</strong>
                    <div style="color:#718296;font-size:14px;margin-top:5px;">
                        Ngày đặt:
                        {{ \Carbon\Carbon::parse($don->ngay_dat)->format('d/m/Y H:i') }}
                    </div>
                </div>

                <span style="background:#eaf5ff;color:#087ac4;
                             border-radius:20px;padding:7px 12px;">
                    {{ $tenTrangThai[$don->trang_thai] ?? $don->trang_thai }}
                </span>
            </div>

            <hr style="border:0;border-top:1px solid #edf2f7;margin:16px 0;">

            <p>
                <strong>Người nhận:</strong>
                {{ $don->ten_nguoi_nhan }}
            </p>

            <p>
                <strong>Thanh toán:</strong>
                {{ $don->phuong_thuc_thanh_toan === 'cod'
                    ? 'Thanh toán khi nhận hàng'
                    : 'Chuyển khoản ngân hàng' }}
            </p>

            <p>
                <strong>Trạng thái thanh toán:</strong>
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
            </p>

            <div style="display:flex;justify-content:space-between;
                        align-items:center;gap:12px;flex-wrap:wrap;">
                <strong style="color:#087ac4;font-size:20px;">
                    {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                </strong>

                <a href="{{ route('khach-hang.don-hang.show', $don->id) }}"
                   style="background:#087ac4;color:white;padding:11px 18px;
                          border-radius:8px;text-decoration:none;">
                    Xem chi tiết
                </a>
            </div>
        </div>
    @empty
        <div style="background:white;padding:40px;text-align:center;
                    border-radius:14px;">
            <h3>Bạn chưa có đơn hàng nào</h3>
            <p>Hãy khám phá các sản phẩm nước uống của Lê Gia Phát Water.</p>
            <a href="{{ route('san-pham.index') }}">
                Xem sản phẩm
            </a>
        </div>
    @endforelse

    <div style="margin-top:20px;">
        {{ $donHangs->links() }}
    </div>
</div>
@endsection
