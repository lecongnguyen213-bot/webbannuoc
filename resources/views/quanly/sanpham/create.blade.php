@extends('layouts.admin')

@section('content')
    <style>
        .sp-form-page {
            max-width: 1050px;
            margin: 0 auto;
            padding: 10px;
            font-size: 16px;
            color: #334155
        }

        .sp-form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px
        }

        .sp-form-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 6px
        }

        .sp-form-header p {
            margin: 0;
            color: #64748b
        }

        .sp-form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 8px 24px rgba(20, 60, 100, .05)
        }

        .sp-form-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 22px
        }

        .sp-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px
        }

        .sp-form-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 9px
        }

        .sp-form-field input,
        .sp-form-field select,
        .sp-form-field textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font: inherit;
            color: #334155;
            background: #fff
        }

        .sp-form-field input:focus,
        .sp-form-field select:focus,
        .sp-form-field textarea:focus {
            outline: none;
            border-color: #087ad1;
            box-shadow: 0 0 0 3px rgba(8, 122, 209, .1)
        }

        .sp-form-full {
            grid-column: 1/-1
        }

        .sp-form-help {
            font-size: 14px;
            color: #64748b;
            margin-top: 9px
        }

        .sp-form-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            background: #087ad1;
            color: white;
            border: 0;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer
        }

        .sp-form-btn:hover {
            background: #065fa4;
            color: white
        }

        .sp-form-cancel {
            background: #f1f5f9;
            color: #334155
        }

        .sp-form-cancel:hover {
            background: #e2e8f0;
            color: #334155
        }

        .sp-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin: 25px 0
        }

        .sp-form-errors {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 22px
        }

        .sp-form-errors ul {
            margin: 10px 0 0;
            padding-left: 24px;
            list-style: disc
        }

        .sp-form-preview {
            display: none;
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-top: 15px
        }

        .sp-form-hidden {
            display: none
        }

        @media(max-width:650px) {
            .sp-form-grid {
                grid-template-columns: 1fr
            }

            .sp-form-header h1 {
                font-size: 25px
            }

            .sp-form-card {
                padding: 17px
            }
        }
    </style>

    <div class="sp-form-page">
        <div class="sp-form-header">
            <div>
                <h1>Thêm sản phẩm</h1>
                <p>Nhập thông tin sản phẩm mới cho Lê Gia Phát Water.</p>
            </div>

            <a href="{{ route('quan-ly.san-pham.index') }}" class="sp-form-btn sp-form-cancel">
                ← Danh sách sản phẩm
            </a>
        </div>

        @if($errors->any())
            <div class="sp-form-errors">
                <strong>Vui lòng kiểm tra lại thông tin:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('quan-ly.san-pham.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="sp-form-card">
                <h2>1. Thông tin sản phẩm</h2>

                <div class="sp-form-grid">
                    <div class="sp-form-field">
                        <label for="ma_san_pham">Mã sản phẩm *</label>
                        <input id="ma_san_pham" name="ma_san_pham" maxlength="50" value="{{ old('ma_san_pham') }}"
                            placeholder="VD: NUOC-LAVIE-20L" required>
                    </div>

                    <div class="sp-form-field">
                        <label for="ten_san_pham">Tên sản phẩm *</label>
                        <input id="ten_san_pham" name="ten_san_pham" maxlength="255" value="{{ old('ten_san_pham') }}"
                            required>
                    </div>

                    <div class="sp-form-field">
                        <label for="danh_muc_id">Danh mục *</label>
                        <select id="danh_muc_id" name="danh_muc_id" required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($danhMucs as $dm)
                                <option value="{{ $dm->id }}" @selected(old('danh_muc_id') == $dm->id)>
                                    {{ $dm->ten_danh_muc }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sp-form-field">
                        <label for="thuong_hieu">Thương hiệu</label>
                        <input id="thuong_hieu" name="thuong_hieu" maxlength="150" value="{{ old('thuong_hieu') }}"
                            placeholder="VD: Lavie">
                    </div>

                    <div class="sp-form-field">
                        <label for="dung_tich">Dung tích</label>
                        <input id="dung_tich" name="dung_tich" maxlength="50" value="{{ old('dung_tich') }}"
                            placeholder="VD: 20L, 500ml">
                    </div>

                    <div class="sp-form-field">
                        <label for="don_vi_tinh">Đơn vị tính *</label>
                        <input id="don_vi_tinh" name="don_vi_tinh" maxlength="50" value="{{ old('don_vi_tinh', 'Bình') }}"
                            placeholder="Bình, chai, thùng" required>
                    </div>

                    <div class="sp-form-field">
                        <label for="so_luong_dong_goi">Số lượng đóng gói *</label>
                        <input id="so_luong_dong_goi" type="number" name="so_luong_dong_goi" min="1"
                            value="{{ old('so_luong_dong_goi', 1) }}" required>
                    </div>

                    <div class="sp-form-field">
                        <label for="gia_ban">Giá bán (VNĐ) *</label>
                        <input id="gia_ban" type="number" name="gia_ban" min="0" step="1" value="{{ old('gia_ban', 0) }}"
                            required>
                    </div>

                    <div class="sp-form-field sp-form-full">
                        <label for="mo_ta">Mô tả sản phẩm</label>
                        <textarea id="mo_ta" name="mo_ta" rows="4"
                            placeholder="Mô tả sản phẩm">{{ old('mo_ta') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="sp-form-card">
                <h2>2. Hình ảnh sản phẩm</h2>

                <div class="sp-form-field">
                    <label for="hinh_anh">Chọn ảnh sản phẩm</label>
                    <input id="hinh_anh" type="file" name="hinh_anh" accept="image/jpeg,image/png,image/webp">
                    <p class="sp-form-help">
                        Hỗ trợ JPG, PNG, WebP. Dung lượng tối đa 2MB.
                    </p>

                    <img id="xemTruocAnh" class="sp-form-preview" alt="Ảnh xem trước">
                </div>
            </div>

            <div class="sp-form-card">
                <h2>3. Vỏ bình và tiền cọc</h2>

                <div class="sp-form-grid">
                    <div class="sp-form-field">
                        <label for="co_vo_binh">Có vỏ bình cần thu cọc?</label>
                        <select id="co_vo_binh" name="co_vo_binh">
                            <option value="0" @selected(old('co_vo_binh', '0') == '0')>
                                Không
                            </option>
                            <option value="1" @selected(old('co_vo_binh') == '1')>
                                Có
                            </option>
                        </select>
                    </div>

                    <div class="sp-form-field" id="khuVucTienCoc">
                        <label for="tien_coc_vo">Tiền cọc vỏ (VNĐ)</label>
                        <input id="tien_coc_vo" type="number" name="tien_coc_vo" min="0" step="1"
                            value="{{ old('tien_coc_vo', 50000) }}">
                    </div>
                </div>

                <p class="sp-form-help">
                    Tiền cọc mặc định 50.000đ khi sản phẩm có vỏ bình.
                </p>
            </div>

            <div class="sp-form-card">
                <h2>4. Trạng thái kinh doanh</h2>

                <div class="sp-form-field">
                    <label for="trang_thai">Trạng thái</label>
                    <select id="trang_thai" name="trang_thai">
                        <option value="1" @selected(old('trang_thai', '1') == '1')>
                            Đang kinh doanh
                        </option>
                        <option value="0" @selected(old('trang_thai') == '0')>
                            Ngừng kinh doanh
                        </option>
                    </select>
                </div>
            </div>

            <div class="sp-form-actions">
                <a href="{{ route('quan-ly.san-pham.index') }}" class="sp-form-btn sp-form-cancel">Hủy</a>

                <button type="submit" class="sp-form-btn">
                    Lưu sản phẩm
                </button>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const inputAnh = document.getElementById('hinh_anh');
            const xemTruocAnh = document.getElementById('xemTruocAnh');
            const coVoBinh = document.getElementById('co_vo_binh');
            const khuVucTienCoc = document.getElementById('khuVucTienCoc');
            const tienCocVo = document.getElementById('tien_coc_vo');

            let anhTam = null;

            inputAnh.addEventListener('change', function () {
                if (anhTam) {
                    URL.revokeObjectURL(anhTam);
                    anhTam = null;
                }

                const file = this.files[0];

                if (!file) {
                    xemTruocAnh.style.display = 'none';
                    xemTruocAnh.removeAttribute('src');
                    return;
                }

                anhTam = URL.createObjectURL(file);
                xemTruocAnh.src = anhTam;
                xemTruocAnh.style.display = 'block';
            });


            function capNhatTienCoc() {
                const coVo = coVoBinh.value === '1';

                khuVucTienCoc.classList.toggle(
                    'spe-hidden',
                    !coVo
                );

                tienCocVo.disabled = !coVo;
                tienCocVo.required = coVo;

                if (coVo && Number(tienCocVo.value) <= 0) {
                    tienCocVo.value = 50000;
                }
            }


            coVoBinh.addEventListener('change', capNhatTienCoc);
            capNhatTienCoc();
        })();
    </script>
@endsection