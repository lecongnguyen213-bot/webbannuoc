
@extends('layouts.trangchu')

@section('title', 'Yêu cầu trả hàng - Lê Gia Phát Water')

@section('content')
<div style="max-width:850px;margin:35px auto;padding:0 16px;">
    <a href="{{ route('khach-hang.don-hang.show', $donHang->id) }}">
        ← Quay lại chi tiết đơn hàng
    </a>

    <h1 style="margin:22px 0;">Yêu cầu trả hàng</h1>

    <p>
        Đơn hàng:
        <strong>{{ $donHang->ma_don_hang }}</strong>
    </p>

    <p>
        Tổng tiền đơn:
        <strong>
            {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ
        </strong>
    </p>

    @if(session('error'))
        <div style="padding:14px;background:#fff0f0;color:#b42318;
                    border-radius:8px;margin:15px 0;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:14px;background:#fff0f0;color:#b42318;
                    border-radius:8px;margin:15px 0;">
            <strong>Vui lòng kiểm tra thông tin:</strong>
            <ul>
                @foreach($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('khach-hang.don-hang.tra-hang.store', $donHang->id) }}"
        enctype="multipart/form-data"
        style="background:white;padding:26px;border:1px solid #e4edf5;
               border-radius:14px;"
    >
        @csrf

        <div style="margin-bottom:20px;">
            <label for="ly_do"><strong>Lý do trả hàng *</strong></label>
            <select name="ly_do" id="ly_do" required
                    style="width:100%;padding:12px;margin-top:8px;">
                <option value="">-- Chọn lý do --</option>
                @foreach([
                    'Giao sai sản phẩm',
                    'Sản phẩm bị hỏng',
                    'Sản phẩm không đúng mô tả',
                    'Thiếu sản phẩm',
                    'Sản phẩm có vấn đề về chất lượng',
                    'Lý do khác'
                ] as $lyDo)
                    <option value="{{ $lyDo }}"
                        @selected(old('ly_do') === $lyDo)>
                        {{ $lyDo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:20px;">
            <label for="mo_ta"><strong>Mô tả chi tiết *</strong></label>
            <textarea name="mo_ta" id="mo_ta" required
                      rows="5" maxlength="3000"
                      placeholder="Mô tả tình trạng sản phẩm và lý do trả hàng..."
                      style="width:100%;padding:12px;margin-top:8px;"
            >{{ old('mo_ta') }}</textarea>
        </div>

        <div style="margin-bottom:20px;">
            <label for="minh_chung">
                <strong>Ảnh/video minh chứng *</strong>
            </label>
            <input type="file"
                   name="minh_chung[]"
                   id="minh_chung"
                   accept=".jpg,.jpeg,.png,.webp,.mp4,.mov"
                   multiple required
                   style="display:block;margin-top:10px;">
            <small style="color:#64748b;">
                Tối đa 5 tệp, mỗi tệp tối đa 20 MB.
                Chấp nhận JPG, PNG, WEBP, MP4 và MOV.
            </small>
        </div>

        <div style="margin-bottom:20px;">
            <label for="so_tien_de_nghi">
                <strong>Số tiền đề nghị hoàn (VNĐ) *</strong>
            </label>
            <input type="number"
                   name="so_tien_de_nghi"
                   id="so_tien_de_nghi"
                   min="1"
                   max="{{ $donHang->tong_tien }}"
                   step="1"
                   required
                   value="{{ old('so_tien_de_nghi', $donHang->tong_tien) }}"
                   style="width:100%;padding:12px;margin-top:8px;">
            <small style="color:#64748b;">
                Số tiền thực tế sẽ do cửa hàng kiểm tra và phê duyệt.
            </small>
        </div>

        <div style="margin-bottom:20px;">
            <label for="phuong_thuc_hoan_tien">
                <strong>Phương thức nhận tiền hoàn *</strong>
            </label>
            <select name="phuong_thuc_hoan_tien"
                    id="phuong_thuc_hoan_tien"
                    required
                    style="width:100%;padding:12px;margin-top:8px;">
                <option value="chuyen_khoan"
                    @selected(old('phuong_thuc_hoan_tien') !== 'cod')>
                    Chuyển khoản ngân hàng
                </option>
                <option value="cod"
                    @selected(old('phuong_thuc_hoan_tien') === 'cod')>
                    Nhận tiền mặt
                </option>
            </select>
        </div>

        <div id="thong-tin-ngan-hang">
            <div style="margin-bottom:20px;">
                <label for="ten_ngan_hang">
                    <strong>Tên ngân hàng *</strong>
                </label>
                <input type="text"
                       name="ten_ngan_hang"
                       id="ten_ngan_hang"
                       maxlength="100"
                       value="{{ old('ten_ngan_hang') }}"
                       placeholder="Ví dụ: Vietcombank"
                       style="width:100%;padding:12px;margin-top:8px;">
            </div>

            <div style="margin-bottom:20px;">
                <label for="so_tai_khoan">
                    <strong>Số tài khoản *</strong>
                </label>
                <input type="text"
                       name="so_tai_khoan"
                       id="so_tai_khoan"
                       maxlength="50"
                       value="{{ old('so_tai_khoan') }}"
                       placeholder="Nhập số tài khoản nhận tiền"
                       style="width:100%;padding:12px;margin-top:8px;">
            </div>

            <div style="margin-bottom:20px;">
                <label for="ten_chu_tai_khoan">
                    <strong>Tên chủ tài khoản *</strong>
                </label>
                <input type="text"
                       name="ten_chu_tai_khoan"
                       id="ten_chu_tai_khoan"
                       maxlength="150"
                       value="{{ old('ten_chu_tai_khoan') }}"
                       placeholder="Nhập tên chủ tài khoản"
                       style="width:100%;padding:12px;margin-top:8px;">
            </div>
        </div>

        <p style="color:#64748b;font-size:14px;">
            Yêu cầu sẽ được cửa hàng xem xét.
            Việc gửi yêu cầu không đồng nghĩa với việc đã được
            chấp thuận hoặc đã hoàn tiền.
        </p>

        <button type="submit"
                style="background:#087ac4;color:white;border:0;
                       padding:13px 24px;border-radius:8px;
                       cursor:pointer;font-weight:600;">
            Gửi yêu cầu trả hàng
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const phuongThuc = document.getElementById('phuong_thuc_hoan_tien');
    const nganHang = document.getElementById('thong-tin-ngan-hang');

    const cacTruong = [
        document.getElementById('ten_ngan_hang'),
        document.getElementById('so_tai_khoan'),
        document.getElementById('ten_chu_tai_khoan')
    ];

    function capNhat() {
        const chuyenKhoan = phuongThuc.value === 'chuyen_khoan';

        nganHang.style.display = chuyenKhoan ? 'block' : 'none';

        cacTruong.forEach(function (truong) {
            truong.required = chuyenKhoan;
        });
    }

    phuongThuc.addEventListener('change', capNhat);
    capNhat();
});
</script>
@endpush
