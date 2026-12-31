@extends('layouts.admin')

@section('title', 'Chi tiết đối soát')

@section('content')

<div class="container-fluid px-0">

    @php

        $phaiNop = $doi_soat->tien_phai_nop
            ?? $thong_ke['tien_phai_nop'];

        $tongThu = $doi_soat->tong_tien_thu
            ?? $thong_ke['tong_thu'];

        $tongHoan = $doi_soat->tong_tien_hoan
            ?? $thong_ke['tong_hoan'];

    @endphp

    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                {{ $loai === 'giao_hang'
                    ? 'Đối soát giao hàng'
                    : 'Đối soát tiền mặt' }}

            </h3>

            <div class="text-muted">

                {{ $nhan_vien->name }}

                ·

                {{ \Carbon\Carbon::parse($ngay)->format('d/m/Y') }}

            </div>

        </div>

        <a href="{{ route(
            'quan-ly.doi_soat_giao_hang.index',
            ['ngay' => $ngay, 'loai' => $loai]
        ) }}" class="btn btn-outline-secondary align-self-start">

            <i class="bi bi-arrow-left me-1"></i>

            Quay lại

        </a>

    </div>

    @if (session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    @if (!$doi_soat && (
        !empty($thong_ke['canh_bao'])
        || !empty($canh_bao_chung)
    ))

        <div class="alert alert-warning">

            <strong>Giao dịch cần kiểm tra:</strong>

            <ul class="mb-0 mt-2">

                @foreach (array_merge(
                    $thong_ke['canh_bao'],
                    $canh_bao_chung
                ) as $loi)

                    <li>{{ $loi }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if ($doi_soat && $du_lieu_thay_doi)

        <div class="alert alert-warning">

            Dữ liệu hiện tại đã thay đổi sau khi chốt đối soát.
            Bên dưới vẫn hiển thị dữ liệu đã lưu lúc xác nhận.
            Admin cần kiểm tra riêng những thay đổi phát sinh sau chốt.

        </div>

    @endif

    @if ($doi_soat && !$du_lieu_chot)

        <div class="alert alert-warning">

            Đây là bản đối soát được tạo trước khi nâng cấp.
            Hệ thống còn lưu tổng tiền đã chốt nhưng không có
            bản chụp danh sách giao dịch tại thời điểm chốt.

        </div>

    @endif

    {{-- Thong ke --}}

    <div class="row g-3 mb-4">

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Số đơn hàng</div>

                    <h3>{{ $so_don }}</h3>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tổng thực thu</div>

                    <h4 class="text-success">

                        {{ number_format($tongThu, 0, ',', '.') }}đ

                    </h4>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tổng thực hoàn</div>

                    <h4 class="text-danger">

                        {{ number_format($tongHoan, 0, ',', '.') }}đ

                    </h4>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-muted">Tiền phải nộp</div>

                    <h4 class="text-primary">

                        {{ number_format($phaiNop, 0, ',', '.') }}đ

                    </h4>

                </div>

            </div>

        </div>

    </div>

    @if ($phaiNop < 0)

        <div class="alert alert-info">

            Cửa hàng cần bù lại cho nhân viên:

            <strong>

                {{ number_format(abs($phaiNop), 0, ',', '.') }}đ

            </strong>

        </div>

    @endif

    {{-- Danh sach giao dich --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">

                Danh sách đơn và giao dịch

            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Mã đơn</th>
                        <th>Nguồn giao dịch</th>
                        <th>Tiền thu</th>
                        <th>Tiền hoàn</th>
                        <th>Phải nộp</th>
                        <th>Kiểm tra</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($chi_tiet as $dong)

                        <tr>

                            <td>

                                <a href="{{ route(
                                    'quan-ly.don-hang.show',
                                    $dong['don_hang_id']
                                ) }}">

                                    {{ $dong['ma_don_hang'] }}

                                </a>

                                @foreach ($dong['giao_dich'] as $gd)

                                    <div class="small text-muted text-break">

                                        {{ $gd['ma_giao_dich'] }}

                                    </div>

                                @endforeach

                            </td>

                            <td>

                                {{ $dong['nguon'] }}

                                @if ($loai === 'giao_hang')

                                    <div class="small text-muted">

                                        {{ $dong['phuong_thuc'] === 'cod'
                                            ? 'COD'
                                            : 'Chuyển khoản' }}

                                    </div>

                                @endif

                            </td>

                            <td class="text-success">

                                {{ number_format(
                                    $dong['tien_thu'], 0, ',', '.'
                                ) }}đ

                            </td>

                            <td class="text-danger">

                                {{ number_format(
                                    $dong['tien_hoan'], 0, ',', '.'
                                ) }}đ

                            </td>

                            <td class="fw-semibold">

                                {{ number_format(
                                    $dong['tien_phai_nop'], 0, ',', '.'
                                ) }}đ

                            </td>

                            <td>

                                @if (empty($dong['canh_bao']))

                                    <span class="badge bg-success">
                                        Hợp lệ
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        Cần kiểm tra
                                    </span>

                                    @foreach ($dong['canh_bao'] as $loi)

                                        <div class="small text-danger">

                                            {{ $loi }}

                                        </div>

                                    @endforeach

                                    <div class="small text-muted">

                                        Chưa tính vào tổng đối soát.

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-4 text-muted">

                                Chưa có chi tiết giao dịch.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Ket qua da chot --}}

    @if ($doi_soat)

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h5 class="mb-3">

                    <i class="bi bi-lock-fill me-1"></i>

                    Kết quả đối soát đã xác nhận

                </h5>

                <p>

                    <strong>Tiền phải nộp:</strong>

                    {{ number_format(
                        $doi_soat->tien_phai_nop,
                        0, ',', '.'
                    ) }}đ

                </p>

                <p>

                    <strong>Tiền thực nộp:</strong>

                    {{ number_format(
                        $doi_soat->tien_da_nop,
                        0, ',', '.'
                    ) }}đ

                </p>

                <p>

                    <strong>Chênh lệch:</strong>

                    {{ number_format(
                        $doi_soat->chenh_lech,
                        0, ',', '.'
                    ) }}đ

                </p>

                <p>

                    <strong>Kết quả:</strong>

                    @switch($doi_soat->trang_thai)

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

                </p>

                <p>

                    <strong>Ngày xác nhận:</strong>

                    {{ \Carbon\Carbon::parse(
                        $doi_soat->ngay_xac_nhan,
                        config('app.timezone', 'UTC')
                    )->setTimezone(
                        'Asia/Ho_Chi_Minh'
                    )->format('d/m/Y H:i') }}

                </p>

                <p>

                    <strong>Ghi chú:</strong>

                    {{ $doi_soat->ghi_chu ?: 'Không có' }}

                </p>

                <div class="alert alert-secondary mb-0">

                    Bản đối soát đã được khóa.
                    Không thể xác nhận lại hoặc thay đổi số tiền đã chốt.

                </div>

            </div>

        </div>

    @elseif ($co_the_chot)

        {{-- Form xac nhan --}}

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h5 class="mb-3">

                    Xác nhận bàn giao tiền

                </h5>

                <form method="POST"
                    action="{{ route(
                        'quan-ly.doi_soat_giao_hang.xac_nhan',
                        ['nhan_vien_id' => $nhan_vien->id]
                    ) }}"
                    onsubmit="return confirm('Xác nhận chốt đối soát? Sau khi lưu không thể chỉnh sửa.');">

                    @csrf

                    <input type="hidden"
                        name="ngay_doi_soat"
                        value="{{ $ngay }}">

                    <input type="hidden"
                        name="loai"
                        value="{{ $loai }}">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">

                            Tiền thực nhận (VNĐ)

                        </label>

                        <input type="number"
                            name="tien_da_nop"
                            id="tien_da_nop"
                            step="1"
                            min="-9999999999999"
                            max="9999999999999"
                            value="{{ old('tien_da_nop', $phaiNop) }}"
                            class="form-control"
                            required>

                        <div class="form-text">

                            Nhập số âm nếu cửa hàng
                            phải bù tiền lại cho nhân viên.

                        </div>

                    </div>

                    <div class="alert alert-info">

                        Chênh lệch:

                        <strong id="chenhLechHienThi">
                            0đ
                        </strong>

                        <span id="trangThaiHienThi"
                            class="badge bg-success ms-2">

                            Đủ tiền

                        </span>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Ghi chú đối soát

                        </label>

                        <textarea name="ghi_chu"
                            id="ghi_chu"
                            rows="3"
                            maxlength="2000"
                            class="form-control"
                            placeholder="Bắt buộc nếu thiếu hoặc thừa tiền">{{ old('ghi_chu') }}</textarea>

                    </div>

                    <button type="submit" class="btn btn-success">

                        <i class="bi bi-check-circle me-1"></i>

                        Xác nhận chốt đối soát

                    </button>

                </form>

            </div>

        </div>

        <script>
            (() => {

                const input = document.getElementById('tien_da_nop');
                const ketQua = document.getElementById('chenhLechHienThi');
                const trangThai = document.getElementById('trangThaiHienThi');
                const ghiChu = document.getElementById('ghi_chu');

                const phaiNop = Number(@json((int) $phaiNop));

                function capNhat() {

                    const daNop = Number(input.value || 0);

                    const chenhLech = daNop - phaiNop;

                    ketQua.textContent =
                        chenhLech.toLocaleString('vi-VN') + 'đ';

                    ghiChu.required = chenhLech !== 0;

                    if (chenhLech < 0) {

                        trangThai.className = 'badge bg-danger ms-2';
                        trangThai.textContent = 'Thiếu tiền';

                    } else if (chenhLech > 0) {

                        trangThai.className = 'badge bg-info text-dark ms-2';
                        trangThai.textContent = 'Thừa tiền';

                    } else {

                        trangThai.className = 'badge bg-success ms-2';
                        trangThai.textContent = 'Đủ tiền';
                    }
                }

                input.addEventListener('input', capNhat);

                capNhat();

            })();
        </script>

    @else

        <div class="alert alert-warning">

            @if ($ngay >= $hom_nay)

                Chưa kết thúc ngày kinh doanh.
                Chưa được phép chốt đối soát.

            @elseif ($thong_ke['so_don'] === 0)

                Không có đơn hàng để đối soát.

            @else

                Còn giao dịch cần kiểm tra.
                Chưa được phép chốt đối soát.

            @endif

        </div>

    @endif

</div>

@endsection