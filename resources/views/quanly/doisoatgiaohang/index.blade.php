@extends('layouts.admin')

@section('title', 'Đối soát cuối ngày')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Đối soát cuối ngày
            </h3>

            <p class="text-muted mb-0">
                Kiểm tra tiền thực thu và bàn giao tiền theo nhân viên.
            </p>

        </div>

        <form method="GET"
            action="{{ route('quan-ly.doi_soat_giao_hang.index') }}"
            class="d-flex align-items-center gap-2">

            <input type="hidden" name="loai" value="{{ $loai }}">

            <input type="date"
                name="ngay"
                value="{{ $ngay }}"
                max="{{ $hom_nay }}"
                class="form-control"
                required>

            <button type="submit" class="btn btn-primary">
                Xem
            </button>

        </form>

    </div>

    {{-- Chuyen loai doi soat --}}

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route(
            'quan-ly.doi_soat_giao_hang.index',
            ['loai' => 'giao_hang', 'ngay' => $ngay]
        ) }}"
            class="btn {{ $loai === 'giao_hang'
                ? 'btn-primary'
                : 'btn-outline-primary' }}">

            <i class="bi bi-truck me-1"></i>

            Đối soát giao hàng

        </a>

        <a href="{{ route(
            'quan-ly.doi_soat_giao_hang.index',
            ['loai' => 'tien_mat', 'ngay' => $ngay]
        ) }}"
            class="btn {{ $loai === 'tien_mat'
                ? 'btn-primary'
                : 'btn-outline-primary' }}">

            <i class="bi bi-cash-stack me-1"></i>

            Đối soát tiền mặt

        </a>

    </div>

    @if ($errors->any())

        <div class="alert alert-danger">

            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    @if ($ngay === $hom_nay)

        <div class="alert alert-warning">

            Ngày kinh doanh chưa kết thúc.
            Hiện tại chỉ có thể xem, chưa thể xác nhận đối soát.

        </div>

    @endif

    @if (!empty($canh_bao_chung))

        <div class="alert alert-danger">

            <strong>Giao dịch cần kiểm tra:</strong>

            <ul class="mb-0 mt-2">

                @foreach ($canh_bao_chung as $loi)
                    <li>{{ $loi }}</li>
                @endforeach

            </ul>

            <div class="mt-2">
                Tạm khóa chức năng chốt đối soát
                cho đến khi xử lý các giao dịch bất thường.
            </div>

        </div>

    @endif

    {{-- Tong hop --}}

    <div class="row g-3 mb-4">

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Số nhân viên</div>

                    <h3 class="text-primary mb-0">
                        {{ $danh_sach->count() }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tổng thu hợp lệ</div>

                    <h4 class="text-success mb-0">

                        {{ number_format(
                            $danh_sach->sum('tong_thu'),
                            0, ',', '.'
                        ) }}đ

                    </h4>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tổng tiền hoàn</div>

                    <h4 class="text-danger mb-0">

                        {{ number_format(
                            $danh_sach->sum('tong_hoan'),
                            0, ',', '.'
                        ) }}đ

                    </h4>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tổng phải nộp hợp lệ</div>

                    <h4 class="text-primary mb-0">

                        {{ number_format(
                            $danh_sach->sum('tien_phai_nop'),
                            0, ',', '.'
                        ) }}đ

                    </h4>

                </div>

            </div>

        </div>

    </div>

    {{-- Danh sach nhan vien --}}

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-bold">

                {{ $loai === 'giao_hang'
                    ? 'Danh sách nhân viên giao hàng'
                    : 'Danh sách nhân viên thu tiền mặt' }}

            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th>Nhân viên</th>
                        <th>Số đơn</th>
                        <th>Tiền thu</th>
                        <th>Tiền hoàn</th>
                        <th>Phải nộp</th>
                        <th>Thực nộp</th>
                        <th>Chênh lệch</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($danh_sach as $dong)

                        <tr>

                            <td class="fw-semibold">
                                {{ $dong->ten_nhan_vien }}
                            </td>

                            <td>{{ $dong->so_don }}</td>

                            <td>
                                {{ number_format(
                                    $dong->tong_thu, 0, ',', '.'
                                ) }}đ
                            </td>

                            <td>
                                {{ number_format(
                                    $dong->tong_hoan, 0, ',', '.'
                                ) }}đ
                            </td>

                            <td class="fw-bold text-primary">

                                {{ number_format(
                                    $dong->tien_phai_nop, 0, ',', '.'
                                ) }}đ

                            </td>

                            <td>

                                {{ $dong->doi_soat
                                    ? number_format(
                                        $dong->doi_soat->tien_da_nop,
                                        0, ',', '.'
                                    ) . 'đ'
                                    : '—' }}

                            </td>

                            <td>

                                {{ $dong->doi_soat
                                    ? number_format(
                                        $dong->doi_soat->chenh_lech,
                                        0, ',', '.'
                                    ) . 'đ'
                                    : '—' }}

                            </td>

                            <td>

                                @if ($dong->doi_soat)

                                    @switch($dong->doi_soat->trang_thai)

                                        @case('du_tien')

                                            <span class="badge bg-success">
                                                Đủ tiền
                                            </span>

                                            @break

                                        @case('thieu_tien')

                                            <span class="badge bg-danger">
                                                Thiếu tiền
                                            </span>

                                            @break

                                        @case('thua_tien')

                                            <span class="badge bg-info text-dark">
                                                Thừa tiền
                                            </span>

                                            @break

                                    @endswitch

                                @elseif (
                                    !empty($dong->canh_bao)
                                    || !empty($canh_bao_chung)
                                )

                                    <span class="badge bg-warning text-dark">
                                        Cần kiểm tra
                                    </span>

                                @elseif ($ngay === $hom_nay)

                                    <span class="badge bg-secondary">
                                        Chưa hết ngày
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        Chờ đối soát
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route(
                                    'quan-ly.doi_soat_giao_hang.show',
                                    [
                                        'nhan_vien_id' => $dong->nhan_vien_id,
                                        'ngay' => $ngay,
                                        'loai' => $loai,
                                    ]
                                ) }}"
                                    class="btn btn-outline-primary btn-sm">

                                    Chi tiết

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center text-muted py-5">

                                Không có dữ liệu trong ngày được chọn.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection