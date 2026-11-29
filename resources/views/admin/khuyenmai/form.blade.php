
@php
    $khuyenMai = $khuyenMai ?? null;
    $dangSua = $khuyenMai !== null;

    $giaTri = function ($ten, $macDinh = '') use ($khuyenMai) {
        return old($ten, $khuyenMai?->{$ten} ?? $macDinh);
    };

    $idsDaChon = array_map(
        'intval',
        old('san_pham_ids', $sanPhamIdsDaChon ?? [])
    );

    $dinhDangNgay = function ($ngay) {
        if (!$ngay) {
            return '';
        }

        return \Illuminate\Support\Carbon::parse($ngay)
            ->format('Y-m-d\TH:i');
    };

    $ngayBatDau = old(
        'ngay_bat_dau',
        $dinhDangNgay($khuyenMai?->ngay_bat_dau)
    );

    $ngayKetThuc = old(
        'ngay_ket_thuc',
        $dinhDangNgay($khuyenMai?->ngay_ket_thuc)
    );
@endphp

<style>
    /* Chỉ áp dụng cho form khuyến mãi, không ảnh hưởng sidebar */
    #aquastore-khuyenmai {
        width: 100%;
        min-width: 0;
        color: #1e293b;
        font-size: 14px;
    }

    #aquastore-khuyenmai *,
    #aquastore-khuyenmai *::before,
    #aquastore-khuyenmai *::after {
        box-sizing: border-box;
    }

    #aquastore-khuyenmai .km-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 24px;
    }

    #aquastore-khuyenmai .km-title {
        font-size: 25px;
        font-weight: 750;
        line-height: 1.3;
        margin: 0;
        color: #0f172a;
    }

    #aquastore-khuyenmai .km-subtitle {
        color: #64748b;
        margin: 6px 0 0;
    }

    #aquastore-khuyenmai .km-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        min-width: 0;
    }

    #aquastore-khuyenmai .km-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #edf2f7;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    #aquastore-khuyenmai .km-step {
        width: 29px;
        height: 29px;
        border-radius: 9px;
        background: #eaf2ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }

    #aquastore-khuyenmai .km-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    #aquastore-khuyenmai .km-field {
        min-width: 0;
    }

    #aquastore-khuyenmai .km-full {
        grid-column: 1 / -1;
    }

    #aquastore-khuyenmai .km-label {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #334155;
        margin-bottom: 8px;
    }

    #aquastore-khuyenmai .km-required {
        color: #dc2626;
    }

    #aquastore-khuyenmai .km-input {
        display: block;
        width: 100%;
        min-width: 0;
        max-width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #0f172a;
        padding: 11px 12px;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    #aquastore-khuyenmai .km-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    #aquastore-khuyenmai textarea.km-input {
        min-height: 95px;
        resize: vertical;
    }

    #aquastore-khuyenmai .km-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 7px;
        line-height: 1.5;
    }

    #aquastore-khuyenmai .km-product-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 15px;
    }

    #aquastore-khuyenmai .km-product-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        max-height: 290px;
        overflow-y: auto;
        margin-top: 13px;
    }

    #aquastore-khuyenmai .km-product-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #fff;
        cursor: pointer;
        min-width: 0;
        line-height: 1.5;
    }

    #aquastore-khuyenmai .km-product-item:has(input:checked) {
        border-color: #93c5fd;
        background: #eff6ff;
    }

    #aquastore-khuyenmai .km-product-item input {
        margin-top: 3px;
        accent-color: #2563eb;
        flex-shrink: 0;
    }

    #aquastore-khuyenmai .km-product-item span {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    #aquastore-khuyenmai .km-product-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    #aquastore-khuyenmai .km-count {
        font-size: 13px;
        font-weight: 650;
        color: #2563eb;
    }

    #aquastore-khuyenmai .km-link-button {
        border: none;
        background: transparent;
        color: #2563eb;
        cursor: pointer;
        font-size: 13px;
        font-weight: 650;
        padding: 4px;
    }

    #aquastore-khuyenmai .km-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        padding: 6px 0 20px;
    }

    #aquastore-khuyenmai .km-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
    }

    #aquastore-khuyenmai .km-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    #aquastore-khuyenmai .km-btn-primary:hover {
        background: #1d4ed8;
    }

    #aquastore-khuyenmai .km-btn-secondary {
        background: #fff;
        border-color: #cbd5e1;
        color: #334155;
    }

    #aquastore-khuyenmai .km-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 18px;
    }

    #aquastore-khuyenmai .km-banner {
        max-width: 260px;
        max-height: 130px;
        object-fit: contain;
        display: block;
        margin-top: 12px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
    }

    #aquastore-khuyenmai .km-check-row {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    #aquastore-khuyenmai .km-check-row input {
        accent-color: #2563eb;
        width: 17px;
        height: 17px;
    }

    /* Ẩn chắc chắn, không phụ thuộc Tailwind */
    #aquastore-khuyenmai [hidden] {
        display: none !important;
    }

    @media (max-width: 767px) {
        #aquastore-khuyenmai .km-grid,
        #aquastore-khuyenmai .km-product-list {
            grid-template-columns: 1fr;
        }

        #aquastore-khuyenmai .km-card {
            padding: 16px;
        }

        #aquastore-khuyenmai .km-title {
            font-size: 21px;
        }
    }

