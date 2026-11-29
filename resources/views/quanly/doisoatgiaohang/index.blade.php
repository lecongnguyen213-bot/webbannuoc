
@extends('layouts.admin')

@section('title', 'Đối soát tiền giao hàng')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                Đối soát tiền giao hàng
            </h3>

            <div class="text-muted">
                Tổng tiền nhân viên đã thu từ các đơn
                giao thành công trong ngày.
            </div>
        </div>

        <form method="GET"
              action="{{ route('quan-ly.doi_soat_giao_hang.index') }}"
              class="d-flex gap-2">

            <input type="date"
                   name="ngay"
                   value="{{ $ngay }}"
                   class="form-control"
                   required>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>
                Xem
            </button>
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                Danh sách nhân viên giao hàng
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nhân viên</th>
                        <th class="text-center">
                            Đơn giao thành công
                        </th>
                        <th class="text-end">
                            Tổng tiền phải nộp
                        </th>
                        <th class="text-center">
                            Trạng thái
                        </th>
                        <th class="text-center">
                            Thao tác
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($danh_sach as $dong)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $dong->ten_nhan_vien }}
                                </div>

                                <small class="text-muted">
                                    ID: {{ $dong->nhan_vien_id }}
                                </small>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-primary">
                                    {{ $dong->so_don }}
                                </span>
                            </td>

                            <td class="text-end fw-bold">
                                {{ number_format(
                                    $dong->doi_soat->tien_phai_nop
                                        ?? $dong->tien_phai_nop,
                                    0,
                                    ',',
                                    '.'
                                ) }}đ
                            </td>

                            <td class="text-center">
                                @if($dong->doi_soat)
                                    @if($dong->doi_soat->trang_thai === 'du_tien')
                                        <span class="badge bg-success">
                                            Đã nhận đủ
                                        </span>
                                    @elseif($dong->doi_soat->trang_thai === 'thieu_tien')
                                        <span class="badge bg-danger">
                                            Nhận thiếu
                                        </span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Nhận thừa
                                        </span>
                                    @endif
                                @elseif(!empty($dong->canh_bao))
                                    <span class="badge bg-warning text-dark">
                                        Cần kiểm tra
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Chưa xác nhận
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a class="btn btn-outline-primary btn-sm"
                                   href="{{ route(
                                       'quan-ly.doi_soat_giao_hang.show',
                                       [
                                           'nhan_vien_id' => $dong->nhan_vien_id,
                                           'ngay' => $ngay,
                                       ]
                                   ) }}">
                                    <i class="bi bi-eye me-1"></i>
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Không có đơn giao thành công
                                trong ngày được chọn.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
