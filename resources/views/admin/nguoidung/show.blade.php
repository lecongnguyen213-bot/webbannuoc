@extends('layouts.admin')
@section('title', 'Chi tiết tài khoản')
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
        <h1>Chi tiết {{ $nhanVien ? 'nhân viên' : 'tài khoản' }} #{{ $nguoiDung->id }}</h1>
        <p>Thông tin người dùng trong hệ thống AquaStore.</p>
    </div>
    <div class="nd-card">
        <div class="nd-section-header">
            <h2 class="nd-section-title">{{ $nguoiDung->name }}</h2>
        </div>
        <div class="nd-form">
            <dl class="row mb-4">
                <dt class="col-md-3">Họ tên</dt>
                <dd class="col-md-9">{{ $nguoiDung->name }}</dd>
                <dt class="col-md-3">Email</dt>
                <dd class="col-md-9">{{ $nguoiDung->email }}</dd>
                <dt class="col-md-3">Vai trò</dt>
                <dd class="col-md-9">{{ $nguoiDung->vaitro?->ten_vai_tro ?? 'Chưa phân vai trò' }}</dd>
                <dt class="col-md-3">Ngày tạo</dt>
                <dd class="col-md-9">{{ $nguoiDung->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
                <dt class="col-md-3">Cập nhật cuối</dt>
                <dd class="col-md-9">{{ $nguoiDung->updated_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl><a class="btn btn-primary" href="{{ route($goc . '.edit', $nguoiDung) }}">Chỉnh sửa</a> <a
                class="btn btn-outline-secondary" href="{{ route($goc . '.index') }}">Quay lại</a>
        </div>
    </div>
</div>
@endsection