/* Đồng bộ chuẩn Admin AquaStore - giữ nguyên JS, tên input và nghiệp vụ */
#aquastore-khuyenmai{width:100%;max-width:none;min-width:0;margin:0;padding:0;color:#263449}
#aquastore-khuyenmai .km-title{font-size:28px;font-weight:750;color:#202b3d}
#aquastore-khuyenmai .km-subtitle{color:#78859a}
#aquastore-khuyenmai .km-card{background:#fff;border:1px solid #e1e7ef;border-radius:11px;box-shadow:none;padding:24px;margin-bottom:20px}
#aquastore-khuyenmai .km-card-title{font-size:19px;color:#263449}
#aquastore-khuyenmai .km-input{min-height:45px;border:1px solid #d4dce7;border-radius:8px;font-size:15px}
#aquastore-khuyenmai .km-input:focus{border-color:#6a9df8;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
#aquastore-khuyenmai .km-btn{border-radius:8px;min-height:44px}
@media(max-width:767px){#aquastore-khuyenmai .km-title{font-size:23px}#aquastore-khuyenmai .km-card{padding:16px}}
</style>

<div id="aquastore-khuyenmai">

    <div class="km-heading">
        <div>
            <h1 class="km-title">
                {{ $dangSua ? 'Chỉnh sửa khuyến mãi' : 'Tạo chương trình khuyến mãi' }}
            </h1>

            <p class="km-subtitle">
                Thiết lập ưu đãi, phạm vi sản phẩm và thời gian áp dụng.
            </p>
        </div>

        <a
            href="{{ route('quan-ly.khuyen-mai.index') }}"
            class="km-btn km-btn-secondary"
        >
            ← Quay lại
        </a>
    </div>

    @if ($errors->any())
        <div class="km-error">
            <strong>Vui lòng kiểm tra thông tin:</strong>

            <ul style="margin: 10px 0 0; padding-left: 20px; list-style: disc;">
                @foreach ($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('loi'))
        <div class="km-error">
            {{ session('loi') }}
        </div>
    @endif

    <form
        method="POST"
        enctype="multipart/form-data"
        action="{{ $dangSua
            ? route('quan-ly.khuyen-mai.update', $khuyenMai)
            : route('quan-ly.khuyen-mai.store') }}"
    >
        @csrf

        @if ($dangSua)
            @method('PUT')
        @endif

        {{-- THÔNG TIN CƠ BẢN --}}
        <section class="km-card">

            <h2 class="km-card-title">
                <span class="km-step">01</span>
                Thông tin chương trình
            </h2>

            <div class="km-grid">

                <div class="km-field">
                    <label class="km-label" for="ma_khuyen_mai">
                        Mã khuyến mãi
                        <span class="km-required">*</span>
                    </label>

                    <input
                        id="ma_khuyen_mai"
                        class="km-input"
                        type="text"
                        name="ma_khuyen_mai"
                        value="{{ $giaTri('ma_khuyen_mai') }}"
                        maxlength="50"
                        placeholder="VD: KM_THANG11"
                        required
                    >
                </div>

                <div class="km-field">
                    <label class="km-label" for="tieu_de">
                        Tên chương trình
                        <span class="km-required">*</span>
                    </label>

                    <input
                        id="tieu_de"
                        class="km-input"
                        type="text"
                        name="tieu_de"
                        value="{{ $giaTri('tieu_de') }}"
                        maxlength="200"
                        placeholder="VD: Mua 10 tặng 1"
                        required
                    >
                </div>

                <div class="km-field km-full">
                    <label class="km-label" for="noi_dung">
                        Nội dung chương trình
                    </label>

                    <textarea
                        id="noi_dung"
                        class="km-input"
                        name="noi_dung"
                        rows="3"
                        placeholder="Mô tả chi tiết chương trình..."
                    >{{ $giaTri('noi_dung') }}</textarea>
                </div>

                <div class="km-field km-full">
                    <label class="km-label" for="hinh_anh">
                        Banner khuyến mãi
                    </label>

                    <input
                        id="hinh_anh"
                        class="km-input"
                        type="file"
                        name="hinh_anh"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <p class="km-hint">
                        Hỗ trợ JPG, PNG, WebP. Tối đa 5 MB.
                    </p>

                    @if ($dangSua && $khuyenMai->hinh_anh)
                        <img
                            class="km-banner"
                            src="{{ asset('storage/' . $khuyenMai->hinh_anh) }}"
                            alt="Banner hiện tại"
                        >
                    @endif
                </div>

            </div>
        </section>

        {{-- CẤU HÌNH --}}
        <section class="km-card">

            <h2 class="km-card-title">
                <span class="km-step">02</span>
                Cấu hình khuyến mãi
            </h2>

            <div class="km-grid">

                <div class="km-field">
                    <label class="km-label" for="loai_khuyen_mai">
                        Loại khuyến mãi
                        <span class="km-required">*</span>
                    </label>

                    <select
                        id="loai_khuyen_mai"
                        name="loai_khuyen_mai"
                        class="km-input"
                        required
                    >
                        @foreach ([
                            'tang_san_pham' => 'Mua M tặng N sản phẩm',
                            'tang_phu_kien' => 'Mua M tặng N phụ kiện',
                            'giam_phan_tram' => 'Giảm theo phần trăm',
                            'mien_phi_ship' => 'Miễn phí giao hàng',
                        ] as $ma => $ten)
                            <option
                                value="{{ $ma }}"
                                @selected($giaTri('loai_khuyen_mai', 'tang_san_pham') === $ma)
                            >
                                {{ $ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="km-field">
                    <label class="km-label" for="pham_vi">
                        Phạm vi áp dụng
                        <span class="km-required">*</span>
                    </label>

                    <select
                        id="pham_vi"
                        name="pham_vi"
                        class="km-input"
                        required
                    >
                        @foreach ([
                            'toan_bo' => 'Toàn bộ sản phẩm',
                            'danh_muc' => 'Theo danh mục',
                            'san_pham' => 'Một sản phẩm',
                            'nhieu_san_pham' => 'Nhiều sản phẩm được chọn',
                        ] as $ma => $ten)
                            <option
                                value="{{ $ma }}"
                                @selected($giaTri('pham_vi', 'toan_bo') === $ma)
                            >
                                {{ $ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- THEO DANH MỤC --}}
                <div class="km-field km-full"
                     id="vung_danh_muc"
                     hidden>

                    <label class="km-label" for="danh_muc_id">
                        Danh mục áp dụng
                    </label>

                    <select
                        id="danh_muc_id"
                        name="danh_muc_id"
                        class="km-input"
                        disabled
                    >
                        <option value="">-- Chọn danh mục --</option>

                        @foreach ($danhMucs as $danhMuc)
                            <option
                                value="{{ $danhMuc->id }}"
                                @selected((string) $giaTri('danh_muc_id') === (string) $danhMuc->id)
                            >
                                {{ $danhMuc->ten_danh_muc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- MỘT SẢN PHẨM --}}
                <div class="km-field km-full"
                     id="vung_san_pham"
                     hidden>

                    <label class="km-label" for="san_pham_id">
                        Chọn một sản phẩm áp dụng
                    </label>

                    <select
                        id="san_pham_id"
                        name="san_pham_id"
                        class="km-input"
                        disabled
                    >
                        <option value="">-- Chọn sản phẩm --</option>

                        @foreach ($sanPhams as $sanPham)
                            <option
                                value="{{ $sanPham->id }}"
                                @selected((string) $giaTri('san_pham_id') === (string) $sanPham->id)
                            >
                                {{ $sanPham->ten_san_pham }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- NHIỀU SẢN PHẨM --}}
                <div class="km-field km-full"
                     id="vung_nhieu_san_pham"
                     hidden>

                    <label class="km-label">
                        Chọn các sản phẩm được áp dụng
                    </label>

                    <div class="km-product-box">

                        <input
                            type="search"
                            id="tim_san_pham"
                            class="km-input"
                            placeholder="Nhập tên sản phẩm để tìm kiếm..."
                        >

                        <div class="km-product-toolbar">
                            <span id="dem_san_pham" class="km-count">
                                Đã chọn 0 sản phẩm
                            </span>

                            <div>
                                <button
                                    type="button"
                                    id="chon_tat_ca"
                                    class="km-link-button"
                                >
                                    Chọn tất cả
                                </button>

                                <button
                                    type="button"
                                    id="bo_chon_tat_ca"
                                    class="km-link-button"
                                >
                                    Bỏ chọn
                                </button>
                            </div>
                        </div>

                        <div class="km-product-list" id="danh_sach_san_pham">

                            @forelse ($sanPhams as $sanPham)
                                <label
                                    class="km-product-item"
                                    data-ten="{{ mb_strtolower($sanPham->ten_san_pham) }}"
                                >
                                    <input
                                        type="checkbox"
                                        name="san_pham_ids[]"
                                        value="{{ $sanPham->id }}"
                                        @checked(in_array((int) $sanPham->id, $idsDaChon))
                                        disabled
                                    >

                                    <span>{{ $sanPham->ten_san_pham }}</span>
                                </label>
                            @empty
                                <p class="km-hint">
                                    Chưa có sản phẩm đang hoạt động.
                                </p>
                            @endforelse

                        </div>

                        <p class="km-hint">
                            Chỉ các sản phẩm được đánh dấu mới thuộc phạm vi
                            áp dụng khuyến mãi.
                        </p>
                    </div>
                </div>

                {{-- M --}}
                <div class="km-field" id="vung_m" hidden>
                    <label class="km-label" for="so_luong_mua">
                        Số lượng cần mua (M)
                    </label>

                    <input
                        id="so_luong_mua"
                        class="km-input"
                        type="number"
                        name="so_luong_mua"
                        min="1"
                        max="100000"
                        value="{{ $giaTri('so_luong_mua') }}"
                    >
                </div>

                {{-- N --}}
                <div class="km-field" id="vung_n" hidden>
                    <label class="km-label" for="so_luong_tang">
                        Số lượng tặng (N)
                    </label>

                    <input
                        id="so_luong_tang"
                        class="km-input"
                        type="number"
                        name="so_luong_tang"
                        min="1"
                        max="100000"
                        value="{{ $giaTri('so_luong_tang') }}"
                    >
                </div>

                {{-- PHẦN TRĂM --}}
                <div class="km-field" id="vung_phan_tram" hidden>
                    <label class="km-label" for="phan_tram_giam">
                        Phần trăm giảm (%)
                    </label>

                    <input
                        id="phan_tram_giam"
                        class="km-input"
                        type="number"
                        name="phan_tram_giam"
                        min="0.01"
                        max="100"
                        step="0.01"
                        value="{{ $giaTri('phan_tram_giam') }}"
                    >
                </div>

                {{-- QUÀ TẶNG --}}
                <div class="km-field km-full"
                     id="vung_qua_tang"
                     hidden>

                    <label class="km-label" for="san_pham_tang_id">
                        Sản phẩm hoặc phụ kiện tặng
                    </label>

                    <select
                        id="san_pham_tang_id"
                        name="san_pham_tang_id"
                        class="km-input"
                    >
                        <option value="">-- Chọn quà tặng --</option>

                        @foreach ($sanPhams as $sanPham)
                            <option
                                value="{{ $sanPham->id }}"
                                @selected((string) $giaTri('san_pham_tang_id') === (string) $sanPham->id)
                            >
                                {{ $sanPham->ten_san_pham }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </section>

        {{-- THỜI GIAN --}}
        <section class="km-card">

            <h2 class="km-card-title">
                <span class="km-step">03</span>
                Thời gian và trạng thái
            </h2>

            <div class="km-grid">

                <div class="km-field">
                    <label class="km-label" for="ngay_bat_dau">
                        Ngày bắt đầu
                        <span class="km-required">*</span>
                    </label>

                    <input
                        id="ngay_bat_dau"
                        class="km-input"
                        type="datetime-local"
                        name="ngay_bat_dau"
                        value="{{ $ngayBatDau }}"
                        required
                    >
                </div>

                <div class="km-field">
                    <label class="km-label" for="ngay_ket_thuc">
                        Ngày kết thúc
                        <span class="km-required">*</span>
                    </label>

                    <input
                        id="ngay_ket_thuc"
                        class="km-input"
                        type="datetime-local"
                        name="ngay_ket_thuc"
                        value="{{ $ngayKetThuc }}"
                        required
                    >
                </div>

                @if (!$dangSua)
                    <div class="km-field km-full">
                        <label class="km-check-row">
                            <input
                                type="checkbox"
                                name="trang_thai"
                                value="1"
                                @checked(old('trang_thai', false))
                            >

                            Kích hoạt chương trình ngay sau khi tạo
                        </label>

                        <p class="km-hint">
                            Khi kích hoạt, chương trình đang bật trước đó
                            sẽ tự động được tắt.
                        </p>
                    </div>
                @endif

            </div>
        </section>

        {{-- NÚT THAO TÁC --}}
        <div class="km-actions">

            <a
                href="{{ route('quan-ly.khuyen-mai.index') }}"
                class="km-btn km-btn-secondary"
            >
                Hủy bỏ
            </a>

            <button type="submit" class="km-btn km-btn-primary">
                {{ $dangSua ? 'Lưu thay đổi' : 'Tạo chương trình' }}
            </button>

        </div>

    </form>
</div>

<script>
(function () {
    function khoiTaoKhuyenMai() {
        const root = document.getElementById('aquastore-khuyenmai');

        if (!root || root.dataset.daKhoiTao === '1') {
            return;
        }

        root.dataset.daKhoiTao = '1';

        const phamVi = root.querySelector('#pham_vi');
        const loai = root.querySelector('#loai_khuyen_mai');

        const tim = root.querySelector('#tim_san_pham');
        const dongSanPham = [
            ...root.querySelectorAll('.km-product-item')
        ];

        const checkbox = [
            ...root.querySelectorAll('input[name="san_pham_ids[]"]')
        ];

        const dem = root.querySelector('#dem_san_pham');

        function hienVung(id, hienThi) {
            const vung = root.querySelector('#' + id);

            if (!vung) {
                return;
            }

            vung.hidden = !hienThi;

            // Chỉ gửi các trường thuộc phạm vi đang chọn.
            vung.querySelectorAll(
                'input[name], select[name], textarea[name]'
            ).forEach(function (truong) {
                truong.disabled = !hienThi;
            });
        }

        function capNhatGiaoDien() {
            const p = phamVi.value;
            const l = loai.value;

            const tangQua = [
                'tang_san_pham',
                'tang_phu_kien'
            ].includes(l);

            // Phạm vi áp dụng
            hienVung('vung_danh_muc', p === 'danh_muc');
            hienVung('vung_san_pham', p === 'san_pham');
            hienVung(
                'vung_nhieu_san_pham',
                p === 'nhieu_san_pham'
            );

            // Loại khuyến mãi
            hienVung(
                'vung_m',
                tangQua || l === 'mien_phi_ship'
            );

            hienVung('vung_n', tangQua);
            hienVung('vung_qua_tang', tangQua);
            hienVung('vung_phan_tram', l === 'giam_phan_tram');
        }

        function demDaChon() {
            const soLuong = checkbox.filter(function (item) {
                return item.checked;
            }).length;

            dem.textContent = 'Đã chọn ' + soLuong + ' sản phẩm';
        }

        function timKiem() {
            const tuKhoa = tim.value
                .trim()
                .toLocaleLowerCase('vi');

            dongSanPham.forEach(function (item) {
                const ten = item.dataset.ten || '';

                item.hidden = !ten.includes(tuKhoa);
            });
        }

        // Chọn tất cả sản phẩm đang hiển thị
        root.querySelector('#chon_tat_ca')
            .addEventListener('click', function () {
                dongSanPham.forEach(function (item) {
                    if (!item.hidden) {
                        const input = item.querySelector(
                            'input[type="checkbox"]'
                        );

                        if (input) {
                            input.checked = true;
                        }
                    }
                });

                demDaChon();
            });

        // Bỏ chọn tất cả sản phẩm
        root.querySelector('#bo_chon_tat_ca')
            .addEventListener('click', function () {
                checkbox.forEach(function (item) {
                    item.checked = false;
                });

                demDaChon();
            });

        phamVi.addEventListener('change', capNhatGiaoDien);
        loai.addEventListener('change', capNhatGiaoDien);
        tim.addEventListener('input', timKiem);

        checkbox.forEach(function (item) {
            item.addEventListener('change', demDaChon);
        });

        capNhatGiaoDien();
        demDaChon();
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            khoiTaoKhuyenMai
        );
    } else {
        khoiTaoKhuyenMai();
    }
})();
</script>
