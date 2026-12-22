<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Lê Gia Phát Water')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/xacthuc.css') }}">
</head>

<body>

    <main class="xacthuc">

        <div class="xt-bocuc">

            {{-- Cot thuong hieu --}}
            <aside class="xt-thuonghieu">

                {{-- Hieu ung bong nuoc --}}
                <div class="xt-bongnuoc" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                {{-- Logo --}}
                {{-- Logo --}}
                <a class="xt-logo" href="{{ route('trang-chu') }}">

                    @if ($cauHinhTrangChu?->logo)

                        <img src="{{ asset('storage/' . $cauHinhTrangChu->logo) }}" alt="Logo" class="xt-logo-image">

                    @else

                        <span class="xt-giotnuoc" aria-hidden="true">
                            💧
                        </span>

                    @endif

                    {{ $cauHinhTrangChu?->ten_website ?: 'Lê Gia Phát Water' }}

                </a>

                <div class="xt-noidungthuonghieu">

                    <h2>
                        Nước uống cho gia đình và doanh nghiệp
                    </h2>

                    <p>
                        Mua sắm và theo dõi đơn hàng trực tuyến.
                    </p>

                </div>

                <a class="xt-ve" href="{{ route('trang-chu') }}">
                    ← Quay về trang chủ
                </a>

            </aside>

            {{-- Cot noi dung --}}
            <section class="xt-noidung">

                @yield('content')

            </section>

        </div>

    </main>

    {{-- Hien an mat khau tren giao dien --}}
    <script>

        document.querySelectorAll('[data-hienmatkhau]').forEach(function (nut) {

            const truong = document.getElementById(
                nut.dataset.hienmatkhau
            );

            if (!truong) return;

            nut.hidden = false;

            nut.addEventListener('click', function () {

                const dangHien = truong.type === 'password';

                truong.type = dangHien
                    ? 'text'
                    : 'password';

                nut.textContent = dangHien
                    ? 'Ẩn'
                    : 'Hiện';

                nut.setAttribute(
                    'aria-pressed',
                    String(dangHien)
                );

            });

        });

    </script>

</body>

</html>