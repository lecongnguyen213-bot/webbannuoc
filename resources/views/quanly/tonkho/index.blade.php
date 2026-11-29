@extends('layouts.admin')

@section('content')

<style>
    .tk-container {
        width:100%;max-width:none;min-width:0;
        padding: 0;
        font-size: 15px;
        color: #1e293b;
    }

    .tk-title {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .tk-subtitle {
        color: #64748b;
        margin-bottom: 24px;
    }

    .tk-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .tk-card,
    .tk-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
    }

    .tk-card-label {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .tk-card-value {
        font-size: 29px;
        font-weight: 700;
    }

    .tk-blue { color: #2563eb; }
    .tk-orange { color: #d97706; }
    .tk-red { color: #dc2626; }

    .tk-panel {
        margin-bottom: 20px;
    }

    .tk-filters {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .tk-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .tk-field input,
    .tk-field select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: white;
        font-size: 14px;
        box-sizing: border-box;
    }

    .tk-button {
        display: inline-block;
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .tk-reset {
        background: #64748b;
    }

    .tk-filter-actions {
        display: flex;
        gap: 8px;
    }

    .tk-table-wrapper {
        overflow-x: auto;
    }

    .tk-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .tk-table th {
        background: #f8fafc;
        padding: 13px 12px;
        text-align: left;
        color: #475569;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
    }

    .tk-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .tk-table tbody tr:hover {
        background: #f8fafc;
    }

    .tk-product {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 210px;
    }

    .tk-image {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .tk-product-name {
        font-weight: 650;
    }

    .tk-product-code {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    .tk-number {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .tk-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .tk-green {
        background: #dcfce7;
        color: #166534;
    }

    .tk-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .tk-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .tk-gray {
        background: #f1f5f9;
        color: #475569;
    }

    .tk-note {
        font-size: 13px;
        color: #64748b;
        margin-top: 16px;
    }

    .tk-empty {
        text-align: center;
        padding: 36px;
        color: #64748b;
    }

    .tk-pagination {
        margin-top: 20px;
    }

    @media (max-width: 1100px) {
        .tk-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .tk-filters {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .tk-container {
            padding: 12px;
        }

        .tk-stats,
        .tk-filters {
            grid-template-columns: 1fr;
        }
    }

/* Chuẩn full-width Admin Lê Gia Phát Water */
.tk-container{width:100%;max-width:none;min-width:0;margin:0;padding:0;color:#263449}
.tk-title{font-size:28px;font-weight:750;color:#202b3d}
.tk-subtitle{color:#78859a}
.tk-card,.tk-panel{background:#fff;border:1px solid #e1e7ef;border-radius:11px;box-shadow:none}
.tk-card{min-height:112px;padding:20px}
.tk-panel{padding:20px;margin-bottom:20px}
.tk-card-label{color:#738198;font-size:14px}
.tk-card-value{font-size:29px;font-weight:750}
.tk-field input,.tk-field select{min-height:44px;border-color:#d4dce7;border-radius:8px}
.tk-button{min-height:44px;border-radius:8px}
.tk-table th{background:#f7f9fc;color:#46556d;padding:15px 13px}
.tk-table td{padding:16px 13px}
.tk-table tbody tr:hover{background:#fafcff}
@media(max-width:767px){.tk-title{font-size:23px}.tk-card,.tk-panel{padding:16px}}
</style>

<div class="tk-container">

    <h1 class="tk-title">Quản lý tồn kho</h1>

    <p class="tk-subtitle">
        Theo dõi số lượng hàng hóa, hàng đang giữ
        và cảnh báo sản phẩm sắp hết.
    </p>

    {{-- THỐNG KÊ --}}
    <div class="tk-stats">

        <div class="tk-card">
            <div class="tk-card-label">Tổng sản phẩm</div>
            <div class="tk-card-value tk-blue">
                {{ number_format($thongKe->tong_san_pham) }}
            </div>
        </div>

        <div class="tk-card">
            <div class="tk-card-label">Tổng số lượng tồn</div>
            <div class="tk-card-value">
                {{ number_format($thongKe->tong_ton_kho) }}
            </div>
        </div>

        <div class="tk-card">
            <div class="tk-card-label">Sản phẩm sắp hết</div>
            <div class="tk-card-value tk-orange">
                {{ number_format($thongKe->so_san_pham_sap_het) }}
            </div>
        </div>

        <div class="tk-card">
            <div class="tk-card-label">Sản phẩm hết hàng</div>
            <div class="tk-card-value tk-red">
                {{ number_format($thongKe->so_san_pham_het) }}
            </div>
        </div>

    </div>

    {{-- BỘ LỌC --}}
    <div class="tk-panel">

        <form method="GET"
              action="{{ route('quan-ly.ton-kho.index') }}"
              class="tk-filters">

            <div class="tk-field">
                <label for="tk-search">Tìm kiếm</label>
                <input
                    id="tk-search"
                    type="text"
                    name="q"
                    value="{{ $tuKhoa }}"
                    placeholder="Tên, mã, thương hiệu..."
                >
            </div>

            <div class="tk-field">
                <label for="tk-category">Danh mục</label>
                <select id="tk-category" name="danh_muc_id">
                    <option value="">Tất cả danh mục</option>

                    @foreach($danhMucs as $danhMuc)
                        <option
                            value="{{ $danhMuc->id }}"
                            @selected(
                                (string) $danhMucId ===
                                (string) $danhMuc->id
                            )
                        >
                            {{ $danhMuc->ten_danh_muc }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="tk-field">
                <label for="tk-status">Tình trạng</label>
                <select id="tk-status" name="tinh_trang">

                    <option value="">Tất cả</option>

                    <option value="con_hang"
                        @selected($tinhTrang === 'con_hang')>
                        Còn hàng
                    </option>

                    <option value="sap_het"
                        @selected($tinhTrang === 'sap_het')>
                        Sắp hết hàng
                    </option>

                    <option value="het_hang"
                        @selected($tinhTrang === 'het_hang')>
                        Hết hàng
                    </option>

                    <option value="thieu_du_lieu"
                        @selected($tinhTrang === 'thieu_du_lieu')>
                        Thiếu dữ liệu
                    </option>

                </select>
            </div>

            <div class="tk-filter-actions">
                <button type="submit" class="tk-button">
                    Lọc
                </button>

                <a href="{{ route('quan-ly.ton-kho.index') }}"
                   class="tk-button tk-reset">
                    Xóa lọc
                </a>
            </div>

        </form>
    </div>

    {{-- DANH SÁCH TỒN KHO --}}
    <div class="tk-panel">

        <div class="tk-table-wrapper">

            <table class="tk-table">

                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Tồn thực tế</th>
                        <th>Đang giữ</th>
                        <th>Khả dụng</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tonKhos as $index => $item)

                        @php
                            $khaDung = (int) $item->so_luong_kha_dung;

                            if ((int) $item->thieu_du_lieu === 1) {
                                $trangThai = 'Thiếu dữ liệu';
                                $mau = 'tk-gray';
                            } elseif ($khaDung === 0) {
                                $trangThai = 'Hết hàng';
                                $mau = 'tk-danger';
                            } elseif ($khaDung <= $nguongCanhBao) {
                                $trangThai = 'Sắp hết';
                                $mau = 'tk-warning';
                            } else {
                                $trangThai = 'Còn hàng';
                                $mau = 'tk-green';
                            }
                        @endphp

                        <tr>
                            <td>
                                {{ $tonKhos->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="tk-product">

                                    @if($item->hinh_anh)
                                        <img
                                            class="tk-image"
                                            src="{{ asset('storage/' . ltrim($item->hinh_anh, '/')) }}"
                                            alt="{{ $item->ten_san_pham }}"
                                            loading="lazy"
                                        >
                                    @endif

                                    <div>
                                        <div class="tk-product-name">
                                            {{ $item->ten_san_pham }}
                                        </div>

                                        <div class="tk-product-code">
                                            {{ $item->ma_san_pham }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $item->ten_danh_muc ?? 'Chưa phân loại' }}
                            </td>

                            <td class="tk-number">
                                {{ number_format($item->so_luong_ton) }}
                            </td>

                            <td class="tk-number">
                                {{ number_format($item->so_luong_giu) }}
                            </td>

                            <td class="tk-number">
                                {{ number_format($khaDung) }}
                            </td>

                            <td>
                                <span class="tk-badge {{ $mau }}">
                                    {{ $trangThai }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="tk-empty">
                                Không tìm thấy sản phẩm phù hợp.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-center mt-4">
                {{ $tonKhos->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        <div class="tk-note">
            <strong>Quy tắc cảnh báo:</strong>
            Hết hàng = 0 khả dụng;
            sắp hết = 1–{{ $nguongCanhBao }} khả dụng;
            còn hàng = trên {{ $nguongCanhBao }}.
        </div>

        @if((int) $thongKe->so_san_pham_thieu_ton_kho > 0)
            <div class="tk-note" style="color: #b45309">
                Cảnh báo:
                {{ $thongKe->so_san_pham_thieu_ton_kho }}
                sản phẩm chưa có bản ghi tồn kho.
            </div>
        @endif

    </div>

</div>
@endsection