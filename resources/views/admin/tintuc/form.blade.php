@extends('layouts.admin')
@section('title', $tin->exists ? 'Sửa tin tức' : 'Thêm tin tức')
@push('styles')
    <style>
        .tt-form {
            max-width: 1100px
        }

        .tt-form .card {
            border: 1px solid #e0e5ed;
            border-radius: 10px
        }

        .tt-form .card-body {
            padding: 25px
        }

        .tt-form h1 {
            font-size: 28px;
            font-weight: 700;
            color: #202b3d
        }
</style>@endpush
@section('content')
    <div class="tt-form">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>{{ $tin->exists ? 'Chỉnh sửa tin tức' : 'Thêm tin tức' }}</h1><a class="btn btn-outline-secondary"
                href="{{ route('quan-ly.tin-tuc.index') }}">Quay lại</a>
        </div>@if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $loi)
                <li>{{ $loi }}</li>@endforeach
                </ul>
        </div>@endif
        <form method="POST" enctype="multipart/form-data"
            action="{{ $tin->exists ? route('quan-ly.tin-tuc.update', $tin) : route('quan-ly.tin-tuc.store') }}">@csrf
            @if($tin->exists)@method('PUT')@endif<div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">Tiêu đề *</label><input class="form-control"
                                name="tieu_de" maxlength="255" required value="{{ old('tieu_de', $tin->tieu_de) }}"></div>
                        <div class="col-md-4"><label class="form-label">Danh mục *</label><select class="form-select"
                                name="danh_muc_tin_tuc_id" required>
                                <option value="">Chọn danh mục</option>@foreach($danhMuc as $dm)
                                    <option value="{{ $dm->id }}"
                                        @selected(old('danh_muc_tin_tuc_id', $tin->danh_muc_tin_tuc_id) == $dm->id)>
                                {{ $dm->ten_danh_muc }}</option>@endforeach
                            </select></div>
                        <div class="col-12"><label class="form-label">Slug (bỏ trống để tự tạo)</label><input
                                class="form-control" name="slug" value="{{ old('slug', $tin->slug) }}"></div>
                        <div class="col-12"><label class="form-label">Mô tả ngắn</label><textarea class="form-control"
                                rows="3" name="tom_tat">{{ old('tom_tat', $tin->tom_tat) }}</textarea></div>
                        <div class="col-12"><label class="form-label">Nội dung bài viết *</label><textarea
                                class="form-control" rows="16" name="noi_dung"
                                required>{{ old('noi_dung', $tin->noi_dung) }}</textarea>
                            <div class="form-text">Nội dung dạng văn bản, hỗ trợ xuống dòng. HTML được hiển thị an toàn dưới
                                dạng văn bản để tránh mã độc.</div>
                        </div>
                        <div class="col-md-6"><label class="form-label">Ảnh đại diện (JPG, PNG, WebP, tối đa
                                4MB)</label><input type="file" accept="image/jpeg,image/png,image/webp" class="form-control"
                                name="anh_dai_dien">@if($tin->anh_dai_dien)<img class="mt-2 rounded" style="max-width:220px"
                                src="{{ asset('storage/' . $tin->anh_dai_dien) }}" alt="Ảnh hiện tại">@endif</div>
                        <div class="col-md-6"><label class="form-label">Mô tả ảnh (alt)</label><input class="form-control"
                                name="anh_alt" value="{{ old('anh_alt', $tin->anh_alt) }}"></div>
                        <div class="col-md-6"><label class="form-label">Ngày đăng</label><input type="datetime-local"
                                class="form-control" name="ngay_dang"
                                value="{{ old('ngay_dang', $tin->ngay_dang?->format('Y-m-d\TH:i')) }}">
                            <div class="form-text">Bỏ trống: tự lấy ngày hiện tại khi bật bài.</div>
                        </div>
                        <div class="col-md-6 d-flex align-items-end gap-4"><label><input type="checkbox" name="trang_thai"
                                    value="1" @checked(old('trang_thai', $tin->trang_thai))> Bật hiển
                                thị</label><label><input type="checkbox" name="noi_bat" value="1"
                                    @checked(old('noi_bat', $tin->noi_bat))> Tin nổi bật</label></div>
                        <div class="col-md-6"><label class="form-label">Meta title</label><input class="form-control"
                                name="meta_title" value="{{ old('meta_title', $tin->meta_title) }}"></div>
                        <div class="col-md-6"><label class="form-label">Meta description</label><textarea
                                class="form-control" rows="2"
                                name="meta_description">{{ old('meta_description', $tin->meta_description) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4"><button
                            class="btn btn-primary px-4">{{ $tin->exists ? 'Lưu thay đổi' : 'Đăng bài viết' }}</button></div>
                </div>
            </div>
        </form>
</div>@endsection