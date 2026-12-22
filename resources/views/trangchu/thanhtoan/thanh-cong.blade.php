@extends('layouts.trangchu')

@section('title', 'Đặt hàng thành công - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/thanhtoan.css') }}">
@endpush

@section('content')

    @php
        $laChuyenKhoan = $don->phuong_thuc_thanh_toan === 'chuyen_khoan';

        $daThanhToan = $don->trang_thai_thanh_toan === 'da_thanh_toan';

        $dangChoThanhToan = $laChuyenKhoan && !$daThanhToan
            && $don->trang_thai !== 'da_huy';
    @endphp

    <div class="tc-container">

        {{-- Tieu de --}}
        <div class="tc-heading">

            <span class="tc-bieutuong" aria-hidden="true">✓</span>

            <h1>Đặt hàng thành công</h1>

            <p class="tc-muted">
                Cảm ơn bạn đã đặt hàng tại Lê Gia Phát Water.
            </p>
        </div>

        <div class="tc-layout">

            {{-- Cot trai: Thong tin don hang --}}
            <div class="tc-card">

                <h2>Thông tin đơn hàng</h2>

                <div class="tc-row">
                    <span>Mã đơn hàng</span>

                    <strong>
                        {{ $don->ma_don_hang }}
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
                    Chi tiết thanh toán
                </div>

                <div class="tc-row">
                    <span>Tiền hàng sau giảm</span>

                    <strong>
                        {{ number_format($don->tong_tien_hang, 0, ',', '.') }}đ
                    </strong>
                </div>

                <div class="tc-row">
                    <span>Cọc vỏ dự kiến</span>

                    <strong>
                        {{ number_format($don->tien_coc_vo_du_kien, 0, ',', '.') }}đ
                    </strong>
                </div>

                <div class="tc-row">
                    <span>Phí giao hàng</span>

                    <strong>
                        {{ number_format($don->phi_giao_hang, 0, ',', '.') }}đ
                    </strong>
                </div>

                <div class="tc-total">

                    <span>
                        <strong class="tc-nhan-tong">
                            Tổng thanh toán
                        </strong>
                    </span>

                    <strong>
                        {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                    </strong>

                </div>

                <p class="tc-muted tc-ghichu">
                    Tiền cọc và số vỏ bình thực tế sẽ được
                    đối chiếu khi giao hàng.
                </p>

                <a href="{{ route('trang-chu') }}" class="tc-home">
                    Về trang chủ
                </a>

            </div>

            {{-- Cot phai: Thanh toan --}}
            <div class="tc-card">

                @if ($laChuyenKhoan)

                    <h2>Thanh toán chuyển khoản MB Bank</h2>

                    @if ($daThanhToan)

                        {{-- Da thanh toan --}}
                        <div class="tc-notice tc-success tc-giua">

                            <div class="tc-dau-check">
                                &#10004;
                            </div>

                            <h2 class="tc-tieude-thanhcong">
                                Đã thanh toán thành công!
                            </h2>

                            <p>
                                Hệ thống đã xác nhận thanh toán
                                cho đơn hàng

                                <strong>
                                    {{ $don->ma_don_hang }}
                                </strong>.
                            </p>

                        </div>

                        <p class="tc-chu-thanhcong">
                            <strong>Trạng thái thanh toán:</strong>

                            Đã thanh toán
                        </p>

                        <p>
                            Đơn hàng đang được xử lý theo
                            quy trình giao hàng.
                        </p>

                    @elseif ($don->trang_thai === 'da_huy')

                        {{-- Don hang da huy --}}
                        <div class="tc-notice tc-error">

                            <strong>
                                Đơn hàng đã bị hủy.
                            </strong>

                            <p class="tc-khongle">
                                Vui lòng liên hệ cửa hàng
                                nếu bạn cần hỗ trợ thanh toán.
                            </p>

                        </div>

                    @else

                        {{-- Cho xac nhan thanh toan --}}
                        <div class="tc-notice tc-info tc-giua tc-chothanhtoan">

                            <strong>
                                Đang chờ xác nhận thanh toán...
                            </strong>

                            <p class="tc-chuthongbao">
                                Hệ thống sẽ tự động cập nhật
                                khi SePay xác nhận giao dịch.
                            </p>

                        </div>

                        @if (!empty($qr))

                            {{-- Hien thi ma QR --}}
                            <div class="tc-qr-area">

                                <img src="{{ $qr }}" alt="Mã VietQR MB Bank">

                            </div>

                            <div class="tc-transfer-content">

                                <span>Nội dung chuyển khoản</span>

                                <strong>
                                    {{ $don->ma_don_hang }}
                                </strong>

                            </div>

                            <p class="tc-muted">
                                Vui lòng kiểm tra số tiền,
                                số tài khoản và tên người nhận
                                trong ứng dụng ngân hàng
                                trước khi xác nhận chuyển khoản.
                            </p>

                        @else

                            <div class="tc-notice tc-error">
                                {{ $loiQr ?? 'Không thể tạo mã QR thanh toán.' }}
                            </div>

                        @endif

                        <p>
                            <strong>Trạng thái:</strong>
                            Chờ xác minh thanh toán.
                        </p>

                        <p class="tc-muted">
                            Không cần chuyển khoản lại nếu
                            ngân hàng đã thông báo giao dịch
                            thành công. Hệ thống có thể cần
                            một ít thời gian để xác nhận.
                        </p>

                    @endif

                @else

                    {{-- Thanh toan COD --}}
                    <h2>Phương thức thanh toán</h2>

                    <div class="tc-notice tc-info">

                        <strong>
                            Thanh toán khi nhận hàng (COD)
                        </strong>

                    </div>

                    @if ($daThanhToan)

                        <div class="tc-notice tc-success tc-giua">

                            <strong>
                                &#10004; Đã thanh toán thành công
                            </strong>

                        </div>

                    @else

                        <p>
                            <strong>Trạng thái:</strong>

                            Thanh toán khi nhận hàng.
                        </p>

                    @endif

                @endif

            </div>
        </div>
    </div>

    {{-- Giu nguyen co che tu dong xac nhan thanh toan --}}
    @if ($dangChoThanhToan)
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const interval = 5000;

                setInterval(function () {

                    if (document.visibilityState === 'visible') {
                        window.location.reload();
                    }

                }, interval);

            });
        </script>
    @endif

@endsection