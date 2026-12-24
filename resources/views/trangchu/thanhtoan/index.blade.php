@extends('layouts.trangchu')

@section('title', 'Thanh toán - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet"
        href="{{ asset('css/thanhtoan.css') }}">
@endpush

@section('content')

    <div class="tt-wrap">

        <div class="tt-heading">

            <nav class="tt-duongdan" aria-label="Đường dẫn">
                <a href="{{ route('trang-chu') }}">
                    Trang chủ
                </a>

                <span aria-hidden="true">/</span>

                <a href="{{ route('gio-hang.index') }}">
                    Giỏ hàng
                </a>

                <span aria-hidden="true">/</span>

                <span aria-current="page">Thanh toán</span>
            </nav>

            <h1>Thông tin thanh toán</h1>

            <p class="tt-muted">
                Kiểm tra sản phẩm, quà tặng và thông tin
                nhận hàng trước khi đặt hàng.
            </p>

        </div>

        @if ($errors->any())

            <div class="tt-alert tt-loi" role="alert">
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>

        @endif

        <form
            id="tt-form"
            method="POST"
            action="{{ route('thanh-toan.dat-hang') }}"
        >

            @csrf

            {{-- Ma yeu cau chong tao don trung --}}
            <input
                type="hidden"
                name="ma_yeu_cau"
                value="{{ $maYeuCau }}"
            >

            <div class="tt-grid">

                {{-- Thong tin nhan hang --}}
                <div>

                    <div class="tt-card">

                        <h2>
                            <span class="tt-icon"
                                aria-hidden="true">⌂</span>
                            Thông tin nhận hàng
                        </h2>

                        <div class="tt-field">

                            <label for="tt-ten">
                                Họ tên người nhận
                            </label>

                            <input
                                id="tt-ten"
                                name="ten_nguoi_nhan"
                                required
                                maxlength="150"
                                value="{{ old(
                                    'ten_nguoi_nhan',
                                    auth()->user()->name ?? ''
                                ) }}"
                                placeholder="Nhập họ tên"
                                autocomplete="name"
                            >

                        </div>

                        <div class="tt-field">

                            <label for="tt-sdt">
                                Số điện thoại
                            </label>

                            <input
                                id="tt-sdt"
                                name="so_dien_thoai_nhan"
                                type="tel"
                                required
                                maxlength="10"
                                pattern="0[0-9]{9}"
                                value="{{ old(
                                    'so_dien_thoai_nhan',
                                    auth()->user()->so_dien_thoai ?? ''
                                ) }}"
                                placeholder="Nhập số điện thoại"
                                autocomplete="tel"
                            >

                        </div>

                        <div class="tt-field">

                            <label for="tt-email">
                                Email nhận thông tin đơn hàng
                            </label>

                            <input
                                id="tt-email"
                                name="email"
                                type="email"
                                required
                                maxlength="255"
                                value="{{ old(
                                    'email',
                                    auth()->user()->email ?? ''
                                ) }}"
                                placeholder="Nhập email"
                                autocomplete="email"
                            >

                        </div>

                        <div class="tt-alert">
                            Cửa hàng chỉ giao hàng tại các
                            phường/xã đang được hỗ trợ.
                        </div>

                        <div class="tt-field">

                            <label for="tt-khuvuc">
                                Phường/xã nhận hàng
                            </label>

                            <select
                                id="tt-khuvuc"
                                name="khu_vuc_giao_hang_id"
                                required
                            >

                                <option value="">
                                    -- Chọn khu vực giao hàng --
                                </option>

                                @foreach ($khuVucGiaoHang as $kv)

                                    <option
                                        value="{{ $kv->id }}"
                                        data-phi="{{ $kv->phi_giao_hang }}"
                                        @selected(
                                            old('khu_vuc_giao_hang_id')
                                            == $kv->id
                                        )
                                    >

                                        {{ $kv->ten_phuong_xa }},
                                        {{ $kv->ten_tinh_thanh }}

                                        —
                                        {{ number_format(
                                            $kv->phi_giao_hang,
                                            0, ',', '.'
                                        ) }}đ

                                    </option>

                                @endforeach

                            </select>

                            @if ($khuVucGiaoHang->isEmpty())

                                <small class="tt-loi-chu">
                                    Cửa hàng chưa mở khu vực
                                    giao hàng nào.
                                </small>

                            @endif

                        </div>

                        <div class="tt-field">

                            <label for="tt-diachi">
                                Địa chỉ giao hàng
                            </label>

                            <textarea
                                id="tt-diachi"
                                name="dia_chi_giao"
                                required
                                maxlength="500"
                                placeholder="Số nhà, tên đường, địa chỉ chi tiết"
                            >{{ old(
                                'dia_chi_giao',
                                auth()->user()->dia_chi ?? ''
                            ) }}</textarea>

                        </div>

                        <div class="tt-field">

                            <label for="tt-ghichu">
                                Ghi chú (không bắt buộc)
                            </label>

                            <textarea
                                id="tt-ghichu"
                                name="ghi_chu"
                                maxlength="2000"
                                placeholder="Ghi chú giao hàng"
                            >{{ old('ghi_chu') }}</textarea>

                        </div>

                    </div>

                    {{-- Phuong thuc thanh toan --}}
                    <div class="tt-card">

                        <h2>
                            <span class="tt-icon"
                                aria-hidden="true">◈</span>
                            Phương thức thanh toán
                        </h2>

                        <div class="tt-field">

                            <label for="tt-pt">
                                Chọn phương thức
                            </label>

                            <select
                                id="tt-pt"
                                name="phuong_thuc_thanh_toan"
                                required
                            >

                                <option
                                    value="cod"
                                    @disabled($batBuocSepay)
                                    @selected(
                                        !$batBuocSepay
                                        && old(
                                            'phuong_thuc_thanh_toan',
                                            'cod'
                                        ) === 'cod'
                                    )
                                >
                                    Thanh toán khi nhận hàng (COD)
                                </option>

                                <option
                                    value="chuyen_khoan"
                                    @selected(
                                        $batBuocSepay
                                        || old('phuong_thuc_thanh_toan')
                                            === 'chuyen_khoan'
                                    )
                                >
                                    Chuyển khoản qua SePay
                                </option>

                            </select>

                        </div>

                        @if ($batBuocSepay)

                            <div class="tt-alert">
                                Bạn còn công nợ
                                <strong>
                                    {{ number_format(
                                        $tongNoCu,
                                        0, ',', '.'
                                    ) }}đ
                                </strong>.

                                Đơn hàng này bắt buộc thanh toán
                                qua SePay, bao gồm công nợ cũ
                                và tiền đơn mới.
                            </div>

                        @endif

                        <p class="tt-muted">
                            Nếu chọn chuyển khoản, mã VietQR
                            sẽ hiển thị sau khi đặt hàng.
                            Hệ thống xác nhận thanh toán khi
                            nhận được giao dịch hợp lệ.
                        </p>

                        <div
                            class="tt-alert"
                            id="tt-thongbao-duyet"
                            aria-live="polite"
                            hidden
                        ></div>

                    </div>

                </div>

                {{-- Tom tat don hang --}}
                <div>

                    <div class="tt-card">

                        <h2>
                            <span class="tt-icon"
                                aria-hidden="true">🛒</span>
                            Xác nhận giỏ hàng
                        </h2>

                        @foreach ($danhSach as $item)

                            <div class="tt-product">

                                <strong>
                                    {{ $item['san_pham']->ten_san_pham }}
                                </strong>

                                <small>
                                    {{ $item['so_luong'] }}
                                    ×
                                    {{ number_format(
                                        (float) $item['don_gia'],
                                        0, ',', '.'
                                    ) }}đ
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

                            <div class="tt-product tt-quatang">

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

                        {{-- Thong tin vo binh --}}
                        @if (!empty($nhomVoBinh))

                            <h2 class="tt-tieude-phu">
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

                                        {{ number_format(
                                            (float) $nhom['tien_coc'],
                                            0, ',', '.'
                                        ) }}đ
                                    </small>

                                </div>

                            @endforeach

                        @endif

                        {{-- Tinh tien --}}
                        <div class="tt-row">

                            <span>Tiền nước sau khuyến mãi</span>

                            <strong>
                                {{ number_format(
                                    $tongTienNuoc,
                                    0, ',', '.'
                                ) }}đ
                            </strong>

                        </div>

                        @if (
                            ($ketQuaKhuyenMai['so_tien_giam'] ?? 0) > 0
                        )

                            <div class="tt-row">

                                <span>Đã tiết kiệm</span>

                                <strong>
                                    {{ number_format(
                                        $ketQuaKhuyenMai['so_tien_giam'],
                                        0, ',', '.'
                                    ) }}đ
                                </strong>

                            </div>

                        @endif

                        <div class="tt-row">

                            <span>Tiền cọc vỏ dự kiến</span>

                            <strong>
                                {{ number_format(
                                    $tongTienCoc,
                                    0, ',', '.'
                                ) }}đ
                            </strong>

                        </div>

                        <div class="tt-row">

                            <span>Phí giao hàng</span>

                            <strong id="tt-phi-giao">
                                Chọn khu vực giao hàng
                            </strong>

                        </div>

                        <div class="tt-row">

                            <span>Giá trị đơn hàng mới</span>

                            <strong id="tt-tong-don-moi">
                                ---
                            </strong>

                        </div>

                        @if ($batBuocSepay)

                            <div class="tt-row">

                                <span>Công nợ cũ</span>

                                <strong>
                                    {{ number_format(
                                        $tongNoCu,
                                        0, ',', '.'
                                    ) }}đ
                                </strong>

                            </div>

                        @endif

                        <div
                            class="tt-row tt-tongtien"
                            aria-live="polite"
                        >

                            <span>Tổng thanh toán</span>

                            <strong
                                class="tt-total"
                                id="tt-tong"
                            >
                                Chọn khu vực để xem tổng tiền
                            </strong>

                        </div>

                        <div class="tt-alert">
                            Số vỏ thực nhận và tiền cọc
                            sẽ được đối chiếu khi giao hàng.
                        </div>

                        <button
                            id="tt-submit"
                            type="submit"
                            class="tt-submit"
                            disabled
                        >
                            Xác nhận đặt hàng
                        </button>

                        <a
                            class="tt-back"
                            href="{{ route('gio-hang.index') }}"
                        >
                            ← Quay lại giỏ hàng để chỉnh sửa
                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const form =
                    document.getElementById('tt-form');

                const khuVuc =
                    document.getElementById('tt-khuvuc');

                const phuongThuc =
                    document.getElementById('tt-pt');

                const phiGiao =
                    document.getElementById('tt-phi-giao');

                const tongDonMoi =
                    document.getElementById('tt-tong-don-moi');

                const tongTien =
                    document.getElementById('tt-tong');

                const submit =
                    document.getElementById('tt-submit');

                const thongBao =
                    document.getElementById('tt-thongbao-duyet');

                const tienNuoc = @json((float) $tongTienNuoc);

                const tienCoc = @json((float) $tongTienCoc);

                const tongNoCu = @json((int) $tongNoCu);

                const mienPhi = @json(
                    (bool) (
                        $ketQuaKhuyenMai['duoc_mien_phi_ship']
                        ?? false
                    )
                );

                let dangGui = false;

                function vnd(value) {
                    return new Intl.NumberFormat(
                        'vi-VN'
                    ).format(Math.round(value)) + 'đ';
                }

                function capNhat() {

                    if (!khuVuc.value) {

                        phiGiao.textContent =
                            'Chọn khu vực giao hàng';

                        tongDonMoi.textContent = '---';

                        tongTien.textContent =
                            'Chọn khu vực để xem tổng tiền';

                        thongBao.hidden = true;

                        submit.disabled = true;

                        return;
                    }

                    const option =
                        khuVuc.options[khuVuc.selectedIndex];

                    const phiGoc =
                        Number(option.dataset.phi || 0);

                    const phi = mienPhi ? 0 : phiGoc;

                    const tienDon =
                        tienNuoc + tienCoc + phi;

                    const no =
                        phuongThuc.value === 'chuyen_khoan'
                            ? tongNoCu
                            : 0;

                    phiGiao.textContent = mienPhi
                        ? 'Miễn phí theo khuyến mãi'
                        : vnd(phi);

                    tongDonMoi.textContent = vnd(tienDon);

                    tongTien.textContent = vnd(tienDon + no);

                    thongBao.hidden = false;

                    if (tienDon >= 500000) {

                        thongBao.textContent =
                            'Đơn hàng từ 500.000đ trở lên cần quản trị viên xác nhận và phân công giao hàng.';

                    } else if (
                        phuongThuc.value === 'chuyen_khoan'
                    ) {

                        thongBao.textContent =
                            'Đơn hàng đủ điều kiện tự động xác nhận sau khi thanh toán hợp lệ.';

                    } else {

                        thongBao.textContent =
                            'Đơn COD đủ điều kiện tự động xác nhận và phân công giao hàng.';

                    }

                    submit.disabled = dangGui;
                }

                khuVuc.addEventListener(
                    'change',
                    capNhat
                );

                phuongThuc.addEventListener(
                    'change',
                    capNhat
                );

                // Chan gui form nhieu lan.
                form.addEventListener(
                    'submit',
                    function (event) {

                        if (dangGui) {
                            event.preventDefault();
                            return;
                        }

                        dangGui = true;

                        submit.disabled = true;

                        submit.textContent =
                            'Đang xử lý đơn hàng...';
                    }
                );

                // Khoi phuc nut khi quay lai bang Back.
                window.addEventListener(
                    'pageshow',
                    function () {

                        dangGui = false;

                        submit.textContent =
                            'Xác nhận đặt hàng';

                        capNhat();
                    }
                );

                capNhat();

            }
        );
    </script>

@endsection