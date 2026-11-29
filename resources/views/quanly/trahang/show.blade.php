
@extends('layouts.admin')

@section('title', 'Xử lý yêu cầu trả hàng - Lê Gia Phát Water')

@push('styles')
<style>
    #th-detail {width:100%;min-width:0;color:#263449;font-size:15px}
    #th-detail * {box-sizing:border-box}
    #th-detail .th-head {display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:24px}
    #th-detail .th-title {font-size:28px;font-weight:750;color:#1e293b;margin:0 0 6px}
    #th-detail .th-muted {color:#738198;font-size:14px}
    #th-detail .th-card {background:#fff;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:20px;overflow:hidden}
    #th-detail .th-card-title {padding:18px 22px;border-bottom:1px solid #edf1f6;font-size:18px;font-weight:700;margin:0;display:flex;align-items:center;gap:10px}
    #th-detail .th-body {padding:22px}
    #th-detail .th-info-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 25px}
    #th-detail .th-label {display:block;color:#738198;font-size:13px;margin-bottom:5px}
    #th-detail .th-value {font-weight:600;overflow-wrap:anywhere}
    #th-detail .th-money {font-size:24px;font-weight:750;color:#2563eb}
    #th-detail .th-status {display:inline-block;padding:7px 13px;border-radius:25px;font-size:13px;font-weight:700}
    #th-detail .th-yellow {background:#fef3c7;color:#92400e}
    #th-detail .th-blue {background:#dbeafe;color:#1d4ed8}
    #th-detail .th-red {background:#fee2e2;color:#991b1b}
    #th-detail .th-green {background:#dcfce7;color:#166534}
    #th-detail .th-gray {background:#f1f5f9;color:#475569}
    #th-detail .th-table-wrap {overflow-x:auto}
    #th-detail .th-table {width:100%;min-width:600px;border-collapse:collapse}
    #th-detail .th-table th {padding:14px;background:#f8fafc;text-align:left;color:#475569;border-bottom:1px solid #e2e8f0}
    #th-detail .th-table td {padding:15px 14px;border-bottom:1px solid #edf1f6}
    #th-detail .th-media {display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:15px}
    #th-detail .th-media img {width:100%;height:155px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0}
    #th-detail .th-media video {width:100%;border-radius:10px}
    #th-detail .th-section {padding:19px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:18px}
    #th-detail .th-section h3 {font-size:17px;font-weight:700;margin:0 0 15px}
    #th-detail .th-input {width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:9px;background:#fff}
    #th-detail .th-input:focus {outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px #3b82f61a}
    #th-detail .th-field {margin-bottom:16px}
    #th-detail .th-field label {display:block;font-weight:600;margin-bottom:8px}
    #th-detail .th-actions {display:flex;gap:10px;flex-wrap:wrap}
    #th-detail .th-btn {border:0;border-radius:9px;padding:11px 18px;font-weight:650;color:#fff;cursor:pointer}
    #th-detail .th-btn-green {background:#16803c}
    #th-detail .th-btn-red {background:#dc3545}
    #th-detail .th-btn-blue {background:#2563eb}
    #th-detail .th-notice {padding:13px 16px;border-radius:9px;background:#eff6ff;color:#1e40af;margin-bottom:17px}
    #th-detail .th-warning {background:#fff7ed;color:#9a3412}
    @media(max-width:767px) {
        #th-detail .th-title {font-size:23px}
        #th-detail .th-info-grid {grid-template-columns:1fr}
        #th-detail .th-body {padding:16px}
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
        'cho_duyet' => 'th-yellow',
        'da_duyet' => 'th-blue',
        'tu_choi' => 'th-red',
        'cho_nhan_hang' => 'th-blue',
        'cho_hoan_tien' => 'th-yellow',
        'da_hoan_tien' => 'th-green',
    ];

    $minhChung = json_decode($yeuCau->minh_chung ?? '[]', true);
    $minhChung = is_array($minhChung) ? $minhChung : [];
@endphp

