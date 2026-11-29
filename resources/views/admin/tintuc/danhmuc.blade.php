@extends('layouts.admin')
@section('title', 'Danh mục tin tức')
@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between mb-3">
            <h2>Danh mục tin tức</h2><a class="btn btn-outline-secondary" href="{{ route('quan-ly.tin-tuc.index') }}">Quản
                lý tin tức</a>
        </div>@if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>@endif<div class="card mb-4">
            <div class="card-body">
                <h5>Thêm danh mục</h5>
                <form method="POST" action="{{ route('quan-ly.danh-muc-tin-tuc.store') }}" class="row g-2">@csrf<div
                        class="col-md-4"><input class="form-control" name="ten_danh_muc" required
                            placeholder="Tên danh mục"></div>
                    <div class="col-md-3"><input class="form-control" name="slug" placeholder="Slug (tự tạo nếu trống)">
                    </div>
                    <div class="col-md-2"><input class="form-control" type="number" min="0" name="thu_tu" value="0"></div>
                    <div class="col-md-2"><label><input type="checkbox" name="trang_thai" value="1" checked> Hiển
                            thị</label></div>
                    <div class="col-md-1"><button class="btn btn-primary">Thêm</button></div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Tên danh mục</th>
                                <th>Slug</th>
                                <th>Số bài</th>
                                <th>Thứ tự</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>@foreach($danhMuc as $dm)
                            <tr>
                                <td colspan="6">
                                    <form id="dm-{{ $dm->id }}" method="POST"
                                        action="{{ route('quan-ly.danh-muc-tin-tuc.update', $dm) }}"
                                        class="row g-2 align-items-center">@csrf @method('PUT')
                                        <div class="col-md-3"><input class="form-control" name="ten_danh_muc"
                                                value="{{ $dm->ten_danh_muc }}" required></div>
                                        <div class="col-md-3"><input class="form-control" name="slug"
                                                value="{{ $dm->slug }}"></div>
                                        <div class="col-md-1">{{ $dm->tin_tuc_count }}</div>
                                        <div class="col-md-1"><input class="form-control" name="thu_tu" type="number"
                                                min="0" value="{{ $dm->thu_tu }}"></div>
                                        <div class="col-md-2"><label><input type="checkbox" name="trang_thai" value="1"
                                                    @checked($dm->trang_thai)> Hiển thị</label></div>
                                        <div class="col-md-2"><button class="btn btn-sm btn-primary">Lưu</button> <button
                                                form="xoa-{{ $dm->id }}" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Xóa danh mục?')">Xóa</button></div>
                                    </form>
                                    <form id="xoa-{{ $dm->id }}" method="POST"
                                        action="{{ route('quan-ly.danh-muc-tin-tuc.destroy', $dm) }}">@csrf @method('DELETE')
                                    </form>
                                </td>
                        </tr>@endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>@endsection