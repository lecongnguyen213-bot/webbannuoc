
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Đơn hàng được phân công</h3>
            <p class="text-muted mb-0">
                Danh sách đơn hàng giao cho tài khoản của bạn.
            </p>
        </div>
    </div>

    @if ($donHangs->isEmpty())
        <div class="alert alert-info">
            Bạn chưa được phân công đơn hàng nào.
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Người nhận</th>
                            <th>Điện thoại</th>
                            <th>Địa chỉ</th>
                            <th>Trạng thái giao</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donHangs as $don)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $don->ma_don_hang }}
                                </td>

                                <td>{{ $don->ten_nguoi_nhan }}</td>

                                <td>{{ $don->so_dien_thoai_nhan }}</td>

                                <td>{{ $don->dia_chi_giao }}</td>

                                <td>
                                    @if ($don->trang_thai_giao === 'cho_giao')
                                        <span class="badge bg-warning text-dark">
                                            Chờ nhận đơn
                                        </span>
                                    @elseif ($don->trang_thai_giao === 'dang_giao')
                                        <span class="badge bg-primary">
                                            Đang giao
                                        </span>
                                    @elseif ($don->trang_thai_giao === 'giao_thanh_cong')
                                        <span class="badge bg-success">
                                            Hoàn thành
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Giao thất bại
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('giao-hang.don-hang.show', $don->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                        Xem đơn
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $donHangs->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>
@endsection
