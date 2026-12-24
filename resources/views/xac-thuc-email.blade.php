@extends('layouts.xacthuc')

@section('title', 'Xác thực email - Lê Gia Phát Water')

@section('content')

    @if (($ketQua ?? null) === 'thanh_cong')

        {{-- Xac thuc thanh cong --}}
        <div class="xt-dautrang">

            <span class="xt-email" aria-hidden="true">
                ✔
            </span>

            <h1>Xác thực thành công</h1>

        </div>

        <div class="xt-thongbao xt-thanhcong" role="status">
            {{ $thongBaoKetQua }}
        </div>

        @auth

            @if ($cungTaiKhoan ?? false)

                <p class="xt-huongdan">
                    Email của bạn đã được xác thực.
                    Bạn có thể tiếp tục mua hàng.
                </p>

                <div class="xt-form">
                    <a
                        class="xt-nut"
                        href="{{ route('verification.notice') }}"
                    >
                        Tiếp tục
                    </a>
                </div>

            @else

                <p class="xt-huongdan">
                    Email đã được xác thực, nhưng phiên đăng nhập
                    hiện tại thuộc một tài khoản khác.
                    Tài khoản đang đăng nhập không bị thay đổi.
                </p>

                <form
                    class="xt-form"
                    method="POST"
                    action="{{ route('dang-xuat') }}"
                >
                    @csrf

                    <button class="xt-nut" type="submit">
                        Đăng xuất để đổi tài khoản
                    </button>
                </form>

                <div class="xt-lienket">
                    <a href="{{ route('trang-chu') }}">
                        Về trang chủ
                    </a>
                </div>

            @endif

        @else

            <p class="xt-huongdan">
                Vui lòng đăng nhập để tiếp tục sử dụng tài khoản.
            </p>

            <div class="xt-form">
                <a
                    class="xt-nut"
                    href="{{ route('dang-nhap') }}"
                >
                    Đăng nhập ngay
                </a>
            </div>

        @endauth

    @elseif (($ketQua ?? null) === 'loi')

        {{-- Link khong hop le --}}
        <div class="xt-dautrang">

            <span class="xt-email" aria-hidden="true">
                !
            </span>

            <h1>Không thể xác thực email</h1>

        </div>

        <div class="xt-thongbao xt-loi" role="alert">
            {{ $thongBaoKetQua }}
        </div>

        @auth

            @if (!auth()->user()->hasVerifiedEmail())

                <form
                    class="xt-form"
                    method="POST"
                    action="{{ route('verification.send') }}"
                >
                    @csrf

                    <button type="submit" class="xt-nut">
                        Gửi lại email xác thực
                    </button>
                </form>

            @endif

            <div class="xt-lienket">

                <a href="{{ route('trang-chu') }}">
                    Về trang chủ
                </a>

                <form method="POST"
                    action="{{ route('dang-xuat') }}">
                    @csrf

                    <button class="xt-nut" type="submit">
                        Đăng xuất
                    </button>
                </form>

            </div>

        @else

            <div class="xt-form">

                <a
                    class="xt-nut"
                    href="{{ route('dang-nhap') }}"
                >
                    Đăng nhập để gửi lại email
                </a>

            </div>

        @endauth

    @else

        {{-- Cho xac thuc email --}}
        <div class="xt-dautrang">

            <span class="xt-email" aria-hidden="true">
                ✉
            </span>

            <h1>Xác thực địa chỉ email</h1>

            <p>Chỉ còn một bước để hoàn thành đăng ký.</p>

        </div>

        @if (session('thanh_cong'))
            <div
                class="xt-thongbao xt-thanhcong"
                role="status"
            >
                {{ session('thanh_cong') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                class="xt-thongbao xt-loi"
                role="alert"
            >
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        <p class="xt-huongdan">
            Vui lòng kiểm tra hộp thư của địa chỉ:
        </p>

        <div class="xt-diachiemail">
            <strong>{{ auth()->user()->email }}</strong>
        </div>

        <p class="xt-huongdan">
            Mở email xác thực và nhấn vào liên kết để kích hoạt
            tài khoản. Nếu không tìm thấy email, hãy kiểm tra
            thư mục Spam hoặc yêu cầu gửi lại.
        </p>

        <form
            class="xt-form"
            method="POST"
            action="{{ route('verification.send') }}"
        >
            @csrf

            <button class="xt-nut" type="submit">
                Gửi lại email xác thực
            </button>
        </form>

        <div class="xt-lienket">
            <a href="{{ route('verification.notice') }}">
                Tôi đã xác thực, tiếp tục
            </a>
        </div>

        <div class="xt-lienket">
            <a href="{{ route('trang-chu') }}">
                Về trang chủ
            </a>
        </div>

        <form
            class="xt-form"
            method="POST"
            action="{{ route('dang-xuat') }}"
        >
            @csrf

            <button class="xt-nut" type="submit">
                Đăng xuất
            </button>
        </form>

    @endif

@endsection