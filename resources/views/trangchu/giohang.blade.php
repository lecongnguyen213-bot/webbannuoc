@extends('layouts.trangchu')

@section('title', 'Giỏ hàng - Lê Gia Phát Water')

@push('styles')
    <link rel="stylesheet" href="/css/giohang.css">
@endpush

@section('content')

    @php
        $quaTang = $ketQuaKhuyenMai['san_pham_tang'];

        $soLuongTang = (int) $ketQuaKhuyenMai['so_luong_qua_tang'];

        $coQuaTang = $quaTang && $soLuongTang > 0;

        $giaTriQuaTang = $coQuaTang
            ? (float) $quaTang->gia_ban * $soLuongTang
            : 0;

        $tongTruocKhuyenMai = (float) $tongTien + $giaTriQuaTang;

        $tongSauKhuyenMai = (float) $ketQuaKhuyenMai['tong_tien_sau_giam'];

        $mienPhiShip = (bool) $ketQuaKhuyenMai['duoc_mien_phi_ship'];

        $phiShipPhaiTra = $mienPhiShip
            ? 0
            : ($phiGiaoHang === null ? null : max(0, (float) $phiGiaoHang));

        $tongTienCocVo = (float) ($tongTienCocVo ?? 0);

        $tongThanhToan = $phiShipPhaiTra === null
            ? null
            : $tongSauKhuyenMai + $tongTienCocVo + $phiShipPhaiTra;
    @endphp

    <section class="container giohang">

        {{-- Tieu de gio hang --}}
        <header class="tieudegiohang">

            <div>

                <nav class="duongdangiohang" aria-label="Đường dẫn">

                    <a href="{{ route('trang-chu') }}">Trang chủ</a>

                    <span aria-hidden="true">›</span>

                    <span aria-current="page">Giỏ hàng</span>

                </nav>

                <h1>Giỏ hàng của bạn</h1>

                <p>Kiểm tra sản phẩm và số lượng trước khi đặt hàng.</p>

            </div>

            <span class="soluonggiohang">

                {{ count($danhSach) }} loại sản phẩm

            </span>

        </header>

        {{-- Canh bao ton kho --}}
        @if (!empty($ketQuaKhuyenMai['san_pham_thieu_kho']))

            <div class="thongbaogiohang thongbaoloi" role="alert">

                <strong>Một số sản phẩm không đủ tồn kho:</strong>

                <ul>

                    @foreach ($ketQuaKhuyenMai['san_pham_thieu_kho'] as $item)

                        <li>
                            {{ $item['ten_san_pham'] }}:
                            bạn chọn {{ $item['so_luong_mua'] }},
                            hiện chỉ còn {{ $item['so_luong_kha_dung'] }}.
                        </li>

                    @endforeach

                </ul>

                Vui lòng điều chỉnh số lượng trước khi đặt hàng.

            </div>

        @endif

        {{-- Canh bao qua tang --}}
        @if (!empty($ketQuaKhuyenMai['thong_bao_qua_tang']))

            <div class="thongbaogiohang thongbaocanhbao" role="alert">

                {{ $ketQuaKhuyenMai['thong_bao_qua_tang'] }}

            </div>

        @endif

        {{-- Thong bao thanh cong --}}
        @if (session('thanh_cong'))

            <div class="thongbaogiohang thongbaothanhcong" role="status">

                {{ session('thanh_cong') }}

            </div>

        @endif

        {{-- Thong bao loi --}}
        @if (session('loi'))

            <div class="thongbaogiohang thongbaoloi" role="alert">

                {{ session('loi') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="thongbaogiohang thongbaoloi" role="alert">

                @foreach ($errors->all() as $loi)

                    <div>{{ $loi }}</div>

                @endforeach

            </div>

        @endif

        @if (count($danhSach) > 0)

            <div class="bocucgiohang">

                {{-- Danh sach san pham --}}
                <div class="khunggiohang">

                    <h2 class="tieudekhung">

                        Sản phẩm trong giỏ ({{ count($danhSach) }})

                    </h2>

                    @foreach ($danhSach as $item)

                        @php
                            $sanPham = $item['san_pham'];
                        @endphp

                        <article class="hangsanpham">

                            {{-- Hinh anh --}}
                            <div class="anhgiohang">

                                @if ($sanPham->hinh_anh)

                                    <img src="{{ asset('storage/' . $sanPham->hinh_anh) }}"
                                         alt="{{ $sanPham->ten_san_pham }}"
                                         loading="lazy">

                                @else

                                    <span aria-hidden="true">💧</span>

                                @endif

                            </div>

                            {{-- Thong tin --}}
                            <div class="thongtinsanphamgio">

                                <span class="thuonghieugio">
                                    {{ $sanPham->thuong_hieu }}
                                </span>

                                <h3>{{ $sanPham->ten_san_pham }}</h3>

                                <div class="thongsogio">

                                    Dung tích: {{ $sanPham->dung_tich }}

                                    · {{ $sanPham->don_vi_tinh }}

                                </div>

                                <div class="dongiagio">

                                    {{ number_format($item['don_gia'], 0, ',', '.') }}đ

                                    / {{ $sanPham->don_vi_tinh }}

                                </div>

                                <div class="thaotacgio">

                                    {{-- Cap nhat so luong --}}
                                    <form action="{{ route('gio-hang.cap-nhat', $sanPham->id) }}"
                                          method="POST"
                                          class="formcapnhat">

                                        @csrf
                                        @method('PATCH')

                                        <input type="number"
                                               name="so_luong"
                                               value="{{ $item['so_luong'] }}"
                                               min="1"
                                               max="100"
                                               step="1"
                                               required
                                               inputmode="numeric"
                                               class="soluongcapnhat"
                                               aria-label="Số lượng {{ $sanPham->ten_san_pham }}">

                                        <button type="submit" class="nutcapnhat">

                                            Cập nhật

                                        </button>

                                    </form>

                                    {{-- Xoa san pham --}}
                                    <form action="{{ route('gio-hang.xoa', $sanPham->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="nutxoa">

                                            Xóa

                                        </button>

                                    </form>

                                    <strong class="thanhtiengio">

                                        {{ number_format($item['thanh_tien'], 0, ',', '.') }}đ

                                    </strong>

                                </div>

                            </div>

                        </article>

                    @endforeach

                    {{-- Khai bao vo binh --}}
                    @if (!empty($nhomVoBinh))

                        <div class="khungvobinh">

                            <h3>♻️ Đổi vỏ bình theo thương hiệu</h3>

                            <p>
                                Chỉ nhận vỏ cùng thương hiệu, có thể khác dung tích.
                                Bình khuyến mãi được tặng cũng cần đổi vỏ hoặc đặt cọc.
                                Số vỏ khai báo sẽ được xác nhận khi giao hàng.
                            </p>

                            <form action="{{ route('gio-hang.cap-nhat-vo') }}"
                                  method="POST">

                                @csrf

                                @foreach ($nhomVoBinh as $ma => $nhom)

                                    <div class="hangvobinh">

                                        <label for="vo-{{ $ma }}">

                                            {{ $nhom['thuong_hieu'] }}

                                            <small>

                                                Cần {{ $nhom['so_binh'] }} vỏ
                                                (gồm cả quà tặng nếu có)

                                                · Cần cọc {{ $nhom['so_vo_coc'] }} vỏ

                                            </small>

                                        </label>

                                        <div class="nhapvobinh">

                                            <input type="number"
                                                   id="vo-{{ $ma }}"
                                                   class="soluongcapnhat"
                                                   name="vo_doi[{{ $ma }}]"
                                                   value="{{ $nhom['so_vo_doi'] }}"
                                                   min="0"
                                                   max="{{ $nhom['so_binh'] }}"
                                                   step="1"
                                                   required
                                                   inputmode="numeric"
                                                   aria-label="Số vỏ {{ $nhom['thuong_hieu'] }} trả lại">

                                            <small>Vỏ trả lại</small>

                                        </div>

                                        <strong>

                                            {{ number_format($nhom['tien_coc'], 0, ',', '.') }}đ cọc

                                        </strong>

                                    </div>

                                @endforeach

                                <button class="nutcapnhatvo" type="submit">

                                    Cập nhật vỏ đổi

                                </button>

                            </form>

                        </div>

                    @endif

                    {{-- Qua tang khuyen mai --}}
                    @if ($coQuaTang)

                        <article class="hangsanpham hangquatang">

                            <div class="anhgiohang">

                                @if ($quaTang->hinh_anh)

                                    <img src="{{ asset('storage/' . $quaTang->hinh_anh) }}"
                                         alt="{{ $quaTang->ten_san_pham }}"
                                         loading="lazy">

                                @else

                                    <span aria-hidden="true">🎁</span>

                                @endif

                            </div>

                            <div class="thongtinsanphamgio">

                                <span class="nhanquatang">

                                    🎁 QUÀ TẶNG KHUYẾN MÃI

                                </span>

                                <span class="thuonghieugio">

                                    {{ $quaTang->thuong_hieu }}

                                </span>

                                <h3>{{ $quaTang->ten_san_pham }}</h3>

                                <div class="thongsogio">

                                    Dung tích: {{ $quaTang->dung_tich }}

                                    · {{ $quaTang->don_vi_tinh }}

                                </div>

                                <div class="giaquatang">

                                    <del>

                                        {{ number_format($quaTang->gia_ban, 0, ',', '.') }}đ

                                    </del>

                                    <strong>MIỄN PHÍ</strong>

                                </div>

                                <div class="soluongquatang">

                                    Số lượng tặng: {{ $soLuongTang }}

                                </div>

                                <strong>Thành tiền: 0đ</strong>

                            </div>

                        </article>

                    @endif

                </div>

                {{-- Tom tat don hang --}}
                <aside class="khunggiohang tomtatgiohang">

                    <h2 class="tieudekhung">Tóm tắt đơn hàng</h2>

                    <div class="noidungtomtat">

                        @foreach ($danhSach as $item)

                            <div class="hangtomtat">

                                <div>

                                    <strong>
                                        {{ $item['san_pham']->ten_san_pham }}
                                    </strong>

                                    <small>

                                        {{ number_format($item['don_gia'], 0, ',', '.') }}đ

                                        × {{ $item['so_luong'] }}

                                    </small>

                                </div>

                                <strong>
                                    {{ number_format($item['thanh_tien'], 0, ',', '.') }}đ
                                </strong>

                            </div>

                        @endforeach

                        @if ($coQuaTang)

                            <div class="hangtomtat tomtatquatang">

                                <div>

                                    <strong>
                                        🎁 {{ $quaTang->ten_san_pham }}
                                    </strong>

                                    <small>Quà tặng × {{ $soLuongTang }}</small>

                                </div>

                                <div>

                                    <del>
                                        {{ number_format($giaTriQuaTang, 0, ',', '.') }}đ
                                    </del>

                                    <strong>0đ</strong>

                                </div>

                            </div>

                        @endif

                        {{-- Hien thi so tien giam tu service --}}
                        @if ((float) ($ketQuaKhuyenMai['so_tien_giam'] ?? 0) > 0)

                            <div class="hangtien giamgiagio">

                                <span>Giảm giá khuyến mãi</span>

                                <strong>
                                    -{{ number_format($ketQuaKhuyenMai['so_tien_giam'], 0, ',', '.') }}đ
                                </strong>

                            </div>

                        @endif

                        @if (!empty($nhomVoBinh))

                            <div class="hangtien">

                                <span>Tiền cọc vỏ bình (dự kiến)</span>

                                <strong>
                                    {{ number_format($tongTienCocVo, 0, ',', '.') }}đ
                                </strong>

                            </div>

                        @endif

                        {{-- Phi giao hang --}}
                        <div class="hangtien">

                            <span>Phí giao hàng</span>

                            @if ($mienPhiShip)

                                <strong class="mienphiship">Miễn phí</strong>

                            @elseif ($phiShipPhaiTra !== null)

                                <strong>
                                    {{ number_format($phiShipPhaiTra, 0, ',', '.') }}đ
                                </strong>

                            @else

                                <span>Chưa xác định</span>

                            @endif

                        </div>

                        {{-- Tong truoc khuyen mai --}}
                        <div class="hangtien tongtruocgiam">

                            <span>Tổng trước khuyến mãi</span>

                            <del>

                                {{ number_format($tongTruocKhuyenMai + ($phiShipPhaiTra ?? 0), 0, ',', '.') }}đ

                                @if ($phiShipPhaiTra === null)

                                    + phí ship

                                @endif

                            </del>

                        </div>

                        {{-- Tong thanh toan --}}
                        <div class="tongthanhtoan">

                            <span>Tổng thanh toán</span>

                            <strong>

                                {{ number_format($tongThanhToan ?? ($tongSauKhuyenMai + $tongTienCocVo), 0, ',', '.') }}đ

                                @if ($tongThanhToan === null)

                                    <small>+ phí ship</small>

                                @endif

                            </strong>

                        </div>

                        @if ($phiShipPhaiTra === null)

                            <p class="luuygio">

                                Phí giao hàng sẽ được xác định khi đặt hàng.

                            </p>

                        @endif

                        <p class="luuygio">

                            Đã tính tiền cọc vỏ dự kiến (nếu có).
                            Số vỏ thực nhận sẽ được xác nhận khi giao hàng.

                        </p>

                        <a href="{{ route('thanh-toan.index') }}"
                           class="nutdathang">

                            Tiến hành đặt hàng →

                        </a>

                        <a href="{{ url('/') }}"
                           class="nuttieptuc">

                            ← Tiếp tục mua sắm

                        </a>

                    </div>

                </aside>

            </div>

        @else

            {{-- Gio hang trong --}}
            <div class="khunggiohang giotrong">

                <span class="bieutuonggiotrong" aria-hidden="true">🛒</span>

                <h2>Giỏ hàng của bạn đang trống</h2>

                <p>
                    Hãy khám phá các sản phẩm nước uống
                    và thêm sản phẩm yêu thích vào giỏ hàng.
                </p>

                <a href="{{ route('san-pham.index') }}"
                   class="nutdathang">

                    Khám phá sản phẩm

                </a>

            </div>

        @endif

    </section>

@endsection