@extends('layouts.admin')

@section('title', 'Công nợ vỏ bình nhà phân phối')

@section('content')
@php
    $tongDangNoNpp = $tongNoTheoNpp->sum(fn ($r) => max(0, (int) $r->so_vo_no));
    $tongNppNoLai = $tongNoTheoNpp->sum(fn ($r) => max(0, -(int) $r->so_vo_no));
    $tongVoDaNhap = $tongNoTheoNpp->sum(fn ($r) => (int) $r->tong_vo_nhap);
    $tongVoDaTra = $tongNoTheoNpp->sum(fn ($r) => (int) $r->tong_vo_tra);
@endphp

<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Công nợ vỏ bình nhà phân phối</h1>
            <p class="text-muted mb-0">
                Theo dõi số vỏ đang nợ và cấn trừ tự động qua từng phiếu nhập đã xác nhận.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('quan-ly.phieu-nhap.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Danh sách phiếu nhập
            </a>
            <a href="{{ route('quan-ly.phieu-nhap.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tạo phiếu nhập
            </a>
        </div>
    </div>

    {{-- 4 THẺ THỐNG KÊ --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small mb-1">Tổng vỏ bình đã nhập</div>
                    <div class="fs-3 fw-bold text-primary">{{ number_format($tongVoDaNhap) }} vỏ</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small mb-1">Tổng vỏ đã trả NPP</div>
                    <div class="fs-3 fw-bold text-success">{{ number_format($tongVoDaTra) }} vỏ</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small mb-1">Cửa hàng đang nợ NPP</div>
                    <div class="fs-3 fw-bold text-danger">{{ number_format($tongDangNoNpp) }} vỏ</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small mb-1">Trả dư (NPP nợ lại)</div>
                    <div class="fs-3 fw-bold text-info">{{ number_format($tongNppNoLai) }} vỏ</div>
                </div>
            </div>
        </div>
    </div>

    {{-- BỘ LỌC --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('quan-ly.phieu-nhap.cong-no-vo') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Nhà phân phối</label>
                    <select name="nha_cung_cap_id" class="form-select">
                        <option value="">Tất cả nhà phân phối</option>
                        @foreach ($nhaCungCaps as $ncc)
                            <option value="{{ $ncc->id }}" @selected((string) $nhaCungCapId === (string) $ncc->id)>
                                {{ $ncc->ma_nha_cung_cap }} - {{ $ncc->ten_nha_cung_cap }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Thương hiệu vỏ bình</label>
                    <select name="thuong_hieu" class="form-select">
                        <option value="">Tất cả thương hiệu</option>
                        @foreach ($danhSachThuongHieu as $th)
                            <option value="{{ $th }}" @selected(mb_strtolower((string) $thuongHieu, 'UTF-8') === $th)>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                    <a href="{{ route('quan-ly.phieu-nhap.cong-no-vo') }}" class="btn btn-secondary">Xóa</a>
                </div>
            </form>
        </div>
    </div>

    {{-- BẢNG 1: TỔNG HỢP CÔNG NỢ VỎ HIỆN TẠI THEO NHÀ PHÂN PHỐI --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Tổng hợp nợ vỏ hiện tại theo nhà phân phối &amp; thương hiệu</span>
            <span class="text-muted small">{{ $tongNoTheoNpp->count() }} mục</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nhà phân phối</th>
                            <th>Thương hiệu</th>
                            <th>Tổng bình nhập</th>
                            <th>Tổng vỏ đã trả</th>
                            <th>Số vỏ còn nợ</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tongNoTheoNpp as $idx => $row)
                            @php
                                $soNo = (int) $row->so_vo_no;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $row->ten_nha_cung_cap ?? 'Chưa gắn NPP' }}</div>
                                    @if ($row->ma_nha_cung_cap || $row->so_dien_thoai)
                                        <div class="text-muted small">
                                            {{ $row->ma_nha_cung_cap }} {{ $row->so_dien_thoai ? '· ' . $row->so_dien_thoai : '' }}
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold text-uppercase">{{ $row->thuong_hieu }}</td>
                                <td>{{ number_format((int) $row->tong_vo_nhap) }}</td>
                                <td>{{ number_format((int) $row->tong_vo_tra) }}</td>
                                <td class="fw-bold {{ $soNo > 0 ? 'text-danger' : ($soNo < 0 ? 'text-info' : 'text-success') }}">
                                    {{ number_format(abs($soNo)) }} vỏ
                                </td>
                                <td>
                                    @if ($soNo > 0)
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">
                                            Còn nợ NPP {{ number_format($soNo) }} vỏ
                                        </span>
                                    @elseif ($soNo < 0)
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">
                                            Trả dư {{ number_format(abs($soNo)) }} vỏ
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                            Đã hết nợ vỏ
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Chưa có phát sinh nhập nước bình nào đã xác nhận.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- BẢNG 2: LỊCH SỬ CẤN TRỪ THEO TỪNG PHIẾU NHẬP --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Chi tiết cấn trừ nợ vỏ theo từng hóa đơn / phiếu nhập</span>
            <span class="text-muted small">Tính lũy kế theo thứ tự nhập kho</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Ngày nhập</th>
                            <th>Mã phiếu nhập</th>
                            <th>Nhà phân phối</th>
                            <th>Thương hiệu</th>
                            <th>Bình nhập</th>
                            <th>Vỏ trả</th>
                            <th>Nợ trước</th>
                            <th>Phát sinh / Cấn trừ</th>
                            <th>Nợ sau phiếu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lichSuCanTru as $item)
                            @php
                                $bd = (int) $item->bien_dong_no;
                                $noSau = (int) $item->no_sau;
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    {{ $item->ngay_nhap ? \Illuminate\Support\Carbon::parse($item->ngay_nhap)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td>
                                    <a href="{{ route('quan-ly.phieu-nhap.show', $item->phieu_nhap_id) }}" class="fw-semibold">
                                        {{ $item->ma_phieu_nhap }}
                                    </a>
                                    <div class="text-muted small">{{ $item->ten_san_pham }}</div>
                                </td>
                                <td>{{ $item->ten_nha_cung_cap ?? '—' }}</td>
                                <td class="fw-semibold text-uppercase">{{ $item->thuong_hieu }}</td>
                                <td>{{ number_format((int) $item->so_vo_nhap) }}</td>
                                <td>{{ number_format((int) $item->so_vo_tra) }}</td>
                                <td>{{ number_format((int) $item->no_truoc) }}</td>
                                <td class="fw-bold {{ $bd > 0 ? 'text-danger' : ($bd < 0 ? 'text-success' : 'text-muted') }}">
                                    @if ($bd > 0)
                                        +{{ number_format($bd) }} (nợ thêm)
                                    @elseif ($bd < 0)
                                        {{ number_format($bd) }} (cấn trừ giảm)
                                    @else
                                        0 (đủ vỏ)
                                    @endif
                                </td>
                                <td class="fw-bold {{ $noSau > 0 ? 'text-danger' : ($noSau < 0 ? 'text-info' : 'text-success') }}">
                                    {{ $noSau >= 0 ? number_format($noSau) . ' vỏ' : 'Dư ' . number_format(abs($noSau)) . ' vỏ' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    Chưa có lịch sử cấn trừ nợ vỏ.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection