
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Thêm công nợ</h4>
            <div class="text-muted">
                Tạo công nợ cho đơn COD đã giao, chưa thanh toán
            </div>
        </div>

        <a href="{{ route('quan-ly.cong-no.index') }}"
           class="btn btn-outline-secondary">
            Quay lại
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('quan-ly.cong-no.create') }}"
                  class="mb-4">
                <label class="form-label fw-semibold">
                    Lọc theo khách hàng
                </label>

                <div class="input-group">
                    <select name="khach_hang_id"
                            class="form-select">
                        <option value="">
                            Tất cả khách hàng
                        </option>

                        @foreach ($khachHang as $khach)
                            <option value="{{ $khach->id }}"
                                @selected($khachHangId == $khach->id)>
                                {{ $khach->name }}
                                ({{ $khach->so_dien_thoai ?? 'Chưa có SĐT' }})
                            </option>
                        @endforeach
                    </select>

                    <button class="btn btn-outline-primary">
                        Lọc đơn hàng
                    </button>
                </div>
            </form>

            <form method="POST"
                  action="{{ route('quan-ly.cong-no.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Chọn đơn hàng chưa thanh toán
                    </label>

                    <select name="don_hang_id"
                            class="form-select"
                            required>
                        <option value="">-- Chọn đơn hàng --</option>

                        @foreach ($donHang as $don)
                            <option value="{{ $don->id }}"
                                @selected(old('don_hang_id') == $don->id)>
                                {{ $don->ma_don_hang }}
                                - {{ $don->ten_khach_hang }}
                                - {{ number_format($don->tong_tien, 0, ',', '.') }}đ
                            </option>
                        @endforeach
                    </select>

                    <div class="form-text">
                        Chỉ hiển thị đơn COD đã giao, chưa thanh toán
                        và chưa có công nợ.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Hạn thanh toán
                    </label>

                    <input type="datetime-local"
                           name="han_thanh_toan"
                           class="form-control"
                           value="{{ old('han_thanh_toan') }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Ghi chú
                    </label>

                    <textarea name="ghi_chu"
                              class="form-control"
                              rows="3"
                              placeholder="Lý do tạo công nợ...">{{ old('ghi_chu') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary">
                        Lưu công nợ
                    </button>

                    <a href="{{ route('quan-ly.cong-no.index') }}"
                       class="btn btn-light border">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
