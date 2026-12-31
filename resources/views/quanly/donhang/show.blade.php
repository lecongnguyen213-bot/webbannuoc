@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="container py-4">

        @php
            $laDonPos = str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            );

            $laChuyenKhoan =
                $donHang->phuong_thuc_thanh_toan === 'chuyen_khoan';

            $daThanhToan =
                $donHang->trang_thai_thanh_toan === 'da_thanh_toan';

            $laAdmin = auth()->user()?->coVaiTro('admin') ?? false;

            $canAdminDuyet = (float) $donHang->tong_tien >= 500000;

            $giaoThatBai =
                $phanCong?->trang_thai === 'giao_that_bai';

            $coThePhanCong =
                !$laDonPos
                && (!$laChuyenKhoan || $daThanhToan)
                && (
                    (
                        !$phanCong
                        && $donHang->trang_thai === 'dang_chuan_bi'
                        && (!$canAdminDuyet || $laAdmin)
                    )
                    ||
                    (
                        $giaoThatBai
                        && $donHang->trang_thai === 'dang_giao'
                        && $laAdmin
                    )
                );

            $giaoDichThanhCong = $giaoDich
                ->where('trang_thai', 'thanh_cong');

            $tongDaThu = (float) $giaoDichThanhCong
                ->where('loai_giao_dich', 'thanh_toan')
                ->sum('so_tien');

            $tongDaHoan = (float) $giaoDichThanhCong
                ->where('loai_giao_dich', 'hoan_tien')
                ->sum('so_tien');

            $thucNhanRong = $tongDaThu - $tongDaHoan;

            $chenhLechTienMat = (float) $giaoDichThanhCong
                ->where('phuong_thuc', 'tien_mat')
                ->sum(function ($gd) {
                    return $gd->loai_giao_dich === 'hoan_tien'
                        ? -(float) $gd->so_tien
                        : (float) $gd->so_tien;
                });

            $daGiao = $donHang->trang_thai === 'da_giao';

            $chenhLechCoc = $daGiao
                ? $tienCocThucTe - (float) $donHang->tien_coc_vo_du_kien
                : null;
        @endphp

        {{-- Quay lai danh sach --}}

        <a href="{{ route('quan-ly.don-hang.index') }}"
            class="btn btn-outline-secondary mb-3">

            <i class="bi bi-arrow-left me-1"></i>
            Danh sách đơn hàng

        </a>

        <h2 class="mb-3">
            Đơn hàng {{ $donHang->ma_don_hang }}
        </h2>

        {{-- Thong bao --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                role="alert">

                {{ session('success') }}

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Đóng">
                </button>

            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show"
                role="alert">

                {{ session('error') }}

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Đóng">
                </button>

            </div>
        @endif

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Vui lòng kiểm tra lại thông tin:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Thong tin don hang --}}

        <div class="card my-4 border-0 shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">
                    Thông tin giao hàng
                </h5>

                <p>
                    <strong>Người nhận:</strong>
                    {{ $donHang->ten_nguoi_nhan }}
                </p>

                <p>
                    <strong>Điện thoại:</strong>
                    {{ $donHang->so_dien_thoai_nhan }}
                </p>

                <p>
                    <strong>Địa chỉ:</strong>
                    {{ $donHang->dia_chi_giao }},
                    {{ $donHang->ten_khu_vuc_giao }}
                </p>

                <p>
                    <strong>Ghi chú:</strong>
                    {{ $donHang->ghi_chu ?: 'Không có' }}
                </p>

                <p>
                    <strong>Nguồn đơn hàng:</strong>

                    @if ($laDonPos)
                        <span class="badge bg-info text-dark">
                            POS tại quầy
                        </span>
                    @else
                        <span class="badge bg-primary">
                            Website
                        </span>
                    @endif

                </p>

                <p>
                    <strong>Trạng thái đơn hàng:</strong>

                    @switch($donHang->trang_thai)

                        @case('cho_xac_nhan')
                            <span class="badge bg-warning text-dark">
                                Chờ xác nhận
                            </span>
                            @break

                        @case('da_xac_nhan')
                            <span class="badge bg-primary">
                                Đã xác nhận
                            </span>
                            @break

                        @case('dang_chuan_bi')
                            <span class="badge bg-info text-dark">
                                Đang chuẩn bị
                            </span>
                            @break

                        @case('dang_giao')

                            @if ($giaoThatBai)

                                <span class="badge bg-danger">
                                    Giao thất bại
                                </span>

                            @else

                                <span class="badge bg-primary">
                                    Đang giao
                                </span>

                            @endif

                            @break

                        @case('da_giao')
                            <span class="badge bg-success">
                                Đã giao
                            </span>
                            @break

                        @case('da_huy')
                            <span class="badge bg-danger">
                                Đã hủy
                            </span>
                            @break

                        @default
                            <span class="badge bg-secondary">
                                {{ str_replace('_', ' ', $donHang->trang_thai) }}
                            </span>

                    @endswitch

                </p>

                <p>
                    <strong>Phương thức thanh toán:</strong>

                    @if ($laChuyenKhoan)

                        Chuyển khoản ngân hàng

                    @elseif ($laDonPos)

                        Tiền mặt tại quầy

                    @else

                        COD

                    @endif

                </p>

                <p class="mb-0">

                    <strong>Trạng thái thanh toán:</strong>

                    @if ($daThanhToan)

                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Đã thanh toán
                        </span>

                    @elseif ($donHang->trang_thai_thanh_toan === 'chua_thanh_toan')

                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-clock me-1"></i>
                            Chưa thanh toán
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            {{ str_replace('_', ' ', $donHang->trang_thai_thanh_toan) }}
                        </span>

                    @endif

                </p>

            </div>
        </div>

        {{-- Chi tiet san pham --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="mb-3">
                    Sản phẩm trong đơn
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                                <th>Loại</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($chiTiet as $item)

                                <tr>

                                    <td>
                                        {{ $item->ten_san_pham }}
                                    </td>

                                    <td>
                                        {{ $item->so_luong }}
                                    </td>

                                    <td>
                                        {{ number_format($item->don_gia, 0, ',', '.') }}đ
                                    </td>

                                    <td>
                                        {{ number_format($item->thanh_tien, 0, ',', '.') }}đ
                                    </td>

                                    <td>

                                        @if ($item->la_qua_tang)

                                            <span class="badge bg-success">
                                                Quà tặng
                                            </span>

                                        @else

                                            Mua

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Tong ket thanh toan --}}

        <div class="card my-4 border-0 shadow-sm">

            <div class="card-body">

                <h5 class="mb-3">
                    Tổng kết thanh toán
                </h5>

                <p>
                    Tiền nước sau giảm:
                    <strong>
                        {{ number_format($donHang->tong_tien_hang, 0, ',', '.') }}đ
                    </strong>
                </p>

                <p>
                    Tiền cọc vỏ dự kiến:
                    <strong>
                        {{ number_format($donHang->tien_coc_vo_du_kien, 0, ',', '.') }}đ
                    </strong>
                </p>

                @if ($daGiao)

                    <p>

                        <strong>Tiền cọc vỏ thực tế:</strong>

                        {{ number_format($tienCocThucTe, 0, ',', '.') }}đ

                    </p>

                    <p>

                        <strong>Chênh lệch tiền cọc:</strong>

                        <span class="{{ $chenhLechCoc > 0
                            ? 'text-danger'
                            : ($chenhLechCoc < 0 ? 'text-success' : '') }}">

                            {{ $chenhLechCoc > 0 ? '+' : '' }}

                            {{ number_format($chenhLechCoc, 0, ',', '.') }}đ

                        </span>

                    </p>

                @else

                    <p class="text-muted small">
                        Tiền cọc thực tế sẽ được xác định
                        khi giao hàng hoặc bàn giao hoàn tất.
                    </p>

                @endif

                <p>

                    Phí giao hàng:

                    <strong>
                        {{ number_format($donHang->phi_giao_hang, 0, ',', '.') }}đ
                    </strong>

                </p>

                <hr>

                <h4 class="text-primary mb-0">

                    Tổng thanh toán:

                    {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ

                </h4>

            </div>

        </div>

        {{-- Khuyen mai --}}

        @if ($khuyenMai)

            <div class="card my-4 border-0 shadow-sm">

                <div class="card-body">

                    <h5>Khuyến mãi áp dụng</h5>

                    <p class="mb-0">
                        {{ $khuyenMai->ten_khuyen_mai }}
                    </p>

                </div>

            </div>

        @endif

        {{-- ======================================= --}}
        {{-- Xu ly rieng cho don POS --}}
        {{-- ======================================= --}}

        @if ($laDonPos)

            @if ($donHang->trang_thai === 'cho_xac_nhan')

                <div class="alert alert-warning">

                    <h5>Đơn POS đang chờ duyệt</h5>

                    <p>
                        Đơn hàng chưa được phép bàn giao.
                        Vui lòng xử lý tại phân hệ công nợ.
                    </p>

                    @if ($congNoPos)

                        <a href="{{ route(
                            'quan-ly.cong-no.show',
                            $congNoPos->id
                        ) }}" class="btn btn-warning">

                            Xem công nợ

                        </a>

                    @else

                        <p class="mb-0 text-danger">
                            Không tìm thấy yêu cầu công nợ.
                            Vui lòng liên hệ quản trị viên kiểm tra.
                        </p>

                    @endif

                </div>

            @elseif ($donHang->trang_thai === 'da_xac_nhan')

                <div class="alert alert-success">

                    <h5>Đơn đã được duyệt</h5>

                    <p>
                        Nhân viên kiểm tra sản phẩm và vỏ bình
                        trước khi bàn giao tại quầy.
                    </p>

                    @if (
                        $congNoPos
                        && in_array(
                            $congNoPos->trang_thai,
                            ['dang_no', 'da_thanh_toan'],
                            true
                        )
                    )

                        <form method="POST"
                            action="{{ route(
                                'quan-ly.pos.don-hang.ban-giao',
                                $donHang->id
                            ) }}"
                            onsubmit="return confirm('Xác nhận đã bàn giao hàng cho khách?');">

                            @csrf

                            <button type="submit"
                                class="btn btn-success">

                                <i class="bi bi-check-circle me-1"></i>
                                Xác nhận bàn giao tại quầy

                            </button>

                        </form>

                    @else

                        <p class="text-danger mb-0">
                            Công nợ chưa đủ điều kiện bàn giao.
                        </p>

                    @endif

                </div>

            @elseif ($donHang->trang_thai === 'da_giao')

                <div class="alert alert-success">

                    <i class="bi bi-check-circle me-1"></i>

                    <strong>
                        Đã hoàn thành bán hàng tại quầy.
                    </strong>

                </div>

            @elseif ($donHang->trang_thai === 'da_huy')

                <div class="alert alert-danger">

                    <strong>
                        Đơn POS đã bị hủy.
                    </strong>

                </div>

            @endif

        {{-- ======================================= --}}
        {{-- Xu ly don hang website --}}
        {{-- ======================================= --}}

        @elseif ($donHang->trang_thai === 'cho_xac_nhan')

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <h5 class="mb-2">
                        Xử lý đơn hàng
                    </h5>

                    <p class="text-muted mb-3">

                        Đơn hàng đang chờ xác nhận.
                        Vui lòng kiểm tra thông tin khách hàng,
                        sản phẩm và địa chỉ giao hàng.

                    </p>

                    @if ($laChuyenKhoan && !$daThanhToan)

                        <div class="alert alert-warning mb-3">

                            <h6 class="alert-heading">

                                <i class="bi bi-hourglass-split me-1"></i>

                                Chờ thanh toán qua SePay

                            </h6>

                            <p class="mb-2">

                                Khách hàng chưa được hệ thống xác nhận
                                đã thanh toán đầy đủ đơn hàng này.

                            </p>

                            <p class="mb-2">

                                <strong>Tổng tiền đơn hàng:</strong>

                                {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ

                            </p>

                            <p class="mb-0">

                                <strong>Nội dung chuyển khoản:</strong>

                                <code>{{ $donHang->ma_don_hang }}</code>

                            </p>

                        </div>

                        <button type="button"
                            class="btn btn-secondary"
                            disabled>

                            <i class="bi bi-lock me-1"></i>

                            Chưa thể xác nhận đơn hàng

                        </button>

                        <div class="form-text mt-2">

                            Tải lại trang sau khi SePay
                            xác nhận thanh toán thành công.

                        </div>

                    @else

                        @if ($laChuyenKhoan)

                            <div class="alert alert-success">

                                <strong>

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Đã thanh toán

                                </strong>

                                <p class="mb-0 mt-2">

                                    Hệ thống đã ghi nhận
                                    thanh toán thành công.

                                </p>

                            </div>

                        @else

                            <div class="alert alert-info">

                                <strong>
                                    Đơn hàng COD
                                </strong>

                                <p class="mb-0 mt-2">

                                    Tiền COD được ghi nhận khi nhân viên
                                    hoàn thành giao hàng và xác nhận đã thu tiền.

                                </p>

                            </div>

                        @endif

                        @if ($canAdminDuyet)

                            <div class="alert alert-warning">

                                <strong>
                                    Đơn hàng từ 500.000đ trở lên.
                                </strong>

                                <div class="mt-1">

                                    Cần quản trị viên xác nhận
                                    và trực tiếp phân công nhân viên giao hàng.

                                </div>

                            </div>

                        @endif

                        @if (!$canAdminDuyet || $laAdmin)

                            <form action="{{ route(
                                'quan-ly.don-hang.xac-nhan',
                                $donHang->id
                            ) }}"
                                method="POST"
                                onsubmit="return confirm('Xác nhận đơn hàng này?');">

                                @csrf

                                <button type="submit"
                                    class="btn btn-success">

                                    <i class="bi bi-check-circle me-1"></i>

                                    Xác nhận đơn hàng

                                </button>

                            </form>

                        @else

                            <button type="button"
                                class="btn btn-secondary"
                                disabled>

                                <i class="bi bi-lock me-1"></i>

                                Chờ quản trị viên xác nhận

                            </button>

                        @endif

                    @endif

                </div>

            </div>

        {{-- Don hang da xac nhan --}}

        @elseif ($donHang->trang_thai === 'da_xac_nhan')

            <div class="alert alert-info">

                <strong>
                    Đơn hàng đã được xác nhận.
                </strong>

                @if ($donHang->ngay_xac_nhan)

                    <div class="mt-1">

                        Thời gian xác nhận:

                        {{ \Carbon\Carbon::parse(
                            $donHang->ngay_xac_nhan
                        )->format('d/m/Y H:i') }}

                    </div>

                @endif

                @if ($laChuyenKhoan && !$daThanhToan)

                    <div class="alert alert-warning mt-3 mb-0">

                        Đơn chuyển khoản chưa thanh toán đầy đủ.
                        Không thể chuẩn bị và xuất kho.

                    </div>

                @else

                    <form method="POST"
                        action="{{ route(
                            'quan-ly.don-hang.chuan-bi',
                            $donHang->id
                        ) }}"
                        class="mt-3"
                        onsubmit="return confirm('Xác nhận chuẩn bị và xuất kho đơn hàng?');">

                        @csrf

                        <button type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-box-seam me-1"></i>

                            @if ($canAdminDuyet)

                                Chuẩn bị đơn hàng

                            @else

                                Chuẩn bị đơn và phân công tự động

                            @endif

                        </button>

                    </form>

                @endif

            </div>

        @elseif ($donHang->trang_thai === 'dang_chuan_bi')

            <div class="alert alert-info">

                <strong>Đơn hàng đang chuẩn bị.</strong>

                <div class="mt-1">

                    Đơn hàng đã được xử lý xuất kho.
                    Tiếp tục quy trình giao hàng.

                </div>

            </div>

        @elseif ($donHang->trang_thai === 'dang_giao')

            @if ($giaoThatBai)

                <div class="alert alert-danger">

                    <strong>Giao hàng thất bại.</strong>

                    <div class="mt-1">

                        Đơn đang chờ quản trị viên
                        xác nhận hàng đã được thu hồi
                        và phân công giao lại.

                    </div>

                </div>

            @else

                <div class="alert alert-info">

                    <i class="bi bi-truck me-1"></i>

                    <strong>Đơn hàng đang được giao.</strong>

                </div>

            @endif

        @elseif ($donHang->trang_thai === 'da_giao')

            <div class="alert alert-success">

                <i class="bi bi-check-circle-fill me-1"></i>

                <strong>
                    Đơn hàng đã giao thành công.
                </strong>

            </div>

        @elseif ($donHang->trang_thai === 'da_huy')

            <div class="alert alert-danger">

                <strong>
                    Đơn hàng đã bị hủy.
                </strong>

            </div>

        @endif

        {{-- ======================================= --}}
        {{-- Phan cong giao hang --}}
        {{-- ======================================= --}}

        @if (
            !$laDonPos
            && in_array(
                $donHang->trang_thai,
                ['dang_chuan_bi', 'dang_giao', 'da_giao'],
                true
            )
        )

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <h5 class="mb-3">

                        <i class="bi bi-truck me-2"></i>

                        Phân công giao hàng

                    </h5>

                    {{-- Thong tin nhan vien da phan cong --}}

                    @if ($phanCong)

                        <div class="alert {{ $giaoThatBai
                            ? 'alert-danger'
                            : 'alert-info' }}">

                            <div>

                                <strong>Nhân viên giao hàng:</strong>

                                {{ $phanCong->ten_nhan_vien_giao }}

                            </div>

                            <div class="mt-2">

                                <strong>Trạng thái:</strong>

                                @switch($phanCong->trang_thai)

                                    @case('cho_giao')

                                        <span class="badge bg-warning text-dark">
                                            Chờ giao
                                        </span>

                                        @break

                                    @case('dang_giao')

                                        <span class="badge bg-primary">
                                            Đang giao
                                        </span>

                                        @break

                                    @case('giao_thanh_cong')

                                        <span class="badge bg-success">
                                            Giao thành công
                                        </span>

                                        @break

                                    @case('giao_that_bai')

                                        <span class="badge bg-danger">
                                            Giao thất bại
                                        </span>

                                        @break

                                    @default

                                        <span class="badge bg-secondary">

                                            {{ $phanCong->trang_thai }}

                                        </span>

                                @endswitch

                            </div>

                            @if ($phanCong->ngay_phan_cong)

                                <div class="mt-2">

                                    <strong>Ngày phân công:</strong>

                                    {{ \Carbon\Carbon::parse(
                                        $phanCong->ngay_phan_cong
                                    )->format('d/m/Y H:i') }}

                                </div>

                            @endif

                            @if ($phanCong->ngay_hoan_thanh)

                                <div class="mt-2">

                                    <strong>Thời gian kết thúc lần giao:</strong>

                                    {{ \Carbon\Carbon::parse(
                                        $phanCong->ngay_hoan_thanh
                                    )->format('d/m/Y H:i') }}

                                </div>

                            @endif

                            @if ($giaoThatBai && $phanCong->ghi_chu)

                                <hr>

                                <strong>Ghi chú giao thất bại:</strong>

                                <div class="mt-2 text-break"
                                    style="white-space: pre-line;">{{ $phanCong->ghi_chu }}</div>

                            @endif

                        </div>

                    @else

                        @if ($donHang->trang_thai === 'dang_chuan_bi')

                            @if ($canAdminDuyet)

                                <div class="alert alert-warning">

                                    Đơn hàng từ 500.000đ trở lên,
                                    cần quản trị viên phân công thủ công.

                                </div>

                            @else

                                <div class="alert alert-warning">

                                    <strong>
                                        Đơn hàng chưa được tự động phân công.
                                    </strong>

                                    <div class="mt-1">

                                        Kiểm tra nhân viên giao hàng mặc định
                                        trong cấu hình khu vực giao hàng.

                                    </div>

                                </div>

                                @if (!$laChuyenKhoan || $daThanhToan)

                                    <form method="POST"
                                        action="{{ route(
                                            'quan-ly.don-hang.chuan-bi',
                                            $donHang->id
                                        ) }}"
                                        class="mb-3">

                                        @csrf

                                        <button type="submit"
                                            class="btn btn-outline-primary">

                                            <i class="bi bi-arrow-repeat me-1"></i>

                                            Thử lại phân công tự động

                                        </button>

                                    </form>

                                @endif

                            @endif

                        @else

                            <div class="alert alert-warning">

                                Chưa tìm thấy thông tin phân công giao hàng.
                                Vui lòng kiểm tra dữ liệu đơn hàng.

                            </div>

                        @endif

                    @endif

                    {{-- Form phan cong thu cong hoac giao lai --}}

                    @if ($coThePhanCong)

                        @if ($giaoThatBai)

                            <h6 class="text-danger mt-4 mb-3">

                                <i class="bi bi-arrow-repeat me-1"></i>

                                Phân công giao lại

                            </h6>

                            <div class="alert alert-warning">

                                Chỉ phân công giao lại sau khi xác nhận
                                hàng hóa của lần giao trước đã được thu hồi
                                đầy đủ và chưa phát sinh giao dịch
                                thanh toán hoặc vỏ bình của lần giao đó.

                            </div>

                        @else

                            <h6 class="mt-3 mb-3">

                                Phân công thủ công

                            </h6>

                        @endif

                        @if ($nhanVienGiao->isEmpty())

                            <div class="alert alert-warning mb-0">

                                Chưa có nhân viên giao hàng trong hệ thống.

                            </div>

                        @else

                            <form action="{{ route(
                                'quan-ly.don-hang.phan-cong-giao',
                                $donHang->id
                            ) }}"
                                method="POST"
                                onsubmit="return confirm('Xác nhận phân công nhân viên giao hàng?');">

                                @csrf

                                <div class="mb-3">

                                    <label for="nhan_vien_giao_id"
                                        class="form-label">

                                        Nhân viên giao hàng

                                    </label>

                                    <select name="nhan_vien_giao_id"
                                        id="nhan_vien_giao_id"
                                        class="form-select @error('nhan_vien_giao_id') is-invalid @enderror"
                                        required>

                                        <option value="">

                                            -- Chọn nhân viên --

                                        </option>

                                        @foreach ($nhanVienGiao as $nv)

                                            <option value="{{ $nv->id }}"
                                                @selected(old('nhan_vien_giao_id') == $nv->id)>

                                                {{ $nv->name }}

                                            </option>

                                        @endforeach

                                    </select>

                                    @error('nhan_vien_giao_id')

                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                                {{-- Bat buoc xac nhan hang ve khi giao lai --}}

                                @if ($giaoThatBai)

                                    <div class="form-check mb-3">

                                        <input type="checkbox"
                                            class="form-check-input @error('xac_nhan_hang_ve') is-invalid @enderror"
                                            name="xac_nhan_hang_ve"
                                            id="xac_nhan_hang_ve"
                                            value="1"
                                            @checked(old('xac_nhan_hang_ve'))
                                            required>

                                        <label class="form-check-label"
                                            for="xac_nhan_hang_ve">

                                            Tôi xác nhận hàng hóa của lần giao
                                            trước đã được thu hồi đầy đủ
                                            và sẵn sàng giao lại.

                                        </label>

                                        @error('xac_nhan_hang_ve')

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                    </div>

                                @endif

                                <button type="submit"
                                    class="btn {{ $giaoThatBai
                                        ? 'btn-warning'
                                        : 'btn-primary' }}">

                                    <i class="bi bi-person-check me-1"></i>

                                    {{ $giaoThatBai
                                        ? 'Xác nhận phân công giao lại'
                                        : 'Phân công giao hàng' }}

                                </button>

                            </form>

                        @endif

                    @elseif ($giaoThatBai && !$laAdmin)

                        <div class="alert alert-warning mb-0">

                            <i class="bi bi-lock me-1"></i>

                            Chỉ quản trị viên mới có quyền
                            xác nhận và phân công giao lại.

                        </div>

                    @endif

                </div>

            </div>

        @endif

        {{-- ======================================= --}}
        {{-- Lich su xu ly don hang --}}
        {{-- ======================================= --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="mb-3">

                    <i class="bi bi-clock-history me-2"></i>

                    Lịch sử xử lý đơn hàng

                </h5>

                @forelse ($lichSuXuLy as $buoc)

                    <div class="d-flex gap-3 pb-3 mb-3
                        {{ !$loop->last ? 'border-bottom' : '' }}">

                        <div>

                            <i class="bi bi-check-circle-fill text-success"></i>

                        </div>

                        <div>

                            <div class="fw-semibold">

                                {{ $buoc['hanh_dong'] }}

                            </div>

                            <div>

                                <strong>Nhân viên:</strong>

                                {{ $buoc['nguoi_thuc_hien'] }}

                            </div>

                            <div class="text-muted small">

                                <i class="bi bi-calendar3 me-1"></i>

                                {{ \Carbon\Carbon::parse(
                                    $buoc['thoi_gian']
                                )->format('d/m/Y H:i') }}

                            </div>

                        </div>

                    </div>

                @empty

                    <p class="text-muted mb-0">

                        Đơn hàng chưa có thao tác xử lý nào được ghi nhận.

                    </p>

                @endforelse

            </div>

        </div>

        {{-- ======================================= --}}
        {{-- Doi soat thanh toan --}}
        {{-- ======================================= --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="mb-3">

                    <i class="bi bi-wallet2 me-1"></i>

                    Đối soát thanh toán

                </h5>

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <div class="text-muted">
                                Đã thu thành công
                            </div>

                            <div class="fs-5 fw-semibold text-success">

                                {{ number_format($tongDaThu, 0, ',', '.') }}đ

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <div class="text-muted">
                                Đã hoàn tiền thành công
                            </div>

                            <div class="fs-5 fw-semibold text-danger">

                                {{ number_format($tongDaHoan, 0, ',', '.') }}đ

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <div class="text-muted">
                                Thực nhận ròng
                            </div>

                            <div class="fs-5 fw-semibold text-primary">

                                {{ number_format($thucNhanRong, 0, ',', '.') }}đ

                            </div>

                        </div>

                    </div>

                </div>

                @if ($daGiao)

                    <p class="mt-3 mb-1">

                        <strong>Tiền mặt chênh lệch:</strong>

                        {{ $chenhLechTienMat > 0
                            ? 'Thu thêm'
                            : ($chenhLechTienMat < 0
                                ? 'Hoàn lại'
                                : 'Không phát sinh') }}

                        @if ($chenhLechTienMat != 0)

                            {{ number_format(
                                abs($chenhLechTienMat),
                                0,
                                ',',
                                '.'
                            ) }}đ

                        @endif

                    </p>

                    <p class="mb-0">

                        <strong>Đối chiếu tổng thanh toán:</strong>

                        @if (abs(
                            $thucNhanRong - (float) $donHang->tong_tien
                        ) < 0.01)

                            <span class="badge bg-success">

                                Khớp

                            </span>

                        @else

                            <span class="badge bg-warning text-dark">

                                Cần kiểm tra

                            </span>

                        @endif

                    </p>

                @else

                    <p class="text-muted small mt-3 mb-0">

                        Đơn chưa hoàn thành.
                        Số tiền thu hoặc hoàn có thể chưa đầy đủ.

                    </p>

                @endif

                @if ($phanCong && !empty($phanCong->ghi_chu))

                    <hr>

                    <div class="fw-semibold mb-1">

                        Ghi chú giao hàng và đối soát

                    </div>

                    <div class="text-break"
                        style="white-space: pre-line;">{{ $phanCong->ghi_chu }}</div>

                @endif

            </div>

        </div>

        {{-- ======================================= --}}
        {{-- Danh sach giao dich thanh toan --}}
        {{-- ======================================= --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="mb-3">

                    Giao dịch thanh toán

                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Mã giao dịch</th>

                                <th>Phương thức</th>

                                <th>Loại giao dịch</th>

                                <th>Số tiền</th>

                                <th>Trạng thái</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($giaoDich as $gd)

                                <tr>

                                    <td>
                                        {{ $gd->ma_giao_dich }}
                                    </td>

                                    <td>

                                        {{ match ($gd->phuong_thuc) {
                                            'cod' => 'COD/Tiền mặt',
                                            'chuyen_khoan' => 'Chuyển khoản (SePay)',
                                            'tien_mat' => 'Tiền mặt',
                                            default => $gd->phuong_thuc
                                        } }}

                                    </td>

                                    <td>

                                        @if ($gd->loai_giao_dich === 'hoan_tien')

                                            <span class="badge bg-info text-dark">

                                                Hoàn tiền

                                            </span>

                                        @else

                                            <span class="badge bg-primary">

                                                Thu tiền

                                            </span>

                                        @endif

                                    </td>

                                    <td class="{{ $gd->loai_giao_dich === 'hoan_tien'
                                        ? 'text-danger'
                                        : 'text-success' }}">

                                        {{ $gd->loai_giao_dich === 'hoan_tien'
                                            ? '-'
                                            : '+' }}{{ number_format(
                                                $gd->so_tien,
                                                0,
                                                ',',
                                                '.'
                                            ) }}đ

                                    </td>

                                    <td>

                                        @switch($gd->trang_thai)

                                            @case('thanh_cong')

                                                <span class="badge bg-success">

                                                    Thành công

                                                </span>

                                                @break

                                            @case('cho_xu_ly')

                                                <span class="badge bg-warning text-dark">

                                                    Chờ xử lý

                                                </span>

                                                @break

                                            @case('da_huy')

                                                <span class="badge bg-secondary">

                                                    Đã hủy

                                                </span>

                                                @break

                                            @default

                                                <span class="badge bg-danger">

                                                    {{ str_replace(
                                                        '_',
                                                        ' ',
                                                        $gd->trang_thai
                                                    ) }}

                                                </span>

                                        @endswitch

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center text-muted py-4">

                                        Chưa có giao dịch.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection