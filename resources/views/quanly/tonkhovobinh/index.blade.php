@extends('layouts.admin')

@section('title', 'Quản lý tồn kho vỏ bình')

@push('styles')
    <style>
        .vobinh-page {
            width: 100%;
            max-width: none;
        }

        .vobinh-heading {
            margin-bottom: 22px;
        }

        .vobinh-heading h1 {
            margin: 0 0 5px;
            font-size: 28px;
            font-weight: 700;
            color: #202b3d;
        }

        .vobinh-heading p {
            margin: 0;
            color: #78859a;
        }

        .vobinh-card {
            background: #fff;
            border: 1px solid #e0e5ed;
            border-radius: 10px;
            overflow: hidden;
        }

        .vobinh-stat {
            min-height: 122px;
            padding: 20px;
        }

        .vobinh-stat-label {
            color: #758298;
            font-size: 15px !important;
            margin-bottom: 9px;
        }

        .vobinh-stat-value {
            font-size: 29px;
            line-height: 1.2;
            font-weight: 750;
            color: #202b3d;
        }

        .vobinh-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #eef2ff;
            color: #4169e1;
            font-size: 23px;
        }

        .vobinh-filter {
            padding: 20px;
        }

        .vobinh-filter label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #344154;
        }

        .vobinh-filter .form-control,
        .vobinh-filter .form-select {
            min-height: 46px;
        }

        .vobinh-section-header {
            padding: 20px;
            border-bottom: 1px solid #e8ebf1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .vobinh-section-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            color: #263349;
        }

        .vobinh-table-wrap {
            padding: 15px 18px;
            overflow-x: auto;
        }

        .vobinh-table {
            width: 100%;
            border-collapse: collapse;
        }

        .vobinh-table thead {
            background: #f7f9fc;
        }

        .vobinh-table th {
            padding: 15px 14px;
            font-weight: 650;
            color: #42516a;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .vobinh-table td {
            padding: 17px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #edf0f4;
        }

        .vobinh-table tbody tr:hover {
            background: #fafbfe;
        }

        .vobinh-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .vobinh-brand-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #eaf3ff;
            color: #3269dc;
            font-size: 22px;
        }

        .vobinh-brand-name {
            font-weight: 700;
            color: #243149;
        }

        .vobinh-quantity {
            font-size: 20px;
            font-weight: 750;
            color: #263349;
        }

        .vobinh-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 15px !important;
            font-weight: 650;
            white-space: nowrap;
        }

        .vobinh-status.success {
            color: #137a43;
            background: #e4f7ec;
        }

        .vobinh-status.warning {
            color: #a45b00;
            background: #fff3ce;
        }

        .vobinh-status.danger {
            color: #bc3434;
            background: #ffe8e8;
        }

        .vobinh-empty {
            padding: 40px 15px !important;
            text-align: center;
            color: #8b95a6;
        }

        .vobinh-history-plus {
            color: #15803d;
            font-weight: 700;
        }

        .vobinh-history-minus {
            color: #dc3545;
            font-weight: 700;
        }

        @media (max-width: 767px) {
            .vobinh-stat {
                min-height: 105px;
            }

            .vobinh-table {
                min-width: 800px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $tongThuongHieu = $danhSach->count();

        $daKiemKe = $danhSach->where('da_kiem_ke', true)->count();

        $chuaKiemKe = $tongThuongHieu - $daKiemKe;

        $tongVoRong = $danhSach
            ->where('da_kiem_ke', true)
            ->sum('so_vo_rong');
    @endphp

    <div class="vobinh-page">

        {{-- TIÊU ĐỀ --}}
        <div class="vobinh-heading d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>
                <h1>Quản lý tồn kho vỏ bình</h1>
                <p>
                    Theo dõi tồn vỏ rỗng, kiểm kê và lịch sử
                    biến động theo thương hiệu.
                </p>
            </div>

            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('lichSuVoBinh')
                            .scrollIntoView({behavior:'smooth'})">
                    <i class="bi bi-clock-history me-1"></i>
                    Lịch sử
                </button>
            </div>
        </div>

        {{-- THÔNG BÁO --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Không thể thực hiện thao tác
                </div>

                @foreach($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        {{-- 4 THẺ THỐNG KÊ --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="vobinh-card vobinh-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="vobinh-stat-label">
                                Tổng thương hiệu
                            </div>
                            <div class="vobinh-stat-value text-primary">
                                {{ number_format($tongThuongHieu) }}
                            </div>
                        </div>
                        <div class="vobinh-icon">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="vobinh-card vobinh-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="vobinh-stat-label">
                                Tổng số vỏ rỗng
                            </div>
                            <div class="vobinh-stat-value">
                                {{ number_format($tongVoRong) }}
                            </div>
                        </div>
                        <div class="vobinh-icon">
                            <i class="bi bi-boxes"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="vobinh-card vobinh-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="vobinh-stat-label">
                                Đã kiểm kê
                            </div>
                            <div class="vobinh-stat-value text-success">
                                {{ number_format($daKiemKe) }}
                            </div>
                        </div>
                        <div class="vobinh-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="vobinh-card vobinh-stat">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="vobinh-stat-label">
                                Chưa kiểm kê
                            </div>
                            <div class="vobinh-stat-value text-warning">
                                {{ number_format($chuaKiemKe) }}
                            </div>
                        </div>
                        <div class="vobinh-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- BỘ LỌC --}}
        <div class="vobinh-card vobinh-filter mb-3">

            <div class="row g-3 align-items-end">

                <div class="col-12 col-lg-6">
                    <label for="timThuongHieu">
                        Tìm kiếm thương hiệu
                    </label>

                    <input type="text" id="timThuongHieu" class="form-control" placeholder="Nhập tên thương hiệu...">
                </div>

                <div class="col-12 col-lg-4">
                    <label for="locTrangThai">
                        Trạng thái kiểm kê
                    </label>

                    <select id="locTrangThai" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="da">Đã kiểm kê</option>
                        <option value="chua">Chưa kiểm kê</option>
                    </select>
                </div>

                <div class="col-12 col-lg-2">
                    <button type="button" id="xoaLocVoBinh" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Xóa lọc
                    </button>
                </div>

            </div>
        </div>

        {{-- DANH SÁCH TỒN VỎ --}}
        <div class="vobinh-card mb-4">

            <div class="vobinh-section-header">
                <h2 class="vobinh-section-title">
                    <i class="bi bi-box-seam me-2 text-primary"></i>
                    Danh sách tồn kho vỏ
                </h2>

                <span class="text-secondary" id="soDongHienThi">
                    {{ $tongThuongHieu }} thương hiệu
                </span>
            </div>

            <div class="vobinh-table-wrap">
                <table class="vobinh-table">

                    <thead>
                        <tr>
                            <th style="width:65px">STT</th>
                            <th>Thương hiệu</th>
                            <th>Tồn vỏ rỗng</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody id="bangTonVo">
                        @forelse($danhSach as $dong)
                            <tr class="dong-ton-vo" data-thuong-hieu="{{ mb_strtolower($dong->thuong_hieu) }}"
                                data-trang-thai="{{ $dong->da_kiem_ke ? 'da' : 'chua' }}">

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="vobinh-brand">
                                        <div class="vobinh-brand-icon">
                                            <i class="bi bi-droplet-half"></i>
                                        </div>

                                        <div>
                                            <div class="vobinh-brand-name">
                                                {{ $dong->thuong_hieu }}
                                            </div>
                                            <div class="text-secondary">
                                                Vỏ bình theo thương hiệu
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($dong->da_kiem_ke)
                                        <span class="vobinh-quantity">
                                            {{ number_format($dong->so_vo_rong) }}
                                        </span>
                                        <span class="text-secondary">vỏ</span>
                                    @else
                                        <span class="text-secondary">
                                            Chưa xác định
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($dong->da_kiem_ke)
                                        <span class="vobinh-status success">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Đã kiểm kê
                                        </span>
                                    @else
                                        <span class="vobinh-status warning">
                                            <i class="bi bi-clock-history"></i>
                                            Chưa kiểm kê
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    @if(!$dong->da_kiem_ke && auth()->user()->coVaiTro('admin'))
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalKiemKe" data-thuong-hieu="{{ $dong->thuong_hieu }}">
                                            <i class="bi bi-clipboard-check me-1"></i>
                                            Kiểm kê
                                        </button>
                                    @elseif(!$dong->da_kiem_ke)
                                        <span class="text-secondary">
                                            Chờ quản trị viên
                                        </span>
                                    @else
                                        <span class="text-success">
                                            <i class="bi bi-check2-circle me-1"></i>
                                            Hoàn tất
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="vobinh-empty">
                                    <i class="bi bi-inbox d-block fs-1 mb-2"></i>
                                    Chưa có thương hiệu nước bình.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div id="khongCoKetQua" class="text-center text-secondary py-4 d-none">
                    Không tìm thấy thương hiệu phù hợp.
                </div>
            </div>
        </div>

        {{-- LỊCH SỬ BIẾN ĐỘNG --}}
        <div class="vobinh-card mb-4" id="lichSuVoBinh">

            <div class="vobinh-section-header">
                <h2 class="vobinh-section-title">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Lịch sử biến động vỏ bình
                </h2>
            </div>

            <div class="vobinh-table-wrap">
                <table class="vobinh-table">

                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Thương hiệu</th>
                            <th>Loại biến động</th>
                            <th>Số lượng</th>
                            <th>Tồn trước</th>
                            <th>Tồn sau</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($lichSu as $ls)
                            @php
                                $laTang = in_array($ls->loai_bien_dong, [
                                    'kiem_ke_dau_ky',
                                    'thu_hoi_khach',
                                    'nhap_nha_cung_cap',
                                    'dieu_chinh_tang',
                                ]);

                                $tenLoai = [
                                    'kiem_ke_dau_ky' => 'Kiểm kê đầu kỳ',
                                    'thu_hoi_khach' => 'Thu hồi từ khách',
                                    'xuat_nha_cung_cap' => 'Xuất cho nhà cung cấp',
                                    'nhap_nha_cung_cap' => 'Nhập từ nhà cung cấp',
                                    'dieu_chinh_tang' => 'Điều chỉnh tăng',
                                    'dieu_chinh_giam' => 'Điều chỉnh giảm',
                                ][$ls->loai_bien_dong] ?? $ls->loai_bien_dong;
                            @endphp

                            <tr>
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($ls->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $ls->thuong_hieu }}
                                </td>

                                <td>{{ $tenLoai }}</td>

                                <td>
                                    <span class="{{ $laTang ? 'vobinh-history-plus' : 'vobinh-history-minus' }}">
                                        {{ $laTang ? '+' : '-' }}{{ number_format($ls->so_luong) }}
                                    </span>
                                </td>

                                <td>{{ number_format($ls->ton_truoc) }}</td>

                                <td class="fw-bold">
                                    {{ number_format($ls->ton_sau) }}
                                </td>

                                <td class="text-secondary">
                                    {{ $ls->ghi_chu ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="vobinh-empty">
                                    <i class="bi bi-clock-history d-block fs-1 mb-2"></i>
                                    Chưa có lịch sử biến động.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if($lichSu->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $lichSu->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>

    </div>

    {{-- MODAL KIỂM KÊ --}}
    @if(auth()->user()->coVaiTro('admin'))
        <div class="modal fade" id="modalKiemKe" tabindex="-1" aria-labelledby="tieuDeModalKiemKe" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content border-0 shadow">

                    <form method="POST" action="{{ route('quan-ly.ton-kho-vo-binh.kiem-ke') }}">

                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="tieuDeModalKiemKe">
                                <i class="bi bi-clipboard-check text-primary me-2"></i>
                                Kiểm kê tồn vỏ đầu kỳ
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                        </div>

                        <div class="modal-body p-4">

                            <div class="alert alert-info">
                                Nhập số vỏ rỗng thực tế đang có tại cửa hàng.
                                Mỗi thương hiệu chỉ được kiểm kê đầu kỳ một lần.
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Thương hiệu
                                </label>

                                <input type="text" id="tenThuongHieuKiemKe" class="form-control bg-light" readonly>

                                <input type="hidden" name="thuong_hieu" id="thuongHieuKiemKe">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Số vỏ rỗng thực tế
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number" name="so_vo_thuc_te" min="0" max="4294967295" class="form-control"
                                    placeholder="Nhập số lượng vỏ" required>
                            </div>

                            <div>
                                <label class="form-label fw-semibold">
                                    Ghi chú
                                </label>

                                <textarea name="ghi_chu" rows="3" maxlength="1000" class="form-control"
                                    placeholder="Ví dụ: Kiểm kê đầu kỳ tại kho chính"></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Hủy bỏ
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Xác nhận kiểm kê
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const timKiem = document.getElementById('timThuongHieu');
            const trangThai = document.getElementById('locTrangThai');
            const xoaLoc = document.getElementById('xoaLocVoBinh');
            const dong = document.querySelectorAll('.dong-ton-vo');
            const soDong = document.getElementById('soDongHienThi');
            const khongCoKetQua = document.getElementById('khongCoKetQua');

            function locDanhSach() {
                const tuKhoa = timKiem.value.trim().toLocaleLowerCase('vi');
                const trangThaiChon = trangThai.value;
                let dem = 0;

                dong.forEach(function (hang) {
                    const ten = hang.dataset.thuongHieu || '';
                    const tt = hang.dataset.trangThai || '';

                    const hopLe =
                        ten.includes(tuKhoa) &&
                        (!trangThaiChon || tt === trangThaiChon);

                    hang.classList.toggle('d-none', !hopLe);

                    if (hopLe) dem++;
                });

                soDong.textContent = dem + ' thương hiệu';

                if (dong.length > 0) {
                    khongCoKetQua.classList.toggle('d-none', dem > 0);
                }
            }

            timKiem.addEventListener('input', locDanhSach);
            trangThai.addEventListener('change', locDanhSach);

            xoaLoc.addEventListener('click', function () {
                timKiem.value = '';
                trangThai.value = '';
                locDanhSach();
            });

            const modal = document.getElementById('modalKiemKe');

            if (modal) {
                modal.addEventListener('show.bs.modal', function (event) {
                    const nut = event.relatedTarget;
                    const thuongHieu = nut.getAttribute('data-thuong-hieu');

                    document.getElementById('thuongHieuKiemKe').value =
                        thuongHieu;

                    document.getElementById('tenThuongHieuKiemKe').value =
                        thuongHieu;
                });
            }
        });
    </script>
@endpush