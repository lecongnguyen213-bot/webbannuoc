@extends('layouts.admin')
@section('title', $nhanVien ? 'Quản lý nhân viên' : 'Quản lý tài khoản')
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
    <div class="nd-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>{{ $nhanVien ? 'Quản lý nhân viên' : 'Quản lý tài khoản' }}</h1>
            <p>Danh sách và thông tin {{ $nhanVien ? 'nhân sự' : 'người dùng' }} trong hệ thống AquaStore</p>
        </div>
        <a class="btn btn-primary" href="{{ route($goc . '.create') }}"><i class="bi bi-plus-lg me-1"></i>
            {{ $nhanVien ? 'Thêm nhân viên' : 'Thêm tài khoản' }}</a>
    </div>
    @if(session('thanh_cong'))
    <div class="alert alert-success">{{ session('thanh_cong') }}</div>@endif
    @if(session('loi'))
    <div class="alert alert-danger">{{ session('loi') }}</div>@endif
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="nd-card nd-stat">
                <div class="nd-stat-label">Tổng {{ $nhanVien ? 'nhân viên' : 'tài khoản' }}</div>
                <div class="nd-stat-value">{{ number_format($tongSo) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="nd-card nd-stat">
                <div class="nd-stat-label">Kết quả tìm kiếm</div>
                <div class="nd-stat-value">{{ number_format($nguoiDungs->total()) }}</div>
            </div>
        </div>
    </div>
    <div class="nd-card mb-4">
        <form method="GET" action="{{ route($goc . '.index') }}" class="nd-filter row g-3 align-items-end">
            <div class="col-md-6"><label class="form-label">Tìm theo tên hoặc email</label><input name="q"
                    class="form-control" value="{{ request('q') }}" placeholder="Nhập tên hoặc email..."></div>
            <div class="col-md-4"><label class="form-label">Vai trò</label><select name="vai_tro_id"
                    class="form-select">
                    <option value="">Tất cả vai trò</option>@foreach($vaiTros as $vaiTro)
                        <option value="{{ $vaiTro->id }}" @selected((string) request('vai_tro_id') === (string) $vaiTro->id)>
                    {{ $vaiTro->ten_vai_tro }}</option>@endforeach
                </select></div>
            <div class="col-md-2 d-grid"><button class="btn btn-primary py-2"><i class="bi bi-search"></i> Lọc</button>
            </div>
        </form>
    </div>
    <div class="nd-card">
        <div class="nd-section-header">
            <h2 class="nd-section-title">Danh sách {{ $nhanVien ? 'nhân viên' : 'tài khoản' }}</h2><span
                class="text-muted">{{ $nguoiDungs->total() }} kết quả</span>
        </div>
        <div class="nd-table-wrap">
            <table class="nd-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>@forelse($nguoiDungs as $nguoiDung)
                    <tr>
                        <td>#{{ $nguoiDung->id }}</td>
                        <td class="fw-semibold">{{ $nguoiDung->name }}</td>
                        <td>{{ $nguoiDung->email }}</td>
                        <td><span
                                class="badge bg-primary-subtle text-primary border">{{ $nguoiDung->vaitro?->ten_vai_tro ?? 'Chưa phân vai trò' }}</span>
                        </td>
                        <td>{{ $nguoiDung->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap"><a class="btn btn-sm btn-outline-info"
                                    href="{{ route($goc . '.show', $nguoiDung) }}">Xem</a><a
                                    class="btn btn-sm btn-outline-primary"
                                    href="{{ route($goc . '.edit', $nguoiDung) }}">Sửa</a>@if($nguoiDung->id !== auth()->id())
                                        <form method="POST" action="{{ route($goc . '.destroy', $nguoiDung) }}"
                                            onsubmit="return confirm('Chỉ xóa nếu tài khoản chưa có dữ liệu nghiệp vụ. Bạn chắc chắn muốn xóa?')">
                                            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>@endif
                            </div>
                        </td>
                </tr>@empty<tr>
                        <td colspan="6" class="text-center text-muted py-5">Không tìm thấy dữ liệu.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-3">{{ $nguoiDungs->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection