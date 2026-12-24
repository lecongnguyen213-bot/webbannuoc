@extends('layouts.xacthuc')

@section('title', 'Đăng ký tài khoản - Lê Gia Phát Water')

@section('content')

    <div class="xt-dautrang">
        <h1>Đăng ký tài khoản</h1>
        <p>Điền thông tin để tạo tài khoản mua hàng.</p>
    </div>

    @if ($errors->any())
        <div class="xt-thongbao xt-loi" role="alert">
            @foreach ($errors->all() as $loi)
                <div>{{ $loi }}</div>
            @endforeach
        </div>
    @endif

    <form
        class="xt-form"
        method="POST"
        action="{{ route('xu-ly-dang-ky') }}"
    >
        @csrf

        <div class="xt-luoi">

            {{-- Ho va ten --}}
            <div class="xt-truong">
                <label for="name">Họ và tên</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nhập họ và tên"
                    autocomplete="name"
                    maxlength="191"
                    required
                    autofocus
                >
            </div>

            {{-- Email --}}
            <div class="xt-truong">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Nhập email"
                    autocomplete="email"
                    maxlength="191"
                    required
                >
            </div>

            {{-- So dien thoai --}}
            <div class="xt-truong">
                <label for="so_dien_thoai">
                    Số điện thoại <small>(tùy chọn)</small>
                </label>

                <input
                    type="tel"
                    id="so_dien_thoai"
                    name="so_dien_thoai"
                    value="{{ old('so_dien_thoai') }}"
                    placeholder="Nhập số điện thoại"
                    autocomplete="tel"
                    maxlength="20"
                >
            </div>

            {{-- Dia chi --}}
            <div class="xt-truong">
                <label for="dia_chi">
                    Địa chỉ giao hàng <small>(tùy chọn)</small>
                </label>

                <input
                    type="text"
                    id="dia_chi"
                    name="dia_chi"
                    value="{{ old('dia_chi') }}"
                    placeholder="Nhập địa chỉ"
                    autocomplete="street-address"
                    maxlength="500"
                >
            </div>

            {{-- Mat khau --}}
            <div class="xt-truong">
                <label for="password">Mật khẩu</label>

                <div class="xt-matkhau">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Tối thiểu 8 ký tự"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                    <button
                        type="button"
                        class="xt-hienmatkhau"
                        data-hienmatkhau="password"
                        aria-controls="password"
                        aria-label="Hiện mật khẩu"
                        aria-pressed="false"
                        hidden
                    >
                        Hiện
                    </button>

                </div>
            </div>

            {{-- Xac nhan mat khau --}}
            <div class="xt-truong">

                <label for="password_confirmation">
                    Nhập lại mật khẩu
                </label>

                <div class="xt-matkhau">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Nhập lại mật khẩu"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                    <button
                        type="button"
                        class="xt-hienmatkhau"
                        data-hienmatkhau="password_confirmation"
                        aria-controls="password_confirmation"
                        aria-label="Hiện mật khẩu xác nhận"
                        aria-pressed="false"
                        hidden
                    >
                        Hiện
                    </button>

                </div>
            </div>

        </div>

        <button type="submit" class="xt-nut">
            Đăng ký
        </button>

    </form>

    <div class="xt-lienket">
        Đã có tài khoản?

        <a href="{{ route('dang-nhap') }}">
            Đăng nhập ngay
        </a>
    </div>

@endsection