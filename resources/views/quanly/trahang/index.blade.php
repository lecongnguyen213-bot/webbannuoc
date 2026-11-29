
@extends('layouts.admin')

@section('title', 'Quản lý trả hàng - Lê Gia Phát Water')

@push('styles')
<style>
    .th-page { width:100%; min-width:0; color:#263449; }
    .th-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:24px; }
    .th-header h1 { font-size:28px; font-weight:750; color:#202b3d; margin:0 0 6px; }
    .th-header p { color:#78859a; margin:0; }
    .th-card { background:#fff; border:1px solid #e1e7ef; border-radius:11px; overflow:hidden; margin-bottom:20px; }
    .th-stat { padding:20px; min-height:110px; display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .th-stat-label { color:#738198; font-size:14px; margin-bottom:9px; }
    .th-stat-value { font-size:28px; font-weight:750; line-height:1.2; }
    .th-stat-icon { width:46px; height:46px; display:grid; place-items:center; border-radius:11px; background:#edf3ff; color:#3269dc; font-size:23px; }
    .th-filter { padding:20px; }
    .th-filter label { display:block; font-weight:650; margin-bottom:8px; }
    .th-filter .form-select { min-height:45px; }
    .th-card-header { padding:19px 20px; border-bottom:1px solid #e8edf4; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
    .th-card-header h2 { margin:0; font-size:19px; font-weight:700; }
    .th-table-wrap { padding:12px 16px; overflow-x:auto; }
    .th-table { width:100%; min-width:850px; border-collapse:collapse; }
    .th-table th { padding:15px 13px; background:#f7f9fc; color:#46556d; font-weight:650; white-space:nowrap; border-bottom:1px solid #e3e9f1; }
    .th-table td { padding:17px 13px; border-bottom:1px solid #edf1f6; vertical-align:middle; }
    .th-table tbody tr:hover { background:#fafcff; }
    .th-table tbody tr:last-child td { border-bottom:0; }
    .th-code { color:#2563eb; font-weight:700; }
    .th-money { color:#1e293b; font-weight:700; white-space:nowrap; }
    .th-badge { display:inline-flex; align-items:center; gap:6px; padding:7px 12px; border-radius:25px; font-size:13px; font-weight:650; white-space:nowrap; }
    .th-pending { background:#fff3ce; color:#9a5a00; }
    .th-approved { background:#dbeafe; color:#1d4ed8; }
    .th-rejected { background:#fee2e2; color:#b91c1c; }
    .th-processing { background:#e0e7ff; color:#4338ca; }
    .th-complete { background:#dcfce7; color:#166534; }
    .th-empty { padding:50px 20px!important; text-align:center; color:#8491a5; }
    .th-pagination { padding:18px 20px; border-top:1px solid #edf1f6; }
    @media(max-width:767px) {
        .th-header h1 { font-size:24px; }
        .th-filter { padding:16px; }
    }
</style>
@endpush

@section('content')
@php
    $trangThai = [
        'cho_duyet' => 'Chờ duyệt',
        'da_duyet' => 'Đã duyệt',
        'tu_choi' => 'Từ chối',
        'cho_nhan_hang' => 'Chờ nhận hàng',
        'cho_hoan_tien' => 'Chờ hoàn tiền',
        'da_hoan_tien' => 'Đã hoàn tiền',
    ];

    $mauTrangThai = [
        'cho_duyet' => 'th-pending',
        'da_duyet' => 'th-approved',
        'tu_choi' => 'th-rejected',
        'cho_nhan_hang' => 'th-processing',
        'cho_hoan_tien' => 'th-pending',
        'da_hoan_tien' => 'th-complete',
    ];

    $dsTrangHienTai = $yeuCaus->getCollection();
@endphp

<div class="th-page">

    <div class="th-header">
        <div>
            <h1>Quản lý yêu cầu trả hàng</h1>
            <p>Theo dõi, xét duyệt và xử lý yêu cầu trả hàng của khách hàng.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            <i class="bi bi-arrow-return-left me-1"></i>
            Quản lý trả hàng
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="th-card th-stat mb-0">
                <div>
                    <div class="th-stat-label">Tổng yêu cầu theo bộ lọc</div>
                    <div class="th-stat-value text-primary">
                        {{ number_format($yeuCaus->total()) }}
                    </div>
                </div>
                <div class="th-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="th-card th-stat mb-0">
                <div>
                    <div class="th-stat-label">Chờ duyệt (trang này)</div>
                    <div class="th-stat-value text-warning">
                        {{ $dsTrangHienTai->where('trang_thai', 'cho_duyet')->count() }}
                    </div>
                </div>
                <div class="th-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="th-card th-stat mb-0">
                <div>
                    <div class="th-stat-label">Đã duyệt (trang này)</div>
                    <div class="th-stat-value text-success">
                        {{ $dsTrangHienTai->where('trang_thai', 'da_duyet')->count() }}
                    </div>
                </div>
                <div class="th-stat-icon">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="th-card th-stat mb-0">
                <div>
                    <div class="th-stat-label">Đã hoàn tiền (trang này)</div>
                    <div class="th-stat-value text-success">
                        {{ $dsTrangHienTai->where('trang_thai', 'da_hoan_tien')->count() }}
                    </div>
                </div>
                <div class="th-stat-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="th-card th-filter">
        <form method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-12 col-lg-8">
                    <label for="th-trang-thai">Trạng thái yêu cầu</label>
                    <select id="th-trang-thai"
                            name="trang_thai"
                            class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        @foreach($trangThai as $ma => $ten)
                            <option value="{{ $ma }}"
                                @selected(request('trang_thai') === $ma)>
                                {{ $ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="d-flex gap-2">
                        <button type="submit"
                                class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i>
                            Lọc
                        </button>
                        <a href="{{ url()->current() }}"
                           class="btn btn-secondary flex-fill">
                            Xóa lọc
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <div class="th-card">
        <div class="th-card-header">
            <h2>
                <i class="bi bi-list-check text-primary me-2"></i>
                Danh sách yêu cầu trả hàng
            </h2>
            <span class="text-secondary">
                {{ number_format($yeuCaus->total()) }} kết quả
            </span>
        </div>

        <div class="th-table-wrap">
            <table class="th-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã yêu cầu</th>
                        <th>Đơn hàng</th>
                        <th>Khách hàng</th>
                        <th>Số tiền đề nghị</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($yeuCaus as $yc)
                        <tr>
                            <td>
                                {{ $yeuCaus->firstItem() + $loop->index }}
                            </td>
                            <td>
                                <span class="th-code">#{{ $yc->id }}</span>
                            </td>
                            <td class="fw-semibold">
                                {{ $yc->ma_don_hang }}
                            </td>
                            <td>{{ $yc->ten_khach_hang }}</td>
                            <td>
                                <span class="th-money">
                                    {{ number_format($yc->so_tien_de_nghi, 0, ',', '.') }}đ
                                </span>
                            </td>
                            <td>
                                <span class="th-badge {{ $mauTrangThai[$yc->trang_thai] ?? 'th-processing' }}">
                                    <i class="bi bi-circle-fill"
                                       style="font-size:7px"></i>
                                    {{ $trangThai[$yc->trang_thai] ?? $yc->trang_thai }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('quan-ly.tra-hang.show', $yc->id) }}"
                                   class="btn btn-outline-primary btn-sm px-3 py-2 text-nowrap">
                                    <i class="bi bi-eye me-1"></i>
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="th-empty">
                                <i class="bi bi-inbox d-block fs-1 mb-2"></i>
                                <strong>Chưa có yêu cầu trả hàng nào</strong>
                                <div class="mt-1">
                                    Thử thay đổi bộ lọc để xem dữ liệu khác.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($yeuCaus->hasPages())
            <div class="th-pagination">
                {{ $yeuCaus->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>
@endsection
