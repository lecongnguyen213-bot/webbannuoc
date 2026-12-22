@extends('layouts.trangchu')

@section('title', 'Yêu cầu trả hàng - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/donhang.css') }}">
@endpush

@section('content')

    <div class="donhang dh-trahang">

        {{-- Tieu de --}}
        <header class="dh-tieude">

            <div>

                <nav class="dh-duongdan" aria-label="Đường dẫn">

                    <a href="{{ route('khach-hang.don-hang.show', $donHang->id) }}">
                        ← Quay lại chi tiết đơn hàng
                    </a>

                </nav>

                <h1>Yêu cầu trả hàng</h1>

                <p>
                    Đơn hàng:

                    <strong>
                        {{ $donHang->ma_don_hang }}
                    </strong>
                </p>

            </div>

            <div>

                <small>Tổng tiền đơn</small>

                <div class="dh-tien">
                    {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ
                </div>

            </div>

        </header>

        {{-- Thong bao loi --}}
        @if(session('error'))

            <div class="dh-thongbao dh-loi" role="alert">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="dh-thongbao dh-loi" role="alert">

                <strong>Vui lòng kiểm tra thông tin:</strong>

                <ul>

                    @foreach($errors->all() as $loi)
                        <li>{{ $loi }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Form yeu cau tra hang --}}
        <form class="dh-khung dh-form" method="POST"
            action="{{ route('khach-hang.don-hang.tra-hang.store', $donHang->id) }}" enctype="multipart/form-data">

            @csrf

            <h2>Thông tin sản phẩm trả hàng</h2>

            <div class="dh-truong">

                <label for="ly_do">
                    Lý do trả hàng *
                </label>

                <select name="ly_do" id="ly_do" required>

                    <option value="">
                        -- Chọn lý do --
                    </option>

                    @foreach([
                            'Giao sai sản phẩm',
                            'Sản phẩm bị hỏng',
                            'Sản phẩm không đúng mô tả',
                            'Thiếu sản phẩm',
                            'Sản phẩm có vấn đề về chất lượng',
                            'Lý do khác'
                        ] as $lyDo)

                        <option value="{{ $lyDo }}" @selected(old('ly_do') === $lyDo)>
                            {{ $lyDo }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Mo ta --}}
            <div class="dh-truong">

                <label for="mo_ta">
                    Mô tả chi tiết *
                </label>

                <textarea name="mo_ta" id="mo_ta" required rows="5" maxlength="3000"
                    placeholder="Mô tả tình trạng sản phẩm và lý do trả hàng...">{{ old('mo_ta') }}</textarea>

            </div>

            {{-- Minh chung --}}
            <div class="dh-truong dh-tailen">

                <label for="minh_chung">
                    Ảnh/video minh chứng *
                </label>

                <input type="file" name="minh_chung[]" id="minh_chung" accept=".jpg,.jpeg,.png,.webp,.mp4,.mov" multiple
                    required>

                <small>
                    Tối đa 5 tệp, mỗi tệp tối đa 20 MB.
                    Chấp nhận JPG, PNG, WEBP, MP4 và MOV.
                </small>

            </div>

            {{-- Thong tin hoan tien --}}
            <h2>Thông tin hoàn tiền</h2>

            <div class="dh-luoiform">

                <div class="dh-truong">

                    <label for="so_tien_de_nghi">
                        Số tiền đề nghị hoàn (VNĐ) *
                    </label>

                    <input type="number" name="so_tien_de_nghi" id="so_tien_de_nghi" min="1" max="{{ $donHang->tong_tien }}"
                        step="1" required value="{{ old('so_tien_de_nghi', $donHang->tong_tien) }}">

                    <small>
                        Số tiền thực tế sẽ do cửa hàng
                        kiểm tra và phê duyệt.
                    </small>

                </div>

                <div class="dh-truong">

                    <label for="phuong_thuc_hoan_tien">
                        Phương thức nhận tiền hoàn *
                    </label>

                    <select name="phuong_thuc_hoan_tien" id="phuong_thuc_hoan_tien" required>

                        <option value="chuyen_khoan" @selected(old('phuong_thuc_hoan_tien') !== 'cod')>
                            Chuyển khoản ngân hàng
                        </option>

                        <option value="cod" @selected(old('phuong_thuc_hoan_tien') === 'cod')>
                            Nhận tiền mặt
                        </option>

                    </select>

                </div>

            </div>

            {{-- Thong tin ngan hang --}}
            <div id="thong-tin-ngan-hang" class="dh-nganhang">

                <div class="dh-truong">

                    <label for="ten_ngan_hang">
                        Tên ngân hàng *
                    </label>

                    <input type="text" name="ten_ngan_hang" id="ten_ngan_hang" maxlength="100"
                        value="{{ old('ten_ngan_hang') }}" placeholder="Ví dụ: Vietcombank">

                </div>

                <div class="dh-truong">

                    <label for="so_tai_khoan">
                        Số tài khoản *
                    </label>

                    <input type="text" name="so_tai_khoan" id="so_tai_khoan" maxlength="50"
                        value="{{ old('so_tai_khoan') }}" placeholder="Nhập số tài khoản nhận tiền">

                </div>

                <div class="dh-truong">

                    <label for="ten_chu_tai_khoan">
                        Tên chủ tài khoản *
                    </label>

                    <input type="text" name="ten_chu_tai_khoan" id="ten_chu_tai_khoan" maxlength="150"
                        value="{{ old('ten_chu_tai_khoan') }}" placeholder="Nhập tên chủ tài khoản">

                </div>

            </div>

            <div class="dh-thongbao">

                Yêu cầu sẽ được cửa hàng xem xét.
                Việc gửi yêu cầu không đồng nghĩa với việc
                đã được chấp thuận hoặc đã hoàn tiền.

            </div>

            <button type="submit" class="dh-nut dh-guiform">
                Gửi yêu cầu trả hàng
            </button>

        </form>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const phuongThuc = document.getElementById(
                'phuong_thuc_hoan_tien'
            );

            const nganHang = document.getElementById(
                'thong-tin-ngan-hang'
            );

            const cacTruong = [
                document.getElementById('ten_ngan_hang'),
                document.getElementById('so_tai_khoan'),
                document.getElementById('ten_chu_tai_khoan')
            ];

            function capNhat() {

                const chuyenKhoan = phuongThuc.value === 'chuyen_khoan';

                nganHang.style.display = chuyenKhoan
                    ? 'block'
                    : 'none';

                cacTruong.forEach(function (truong) {
                    truong.required = chuyenKhoan;
                });

            }

            phuongThuc.addEventListener('change', capNhat);

            capNhat();

        });
    </script>
@endpush