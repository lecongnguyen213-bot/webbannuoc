<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Cửa hàng nước uống</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eef5fb;
            font-family: Arial, sans-serif;
            padding: 20px 0;
        }

        .hop-dang-ky {
            width: 100%;
            max-width: 440px;
            margin: 20px;
            padding: 35px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #0874b9;
            font-size: 26px;
            margin: 0 0 8px;
        }

        .mo-ta {
            text-align: center;
            color: #666;
            margin: 0 0 26px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 11px 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #0874b9;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 6px;
            background: #0874b9;
            border: none;
            border-radius: 7px;
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #055c94;
        }

        .thong-bao-loi {
            padding: 12px;
            margin-bottom: 18px;
            background: #fff0f0;
            color: #b42318;
            border-radius: 7px;
            font-size: 14px;
        }

        .lien-ket {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            line-height: 1.8;
        }

        .lien-ket a {
            color: #0874b9;
            text-decoration: none;
            font-weight: bold;
        }

        .lien-ket a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="hop-dang-ky">
        <h1>Đăng ký tài khoản</h1>
        <p class="mo-ta">Hệ thống bán nước uống trực tuyến</p>

        @if ($errors->any())
            <div class="thong-bao-loi">
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('xu-ly-dang-ky') }}">
            @csrf

            <label for="name">Họ và tên</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nhập họ và tên"
                autocomplete="name"
                required
                autofocus
            >

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Nhập email"
                autocomplete="email"
                required
            >

            <label for="so_dien_thoai">Số điện thoại</label>
            <input
                type="text"
                id="so_dien_thoai"
                name="so_dien_thoai"
                value="{{ old('so_dien_thoai') }}"
                placeholder="Nhập số điện thoại (tùy chọn)"
                autocomplete="tel"
            >

            <label for="dia_chi">Địa chỉ giao hàng</label>
            <input
                type="text"
                id="dia_chi"
                name="dia_chi"
                value="{{ old('dia_chi') }}"
                placeholder="Nhập địa chỉ (tùy chọn)"
                autocomplete="street-address"
            >

            <label for="password">Mật khẩu</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)"
                autocomplete="new-password"
                required
            >

            <label for="password_confirmation">Nhập lại mật khẩu</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Nhập lại mật khẩu"
                autocomplete="new-password"
                required
            >

            <button type="submit">Đăng ký</button>
        </form>

        <div class="lien-ket">
            <div>Đã có tài khoản? <a href="{{ route('dang-nhap') }}">Đăng nhập ngay</a></div>
            <div><a href="{{ route('trang-chu') }}">Quay về trang chủ</a></div>
        </div>
    </main>
</body>
</html>