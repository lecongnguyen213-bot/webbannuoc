@extends('layouts.admin')
@section('title', 'Chi tiết đối soát SePay')
@section('content')
    <div class="w-100">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Giao dịch SePay #{{ $giaoDich->sepay_id }}</h1>
                <p class="text-secondary mb-0">Kiểm tra chứng từ ngân hàng trước khi xác nhận ghi nhận công nợ.</p>
            </div><a class="btn btn-outline-secondary" href="{{ route('quan-ly.sepay.index') }}"><i
                    class="bi bi-arrow-left me-1"></i> Quay lại</a>
        </div>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $loi)
                <li>{{ $loi }}</li>@endforeach
                </ul>
        </div>@endif
        <div class="row g-3">
            <div class="col-12 col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold py-3">Thông tin giao dịch</div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Số tiền thực nhận</dt>
                            <dd class="col-sm-8 fw-bold text-success fs-5">
                                {{ number_format($giaoDich->so_tien, 0, ',', '.') }}đ</dd>
                            <dt class="col-sm-4">Trạng thái</dt>
                            <dd class="col-sm-8">
                                {{ ['can_kiem_tra' => 'Cần kiểm tra', 'cho_doi_soat' => 'Chờ đối soát', 'da_ghi_nhan' => 'Đã ghi nhận'][$giaoDich->trang_thai] ?? $giaoDich->trang_thai }}
                            </dd>
                            <dt class="col-sm-4">Đơn đã liên kết</dt>
                            <dd class="col-sm-8">{{ $giaoDich->ma_don_hang ?? 'Chưa có' }}</dd>
                            <dt class="col-sm-4">Mã tham chiếu</dt>
                            <dd class="col-sm-8 text-break">{{ $giaoDich->ma_tham_chieu ?: '—' }}</dd>
                            <dt class="col-sm-4">Nội dung</dt>
                            <dd class="col-sm-8 text-break">{{ $giaoDich->noi_dung }}</dd>
                            <dt class="col-sm-4">Lý do / ghi chú</dt>
                            <dd class="col-sm-8 text-break">{{ $giaoDich->ly_do ?: '—' }}</dd>
                            <dt class="col-sm-4">Thời gian nhận</dt>
                            <dd class="col-sm-8">
                                {{ $giaoDich->created_at ? \Carbon\Carbon::parse($giaoDich->created_at)->format('d/m/Y H:i:s') : '—' }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">Ghi nhận công nợ COD</div>
                    <div class="card-body">
                        @if($giaoDich->trang_thai === 'can_kiem_tra')
                            <div class="alert alert-warning small">Chỉ dành cho Admin. Hãy xác minh giao dịch trong ngân hàng,
                                đúng khách hàng và đúng đơn COD đã giao. Cho phép ghi nhận một phần nợ; không hoàn tiền thừa tự
                                động.</div>
                            <form method="POST" action="{{ route('quan-ly.sepay.ghi-nhan-cong-no', $giaoDich->id) }}">@csrf
                                <div class="mb-3"><label class="form-label fw-semibold">Mã đơn COD</label><input
                                        class="form-control" name="ma_don_hang" required
                                        value="{{ old('ma_don_hang', $giaoDich->ma_don_hang) }}"
                                        placeholder="Nhập mã đơn chính xác"></div>
                                <div class="mb-3"><label class="form-label fw-semibold">Ghi chú đối soát</label><textarea
                                        class="form-control" name="ghi_chu" required minlength="10" maxlength="500" rows="3"
                                        placeholder="Đã xác minh với giao dịch ngân hàng...">{{ old('ghi_chu') }}</textarea>
                                </div>
                                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="xac_nhan"
                                        value="1" id="xacNhan" required><label class="form-check-label" for="xacNhan">Tôi đã
                                        kiểm tra chứng từ ngân hàng và xác nhận đúng khoản thu của đơn này.</label></div>
                                <button type="submit" class="btn btn-primary w-100"
                                    onclick="return confirm('Xác nhận ghi nhận tiền thực nhận vào công nợ?')"><i
                                        class="bi bi-check-circle me-1"></i> Xác nhận ghi nhận</button>
                            </form>
                        @else<div class="alert alert-secondary mb-0">Chỉ giao dịch đang ở trạng thái cần kiểm tra mới có thể
                        ghi nhận thủ công.</div>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection