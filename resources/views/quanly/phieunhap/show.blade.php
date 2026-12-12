@extends('layouts.admin')

@section('title', 'Chi tiết phiếu nhập ' . $phieuNhap->ma_phieu_nhap)

@section('content')
@php
    [$nhanTrangThai, $classTrangThai] = match ($phieuNhap->trang_thai) {
        'da_nhap' => ['Đã nhập kho', 'bg-success-subtle text-success'],
        'huy' => ['Đã hủy', 'bg-danger-subtle text-danger'],
        default => ['Phiếu nháp', 'bg-warning-subtle text-warning-emphasis'],
    };
    $tongVoTra = $chiTiets->sum(fn ($item) => $item->co_vo_binh ? (int) ($item->so_vo_tra ?? 0) : 0);
@endphp

<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h1 class="h3 fw-bold mb-0">Phiếu nhập {{ $phieuNhap->ma_phieu_nhap }}</h1>
                <span class="badge rounded-pill px-3 py-2 {{ $classTrangThai }}">{{ $nhanTrangThai }}</span>
            </div>
            <div class="text-muted">Thông tin chi tiết hàng hóa nhập kho và số lượng vỏ bình trả nhà phân phối</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('quan-ly.phieu-nhap.index') }}" class="btn btn-outline-secondary">Danh sách</a>

            @if ($phieuNhap->trang_thai === 'nhap')
                <a href="{{ route('quan-ly.phieu-nhap.edit', $phieuNhap->id) }}" class="btn btn-outline-primary">Sửa nháp</a>
                <form method="POST" action="{{ route('quan-ly.phieu-nhap.xac-nhan', $phieuNhap->id) }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-success">Xác nhận nhập kho</button>
                </form>
            @endif

            @if ($phieuNhap->trang_thai !== 'huy')
                <form method="POST" action="{{ route('quan-ly.phieu-nhap.huy', $phieuNhap->id) }}" class="m-0"
                    onsubmit="return confirm('Xác nhận hủy phiếu nhập này?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Hủy phiếu</button>
                </form>
            @endif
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

    <div class="card mb-4">
        <div class="card-header">Thông tin chung</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>Nhà phân phối:</strong>
                {{ $phieuNhap->ma_nha_cung_cap ? $phieuNhap->ma_nha_cung_cap . ' - ' : '' }}{{ $phieuNhap->ten_nha_cung_cap ?? '—' }}
            </div>
            <div class="col-md-4">
                <strong>Số điện thoại NPP:</strong> {{ $phieuNhap->sdt_ncc ?? '—' }}
            </div>
            <div class="col-md-4">
                <strong>Ngày nhập:</strong>
                {{ $phieuNhap->ngay_nhap ? \Illuminate\Support\Carbon::parse($phieuNhap->ngay_nhap)->format('d/m/Y H:i') : 'Chưa nhập' }}
            </div>
            <div class="col-md-4">
                <strong>Người tạo:</strong> {{ $phieuNhap->ten_nguoi_tao ?? '—' }}
            </div>
            <div class="col-md-4">
                <strong>Tổng vỏ trả kèm:</strong>
                <span class="fw-semibold">{{ number_format($tongVoTra) }} vỏ</span>
            </div>
            <div class="col-md-4">
                <strong>Tổng tiền:</strong>
                <span class="fw-bold text-primary">{{ number_format((float) $phieuNhap->tong_tien, 0, ',', '.') }} đ</span>
            </div>
            <div class="col-12">
                <strong>Địa chỉ NPP:</strong> {{ $phieuNhap->dia_chi_ncc ?? '—' }}
            </div>
            <div class="col-12">
                <strong>Ghi chú:</strong> {{ $phieuNhap->ghi_chu ?? '—' }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Danh sách sản phẩm nhập</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sản phẩm</th>
                            <th>Thương hiệu</th>
                            <th>ĐVT</th>
                            <th>Số lượng nhập</th>
                            <th>Trả vỏ bình</th>
                            <th>Đơn giá nhập</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($chiTiets as $idx => $ct)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $ct->ten_san_pham }}</div>
                                    <div class="text-muted small">{{ $ct->ma_san_pham }}</div>
                                </td>
                                <td>{{ $ct->thuong_hieu ?? '—' }}</td>
                                <td>{{ $ct->don_vi_tinh }}</td>
                                <td class="fw-semibold">{{ number_format((int) $ct->so_luong) }}</td>
                                <td>
                                    @if ($ct->co_vo_binh)
                                        <span class="badge bg-info-subtle text-info-emphasis px-2 py-1">
                                            {{ number_format((int) ($ct->so_vo_tra ?? 0)) }} vỏ
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ number_format((float) $ct->don_gia_nhap, 0, ',', '.') }} đ</td>
                                <td class="fw-semibold">{{ number_format((float) $ct->thanh_tien, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection