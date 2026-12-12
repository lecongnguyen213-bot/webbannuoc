<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập - Cửa hàng nước uống</title>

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
        }

        .hop-dang-nhap {
            width: 100%;
            max-width: 420px;
            margin: 20px;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #0874b9;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .mo-ta {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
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
            background: #0874b9;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #055c94;
        }

        .thong-bao-loi {
            padding: 12px;
            margin-bottom: 20px;
            background: #fff0f0;
            color: #b42318;
            border-radius: 7px;
            font-size: 14px;
        }

        .thong-bao-thanh-cong {
            padding: 12px;
            margin-bottom: 20px;
            background: #e8f7ec;
            color: #176c35;
            border-radius: 7px;
            font-size: 14px;
        }

        .lien-ket {
            margin-top: 22px;
            text-align: center;
        }

        .lien-ket a {
            color: #0874b9;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <main class="hop-dang-nhap">

        <h1>Đăng nhập</h1>

        <p class="mo-ta">
            Hệ thống bán nước uống trực tuyến
        </p>

        @if (session('thanh_cong'))
            <div class="thong-bao-thanh-cong">
                {{ session('thanh_cong') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="thong-bao-loi">
                @foreach ($errors->all() as $loi)
                    <div>{{ $loi }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('xu-ly-dang-nhap') }}">
            @csrf

            <label for="email">Email</label>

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

            <label for="password">Mật khẩu</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Nhập mật khẩu"
                autocomplete="current-password"
                required
            >

            <button type="submit">
                Đăng nhập
            </button>
        </form>

        <div class="lien-ket">
            <a href="{{ route('dang-ky') }}">Đăng ký</a>
            <br>
            <a href="{{ route('trang-chu') }}">
                Quay về trang chủ
            </a>
        </div>

    </main>
</body>
</html>
