@extends('layouts.trangchu')

@section('title', 'Thanh toán - Lê Gia Phát Water')

@push('styles')
    <style>
        .tt-wrap {
            max-width: 1180px;
            margin: 38px auto 70px;
            padding: 0 16px;
            color: #173d5c;
        }

        .tt-wrap h1 {
            font-size: 30px;
            margin: 0 0 8px;
            color: #123d63;
        }

        .tt-muted {
            color: #64748b;
        }

        .tt-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 370px;
            gap: 24px;
            margin-top: 24px;
            align-items: start;
        }

        .tt-card {
            background: #fff;
            border: 1px solid #dce9f3;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 24px rgba(20, 75, 120, .06);
            margin-bottom: 18px;
        }

        .tt-card h2 {
            font-size: 19px;
            margin: 0 0 20px;
            color: #124d7b;
        }

        .tt-field {
            margin-bottom: 16px;
        }

        .tt-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .tt-field input,
        .tt-field textarea,
        .tt-field select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbdce9;
            border-radius: 9px;
            background: white;
            color: #173d5c;
            box-sizing: border-box;
        }

        .tt-field textarea {
            min-height: 95px;
            resize: vertical;
        }

        .tt-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .tt-row strong {
            text-align: right;
        }

        .tt-total {
            font-size: 20px;
            color: #075fa6;
            font-weight: 700;
        }

        .tt-product {
            padding: 12px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .tt-product small {
            display: block;
            color: #64748b;
            margin-top: 5px;
        }

        .tt-alert {
            background: #eff7ff;
            border: 1px solid #bedbf2;
            border-radius: 10px;
            padding: 13px;
            color: #18577e;
            margin: 15px 0;
        }

        .tt-submit {
            width: 100%;
            padding: 14px;
            background: #a8bfd0;
            color: #fff;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .tt-submit:disabled {
            cursor: not-allowed;
        }

        .tt-back {
            display: inline-block;
            margin-top: 14px;
            color: #1169a5;
            text-decoration: none;
        }

        @media(max-width:850px) {
            .tt-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="tt-wrap">
        <h1>Thông tin thanh toán</h1>

        <p class="tt-muted">
            Kiểm tra sản phẩm, quà tặng và số vỏ dự kiến đổi
            trước khi đặt hàng.
        </p>

        <form id="tt-form" method="POST" action="{{ route('thanh-toan.dat-hang') }}">
            @csrf

            <div class="tt-grid">
                <div>
                    <div class="tt-card">
                        <h2>Thông tin nhận hàng</h2>

                        @if ($errors->any())
                            <div class="tt-alert" style="color:#b91c1c">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="tt-field">
                            <label for="tt-ten">Họ tên người nhận</label>
                            <input id="tt-ten" name="ten_nguoi_nhan" required maxlength="150"
                                value="{{ old('ten_nguoi_nhan') }}" placeholder="Nhập họ tên" autocomplete="name">
                        </div>

                        <div class="tt-field">
                            <label for="tt-sdt">Số điện thoại</label>
                            <input id="tt-sdt" name="so_dien_thoai_nhan" type="tel" required maxlength="20"
                                value="{{ old('so_dien_thoai_nhan') }}" placeholder="Nhập số điện thoại" autocomplete="tel">
                        </div>
<div class="tt-field">
                            <label for="tt-email">Email nhận thông tin đơn hàng</label>
                            <input id="tt-email" name="email" type="email" required maxlength="255"
                                value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="Nhập email nhận thông tin đơn" autocomplete="email">
                        </div>
                        <div class="tt-alert">
                            Lê Gia Phát Water chỉ nhận giao hàng tại các
                            phường/xã đang được cửa hàng hỗ trợ.
                            Nếu khu vực của bạn không có trong
                            danh sách, hiện chưa thể đặt hàng.
                        </div>

                        <div class="tt-field">
                            <label for="tt-khuvuc">
                                Phường/xã nhận hàng
                            </label>

                            <select id="tt-khuvuc" name="khu_vuc_giao_hang_id" required>
                                <option value="">
                                    -- Chọn khu vực được hỗ trợ --
                                </option>

                                @foreach ($khuVucGiaoHang as $kv)
                                    <option value="{{ $kv->id }}" data-phi="{{ $kv->phi_giao_hang }}" @selected(
                                        old('khu_vuc_giao_hang_id')
                                        == $kv->id
                                    )>
                                        {{ $kv->ten_phuong_xa }},
                                        {{ $kv->ten_tinh_thanh }}
                                        —
                                        {{ number_format($kv->phi_giao_hang, 0, ',', '.') }}đ
                                    </option>
                                @endforeach
                            </select>

                            @if ($khuVucGiaoHang->isEmpty())
                                <small style="color:#b91c1c">
                                    Cửa hàng chưa mở khu vực
                                    giao hàng nào.
                                </small>
                            @endif
                        </div>

                        <div class="tt-field">
                            <label for="tt-diachi">
                                Địa chỉ giao hàng
                            </label>

                            <textarea id="tt-diachi" name="dia_chi_giao" required maxlength="500"
                                placeholder="Số nhà, tên đường, địa chỉ chi tiết">{{ old('dia_chi_giao') }}</textarea>
                        </div>

                        <div class="tt-field">
                            <label for="tt-ghichu">
                                Ghi chú (không bắt buộc)
                            </label>

                            <textarea id="tt-ghichu" name="ghi_chu" maxlength="2000"
                                placeholder="Ghi chú giao hàng">{{ old('ghi_chu') }}</textarea>
                        </div>
                    </div>

                    <div class="tt-card">
                        <h2>Phương thức thanh toán</h2>

                        <div class="tt-field">
                            <label for="tt-pt">
                                Chọn phương thức
                            </label>

                            <select id="tt-pt" name="phuong_thuc_thanh_toan">
                                <option value="cod" @disabled($batBuocSepay) @selected(!$batBuocSepay && old("phuong_thuc_thanh_toan", "cod") === "cod")>
                                    Thanh toán khi nhận hàng (COD)
                                </option>

                                <option value="chuyen_khoan" @selected(
                                    $batBuocSepay || old('phuong_thuc_thanh_toan')
                                    === 'chuyen_khoan'
                                )>
                                    Chuyển khoản MB Bank
                                </option>
                            </select>
                        </div>

                        @if ($batBuocSepay)
                            <div class="tt-alert">
                                Bạn còn công nợ {{ number_format($tongNoCu, 0, ',', '.') }}đ.
                                Đơn hàng này bắt buộc thanh toán qua SePay, bao gồm
                                toàn bộ công nợ cũ và tiền đơn mới.
                            </div>
                        @endif

                        <p class="tt-muted">
                            Nếu chọn chuyển khoản, mã VietQR MB Bank
                            sẽ hiển thị sau khi đặt hàng thành công.
                            Hệ thống xác nhận thanh toán khi nhận được thông báo SePay hợp lệ.
                        </p>
                    </div>
                </div>

                <div>
                    <div class="tt-card">
                        <h2>Xác nhận giỏ hàng</h2>

                        @foreach ($danhSach as $item)
                            <div class="tt-product">
                                <strong>
                                    {{ $item['san_pham']->ten_san_pham }}
                                </strong>

                                <small>
                                    {{ $item['so_luong'] }}
                                    ×
                                    {{ number_format((float) $item['don_gia'], 0, ',', '.') }}đ
                                </small>
                            </div>
                        @endforeach

                        @php
                            $quaTang =
                                $ketQuaKhuyenMai['san_pham_tang']
                                ?? null;

                            $soLuongTang = (int) (
                                $ketQuaKhuyenMai['so_luong_qua_tang']
                                ?? 0
                            );
                        @endphp

                        @if ($quaTang && $soLuongTang > 0)
                            <div class="tt-product">
                                <strong>
                                    Quà tặng:
                                    {{ $quaTang->ten_san_pham }}
                                </strong>

                                <small>
                                    {{ $soLuongTang }} sản phẩm
                                    · Miễn phí tiền nước
                                </small>
                            </div>
                        @endif

                        @if (!empty($nhomVoBinh))
                            <h2 style="margin-top:22px">
                                Vỏ bình theo thương hiệu
                            </h2>

                            @foreach ($nhomVoBinh as $nhom)
                                <div class="tt-product">
                                    <strong>
                                        {{ $nhom['thuong_hieu'] }}
                                    </strong>

                                    <small>
                                        {{ $nhom['so_binh'] }} bình
                                        (gồm quà tặng nếu có)
                                        · Đổi {{ $nhom['so_vo_doi'] }} vỏ
                                        · Cọc {{ $nhom['so_vo_coc'] }} vỏ
                                    </small>

                                    <small>
                                        Tiền cọc:
                                        {{ number_format((float) $nhom['tien_coc'], 0, ',', '.') }}đ
                                    </small>
                                </div>
                            @endforeach
                        @endif

                        <div class="tt-row">
                            <span>Tiền nước sau khuyến mãi</span>

                            <strong>
                                {{ number_format($tongTienNuoc, 0, ',', '.') }}đ
                            </strong>
                        </div>

                        <div class="tt-row">
                            <span>Tiền cọc vỏ dự kiến</span>

                            <strong>
                                {{ number_format($tongTienCoc, 0, ',', '.') }}đ
                            </strong>
                        </div>

                        <div class="tt-row">
                            <span>Phí giao hàng</span>

                            <strong>
                                <span id="tt-phi-giao">
                                    Vui lòng chọn phường/xã
                                </span>
                            </strong>
                        </div>

                        @if ($batBuocSepay)
                            <div class="tt-row">
                                <span>Công nợ cũ còn phải thanh toán</span>
                                <strong>{{ number_format($tongNoCu, 0, ',', '.') }}đ</strong>
                            </div>
                        @endif

                        <div class="tt-row">
                            <span>{{ $batBuocSepay ? 'Tổng thanh toán SePay (đơn mới + nợ cũ)' : 'Tổng thanh toán' }}</span>

                            <strong class="tt-total" id="tt-tong">
                                Chọn phường/xã để xem tổng tiền
                            </strong>
                        </div>

                        <div class="tt-alert">
                            Số vỏ thực nhận và tiền cọc sẽ được
                            đối chiếu khi giao hàng.
                        </div>

                        <button id="tt-submit" type="submit" class="tt-submit" disabled>
                            Xác nhận đặt hàng
                        </button>

                        <a class="tt-back" href="{{ route('gio-hang.index') }}">
                            ← Quay lại giỏ hàng để chỉnh sửa
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('tt-khuvuc');
            const phi = document.getElementById('tt-phi-giao');
            const tong = document.getElementById('tt-tong');
            const submit = document.getElementById('tt-submit');
            const form = document.getElementById('tt-form');

            const tienCoBan = @json(
                (int) round($tongTienNuoc + $tongTienCoc)
            );

            const tongNoCu = @json((int) $tongNoCu);

            const mienPhi = @json(
                (bool) (
                    $ketQuaKhuyenMai['duoc_mien_phi_ship']
                    ?? false
                )
            );

            const vnd = value =>
                new Intl.NumberFormat('vi-VN').format(value) + 'đ';

            function capNhat() {
                const option = select.options[select.selectedIndex];

                submit.disabled = !select.value;

                submit.style.background = select.value
                    ? '#0873bd'
                    : '#a8bfd0';

                if (!select.value) {
                    phi.textContent = 'Vui lòng chọn phường/xã';
                    tong.textContent =
                        'Chọn phường/xã để xem tổng tiền';
                    return;
                }

                const phiGoc = Number(option.dataset.phi || 0);
                const phiThucTe = mienPhi ? 0 : phiGoc;

                phi.textContent = mienPhi
                    ? 'Miễn phí theo khuyến mãi'
                    : vnd(phiThucTe);

                tong.textContent = vnd(
                    tienCoBan + phiThucTe + tongNoCu
                );
            }

            select.addEventListener('change', capNhat);

            form.addEventListener('submit', function () {
                submit.disabled = true;
                submit.textContent = 'Đang xử lý đơn hàng...';
            });

            capNhat();
        });
    </script>
@endsection