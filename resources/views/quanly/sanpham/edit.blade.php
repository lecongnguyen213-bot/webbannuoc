@extends('layouts.admin')

@section('content')
    <style>
        .spe-page {
            max-width: 1050px;
            margin: 0 auto;
            padding: 10px;
            font-size: 16px;
            color: #334155
        }

        .spe-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px
        }

        .spe-header h1 {
            font-size: 30px;
            color: #153b64;
            margin: 0 0 6px;
            font-weight: 700
        }

        .spe-header p {
            margin: 0;
            color: #64748b
        }

        .spe-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 8px 24px rgba(20, 60, 100, .05)
        }

        .spe-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #153b64;
            margin: 0 0 22px
        }

        .spe-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px
        }

        .spe-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 9px
        }

        .spe-field input,
        .spe-field select,
        .spe-field textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #334155;
            font: inherit
        }

        .spe-field input:focus,
        .spe-field select:focus,
        .spe-field textarea:focus {
            outline: none;
            border-color: #087ad1;
            box-shadow: 0 0 0 3px rgba(8, 122, 209, .1)
        }

        .spe-full {
            grid-column: 1/-1
        }

        .spe-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            background: #087ad1;
            color: #fff;
            border: 0;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer
        }

        .spe-btn:hover {
            background: #065fa4;
            color: #fff
        }

        .spe-cancel {
            background: #f1f5f9;
            color: #334155
        }

        .spe-cancel:hover {
            background: #e2e8f0;
            color: #334155
        }

        .spe-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin: 25px 0
        }

        .spe-errors {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 22px
        }

        .spe-errors ul {
            padding-left: 24px;
            list-style: disc;
            margin-top: 10px
        }

        .spe-image {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e2e8f0
        }

        .spe-help {
            color: #64748b;
            font-size: 14px;
            margin-top: 10px
        }

        .spe-hidden {
            display: none
        }

        @media(max-width:650px) {
            .spe-grid {
                grid-template-columns: 1fr
            }

            .spe-header h1 {
                font-size: 25px
            }

            .spe-card {
                padding: 17px
            }
        }
    </style>

    <div class="spe-page">

        <div class="spe-header">
            <div>
                <h1>Sửa sản phẩm</h1>
                <p>
                    Cập nhật thông tin:
                    <strong>{{ $sanPham->ten_san_pham }}</strong>
                </p>
            </div>

            <a href="{{ route('quan-ly.san-pham.index') }}" class="spe-btn spe-cancel">
                ← Danh sách sản phẩm
            </a>
        </div>

        @if($errors->any())
            <div class="spe-errors">
                <strong>Vui lòng kiểm tra thông tin:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('quan-ly.san-pham.update', $sanPham->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="spe-card">
                <h2>1. Thông tin sản phẩm</h2>

                <div class="spe-grid">
                    <div class="spe-field">
                        <label for="ma_san_pham">Mã sản phẩm *</label>
                        <input id="ma_san_pham" name="ma_san_pham" maxlength="50"
                            value="{{ old('ma_san_pham', $sanPham->ma_san_pham) }}" required>
                    </div>

                    <div class="spe-field">
                        <label for="ten_san_pham">Tên sản phẩm *</label>
                        <input id="ten_san_pham" name="ten_san_pham" maxlength="255"
                            value="{{ old('ten_san_pham', $sanPham->ten_san_pham) }}" required>
                    </div>

                    <div class="spe-field">
                        <label for="danh_muc_id">Danh mục *</label>
                        <select id="danh_muc_id" name="danh_muc_id" required>
                            @foreach($danhMucs as $dm)
                                <option value="{{ $dm->id }}" @selected((string) old('danh_muc_id', $sanPham->danh_muc_id) === (string) $dm->id)>
                                    {{ $dm->ten_danh_muc }}
                                    {{ $dm->trang_thai ? '' : '(Đã ẩn)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="spe-field">
                        <label for="thuong_hieu">Thương hiệu</label>
                        <input id="thuong_hieu" name="thuong_hieu" maxlength="150"
                            value="{{ old('thuong_hieu', $sanPham->thuong_hieu) }}">
                    </div>

                    <div class="spe-field">
                        <label for="dung_tich">Dung tích</label>
                        <input id="dung_tich" name="dung_tich" maxlength="50"
                            value="{{ old('dung_tich', $sanPham->dung_tich) }}">
                    </div>

                    <div class="spe-field">
                        <label for="don_vi_tinh">Đơn vị tính *</label>
                        <input id="don_vi_tinh" name="don_vi_tinh" maxlength="50"
                            value="{{ old('don_vi_tinh', $sanPham->don_vi_tinh) }}" required>
                    </div>

                    <div class="spe-field">
                        <label for="so_luong_dong_goi">Số lượng đóng gói *</label>
                        <input id="so_luong_dong_goi" type="number" name="so_luong_dong_goi" min="1"
                            value="{{ old('so_luong_dong_goi', $sanPham->so_luong_dong_goi) }}" required>
                    </div>

                    <div class="spe-field">
                        <label for="gia_ban">Giá bán (VNĐ) *</label>
                        <input id="gia_ban" type="number" name="gia_ban" min="0" step="1"
                            value="{{ old('gia_ban', $sanPham->gia_ban) }}" required>
                    </div>

                    <div class="spe-field spe-full">
                        <label for="mo_ta">Mô tả</label>
                        <textarea id="mo_ta" name="mo_ta" rows="4">{{ old('mo_ta', $sanPham->mo_ta) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="spe-card">
                <h2>2. Hình ảnh sản phẩm</h2>

                <div class="spe-field">
                    <label>Hình ảnh hiện tại</label>

                    @if($sanPham->hinh_anh)
                        <img id="anhSanPham" class="spe-image" src="{{ asset('storage/' . $sanPham->hinh_anh) }}"
                            alt="{{ $sanPham->ten_san_pham }}">
                    @else
                        <p id="chuaCoAnh" class="spe-help">
                            Sản phẩm chưa có hình ảnh.
                        </p>
                        <img id="anhSanPham" class="spe-image spe-hidden" alt="Xem trước hình ảnh">
                    @endif
                </div>

                <div class="spe-field" style="margin-top:20px">
                    <label for="hinh_anh">Thay hình ảnh</label>
                    <input id="hinh_anh" type="file" name="hinh_anh" accept="image/jpeg,image/png,image/webp">

                    <p class="spe-help">
                        Không chọn ảnh mới nếu muốn giữ ảnh hiện tại.
                        Dung lượng tối đa 2MB.
                    </p>
                </div>
            </div>

            <div class="spe-card">
                <h2>3. Vỏ bình và tiền cọc</h2>

                <div class="spe-grid">
                    <div class="spe-field">
                        <label for="co_vo_binh">Có vỏ bình cần thu cọc?</label>
                        <select id="co_vo_binh" name="co_vo_binh">
                            <option value="0" @selected((string) old('co_vo_binh', (int) $sanPham->co_vo_binh) === '0')>
                                Không
                            </option>
                            <option value="1" @selected((string) old('co_vo_binh', (int) $sanPham->co_vo_binh) === '1')>
                                Có
                            </option>
                        </select>
                    </div>

                    <div class="spe-field" id="khuVucTienCoc">
                        <label for="tien_coc_vo">Tiền cọc vỏ (VNĐ)</label>
                        <input id="tien_coc_vo" type="number" name="tien_coc_vo" min="0" step="1"
                            value="{{ old('tien_coc_vo', $sanPham->tien_coc_vo) }}">
                    </div>
                </div>
            </div>

            <div class="spe-card">
                <h2>4. Trạng thái kinh doanh</h2>

                <div class="spe-field">
                    <label for="trang_thai">Trạng thái</label>
                    <select id="trang_thai" name="trang_thai">
                        <option value="1" @selected((string) old('trang_thai', (int) $sanPham->trang_thai) === '1')>
                            Đang kinh doanh
                        </option>
                        <option value="0" @selected((string) old('trang_thai', (int) $sanPham->trang_thai) === '0')>
                            Ngừng kinh doanh
                        </option>
                    </select>
                </div>
            </div>

            <div class="spe-actions">
                <a href="{{ route('quan-ly.san-pham.index') }}" class="spe-btn spe-cancel">
                    Hủy
                </a>

                <button type="submit" class="spe-btn">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const inputAnh = document.getElementById('hinh_anh');
            const anhSanPham = document.getElementById('anhSanPham');
            const chuaCoAnh = document.getElementById('chuaCoAnh');

            let urlTam = null;

            inputAnh.addEventListener('change', function () {
                if (urlTam) {
                    URL.revokeObjectURL(urlTam);
                    urlTam = null;
                }

                const file = this.files[0];

                if (!file) return;

                urlTam = URL.createObjectURL(file);
                anhSanPham.src = urlTam;
                anhSanPham.classList.remove('spe-hidden');

                if (chuaCoAnh) {
                    chuaCoAnh.style.display = 'none';
                }
            });

            const coVoBinh = document.getElementById('co_vo_binh');
            const khuVucTienCoc = document.getElementById('khuVucTienCoc');
            const tienCocVo = document.getElementById('tien_coc_vo');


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