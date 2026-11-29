@extends('layouts.admin')

@section('title', 'Quản lý trang chủ - AquaStore')

@push('styles')
    <style>
        /* AquaStore Admin: giao diện tràn chiều rộng, đồng bộ module tồn kho vỏ bình */
        .qltc-wrap {
            width: 100%;
            max-width: none;
            min-width: 0;
            margin: 0;
            padding: 0;
            color: #263449;
            font-size: 15px;
        }

        .qltc-wrap * {
            box-sizing: border-box;
        }

        .qltc-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .qltc-head h1 {
            margin: 0 0 7px;
            font-size: 28px;
            line-height: 1.25;
            font-weight: 750;
            color: #202b3d;
        }

        .qltc-head p {
            margin: 0;
            color: #78859a;
            line-height: 1.6;
        }

        .qltc-visit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            gap: 8px;
            padding: 10px 18px;
            background: #fff;
            border: 1px solid #dbe4f0;
            border-radius: 9px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 650;
            transition: background .2s, border-color .2s;
        }

        .qltc-visit:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .qltc-card {
            width: 100%;
            background: #fff;
            border: 1px solid #e1e7ef;
            border-radius: 11px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: none;
        }

        .qltc-card h2 {
            margin: 0 0 8px;
            padding: 0;
            font-size: 19px;
            font-weight: 750;
            color: #263449;
        }

        .qltc-note {
            margin: 0 0 23px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf1f6;
            color: #78859a;
            font-size: 14px;
            line-height: 1.6;
        }

        .qltc-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 24px;
        }

        .qltc-field {
            min-width: 0;
        }

        .qltc-field.full {
            grid-column: 1/-1;
        }

        .qltc-field label {
            display: block;
            font-size: 14px;
            font-weight: 650;
            margin-bottom: 9px;
            color: #3a485e;
        }

        .qltc-input {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 45px;
            padding: 11px 13px;
            background: #fff;
            color: #263449;
            font: inherit;
            border: 1px solid #d4dce7;
            border-radius: 8px;
            transition: border-color .2s, box-shadow .2s;
        }

        .qltc-input:focus {
            outline: 0;
            border-color: #6a9df8;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .qltc-input[type=file] {
            padding: 9px 12px;
            background: #fafcff;
            cursor: pointer;
        }

        .qltc-input[type=file]::file-selector-button {
            border: 0;
            border-radius: 6px;
            background: #e9f0ff;
            color: #2458b8;
            padding: 7px 12px;
            margin-right: 12px;
            font-weight: 650;
            cursor: pointer;
        }

        textarea.qltc-input {
            min-height: 118px;
            resize: vertical;
            line-height: 1.6;
        }

        .qltc-help {
            display: block;
            margin-top: 8px;
            color: #78859a;
            font-size: 13px;
            line-height: 1.5;
        }

        .qltc-error {
            display: block;
            margin-top: 7px;
            color: #b91c1c;
            font-size: 13px;
        }

        .qltc-preview {
            display: block;
            width: auto;
            max-width: 100%;
            max-height: 190px;
            object-fit: contain;
            margin: 0 0 12px;
            padding: 10px;
            background: #f8fafc;
            border: 1px solid #e1e7ef;
            border-radius: 9px;
        }

        .qltc-banner-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .qltc-banner {
            min-width: 0;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e1e7ef;
            border-radius: 10px;
            transition: border-color .2s, box-shadow .2s;
        }

        .qltc-banner:hover {
            border-color: #b8cff4;
            box-shadow: 0 5px 16px rgba(20, 70, 130, .06);
        }

        .qltc-banner img {
            display: block;
            width: 100%;
            aspect-ratio: 16/7;
            object-fit: cover;
            background: #f1f5f9;
        }

        .qltc-banner-bottom {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px;
            font-size: 14px;
            color: #475569;
        }

        .qltc-banner-bottom input {
            width: 18px;
            height: 18px;
            accent-color: #dc2626;
            cursor: pointer;
            flex: none;
        }

        .qltc-banner-bottom label {
            cursor: pointer;
            margin: 0;
        }

        .qltc-alert {
            margin-bottom: 20px;
            padding: 15px 18px;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.6;
        }

        .qltc-success {
            background: #ecfdf3;
            border: 1px solid #b8e8c7;
            color: #166534;
        }

        .qltc-danger {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
        }

        .qltc-empty {
            padding: 35px 20px;
            background: #fafcff;
            border: 1px dashed #cbd9e9;
            border-radius: 10px;
            color: #78859a;
            text-align: center;
        }

        .qltc-actions {
            display: flex;
            justify-content: flex-end;
            position: sticky;
            bottom: 12px;
            z-index: 2;
            padding: 12px 0;
            pointer-events: none;
        }

        .qltc-save {
            pointer-events: auto;
            min-height: 46px;
            padding: 12px 24px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .17);
            transition: background .2s, transform .2s;
        }

        .qltc-save:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .qltc-save:focus-visible,
        .qltc-visit:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        @media(max-width:1000px) {
            .qltc-banner-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width:700px) {

            .qltc-grid,
            .qltc-banner-grid {
                grid-template-columns: 1fr;
            }

            .qltc-field.full {
                grid-column: auto;
            }

            .qltc-head h1 {
                font-size: 23px;
            }

            .qltc-card {
                padding: 17px;
            }

            .qltc-note {
                margin-bottom: 18px;
            }

            .qltc-actions {
                bottom: 0;
            }

            .qltc-save {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="qltc-wrap">
        <div class="qltc-head">
            <div>
                <h1>Quản lý trang chủ</h1>
                <p>Cập nhật header, banner thương hiệu và thông tin doanh nghiệp ở footer.</p>
            </div>
            <a href="{{ route('trang-chu') }}" target="_blank" rel="noopener noreferrer" class="qltc-visit"><i
                    class="bi bi-box-arrow-up-right"></i> Xem trang chủ</a>
        </div>

        @if (session('success'))
            <div class="qltc-alert qltc-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="qltc-alert qltc-danger" role="alert">
                <strong>Vui lòng kiểm tra lại thông tin:</strong>
                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('quan-ly.trang-chu-cau-hinh.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <section class="qltc-card">
                <h2>1. Thông tin Header</h2>
                <p class="qltc-note">Logo và ảnh cam kết sẽ được hiển thị trên đầu website sau khi kết nối giao diện.</p>
                <div class="qltc-grid">
                    <div class="qltc-field">
                        <label for="ten_website">Tên website <span style="color:#be123c;">*</span></label>
                        <input class="qltc-input" type="text" id="ten_website" name="ten_website" maxlength="150" required
                            value="{{ old('ten_website', $cauHinh?->ten_website ?? 'AquaStore') }}">
                        @error('ten_website') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="hotline">Hotline</label>
                        <input class="qltc-input" type="text" id="hotline" name="hotline" maxlength="30"
                            value="{{ old('hotline', $cauHinh?->hotline) }}" placeholder="Ví dụ: 0900 000 000">
                        @error('hotline') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="logo">Logo website</label>
                        @if ($cauHinh?->logo)
                            <img class="qltc-preview" src="{{ asset('storage/' . $cauHinh->logo) }}"
                                alt="Logo website hiện tại">
                        @endif
                        <input class="qltc-input" type="file" id="logo" name="logo"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="qltc-help">JPG, PNG hoặc WebP; tối đa 2 MB. Bỏ trống để giữ ảnh hiện tại.</span>
                        @error('logo') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="banner_cam_ket">Ảnh cam kết chính hãng</label>
                        @if ($cauHinh?->banner_cam_ket)
                            <img class="qltc-preview" src="{{ asset('storage/' . $cauHinh->banner_cam_ket) }}"
                                alt="Ảnh cam kết hiện tại">
                        @endif
                        <input class="qltc-input" type="file" id="banner_cam_ket" name="banner_cam_ket"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="qltc-help">JPG, PNG hoặc WebP; tối đa 4 MB. Bỏ trống để giữ ảnh hiện tại.</span>
                        @error('banner_cam_ket') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <section class="qltc-card">
                <h2>2. Banner thương hiệu / đại lý</h2>
                <p class="qltc-note">Tối đa 10 ảnh. Banner được trình chiếu theo thứ tự tải lên. Chọn “Xóa ảnh này” rồi nhấn
                    Lưu để xóa.</p>
                @php $danhSachBanner = $cauHinh?->banner_thuong_hieu ?? []; @endphp
                @if (count($danhSachBanner) > 0)
                    <div class="qltc-banner-grid">
                        @foreach ($danhSachBanner as $viTri => $duongDan)
                            <div class="qltc-banner">
                                <img src="{{ asset('storage/' . $duongDan) }}" alt="Banner thương hiệu {{ $viTri + 1 }}"
                                    loading="lazy">
                                <div class="qltc-banner-bottom">
                                    <input type="checkbox" name="banner_xoa[]" id="banner_xoa_{{ $viTri }}" value="{{ $duongDan }}"
                                        @checked(in_array($duongDan, old('banner_xoa', []), true))>
                                    <label for="banner_xoa_{{ $viTri }}">Xóa ảnh này</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="qltc-empty" style="margin-bottom:18px;">Chưa có banner nào. Hãy tải ảnh để chuẩn bị hiển thị
                        trên trang chủ.</div>
                @endif
                <div class="qltc-field">
                    <label for="banner_moi">Thêm banner mới</label>
                    <input class="qltc-input" type="file" id="banner_moi" name="banner_moi[]" multiple
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <span class="qltc-help">Có thể chọn nhiều ảnh cùng lúc; mỗi ảnh tối đa 5 MB. Tổng số ảnh sau khi lưu
                        không quá 10.</span>
                    @error('banner_moi') <span class="qltc-error">{{ $message }}</span> @enderror
                    @error('banner_moi.*') <span class="qltc-error">{{ $message }}</span> @enderror
                </div>
            </section>

            <section class="qltc-card">
                <h2>3. Thông tin doanh nghiệp và Footer</h2>
                <p class="qltc-note">Các thông tin này sẽ được hiển thị tại cuối trang sau khi kết nối layout.</p>
                <div class="qltc-grid">
                    <div class="qltc-field">
                        <label for="email">Email doanh nghiệp</label>
                        <input class="qltc-input" type="email" id="email" name="email" maxlength="150"
                            value="{{ old('email', $cauHinh?->email) }}" placeholder="contact@example.com">
                        @error('email') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="dia_chi">Địa chỉ</label>
                        <textarea class="qltc-input" id="dia_chi" name="dia_chi" maxlength="5000"
                            placeholder="Địa chỉ doanh nghiệp">{{ old('dia_chi', $cauHinh?->dia_chi) }}</textarea>
                        @error('dia_chi') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field full">
                        <label for="gioi_thieu_footer">Giới thiệu doanh nghiệp ở footer</label>
                        <textarea class="qltc-input" id="gioi_thieu_footer" name="gioi_thieu_footer" maxlength="5000"
                            placeholder="Giới thiệu ngắn về AquaStore">{{ old('gioi_thieu_footer', $cauHinh?->gioi_thieu_footer) }}</textarea>
                        @error('gioi_thieu_footer') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="facebook_url">Liên kết Facebook</label>
                        <input class="qltc-input" type="url" id="facebook_url" name="facebook_url" maxlength="500"
                            value="{{ old('facebook_url', $cauHinh?->facebook_url) }}"
                            placeholder="https://facebook.com/...">
                        @error('facebook_url') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="qltc-field">
                        <label for="zalo_url">Liên kết Zalo</label>
                        <input class="qltc-input" type="url" id="zalo_url" name="zalo_url" maxlength="500"
                            value="{{ old('zalo_url', $cauHinh?->zalo_url) }}" placeholder="https://zalo.me/...">
                        @error('zalo_url') <span class="qltc-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <div class="qltc-actions">
                <button class="qltc-save" type="submit">Lưu cấu hình trang chủ</button>
            </div>
        </form>
    </div>
@endsection