
@extends('layouts.trangchu')

@section('title', 'Đặt hàng thành công - Lê Gia Phát Water')

@section('content')
    @php
        $laChuyenKhoan = $don->phuong_thuc_thanh_toan === 'chuyen_khoan';
        $daThanhToan = $don->trang_thai_thanh_toan === 'da_thanh_toan';
        $dangChoThanhToan = $laChuyenKhoan && !$daThanhToan
            && $don->trang_thai !== 'da_huy';
    @endphp

    <style>
        .tc-container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
            color: #173d5c;
        }

        .tc-heading {
            margin-bottom: 25px;
        }

        .tc-heading h1 {
            color: #1267a2;
            margin-bottom: 8px;
        }

        .tc-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .tc-card {
            background: #fff;
            border: 1px solid #dce9f3;
            border-radius: 16px;
            padding: 26px;
            min-width: 0;
            box-shadow: 0 5px 20px rgba(20, 70, 110, .05);
        }

        .tc-card h2 {
            color: #1267a2;
            font-size: 21px;
            margin: 0 0 20px;
        }

        .tc-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .tc-row span {
            color: #64748b;
        }

        .tc-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .tc-section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 25px 0 12px;
            color: #173d5c;
        }

        .tc-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 18px;
            padding: 20px;
            background: #eff6ff;
            border-radius: 12px;
        }

        .tc-total strong {
            color: #075fa6;
            font-size: 25px;
            white-space: nowrap;
        }

        .tc-notice {
            padding: 16px;
            border-radius: 12px;
            margin: 18px 0;
            line-height: 1.6;
        }

        .tc-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
        }

        .tc-success {
            background: #ecfdf5;
            border: 1px solid #86efac;
            color: #166534;
        }

        .tc-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .tc-qr-area {
            text-align: center;
        }

        .tc-qr-area img {
            width: 290px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 15px auto;
        }

        .tc-transfer-content {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 15px;
            margin: 18px 0;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .tc-transfer-content strong {
            display: block;
            margin-top: 8px;
            color: #075fa6;
            font-size: 17px;
        }

        .tc-muted {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .tc-home {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 24px;
            background: #1267a2;
            color: white;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .tc-home:hover {
            background: #075080;
            color: white;
        }

        @media (max-width: 800px) {
            .tc-layout {
                grid-template-columns: 1fr;
            }

            .tc-container {
                margin: 25px auto;
                padding: 0 14px;
            }

            .tc-card {
                padding: 20px;
            }

            .tc-total strong {
                font-size: 21px;
            }
        }
    </style>

    <div class="tc-container">
        <div class="tc-heading">
            <h1>Đặt hàng thành công</h1>
            <p class="tc-muted">
                Cảm ơn bạn đã đặt hàng tại Lê Gia Phát Water.
            </p>
        </div>

        <div class="tc-layout">
            {{-- Cột trái: Thông tin đơn hàng --}}
            <div class="tc-card">
                <h2>Thông tin đơn hàng</h2>

                <div class="tc-row">
                    <span>Mã đơn hàng</span>
                    <strong>{{ $don->ma_don_hang }}</strong>
                </div>

                <div class="tc-row">
                    <span>Người nhận</span>
                    <strong>{{ $don->ten_nguoi_nhan }}</strong>
                </div>

                <div class="tc-row">
                    <span>Số điện thoại</span>
                    <strong>{{ $don->so_dien_thoai_nhan }}</strong>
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
                    <span><strong style="font-size:16px">Tổng thanh toán</strong></span>
                    <strong>
                        {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                    </strong>
                </div>

                <p class="tc-muted" style="margin-top:20px">
                    Tiền cọc và số vỏ bình thực tế sẽ được
                    đối chiếu khi giao hàng.
                </p>

                <a href="{{ route('trang-chu') }}" class="tc-home">
                    Về trang chủ
                </a>
            </div>

            {{-- Cột phải: Thanh toán --}}
            <div class="tc-card">
                @if ($laChuyenKhoan)
                    <h2>Thanh toán chuyển khoản MB Bank</h2>

                    @if ($daThanhToan)
                        <div class="tc-notice tc-success" style="text-align:center">
                            <div style="font-size:44px">&#10004;</div>
                            <h2 style="color:#15803d;margin:8px 0">
                                Đã thanh toán thành công!
                            </h2>
                            <p>
                                Hệ thống đã xác nhận thanh toán
                                cho đơn hàng
                                <strong>{{ $don->ma_don_hang }}</strong>.
                            </p>
                        </div>

                        <p style="color:#166534">
                            <strong>Trạng thái thanh toán:</strong>
                            Đã thanh toán
                        </p>

                        <p>
                            Đơn hàng đang được xử lý theo
                            quy trình giao hàng.
                        </p>
                    @elseif ($don->trang_thai === 'da_huy')
                        <div class="tc-notice tc-error">
                            <strong>Đơn hàng đã bị hủy.</strong>
                            <p style="margin-bottom:0">
                                Vui lòng liên hệ cửa hàng
                                nếu bạn cần hỗ trợ thanh toán.
                            </p>
                        </div>
                    @else
                        <div class="tc-notice tc-info" style="text-align:center">
                            <strong>
                                Đang chờ xác nhận thanh toán...
                            </strong>
                            <p style="margin:8px 0 0;font-size:14px">
                                Hệ thống sẽ tự động cập nhật
                                khi SePay xác nhận giao dịch.
                            </p>
                        </div>

                        @if (!empty($qr))
                            <div class="tc-qr-area">
                                <img
                                    src="{{ $qr }}"
                                    alt="Mã VietQR MB Bank"
                                >
                            </div>

                            <div class="tc-transfer-content">
                                <span>Nội dung chuyển khoản</span>
                                <strong>{{ $don->ma_don_hang }}</strong>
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
                    <h2>Phương thức thanh toán</h2>

                    <div class="tc-notice tc-info">
                        <strong>
                            Thanh toán khi nhận hàng (COD)
                        </strong>
                    </div>

                    @if ($daThanhToan)
                        <div class="tc-notice tc-success" style="text-align:center">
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
