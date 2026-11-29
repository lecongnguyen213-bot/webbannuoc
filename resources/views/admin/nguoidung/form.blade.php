@extends('layouts.admin')
@section('title', ($nguoiDung ? 'Sửa ' : 'Thêm ') . ($nhanVien ? 'nhân viên' : 'tài khoản'))
@push('styles')
    <style>
        .nd-page {
            width: 100%;
            max-width: none
        }

        .nd-heading {
            margin-bottom: 22px
        }

        .nd-heading h1 {
            font-size: 28px;
            font-weight: 700;
            color: #202b3d
        }

        .nd-heading p {
            color: #78859a
        }

        .nd-card {
            background: #fff;
            border: 1px solid #e0e5ed;
            border-radius: 10px;
            overflow: hidden
        }

        .nd-stat {
            padding: 20px;
            min-height: 112px
        }

        .nd-stat-label {
            color: #758298;
            font-size: 15px
        }

        .nd-stat-value {
            font-size: 29px;
            font-weight: 750;
            color: #202b3d
        }

        .nd-filter {
            padding: 20px
        }

        .nd-filter .form-control,
        .nd-filter .form-select {
            min-height: 46px
        }

        .nd-section-header {
            padding: 20px;
            border-bottom: 1px solid #e8ebf1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap
        }

        .nd-table-wrap {
            padding: 15px 18px;
            overflow-x: auto
        }

        .nd-table {
            width: 100%;
            border-collapse: collapse
        }

        .nd-table th {
            padding: 15px 14px;
            background: #f7f9fc;
            color: #42516a;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0
        }

        .nd-table td {
            padding: 17px 14px;
            border-bottom: 1px solid #edf0f4;
            vertical-align: middle
        }

        .nd-table tbody tr:hover {
            background: #fafbfe
        }

        .nd-section-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            color: #263349
        }

        .nd-form {
            padding: 24px
        }

        .nd-form label {
            font-weight: 600;
            margin-bottom: 7px
        }

        .nd-form .form-control,
        .nd-form .form-select {
            min-height: 46px
        }
    </style>
@endpush
@section('content')
@php($goc = $nhanVien ? 'quan-ly.nhan-vien' : 'quan-ly.tai-khoan')
<div class="nd-page">
    <div class="nd-heading">
        <h1>{{ $nguoiDung ? 'Cập nhật' : 'Thêm mới' }} {{ $nhanVien ? 'nhân viên' : 'tài khoản' }}</h1>
        <p>Thông tin được lưu vào bảng users hiện tại.</p>
    </div>
    <div class="nd-card">
        <div class="nd-section-header">
            <h2 class="nd-section-title">Thông tin {{ $nhanVien ? 'nhân viên' : 'tài khoản' }}</h2>
        </div>
        <form class="nd-form" method="POST"
            action="{{ $nguoiDung ? route($goc . '.update', $nguoiDung) : route($goc . '.store') }}">@csrf @if($nguoiDung)
            @method('PUT') @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $loi)
                    <li>{{ $loi }}</li>@endforeach
                    </ul>
            </div>@endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Họ và tên <span
                            class="text-danger">*</span></label><input class="form-control" name="name" required
                        maxlength="255" value="{{ old('name', $nguoiDung?->name) }}"></div>
                <div class="col-md-6"><label class="form-label">Email <span class="text-danger">*</span></label><input
                        class="form-control" name="email" type="email" required maxlength="191"
                        value="{{ old('email', $nguoiDung?->email) }}"></div>
                <div class="col-md-6"><label class="form-label">Vai trò <span
                            class="text-danger">*</span></label><select name="vai_tro_id" class="form-select" required>
                        <option value="">Chọn vai trò</option>@foreach($vaiTros as $vaiTro)
                            <option value="{{ $vaiTro->id }}" @selected((string) old('vai_tro_id', $nguoiDung?->vai_tro_id) === (string) $vaiTro->id)>{{ $vaiTro->ten_vai_tro }}</option>
                        @endforeach
                    </select></div>
                <div class="col-md-6"><label class="form-label">Mật khẩu
                        {{ $nguoiDung ? '(bỏ trống để giữ nguyên)' : '*' }}</label><input class="form-control"
                        type="password" name="password" minlength="8" {{ $nguoiDung ? '' : 'required' }}
                        autocomplete="new-password"></div>
                <div class="col-md-6"><label class="form-label">Nhập lại mật khẩu</label><input class="form-control"
                        type="password" name="password_confirmation" autocomplete="new-password"></div>
            </div>
            <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-check-lg"></i>
                    {{ $nguoiDung ? 'Lưu thay đổi' : 'Tạo tài khoản' }}</button><a class="btn btn-outline-secondary"
                    href="{{ route($goc . '.index') }}">Quay lại</a></div>
        </form>
    </div>
</div>
@endsection