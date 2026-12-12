<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực email - Cửa hàng nước uống</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eef5fb;
            font-family: Arial, sans-serif;
        }
        .hop-xac-thuc {
            width: 100%;
            max-width: 460px;
            margin: 20px;
            padding: 35px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        h1 {
            color: #0874b9;
            font-size: 24px;
            margin: 0 0 12px;
        }
        p {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 22px;
        }
        .thong-bao-thanh-cong {
            padding: 12px;
            margin-bottom: 20px;
            background: #e8f7ec;
            color: #176c35;
            border-radius: 7px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 13px;
            background: #0874b9;
            border: none;
            border-radius: 7px;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #055c94;
        }
        .lien-ket {
            margin-top: 20px;
            font-size: 14px;
        }
        .lien-ket a {
            color: #0874b9;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="hop-xac-thuc">
        <h1>Xác thực địa chỉ email</h1>

        @if (session('thanh_cong'))
            <div class="thong-bao-thanh-cong">
                {{ session('thanh_cong') }}
            </div>
        @endif

        <p>
            Chúng tôi đã gửi một liên kết xác thực đến địa chỉ
            <strong>{{ auth()->user()->email }}</strong>.<br>
            Vui lòng mở hộp thư (hoặc thư mục Spam) và nhấn vào liên kết để kích hoạt tài khoản.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit">Gửi lại email xác thực</button>
        </form>

        <div class="lien-ket">
            <a href="{{ route('trang-chu') }}">Quay về trang chủ</a>
        </div>
    </main>
</body>
</html>