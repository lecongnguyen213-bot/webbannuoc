@extends('layouts.admin')

@section('title', 'Quản lý phí giao hàng - AquaStore')

@push('styles')
    <style>
        .pg-page {
            width: 100%;
            min-width: 0;
            color: #263449;
        }

        .pg-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .pg-header h1 {
            font-size: 28px;
            font-weight: 750;
            color: #202b3d;
            margin: 0 0 6px;
        }

        .pg-header p {
            color: #78859a;
            margin: 0;
        }

        .pg-card {
            background: #fff;
            border: 1px solid #e1e7ef;
            border-radius: 11px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .pg-stat {
            padding: 20px;
            min-height: 110px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .pg-stat-label {
            color: #738198;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .pg-stat-value {
            font-size: 28px;
            font-weight: 750;
            line-height: 1.2;
        }

        .pg-stat-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf3ff;
            color: #3269dc;
            font-size: 23px;
        }

        .pg-card-header {
            padding: 19px 21px;
            border-bottom: 1px solid #e8edf4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pg-card-header h2 {
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .pg-card-body {
            padding: 21px;
        }

        .pg-page .form-label {
            color: #3a485e;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .pg-page .form-control {
            min-height: 45px;
            border: 1px solid #d4dce7;
            border-radius: 8px;
        }

        .pg-page .form-control:focus {
            border-color: #6a9df8;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .pg-help {
            font-size: 14px;
            color: #7b889b;
        }

        .pg-info {
            padding: 14px 17px;
            background: #f0f6ff;
            color: #365a86;
            border: 1px solid #dce9ff;
            border-radius: 9px;
            font-size: 14px;
        }

        .pg-table-wrap {
            overflow-x: auto;
            padding: 12px 16px;
        }

        .pg-table {
            width: 100%;
            min-width: 1080px;
            border-collapse: collapse;
        }

        .pg-table th {
            background: #f7f9fc;
            padding: 15px 13px;
            color: #46556d;
            font-weight: 650;
            border-bottom: 1px solid #e3e9f1;
            white-space: nowrap;
        }

        .pg-table td {
            padding: 16px 13px;
            border-bottom: 1px solid #edf1f6;
            vertical-align: middle;
        }

        .pg-table tbody tr:hover {
            background: #fafcff;
        }

        .pg-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .pg-table .form-control {
            min-height: 40px;
            font-size: 14px;
        }

        .pg-code {
            font-weight: 700;
            color: #2563eb;
        }

        .pg-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 650;
            white-space: nowrap;
        }

        .pg-active {
            background: #dcfce7;
            color: #166534;
        }

        .pg-inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .pg-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pg-actions form {
            margin: 0;
        }

        .pg-empty {
            padding: 48px 20px !important;
            text-align: center;
            color: #8390a4;
        }

        .pg-table-ship {
            min-width: 850px;
        }

        .pg-pagination {
            padding: 18px 20px;
            border-top: 1px solid #edf1f6;
        }

        @media(max-width:767px) {
            .pg-header h1 {
                font-size: 24px;
            }

            .pg-card-body {
                padding: 16px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $dsTrangHienTai = $khuVuc->getCollection();

        $soDangHoTro = $dsTrangHienTai
            ->filter(fn($kv) => (bool) $kv->trang_thai)
            ->count();

        $soTamNgung = $dsTrangHienTai->count() - $soDangHoTro;
    @endphp

    <div class="pg-page">

        <div class="pg-header">
            <div>
                <h1>Quản lý phí giao hàng</h1>
                <p>Thiết lập phí vận chuyển, nhân viên giao mặc định và theo dõi phân công đơn hàng.</p>
            </div>

            <a href="#themKhuVuc" class="btn btn-primary px-3 py-2">
                <i class="bi bi-plus-circle me-1"></i>
                Thêm khu vực
            </a>
        </div>

        @if(session('thanh_cong'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('thanh_cong') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Vui lòng kiểm tra thông tin
                </div>
                @foreach($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        {{-- THỐNG KÊ --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="pg-card pg-stat mb-0">
                    <div>
                        <div class="pg-stat-label">Tổng khu vực</div>
                        <div class="pg-stat-value text-primary">
                            {{ number_format($khuVuc->total()) }}
                        </div>
                    </div>
                    <div class="pg-stat-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="pg-card pg-stat mb-0">
                    <div>
                        <div class="pg-stat-label">Đang hỗ trợ (trang này)</div>
                        <div class="pg-stat-value text-success">
                            {{ number_format($soDangHoTro) }}
                        </div>
                    </div>
                    <div class="pg-stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <div class="pg-card pg-stat mb-0">
                    <div>
                        <div class="pg-stat-label">Tạm ngưng (trang này)</div>
                        <div class="pg-stat-value text-warning">
                            {{ number_format($soTamNgung) }}
                        </div>
                    </div>
                    <div class="pg-stat-icon">
                        <i class="bi bi-pause-circle"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- THÊM KHU VỰC --}}
        <div class="pg-card" id="themKhuVuc">
            <div class="pg-card-header">
                <h2>
                    <i class="bi bi-plus-square text-primary me-2"></i>
                    Thêm khu vực giao hàng
                </h2>
                <span class="text-secondary small">Thiết lập khu vực mới</span>
            </div>

            <div class="pg-card-body">
                <form method="POST" action="{{ route('quan-ly.phi-giao-hang.store') }}">
                    @csrf

                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-6 col-xl-3">
                            <label for="pg-nhanvien" class="form-label">Nhân viên giao mặc định</label>
                            <select id="pg-nhanvien" name="nhanviengiaomacdinhid" class="form-select">
                                <option value="">Chưa phân công</option>
                                @foreach($nhanVienGiao as $nv)
                                    <option value="{{ $nv->id }}" @selected(old('nhanviengiaomacdinhid') == $nv->id)>
                                        {{ $nv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label for="pg-ma" class="form-label">
                                Mã khu vực <span class="text-danger">*</span>
                            </label>
                            <input id="pg-ma" type="text" name="ma_khu_vuc" class="form-control" maxlength="30"
                                placeholder="VD: KV001" value="{{ old('ma_khu_vuc') }}" required>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <label for="pg-phuong" class="form-label">
                                Phường / xã <span class="text-danger">*</span>
                            </label>
                            <input id="pg-phuong" type="text" name="ten_phuong_xa" class="form-control" maxlength="150"
                                placeholder="Tên phường hoặc xã" value="{{ old('ten_phuong_xa') }}" required>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <label for="pg-tinh" class="form-label">
                                Tỉnh / thành phố <span class="text-danger">*</span>
                            </label>
                            <input id="pg-tinh" type="text" name="ten_tinh_thanh" class="form-control" maxlength="150"
                                placeholder="Tên tỉnh hoặc thành phố" value="{{ old('ten_tinh_thanh') }}" required>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <label for="pg-phi" class="form-label">
                                Phí giao hàng (VNĐ) <span class="text-danger">*</span>
                            </label>
                            <input id="pg-phi" type="number" name="phi_giao_hang" class="form-control" min="0"
                                max="100000000" step="1" value="{{ old('phi_giao_hang', 0) }}" required>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-2">
                                <div class="pg-help">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Mã khu vực phải duy nhất. Phí 0 đồng là miễn phí giao hàng.
                                </div>

                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Thêm khu vực
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- DANH SÁCH KHU VỰC --}}
        <div class="pg-card">
            <div class="pg-card-header">
                <h2>
                    <i class="bi bi-geo-alt text-primary me-2"></i>
                    Danh sách khu vực giao hàng
                </h2>
                <span class="text-secondary">
                    {{ number_format($khuVuc->total()) }} khu vực
                </span>
            </div>

            <div class="pg-card-body pb-0">
                <div class="pg-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Chỉ khu vực đang bật mới xuất hiện tại trang thanh toán.
                    Bạn có thể sửa thông tin từng dòng và nhấn Lưu.
                </div>
            </div>

            <div class="pg-table-wrap">
                <table class="pg-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã khu vực</th>
                            <th>Phường / xã</th>
                            <th>Tỉnh / thành phố</th>
                            <th>Phí giao (VNĐ)</th>
                            <th>Nhân viên mặc định</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($khuVuc as $kv)
                            @php
                                $formId = 'pg-sua-' . $kv->id;
                            @endphp

                            <tr>
                                <td>
                                    {{ $khuVuc->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <input type="text" name="ma_khu_vuc" form="{{ $formId }}" class="form-control pg-code"
                                        value="{{ $kv->ma_khu_vuc }}" maxlength="30" aria-label="Mã khu vực" required>
                                </td>

                                <td>
                                    <input type="text" name="ten_phuong_xa" form="{{ $formId }}" class="form-control"
                                        value="{{ $kv->ten_phuong_xa }}" maxlength="150" aria-label="Phường xã" required>
                                </td>

                                <td>
                                    <input type="text" name="ten_tinh_thanh" form="{{ $formId }}" class="form-control"
                                        value="{{ $kv->ten_tinh_thanh }}" maxlength="150" aria-label="Tỉnh thành" required>
                                </td>

                                <td>
                                    <input type="number" name="phi_giao_hang" form="{{ $formId }}"
                                        class="form-control fw-semibold" min="0" max="100000000" step="1"
                                        value="{{ $kv->phi_giao_hang }}" aria-label="Phí giao hàng" required>
                                </td>

                                <td>
                                    <select name="nhanviengiaomacdinhid" form="{{ $formId }}" class="form-select"
                                        aria-label="Nhân viên giao mặc định">
                                        <option value="">Chưa phân công</option>
                                        @foreach($nhanVienGiao as $nv)
                                            <option value="{{ $nv->id }}" @selected($kv->nhanviengiaomacdinhid == $nv->id)>
                                                {{ $nv->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    @if($kv->trang_thai)
                                        <span class="pg-badge pg-active">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Đang hỗ trợ
                                        </span>
                                    @else
                                        <span class="pg-badge pg-inactive">
                                            <i class="bi bi-pause-circle-fill"></i>
                                            Tạm ngưng
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form id="{{ $formId }}" method="POST"
                                        action="{{ route('quan-ly.phi-giao-hang.update', $kv) }}">
                                        @csrf
                                        @method('PUT')
                                    </form>

                                    <div class="pg-actions">
                                        <button type="submit" form="{{ $formId }}"
                                            class="btn btn-outline-primary btn-sm px-3 py-2">
                                            <i class="bi bi-floppy me-1"></i>
                                            Lưu
                                        </button>

                                        <form method="POST" action="{{ route('quan-ly.phi-giao-hang.toggle', $kv) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm px-3 py-2 {{ $kv->trang_thai ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                onclick="return confirm(@js($kv->trang_thai ? 'Tạm ngưng giao hàng tại khu vực này?' : 'Bật hỗ trợ giao hàng tại khu vực này?'))">
                                                @if($kv->trang_thai)
                                                    <i class="bi bi-pause-circle me-1"></i>
                                                    Tạm ngưng
                                                @else
                                                    <i class="bi bi-play-circle me-1"></i>
                                                    Bật hỗ trợ
                                                @endif
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="pg-empty">
                                    <i class="bi bi-geo-alt d-block fs-1 mb-2"></i>
                                    <strong>Chưa có khu vực giao hàng</strong>
                                    <div class="mt-1">
                                        Thêm khu vực đầu tiên để hỗ trợ khách đặt giao hàng.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($khuVuc->hasPages())
                <div class="pg-pagination">
                    {{ $khuVuc->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        {{-- DANH SACH PHAN CONG GIAO HANG --}}
        <div class="pg-card" id="phanCongGiaoHang">
            <div class="pg-card-header">
                <h2><i class="bi bi-truck text-primary me-2"></i>Phân công giao hàng</h2>
                <span class="text-secondary">{{ number_format($donGiao->total()) }} đơn</span>
            </div>
            <div class="pg-card-body pb-0">
                <form method="GET" action="{{ route('quan-ly.phi-giao-hang.index') }}#phanCongGiaoHang"
                    class="row g-3 align-items-end">
                    <div class="col-12 col-lg-6">
                        <label class="form-label" for="pg-timdon">Tìm đơn hoặc nhân viên</label>
                        <input class="form-control" id="pg-timdon" name="q" value="{{ $tuKhoa }}"
                            placeholder="Mã đơn, khách hàng, nhân viên">
                    </div>
                    <div class="col-12 col-lg-4">
                        <label class="form-label" for="pg-trangthai">Trạng thái giao hàng</label>
                        <select class="form-select" id="pg-trangthai" name="trangthai">
                            @foreach(['' => 'Tất cả', 'chuaphancong' => 'Chưa phân công', 'cho_giao' => 'Chờ giao', 'dang_giao' => 'Đang giao', 'giao_thanh_cong' => 'Giao thành công', 'giao_that_bai' => 'Giao thất bại'] as $ma => $ten)
                                <option value="{{ $ma }}" @selected($trangThai === $ma)>{{ $ten }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-2">
                        <button type="submit" class="btn btn-primary w-100 py-2"><i
                                class="bi bi-search me-1"></i>Lọc</button>
                    </div>
                </form>
            </div>
            <div class="pg-table-wrap">
                <table class="pg-table pg-table-ship">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Nhân viên giao</th>
                            <th>Trạng thái</th>
                            <th>Ngày phân công</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donGiao as $don)
                            @php
                                $nhan = [
                                    'cho_giao' => ['Chờ giao', 'bg-info-subtle text-info-emphasis'],
                                    'dang_giao' => ['Đang giao', 'bg-primary-subtle text-primary-emphasis'],
                                    'giao_thanh_cong' => ['Thành công', 'bg-success-subtle text-success-emphasis'],
                                    'giao_that_bai' => ['Thất bại', 'bg-danger-subtle text-danger-emphasis'],
                                ][$don->trangthaigiao] ?? ['Chưa phân công', 'bg-warning-subtle text-warning-emphasis'];
                            @endphp
                            <tr>
                                <td class="pg-code">{{ $don->ma_don_hang }}</td>
                                <td><strong>{{ $don->ten_nguoi_nhan }}</strong>
                                    <div class="pg-help">{{ $don->so_dien_thoai_nhan }}</div>
                                </td>
                                <td>{{ $don->nhanviengiao ?? 'Chưa có nhân viên' }}</td>
                                <td><span class="badge rounded-pill {{ $nhan[1] }}">{{ $nhan[0] }}</span></td>
                                <td>{{ $don->ngay_phan_cong ? \Carbon\Carbon::parse($don->ngay_phan_cong)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('quan-ly.don-hang.show', $don->id) }}">{{ !$don->trangthaigiao ? 'Phân công' : 'Chi tiết' }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="pg-empty">Không có đơn giao hàng phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($donGiao->hasPages())
                <div class="pg-pagination">{{ $donGiao->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>

    </div>
@endsection