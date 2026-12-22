@extends('layouts.xacthuc')

@section('title', 'Xác thực email - Lê Gia Phát Water')

@section('content')

    <div class="xt-dautrang">

        <span class="xt-email" aria-hidden="true">
            ✉
        </span>

        <h1>Xác thực địa chỉ email</h1>

    </div>

    {{-- Thong bao thanh cong --}}
    @if (session('thanh_cong'))

        <div class="xt-thongbao xt-thanhcong" role="status">

            {{ session('thanh_cong') }}

        </div>

    @endif

    {{-- Thong tin email --}}
    <p class="xt-huongdan">

        Chúng tôi đã gửi một liên kết xác thực đến địa chỉ:

    </p>

    <div class="xt-diachiemail">

        <strong>
            {{ auth()->user()->email }}
        </strong>

    </div>

    <p class="xt-huongdan">

        Vui lòng mở hộp thư (hoặc thư mục Spam)
        và nhấn vào liên kết để kích hoạt tài khoản.

    </p>

    {{-- Gui lai email xac thuc --}}
    <form class="xt-form" method="POST" action="{{ route('verification.send') }}">

        @csrf

        <button class="xt-nut" type="submit">

            Gửi lại email xác thực

        </button>

    </form>

@endsection