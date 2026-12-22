@extends('layouts.trangchu')

@section('title', $sanPham->ten_san_pham . ' - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="/css/homepage.css">
    <link rel="stylesheet" href="/css/chitietsanpham.css">
@endpush

@section('content')

    @php
        $giaGoc = (float) $sanPham->gia_ban;
        $giaSauGiam = (float) ($giaKhuyenMai ?? $giaGoc);
        $soTienGiam = max(0, $giaGoc - $giaSauGiam);
        $coGiamGia = $soTienGiam > 0;
    @endphp

    <section class="container chitietsanpham">

        {{-- Duong dan --}}
        <nav class="duongdanchitiet" aria-label="Đường dẫn">

            <a href="{{ route('trang-chu') }}">Trang chủ</a>

            <span aria-hidden="true">›</span>

            <a href="{{ route('san-pham.index') }}">Sản phẩm</a>

            <span aria-hidden="true">›</span>

            <span aria-current="page">
                {{ $sanPham->ten_san_pham }}
            </span>

        </nav>

        <div class="khungchitiet">

            {{-- Hinh anh san pham --}}
            <div class="anhchitiet">

                @if (filled($nhanKhuyenMai ?? null))

                    <span class="nhankhuyenmaichitiet">
                        {{ $nhanKhuyenMai }}
                    </span>

                @endif

                @if ($sanPham->hinh_anh)

                    <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}" alt="{{ $sanPham->ten_san_pham }}">

                @else

                    <span class="anhtrongchitiet" aria-hidden="true">💧</span>

                @endif

            </div>

            {{-- Thong tin san pham --}}
            <div class="thongtinchitiet">

                @if ($sanPham->thuong_hieu)

                    <span class="thuonghieuchitiet">
                        {{ $sanPham->thuong_hieu }}
                    </span>

                @endif

                <h1>{{ $sanPham->ten_san_pham }}</h1>

                {{-- Khuyen mai --}}
                @if (filled($nhanKhuyenMai ?? null))

                    <div class="khuyenmaichitiet">

                        <span aria-hidden="true">🎁</span>

                        <div>

                            <strong>{{ $nhanKhuyenMai }}</strong>

                            @if (filled($khuyenMai?->tieu_de))

                                <small>{{ $khuyenMai->tieu_de }}</small>

                            @endif

                        </div>

                    </div>

                @endif

                {{-- Gia ban --}}
                <div class="giachitiet">

                    <span class="nhangia">Giá bán</span>

                    @if ($coGiamGia)

                        <del>
                            {{ number_format($giaGoc, 0, ',', '.') }}đ
                        </del>

                        <strong>
                            {{ number_format($giaSauGiam, 0, ',', '.') }}đ
                        </strong>

                        <span class="tietkiemchitiet">
                            Tiết kiệm {{ number_format($soTienGiam, 0, ',', '.') }}đ
                        </span>

                    @else

                        <strong>
                            {{ number_format($giaGoc, 0, ',', '.') }}đ
                        </strong>

                    @endif

                </div>

                {{-- Thong so --}}
                <dl class="thongsosanpham">

                    @if ($sanPham->thuong_hieu)

                        <div>
                            <dt>Thương hiệu</dt>
                            <dd>{{ $sanPham->thuong_hieu }}</dd>
                        </div>

                    @endif

                    @if ($sanPham->dung_tich)

                        <div>
                            <dt>Dung tích</dt>
                            <dd>{{ $sanPham->dung_tich }}</dd>
                        </div>

                    @endif

                    @if ($sanPham->don_vi_tinh)

                        <div>
                            <dt>Đơn vị tính</dt>
                            <dd>{{ $sanPham->don_vi_tinh }}</dd>
                        </div>

                    @endif

                    <div>
                        <dt>Tình trạng</dt>
                        <dd class="trangthaisanpham">Đang kinh doanh</dd>
                    </div>

                </dl>

                @if ($sanPham->co_vo_binh)

                    <p class="luuyvobinh">
                        Sản phẩm có vỏ bình. Bạn có thể khai báo vỏ đổi trong giỏ hàng.
                    </p>

                @endif

                {{-- Nhap so luong va them gio hang --}}
                <label for="soluongchitiet" class="nhansoluong">
                    Số lượng
                </label>

                <form action="{{ route('gio-hang.them') }}" method="POST" class="form-them-gio-hang formchitiet">

                    @csrf

                    <input type="hidden" name="san_pham_id" value="{{ $sanPham->id }}">

                    <input id="soluongchitiet" type="number" name="so_luong" class="product-quantity soluongchitiet"
                        value="1" min="1" max="100" step="1" required inputmode="numeric">

                    <button type="submit" class="product-action nutthemchitiet">

                        🛒 Thêm vào giỏ hàng

                    </button>

                </form>

                <a class="nutxemgio" href="{{ route('gio-hang.index') }}">

                    Xem giỏ hàng →

                </a>

            </div>

        </div>

        {{-- Mo ta chi tiet --}}
        <div class="motachitiet">

            <h2>Mô tả sản phẩm</h2>

            @if (filled($sanPham->mo_ta))

                <div class="noidungmota">
                    {!! nl2br(e($sanPham->mo_ta)) !!}
                </div>

            @else

                <p class="motatrong">
                    Sản phẩm hiện chưa có mô tả chi tiết.
                </p>

            @endif

        </div>

        <a class="quaylaidanhmuc" href="{{ route('san-pham.index') }}">

            ← Quay lại danh sách sản phẩm

        </a>

        {{-- Thong bao AJAX --}}
        <div id="thong-bao-gio-hang" class="gh-toast" role="status" aria-live="polite">

            <span id="bieu-tuong-thong-bao">✓</span>

            <span id="noi-dung-thong-bao">
                Đã thêm vào giỏ hàng!
            </span>

        </div>

    </section>

@endsection

@push('scripts')
    <script src="/js/homepage.js" defer></script>
@endpush