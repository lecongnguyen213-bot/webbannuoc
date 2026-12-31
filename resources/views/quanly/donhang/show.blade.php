@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="container py-4">

        <a href="{{ route('quan-ly.don-hang.index') }}" class="btn btn-outline-secondary mb-3">
            ← Danh sách đơn hàng
        </a>

        <h2>Đơn hàng {{ $donHang->ma_don_hang }}</h2>

        @php
            $laDonPos = str_starts_with(
                (string) $donHang->ma_don_hang,
                'POS-'
            );
            $laChuyenKhoan = $donHang->phuong_thuc_thanh_toan === 'chuyen_khoan';
            $daThanhToan = $donHang->trang_thai_thanh_toan === 'da_thanh_toan';
            // Tổng hợp thanh toán từ dữ liệu đã được Controller cung cấp.
            $giaoDichThanhCong = $giaoDich->where('trang_thai', 'thanh_cong');
            $tongDaThu = (float) $giaoDichThanhCong
                ->where('loai_giao_dich', 'thanh_toan')->sum('so_tien');
            $tongDaHoan = (float) $giaoDichThanhCong
                ->where('loai_giao_dich', 'hoan_tien')->sum('so_tien');
            $thucNhanRong = $tongDaThu - $tongDaHoan;
            $chenhLechTienMat = (float) $giaoDichThanhCong
                ->where('phuong_thuc', 'tien_mat')
                ->sum(function ($gd) {
                    return $gd->loai_giao_dich === 'hoan_tien'
                        ? -(float) $gd->so_tien : (float) $gd->so_tien;
                });
            $daGiao = $donHang->trang_thai === 'da_giao';
            $chenhLechCoc = $daGiao
                ? $tienCocThucTe - (float) $donHang->tien_coc_vo_du_kien
                : null;
        @endphp

        <div class="card my-4">
            <div class="card-body">
                <h5>Thông tin giao hàng</h5>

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
                    <strong>Trạng thái đơn hàng:</strong>
                    {{ str_replace('_', ' ', $donHang->trang_thai) }}
                </p>

                <p>
                    <strong>Phương thức thanh toán:</strong>
                    {{ $laChuyenKhoan ? 'Chuyển khoản ngân hàng' : 'COD' }}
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

        <h4>Sản phẩm trong đơn</h4>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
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
                            <td>{{ $item->ten_san_pham }}</td>
                            <td>{{ $item->so_luong }}</td>
                            <td>
                                {{ number_format($item->don_gia, 0, ',', '.') }}đ
                            </td>
                            <td>
                                {{ number_format($item->thanh_tien, 0, ',', '.') }}đ
                            </td>
                            <td>
                                {{ $item->la_qua_tang ? 'Quà tặng' : 'Mua' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card my-4">
            <div class="card-body">
                <h5>Tổng kết thanh toán</h5>

                <p>
                    Tiền nước sau giảm:
                    {{ number_format($donHang->tong_tien_hang, 0, ',', '.') }}đ
                </p>

                <p>
                    Tiền cọc vỏ dự kiến:
                    {{ number_format($donHang->tien_coc_vo_du_kien, 0, ',', '.') }}đ
                </p>

                @if ($daGiao)
                    <p>
                        <strong>Tiền cọc vỏ thực tế:</strong>
                        {{ number_format($tienCocThucTe, 0, ',', '.') }}đ
                    </p>
                    <p>
                        <strong>Chênh lệch tiền cọc:</strong>
                        <span class="{{ $chenhLechCoc > 0 ? 'text-danger' : ($chenhLechCoc < 0 ? 'text-success' : '') }}">
                            {{ $chenhLechCoc > 0 ? '+' : '' }}{{ number_format($chenhLechCoc, 0, ',', '.') }}đ
                        </span>
                    </p>
                @else
                    <p class="text-muted small">Tiền cọc thực tế sẽ được xác định khi giao hàng hoàn tất.</p>
                @endif

                <p>
                    Phí giao hàng:
                    {{ number_format($donHang->phi_giao_hang, 0, ',', '.') }}đ
                </p>

                <h4>
                    Tổng thanh toán:
                    {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ
                </h4>
            </div>
        </div>

        @if ($khuyenMai)
            <div class="card my-4">
                <div class="card-body">
                    <h5>Khuyến mãi áp dụng</h5>
                    <p>{{ $khuyenMai->ten_khuyen_mai }}</p>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng">
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng">
                </button>
            </div>
        @endif

        {{-- Xu ly rieng cho don POS --}}

        @if ($laDonPos)

            @if ($donHang->trang_thai === 'cho_xac_nhan')

                <div class="alert alert-warning">

                    <h5>Đơn POS đang chờ duyệt</h5>

                    <p>
                        Đơn hàng chưa được phép bàn giao.
                        Vui lòng xử lý yêu cầu tại phân hệ công nợ.
                    </p>

                    @if ($congNoPos)

                        <a href="{{ route(
                                'quan-ly.cong-no.show',
                                $congNoPos->id
                            ) }}" class="btn btn-warning">
                            Xem công nợ
                        </a>

                    @else

                        <p class="mb-0">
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

                        <form method="POST" action="{{ route(
                                'quan-ly.pos.don-hang.ban-giao',
                                $donHang->id
                            ) }}" onsubmit="return confirm('Xác nhận đã bàn giao hàng cho khách?')">

                            @csrf

                            <button type="submit" class="btn btn-success">
                                Xác nhận bàn giao tại quầy
                            </button>

                        </form>

                    @else

                        <p class="text-danger">
                            Công nợ chưa đủ điều kiện bàn giao.
                        </p>

                    @endif

                </div>

            @elseif ($donHang->trang_thai === 'da_giao')

                <div class="alert alert-success">

                    <strong>
                        Đã hoàn thành bán hàng tại quầy.
                    </strong>

                </div>

            @endif

        @elseif ($donHang->trang_thai === 'cho_xac_nhan')
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="mb-2">Xử lý đơn hàng</h5>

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
                                đã thanh toán đơn hàng này.
                            </p>

                            <p class="mb-2">
                                <strong>Số tiền cần thanh toán:</strong>
                                {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ
                            </p>

                            <p class="mb-0">
                                <strong>Nội dung chuyển khoản:</strong>
                                <code>{{ $donHang->ma_don_hang }}</code>
                            </p>
                        </div>

                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="bi bi-lock me-1"></i>
                            Chưa thể xác nhận đơn hàng
                        </button>

                        <div class="form-text mt-2">
                            Khi SePay đối chiếu giao dịch thành công,
                            trạng thái thanh toán sẽ được cập nhật.
                            Tải lại trang để xem trạng thái mới nhất.
                        </div>

                    @else

                        @if ($laChuyenKhoan)
                            <div class="alert alert-success">
                                <strong>
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Đã thanh toán
                                </strong>

                                <p class="mb-0 mt-2">
                                    Hệ thống đã ghi nhận thanh toán thành công.
                                    Nhân viên có thể xác nhận đơn hàng
                                    và tiếp tục quy trình xử lý.
                                </p>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <strong>Đơn hàng COD</strong>

                                <p class="mb-0 mt-2">
                                    Xác nhận đơn hàng để tiếp tục chuẩn bị
                                    và giao hàng. Tiền COD sẽ được ghi nhận
                                    khi nhân viên hoàn thành giao hàng
                                    và xác nhận đã thu tiền.
                                </p>
                            </div>
                        @endif

                        <form action="{{ route('quan-ly.don-hang.xac-nhan', $donHang->id) }}" method="POST"
                            onsubmit="return confirm('Bạn chắc chắn muốn xác nhận đơn hàng này?');">

                            @csrf

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Xác nhận đơn hàng
                            </button>
                        </form>

                    @endif

                </div>
            </div>

        @elseif ($donHang->trang_thai === 'da_xac_nhan')

            <div class="alert alert-info">
                <strong>Đơn hàng đã được xác nhận.</strong>

                @if ($donHang->ngay_xac_nhan)
                    <div class="mt-1">
                        Thời gian xác nhận:
                        {{ \Carbon\Carbon::parse($donHang->ngay_xac_nhan)->format('d/m/Y H:i') }}
                    </div>
                @endif

                @if ($laChuyenKhoan && !$daThanhToan)
                    <div class="alert alert-warning mt-3 mb-0">
                        Đơn chuyển khoản chưa được xác nhận thanh toán.
                        Không thể bắt đầu chuẩn bị và xuất kho.
                    </div>
                @endif
            </div>

        @endif

        {{-- Phân công giao hàng --}}
        @if (
                !$laDonPos
                && $donHang->trang_thai === 'dang_chuan_bi'
            )

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <h5 class="mb-3">
                        <i class="bi bi-truck me-2"></i>
                        Phân công giao hàng
                    </h5>

                    @if ($phanCong)

                        <div class="alert alert-info mb-0">
                            <div>
                                <strong>Nhân viên giao hàng:</strong>
                                {{ $phanCong->ten_nhan_vien_giao }}
                            </div>

                            <div class="mt-2">
                                <strong>Trạng thái:</strong>

                                @if ($phanCong->trang_thai === 'cho_giao')
                                    Chờ giao
                                @elseif ($phanCong->trang_thai === 'dang_giao')
                                    Đang giao
                                @elseif ($phanCong->trang_thai === 'giao_thanh_cong')
                                    Giao thành công
                                @else
                                    Giao thất bại
                                @endif
                            </div>

                            <div class="mt-2">
                                <strong>Ngày phân công:</strong>
                                {{ \Carbon\Carbon::parse($phanCong->ngay_phan_cong)->format('d/m/Y H:i') }}
                            </div>
                        </div>

                    @else

                        <p class="text-muted">
                            Chọn nhân viên phụ trách giao đơn hàng này.
                        </p>

                        @if ($nhanVienGiao->isEmpty())

                            <div class="alert alert-warning mb-0">
                                Chưa có nhân viên giao hàng trong hệ thống.
                            </div>

                        @else

                            <form action="{{ route('quan-ly.don-hang.phan-cong-giao', $donHang->id) }}" method="POST"
                                onsubmit="return confirm('Xác nhận phân công nhân viên giao hàng?');">

                                @csrf

                                <div class="mb-3">
                                    <label for="nhan_vien_giao_id" class="form-label">
                                        Nhân viên giao hàng
                                    </label>

                                    <select name="nhan_vien_giao_id" id="nhan_vien_giao_id"
                                        class="form-select @error('nhan_vien_giao_id') is-invalid @enderror" required>

                                        <option value="">
                                            -- Chọn nhân viên --
                                        </option>

                                        @foreach ($nhanVienGiao as $nv)
                                            <option value="{{ $nv->id }}" @selected(old('nhan_vien_giao_id') == $nv->id)>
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

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-person-check me-1"></i>
                                    Phân công giao hàng
                                </button>
                            </form>

                        @endif

                    @endif

                </div>
            </div>

        @endif

        {{-- Lịch sử thao tác --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">
                    <i class="bi bi-clock-history me-2"></i>
                    Lịch sử xử lý đơn hàng
                </h5>

                @forelse ($lichSuXuLy as $buoc)
                    <div class="d-flex gap-3 pb-3 mb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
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
                                {{ \Carbon\Carbon::parse($buoc['thoi_gian'])->format('d/m/Y H:i') }}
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

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3">Đối soát thanh toán</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted">Đã thu thành công</div>
                            <div class="fs-5 fw-semibold">{{ number_format($tongDaThu, 0, ',', '.') }}đ</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted">Đã hoàn thành công</div>
                            <div class="fs-5 fw-semibold">{{ number_format($tongDaHoan, 0, ',', '.') }}đ</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted">Thực nhận ròng</div>
                            <div class="fs-5 fw-semibold">{{ number_format($thucNhanRong, 0, ',', '.') }}đ</div>
                        </div>
                    </div>
                </div>
                @if ($daGiao)
                    <p class="mt-3 mb-1"><strong>Tiền mặt chênh lệch:</strong>
                        {{ $chenhLechTienMat > 0 ? 'Thu thêm' : ($chenhLechTienMat < 0 ? 'Hoàn lại' : 'Không phát sinh') }}
                        @if ($chenhLechTienMat != 0)
                            {{ number_format(abs($chenhLechTienMat), 0, ',', '.') }}đ
                        @endif
                    </p>
                    <p class="mb-0"><strong>Đối chiếu tổng thanh toán:</strong>
                        @if (abs($thucNhanRong - (float) $donHang->tong_tien) < 0.01)
                            <span class="badge bg-success">Khớp</span>
                        @else
                            <span class="badge bg-warning text-dark">Cần kiểm tra</span>
                        @endif
                    </p>
                @else
                    <p class="text-muted small mt-3 mb-0">Đơn chưa giao xong; số tiền thu/hoàn có thể chưa hoàn tất.</p>
                @endif
                @if ($phanCong && !empty($phanCong->ghi_chu))
                    <hr>
                    <div class="fw-semibold mb-1">Ghi chú giao hàng và đối soát</div>
                    <div class="text-break" style="white-space: pre-line">{{ $phanCong->ghi_chu }}</div>
                @endif
            </div>
        </div>

        <h4>Giao dịch thanh toán</h4>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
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
                            <td>{{ $gd->ma_giao_dich }}</td>
                            <td>
                                {{ match ($gd->phuong_thuc) { 'cod' => 'COD', 'chuyen_khoan' => 'Chuyển khoản (SePay)', 'tien_mat' => 'Tiền mặt', default => $gd->phuong_thuc} }}
                            </td>
                            <td>
                                @if ($gd->loai_giao_dich === 'hoan_tien')
                                    <span class="badge bg-info text-dark">Hoàn tiền</span>
                                @else
                                    <span class="badge bg-primary">Thu tiền</span>
                                @endif
                            </td>
                            <td>
                                {{ $gd->loai_giao_dich === 'hoan_tien' ? '-' : '+' }}{{ number_format($gd->so_tien, 0, ',', '.') }}đ
                            </td>
                            <td>
                                @if ($gd->trang_thai === 'thanh_cong')
                                    <span class="badge bg-success">
                                        Thành công
                                    </span>
                                @elseif ($gd->trang_thai === 'cho_xu_ly')
                                    <span class="badge bg-warning text-dark">
                                        Chờ xử lý
                                    </span>
                                @elseif ($gd->trang_thai === 'da_huy')
                                    <span class="badge bg-secondary">
                                        Đã hủy
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        {{ str_replace('_', ' ', $gd->trang_thai) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Chưa có giao dịch.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection