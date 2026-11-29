@extends('layouts.admin')

@section('content')
    <style>
        .sp-page {
            max-width: 1250px;
            margin: 0 auto;
            padding: 10px;
            font-size: 16px;
            color: #334155
        }

        .sp-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 25px
        }

        .sp-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 6px
        }

        .sp-header p {
            color: #64748b;
            margin: 0
        }

        .sp-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(20, 60, 100, .05);
            margin-bottom: 22px;
            overflow: hidden
        }

        .sp-card-body {
            padding: 22px
        }

        .sp-card-title {
            font-size: 20px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 20px
        }

        .sp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 18px;
            border: 0;
            border-radius: 10px;
            background: #087ad1;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer
        }

        .sp-btn:hover {
            background: #065fa4;
            color: #fff
        }

        .sp-btn-light {
            background: #f1f5f9;
            color: #334155
        }

        .sp-btn-light:hover {
            background: #e2e8f0;
            color: #334155
        }

        .sp-filter {
            display: grid;
            grid-template-columns: 2fr 1.3fr 1.2fr auto;
            gap: 15px;
            align-items: end
        }

        .sp-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px
        }

        .sp-field input,
        .sp-field select {
            box-sizing: border-box;
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #334155;
            font: inherit
        }

        .sp-filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .sp-table-wrap {
            overflow-x: auto
        }

        .sp-table {
            width: 100%;
            min-width: 920px;
            border-collapse: collapse
        }

        .sp-table th {
            background: #f1f7fc;
            color: #36536f;
            font-size: 15px;
            font-weight: 700;
            text-align: left;
            padding: 15px
        }

        .sp-table td {
            padding: 15px;
            border-top: 1px solid #edf2f7;
            font-size: 15px;
            vertical-align: middle
        }

        .sp-table tbody tr:hover {
            background: #f8fbff
        }

        .sp-product {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .sp-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            flex-shrink: 0
        }

        .sp-no-image {
            width: 65px;
            height: 65px;
            border-radius: 9px;
            background: #eaf4ff;
            color: #4388b9;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 12px;
            flex-shrink: 0
        }

        .sp-name {
            font-weight: 700;
            color: #1e293b
        }

        .sp-muted {
            color: #64748b;
            font-size: 14px;
            margin-top: 4px
        }

        .sp-price {
            font-weight: 700;
            color: #0369a1;
            white-space: nowrap
        }

        .sp-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap
        }

        .sp-active {
            background: #dcfce7;
            color: #166534
        }

        .sp-inactive {
            background: #f1f5f9;
            color: #64748b
        }

        .sp-deposit {
            color: #b45309;
            font-weight: 600
        }

        .sp-empty {
            text-align: center;
            padding: 55px 20px;
            color: #64748b
        }

        .sp-pagination {
            padding: 20px
        }

        .sp-message {
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 600
        }

        .sp-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534
        }

        .sp-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239
        }

        .sp-list-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap
        }

        @media(max-width:900px) {
            .sp-filter {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:600px) {
            .sp-filter {
                grid-template-columns: 1fr
            }

            .sp-header h1 {
                font-size: 25px
            }

            .sp-card-body {
                padding: 16px
            }
        }

        .sp-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .sp-actions form {
            margin: 0;
        }

        .sp-action {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .sp-edit {
            background: #e0f2fe;
            color: #0369a1;
        }

        .sp-toggle {
            background: #f1f5f9;
            color: #475569;
        }

        .sp-delete {
            background: #ffe4e6;
            color: #be123c;
        }

        .sp-delete:hover {
            background: #fecdd3;
            color: #9f1239;
        }
    </style>

    <div class="sp-page">

        @if(session('success'))
            <div class="sp-message sp-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="sp-message sp-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="sp-header">
            <div>
                <h1>Quản lý sản phẩm</h1>
                <p>Quản lý danh sách sản phẩm của Lê Gia Phát Water.</p>
            </div>

            <a href="{{ route('quan-ly.san-pham.create') }}" class="sp-btn">
                + Thêm sản phẩm
            </a>
        </div>

        <div class="sp-card">
            <div class="sp-card-body">
                <h2 class="sp-card-title">Tìm kiếm và lọc sản phẩm</h2>

                <form method="GET" action="{{ route('quan-ly.san-pham.index') }}" class="sp-filter">

                    <div class="sp-field">
                        <label for="q">Từ khóa</label>
                        <input id="q" type="text" name="q" value="{{ $tuKhoa }}" placeholder="Tên, mã, thương hiệu...">
                    </div>

                    <div class="sp-field">
                        <label for="danh_muc_id">Danh mục</label>
                        <select id="danh_muc_id" name="danh_muc_id">
                            <option value="">Tất cả danh mục</option>
                            @foreach($danhMucs as $dm)
                                <option value="{{ $dm->id }}" @selected((string) $danhMucId === (string) $dm->id)>
                                    {{ $dm->ten_danh_muc }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sp-field">
                        <label for="trang_thai">Trạng thái</label>
                        <select id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="1" @selected((string) $trangThai === '1')>
                                Đang kinh doanh
                            </option>
                            <option value="0" @selected((string) $trangThai === '0')>
                                Ngừng kinh doanh
                            </option>
                        </select>
                    </div>

                    <div class="sp-filter-actions">
                        <button type="submit" class="sp-btn">Tìm kiếm</button>
                        <a href="{{ route('quan-ly.san-pham.index') }}" class="sp-btn sp-btn-light">Xóa lọc</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="sp-card">
            <div class="sp-card-body sp-list-heading">
                <h2 class="sp-card-title" style="margin:0">
                    Danh sách sản phẩm
                </h2>
                <span class="sp-muted">
                    Tổng: {{ $sanPhams->total() }} sản phẩm
                </span>
            </div>

            <div class="sp-table-wrap">
                <table class="sp-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Mã SP</th>
                            <th>Danh mục</th>
                            <th>Giá bán</th>
                            <th>Vỏ bình</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanPhams as $sp)
                            <tr>
                                <td>
                                    <div class="sp-product">
                                        @if($sp->hinh_anh)
                                            <img src="{{ asset('storage/' . $sp->hinh_anh) }}" alt="{{ $sp->ten_san_pham }}"
                                                class="sp-image">
                                        @else
                                            <div class="sp-no-image">Chưa có ảnh</div>
                                        @endif

                                        <div>
                                            <div class="sp-name">
                                                {{ $sp->ten_san_pham }}
                                            </div>
                                            <div class="sp-muted">
                                                {{ $sp->thuong_hieu ?: 'Chưa có thương hiệu' }}
                                            </div>
                                            <div class="sp-muted">
                                                {{ $sp->dung_tich }}
                                                {{ $sp->don_vi_tinh }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $sp->ma_san_pham }}</td>

                                <td>
                                    {{ $sp->danhMuc?->ten_danh_muc ?? 'Chưa phân loại' }}
                                </td>

                                <td class="sp-price">
                                    {{ number_format($sp->gia_ban, 0, ',', '.') }}đ
                                </td>

                                <td>
                                    @if($sp->co_vo_binh)
                                        <span class="sp-deposit">Có vỏ bình</span>
                                        <div class="sp-muted">
                                            Cọc:
                                            {{ number_format($sp->tien_coc_vo, 0, ',', '.') }}đ
                                        </div>
                                    @else
                                        <span class="sp-muted">Không</span>
                                    @endif
                                </td>

                                <td>
                                    @if($sp->trang_thai)
                                        <span class="sp-badge sp-active">Đang bán</span>
                                    @else
                                        <span class="sp-badge sp-inactive">Ngừng bán</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="sp-actions">

                                        <a href="{{ route('quan-ly.san-pham.edit', $sp->id) }}" class="sp-action sp-edit">
                                            Sửa
                                        </a>

                                        <form method="POST" action="{{ route('quan-ly.san-pham.toggle', $sp->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="sp-action sp-toggle"
                                                onclick="return confirm('Bạn muốn thay đổi trạng thái sản phẩm này?')">
                                                {{ $sp->trang_thai ? 'Ngừng bán' : 'Mở bán' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('quan-ly.san-pham.destroy', $sp->id) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này? Thao tác không thể hoàn tác.')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="sp-action sp-delete">
                                                Xóa
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="sp-empty">
                                    Không tìm thấy sản phẩm phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $sanPhams->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection