
@extends('layouts.admin')

@section('content')
<style>
    .km-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 10px;
    }

    .km-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .km-header h1 {
        font-size: 26px;
        color: #153b64;
        margin: 0 0 6px;
    }

    .km-header p {
        color: #64748b;
        margin: 0;
    }

    .km-btn {
        display: inline-block;
        padding: 11px 18px;
        background: #087ad1;
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.25s;
    }

    .km-btn:hover {
        background: #065fa4;
        transform: translateY(-2px);
    }

    .km-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(20, 60, 100, 0.05);
    }

    .km-table-wrap {
        overflow-x: auto;
    }

    .km-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .km-table th {
        background: #f1f7fc;
        color: #36536f;
        text-align: left;
        padding: 15px;
        font-size: 13px;
    }

    .km-table td {
        padding: 15px;
        border-top: 1px solid #edf2f7;
        color: #334155;
        vertical-align: middle;
    }

    .km-table tbody tr {
        transition: background 0.2s;
    }

    .km-table tbody tr:hover {
        background: #f8fbff;
    }

    .km-banner {
        width: 95px;
        height: 58px;
        object-fit: cover;
        border-radius: 8px;
        background: #eaf4ff;
    }

    .km-no-banner {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 95px;
        height: 58px;
        border-radius: 8px;
        background: #eaf4ff;
        color: #4388b9;
        font-size: 12px;
    }

    .km-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .km-active {
        background: #dcfce7;
        color: #166534;
    }

    .km-inactive {
        background: #f1f5f9;
        color: #64748b;
    }

    .km-empty {
        padding: 55px 20px;
        text-align: center;
        color: #64748b;
    }

    .km-pagination {
        padding: 20px;
    }

    @media (max-width: 768px) {
        .km-header h1 {
            font-size: 22px;
        }
    }
    .km-page {
    font-size: 16px;
}

.km-header h1 {
    font-size: 30px;
}

.km-header p {
    font-size: 16px;
}

.km-table th,
.km-table td {
    font-size: 15px;
}

.km-badge {
    font-size: 14px;
}

.km-btn {
    font-size: 16px;
}
.km-actions-cell {
    min-width: 245px;
}

.km-row-actions {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    align-items: center;
}

.km-row-actions form {
    margin: 0;
}

