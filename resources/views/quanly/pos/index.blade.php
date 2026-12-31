@extends('layouts.admin')

@section('content')

    <style>
        #pos-app {
            --ink: #14213a;
            --muted: #718096;
            --line: #e5eaf1;
            --blue: #2563eb;
            --soft: #f4f7fb;
            color: var(--ink);
            font-family: inherit
        }

        #pos-app * {
            box-sizing: border-box
        }

        #pos-app .pos-shell {
            padding: 22px 24px 34px;
            max-width: 1800px;
            margin: auto
        }

        #pos-app .pos-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px
        }

        #pos-app .pos-eyebrow {
            font-size: 11px;
            letter-spacing: .14em;
            text-transform: uppercase;
            font-weight: 800;
            color: #2563eb;
            margin-bottom: 5px
        }

        #pos-app .pos-title {
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.045em;
            color: #12213b
        }

        #pos-app .pos-subtitle {
            color: #77849a;
            font-size: 13px;
            margin-top: 6px
        }

        #pos-app .pos-date {
            border: 1px solid #e3e9f2;
            background: white;
            padding: 10px 14px;
            border-radius: 12px;
            color: #52627a;
            font-weight: 650;
            font-size: 12px;
            white-space: nowrap
        }

        #pos-app .pos-layout {
            display: grid;
            grid-template-columns: minmax(250px, .95fr) minmax(370px, 1.45fr) minmax(290px, 1fr);
            gap: 16px;
            align-items: start
        }

        #pos-app .pos-panel {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 17px;
            box-shadow: 0 5px 24px rgba(23, 42, 75, .045);
            overflow: hidden;
        }

        #pos-app .pos-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 19px 15px;
            border-bottom: 1px solid #edf0f5
        }

        #pos-app .pos-heading-title {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.025em
        }

        #pos-app .pos-heading-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #eef4ff;
            color: #2563eb;
            font-size: 17px;
            flex-shrink: 0
        }

        #pos-app .pos-heading-left {
            display: flex;
            align-items: center;
            gap: 10px
        }

        #pos-app .pos-count {
            background: #edf4ff;
            color: #2756a4;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 750
        }

        #pos-app .pos-input {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #dfe6f0;
            border-radius: 10px;
            background: #fff;
            color: #26344c;
            font-size: 13px;
            outline: 0;
            transition: border-color .15s, box-shadow .15s
        }

        #pos-app .pos-input:focus {
            border-color: #5489f3;
            box-shadow: 0 0 0 3px #e9f1ff
        }

        #pos-app .pos-input[readonly] {
            background: #f8fafc;
            color: #718096
        }

        #pos-app .pos-label {
            display: block;
            font-size: 12px;
            font-weight: 750;
            color: #53627a;
            margin-bottom: 7px
        }

        #pos-app .pos-search {
            padding: 16px 17px 10px
        }

        #pos-app .pos-products {
            max-height: 650px;
            overflow: auto;
            padding: 0 9px 12px
        }

        #pos-app .pos-product {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 10px;
            border-bottom: 1px solid #f0f3f7
        }

        #pos-app .pos-product:hover {
            background: #f8faff;
            border-radius: 10px
        }

        #pos-app .pos-product-name {
            font-size: 13px;
            font-weight: 750;
            line-height: 1.45;
            color: #25324b;
            overflow-wrap: anywhere
        }

        #pos-app .pos-product-meta {
            font-size: 11px;
            color: #8290a5;
            margin-top: 4px
        }

        #pos-app .pos-product-price {
            font-size: 15px;
            color: #1d4ed8;
            font-weight: 850;
            margin-top: 6px
        }

        #pos-app .pos-tag {
            display: inline-block;
            font-size: 10px;
            font-weight: 750;
            border-radius: 6px;
            padding: 3px 6px;
            margin-top: 6px;
            background: #fff3e8;
            color: #b85b12
        }

        #pos-app .pos-button {
            border: 0;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: background .15s, transform .15s
        }

        #pos-app .pos-button:hover:not(:disabled) {
            transform: translateY(-1px)
        }

        #pos-app .pos-add {
            background: #eaf1ff;
            color: #215bd5;
            white-space: nowrap
        }

        #pos-app .pos-add:hover {
            background: #dce8ff
        }

        #pos-app .pos-table-wrap {
            overflow-x: auto;
            min-height: 310px
        }

        #pos-app .pos-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 520px
        }

        #pos-app .pos-table th {
            background: #f8fafc;
            color: #7a8799;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .045em;
            text-align: left;
            padding: 13px 9px;
            border-bottom: 1px solid #e9eef5
        }

        #pos-app .pos-table td {
            padding: 13px 9px;
            border-bottom: 1px solid #f0f3f8;
            vertical-align: middle;
            font-size: 12px
        }

        #pos-app .pos-table input {
            width: 100%;
            min-width: 0;
            text-align: right;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 6px;
            background: #fff;
            font-size: 12px
        }

        #pos-app .pos-table input:read-only {
            background: #f8fafc;
            color: #64748b
        }

        #pos-app .pos-cart-bottom {
            background: #fbfcfe;
            border-top: 1px solid #edf1f6;
            padding: 18px 20px
        }

        #pos-app .pos-cart-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 13px;
            font-weight: 750
        }

        #pos-app .pos-cart-total strong {
            font-size: 21px;
            color: #1e4fd3
        }

        #pos-app .pos-checkout-body {
            padding: 18px 19px 20px
        }

        #pos-app .pos-field {
            margin-bottom: 17px
        }

        #pos-app .pos-field-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 7px
        }

        #pos-app .pos-field-top .pos-label {
            margin: 0
        }

        #pos-app .pos-link {
            font-size: 12px;
            font-weight: 800;
            color: #2563eb;
            background: none;
            border: 0;
            cursor: pointer
        }

        #pos-app .pos-help {
            font-size: 11px;
            color: #8290a5;
            margin-top: 7px;
            line-height: 1.5
        }

        #pos-app .pos-total-box {
            background: linear-gradient(125deg, #1c4fce, #3278f0);
            padding: 19px;
            border-radius: 13px;
            color: white;
            margin: 16px 0
        }

        #pos-app .pos-total-caption {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            color: #dce9ff
        }

        #pos-app .pos-total-value {
            font-size: 30px;
            line-height: 1.3;
            font-weight: 850;
            letter-spacing: -.035em;
            overflow-wrap: anywhere;
            margin-top: 4px
        }

        #pos-app .pos-summary-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #65748c;
            margin: 12px 0
        }

        #pos-app .pos-summary-line strong {
            color: #27374f
        }

        #pos-app .pos-divider {
            height: 1px;
            background: #edf0f5;
            margin: 18px 0
        }

        #pos-app .pos-debt {
            background: #fff8eb;
            border: 1px solid #f5e2ba;
            border-radius: 10px;
            padding: 13px;
            margin-bottom: 15px
        }

        #pos-app .pos-option-panel {
            border: 1px solid #e6ebf3;
            border-radius: 11px;
            padding: 12px;
            margin: 15px 0
        }

        #pos-app .pos-option-panel summary {
            cursor: pointer;
            font-weight: 750;
            font-size: 12px;
            color: #53647c
        }

        #pos-app .pos-option-panel[open] summary {
            margin-bottom: 14px
        }

        #pos-app .pos-note {
            font-size: 11px;
            line-height: 1.55;
            color: #8390a4
        }

        #pos-app .pos-actions {
            display: flex;
            gap: 9px;
            margin-top: 17px
        }

        #pos-app .pos-reset {
            background: #f0f3f8;
            color: #52627a
        }

        #pos-app .pos-submit {
            background: #2563eb;
            color: white;
            flex: 1;
            font-size: 13px
        }

        #pos-app .pos-submit:hover:not(:disabled) {
            background: #174dc5
        }

        #pos-app .pos-submit:disabled {
            background: #c6d0e0;
            color: #fff;
            cursor: not-allowed;
            transform: none
        }

        #pos-app .pos-alert {
            font-size: 12px;
            line-height: 1.6;
            white-space: pre-line;
            margin: 10px 0
        }

        #pos-app .pos-empty {
            padding: 72px 16px;
            text-align: center;
            color: #9aa5b5;
            font-size: 12px
        }

        #pos-app .pos-empty-mark {
            font-size: 30px;
            display: block;
            margin-bottom: 12px
        }

        #pos-app .hidden {
            display: none !important
        }

        #pos-modal-khach {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(12, 24, 44, .62);
            padding: 20px;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(3px)
        }

        #pos-modal-khach.flex {
            display: flex !important
        }

        #pos-modal-khach.hidden {
            display: none !important
        }

        #pos-modal-khach .pos-dialog {
            background: #fff;
            border-radius: 18px;
            width: min(100%, 510px);
            max-height: 90vh;
            overflow: auto;
            box-shadow: 0 25px 90px rgba(0, 0, 0, .24)
        }

        #pos-modal-khach .pos-dialog-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid #edf0f5
        }

        #pos-modal-khach .pos-dialog-head h2 {
            font-size: 19px;
            font-weight: 800;
            color: #182941
        }

        #pos-modal-khach .pos-close {
            background: #f3f6fa;
            border: 0;
            border-radius: 9px;
            width: 33px;
            height: 33px;
            font-size: 23px;
            cursor: pointer;
            color: #62748c
        }

        #pos-modal-khach .pos-dialog-body {
            padding: 23px 24px
        }

        #pos-modal-khach .pos-field {
            margin-bottom: 17px
        }

        #pos-modal-khach .pos-label {
            display: block;
            font-size: 12px;
            font-weight: 750;
            color: #53627a;
            margin-bottom: 7px
        }

        #pos-modal-khach .pos-input {
            display: block;
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dfe6f0;
            border-radius: 10px;
            background: white;
            font-size: 13px;
            outline: 0
        }

        #pos-modal-khach .pos-input:focus {
            border-color: #5489f3;
            box-shadow: 0 0 0 3px #e9f1ff
        }

        #pos-modal-khach .pos-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 16px;
            border-top: 1px solid #edf0f5
        }

        #pos-modal-khach .pos-button {
            border: 0;
            border-radius: 9px;
            padding: 11px 16px;
            font-weight: 750;
            cursor: pointer
        }

        #pos-modal-khach .pos-cancel {
            background: #edf1f6;
            color: #4c5c70
        }

        #pos-modal-khach .pos-save {
            background: #2563eb;
            color: #fff
        }

        #pos-modal-khach .pos-error {
            background: #fff1f1;
            color: #b91c1c;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 14px;
            font-size: 12px;
            white-space: pre-line
        }

        #pos-modal-khach .hidden {
            display: none !important
        }

        @media(max-width:1380px) {
            #pos-app .pos-layout {
                grid-template-columns: minmax(230px, .9fr) minmax(340px, 1.3fr)
            }

            #pos-app .pos-invoice {
                grid-column: 1/-1
            }

            #pos-app .pos-checkout-body {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0 24px
            }

            #pos-app .pos-checkout-body>.pos-total-box,
            #pos-app .pos-checkout-body>.pos-actions,
            #pos-app .pos-checkout-body>.pos-note,
            #pos-app .pos-checkout-body>.pos-divider {
                grid-column: 1/-1
            }
        }

        @media(max-width:780px) {
            #pos-app .pos-shell {
                padding: 15px
            }

            #pos-app .pos-layout {
                grid-template-columns: 1fr
            }

            #pos-app .pos-invoice {
                grid-column: auto
            }

            #pos-app .pos-checkout-body {
                display: block
            }

            #pos-app .pos-title {
                font-size: 22px
            }

            #pos-app .pos-date {
                display: none
            }

            #pos-app .pos-products {
                max-height: 330px
            }
        }
    </style>


    <div id="pos-app" style="background:#f5f7fb;min-height:100vh">
        <div class="pos-shell">
            <header class="pos-top">
                <div>
                    <div class="pos-eyebrow">Lê Gia Phát Water / Quản lý bán hàng</div>
                    <h1 class="pos-title">Bán hàng tại quầy</h1>
                    <p class="pos-subtitle">Tạo đơn hàng, đổi vỏ bình và thu tiền nhanh chóng</p>
                </div>
                <div class="pos-date">📅 {{ now()->format('d/m/Y') }}</div>
            </header>
            <div class="pos-layout">
                <section class="pos-panel">
                    <div class="pos-heading">
                        <div class="pos-heading-left"><span class="pos-heading-icon">▦</span><span
                                class="pos-heading-title">Sản phẩm</span></div><span
                            class="pos-count">{{ $sanPhams->count() }} mặt hàng</span>
                    </div>
                    <div class="pos-search"><input id="tim-san-pham" type="search" class="pos-input"
                            placeholder="⌕  Tìm sản phẩm, mã, thương hiệu..."></div>
                    <div id="danh-sach-san-pham" class="pos-products">
                        @forelse($sanPhams as $sp)
                            <div class="pos-product"
                                data-search="{{ mb_strtolower($sp->ten_san_pham . ' ' . $sp->ma_san_pham . ' ' . $sp->thuong_hieu) }}">
                                <div style="min-width:0;flex:1">
                                    <div class="pos-product-name">{{ $sp->ten_san_pham }}</div>
                                    <div class="pos-product-meta">{{ $sp->ma_san_pham }} · {{ $sp->don_vi_tinh }}</div>
                                    <div class="pos-product-price">{{ number_format($sp->gia_ban, 0, ',', '.') }}đ</div>
                                    @if($sp->co_vo_binh)<span class="pos-tag">Có vỏ bình · {{ $sp->thuong_hieu }}</span>@endif
                                </div>
                                <button type="button" class="pos-button pos-add them-san-pham" data-id="{{ $sp->id }}"
                                    data-ten="{{ $sp->ten_san_pham }}" data-ma="{{ $sp->ma_san_pham }}"
                                    data-donvi="{{ $sp->don_vi_tinh }}" data-gia="{{ $sp->gia_ban }}"
                                    data-co-vo="{{ $sp->co_vo_binh ? 1 : 0 }}" data-thuong-hieu="{{ $sp->thuong_hieu }}"
                                    data-tien-coc="{{ $sp->tien_coc_vo ?? 0 }}">+ Thêm</button>
                            </div>
                        @empty <div class="pos-empty">Chưa có sản phẩm đang kinh doanh.</div> @endforelse
                    </div>
                </section>
                <section class="pos-panel">
                    <div class="pos-heading">
                        <div class="pos-heading-left"><span class="pos-heading-icon">▤</span><span
                                class="pos-heading-title">Giỏ hàng</span></div><span id="so-dong-hang" class="pos-count">0
                            sản phẩm</span>
                    </div>
                    <div class="pos-table-wrap">
                        <table class="pos-table">
                            <thead>
                                <tr>
                                    <th style="width:26px">#</th>
                                    <th>Sản phẩm</th>
                                    <th style="width:62px">SL</th>
                                    <th style="width:91px">Đơn giá</th>
                                    <th style="width:100px;text-align:right">Thành tiền</th>
                                    <th style="width:30px"></th>
                                </tr>
                            </thead>
                            <tbody id="bang-hang">
                                <tr>
                                    <td colspan="6">
                                        <div class="pos-empty"><span class="pos-empty-mark">🛒</span>Chọn sản phẩm bên trái
                                            để bắt đầu</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pos-cart-bottom">
                        <div class="pos-cart-total"><span>Tổng tiền hàng</span><strong id="tong-tien-giua">0đ</strong></div>
                        <p class="pos-note" style="margin-top:7px">Đơn giá được lấy từ hệ thống, không chỉnh trực tiếp tại
                            POS.</p>
                    </div>
                </section>
                <section class="pos-panel pos-invoice">
                    <div class="pos-heading">
                        <div class="pos-heading-left"><span class="pos-heading-icon">▣</span><span
                                class="pos-heading-title">Thanh toán</span></div><span class="pos-count">Tại quầy</span>
                    </div>
                    <div class="pos-checkout-body">
                        <div class="pos-field">
                            <div class="pos-field-top"><label for="pos-khach-hang" class="pos-label">Khách
                                    hàng</label><button id="pos-them-khach" type="button" class="pos-link">+ Thêm
                                    khách</button></div>
                            <select id="pos-khach-hang" name="khach_hang_id" class="pos-input">
                                <option value="" data-loai="le">-- Chọn khách hàng --</option>
                                @foreach($khachHangs as $khachHang)
                                    <option value="{{ $khachHang->id }}"
                                        data-loai="{{ $khachHang->laKhachSi() ? 'si' : 'le' }}">{{ $khachHang->name }}
                                        {{ $khachHang->laKhachSi() ? '(Sỉ)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="pos-loai-khach" class="pos-help">Khách thường - Thanh toán đủ</p>
                        </div>
                        <div class="pos-field">
                            <div class="pos-field-top">
                                <label for="giam-gia" class="pos-label">Giảm giá đơn hàng (đ)</label>
                                <div id="pos-nut-giam-si" class="hidden" style="display:flex;gap:6px">
                                    <button type="button" class="pos-link" data-giam-pt="10">-10%</button>
                                    <button type="button" class="pos-link" data-giam-pt="20">-20%</button>
                                    <button type="button" class="pos-link" data-giam-pt="0" style="color:#64748b">Bỏ
                                        giảm</button>
                                </div>
                            </div>
                            <input id="giam-gia" type="number" min="0" step="1000" value="0" class="pos-input" readonly>
                            <p id="pos-ghi-chu-giam" class="pos-help">Chỉ khách sỉ mới được giảm giá trên đơn hàng.</p>
                        </div>
                        <div class="pos-total-box">
                            <div class="pos-total-caption">TỔNG THANH TOÁN</div>
                            <div id="khach-can-tra" class="pos-total-value">0đ</div>
                            <input id="pos-tong-thanh-toan" type="hidden" value="0">
                        </div>
                        <div class="pos-summary-line"><span>Tiền cọc vỏ phát sinh</span><strong
                                id="pos-tong-coc">0đ</strong></div>
                        <div class="pos-divider"></div>
                        <div class="pos-field">
                            <label for="pos-phuong-thuc" class="pos-label">Phương thức thanh toán</label>
                            <select id="pos-phuong-thuc" class="pos-input">
                                <option value="cod">Tiền mặt tại quầy</option>
                                <option value="chuyen_khoan" disabled>Chuyển khoản (chưa hỗ trợ)</option>
                            </select>
                        </div>
                        <div id="pos-khu-vuc-thanh-toan-truoc" class="pos-field hidden">
                            <label for="pos-thanh-toan-truoc" class="pos-label">Khách sỉ thanh toán trước (đ)</label>
                            <input id="pos-thanh-toan-truoc" type="number" min="0" value="0" class="pos-input">
                        </div>
                        <div id="pos-khu-vuc-tien-khach-dua" class="pos-field">
                            <label for="pos-tien-khach-dua" class="pos-label" >Tiền khách đưa (đ)</label>
                            <input id="pos-tien-khach-dua" type="number" min="0" value="0" class="pos-input">
                            <div class="pos-summary-line"><span>Tiền thối</span><strong id="pos-tien-thoi"
                                    style="color:#16865c">0đ</strong></div>
                        </div>
                        <div id="pos-khu-vuc-cong-no" class="pos-debt hidden">
                            <div class="pos-summary-line" style="margin-top:0"><strong>Công nợ chờ duyệt</strong><strong
                                    id="pos-tien-con-no" style="color:#bd6410">0đ</strong></div>
                            <label for="pos-han-cong-no" class="pos-label">Hạn thanh toán</label>
                            <select id="pos-han-cong-no" class="pos-input">
                                <option value="7">7 ngày</option>
                                <option value="14">14 ngày</option>
                                <option value="30">30 ngày</option>
                            </select>
                            <p class="pos-note" style="margin-top:8px">Đơn công nợ cần quản lý phê duyệt trước khi bàn giao.
                            </p>
                        </div>
                        <details class="pos-option-panel">
                            <summary>Đổi vỏ bình & ghi chú</summary>
                            <p class="pos-note" style="margin-bottom:10px">Nhập số vỏ khách trả theo từng thương hiệu. Vỏ
                                19L/20L cùng hãng được đổi.</p>
                            <div id="pos-khu-vuc-vo-binh" style="display:grid;gap:9px"></div>
                            <div class="pos-field" style="margin-top:14px;margin-bottom:0">
                                <label for="ghi-chu" class="pos-label">Ghi chú đơn hàng</label>
                                <textarea id="ghi-chu" class="pos-input" rows="2" placeholder="Ghi chú thêm..."></textarea>
                            </div>
                        </details>
                        <p id="pos-thong-bao-thanh-toan" class="pos-alert" aria-live="polite"></p>
                        <div class="pos-actions">
                            <button id="xoa-gio-hang" type="button" class="pos-button pos-reset">Làm mới</button>
                            <button id="pos-hoan-thanh" type="button" disabled
                                title="Chọn khách hàng và thêm sản phẩm hợp lệ" class="pos-button pos-submit">✓ Hoàn
                                thành</button>
                        </div>
                        <p class="pos-note" style="margin-top:12px">Giá, tồn kho và tiền cọc sẽ được hệ thống kiểm tra lại
                            khi lưu đơn.</p>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div id="pos-modal-khach" class="hidden" role="dialog" aria-modal="true" aria-labelledby="pos-modal-title">
        <div class="pos-dialog">
            <div class="pos-dialog-head">
                <h2 id="pos-modal-title">Thêm khách hàng</h2><button type="button" id="pos-dong-modal" class="pos-close"
                    aria-label="Đóng">×</button>
            </div>
            <form id="pos-form-khach" class="pos-dialog-body">
                <div id="pos-loi-them-khach" class="pos-error hidden" role="alert"></div>
                <div class="pos-field"><label for="pos-ten-khach" class="pos-label">Họ và tên *</label><input
                        id="pos-ten-khach" name="name" class="pos-input" maxlength="191" required></div>
                <div class="pos-field"><label for="pos-sdt-khach" class="pos-label">Số điện thoại *</label><input
                        id="pos-sdt-khach" name="so_dien_thoai" class="pos-input" type="tel" inputmode="numeric"
                        maxlength="10" pattern="0[0-9]{9}" required></div>
                <div class="pos-field"><label for="pos-dia-chi-khach" class="pos-label">Địa chỉ</label><textarea
                        id="pos-dia-chi-khach" name="dia_chi" class="pos-input" rows="2" maxlength="500"></textarea></div>
                <div class="pos-field"><label for="pos-vai-tro-khach" class="pos-label">Loại khách hàng *</label><select
                        id="pos-vai-tro-khach" name="ma_vai_tro" class="pos-input" required>
                        <option value="khach_hang">Khách thường</option>
                        <option value="khach_si">Khách sỉ</option>
                    </select></div>
                <div class="pos-dialog-actions"><button type="button" id="pos-huy-them-khach"
                        class="pos-button pos-cancel">Hủy</button><button type="submit" id="pos-luu-khach"
                        class="pos-button pos-save">Lưu khách hàng</button></div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ==========================================
            // 1. KHAI BÁO
            // ==========================================

            const gioHang = new Map();

            const laAdmin = @json(
                auth()->user()->coVaiTro('admin')
            );
            const lay = id => document.getElementById(id);

            const tien = so =>
                new Intl.NumberFormat('vi-VN').format(so) + 'đ';

            const bangHang = lay('bang-hang');
            const giamGia = lay('giam-gia');
            const khachHang = lay('pos-khach-hang');

            const thanhToanTruoc = lay('pos-thanh-toan-truoc');
            const phuongThuc = lay('pos-phuong-thuc');
            const tienKhachDua = lay('pos-tien-khach-dua');

            let tongTienHangHienTai = 0;
            let tongTienCuoiCung = 0;
            let tongTienCoc = 0;
            const voKhachTra = new Map();
            let loiCauHinhVo = '';
            let dangLuuDon = false;
            let maYeuCauDangCho = null;
            let noiDungYeuCauDangCho = null;
            const nutHoanThanh = lay("pos-hoan-thanh");
            const urlLuuDon = @json(route("quan-ly.pos.don-hang.luu"));

            // ==========================================
            // 2. KIỂM TRA KHÁCH SỈ
            // ==========================================

            function laKhachSi() {
                const option = khachHang.selectedOptions[0];

                return khachHang.value !== '' &&
                    option?.dataset.loai === 'si';
            }

            // ==========================================
            // 3. TẠO Ô TRONG BẢNG
            // ==========================================

            function taoO(noiDung, className = '') {
                const td = document.createElement('td');
                td.className = className;

                if (noiDung !== null) {
                    td.textContent = noiDung;
                }

                return td;
            }

            // ==========================================
            // 3B. VỎ BÌNH THEO THƯƠNG HIỆU
            // ==========================================
            function layNhomVo() {
                const nhom = new Map();
                loiCauHinhVo = '';
                gioHang.forEach(sp => {
                    if (!sp.coVo) return;
                    const ten = (sp.thuongHieu || '').trim();
                    const khoa = ten.toLocaleLowerCase('vi-VN');
                    if (!ten || !Number.isSafeInteger(sp.mucCoc) || sp.mucCoc <= 0) {
                        loiCauHinhVo = 'Sản phẩm nước bình chưa có thương hiệu hoặc mức cọc hợp lệ.';
                        return;
                    }
                    if (!nhom.has(khoa)) nhom.set(khoa, { ten, soBinh: 0, mucCoc: sp.mucCoc });
                    const n = nhom.get(khoa);
                    if (n.mucCoc !== sp.mucCoc) {
                        loiCauHinhVo = 'Các sản phẩm cùng hãng ' + ten + ' có mức cọc khác nhau.';
                    }
                    n.soBinh += sp.soLuong;
                });
                return nhom;
            }

            function capNhatVoBinh() {
                const nhom = layNhomVo();
                const khuVuc = lay('pos-khu-vuc-vo-binh');
                khuVuc.replaceChildren();
                tongTienCoc = 0;
                for (const [khoa, n] of nhom) {
                    const dong = document.createElement('div');
                    dong.className = 'rounded border p-2';
                    const nhan = document.createElement('label');
                    nhan.className = 'pos-label';
                    nhan.textContent = n.ten + ': bán ' + n.soBinh + ' bình · cọc ' + tien(n.mucCoc) + '/vỏ';
                    const nhap = document.createElement('input');
                    nhap.type = 'number'; nhap.min = '0'; nhap.max = String(n.soBinh);
                    nhap.step = '1'; nhap.className = 'pos-input';
                    nhap.value = String(Math.min(n.soBinh, voKhachTra.get(khoa) || 0));
                    voKhachTra.set(khoa, Number(nhap.value));
                    nhap.addEventListener('input', () => {
                        const so = Number(nhap.value);
                        if (!Number.isSafeInteger(so) || so < 0 || so > n.soBinh) {
                            nhap.setCustomValidity('Số vỏ trả phải từ 0 đến ' + n.soBinh);
                        } else {
                            nhap.setCustomValidity('');
                            voKhachTra.set(khoa, so);
                        }
                        capNhatTongTien(false);
                    });
                    dong.append(nhan, nhap); khuVuc.appendChild(dong);
                    tongTienCoc += (n.soBinh - Number(nhap.value)) * n.mucCoc;
                }
                for (const khoa of [...voKhachTra.keys()]) {
                    if (!nhom.has(khoa)) voKhachTra.delete(khoa);
                }
                lay('pos-tong-coc').textContent = tien(tongTienCoc);
            }

            // ==========================================
            // 4. TÍNH TỔNG TIỀN
            // ==========================================

            function dongBoCheDoGiamGia(tongTienHang) {
                const khachSi = laKhachSi();
                const khuNutSi = lay('pos-nut-giam-si');
                const ghiChuGiam = lay('pos-ghi-chu-giam');

                khuNutSi.classList.toggle('hidden', !khachSi);
                giamGia.readOnly = !khachSi;

                if (!khachSi) {
                    giamGia.value = 0;
                    ghiChuGiam.textContent = 'Chỉ khách sỉ mới được giảm giá trên đơn hàng.';
                    return 0;
                }

                ghiChuGiam.textContent =
                    'Áp dụng giảm giá cho khách sỉ. ' +
                    'Đơn có điều chỉnh giá trị lớn cần admin xử lý.';
                const nhap = Math.max(0, Number(giamGia.value) || 0);
                const hopLe = Math.min(tongTienHang, nhap);
                if (hopLe !== nhap) {
                    giamGia.value = hopLe;
                }
                return hopLe;
            }

            function capNhatTongTien(capNhatVo = true) {
                if (capNhatVo) capNhatVoBinh();
                else {
                    tongTienCoc = 0;
                    for (const [khoa, n] of layNhomVo()) {
                        tongTienCoc += (n.soBinh - (voKhachTra.get(khoa) || 0)) * n.mucCoc;
                    }
                    lay('pos-tong-coc').textContent = tien(tongTienCoc);
                }
                let tongTien = 0;

                gioHang.forEach(sp => {
                    tongTien += sp.soLuong * sp.donGia;
                });

                tongTienHangHienTai = tongTien;
                const giam = dongBoCheDoGiamGia(tongTien);

                tongTienCuoiCung = Math.max(
                    0,
                    tongTien - giam
                ) + tongTienCoc;

                lay('tong-tien-giua').textContent = tien(tongTien);

                lay('so-dong-hang').textContent =
                    gioHang.size + ' sản phẩm';

                lay('khach-can-tra').textContent =
                    tien(tongTienCuoiCung);

                lay('pos-tong-thanh-toan').value =
                    tongTienCuoiCung;

                capNhatThanhToan();
                capNhatTrangThaiNut();
            }

            // ==========================================
            // 5. TÍNH THANH TOÁN
            // ==========================================

            function capNhatThanhToan() {
                const tong = tongTienCuoiCung;
                const khachSi = laKhachSi();
                const tienMat = phuongThuc.value === 'cod';
                const giam = Math.max(0, Number(giamGia.value) || 0);
                const choXacNhanDieuChinh = giam > 0 && (tongTienHangHienTai > 500000 || tong > 500000);

                lay('pos-loai-khach').textContent = khachSi
                    ? 'Khách sỉ - Có thể yêu cầu công nợ'
                    : 'Khách thường - Thanh toán đủ';

                lay('pos-khu-vuc-thanh-toan-truoc')
                    .classList.toggle('hidden', !khachSi);

                let daTra;

                if (khachSi) {
                    daTra = Math.max(
                        0,
                        Number(thanhToanTruoc.value) || 0
                    );

                    daTra = Math.min(daTra, tong);
                    thanhToanTruoc.value = daTra;
                } else {
                    daTra = tong;
                    thanhToanTruoc.value = tong;
                }

                const conNo = khachSi
                    ? Math.max(0, tong - daTra)
                    : 0;

                lay('pos-khu-vuc-cong-no')
                    .classList.toggle('hidden', conNo <= 0);

                lay('pos-tien-con-no').textContent = tien(conNo);

                lay('pos-khu-vuc-tien-khach-dua')
                    .classList.toggle('hidden', !tienMat);

                const khachDua = Math.max(
                    0,
                    Number(tienKhachDua.value) || 0
                );

                const tienThoi = tienMat
                    ? Math.max(0, khachDua - daTra)
                    : 0;

                lay('pos-tien-thoi').textContent =
                    tien(tienThoi);

                const thongBao = lay('pos-thong-bao-thanh-toan');

                capNhatTrangThaiNut();

                if (choXacNhanDieuChinh && !laAdmin) {

                    thongBao.textContent =
                        'Đơn có điều chỉnh giá trị lớn. ' +
                        'Vui lòng yêu cầu quản trị viên xử lý.';

                    thongBao.className =
                        'text-xs text-orange-600';

                } else if (khachSi && conNo > 0) {

                    if (conNo < 500000) {

                        thongBao.textContent =
                            'Công nợ được tự động duyệt: '
                            + tien(conNo);

                        thongBao.className =
                            'text-xs text-green-600';

                    } else {

                        thongBao.textContent =
                            'Cần quản trị viên duyệt công nợ: '
                            + tien(conNo);

                        thongBao.className =
                            'text-xs text-orange-600';
                    }

                } else {

                    thongBao.textContent = '';

                    thongBao.className = 'text-xs';
                }
            }

            // ==========================================
            // 6. HIỂN THỊ GIỎ HÀNG
            // ==========================================

            function hienThiBangHang() {
                bangHang.replaceChildren();

                if (gioHang.size === 0) {
                    const tr = document.createElement('tr');

                    const td = taoO(
                        '🛒  Chọn sản phẩm bên trái để thêm vào đơn',
                        'pos-empty'
                    );

                    td.colSpan = 6;
                    tr.appendChild(td);
                    bangHang.appendChild(tr);
                }

                let stt = 0;

                gioHang.forEach((sp, id) => {
                    stt++;

                    const tr = document.createElement('tr');

                    tr.appendChild(taoO(stt));

                    // Tên sản phẩm
                    const oTen = taoO(null);

                    const ten = document.createElement('div');
                    ten.className = 'font-semibold';
                    ten.textContent = sp.ten;

                    const ma = document.createElement('div');
                    ma.className = 'text-xs text-gray-400';
                    ma.textContent = sp.ma + ' • ' + sp.donVi;

                    oTen.append(ten, ma);
                    tr.appendChild(oTen);

                    // Số lượng
                    const oSoLuong = taoO(null);

                    const inputSL = document.createElement('input');
                    inputSL.type = 'number';
                    inputSL.min = '1';
                    inputSL.step = '1';
                    inputSL.value = sp.soLuong;

                    inputSL.addEventListener('change', function () {
                        const sl = Number(this.value);

                        if (!Number.isSafeInteger(sl) || sl < 1) {
                            this.value = sp.soLuong;
                            return;
                        }

                        sp.soLuong = sl;
                        hienThiBangHang();
                    });

                    oSoLuong.appendChild(inputSL);
                    tr.appendChild(oSoLuong);

                    // Đơn giá
                    const oDonGia = taoO(null);

                    const inputGia = document.createElement('input');
                    inputGia.type = 'number';
                    inputGia.min = '0';
                    inputGia.step = '1';
                    inputGia.value = sp.donGia;

                    inputGia.readOnly = true;
                    inputGia.title = 'Đơn giá được xác định từ hệ thống';

                    oDonGia.appendChild(inputGia);
                    tr.appendChild(oDonGia);

                    // Thành tiền
                    tr.appendChild(
                        taoO(
                            tien(sp.soLuong * sp.donGia),
                            'font-semibold text-blue-600 text-right'
                        )
                    );

                    // Xóa sản phẩm
                    const oXoa = taoO(null);

                    const nutXoa = document.createElement('button');
                    nutXoa.type = 'button';
                    nutXoa.className =
                        'text-red-500 font-bold text-lg';

                    nutXoa.textContent = '×';
                    nutXoa.title = 'Xóa sản phẩm';

                    nutXoa.addEventListener('click', function () {
                        gioHang.delete(id);
                        hienThiBangHang();
                    });

                    oXoa.appendChild(nutXoa);
                    tr.appendChild(oXoa);

                    bangHang.appendChild(tr);
                });

                capNhatTongTien();
            }

            // ==========================================
            // 7. THÊM SẢN PHẨM
            // ==========================================

            document.querySelectorAll('.them-san-pham')
                .forEach(nut => {
                    nut.addEventListener('click', function () {
                        const id = this.dataset.id;

                        if (gioHang.has(id)) {
                            gioHang.get(id).soLuong++;
                        } else {
                            gioHang.set(id, {
                                ten: this.dataset.ten,
                                ma: this.dataset.ma,
                                donVi: this.dataset.donvi,
                                soLuong: 1,
                                donGia: Number(this.dataset.gia),
                                coVo: this.dataset.coVo === '1',
                                thuongHieu: this.dataset.thuongHieu || '',
                                mucCoc: Number(this.dataset.tienCoc)
                            });
                        }

                        hienThiBangHang();
                    });
                });

            // ==========================================
            // 8. TÌM SẢN PHẨM
            // ==========================================

            lay('tim-san-pham')
                .addEventListener('input', function () {

                    const tuKhoa = this.value
                        .toLocaleLowerCase('vi-VN')
                        .trim();

                    document.querySelectorAll('.pos-product')
                        .forEach(item => {
                            item.style.display =
                                item.dataset.search.includes(tuKhoa)
                                    ? ''
                                    : 'none';
                        });
                });

            // ==========================================
            // 9. SỰ KIỆN THANH TOÁN & GIẢM GIÁ KHÁCH SỈ
            // ==========================================

            giamGia.addEventListener(
                'input',
                () => capNhatTongTien()
            );

            document.querySelectorAll('#pos-nut-giam-si [data-giam-pt]').forEach(btn => {
                btn.addEventListener('click', function () {
                    if (!laKhachSi()) return;
                    let tongTien = 0;
                    gioHang.forEach(sp => {
                        tongTien += sp.soLuong * sp.donGia;
                    });
                    const pt = Number(this.dataset.giamPt || 0);
                    giamGia.value = pt > 0 ? Math.round((tongTien * pt) / 100) : 0;
                    capNhatTongTien();
                });
            });

            khachHang.addEventListener(
                'change',
                () => capNhatTongTien()
            );

            thanhToanTruoc.addEventListener(
                'input',
                capNhatThanhToan
            );

            phuongThuc.addEventListener(
                'change',
                capNhatThanhToan
            );

            tienKhachDua.addEventListener(
                'input',
                capNhatThanhToan
            );

            // ==========================================
            // 10. LÀM MỚI GIỎ HÀNG
            // ==========================================

            lay('xoa-gio-hang')
                .addEventListener('click', function () {

                    if (gioHang.size === 0) return;
                    if (maYeuCauDangCho) {
                        alert('Đơn trước chưa rõ kết quả. Hãy kiểm tra danh sách đơn trước khi làm mới trang.');
                        return;
                    }
                    if (confirm('Xóa toàn bộ sản phẩm trong giỏ?')) {
                        gioHang.clear();

                        giamGia.value = 0;
                        thanhToanTruoc.value = 0;
                        tienKhachDua.value = 0;

                        hienThiBangHang();
                    }
                });

            // ==========================================
            // 11. POPUP THÊM KHÁCH HÀNG
            // ==========================================
            const modalKhach = lay('pos-modal-khach');
            const formKhach = lay('pos-form-khach');
            const loiKhach = lay('pos-loi-them-khach');
            const nutLuuKhach = lay('pos-luu-khach');

            function moModalKhach() {
                formKhach.reset();
                loiKhach.classList.add('hidden');
                loiKhach.textContent = '';
                modalKhach.classList.remove('hidden');
                modalKhach.classList.add('flex');
                document.body.style.overflow = 'hidden';
                lay('pos-ten-khach').focus();
            }

            function dongModalKhach() {
                modalKhach.classList.add('hidden');
                modalKhach.classList.remove('flex');
                document.body.style.overflow = '';
            }

            lay('pos-them-khach').addEventListener('click', moModalKhach);
            lay('pos-dong-modal').addEventListener('click', dongModalKhach);
            lay('pos-huy-them-khach').addEventListener('click', dongModalKhach);

            modalKhach.addEventListener('click', function (event) {
                if (event.target === modalKhach) dongModalKhach();
            });

            modalKhach.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') dongModalKhach();
            });

            formKhach.addEventListener('submit', async function (event) {
                event.preventDefault();
                loiKhach.classList.add('hidden');
                loiKhach.textContent = '';
                nutLuuKhach.disabled = true;
                nutLuuKhach.textContent = 'Đang lưu...';

                const duLieu = {
                    name: lay('pos-ten-khach').value.trim(),
                    so_dien_thoai: lay('pos-sdt-khach').value.trim(),
                    dia_chi: lay('pos-dia-chi-khach').value.trim(),
                    ma_vai_tro: lay('pos-vai-tro-khach').value
                };

                try {
                    const phanHoi = await fetch(@json(route('quan-ly.pos.khach-hang.luu')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(duLieu)
                    });

                    const ketQua = await phanHoi.json();
                    if (!phanHoi.ok) {
                        const thongDiep = ketQua.errors
                            ? Object.values(ketQua.errors).flat().join('\n')
                            : (ketQua.message || 'Không thể thêm khách hàng.');
                        throw new Error(thongDiep);
                    }

                    if (!ketQua.khach_hang?.id) {
                        throw new Error('Phản hồi không có thông tin khách hàng.');
                    }

                    const khach = ketQua.khach_hang;
                    const laSi = khach.ma_vai_tro === 'khach_si';
                    const option = new Option(khach.name + (laSi ? ' (Sỉ)' : ''), String(khach.id));
                    option.dataset.loai = laSi ? 'si' : 'le';
                    khachHang.appendChild(option);
                    khachHang.value = String(khach.id);
                    khachHang.dispatchEvent(new Event('change', { bubbles: true }));
                    dongModalKhach();
                } catch (loi) {
                    loiKhach.textContent = loi.message;
                    loiKhach.classList.remove('hidden');
                } finally {
                    nutLuuKhach.disabled = false;
                    nutLuuKhach.textContent = 'Lưu khách hàng';
                }
            });

            // ==========================================
            // 12. LƯU ĐƠN POS
            // ==========================================

            function capNhatTrangThaiNut() {
                const nhomVo = layNhomVo();
                const voHopLe = !loiCauHinhVo && [...nhomVo].every(([khoa, n]) => {
                    const so = voKhachTra.get(khoa) || 0;
                    return Number.isSafeInteger(so) && so >= 0 && so <= n.soBinh;
                });
                const giamHienTai = Math.max(0, Number(giamGia.value) || 0);
                const giamHopLe = laKhachSi() || giamHienTai === 0;
                const hopLe = !dangLuuDon &&
                    gioHang.size > 0 &&
                    khachHang.value !== '' &&
                    voHopLe &&
                    giamHopLe &&
                    phuongThuc.value === 'cod';

                nutHoanThanh.disabled = !hopLe;
                nutHoanThanh.title = loiCauHinhVo ||
                    (!khachHang.value ? 'Vui lòng chọn khách hàng' : '');
            }

            function thongBaoLuuDon(noiDung, laLoi = false) {
                const el = lay('pos-thong-bao-thanh-toan');
                el.textContent = noiDung;
                el.className = 'pos-alert';
                el.style.color = laLoi ? '#b91c1c' : '#15803d';
            }

            nutHoanThanh.addEventListener('click', async function () {
                if (dangLuuDon || nutHoanThanh.disabled) return;

                const khachSi = laKhachSi();
                const tong = tongTienCuoiCung;
                const giam = laKhachSi() ? Math.max(0, Number(giamGia.value) || 0) : 0;
                const choXacNhanDieuChinh = giam > 0 && (tongTienHangHienTai > 500000 || tong > 500000);
                const daTra = khachSi
                    ? Number(thanhToanTruoc.value)
                    : tong;
                const khachDua = Number(tienKhachDua.value);

                if (!Number.isSafeInteger(daTra) || daTra < tongTienCoc || daTra > tong) {
                    thongBaoLuuDon('Tiền thu phải đủ tiền cọc vỏ và không vượt tổng phải thu.', true);
                    return;
                }
                if (!Number.isSafeInteger(daTra) || daTra < 0 || daTra > tong) {
                    thongBaoLuuDon('Số tiền thanh toán trước không hợp lệ.', true);
                    return;
                }

                if (!Number.isSafeInteger(khachDua) || khachDua < daTra) {
                    thongBaoLuuDon('Tiền khách đưa phải đủ số tiền cần thu.', true);
                    return;
                }

                if (choXacNhanDieuChinh && !laAdmin) {

                    thongBaoLuuDon(
                        'Đơn có điều chỉnh giá trị lớn cần quản trị viên xử lý.',
                        true
                    );

                    return;
                }

                const soTienConNo = tong - daTra;

                let trangThaiDuKien = 'Thanh toán đủ';

                if (soTienConNo > 0) {

                    trangThaiDuKien = soTienConNo < 500000

                        ? 'Tự động duyệt công nợ: '
                        + tien(soTienConNo)

                        : 'Chờ quản trị viên duyệt công nợ: '
                        + tien(soTienConNo);
                }

                if (!confirm(

                    'Xác nhận tạo đơn POS?\n' +

                    'Tổng thanh toán: ' + tien(tong) + '\n' +

                    'Thu tại quầy: ' + tien(daTra) + '\n' +

                    trangThaiDuKien

                )) {
                    return;
                }

                // Giữ nguyên mã yêu cầu khi gửi lại sau lỗi mạng.
                if (!maYeuCauDangCho) {
                    const bytes = new Uint8Array(16);
                    crypto.getRandomValues(bytes);
                    maYeuCauDangCho = [...bytes]
                        .map(x => x.toString(16).padStart(2, '0'))
                        .join('');
                }

                const duLieu = {
                    ma_yeu_cau: maYeuCauDangCho,
                    khach_hang_id: Number(khachHang.value),
                    san_pham: [...gioHang.entries()].map(([id, sp]) => ({
                        id: Number(id),
                        so_luong: sp.soLuong
                    })),
                    vo_khach_tra: Object.fromEntries(
                        [...layNhomVo()].map(([khoa, n]) => [n.ten, voKhachTra.get(khoa) || 0])
                    ),
                    so_tien_giam: giam,
                    tien_khach_thanh_toan: daTra,
                    phuong_thuc_thanh_toan: 'cod',
                    han_cong_no: khachSi && daTra < tong
                        ? Number(lay('pos-han-cong-no').value)
                        : null,
                    ghi_chu: lay('ghi-chu').value.trim()
                };

                const noiDung = JSON.stringify(duLieu);
                if (noiDungYeuCauDangCho !== null &&
                    noiDungYeuCauDangCho !== noiDung) {
                    thongBaoLuuDon(
                        'Yêu cầu trước chưa rõ kết quả. Hãy kiểm tra danh sách đơn hoặc tải lại trang trước khi tạo đơn khác.',
                        true
                    );
                    return;
                }
                noiDungYeuCauDangCho = noiDung;

                dangLuuDon = true;
                nutHoanThanh.textContent = 'Đang lưu...';
                capNhatTrangThaiNut();

                try {
                    const phanHoi = await fetch(urlLuuDon, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(duLieu)
                    });

                    const ketQua = await phanHoi.json().catch(() => ({}));

                    if (!phanHoi.ok || !ketQua.thanh_cong) {
                        const thongDiep = ketQua.errors
                            ? Object.values(ketQua.errors).flat().join('\n')
                            : (ketQua.message || ketQua.thong_bao ||
                                'Không lưu được đơn hàng.');
                        throw new Error(thongDiep);
                    }

                    const maDon = ketQua.du_lieu?.ma_don_hang || '';
                    const thongBao = ketQua.thong_bao || 'Đã lưu đơn hàng.';
                    gioHang.clear();
                    voKhachTra.clear();
                    maYeuCauDangCho = null;
                    noiDungYeuCauDangCho = null;
                    giamGia.value = 0;
                    thanhToanTruoc.value = 0;
                    tienKhachDua.value = 0;
                    lay('ghi-chu').value = '';
                    hienThiBangHang();
                    thongBaoLuuDon(thongBao + (maDon ? ' Mã đơn: ' + maDon : ''));
                } catch (loi) {
                    // Không tự gửi lại: yêu cầu trước có thể đã được lưu
                    // nhưng kết nối bị gián đoạn.
                    thongBaoLuuDon(
                        loi.message + '\nNếu mất kết nối, hãy kiểm tra danh sách đơn trước khi thử lại.',
                        true
                    );
                } finally {
                    dangLuuDon = false;
                    nutHoanThanh.textContent = '✓ Hoàn thành';
                    capNhatTrangThaiNut();
                }
            });

            // ==========================================
            // 12. KHỞI TẠO
            // ==========================================

            hienThiBangHang();

        });
    </script>
@endsection