
@extends('layouts.trangchu')

@section('title', 'Chi tiết đơn hàng - Lê Gia Phát Water')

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

    $coTheHuy = in_array($donHang->trang_thai, [
        'cho_xac_nhan',
        'da_xac_nhan'
    ], true);

    $coTheTra = $donHang->trang_thai === 'da_giao';
@endphp

<div style="max-width:1000px;margin:35px auto;padding:0 16px;">

    <a href="{{ route('khach-hang.don-hang.index') }}">
        ← Quay lại lịch sử đơn hàng
    </a>

@if(session('success'))
    <div style="background:#e8f7ed;color:#176b37;
                padding:14px;border-radius:8px;margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#fff0f0;color:#b42318;
                padding:14px;border-radius:8px;margin-bottom:16px;">
        {{ session('error') }}
    </div>
@endif

    <h1 style="margin:20px 0;">
        Chi tiết đơn {{ $donHang->ma_don_hang }}
    </h1>

    <div style="background:white;padding:24px;border-radius:14px;
                border:1px solid #e4edf5;margin-bottom:20px;">

        <h3>Thông tin đơn hàng</h3>

        <p>
            <strong>Trạng thái:</strong>
            {{ $tenTrangThai[$donHang->trang_thai] ?? $donHang->trang_thai }}
        </p>

        <p>
            <strong>Ngày đặt:</strong>
            {{ \Carbon\Carbon::parse($donHang->ngay_dat)->format('d/m/Y H:i') }}
        </p>

        <p><strong>Người nhận:</strong> {{ $donHang->ten_nguoi_nhan }}</p>
        <p><strong>Số điện thoại:</strong> {{ $donHang->so_dien_thoai_nhan }}</p>
        <p><strong>Địa chỉ:</strong> {{ $donHang->dia_chi_giao }}</p>

        <p>
            <strong>Phương thức thanh toán:</strong>
            {{ $donHang->phuong_thuc_thanh_toan === 'cod'
                ? 'Thanh toán khi nhận hàng'
                : 'Chuyển khoản ngân hàng' }}
        </p>

        <p>
            <strong>Trạng thái thanh toán:</strong>
            @switch($donHang->trang_thai_thanh_toan)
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

        @if($donHang->ghi_chu)
            <p><strong>Ghi chú:</strong> {{ $donHang->ghi_chu }}</p>
        @endif
    </div>

    <div style="background:white;padding:24px;border-radius:14px;
                border:1px solid #e4edf5;margin-bottom:20px;">

        <h3>Sản phẩm đã đặt</h3>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid #e4edf5;">
                        <th style="padding:12px;text-align:left;">Sản phẩm</th>
                        <th style="padding:12px;text-align:center;">Số lượng</th>
                        <th style="padding:12px;text-align:right;">Đơn giá</th>
                        <th style="padding:12px;text-align:right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chiTiet as $ct)
                        <tr style="border-bottom:1px solid #edf2f7;">
                            <td style="padding:12px;">
                                {{ $ct->ten_san_pham }}
                                @if($ct->la_qua_tang)
                                    <span style="color:#16803c;">(Quà tặng)</span>
                                @endif
                            </td>
                            <td style="padding:12px;text-align:center;">
                                {{ $ct->so_luong }}
                            </td>
                            <td style="padding:12px;text-align:right;">
                                {{ number_format($ct->don_gia, 0, ',', '.') }}đ
                            </td>
                            <td style="padding:12px;text-align:right;">
                                {{ number_format($ct->thanh_tien, 0, ',', '.') }}đ
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:22px;text-align:right;">
            <p>
                Tiền hàng:
                {{ number_format($donHang->tong_tien_hang, 0, ',', '.') }}đ
            </p>
            <p>
                Giảm giá:
                -{{ number_format($donHang->so_tien_giam, 0, ',', '.') }}đ
            </p>
            <p>
                Phí giao hàng:
                {{ number_format($donHang->phi_giao_hang, 0, ',', '.') }}đ
            </p>
            <p>
                Tiền cọc vỏ dự kiến:
                {{ number_format($donHang->tien_coc_vo_du_kien, 0, ',', '.') }}đ
            </p>
            <h2 style="color:#087ac4;">
                Tổng thanh toán:
                {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ
            </h2>
        </div>
    </div>

    <div style="background:white;padding:24px;border-radius:14px;
                border:1px solid #e4edf5;">

        <h3>Hỗ trợ đơn hàng</h3>

        
@if($coTheHuy)
    <p>
        Bạn có thể hủy đơn trước khi cửa hàng bắt đầu chuẩn bị.
    </p>

    <form
        action="{{ route('khach-hang.don-hang.huy', $donHang->id) }}"
        method="POST"
        onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');"
    >
        @csrf

        <button
            type="submit"
            style="background:#dc3545;color:white;border:0;
                   border-radius:8px;padding:12px 20px;
                   cursor:pointer;font-weight:600;"
        >
            Hủy đơn hàng
        </button>
    </form>
        

@elseif($coTheTra)
    @if($yeuCauTraHang)
        @php
            $tenTrangThaiTraHang = [
                'cho_duyet' => 'Chờ cửa hàng duyệt',
                'da_duyet' => 'Đã duyệt',
                'tu_choi' => 'Đã từ chối',
                'cho_nhan_hang' => 'Chờ nhận hàng trả',
                'cho_hoan_tien' => 'Chờ hoàn tiền',
                'da_hoan_tien' => 'Đã hoàn tiền',
            ];
        @endphp

        <p>
            <strong>Yêu cầu trả hàng:</strong>
            {{ $tenTrangThaiTraHang[$yeuCauTraHang->trang_thai]
                ?? $yeuCauTraHang->trang_thai }}
        </p>

        <p>
            <strong>Số tiền đề nghị:</strong>
            {{ number_format($yeuCauTraHang->so_tien_de_nghi, 0, ',', '.') }}đ
        </p>

        @if($yeuCauTraHang->ly_do_tu_choi)
            <p>
                <strong>Lý do từ chối:</strong>
                {{ $yeuCauTraHang->ly_do_tu_choi }}
            </p>
        @endif
    @else
        <p>
            Đơn hàng đã giao. Bạn có thể gửi yêu cầu trả hàng
            kèm lý do và minh chứng.
        </p>

        <a href="{{ route('khach-hang.don-hang.tra-hang.create', $donHang->id) }}"
           style="display:inline-block;background:#087ac4;color:white;
                  padding:12px 20px;border-radius:8px;
                  text-decoration:none;font-weight:600;">
            Yêu cầu trả hàng
        </a>
    @endif


        @else
            <p>Đơn hàng hiện không đủ điều kiện hủy hoặc trả hàng.</p>
        @endif
    </div>
</div>
@endsection
