
@extends('layouts.admin')

@section('title', 'Xác nhận tiền giao hàng')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Xác nhận tiền giao hàng</h3>
            <div class="text-muted">
                {{ $nhan_vien->name }}
                · {{ \Carbon\Carbon::parse($ngay)->format('d/m/Y') }}
            </div>
        </div>

        <a href="{{ route(
            'quan-ly.doi_soat_giao_hang.index',
            ['ngay' => $ngay]
        ) }}"
           class="btn btn-outline-secondary">
            Quay lại
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($thong_ke['canh_bao'])
        <div class="alert alert-warning">
            <strong>Cần kiểm tra giao dịch:</strong>
            <ul class="mb-0">
                @foreach($thong_ke['canh_bao'] as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">
                        Đơn giao thành công
                    </div>
                    <h3>
                        {{ $doi_soat->so_don_thanh_cong
                            ?? $thong_ke['so_don'] }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">
                        Tiền phải nộp
                    </div>
                    <h3>
                        {{ number_format(
                            $doi_soat->tien_phai_nop
                                ?? $thong_ke['tien_phai_nop'],
                            0,
                            ',',
                            '.'
                        ) }}đ
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">
                        Trạng thái
                    </div>
                    <h5 class="mt-2">
                        {{ $doi_soat
                            ? 'Đã xác nhận'
                            : 'Chưa xác nhận' }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Đơn giao thành công trong ngày
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Thanh toán</th>
                        <th class="text-end">Đã thu</th>
                        <th class="text-end">Đã hoàn</th>
                        <th class="text-end">Phải nộp</th>
                        <th>Kiểm tra</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($thong_ke['chi_tiet'] as $dong)
                        <tr>
                            <td>
                                {{ $dong['ma_don_hang'] }}
                            </td>

                            <td>
                                {{ $dong['phuong_thuc'] === 'cod'
                                    ? 'COD'
                                    : 'SePay' }}
                            </td>

                            <td class="text-end">
                                {{ number_format(
                                    $dong['tien_thu'],
                                    0,
                                    ',',
                                    '.'
                                ) }}đ
                            </td>

                            <td class="text-end">
                                {{ number_format(
                                    $dong['tien_hoan'],
                                    0,
                                    ',',
                                    '.'
                                ) }}đ
                            </td>

                            <td class="text-end">
                                {{ number_format(
                                    $dong['tien_phai_nop'],
                                    0,
                                    ',',
                                    '.'
                                ) }}đ
                            </td>

                            <td>
                                @if($dong['canh_bao'])
                                    <span class="badge bg-warning text-dark">
                                        Cần kiểm tra
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Hợp lệ
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Không có đơn đã giao.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($doi_soat)
        <div class="alert alert-success">
            <strong>Đã xác nhận.</strong>
            Admin nhận
            {{ number_format(
                $doi_soat->tien_da_nop,
                0,
                ',',
                '.'
            ) }}đ.

            Chênh lệch
            {{ number_format(
                $doi_soat->chenh_lech,
                0,
                ',',
                '.'
            ) }}đ
            ({{ $doi_soat->trang_thai }}).

            <div class="small mt-2">
                Danh sách đơn bên trên là dữ liệu hiện tại,
                không phải bản chụp tại thời điểm xác nhận.
            </div>
        </div>

    @elseif(
        $thong_ke['canh_bao']
        || $thong_ke['so_don'] === 0
        || $ngay >= now()->toDateString()
        || $thong_ke['tien_phai_nop'] < 0
    )
        <div class="alert alert-secondary">
            Chưa thể xác nhận: ngày chưa kết thúc,
            không có đơn hoặc còn giao dịch cần kiểm tra.
        </div>

    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold">
                    Admin xác nhận tiền thực nhận
                </h5>

                <form method="POST"
                      action="{{ route(
                          'quan-ly.doi_soat_giao_hang.xac_nhan',
                          ['nhan_vien_id' => $nhan_vien->id]
                      ) }}">
                    @csrf

                    <input type="hidden"
                           name="ngay_doi_soat"
                           value="{{ $ngay }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tiền thực nhận (VNĐ)
                        </label>

                        <input type="number"
                               name="tien_da_nop"
                               min="0"
                               step="1"
                               required
                               value="{{ old(
                                   'tien_da_nop',
                                   $thong_ke['tien_phai_nop']
                               ) }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Ghi chú (không bắt buộc)
                        </label>

                        <textarea name="ghi_chu"
                                  rows="2"
                                  class="form-control">{{ old('ghi_chu') }}</textarea>
                    </div>

                    <button class="btn btn-primary"
                            onclick="return confirm(
                                'Xác nhận bàn giao tiền? Sau khi lưu không thể xác nhận lại.'
                            )">
                        Xác nhận nhận tiền
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
