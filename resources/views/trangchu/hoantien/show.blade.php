@extends('layouts.trangchu')

@section('title', 'Chi tiết đơn hàng - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet"
        href="{{ asset('css/donhang.css') }}">

    <link rel="stylesheet"
        href="{{ asset('css/thanhtoan.css') }}">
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

    $coTheHuy = in_array(
        $donHang->trang_thai,
        [
            'cho_xac_nhan',
            'da_xac_nhan'
        ],
        true
    );

    $coTheTra = $donHang->trang_thai === 'da_giao';

    $cacBuoc = array_slice(
        $tenTrangThai,
        0,
        5,
        true
    );

    $buocHienTai = array_search(
        $donHang->trang_thai,
        array_keys($cacBuoc),
        true
    );

@endphp

<div class="donhang">

    <header class="dh-tieude">

        <div>

            <nav class="dh-duongdan"
                aria-label="Đường dẫn">

                <a href="{{ route(
                    'khach-hang.don-hang.index'
                ) }}">
                    ← Đơn hàng của tôi
                </a>

            </nav>

            <h1>
                Chi tiết đơn {{ $donHang->ma_don_hang }}
            </h1>

            <p>
                Ngày đặt:

                {{ \Carbon\Carbon::parse(
                    $donHang->ngay_dat
                )->format('d/m/Y H:i') }}
            </p>

        </div>

        <span class="dh-trangthai {{ $donHang->trang_thai }}">

            {{ $tenTrangThai[$donHang->trang_thai]
                ?? $donHang->trang_thai }}

        </span>

    </header>

    @if (session('success'))

        <div class="dh-thongbao dh-thanhcong"
            role="status">

            {{ session('success') }}

        </div>

    @endif

    @if (session('error'))

        <div class="dh-thongbao dh-loi" role="alert">

            {{ session('error') }}

        </div>

    @endif

    @if ($errors->any())

        <div class="dh-thongbao dh-loi" role="alert">

            @foreach ($errors->all() as $loi)

                <div>{{ $loi }}</div>

            @endforeach

        </div>

    @endif

    {{-- Tien trinh don hang --}}
    @if ($buocHienTai !== false)

        <section class="dh-khung dh-tientrinh">

            <h2>Tiến trình đơn hàng</h2>

            <ol class="dh-cacbuoc">

                @foreach ($cacBuoc as $ma => $ten)

                    <li @class([
                        'dh-buoc',

                        'dh-xong' =>
                            $loop->index < $buocHienTai
                            || $coTheTra,

                        'dh-hientai' =>
                            $loop->index === $buocHienTai
                    ])>

                        <span
                            class="dh-vongtron"
                            aria-hidden="true"
                        >
                            {{ $loop->index < $buocHienTai
                                || $coTheTra
                                ? '✓'
                                : $loop->iteration }}
                        </span>

                        <strong>{{ $ten }}</strong>

                    </li>

                @endforeach

            </ol>

        </section>

    @elseif ($donHang->trang_thai === 'da_huy')

        <div class="dh-thongbao dh-loi">
            Đơn hàng đã bị hủy.
        </div>

    @endif

    <div class="dh-chitiet">

        {{-- Danh sach san pham --}}
        <div>

            <section class="dh-khung">

                <h2>Sản phẩm đã đặt</h2>

                <div class="dh-bangcuon">

                    <table class="dh-bang">

                        <thead>

                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($chiTiet as $ct)

                                <tr>

                                    <td>

                                        {{ $ct->ten_san_pham }}

                                        @if ($ct->la_qua_tang)

                                            <span class="dh-quatang">
                                                🎁 Quà tặng
                                            </span>

                                        @endif

                                    </td>

                                    <td>{{ $ct->so_luong }}</td>

                                    <td>
                                        {{ number_format(
                                            $ct->don_gia,
                                            0, ',', '.'
                                        ) }}đ
                                    </td>

                                    <td>
                                        {{ number_format(
                                            $ct->thanh_tien,
                                            0, ',', '.'
                                        ) }}đ
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="dh-tongket">

                    <div class="dh-hang">

                        <span>Tiền hàng sau giảm</span>

                        <strong>
                            {{ number_format(
                                $donHang->tong_tien_hang,
                                0, ',', '.'
                            ) }}đ
                        </strong>

                    </div>

                    <div class="dh-hang">

                        <span>Đã giảm giá</span>

                        <strong class="dh-giamgia">
                            {{ number_format(
                                $donHang->so_tien_giam,
                                0, ',', '.'
                            ) }}đ
                        </strong>

                    </div>

                    <div class="dh-hang">

                        <span>Phí giao hàng</span>

                        <strong>
                            {{ number_format(
                                $donHang->phi_giao_hang,
                                0, ',', '.'
                            ) }}đ
                        </strong>

                    </div>

                    <div class="dh-hang">

                        <span>Tiền cọc vỏ dự kiến</span>

                        <strong>
                            {{ number_format(
                                $donHang->tien_coc_vo_du_kien,
                                0, ',', '.'
                            ) }}đ
                        </strong>

                    </div>

                    <div class="dh-tongtien">

                        <strong>Tổng tiền đơn hàng</strong>

                        <strong class="dh-tien">

                            {{ number_format(
                                $donHang->tong_tien,
                                0, ',', '.'
                            ) }}đ

                        </strong>

                    </div>

                </div>

            </section>

            {{-- QR va doi soat SePay --}}
            @if (!empty($thongTinSePay))

                <section class="dh-khung">

                    @include(
                        'trangchu.thanhtoan.partials.sepay',
                        ['donSepay' => $donHang]
                    )

                </section>

            @endif

        </div>

        {{-- Thong tin nhan hang --}}
        <div>

            <section class="dh-khung">

                <h2>Thông tin đơn hàng</h2>

                <div class="dh-hang">

                    <span>Người nhận</span>

                    <strong>
                        {{ $donHang->ten_nguoi_nhan }}
                    </strong>

                </div>

                <div class="dh-hang">

                    <span>Số điện thoại</span>

                    <strong>
                        {{ $donHang->so_dien_thoai_nhan }}
                    </strong>

                </div>

                <div class="dh-hang">

                    <span>Địa chỉ</span>

                    <strong>
                        {{ $donHang->dia_chi_giao }}
                    </strong>

                </div>

                <div class="dh-hang">

                    <span>Phương thức thanh toán</span>

                    <strong>
                        {{ $donHang->phuong_thuc_thanh_toan
                            === 'cod'
                            ? 'Thanh toán khi nhận hàng'
                            : 'Chuyển khoản ngân hàng' }}
                    </strong>

                </div>

                <div class="dh-hang">

                    <span>Trạng thái thanh toán</span>

                    <strong class="dh-trangthai
                        {{ $donHang->trang_thai_thanh_toan }}">

                        @switch(
                            $donHang->trang_thai_thanh_toan
                        )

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

                @if ($donHang->ghi_chu)

                    <div class="dh-hang">

                        <span>Ghi chú</span>

                        <strong>
                            {{ $donHang->ghi_chu }}
                        </strong>

                    </div>

                @endif

            </section>

            {{-- Huy don va tra hang --}}
            <section class="dh-khung">

                <h2>Hỗ trợ đơn hàng</h2>

                @if ($coTheHuy)

                    <p>
                        Bạn có thể hủy đơn trước khi
                        cửa hàng bắt đầu chuẩn bị.
                    </p>

                    <form
                        method="POST"
                        action="{{ route(
                            'khach-hang.don-hang.huy',
                            $donHang->id
                        ) }}"
                        onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="dh-nut dh-nuthuy"
                        >
                            Hủy đơn hàng
                        </button>

                    </form>

                @elseif ($coTheTra)

                    @if ($yeuCauTraHang)

                        @php

                            $tenTrangThaiTraHang = [
                                'cho_duyet' =>
                                    'Chờ cửa hàng duyệt',

                                'da_duyet' => 'Đã duyệt',

                                'tu_choi' => 'Đã từ chối',

                                'cho_nhan_hang' =>
                                    'Chờ nhận hàng trả',

                                'cho_hoan_tien' =>
                                    'Chờ hoàn tiền',

                                'da_hoan_tien' =>
                                    'Đã hoàn tiền',
                            ];

                        @endphp

                        <div class="dh-hang">

                            <span>Yêu cầu trả hàng</span>

                            <strong>
                                {{ $tenTrangThaiTraHang[
                                    $yeuCauTraHang->trang_thai
                                ] ?? $yeuCauTraHang->trang_thai }}
                            </strong>

                        </div>

                        <div class="dh-hang">

                            <span>Số tiền đề nghị</span>

                            <strong>
                                {{ number_format(
                                    $yeuCauTraHang->so_tien_de_nghi,
                                    0, ',', '.'
                                ) }}đ
                            </strong>

                        </div>

                        @if ($yeuCauTraHang->ly_do_tu_choi)

                            <div class="dh-thongbao dh-loi">

                                <strong>
                                    Lý do từ chối:
                                </strong>

                                {{ $yeuCauTraHang->ly_do_tu_choi }}

                            </div>

                        @endif

                    @else

                        <p>
                            Đơn đã giao. Bạn có thể gửi
                            yêu cầu trả hàng kèm lý do
                            và hình ảnh minh chứng.
                        </p>

                        <a
                            href="{{ route(
                                'khach-hang.don-hang.tra-hang.create',
                                $donHang->id
                            ) }}"
                            class="dh-nut"
                        >
                            Yêu cầu trả hàng
                        </a>

                    @endif

                @else

                    <p>
                        Đơn hàng hiện không đủ điều kiện
                        hủy hoặc trả hàng.
                    </p>

                @endif

            </section>

        </div>

    </div>

</div>

@endsection