.km-action {
    display: inline-block;
    border: none;
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

.km-action:hover {
    transform: translateY(-2px);
}

.km-edit {
    background: #e0f2fe;
    color: #0369a1;
}

.km-on {
    background: #dcfce7;
    color: #166534;
}

.km-off {
    background: #f1f5f9;
    color: #475569;
}

.km-delete {
    background: #ffe4e6;
    color: #be123c;
}

/* Đồng bộ chuẩn Admin AquaStore */
.km-page{width:100%;max-width:none;min-width:0;margin:0;padding:0;color:#263449}
.km-header h1{font-size:28px;font-weight:750;color:#202b3d}
.km-card{background:#fff;border:1px solid #e1e7ef;border-radius:11px;box-shadow:none}
.km-table-wrap{overflow-x:auto}
.km-table{width:100%;min-width:950px}
.km-table th{background:#f7f9fc;color:#46556d;padding:15px 13px}
.km-table td{padding:16px 13px}
.km-table tbody tr:hover{background:#fafcff}
.km-btn{border-radius:8px}
@media(max-width:767px){.km-header h1{font-size:23px}}
</style>

<div class="km-page">
    @if (session('thanh_cong'))
    <div style="
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        border-radius: 12px;
        padding: 15px 18px;
        margin-bottom: 20px;
        font-size: 16px;
        font-weight: 600;
    ">
        {{ session('thanh_cong') }}
    </div>
@endif
@if (session('loi'))
    <div style="
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
        border-radius: 12px;
        padding: 15px 18px;
        margin-bottom: 20px;
        font-size: 16px;
    ">
        {{ session('loi') }}
    </div>
@endif
    <div class="km-header">
        <div>
            <h1>Quản lý khuyến mãi</h1>
            <p>Quản lý chương trình ưu đãi, banner và điều kiện áp dụng.</p>
        </div>

        <a href="{{ route('quan-ly.khuyen-mai.create') }}" class="km-btn">
    + Thêm khuyến mãi
</a>
    </div>

    <div class="km-card">
        @if ($khuyenMais->isEmpty())
            <div class="km-empty">
                <h3>Chưa có chương trình khuyến mãi</h3>
                <p>Danh sách sẽ xuất hiện tại đây khi admin tạo chương trình đầu tiên.</p>
            </div>
        @else
            <div class="km-table-wrap">
                <table class="km-table">
                    <thead>
                        <tr>
                            <th>Banner</th>
                            <th>Chương trình</th>
                            <th>Loại</th>
                            <th>Mô tả</th>
                            <th>Phạm vi</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($khuyenMais as $khuyenMai)
                            <tr>
                                <td>
                                    @if ($khuyenMai->hinh_anh)
                                        <img
                                            class="km-banner"
                                            src="{{ asset('storage/' . $khuyenMai->hinh_anh) }}"
                                            alt="{{ $khuyenMai->tieu_de }}"
                                        >
                                    @else
                                        <div class="km-no-banner">Chưa có ảnh</div>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $khuyenMai->tieu_de }}</strong>
                                    <div style="font-size: 12px; color: #94a3b8;">
                                        {{ $khuyenMai->ma_khuyen_mai }}
                                    </div>
                                </td>

                                <td>
                                    @switch($khuyenMai->loai_khuyen_mai)
                                        @case('tang_san_pham')
                                            Mua M tặng N sản phẩm
                                            @break
                                        @case('tang_phu_kien')
                                            Mua M tặng N phụ kiện
                                            @break
                                        @case('giam_phan_tram')
                                            Giảm giá X%
                                            @break
                                        @case('mien_phi_ship')
                                            Mua M freeship
                                            @break
                                    @endswitch
                                </td>
<td>
                                    <strong>{{ $khuyenMai->noi_dung }}</strong>
                                    
                                </td>
                                <td>
                                    @switch($khuyenMai->pham_vi)
                                        @case('toan_bo')
                                            Toàn bộ
                                            @break
                                        @case('danh_muc')
                                            Một danh mục
                                            @break
                                        @case('san_pham')
                                            Một sản phẩm
                                            @break
                                    @endswitch
                                </td>

                                <td>
                                    {{ $khuyenMai->ngay_bat_dau->format('d/m/Y') }}
                                    <br>
                                    <span style="color: #94a3b8;">đến</span>
                                    <br>
                                    {{ $khuyenMai->ngay_ket_thuc->format('d/m/Y') }}
                                </td>

<td class="km-actions-cell">
    <div class="km-row-actions">

        {{-- Sửa --}}
        <a
            href="{{ route('quan-ly.khuyen-mai.edit', $khuyenMai) }}"
            class="km-action km-edit"
        >
            Sửa
        </a>

        {{-- Bật hoặc tắt --}}
        <form
            action="{{ route('quan-ly.khuyen-mai.toggle', $khuyenMai) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <button
                type="submit"
                class="km-action {{ $khuyenMai->trang_thai ? 'km-off' : 'km-on' }}"
                onclick="return confirm('Bạn có chắc muốn thay đổi trạng thái chương trình này?')"
            >
                {{ $khuyenMai->trang_thai ? 'Tắt' : 'Bật lại' }}
            </button>
        </form>

        {{-- Xóa --}}
        <form
            action="{{ route('quan-ly.khuyen-mai.destroy', $khuyenMai) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="km-action km-delete"
                onclick="return confirm('Bạn có chắc muốn xóa chương trình này? Thao tác không thể hoàn tác.')"
            >
                Xóa
            </button>
        </form>

    </div>
</td>

                                <td>
                                    @if ($khuyenMai->trang_thai)
                                        <span class="km-badge km-active">Đang bật</span>
                                    @else
                                        <span class="km-badge km-inactive">Đã tắt</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="km-pagination">
                {{ $khuyenMais->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
