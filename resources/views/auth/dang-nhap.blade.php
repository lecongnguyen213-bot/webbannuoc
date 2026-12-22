@extends('layouts.xacthuc')

@section('title', 'Đăng nhập - Lê Gia Phát Water')

@section('content')

    {{-- Tieu de --}}
    <div class="xt-dautrang">

        <h1>Đăng nhập</h1>

        <p>Chào mừng bạn quay trở lại!</p>

    </div>

    {{-- Thong bao thanh cong --}}
    @if (session('thanh_cong'))

        <div class="xt-thongbao xt-thanhcong" role="status">

            {{ session('thanh_cong') }}

        </div>

    @endif

    {{-- Thong bao loi --}}
    @if ($errors->any())

        <div class="xt-thongbao xt-loi" role="alert">

            @foreach ($errors->all() as $loi)

                <div>{{ $loi }}</div>

            @endforeach

        </div>

    @endif

    {{-- Form dang nhap --}}
    <form
        class="xt-form"
        method="POST"
        action="{{ route('xu-ly-dang-nhap') }}"
    >

        @csrf

        <div class="xt-truong">

            <label for="email">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Nhập email"
                autocomplete="username"
                required
                autofocus
            >

        </div>

        <div class="xt-truong">

            <label for="password">
                Mật khẩu
            </label>

            <div class="xt-matkhau">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Nhập mật khẩu"
                    autocomplete="current-password"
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

        <button class="xt-nut" type="submit">
            Đăng nhập
        </button>

    </form>

    {{-- Lien ket dang ky --}}
    <div class="xt-lienket">

        Chưa có tài khoản?

        <a href="{{ route('dang-ky') }}">
            Đăng ký ngay
        </a>

    </div>

@endsection