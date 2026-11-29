@extends('layouts.admin')

@section('title', 'Tổng quan hệ thống')

@section('content')

    <style>
        .tc-page {
            --tc-primary: #2563eb;
            --tc-border: #e2e8f0;
            --tc-muted: #64748b;
            color: #172033;
        }

        .tc-header {
            background: linear-gradient(120deg, #102a56, #2563eb);
            border-radius: 20px;
            padding: 28px;
            color: white;
        }

        .tc-header h2 {
            font-weight: 750;
            font-size: 28px;
        }

        .tc-card {
            background: white;
            border: 1px solid var(--tc-border);
            border-radius: 17px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(15, 23, 42, .035);
        }

        .tc-kpi-label {
            color: var(--tc-muted);
            font-size: 15px;
            font-weight: 600;
        }

        .tc-kpi-value {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin-top: 8px;
        }

        .tc-kpi-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            font-size: 23px;
        }

        .tc-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .tc-green {
            background: #ecfdf5;
            color: #059669;
        }

        .tc-purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .tc-orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .tc-section-title {
            font-size: 19px;
            font-weight: 750;
            margin-bottom: 18px;
        }

        .tc-chart {
            position: relative;
            height: 320px;
        }

        .tc-chart-small {
            position: relative;
            height: 255px;
        }

        .tc-table th {
            font-size: 14px;
            color: #64748b;
            font-weight: 700;
            background: #f8fafc;
            padding: 13px;
        }

        .tc-table td {
            font-size: 15px;
            padding: 13px;
            vertical-align: middle;
        }

        .tc-filter {
            background: white;
            border: 1px solid var(--tc-border);
            border-radius: 15px;
            padding: 15px;
        }

        .tc-empty {
            color: #94a3b8;
            text-align: center;
            padding: 32px 12px;
        }

        @media (max-width: 767px) {
            .tc-header {
                padding: 20px;
            }

            .tc-header h2 {
                font-size: 23px;
            }

            .tc-kpi-value {
                font-size: 27px;
            }

            .tc-chart {
                height: 250px;
            }
        }
    </style>

    <div class="tc-page">

        @if (!auth()->user()->coVaiTro('admin'))

            <div class="tc-header">
                <h2 class="mb-2">Tổng quan hệ thống</h2>
                <div>Xin chào, {{ auth()->user()->name }}!</div>
            </div>

            <div class="tc-card mt-4">
                @if (auth()->user()->coVaiTro('nhan_vien'))
                    Bạn đang sử dụng quyền nhân viên.
                @elseif (auth()->user()->coVaiTro('giao_hang'))
                    Bạn đang sử dụng quyền nhân viên giao hàng.
                @endif
            </div>

        @else

 

            {{-- Bo loc --}}
            <form method="GET" action="{{ route('quan-ly.truy-cap.index') }}" class="tc-filter mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label fw-semibold">Khoảng thời gian</label>
                        <select name="ky" id="tcKy" class="form-select">
                            <option value="hom_nay" @selected($ky === 'hom_nay')>Hôm nay</option>
                            <option value="7_ngay" @selected($ky === '7_ngay')>7 ngày gần nhất</option>
                            <option value="30_ngay" @selected($ky === '30_ngay')>30 ngày gần nhất</option>
                            <option value="tuy_chon" @selected($ky === 'tuy_chon')>Tùy chọn</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-3">
                        <label class="form-label fw-semibold">Từ ngày</label>
                        <input type="date" name="tu_ngay" id="tcTuNgay" class="form-control"
                            value="{{ $tuNgay->format('Y-m-d') }}">
                    </div>

                    <div class="col-lg-3 col-md-3">
                        <label class="form-label fw-semibold">Đến ngày</label>
                        <input type="date" name="den_ngay" id="tcDenNgay" class="form-control"
                            value="{{ $denNgay->format('Y-m-d') }}">
                    </div>

                    <div class="col-lg-3 col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-funnel me-1"></i> Áp dụng
                        </button>
                    </div>
                </div>
            </form>

            {{-- KPI --}}
            <div class="row g-3 mb-4">

                <div class="col-xl-3 col-md-6">
                    <div class="tc-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="tc-kpi-label">Lượt xem trang</span>
                            <span class="tc-kpi-icon tc-blue">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                        <div class="tc-kpi-value">
                            {{ number_format($tongLuotXem, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">Trong khoảng đã chọn</div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="tc-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="tc-kpi-label">Phiên truy cập</span>
                            <span class="tc-kpi-icon tc-purple">
                                <i class="bi bi-window-stack"></i>
                            </span>
                        </div>
                        <div class="tc-kpi-value">
                            {{ number_format($tongPhien, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">Số phiên duy nhất trong kỳ</div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="tc-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="tc-kpi-label">Khách duy nhất</span>
                            <span class="tc-kpi-icon tc-green">
                                <i class="bi bi-people"></i>
                            </span>
                        </div>
                        <div class="tc-kpi-value">
                            {{ number_format($khachDuyNhat, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">Ước tính theo trình duyệt</div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="tc-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="tc-kpi-label">Đang hoạt động</span>
                            <span class="tc-kpi-icon tc-orange">
                                <i class="bi bi-activity"></i>
                            </span>
                        </div>
                        <div class="tc-kpi-value">
                            {{ number_format($dangHoatDong, 0, ',', '.') }}
                        </div>
                        <div class="text-muted small">Có lượt xem trong 5 phút gần nhất</div>
                    </div>
                </div>

            </div>

            {{-- Bieu do chinh --}}
            <div class="row g-3 mb-4">

                <div class="col-xl-8">
                    <div class="tc-card">
                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <div>
                                <div class="tc-section-title mb-1">
                                    Xu hướng truy cập
                                </div>
                                <div class="text-muted small mb-3">
                                    Lượt xem và phiên truy cập theo ngày
                                </div>
                            </div>
                            <span class="badge text-bg-light align-self-start">
                                <i class="bi bi-graph-up me-1"></i>
                                Thống kê website
                            </span>
                        </div>

                        <div class="tc-chart">
                            <canvas id="tcBieuDoTruyCap"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="tc-card">
                        <div class="tc-section-title">Thiết bị truy cập</div>
                        <div class="tc-chart-small">
                            <canvas id="tcBieuDoThietBi"></canvas>
                        </div>
                        <div class="text-muted small text-center mt-2">
                            Phân bố theo lượt xem trang
                        </div>
                    </div>
                </div>

            </div>

            {{-- Thong ke hom nay --}}
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="tc-card">
                        <div class="tc-kpi-label">Lượt xem hôm nay</div>
                        <div class="tc-kpi-value">
                            {{ number_format($luotHomNay, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="tc-card">
                        <div class="tc-kpi-label">Lượt xem hôm qua</div>
                        <div class="tc-kpi-value">
                            {{ number_format($luotHomQua, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="tc-card">
                        <div class="tc-kpi-label">So với hôm qua</div>
                        <div class="tc-kpi-value">
                            @if ($tangTruong === null)
                                <span class="text-muted">—</span>
                            @elseif ($tangTruong >= 0)
                                <span class="text-success">
                                    +{{ number_format($tangTruong, 1) }}%
                                </span>
                            @else
                                <span class="text-danger">
                                    {{ number_format($tangTruong, 1) }}%
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small">
                            @if ($tangTruong === null)
                                Chưa có mốc so sánh hôm qua
                            @else
                                Mức thay đổi lượt xem
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- Bang thong ke --}}
            <div class="row g-3 mb-4">

                <div class="col-xl-7">
                    <div class="tc-card">
                        <div class="tc-section-title">
                            <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>
                            Trang được xem nhiều nhất
                        </div>

                        <div class="table-responsive">
                            <table class="table tc-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Trang</th>
                                        <th>Loại trang</th>
                                        <th class="text-end">Lượt xem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($trangPhoBien as $trang)
                                        <tr>
                                            <td>
                                                <span class="text-break">
                                                    /{{ $trang->duong_dan }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge text-bg-light">
                                                    {{ str_replace('_', ' ', $trang->loai_trang) }}
                                                </span>
                                            </td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($trang->luot_xem, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="tc-empty">
                                                Chưa có dữ liệu truy cập.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="tc-card">
                        <div class="tc-section-title">
                            <i class="bi bi-box-seam me-2 text-primary"></i>
                            Sản phẩm được quan tâm
                        </div>

                        <div class="table-responsive">
                            <table class="table tc-table">

                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tên sản phẩm</th>
                                        <th class="text-end">Lượt xem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sanPhamPhoBien as $sanPham)
                                        <tr>
                                            <td>
                                                <span class="text-muted">
                                                    #{{ $sanPham->san_pham_id }}
                                                </span>
                                            </td>

                                            <td class="fw-semibold">
                                                {{ $sanPham->ten_san_pham ?? 'Sản phẩm đã xóa' }}
                                            </td>

                                            <td class="text-end fw-bold">
                                                {{ number_format($sanPham->luot_xem, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="tc-empty">
                                                Chưa có lượt xem sản phẩm.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        <div class="small text-muted mt-2">
                            Đây là mức độ quan tâm, không phải số lượng bán.
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-muted small pb-3">
                <i class="bi bi-info-circle me-1"></i>
                Dữ liệu thống kê được ghi nhận từ khi kích hoạt module.
                Khách duy nhất và khách đang hoạt động là số liệu ước tính.
            </div>

        @endif

    </div>

    @if (auth()->user()->coVaiTro('admin'))

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // 1. Bat tat bo loc ngay tuy chon.
                const ky = document.getElementById('tcKy');
                const tuNgay = document.getElementById('tcTuNgay');
                const denNgay = document.getElementById('tcDenNgay');

                function capNhatBoLoc() {
                    const tuyChon = ky.value === 'tuy_chon';
                    tuNgay.disabled = !tuyChon;
                    denNgay.disabled = !tuyChon;
                }

                ky.addEventListener('change', capNhatBoLoc);
                capNhatBoLoc();

                // 2. Chi khoi tao bieu do khi Chart.js san sang.
                if (typeof Chart === 'undefined') {
                    return;
                }

                const nhan = @json($nhanBieuDo);
                const luotXem = @json($luotXemBieuDo);
                const soPhien = @json($phienBieuDo);

                new Chart(document.getElementById('tcBieuDoTruyCap'), {
                    type: 'line',
                    data: {
                        labels: nhan,
                        datasets: [
                            {
                                label: 'Lượt xem trang',
                                data: luotXem,
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37,99,235,.10)',
                                fill: true,
                                tension: .35,
                                pointRadius: 3,
                                borderWidth: 3
                            },
                            {
                                label: 'Phiên truy cập',
                                data: soPhien,
                                borderColor: '#10b981',
                                backgroundColor: '#10b981',
                                tension: .35,
                                pointRadius: 3,
                                borderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });

                // 3. Bieu do thiet bi.
                const thietBi = @json($thietBi);

                const tenThietBi = {
                    dien_thoai: 'Điện thoại',
                    may_tinh: 'Máy tính',
                    may_tinh_bang: 'Máy tính bảng',
                    khac: 'Khác'
                };

                const khoaThietBi = Object.keys(thietBi);
                const giaTriThietBi = Object.values(thietBi).map(Number);

                new Chart(document.getElementById('tcBieuDoThietBi'), {
                    type: 'doughnut',
                    data: {
                        labels: khoaThietBi.map(
                            key => tenThietBi[key] || key
                        ),
                        datasets: [{
                            data: giaTriThietBi,
                            backgroundColor: [
                                '#2563eb',
                                '#10b981',
                                '#f59e0b',
                                '#94a3b8'
                            ],
                            borderWidth: 3,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            });
        </script>

    @endif

@endsection