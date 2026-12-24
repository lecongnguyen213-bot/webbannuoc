@extends('layouts.admin')

@section('title', 'Chi tiết đối soát SePay')

@section('content')

<div class="w-100">

    <div class="d-flex align-items-center
        justify-content-between flex-wrap gap-3 mb-4">

        <div>

            <h1 class="h3 fw-bold mb-1">
                Giao dịch SePay #{{ $giaoDich->sepay_id }}
            </h1>

            <p class="text-secondary mb-0">
                Kiểm tra giao dịch và xác nhận kết quả đối soát.
            </p>

        </div>

        <a
            class="btn btn-outline-secondary"
            href="{{ route('quan-ly.sepay.index') }}"
        >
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

    {{-- Tong quan giao dich --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-secondary">
                        Tiền thực nhận
                    </div>

                    <div class="fs-3 fw-bold text-success">
                        {{ number_format(
                            $giaoDich->so_tien,
                            0, ',', '.'
                        ) }}đ
                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-secondary">
                        Tiền áp dụng thanh toán
                    </div>

                    <div class="fs-3 fw-bold text-primary">
                        {{ number_format(
                            $giaoDich->so_tien_ap_dung,
                            0, ',', '.'
                        ) }}đ
                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="text-secondary">
                        Tiền cần đối soát
                    </div>

                    <div class="fs-3 fw-bold text-warning">
                        {{ number_format(
                            $giaoDich->so_tien_doi_soat,
                            0, ',', '.'
                        ) }}đ
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-3">

        {{-- Thong tin giao dich --}}
        <div class="col-12 col-xl-7">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white fw-bold py-3">
                    Thông tin giao dịch
                </div>

                <div class="card-body">

                    <dl class="row mb-0">

                        <dt class="col-sm-4">
                            Mã SePay
                        </dt>

                        <dd class="col-sm-8">
                            {{ $giaoDich->sepay_id }}
                        </dd>

                        <dt class="col-sm-4">
                            Trạng thái
                        </dt>

                        <dd class="col-sm-8">

                            {{ [
                                'can_kiem_tra' => 'Cần kiểm tra',

                                'cho_doi_soat' => 'Chờ đối soát',

                                'da_ghi_nhan' => 'Đã ghi nhận'
                            ][$giaoDich->trang_thai]
                                ?? $giaoDich->trang_thai }}

                        </dd>

                        <dt class="col-sm-4">
                            Đơn hàng
                        </dt>

                        <dd class="col-sm-8">
                            {{ $giaoDich->ma_don_hang
                                ?? 'Chưa liên kết' }}
                        </dd>

                        <dt class="col-sm-4">
                            Khách hàng
                        </dt>

                        <dd class="col-sm-8">
                            {{ $giaoDich->ten_nguoi_nhan ?? '—' }}
                        </dd>

                        <dt class="col-sm-4">
                            Điện thoại
                        </dt>

                        <dd class="col-sm-8">
                            {{ $giaoDich->so_dien_thoai_nhan
                                ?? '—' }}
                        </dd>

                        <dt class="col-sm-4">
                            Email
                        </dt>

                        <dd class="col-sm-8">
                            {{ $giaoDich->email_khach_hang
                                ?? '—' }}
                        </dd>

                        <dt class="col-sm-4">
                            Mã tham chiếu
                        </dt>

                        <dd class="col-sm-8 text-break">

                            {{ $giaoDich->ma_tham_chieu
                                ?: '—' }}

                        </dd>

                        <dt class="col-sm-4">
                            Nội dung
                        </dt>

                        <dd class="col-sm-8 text-break">

                            {{ $giaoDich->noi_dung }}

                        </dd>

                        <dt class="col-sm-4">
                            Lý do đối soát
                        </dt>

                        <dd class="col-sm-8 text-break">

                            {{ $giaoDich->ly_do ?: '—' }}

                        </dd>

                        <dt class="col-sm-4">
                            Thời gian nhận
                        </dt>

                        <dd class="col-sm-8">

                            {{ \Carbon\Carbon::parse(
                                $giaoDich->created_at
                            )->timezone(
                                'Asia/Ho_Chi_Minh'
                            )->format('d/m/Y H:i:s') }}

                        </dd>

                    </dl>

                </div>

            </div>

        </div>

        {{-- Doi soat va xac nhan --}}
        <div class="col-12 col-xl-5">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white fw-bold py-3">
                    Xử lý đối soát
                </div>

                <div class="card-body">

                    {{-- Da co ket qua doi soat --}}
                    @if ($giaoDich->ket_qua_doi_soat !== null)

                        <div class="alert {{
                            $giaoDich->ket_qua_doi_soat
                                === 'dung'
                                ? 'alert-success'
                                : 'alert-danger'
                        }}">

                            <strong>

                                {{ $giaoDich->ket_qua_doi_soat
                                    === 'dung'
                                    ? 'Đã xác nhận hợp lệ'
                                    : 'Không xác nhận hợp lệ' }}

                            </strong>

                            <p class="mb-0 mt-2">

                                Kết quả đã được hiển thị
                                cho khách hàng.

                            </p>

                        </div>

                        <p>
                            <strong>Ghi chú đối soát:</strong>
                            {{ $giaoDich->ghi_chu_doi_soat }}
                        </p>

                        <p>
                            <strong>ID quản trị viên:</strong>
                            {{ $giaoDich->nguoi_doi_soat_id }}
                        </p>

                        <p>
                            <strong>Ngày đối soát:</strong>

                            {{ $giaoDich->ngay_doi_soat
                                ? \Carbon\Carbon::parse(
                                    $giaoDich->ngay_doi_soat
                                )->timezone(
                                    'Asia/Ho_Chi_Minh'
                                )->format('d/m/Y H:i:s')
                                : '—' }}

                        </p>

                        <div class="alert alert-secondary mb-0">
                            Kết quả đối soát không phải
                            chứng từ đã hoàn tiền.
                        </div>

                    {{-- Tien du hoac tien can doi soat --}}
                    @elseif (
                        (float) $giaoDich->so_tien_doi_soat > 0
                        && $giaoDich->trang_thai === 'can_kiem_tra'
                    )

                        <div class="alert alert-warning">

                            Kiểm tra giao dịch thực tế trong
                            ngân hàng trước khi xác nhận.

                            Kết quả sẽ được thông báo
                            cho khách hàng.

                        </div>

                        <form
                            method="POST"
                            action="{{ route(
                                'quan-ly.sepay.ghi-nhan-cong-no',
                                $giaoDich->id
                            ) }}"
                            onsubmit="return confirm('Bạn xác nhận kết quả đối soát này?');"
                        >

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Kết quả đối soát
                                </label>

                                <select
                                    class="form-select"
                                    name="ket_qua"
                                    required
                                >

                                    <option value="">
                                        -- Chọn kết quả --
                                    </option>

                                    <option
                                        value="dung"
                                        @selected(
                                            old('ket_qua') === 'dung'
                                        )
                                    >
                                        Xác nhận hợp lệ
                                    </option>

                                    <option
                                        value="khong_dung"
                                        @selected(
                                            old('ket_qua') === 'khong_dung'
                                        )
                                    >
                                        Không xác nhận hợp lệ
                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Ghi chú đối soát
                                </label>

                                <textarea
                                    class="form-control"
                                    name="ghi_chu"
                                    rows="4"
                                    minlength="10"
                                    maxlength="500"
                                    required
                                    placeholder="Kết quả kiểm tra giao dịch ngân hàng..."
                                >{{ old('ghi_chu') }}</textarea>

                            </div>

                            <div class="form-check mb-3">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="xac_nhan"
                                    value="1"
                                    id="xacNhanDoiSoat"
                                    required
                                >

                                <label
                                    class="form-check-label"
                                    for="xacNhanDoiSoat"
                                >
                                    Tôi đã kiểm tra giao dịch
                                    ngân hàng thực tế.
                                </label>

                            </div>

                            <button
                                class="btn btn-primary w-100"
                                type="submit"
                            >
                                Xác nhận kết quả đối soát
                            </button>

                        </form>

                    {{-- Nghiep vu cong no COD cu --}}
                    @elseif (
                        $giaoDich->trang_thai === 'can_kiem_tra'
                        && (float) $giaoDich->so_tien_ap_dung === 0.0
                        && (
                            !$giaoDich->don_hang_id
                            || $giaoDich->phuong_thuc_thanh_toan
                                === 'cod'
                        )
                    )

                        <h5>Ghi nhận công nợ COD</h5>

                        <p class="text-secondary small">

                            Chỉ ghi nhận sau khi xác minh
                            đúng khách hàng và đơn COD đã giao.

                        </p>

                        <form
                            method="POST"
                            action="{{ route(
                                'quan-ly.sepay.ghi-nhan-cong-no',
                                $giaoDich->id
                            ) }}"
                            onsubmit="return confirm('Xác nhận ghi nhận công nợ?');"
                        >

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Mã đơn COD
                                </label>

                                <input
                                    class="form-control"
                                    name="ma_don_hang"
                                    value="{{ old(
                                        'ma_don_hang',
                                        $giaoDich->ma_don_hang
                                    ) }}"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Ghi chú
                                </label>

                                <textarea
                                    class="form-control"
                                    name="ghi_chu"
                                    minlength="10"
                                    maxlength="500"
                                    rows="3"
                                    required
                                >{{ old('ghi_chu') }}</textarea>

                            </div>

                            <div class="form-check mb-3">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="xac_nhan"
                                    value="1"
                                    id="xacNhanCongNo"
                                    required
                                >

                                <label
                                    class="form-check-label"
                                    for="xacNhanCongNo"
                                >
                                    Tôi đã xác minh thông tin
                                    và khoản thu công nợ.
                                </label>

                            </div>

                            <button
                                class="btn btn-primary w-100"
                                type="submit"
                            >
                                Ghi nhận công nợ
                            </button>

                        </form>

                    @elseif (
                        $giaoDich->trang_thai === 'cho_doi_soat'
                    )

                        <div class="alert alert-info mb-0">

                            Giao dịch đang chờ hệ thống nhận
                            đủ tiền hoặc xử lý đơn hết hạn.

                        </div>

                    @else

                        <div class="alert alert-secondary mb-0">

                            Giao dịch đã được ghi nhận
                            hoặc không có khoản đối soát
                            đủ điều kiện xử lý.

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection