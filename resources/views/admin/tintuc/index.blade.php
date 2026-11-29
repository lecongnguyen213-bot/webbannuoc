@extends('layouts.admin')
@section('title', 'Quản lý tin tức')
@push('styles')
    <style>
        .tt-page {
            width: 100%
        }

        .tt-card {
            background: white;
            border: 1px solid #e0e5ed;
            border-radius: 10px;
            padding: 20px
        }

        .tt-page h1 {
            font-size: 28px;
            color: #202b3d;
            font-weight: 700
        }

        .tt-stat {
            font-size: 30px;
            font-weight: 700;
            color: #202b3d
        }

        .tt-table th {
            background: #f6f8fb;
            color: #44546a
        }

        .tt-thumb {
            width: 85px;
            height: 58px;
            object-fit: cover;
            border-radius: 6px
        }
</style>@endpush
@section('content')
    <div class="tt-page container-fluid px-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1>Quản lý tin tức</h1>
                <p class="text-muted">Danh sách và trạng thái bài viết</p>
            </div>
            <div><a class="btn btn-outline-primary me-2" href="{{ route('quan-ly.danh-muc-tin-tuc.index') }}">Danh mục
                    tin</a><a class="btn btn-primary" href="{{ route('quan-ly.tin-tuc.create') }}"><i
                        class="bi bi-plus-lg"></i> Thêm tin tức</a></div>
        </div>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="tt-card">Tổng bài viết<div class="tt-stat">{{ $tong }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tt-card">Đang bật<div class="tt-stat text-success">{{ $hien }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tt-card">Đang tắt<div class="tt-stat text-secondary">{{ $tong - $hien }}</div>
                </div>
            </div>
        </div>
        <div class="tt-card mb-3">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-5"><label class="form-label">Tìm tiêu đề</label><input class="form-control" name="q"
                        value="{{ request('q') }}" placeholder="Nhập từ khóa..."></div>
                <div class="col-md-3"><label class="form-label">Danh mục</label><select class="form-select" name="danh_muc">
                        <option value="">Tất cả</option>@foreach($danhMuc as $dm)
                            <option value="{{ $dm->id }}" @selected(request('danh_muc') == $dm->id)>{{ $dm->ten_danh_muc }}
                        </option>@endforeach
                    </select></div>
                <div class="col-md-2"><label class="form-label">Trạng thái</label><select class="form-select"
                        name="trang_thai">
                        <option value="">Tất cả</option>
                        <option value="1" @selected(request('trang_thai') === '1')>Đang bật</option>
                        <option value="0" @selected(request('trang_thai') === '0')>Đang tắt</option>
                    </select></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Lọc</button></div>
            </form>
        </div>
        <div class="tt-card">
            <div class="table-responsive">
                <table class="table tt-table align-middle">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Bài viết</th>
                            <th>Danh mục</th>
                            <th>Ngày đăng</th>
                            <th>Hiển thị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($baiViet as $tin)
                        <tr>
                            <td>@if($tin->anh_dai_dien)<img class="tt-thumb"
                            src="{{ asset('storage/' . $tin->anh_dai_dien) }}" alt="">@else<span
                                    class="text-muted">Chưa có ảnh</span>@endif</td>
                            <td><strong>{{ $tin->tieu_de }}</strong>
                                <div class="text-muted small">{{ $tin->slug }}</div>@if($tin->noi_bat)<span
                                class="badge bg-info text-dark">Nổi bật</span>@endif
                            </td>
                            <td>{{ $tin->danhMuc?->ten_danh_muc }}</td>
                            <td>{{ $tin->ngay_dang?->format('d/m/Y H:i') ?? 'Chưa đặt' }}</td>
                            <td>
                                <form method="POST" action="{{ route('quan-ly.tin-tuc.toggle', $tin) }}">@csrf
                                    @method('PATCH')<button
                                        class="btn btn-sm {{ $tin->trang_thai ? 'btn-success' : 'btn-outline-secondary' }}">{{ $tin->trang_thai ? 'Đang bật' : 'Đang tắt' }}</button>
                                </form>
                            </td>
                            <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('quan-ly.tin-tuc.edit', $tin) }}">Sửa</a> @if($tin->trang_thai)<a
                                        class="btn btn-sm btn-outline-info" target="_blank"
                                    href="{{ route('tin-tuc.show', $tin->slug) }}">Xem</a>@endif<form class="d-inline"
                                    method="POST" action="{{ route('quan-ly.tin-tuc.destroy', $tin) }}"
                                    onsubmit="return confirm('Xóa bài viết này?')">@csrf @method('DELETE')<button
                                        class="btn btn-sm btn-outline-danger">Xóa</button></form>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="6" class="text-center text-muted py-4">Chưa có bài viết</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>{{ $baiViet->links() }}
        </div>
    </div>
@endsection