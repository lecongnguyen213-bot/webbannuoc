@extends('layouts.admin')

@section('title', 'Quản lý nhập kho')

@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Quản lý nhập kho</h1>
                <p class="text-muted mb-0">Theo dõi phiếu nhập từ nhà cung cấp, xác nhận nhập kho và biến động tồn kho.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('quan-ly.phieu-nhap.cong-no-vo') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left-right me-1"></i>Công nợ vỏ NPP
                </a>
                <a href="{{ route('quan-ly.phieu-nhap.create', ['loai' => 'thu_vo']) }}" class="btn btn-outline-success">
                    <i class="bi bi-arrow-return-left me-1"></i>Tạo phiếu thu vỏ
                </a>
                <a href="{{ route('quan-ly.phieu-nhap.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tạo phiếu nhập
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Tổng phiếu nhập</div>
                        <div class="fs-3 fw-bold text-primary">{{ number_format((int) ($thongKe->tong_phieu ?? 0)) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Phiếu nháp</div>
                        <div class="fs-3 fw-bold text-warning">{{ number_format((int) ($thongKe->so_phieu_nhap ?? 0)) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Đã nhập kho</div>
                        <div class="fs-3 fw-bold text-success">{{ number_format((int) ($thongKe->so_phieu_da_nhap ?? 0)) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Giá trị đã nhập</div>
                        <div class="fs-4 fw-bold">
                            {{ number_format((float) ($thongKe->tong_gia_tri_nhap ?? 0), 0, ',', '.') }} đ
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('quan-ly.phieu-nhap.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tìm kiếm</label>
                        <input type="text" name="q" value="{{ $tuKhoa }}" class="form-control"
                            placeholder="Mã phiếu, nhà cung cấp...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nhà cung cấp</label>
                        <select name="nha_cung_cap_id" class="form-select">
                            <option value="">Tất cả nhà cung cấp</option>
                            @foreach ($nhaCungCaps as $ncc)
                                <option value="{{ $ncc->id }}" @selected((string) $nhaCungCapId === (string) $ncc->id)>
                                    {{ $ncc->ten_nha_cung_cap }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trang_thai" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="nhap" @selected($trangThai === 'nhap')>Nháp</option>
                            <option value="da_nhap" @selected($trangThai === 'da_nhap')>Đã nhập</option>
                            <option value="huy" @selected($trangThai === 'huy')>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Lọc</button>
                        <a href="{{ route('quan-ly.phieu-nhap.index') }}" class="btn btn-secondary">Xóa</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Nhà cung cấp</th>
                                <th>Ngày nhập</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Người tạo</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($phieuNhaps as $pn)
                                @php
                                    [$nhanTT, $classTT] = match ($pn->trang_thai) {
                                        'da_nhap' => ['Đã nhập', 'bg-success-subtle text-success'],
                                        'huy' => ['Đã hủy', 'bg-danger-subtle text-danger'],
                                        default => ['Nháp', 'bg-warning-subtle text-warning-emphasis'],
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $pn->ma_phieu_nhap }}</td>
                                    <td>{{ $pn->ten_nha_cung_cap ?? '—' }}</td>
                                    <td>{{ $pn->ngay_nhap ? \Illuminate\Support\Carbon::parse($pn->ngay_nhap)->format('d/m/Y H:i') : 'Chưa nhập' }}
                                    </td>
                                    <td class="fw-semibold">{{ number_format((float) $pn->tong_tien, 0, ',', '.') }} đ</td>
                                    <td><span class="badge rounded-pill px-3 py-2 {{ $classTT }}">{{ $nhanTT }}</span></td>
                                    <td>{{ $pn->ten_nguoi_tao ?? '—' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('quan-ly.phieu-nhap.edit', $pn->id) }}"
                                            class="btn btn-sm btn-outline-secondary">Sửa</a>
                                        <a href="{{ route('quan-ly.phieu-nhap.show', $pn->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Chưa có phiếu nhập nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($phieuNhaps->hasPages())
                <div class="card-footer bg-white">
                    {{ $phieuNhaps->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection