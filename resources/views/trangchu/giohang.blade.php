@extends('layouts.trangchu')

@section('title', 'Giỏ hàng - Le Gia Phát Water')

@push('styles')
    <style>
        .gh-page {
            padding: 40px 0 75px;
        }

        .gh-heading {
            margin-bottom: 28px;
        }

        .gh-heading h1 {
            margin: 0 0 8px;
            color: #123d63;
            font-size: 32px;
        }

        .gh-heading p,
        .gh-meta,
        .gh-note {
            color: #64748b;
        }

        .gh-heading p {
            margin: 0;
        }

        .gh-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            align-items: start;
            gap: 24px;
        }

        .gh-card {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 28px rgba(15, 76, 120, .05);
        }

        .gh-card-title {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            color: #153b64;
            font-size: 19px;
            font-weight: 700;
        }

        .gh-item {
            display: grid;
            grid-template-columns: 105px minmax(0, 1fr);
            gap: 20px;
            padding: 24px;
            border-bottom: 1px solid #edf2f7;
        }

        .gh-item:last-child {
            border-bottom: 0;
        }

        .gh-image {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 105px;
            height: 105px;
            overflow: hidden;
            border-radius: 12px;
            background: #eaf7ff;
        }

        .gh-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            box-sizing: border-box;
            padding: 8px;
        }

        .gh-placeholder {
            font-size: 48px;
        }

        .gh-item-info {
            min-width: 0;
        }

        .gh-brand {
            color: #0284c7;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .gh-name {
            margin: 7px 0;
            color: #1e293b;
            font-size: 18px;
            line-height: 1.45;
        }

        .gh-meta {
            margin-bottom: 12px;
            font-size: 14px;
        }

        .gh-price {
            color: #e05a32;
            font-size: 18px;
            font-weight: 800;
        }

        .gh-item-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 15px;
            margin-top: 16px;
        }

        .gh-quantity-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }

        .gh-quantity {
            width: 75px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font: inherit;
            text-align: center;
            box-sizing: border-box;
        }

        .gh-quantity:focus {
            outline: 2px solid #7dd3fc;
            outline-offset: 1px;
        }

        .gh-update,
        .gh-delete {
            padding: 10px 14px;
            border-radius: 9px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .gh-update {
            border: 0;
            background: #e0f2fe;
            color: #0369a1;
        }

        .gh-update:hover {
            background: #bae6fd;
        }

        .gh-delete {
            border: 1px solid #fecdd3;
            background: #fff1f2;
            color: #be123c;
        }

        .gh-delete:hover {
            background: #ffe4e6;
        }

        .gh-line-total {
            color: #123d63;
            font-size: 18px;
            font-weight: 800;
        }

        .gh-vo-box { margin: 22px 24px; padding: 20px; border: 1px solid #bae6fd; border-radius: 14px; background: #f0f9ff; }
        .gh-vo-box h3 { margin: 0 0 8px; color: #123d63; font-size: 18px; }
        .gh-vo-box p { color: #64748b; font-size: 14px; line-height: 1.6; }
        .gh-vo-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid #dbeafe; }
        .gh-vo-row label { color: #153b64; font-weight: 700; }
        .gh-vo-row small { display: block; color: #64748b; font-weight: 400; }
        .gh-vo-input { width: 85px; padding: 10px; border: 1px solid #94a3b8; border-radius: 9px; font: inherit; }
        .gh-vo-submit { margin-top: 15px; padding: 11px 17px; border: 0; border-radius: 9px; background: #0874b9; color: #fff; font-weight: 700; cursor: pointer; }
        .gh-gift-item {
            background: #f0fdf4;
            border-top: 2px dashed #86efac;
        }

        .gh-gift-label {
            display: inline-block;
            margin-bottom: 8px;
            padding: 5px 10px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
            font-weight: 800;
        }

        .gh-gift-price {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 8px;
        }

        .gh-gift-price del,
        .gh-summary-gift-price del,
        .gh-summary-before del {
            color: #94a3b8;
        }

        .gh-gift-price strong,
        .gh-gift-count,
        .gh-summary-gift-price strong {
            color: #15803d;
        }

        .gh-gift-count {
            margin-top: 10px;
            font-size: 15px;
            font-weight: 700;
        }

        .gh-summary {
            padding: 24px;
        }

        .gh-summary-product {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .gh-summary-product-info {
            min-width: 0;
            flex: 1;
        }

        .gh-summary-product-info strong {
            display: block;
            color: #1e3a5f;
            font-size: 14px;
            line-height: 1.5;
        }

        .gh-summary-product-info small {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        .gh-summary-product-price {
            color: #153b64;
            font-size: 15px;
            white-space: nowrap;
        }

        .gh-summary-gift {
            margin: 10px -12px;
            padding: 14px 12px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
        }

        .gh-summary-gift .gh-summary-product-info strong {
            color: #166534;
        }

        .gh-summary-gift-price {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            white-space: nowrap;
        }

        .gh-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            color: #475569;
            font-size: 15px;
        }

        .gh-summary-shipping {
            margin-top: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .gh-summary-before {
            margin-top: 18px;
        }

        .gh-summary-before del {
            text-align: right;
            font-size: 14px;
        }

        .gh-summary-final {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            color: #123d63;
            font-size: 17px;
            font-weight: 800;
        }

        .gh-summary-final strong {
            color: #e05a32;
            font-size: 23px;
            text-align: right;
        }

        .gh-summary-final small {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
        }

        .gh-note {
            margin: 12px 0 0;
            font-size: 12px;
            line-height: 1.6;
        }

        .gh-checkout {
            display: block;
            width: 100%;
            margin-top: 24px;
            padding: 15px;
            border: 0;
            border-radius: 11px;
            background: #0284c7;
            color: #fff;
            font: inherit;
            font-size: 17px;
            font-weight: 700;
        }

        .gh-checkout:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .gh-continue {
            display: block;
            margin-top: 17px;
            color: #0284c7;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }

        .gh-continue:hover {
            text-decoration: underline;
        }

        .gh-alert {
            margin-bottom: 20px;
            padding: 15px 18px;
            border-radius: 12px;
        }

        .gh-alert-success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }

        .gh-alert-error {
            border: 1px solid #fecdd3;
            background: #fff1f2;
            color: #9f1239;
        }

        .gh-empty {
            padding: 60px 24px;
            text-align: center;
        }

        .gh-empty-icon {
            font-size: 70px;
        }

        .gh-empty h2 {
            color: #153b64;
        }

        .gh-empty p {
            color: #64748b;
        }

        .gh-empty-link {
            display: inline-block;
            margin-top: 14px;
            padding: 13px 20px;
            border-radius: 10px;
            background: #0284c7;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }

        .gh-empty-link:hover {
            background: #0369a1;
        }

        @media (max-width: 950px) {
            .gh-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .gh-page {
                padding-top: 25px;
            }

            .gh-heading h1 {
                font-size: 27px;
            }

            .gh-item {
                grid-template-columns: 80px minmax(0, 1fr);
                gap: 13px;
                padding: 16px;
            }

            .gh-image {
                width: 80px;
                height: 80px;
            }

            .gh-name {
                font-size: 16px;
            }

            .gh-line-total {
                font-size: 16px;
            }

            .gh-summary-final strong {
                font-size: 20px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $quaTang = $ketQuaKhuyenMai['san_pham_tang'];
        $soLuongTang = (int) $ketQuaKhuyenMai['so_luong_qua_tang'];
        $coQuaTang = $quaTang && $soLuongTang > 0;
        $giaTriQuaTang = $coQuaTang ? (float) $quaTang->gia_ban * $soLuongTang : 0;
        $tongTruocKhuyenMai = (float) $tongTien + $giaTriQuaTang;
        $tongSauKhuyenMai = (float) $ketQuaKhuyenMai['tong_tien_sau_giam'];
        $mienPhiShip = (bool) $ketQuaKhuyenMai['duoc_mien_phi_ship'];
        $phiShipPhaiTra = $mienPhiShip ? 0 : ($phiGiaoHang === null ? null : max(0, (float) $phiGiaoHang));
        $tongTienCocVo = (float) ($tongTienCocVo ?? 0);
        $tongThanhToan = $phiShipPhaiTra === null ? null : $tongSauKhuyenMai + $tongTienCocVo + $phiShipPhaiTra;
    @endphp

    @if (!empty($ketQuaKhuyenMai['san_pham_thieu_kho']))
        <div class="alert alert-danger mb-3">
            <strong>Một số sản phẩm không đủ tồn kho:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($ketQuaKhuyenMai['san_pham_thieu_kho'] as $item)
                    <li>
                        {{ $item['ten_san_pham'] }}:
                        bạn chọn {{ $item['so_luong_mua'] }},
                        hiện chỉ còn {{ $item['so_luong_kha_dung'] }}.
                    </li>
                @endforeach
            </ul>

            Vui lòng điều chỉnh số lượng trước khi đặt hàng.
        </div>
    @endif

    @if (!empty($ketQuaKhuyenMai['thong_bao_qua_tang']))
        <div class="alert alert-warning mb-3">
            {{ $ketQuaKhuyenMai['thong_bao_qua_tang'] }}
        </div>
    @endif

    <div class="container gh-page">
        <div class="gh-heading">
            <h1>🛒 Giỏ hàng của bạn</h1>
            <p>Kiểm tra sản phẩm và số lượng trước khi đặt hàng.</p>
        </div>

        @if (session('thanh_cong'))
            <div class="gh-alert gh-alert-success" role="status">{{ session('thanh_cong') }}</div>
        @endif
        @if (session('loi'))
            <div class="gh-alert gh-alert-error" role="alert">{{ session('loi') }}</div>
        @endif
        @if ($errors->any())
            <div class="gh-alert gh-alert-error" role="alert">
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        @if (count($danhSach) > 0)
            <div class="gh-layout">
                {{-- Danh sách sản phẩm mua --}}
                <div class="gh-card">
                    <div class="gh-card-title">Sản phẩm trong giỏ ({{ count($danhSach) }})</div>
                    @foreach ($danhSach as $item)
                        @php
                            $sanPham = $item['san_pham'];
                        @endphp
                        <div class="gh-item">
                            <div class="gh-image">
                                @if ($sanPham->hinh_anh)
                                    <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}" alt="{{ $sanPham->ten_san_pham }}">
                                @else
                                    <span class="gh-placeholder" aria-hidden="true">💧</span>
                                @endif
                            </div>
                            <div class="gh-item-info">
                                <span class="gh-brand">{{ $sanPham->thuong_hieu }}</span>
                                <h3 class="gh-name">{{ $sanPham->ten_san_pham }}</h3>
                                <div class="gh-meta">Dung tích: {{ $sanPham->dung_tich }} · {{ $sanPham->don_vi_tinh }}</div>
                                <div class="gh-price">{{ number_format($item['don_gia'], 0, ',', '.') }}đ</div>
                                <div class="gh-item-bottom">
                                    <form action="{{ route('gio-hang.cap-nhat', $sanPham->id) }}" method="POST"
                                        class="gh-quantity-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="so_luong" value="{{ $item['so_luong'] }}" min="1" max="100"
                                            class="gh-quantity" aria-label="Số lượng {{ $sanPham->ten_san_pham }}" required>
                                        <button type="submit" class="gh-update">Cập nhật</button>
                                    </form>
                                    <form action="{{ route('gio-hang.xoa', $sanPham->id) }}" method="POST"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gh-delete">Xóa</button>
                                    </form>
                                    <strong class="gh-line-total">{{ number_format($item['thanh_tien'], 0, ',', '.') }}đ</strong>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Khai báo vỏ bình đổi theo thương hiệu --}}
                    @if (!empty($nhomVoBinh))
                        <div class="gh-vo-box">
                            <h3>♻️ Đổi vỏ bình theo thương hiệu</h3>
                            <p>Chỉ nhận vỏ cùng thương hiệu, có thể khác dung tích. Bình khuyến mãi được tặng cũng cần đổi vỏ hoặc đặt cọc. Số vỏ khai báo sẽ được xác nhận khi giao hàng.</p>
                            <form action="{{ route('gio-hang.cap-nhat-vo') }}" method="POST">
                                @csrf
                                @foreach ($nhomVoBinh as $ma => $nhom)
                                    <div class="gh-vo-row">
                                        <label for="vo-{{ $ma }}">
                                            {{ $nhom['thuong_hieu'] }}
                                            <small>Cần {{ $nhom['so_binh'] }} vỏ (gồm cả quà tặng nếu có) · Cần cọc {{ $nhom['so_vo_coc'] }} vỏ</small>
                                        </label>
                                        <div>
                                            <input class="gh-vo-input" type="number" id="vo-{{ $ma }}"
                                                name="vo_doi[{{ $ma }}]" value="{{ $nhom['so_vo_doi'] }}"
                                                min="0" max="{{ $nhom['so_binh'] }}" required
                                                aria-label="Số vỏ {{ $nhom['thuong_hieu'] }} trả lại">
                                            <small>Vỏ trả lại</small>
                                        </div>
                                        <strong>{{ number_format($nhom['tien_coc'], 0, ',', '.') }}đ cọc</strong>
                                    </div>
                                @endforeach
                                <button class="gh-vo-submit" type="submit">Cập nhật vỏ đổi</button>
                            </form>
                        </div>
                    @endif

                    {{-- Quà tặng hiển thị đúng một lần, ngoài vòng lặp sản phẩm mua --}}
                    @if ($coQuaTang)
                        <div class="gh-item gh-gift-item">
                            <div class="gh-image">
                                @if ($quaTang->hinh_anh)
                                    <img src="{{ asset('storage/' . $quaTang->hinh_anh) }}" alt="{{ $quaTang->ten_san_pham }}">
                                @else
                                    <span class="gh-placeholder" aria-hidden="true">🎁</span>
                                @endif
                            </div>
                            <div class="gh-item-info">
                                <span class="gh-gift-label">🎁 QUÀ TẶNG KHUYẾN MÃI</span>
                                <div class="gh-brand">{{ $quaTang->thuong_hieu }}</div>
                                <h3 class="gh-name">{{ $quaTang->ten_san_pham }}</h3>
                                <div class="gh-meta">Dung tích: {{ $quaTang->dung_tich }} · {{ $quaTang->don_vi_tinh }}</div>
                                <div class="gh-gift-price">
                                    <del>{{ number_format($quaTang->gia_ban, 0, ',', '.') }}đ</del>
                                    <strong>MIỄN PHÍ</strong>
                                </div>
                                <div class="gh-gift-count">Số lượng tặng: {{ $soLuongTang }}</div>
                                <strong class="gh-line-total gh-gift-count">Thành tiền: 0đ</strong>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Tóm tắt đơn hàng: không lặp khối thông báo quà tặng --}}
                <div class="gh-card">
                    <div class="gh-card-title">Tóm tắt đơn hàng</div>
                    <div class="gh-summary">
                        @foreach ($danhSach as $item)
                            <div class="gh-summary-product">
                                <div class="gh-summary-product-info">
                                    <strong>{{ $item['san_pham']->ten_san_pham }}</strong>
                                    <small>{{ number_format($item['don_gia'], 0, ',', '.') }}đ × {{ $item['so_luong'] }}</small>
                                </div>
                                <strong
                                    class="gh-summary-product-price">{{ number_format($item['thanh_tien'], 0, ',', '.') }}đ</strong>
                            </div>
                        @endforeach

                        @if ($coQuaTang)
                            <div class="gh-summary-product gh-summary-gift">
                                <div class="gh-summary-product-info">
                                    <strong>🎁 {{ $quaTang->ten_san_pham }}</strong>
                                    <small>Quà tặng × {{ $soLuongTang }}</small>
                                </div>
                                <div class="gh-summary-gift-price">
                                    <del>{{ number_format($giaTriQuaTang, 0, ',', '.') }}đ</del>
                                    <strong>0đ</strong>
                                </div>
                            </div>
                        @endif

                        @if (!empty($nhomVoBinh))
                            <div class="gh-summary-row" style="margin-top:18px">
                                <span>Tiền cọc vỏ bình (dự kiến)</span>
                                <strong>{{ number_format($tongTienCocVo, 0, ',', '.') }}đ</strong>
                            </div>
                        @endif

                        <div class="gh-summary-row gh-summary-shipping">
                            <span>Phí giao hàng</span>
                            @if ($mienPhiShip)
                                <strong style="color:#15803d">Miễn phí</strong>
                            @elseif ($phiShipPhaiTra !== null)
                                <strong>{{ number_format($phiShipPhaiTra, 0, ',', '.') }}đ</strong>
                            @else
                                <span>Chưa xác định</span>
                            @endif
                        </div>

                        <div class="gh-summary-row gh-summary-before">
                            <span>Tổng trước khuyến mãi</span>
                            <del>
                                {{ number_format($tongTruocKhuyenMai + ($phiShipPhaiTra ?? 0), 0, ',', '.') }}đ
                                @if ($phiShipPhaiTra === null)
                                    + phí ship
                                @endif
                            </del>
                        </div>

                        <div class="gh-summary-final">
                            <span>Tổng thanh toán</span>
                            <strong>
                                {{ number_format($tongThanhToan ?? ($tongSauKhuyenMai + $tongTienCocVo), 0, ',', '.') }}đ
                                @if ($tongThanhToan === null)
                                    <small>+ phí ship</small>
                                @endif
                            </strong>
                        </div>

                        @if ($phiShipPhaiTra === null)
                            <p class="gh-note">Phí giao hàng sẽ được xác định khi đặt hàng.</p>
                        @endif
                        <p class="gh-note">Đã tính tiền cọc vỏ dự kiến (nếu có). Số vỏ thực nhận sẽ được xác nhận khi giao hàng.</p>
                        <a href="{{ route('thanh-toan.index') }}" class="gh-checkout" style="display:block;text-align:center;text-decoration:none;">Tiến hành đặt hàng</a>
                        <a href="{{ url('/') }}" class="gh-continue">← Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>
        @else
            <div class="gh-card gh-empty">
                <div class="gh-empty-icon">🛒</div>
                <h2>Giỏ hàng của bạn đang trống</h2>
                <p>Hãy khám phá các sản phẩm nước uống và thêm sản phẩm yêu thích vào giỏ hàng.</p>
                <a href="{{ url('/san-pham') }}" class="gh-empty-link">Khám phá sản phẩm</a>
            </div>
        @endif
    </div>
@endsection