<div id="th-detail">

    <div class="th-head">
        <div>
            <h1 class="th-title">Yêu cầu trả hàng #{{ $yeuCau->id }}</h1>
            <div class="th-muted">Thông tin yêu cầu, minh chứng và các bước xử lý.</div>
        </div>

        <a href="{{ route('quan-ly.tra-hang.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Vui lòng kiểm tra thông tin:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- THÔNG TIN YÊU CẦU --}}
    <section class="th-card">
        <h2 class="th-card-title">
            <i class="bi bi-file-earmark-text text-primary"></i>
            Thông tin yêu cầu
        </h2>

        <div class="th-body">
            <div class="th-info-grid">
                <div>
                    <span class="th-label">Mã đơn hàng</span>
                    <div class="th-value">{{ $yeuCau->ma_don_hang }}</div>
                </div>

                <div>
                    <span class="th-label">Khách hàng</span>
                    <div class="th-value">{{ $yeuCau->ten_khach_hang }}</div>
                </div>

                <div>
                    <span class="th-label">Trạng thái</span>
                    <span class="th-status {{ $mauTrangThai[$yeuCau->trang_thai] ?? 'th-gray' }}">
                        {{ $trangThai[$yeuCau->trang_thai] ?? $yeuCau->trang_thai }}
                    </span>
                </div>

                <div>
                    <span class="th-label">Lý do trả hàng</span>
                    <div class="th-value">{{ $yeuCau->ly_do ?: 'Không có' }}</div>
                </div>

                <div style="grid-column:1/-1">
                    <span class="th-label">Mô tả chi tiết</span>
                    <div style="white-space:pre-wrap">{{ $yeuCau->mo_ta ?: 'Không có mô tả' }}</div>
                </div>

                <div>
                    <span class="th-label">Số tiền đề nghị</span>
                    <div class="th-money">
                        {{ number_format($yeuCau->so_tien_de_nghi, 0, ',', '.') }}đ
                    </div>
                </div>

                @if($yeuCau->so_tien_duoc_duyet !== null)
                    <div>
                        <span class="th-label">Số tiền được duyệt</span>
                        <div class="th-money text-success">
                            {{ number_format($yeuCau->so_tien_duoc_duyet, 0, ',', '.') }}đ
                        </div>
                    </div>
                @endif

                @if($yeuCau->ly_do_tu_choi)
                    <div style="grid-column:1/-1">
                        <span class="th-label">Lý do từ chối</span>
                        <div class="text-danger fw-semibold">
                            {{ $yeuCau->ly_do_tu_choi }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- THÔNG TIN HOÀN TIỀN --}}
    <section class="th-card">
        <h2 class="th-card-title">
            <i class="bi bi-wallet2 text-primary"></i>
            Thông tin nhận hoàn tiền
        </h2>

        <div class="th-body">
            <div class="th-info-grid">
                <div>
                    <span class="th-label">Phương thức</span>
                    <div class="th-value">
                        {{ $yeuCau->phuong_thuc_hoan_tien === 'chuyen_khoan'
                            ? 'Chuyển khoản' : 'Tiền mặt' }}
                    </div>
                </div>

                @if($yeuCau->phuong_thuc_hoan_tien === 'chuyen_khoan')
                    <div>
                        <span class="th-label">Ngân hàng</span>
                        <div class="th-value">{{ $yeuCau->ten_ngan_hang }}</div>
                    </div>

                    <div>
                        <span class="th-label">Số tài khoản</span>
                        <div class="th-value">{{ $yeuCau->so_tai_khoan }}</div>
                    </div>

                    <div>
                        <span class="th-label">Chủ tài khoản</span>
                        <div class="th-value">{{ $yeuCau->ten_chu_tai_khoan }}</div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- SẢN PHẨM --}}
    <section class="th-card">
        <h2 class="th-card-title">
            <i class="bi bi-box-seam text-primary"></i>
            Sản phẩm trong đơn
        </h2>

        <div class="th-table-wrap">
            <table class="th-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($chiTiet as $ct)
                        <tr>
                            <td>
                                <strong>{{ $ct->ten_san_pham }}</strong>
                                @if($ct->la_qua_tang)
                                    <span class="badge bg-info-subtle text-info-emphasis ms-2">
                                        Quà tặng
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">{{ $ct->so_luong }}</td>
                            <td class="text-end fw-semibold">
                                {{ number_format($ct->thanh_tien, 0, ',', '.') }}đ
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary">
                                Không có dữ liệu sản phẩm.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MINH CHỨNG --}}
    <section class="th-card">
        <h2 class="th-card-title">
            <i class="bi bi-images text-primary"></i>
            Ảnh / video minh chứng
        </h2>

        <div class="th-body">
            <div class="th-media">
                @forelse($minhChung as $duongDan)
                    @php
                        $duoi = strtolower(pathinfo($duongDan, PATHINFO_EXTENSION));
                        $url = asset('storage/' . ltrim($duongDan, '/'));
                    @endphp

                    @if(in_array($duoi, ['jpg', 'jpeg', 'png', 'webp']))
                        <a href="{{ $url }}" target="_blank" rel="noopener">
                            <img src="{{ $url }}"
                                 alt="Minh chứng trả hàng"
                                 loading="lazy">
                        </a>
                    @elseif(in_array($duoi, ['mp4', 'mov']))
                        <video controls preload="metadata">
                            <source src="{{ $url }}">
                        </video>
                    @endif
                @empty
                    <p class="text-secondary mb-0">Không có minh chứng.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- XỬ LÝ YÊU CẦU --}}
    <section class="th-card">
        <h2 class="th-card-title">
            <i class="bi bi-clipboard-check text-primary"></i>
            Xử lý yêu cầu
        </h2>

        <div class="th-body">

            @if($yeuCau->trang_thai === 'cho_duyet')

                <div class="th-section">
                    <h3 class="text-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Phê duyệt yêu cầu
                    </h3>

                    <form method="POST"
                          action="{{ route('quan-ly.tra-hang.duyet', $yeuCau->id) }}">
                        @csrf

                        <div class="th-field">
                            <label for="so_tien_duoc_duyet">
                                Số tiền được duyệt (VNĐ)
                            </label>

                            <input id="so_tien_duoc_duyet"
                                   class="th-input"
                                   type="number"
                                   name="so_tien_duoc_duyet"
                                   min="1"
                                   max="{{ $yeuCau->so_tien_de_nghi }}"
                                   step="1"
                                   value="{{ old('so_tien_duoc_duyet', $yeuCau->so_tien_de_nghi) }}"
                                   required>
                        </div>

                        <button type="submit"
                                class="th-btn th-btn-green"
                                onclick="return confirm('Xác nhận phê duyệt yêu cầu?')">
                            <i class="bi bi-check-lg me-1"></i>
                            Phê duyệt
                        </button>
                    </form>
                </div>

                <div class="th-section mb-0">
                    <h3 class="text-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        Từ chối yêu cầu
                    </h3>

                    <form method="POST"
                          action="{{ route('quan-ly.tra-hang.tu-choi', $yeuCau->id) }}">
                        @csrf

                        <div class="th-field">
                            <label for="ly_do_tu_choi">Lý do từ chối</label>
                            <textarea id="ly_do_tu_choi"
                                      class="th-input"
                                      name="ly_do_tu_choi"
                                      maxlength="3000"
                                      rows="3"
                                      placeholder="Nhập lý do từ chối..."
                                      required>{{ old('ly_do_tu_choi') }}</textarea>
                        </div>

                        <button type="submit"
                                class="th-btn th-btn-red"
                                onclick="return confirm('Xác nhận từ chối yêu cầu?')">
                            <i class="bi bi-x-lg me-1"></i>
                            Từ chối
                        </button>
                    </form>
                </div>

            @elseif($yeuCau->trang_thai === 'cho_nhan_hang')

                <div class="th-notice">
                    Chỉ xác nhận sau khi cửa hàng đã nhận và kiểm tra hàng khách trả.
                </div>

                <form method="POST"
                      action="{{ route('quan-ly.tra-hang.nhan-hang', $yeuCau->id) }}">
                    @csrf

                    <button type="submit"
                            class="th-btn th-btn-blue"
                            onclick="return confirm('Đã nhận và kiểm tra hàng trả?')">
                        <i class="bi bi-box-seam me-1"></i>
                        Xác nhận đã nhận và kiểm tra hàng
                    </button>
                </form>

            @elseif($yeuCau->trang_thai === 'cho_hoan_tien')

                <div class="th-notice">
                    Số tiền cần hoàn:
                    <strong>
                        {{ number_format($yeuCau->so_tien_duoc_duyet, 0, ',', '.') }}đ
                    </strong>
                </div>

                <div class="th-notice th-warning">
                    Chỉ xác nhận sau khi đã hoàn tiền thực tế cho khách hàng.
                </div>

                <form method="POST"
                      action="{{ route('quan-ly.tra-hang.hoan-tien', $yeuCau->id) }}">
                    @csrf

                    <div class="th-field">
                        <label for="ma_tham_chieu">
                            Mã tham chiếu giao dịch (nếu có)
                        </label>
                        <input id="ma_tham_chieu"
                               class="th-input"
                               type="text"
                               name="ma_tham_chieu"
                               maxlength="100"
                               value="{{ old('ma_tham_chieu') }}">
                    </div>

                    <div class="th-field">
                        <label for="ghi_chu">Ghi chú</label>
                        <textarea id="ghi_chu"
                                  class="th-input"
                                  name="ghi_chu"
                                  rows="3"
                                  maxlength="1000">{{ old('ghi_chu') }}</textarea>
                    </div>

                    <button type="submit"
                            class="th-btn th-btn-green"
                            onclick="return confirm('Tiền đã thực sự hoàn cho khách?')">
                        <i class="bi bi-cash-coin me-1"></i>
                        Xác nhận đã hoàn tiền
                    </button>
                </form>

            @else

                <div class="th-notice mb-0">
                    Yêu cầu hiện ở trạng thái:
                    <strong>
                        {{ $trangThai[$yeuCau->trang_thai] ?? $yeuCau->trang_thai }}
                    </strong>
                </div>

            @endif

        </div>
    </section>

</div>
@endsection
