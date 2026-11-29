@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')
    @php
        $dsTrangThai = [
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_xac_nhan' => 'Đã xác nhận',
            'dang_chuan_bi' => 'Đang chuẩn bị',
            'dang_giao' => 'Đang giao',
            'da_giao' => 'Đã giao',
            'da_huy' => 'Đã hủy',
        ];

        $dsThanhToan = [
            'chua_thanh_toan' => 'Chưa thanh toán',
            'da_thanh_toan' => 'Đã thanh toán',
            'hoan_tien' => 'Hoàn tiền',
        ];

        $mauTrangThai = [
            'cho_xac_nhan' => 'warning text-dark',
            'da_xac_nhan' => 'info text-dark',
            'dang_chuan_bi' => 'primary',
            'dang_giao' => 'primary',
            'da_giao' => 'success',
            'da_huy' => 'danger',
        ];
    @endphp

    <div class="container-fluid py-4">

        <h2 class="mb-4">Quản lý đơn hàng</h2>

        {{-- Thông báo --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        {{-- Bộ lọc --}}
        <form method="GET" action="{{ route('quan-ly.don-hang.index') }}" class="row g-3 mb-4">

            <div class="col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Mã đơn, tên hoặc số điện thoại"
                    value="{{ $tuKhoa }}">
            </div>

            <div class="col-md-3">
                <select name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái đơn</option>

                    @foreach ($dsTrangThai as $value => $label)
                        <option value="{{ $value }}" @selected($trangThai === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select name="thanh_toan" class="form-select">
                    <option value="">Tất cả thanh toán</option>

                    @foreach ($dsThanhToan as $value => $label)
                        <option value="{{ $value }}" @selected($thanhToan === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm
                </button>
            </div>
        </form>

        {{-- Thống kê tổng tiền --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between
                                align-items-center gap-3">

                    <div>
                        <h5 class="mb-1">
                            <i class="bi bi-cash-stack me-2"></i>
                            Tổng tiền đơn hàng
                        </h5>

                        <div class="text-muted">
                            Tổng giá trị các đơn hàng theo bộ lọc hiện tại
                        </div>
                    </div>

                    <h3 class="mb-0 text-primary fw-bold">
                        {{ number_format($tongTienDonHang, 0, ',', '.') }}đ
                    </h3>

                </div>
            </div>
        </div>

        {{-- Bảng đơn hàng --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Người nhận</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái đơn</th>
                        <th>Thanh toán</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($donHangs as $don)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $don->ma_don_hang }}
                                    </td>

                                    <td>
                                        {{ $don->ten_nguoi_nhan }}

                                        <div class="text-muted">
                                            <small>
                                                {{ $don->so_dien_thoai_nhan }}
                                            </small>
                                        </div>
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($don->ngay_dat)
                        ->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="fw-semibold text-primary">
                                        {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $mauTrangThai[$don->trang_thai] ?? 'secondary' }}">
                                            {{ $dsTrangThai[$don->trang_thai] ?? $don->trang_thai }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($don->trang_thai_thanh_toan === 'da_thanh_toan')
                                            <span class="badge bg-success">
                                                Đã thanh toán
                                            </span>
                                        @elseif ($don->trang_thai_thanh_toan === 'hoan_tien')
                                            <span class="badge bg-info text-dark">
                                                Hoàn tiền
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Chưa thanh toán
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('quan-ly.don-hang.show', $don->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Xem
                                        </a>
                                    </td>
                                </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Không tìm thấy đơn hàng.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Phân trang --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $donHangs->withQueryString()->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection