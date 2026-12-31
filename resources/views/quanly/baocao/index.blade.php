@extends('layouts.admin')

@section('title', 'Báo cáo & Thống kê')

@section('content')
    @php
        $doanhThu = (float) $tien->da_thu - (float) $tien->da_hoan;
        $tienChuyenKhoan = (float) $tien->chuyen_khoan;
        $tienMat = (float) $tien->tien_mat;

        $tongCongNo = (float) $congNo->sum('con_no');
        $donDaGiao = (int) ($trangThai['da_giao'] ?? 0);
        $donCho = (int) ($trangThai['cho_xac_nhan'] ?? 0);
        $donChuaThanhToan = (int) ($thanhToanDon['chua_thanh_toan'] ?? 0);
        $donDaThanhToan = (int) ($thanhToanDon['da_thanh_toan'] ?? 0);

        $tienFormat = fn($so) => number_format((float) $so, 0, ',', '.') . ' ₫';
        $soFormat = fn($so) => number_format((float) $so, 0, ',', '.');

        $theChinh = [
            ['Doanh thu thực thu', $doanhThu, 'bi-currency-dollar', 'blue', 'Doanh thu sau hoàn tiền', true],
            ['Đơn hàng trong kỳ', $tongDon, 'bi-bag-check', 'purple', 'Tổng số đơn được tạo', false],
            ['Tổng tiền chuyển khoản', $tienChuyenKhoan, 'bi-bank', 'green', 'Tiền chuyển khoản ròng', true],
            ['Tổng tiền mặt / COD', $tienMat, 'bi-cash-stack', 'orange', 'Tiền mặt đã thu ròng', true],
        ];

        $nhomDon = [
            ['Chờ xác nhận', $donCho, 'warning'],
            ['Đã xác nhận', $trangThai['da_xac_nhan'] ?? 0, 'info'],
            ['Đang chuẩn bị', $trangThai['dang_chuan_bi'] ?? 0, 'primary'],
            ['Đang giao', $trangThai['dang_giao'] ?? 0, 'info'],
            ['Đã giao', $donDaGiao, 'success'],
            ['Đã hủy', $trangThai['da_huy'] ?? 0, 'danger'],
        ];

        $nhomHeThong = [
            ['Tổng tài khoản', $tongTaiKhoan, 'bi-people'],
            ['Tổng khách hàng', $tongKhach, 'bi-person-heart'],
            ['Khách mới trong kỳ', $khachMoi, 'bi-person-plus'],
            ['Tổng nhân viên', $tongNhanVien, 'bi-person-badge'],
            ['Nhân viên giao hàng', $vaiTro['giao_hang'] ?? 0, 'bi-truck'],
            ['Quản trị viên', $vaiTro['admin'] ?? 0, 'bi-shield-check'],
        ];

        $nhomKho = [
            ['Tổng sản phẩm', $soSanPham, 'bi-box'],
            ['Tổng tồn kho', $kho->tong_ton ?? 0, 'bi-boxes'],
            ['Hàng đang giữ', $kho->dang_giu ?? 0, 'bi-lock'],
            ['Tồn khả dụng', ($kho->tong_ton ?? 0) - ($kho->dang_giu ?? 0), 'bi-check2-square'],
            ['Sản phẩm sắp hết', $kho->sap_het ?? 0, 'bi-exclamation-triangle'],
            ['Sản phẩm hết hàng', $kho->het_hang ?? 0, 'bi-x-circle'],
        ];

    @endphp

    <style>
        .bc-page {
            --bc-blue: #2563eb;
            --bc-ink: #18243a;
            --bc-muted: #7b879b;
            --bc-border: #e9edf5;
            color: var(--bc-ink);
        }

        .bc-page .bc-header {
            padding: 25px 28px;
            border-radius: 20px;
            background: linear-gradient(115deg, #153b83, #2563eb 70%, #4888f6);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .bc-page .bc-header::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 45px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            right: -80px;
            top: -110px;
            pointer-events: none;
        }

        .bc-page .bc-header h2 {
            font-size: 1.65rem;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .bc-page .bc-header p {
            color: #dce8ff;
            margin: 0;
            font-size: .93rem;
        }

        .bc-page .bc-panel {
            background: #fff;
            border: 1px solid var(--bc-border);
            border-radius: 17px;
            box-shadow: 0 4px 18px rgba(25, 45, 80, .035);
        }

        .bc-page .bc-panel-header {
            padding: 20px 22px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .bc-page .bc-panel-title {
            font-size: 1.02rem;
            font-weight: 750;
            margin: 0;
        }

        .bc-page .bc-panel-subtitle {
            color: var(--bc-muted);
            font-size: .81rem;
            margin-top: 4px;
        }

        .bc-page .bc-stat {
            background: #fff;
            border: 1px solid var(--bc-border);
            border-radius: 17px;
            padding: 21px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(25, 45, 80, .035);
            transition: transform .2s, box-shadow .2s;
        }

        .bc-page .bc-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(25, 45, 80, .08);
        }

        .bc-page .bc-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .bc-page .bc-stat-icon {
            width: 47px;
            height: 47px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .bc-page .bc-stat-label {
            color: var(--bc-muted);
            font-size: .86rem;
            font-weight: 550;
        }

        .bc-page .bc-stat-value {
            font-size: clamp(1.25rem, 1.7vw, 1.8rem);
            font-weight: 800;
            margin-top: 17px;
            overflow-wrap: anywhere;
            letter-spacing: -.5px;
        }

        .bc-page .bc-stat-note {
            color: #94a0b2;
            font-size: .77rem;
            margin-top: 6px;
        }

        .bc-page .bc-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .bc-page .bc-green {
            background: #e7f8ef;
            color: #0b9960;
        }

        .bc-page .bc-orange {
            background: #fff2e4;
            color: #e58619;
        }

        .bc-page .bc-purple {
            background: #f0ebff;
            color: #7954d8;
        }

        .bc-page .bc-section-title {
            font-size: 1.1rem;
            font-weight: 800;
            margin: 30px 0 16px;
        }

        .bc-page .bc-chart {
            position: relative;
            height: 310px;
            padding: 10px 20px 22px;
        }

        .bc-page .bc-chart canvas {
            width: 100% !important;
            height: 100% !important;
        }

        .bc-page .bc-mini {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border: 1px solid #edf0f6;
            border-radius: 12px;
            height: 100%;
            background: #fff;
        }

        .bc-page .bc-mini-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #eef4ff;
            color: #2563eb;
            flex-shrink: 0;
            font-size: 1.15rem;
        }

        .bc-page .bc-mini-label {
            color: #78859a;
            font-size: .82rem;
        }

        .bc-page .bc-mini-value {
            font-weight: 800;
            font-size: 1.25rem;
            margin-top: 3px;
            overflow-wrap: anywhere;
        }

        .bc-page .bc-table thead th {
            background: #f7f9fd;
            color: #64748b;
            font-size: .82rem;
            padding: 14px;
            border: 0;
        }

        .bc-page .bc-table tbody td {
            padding: 15px 14px;
            vertical-align: middle;
            border-color: #eef1f6;
        }

        .bc-page .bc-rank {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #edf3ff;
            color: #2563eb;
            display: inline-grid;
            place-items: center;
            font-weight: 800;
        }

        .bc-page .bc-filter .form-control,
        .bc-page .bc-filter .form-select {
            border-color: #e5eaf2;
            border-radius: 10px;
            min-height: 43px;
        }

        .bc-page .bc-filter label {
            font-size: .83rem;
            font-weight: 650;
            color: #56657c;
        }

        @media(max-width: 575px) {
            .bc-page .bc-header {
                padding: 22px 18px;
            }

            .bc-page .bc-stat {
                padding: 16px;
            }

            .bc-page .bc-stat-value {
                font-size: 1.3rem;
            }

            .bc-page .bc-chart {
                height: 260px;
                padding: 8px 12px 18px;
            }

            .bc-page .bc-panel-header {
                padding: 18px 15px 10px;
            }
        }
    </style>

    <div class="container-fluid py-4 bc-page">


        {{-- Bộ lọc --}}
        <div class="bc-panel p-3 p-lg-4 mb-4">
            <form method="GET" action="{{ route('quan-ly.bao-cao.index') }}" class="row g-3 align-items-end bc-filter">

                <div class="col-12 col-md-3">
                    <label class="form-label">Thời gian thống kê</label>
                    <select name="ky" id="bcKy" class="form-select">
                        @foreach ([
                                'ngay' => 'Hôm nay',
                                'tuan' => 'Tuần này',
                                'thang' => 'Tháng này',
                                'nam' => 'Năm nay',
                                'tuy_chon' => 'Khoảng thời gian'
                            ] as $ma => $ten)
                            <option value="{{ $ma }}" @selected($ky === $ma)>
                                {{ $ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label">Từ ngày</label>
                    <input type="date" name="tu_ngay" id="bcTuNgay" class="form-control"
                        value="{{ request('tu_ngay', $tuNgay->toDateString()) }}">
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label">Đến ngày</label>
                    <input type="date" name="den_ngay" id="bcDenNgay" class="form-control"
                        value="{{ request('den_ngay', $denNgay->toDateString()) }}">
                </div>

                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-funnel me-1"></i>
                        Áp dụng bộ lọc
                    </button>
                </div>
            </form>
        </div>

        {{-- Thống kê chính --}}
        <div class="row g-3">
            @foreach ($theChinh as $the)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="bc-stat">
                        <div class="bc-stat-top">
                            <span class="bc-stat-label">{{ $the[0] }}</span>
                            <span class="bc-stat-icon bc-{{ $the[3] }}">
                                <i class="bi {{ $the[2] }}"></i>
                            </span>
                        </div>

                        <div class="bc-stat-value">
                            {{ $the[5] ? $tienFormat($the[1]) : $soFormat($the[1]) }}
                        </div>

                        <div class="bc-stat-note">{{ $the[4] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Biểu đồ doanh thu --}}
        <h5 class="bc-section-title">
            <i class="bi bi-graph-up-arrow text-primary me-2"></i>
            Phân tích doanh thu
        </h5>

        <div class="row g-3">
            <div class="col-xl-8">
                <div class="bc-panel h-100">
                    <div class="bc-panel-header">
                        <div>
                            <h5 class="bc-panel-title">Biến động doanh thu</h5>
                            <div class="bc-panel-subtitle">
                                Số tiền thực thu sau hoàn tiền theo thời gian
                            </div>
                        </div>
                        <span class="badge bc-blue">VNĐ</span>
                    </div>
                    <div class="bc-chart">
                        <canvas id="bcDoanhThu"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="bc-panel h-100">
                    <div class="bc-panel-header">
                        <div>
                            <h5 class="bc-panel-title">Phương thức thanh toán</h5>
                            <div class="bc-panel-subtitle">
                                Cơ cấu số tiền đã thu
                            </div>
                        </div>
                    </div>
                    <div class="bc-chart">
                        <canvas id="bcThanhToan"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chi tiết tài chính --}}
        <div class="row g-3 mt-1">
            @foreach ([
                    ['Tổng tiền đã thu', $tien->da_thu, 'bi-wallet2'],
                    ['Tổng tiền hoàn', $tien->da_hoan, 'bi-arrow-counterclockwise'],
                    ['Tiền chưa thu (hiện tại)', $chuaThu, 'bi-hourglass-split'],
                    ['Công nợ đang mở', $tongCongNo, 'bi-receipt'],
                    ['Công nợ quá hạn', $congNoQuaHan, 'bi-exclamation-circle'],
                    ['Giá trị đơn hợp lệ', $giaTriDon, 'bi-bag']
                ] as $item)
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="bc-mini">
                        <span class="bc-mini-icon">
                            <i class="bi {{ $item[2] }}"></i>
                        </span>
                        <div>
                            <div class="bc-mini-label">{{ $item[0] }}</div>
                            <div class="bc-mini-value">
                                {{ $tienFormat($item[1]) }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Đơn hàng --}}
        <h5 class="bc-section-title">
            <i class="bi bi-bag-check text-primary me-2"></i>
            Thống kê đơn hàng
        </h5>

        <div class="row g-3">
            <div class="col-xl-8">
                <div class="bc-panel h-100">
                    <div class="bc-panel-header">
                        <div>
                            <h5 class="bc-panel-title">Số lượng đơn hàng</h5>
                            <div class="bc-panel-subtitle">
                                Số đơn được tạo theo thời gian
                            </div>
                        </div>
                    </div>
                    <div class="bc-chart">
                        <canvas id="bcDonHang"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="bc-panel h-100">
                    <div class="bc-panel-header">
                        <div>
                            <h5 class="bc-panel-title">Phân bố trạng thái</h5>
                            <div class="bc-panel-subtitle">
                                Tỷ lệ đơn hàng theo trạng thái
                            </div>
                        </div>
                    </div>
                    <div class="bc-chart">
                        <canvas id="bcTrangThai"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="bc-panel p-3 p-lg-4 mt-3">
            <div class="row g-3">
                @foreach ($nhomDon as $item)
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="text-muted small">{{ $item[0] }}</div>
                            <div class="fs-4 fw-bold mt-1">
                                {{ $soFormat($item[1]) }}
                            </div>
                            <span class="badge text-bg-{{ $item[2] }}">
                                {{ $item[0] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <div class="bc-mini">
                        <span class="bc-mini-icon">
                            <i class="bi bi-check-circle"></i>
                        </span>
                        <div>
                            <div class="bc-mini-label">Đơn đã thanh toán</div>
                            <div class="bc-mini-value">{{ $soFormat($donDaThanhToan) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bc-mini">
                        <span class="bc-mini-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <div>
                            <div class="bc-mini-label">Đơn chưa thanh toán</div>
                            <div class="bc-mini-value">{{ $soFormat($donChuaThanhToan) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Thong ke tra hang --}}

        <h5 class="bc-section-title">
            <i class="bi bi-arrow-return-left text-primary me-2"></i>
            Thống kê trả hàng
        </h5>

        <div class="row g-3">

            @foreach ([
                    [
                        'Tổng yêu cầu',
                        array_sum($thongKeTraHang),
                        'bi-receipt',
                        'blue'
                    ],
                    [
                        'Chờ duyệt',
                        $thongKeTraHang['cho_duyet'] ?? 0,
                        'bi-hourglass-split',
                        'orange'
                    ],
                    [
                        'Đã duyệt',
                        ($thongKeTraHang['da_duyet'] ?? 0)
                        + ($thongKeTraHang['cho_nhan_hang'] ?? 0)
                        + ($thongKeTraHang['cho_hoan_tien'] ?? 0)
                        + ($thongKeTraHang['da_hoan_tien'] ?? 0),
                        'bi-check2-circle',
                        'green'
                    ],
                    [
                        'Đã hoàn tiền',
                        $thongKeTraHang['da_hoan_tien'] ?? 0,
                        'bi-cash-coin',
                        'green'
                    ]
                ] as $item)

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="bc-stat">

                        <div class="bc-stat-top">

                            <span class="bc-stat-label">
                                {{ $item[0] }}
                            </span>

                            <span class="bc-stat-icon bc-{{ $item[3] }}">
                                <i class="bi {{ $item[2] }}"></i>
                            </span>

                        </div>

                        <div class="bc-stat-value">
                            {{ $soFormat($item[1]) }}
                        </div>

                    </div>

                </div>

            @endforeach

        </div>
        {{-- Tài khoản --}}
        <h5 class="bc-section-title">
            <i class="bi bi-people text-primary me-2"></i>
            Tài khoản & Nhân sự
        </h5>

        <div class="bc-panel p-3 p-lg-4">
            <div class="row g-3">
                @foreach ($nhomHeThong as $item)
                    <div class="col-6 col-lg-4">
                        <div class="bc-mini">
                            <span class="bc-mini-icon">
                                <i class="bi {{ $item[2] }}"></i>
                            </span>
                            <div>
                                <div class="bc-mini-label">{{ $item[0] }}</div>
                                <div class="bc-mini-value">{{ $soFormat($item[1]) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kho hàng --}}
        <h5 class="bc-section-title">
            <i class="bi bi-box-seam text-primary me-2"></i>
            Hàng hóa & Tồn kho
        </h5>

        <div class="bc-panel p-3 p-lg-4">
            <div class="row g-3">
                @foreach ($nhomKho as $item)
                    <div class="col-6 col-lg-4">
                        <div class="bc-mini">
                            <span class="bc-mini-icon">
                                <i class="bi {{ $item[2] }}"></i>
                            </span>
                            <div>
                                <div class="bc-mini-label">{{ $item[0] }}</div>
                                <div class="bc-mini-value">{{ $soFormat($item[1]) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-6 col-lg-4">
                    <div class="bc-mini">
                        <span class="bc-mini-icon">
                            <i class="bi bi-cart-check"></i>
                        </span>
                        <div>
                            <div class="bc-mini-label">Số lượng sản phẩm bán trong kỳ</div>
                            <div class="bc-mini-value">{{ $soFormat($soLuongDaBan) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Giao hàng --}}
        <h5 class="bc-section-title">
            <i class="bi bi-truck text-primary me-2"></i>
            Giao hàng & Công nợ
        </h5>

        <div class="bc-panel p-3 p-lg-4">
            <div class="row g-3">
                @foreach ([
                        ['Lượt giao trong kỳ', array_sum($giaoHang), 'bi-truck'],
                        ['Giao thành công', $giaoHang['giao_thanh_cong'] ?? 0, 'bi-check-circle'],
                        ['Giao thất bại', $giaoHang['giao_that_bai'] ?? 0, 'bi-x-circle'],
                        [
                            'Khách có công nợ',
                            $congNo->filter(fn($x) => $x->con_no > 0)
                                ->unique('khach_hang_id')->count(),
                            'bi-person-exclamation'
                        ]
                    ] as $item)
                    <div class="col-6 col-lg-3">
                        <div class="bc-mini">
                            <span class="bc-mini-icon">
                                <i class="bi {{ $item[2] }}"></i>
                            </span>
                            <div>
                                <div class="bc-mini-label">{{ $item[0] }}</div>
                                <div class="bc-mini-value">{{ $soFormat($item[1]) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Sản phẩm bán chạy --}}
        <h5 class="bc-section-title">
            <i class="bi bi-trophy text-primary me-2"></i>
            Top 10 sản phẩm bán chạy
        </h5>

        <div class="bc-panel overflow-hidden">
            <div class="bc-panel-header">
                <div>
                    <h5 class="bc-panel-title">Bảng xếp hạng sản phẩm</h5>
                    <div class="bc-panel-subtitle">
                        Theo số lượng bán, không tính quà tặng
                    </div>
                </div>
                <span class="badge bc-blue">TOP 10</span>
            </div>

            <div class="table-responsive mt-2">
                <table class="table bc-table mb-0">
                    <thead>
                        <tr>
                            <th style="width:80px">Hạng</th>
                            <th>Tên sản phẩm</th>
                            <th class="text-end">Số lượng</th>
                            <th class="text-end">Giá trị bán</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($banChay as $sp)
                            <tr>
                                <td>
                                    <span class="bc-rank">{{ $loop->iteration }}</span>
                                </td>
                                <td class="fw-semibold">
                                    {{ $sp->ten_san_pham }}
                                </td>
                                <td class="text-end">
                                    {{ $soFormat($sp->so_luong) }}
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ $tienFormat($sp->thanh_tien) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Chưa có dữ liệu trong kỳ.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>
        <div class="text-muted small mt-4 mb-2">
            <i class="bi bi-info-circle me-1"></i>
            Tài khoản, tồn kho và công nợ là số liệu hiện tại.
            Doanh thu tính theo ngày thanh toán thành công.
            Số đơn và sản phẩm bán tính theo ngày đặt hàng.
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ky = document.getElementById('bcKy');
            const tuNgay = document.getElementById('bcTuNgay');
            const denNgay = document.getElementById('bcDenNgay');

            function capNhatBoLoc() {
                const tuyChon = ky.value === 'tuy_chon';
                tuNgay.disabled = !tuyChon;
                denNgay.disabled = !tuyChon;
            }

            ky.addEventListener('change', capNhatBoLoc);
            capNhatBoLoc();

            if (typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "'Segoe UI', Arial, sans-serif";
            Chart.defaults.color = '#7b879b';
            Chart.defaults.plugins.legend.labels.usePointStyle = true;

            const nhan = @json($nhan);
            const doanhThu = @json($doanhThuBieuDo);
            const donHang = @json($donBieuDo);
            const trangThai = @json($trangThai);

            const dinhDangTien = so =>
                new Intl.NumberFormat('vi-VN').format(so) + ' ₫';

            const mau = {
                blue: '#2563eb',
                green: '#10b981',
                purple: '#8b5cf6',
                orange: '#f59e0b'
            };

            const truc = {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { maxRotation: 0, autoSkip: true }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#f0f3f8' }
                }
            };

            new Chart(document.getElementById('bcDoanhThu'), {
                type: 'line',
                data: {
                    labels: nhan,
                    datasets: [{
                        label: 'Doanh thu',
                        data: doanhThu,
                        borderColor: mau.blue,
                        backgroundColor: 'rgba(37,99,235,.09)',
                        borderWidth: 3,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        tension: .38,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => dinhDangTien(ctx.parsed.y)
                            }
                        }
                    },
                    scales: truc
                }
            });

            new Chart(document.getElementById('bcDonHang'), {
                type: 'bar',
                data: {
                    labels: nhan,
                    datasets: [{
                        label: 'Số đơn hàng',
                        data: donHang,
                        backgroundColor: mau.purple,
                        borderRadius: 7,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: truc
                }
            });

            const tenTrangThai = {
                cho_xac_nhan: 'Chờ xác nhận',
                da_xac_nhan: 'Đã xác nhận',
                dang_chuan_bi: 'Đang chuẩn bị',
                dang_giao: 'Đang giao',
                da_giao: 'Đã giao',
                da_huy: 'Đã hủy'
            };

            new Chart(document.getElementById('bcTrangThai'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(trangThai).map(
                        key => tenTrangThai[key] || key
                    ),
                    datasets: [{
                        data: Object.values(trangThai),
                        backgroundColor: [
                            '#f59e0b', '#3b82f6', '#8b5cf6',
                            '#06b6d4', '#10b981', '#ef4444'
                        ],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverOffset: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 15, boxWidth: 12 }
                        }
                    }
                }
            });

            new Chart(document.getElementById('bcThanhToan'), {
                type: 'doughnut',
                data: {
                    labels: ['Chuyển khoản', 'Tiền mặt / COD'],
                    datasets: [{
                        data: [
                            Math.max(0, @json($tienChuyenKhoan)),
                            Math.max(0, @json($tienMat))
                        ],
                        backgroundColor: [mau.blue, mau.green],
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 18, boxWidth: 12 }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx =>
                                    ctx.label + ': ' + dinhDangTien(ctx.parsed)
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection