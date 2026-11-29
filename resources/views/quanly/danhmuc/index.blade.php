@extends('layouts.admin')

@section('content')
    <style>
        .dm-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px;
            font-size: 16px;
            color: #334155
        }

        .dm-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px
        }

        .dm-header h1 {
            font-size: 30px;
            color: #153b64;
            margin: 0 0 6px;
            font-weight: 700
        }

        .dm-header p {
            color: #64748b;
            margin: 0
        }

        .dm-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(20, 60, 100, .05);
            overflow: hidden;
            margin-bottom: 22px
        }

        .dm-card-body {
            padding: 22px
        }

        .dm-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 18px
        }

        .dm-btn {
            display: inline-block;
            padding: 11px 18px;
            background: #087ad1;
            color: #fff;
            border: 0;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none
        }

        .dm-btn:hover {
            background: #065fa4;
            color: #fff
        }

        .dm-btn-light {
            background: #f1f5f9;
            color: #334155
        }

        .dm-btn-light:hover {
            background: #e2e8f0;
            color: #334155
        }

        .dm-input,
        .dm-textarea,
        .dm-select {
            box-sizing: border-box;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            font: inherit;
            color: #334155
        }

        .dm-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px
        }

        .dm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .dm-full {
            grid-column: 1/-1
        }

        .dm-table-wrap {
            overflow-x: auto
        }

        .dm-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px
        }

        .dm-table th {
            background: #f1f7fc;
            color: #36536f;
            text-align: left;
            font-size: 15px;
            padding: 15px
        }

        .dm-table td {
            padding: 15px;
            border-top: 1px solid #edf2f7;
            font-size: 15px;
            vertical-align: middle
        }

        .dm-table tr:hover {
            background: #f8fbff
        }

        .dm-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600
        }

        .dm-active {
            background: #dcfce7;
            color: #166534
        }

        .dm-inactive {
            background: #f1f5f9;
            color: #64748b
        }

        .dm-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap
        }

        .dm-actions form {
            margin: 0
        }

        .dm-action {
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block
        }

        .dm-edit {
            background: #e0f2fe;
            color: #0369a1
        }

        .dm-toggle {
            background: #f1f5f9;
            color: #475569
        }

        .dm-delete {
            background: #ffe4e6;
            color: #be123c
        }

        .dm-message {
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 20px
        }

        .dm-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534
        }

        .dm-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239
        }

        .dm-empty {
            text-align: center;
            color: #64748b;
            padding: 45px 20px
        }

        .dm-pagination {
            padding: 20px
        }

        .dm-dialog {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 0;
            width: min(95vw, 550px);
            max-height: 90vh;
            overflow: auto
        }

        .dm-dialog::backdrop {
            background: rgba(15, 23, 42, .5)
        }

        .dm-dialog-body {
            padding: 25px
        }

        .dm-dialog-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px
        }

        .dm-dialog-header h2 {
            margin: 0
        }

        .dm-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px
        }

        @media(max-width:650px) {
            .dm-grid {
                grid-template-columns: 1fr
            }

            .dm-header h1 {
                font-size: 25px
            }
        }
    </style>

    <div class="dm-page">

        @if(session('success') || session('thanh_cong'))
            <div class="dm-message dm-success">
                {{ session('success') ?? session('thanh_cong') }}
            </div>
        @endif

        @if(session('error') || session('loi'))
            <div class="dm-message dm-error">
                {{ session('error') ?? session('loi') }}
            </div>
        @endif

        @if($errors->any())
            <div class="dm-message dm-error">
                <strong>Thông tin chưa hợp lệ:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="dm-header">
            <div>
                <h1>Quản lý danh mục</h1>
                <p>Quản lý nhóm sản phẩm nước của Lê Gia Phát Water.</p>
            </div>

            <button type="button" class="dm-btn" onclick="moThemDanhMuc()">
                + Thêm danh mục
            </button>
        </div>

        <div class="dm-card">
            <div class="dm-card-body">
                <h2>Tìm kiếm danh mục</h2>

                <form method="GET" action="{{ route('quan-ly.danh-muc.index') }}"
                    style="display:flex;gap:10px;flex-wrap:wrap">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nhập tên danh mục..."
                        class="dm-input" style="flex:1;min-width:200px">

                    <button class="dm-btn" type="submit">Tìm kiếm</button>

                    <a href="{{ route('quan-ly.danh-muc.index') }}" class="dm-btn dm-btn-light">
                        Xóa lọc
                    </a>
                </form>
            </div>
        </div>

        <div class="dm-card">
            <div class="dm-card-body">
                <h2 style="margin:0">Danh sách danh mục</h2>
            </div>

            <div class="dm-table-wrap">
                <table class="dm-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($danhMucs as $dm)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $dm->ten_danh_muc }}</strong>
                                </td>

                                <td>
                                    {{ $dm->mo_ta ?: 'Chưa có mô tả' }}
                                </td>

                                <td>
                                    @if($dm->trang_thai)
                                        <span class="dm-badge dm-active">
                                            Đang hoạt động
                                        </span>
                                    @else
                                        <span class="dm-badge dm-inactive">
                                            Đã ẩn
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="dm-actions">

                                        <button type="button" class="dm-action dm-edit" data-id="{{ $dm->id }}"
                                            data-ten="{{ $dm->ten_danh_muc }}" data-mo-ta="{{ $dm->mo_ta }}"
                                            onclick="moSuaDanhMuc(this)">
                                            Sửa
                                        </button>

                                        <form method="POST" action="{{ route('quan-ly.danh-muc.toggle', $dm->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="dm-action dm-toggle"
                                                onclick="return confirm('Thay đổi trạng thái danh mục này?')">
                                                {{ $dm->trang_thai ? 'Ẩn' : 'Bật lại' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('quan-ly.danh-muc.destroy', $dm->id) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="dm-action dm-delete"
                                                onclick="return confirm('Chỉ xóa danh mục khi không có sản phẩm liên kết. Bạn muốn tiếp tục?')">
                                                Xóa
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="dm-empty">
                                    Chưa có danh mục phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($danhMucs, 'links'))
                <div class="d-flex justify-content-center mt-4">
                    {{ $danhMucs->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- HỘP THOẠI THÊM DANH MỤC -->
    <dialog id="dialogThemDanhMuc" class="dm-dialog">
        <div class="dm-dialog-body">
            <div class="dm-dialog-header">
                <h2>Thêm danh mục</h2>
                <button type="button" onclick="document.getElementById('dialogThemDanhMuc').close()">
                    ✕
                </button>
            </div>

            <form method="POST" action="{{ route('quan-ly.danh-muc.store') }}">
                @csrf

                <div class="dm-field" style="margin-bottom:16px">
                    <label>Tên danh mục *</label>
                    <input type="text" name="ten_danh_muc" maxlength="255" class="dm-input" required>
                </div>

                <div class="dm-field">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" rows="4" class="dm-textarea"></textarea>
                </div>

                <div class="dm-dialog-actions">
                    <button type="button" class="dm-btn dm-btn-light"
                        onclick="document.getElementById('dialogThemDanhMuc').close()">
                        Hủy
                    </button>
                    <button type="submit" class="dm-btn">
                        Lưu danh mục
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- HỘP THOẠI SỬA DANH MỤC -->
    <dialog id="dialogSuaDanhMuc" class="dm-dialog">
        <div class="dm-dialog-body">
            <div class="dm-dialog-header">
                <h2>Sửa danh mục</h2>
                <button type="button" onclick="document.getElementById('dialogSuaDanhMuc').close()">
                    ✕
                </button>
            </div>

            <form id="formSuaDanhMuc" method="POST">
                @csrf
                @method('PUT')

                <div class="dm-field" style="margin-bottom:16px">
                    <label>Tên danh mục *</label>
                    <input id="suaTenDanhMuc" type="text" name="ten_danh_muc" maxlength="255" class="dm-input" required>
                </div>

                <div class="dm-field">
                    <label>Mô tả</label>
                    <textarea id="suaMoTa" name="mo_ta" rows="4" class="dm-textarea"></textarea>
                </div>

                <div class="dm-dialog-actions">
                    <button type="button" class="dm-btn dm-btn-light"
                        onclick="document.getElementById('dialogSuaDanhMuc').close()">
                        Hủy
                    </button>
                    <button type="submit" class="dm-btn">
                        Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        function moThemDanhMuc() {
            document.getElementById('dialogThemDanhMuc').showModal();
        }

        function moSuaDanhMuc(button) {
            const id = button.dataset.id;

            const urlMau = @json(route('quan-ly.danh-muc.update', ['id' => '__ID__']));

            document.getElementById('formSuaDanhMuc').action =
                urlMau.replace('__ID__', encodeURIComponent(id));

            document.getElementById('suaTenDanhMuc').value =
                button.dataset.ten || '';

            document.getElementById('suaMoTa').value =
                button.dataset.moTa || '';

            document.getElementById('dialogSuaDanhMuc').showModal();
        }
    </script>
@endsection