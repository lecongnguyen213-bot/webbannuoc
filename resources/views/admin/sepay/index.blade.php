@extends('layouts.admin')
@section('title', 'Đối soát SePay')
@push('styles')
    <style>
        .sp-page {
            width: 100%;
            min-width: 0
        }

        .sp-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden
        }

        .sp-title {
            font-size: 27px;
            font-weight: 750;
            color: #1e293b
        }

        .sp-table th {
            background: #f8fafc;
            color: #475569;
            white-space: nowrap
        }

        .sp-table td,
        .sp-table th {
            padding: 14px;
            vertical-align: middle
        }

        .sp-note {
            max-width: 360px;
            overflow-wrap: anywhere
        }
    </style>
@endpush
@section('content')
    <div class="sp-page">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h1 class="sp-title mb-1">Đối soát giao dịch SePay</h1>
                <p class="text-secondary mb-0">Theo dõi tiền ngân hàng đã nhận và các giao dịch cần kiểm tra.</p>
            </div>
            <span class="badge text-bg-primary px-3 py-2"><i class="bi bi-bank me-1"></i> SePay</span>
        </div>
        <div class="row g-3 mb-4">
            @foreach(['can_kiem_tra' => ['Cần kiểm tra', 'warning'], 'cho_doi_soat' => ['Chờ đối soát', 'info'], 'da_ghi_nhan' => ['Đã ghi nhận', 'success']] as $ma => $cauHinh)
                <div class="col-12 col-md-4">
                    <div class="sp-card p-3 h-100">
                        <div class="text-secondary mb-2">{{ $cauHinh[0] }}</div>
                        <div class="fs-3 fw-bold text-{{ $cauHinh[1] }}">{{ number_format($thongKe->get($ma)->so_luong ?? 0) }}
                        </div>
                        <div class="small text-secondary">{{ number_format($thongKe->get($ma)->tong_tien ?? 0, 0, ',', '.') }}đ
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="sp-card mb-4 p-3">
            <form method="GET" action="{{ route('quan-ly.sepay.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-lg-4"><label class="form-label fw-semibold">Trạng thái</label><select
                        name="trang_thai"
                        class="form-select">@foreach(['tat_ca' => 'Tất cả','can_kiem_tra' => 'Cần kiểm tra', 'cho_doi_soat' => 'Chờ đối soát', 'da_ghi_nhan' => 'Đã ghi nhận'] as $ma => $ten)
                        <option value="{{ $ma }}" @selected($trangThai === $ma)>{{ $ten }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-lg-6"><label class="form-label fw-semibold">Tìm kiếm</label><input name="tim_kiem"
                        value="{{ $timKiem }}" class="form-control" placeholder="Mã SePay, mã đơn, nội dung, tham chiếu">
                </div>
                <div class="col-12 col-lg-2"><button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>
                        Lọc</button></div>
            </form>
        </div>
        <div class="sp-card">
            <div class="p-3 border-bottom fw-bold">Danh sách giao dịch ({{ $giaoDichs->total() }})</div>
            <div class="table-responsive">
                <table class="table table-hover sp-table mb-0">
                    <thead>
                        <tr>
                            <th>SePay ID</th>
                            <th>Ngày nhận</th>
                            <th>Số tiền</th>
                            <th>Đơn hàng</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($giaoDichs as $gd)
                            <tr>
                                <td class="fw-semibold">#{{ $gd->sepay_id }}</td>
                                <td class="text-nowrap">
                                    {{ $gd->created_at ? \Carbon\Carbon::parse($gd->created_at)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="fw-bold text-nowrap">{{ number_format($gd->so_tien, 0, ',', '.') }}đ</td>
                                <td>{{ $gd->ma_don_hang ?? 'Chưa liên kết' }}</td>
                                <td class="sp-note">{{ \Illuminate\Support\Str::limit($gd->noi_dung, 70) }}</td>
                                <td><span
                                        class="badge {{ $gd->trang_thai === 'da_ghi_nhan' ? 'text-bg-success' : ($gd->trang_thai === 'can_kiem_tra' ? 'text-bg-warning' : 'text-bg-info') }}">{{ ['da_ghi_nhan' => 'Đã ghi nhận', 'can_kiem_tra' => 'Cần kiểm tra', 'cho_doi_soat' => 'Chờ đối soát'][$gd->trang_thai] ?? $gd->trang_thai }}</span>
                                </td>
                                <td><a class="btn btn-sm btn-outline-primary text-nowrap"
                                        href="{{ route('quan-ly.sepay.show', $gd->id) }}">Chi tiết</a></td>
                            </tr>
                        @empty<tr>
                            <td colspan="7" class="text-center text-secondary py-5">Không có giao dịch phù hợp.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 pb-3">{{ $giaoDichs->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection