@extends('layouts.admin')

@section('content')
    @php
        $nguonVo = $voDuKienChuan ?? json_decode($donHang->vo_doi_du_kien ?? '{}', true);
        if (is_array($nguonVo) && array_is_list($nguonVo) && isset($nguonVo[0]['thuong_hieu'])) {
            $tam = [];
            foreach ($nguonVo as $dong) {
                if (!is_array($dong)) {
                    continue;
                }
                $tenHang = trim((string) ($dong['thuong_hieu'] ?? ''));
                $soBinh = (int) ($dong['so_binh'] ?? 0);
                $soDoi = (int) ($dong['so_vo_tra'] ?? $dong['so_vo_doi'] ?? 0);
                $mucCoc = (float) ($dong['muc_coc_moi_vo'] ?? $dong['tien_coc'] ?? 0);
                if ($tenHang !== '' && $soBinh > 0) {
                    $maChuan = sha1(mb_strtolower($tenHang, 'UTF-8'));
                    $tam[$maChuan] = [
                        'thuong_hieu' => $tenHang,
                        'so_binh' => $soBinh,
                        'so_vo_doi' => $soDoi,
                        'muc_coc' => [
                            ['so_luong' => $soBinh, 'tien_coc' => $mucCoc],
                        ],
                    ];
                }
            }
            $nguonVo = $tam;
        }

        $nhomVoDuKien = is_array($nguonVo)
            ? array_filter(
                $nguonVo,
                fn($nhom) => is_array($nhom)
                    && (int) ($nhom['so_binh'] ?? 0) > 0
            )
            : [];

        $coVoBinh = count($nhomVoDuKien) > 0;
        $laCod = $donHang->phuong_thuc_thanh_toan === 'cod';
        $laChuyenKhoan = $donHang->phuong_thuc_thanh_toan === 'chuyen_khoan';

        $thieuMucCoc = false;

        foreach ($nhomVoDuKien as $nhom) {
            if (
                !isset($nhom['muc_coc']) ||
                !is_array($nhom['muc_coc']) ||
                count($nhom['muc_coc']) === 0
            ) {
                $thieuMucCoc = true;
                break;
            }
        }

        $cheDoCu = old('che_do_doi_soat', 'dung_du_kien');
        $tongTienCu = (int) round((float) $donHang->tong_tien);
        $cocDuKien = (int) round(
            (float) ($donHang->tien_coc_vo_du_kien ?? 0)
        );
        $daThuTruoc = (int) ($daThuTruoc ?? 0);
        $soCanThuMacDinh = (int) ($soCanThu ?? max(0, $tongTienCu - $daThuTruoc));
    @endphp

    <div class="container-fluid py-4">

        <a href="{{ route('giao-hang.don-hang.index') }}" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách
        </a>

        <h3 class="fw-bold mb-4">
            Chi tiết đơn hàng #{{ $donHang->ma_don_hang }}
        </h3>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Không thể xác nhận giao hàng.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $loi)
                        <li>{{ $loi }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Thông tin giao hàng --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">
                    <i class="bi bi-truck me-2"></i>
                    Thông tin giao hàng
                </h5>

                <p>
                    <strong>Người nhận:</strong>
                    {{ $donHang->ten_nguoi_nhan }}
                </p>

                <p>
                    <strong>Số điện thoại:</strong>
                    {{ $donHang->so_dien_thoai_nhan }}
                </p>

                <p>
                    <strong>Địa chỉ:</strong>
                    {{ $donHang->dia_chi_giao }}
                </p>

                <p>
                    <strong>Tổng tiền đơn hàng:</strong>
                    <span class="fw-bold text-primary">
                        {{ number_format($tongTienCu, 0, ',', '.') }} đ
                    </span>
                </p>

                <p>
                    <strong>Phương thức thanh toán:</strong>

                    @if ($laCod)
                        <span class="badge bg-primary">
                            Thanh toán khi nhận hàng (COD)
                        </span>
                    @elseif ($laChuyenKhoan)
                        <span class="badge bg-info text-dark">
                            Chuyển khoản
                        </span>
                    @else
                        {{ $donHang->phuong_thuc_thanh_toan }}
                    @endif
                </p>

                <p>
                    <strong>Trạng thái thanh toán:</strong>

                    @if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan')
                        <span class="badge bg-success">
                            Đã thanh toán
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">
                            Chưa thanh toán
                        </span>
                    @endif
                </p>

                <p class="mb-0">
                    <strong>Trạng thái giao:</strong>

                    @if ($donHang->trang_thai_giao === 'cho_giao')
                        <span class="badge bg-warning text-dark">
                            Chờ nhận đơn
                        </span>
                    @elseif ($donHang->trang_thai_giao === 'dang_giao')
                        <span class="badge bg-primary">
                            Đang giao
                        </span>
                    @elseif ($donHang->trang_thai_giao === 'giao_thanh_cong')
                        <span class="badge bg-success">
                            Giao thành công
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Giao thất bại
                        </span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Sản phẩm --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">
                    Sản phẩm cần giao
                </h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Loại</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($chiTiet as $item)
                                <tr>
                                    <td>{{ $item->ten_san_pham }}</td>
                                    <td>{{ $item->so_luong }}</td>
                                    <td>
                                        @if ($item->la_qua_tang)
                                            <span class="badge bg-info text-dark">
                                                Quà tặng
                                            </span>
                                        @else
                                            Sản phẩm mua
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Không có sản phẩm.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Thao tác giao hàng --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">
                    Thao tác giao hàng
                </h5>

                @if (
                        $donHang->trang_thai_giao === 'cho_giao' &&
                        $donHang->trang_thai === 'dang_chuan_bi'
                    )

                    <form action="{{ route('giao-hang.don-hang.bat-dau', $donHang->id) }}" method="POST"
                        onsubmit="return confirm('Xác nhận nhận đơn và bắt đầu giao?');">
                        @csrf

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-truck me-1"></i>
                            Nhận đơn và bắt đầu giao
                        </button>
                    </form>

                @elseif (
                        $donHang->trang_thai_giao === 'dang_giao' &&
                        $donHang->trang_thai === 'dang_giao'
                    )

                    <form id="form-hoan-thanh" action="{{ route('giao-hang.don-hang.hoan-thanh', $donHang->id) }}"
                        method="POST">
                        @csrf

                        {{-- Chọn chế độ đối soát --}}
                        <div class="card border mb-4">
                            <div class="card-body">
                                <h5 class="fw-semibold mb-3">
                                    <i class="bi bi-clipboard-check me-2"></i>
                                    Đối soát giao hàng
                                </h5>

                                <div class="form-check border rounded p-3 ps-5 mb-3">
                                    <input class="form-check-input js-che-do" type="radio" name="che_do_doi_soat"
                                        id="che-do-dung" value="dung_du_kien" @checked($cheDoCu === 'dung_du_kien')>

                                    <label class="form-check-label w-100" for="che-do-dung">
                                        <strong>Đúng dự kiến</strong>

                                        <div class="text-muted small mt-1">
                                            Đã nhận đủ số vỏ dự kiến.
                                            Không phát sinh chênh lệch tiền cọc.
                                        </div>
                                    </label>
                                </div>

                                <div class="form-check border rounded p-3 ps-5">
                                    <input class="form-check-input js-che-do" type="radio" name="che_do_doi_soat"
                                        id="che-do-chenh-lech" value="chenh_lech" @checked($cheDoCu === 'chenh_lech')>

                                    <label class="form-check-label w-100" for="che-do-chenh-lech">
                                        <strong>Có chênh lệch</strong>

                                        <div class="text-muted small mt-1">
                                            Số vỏ thực nhận khác dự kiến.
                                            Cần tính lại tiền cọc và đối soát tiền.
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Đối soát vỏ --}}
                        @if ($coVoBinh)
                            <div class="card border mb-4">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">
                                        <i class="bi bi-arrow-left-right me-2"></i>
                                        Xác nhận thu hồi vỏ bình
                                    </h5>

                                    <div class="alert alert-info">
                                        Vỏ 19L và 20L cùng thương hiệu
                                        được phép đổi cho nhau.

                                        Không được đổi vỏ khác thương hiệu.
                                    </div>

                                    <div id="khu-vuc-nhap-vo">
                                        @foreach ($nhomVoDuKien as $ma => $nhom)
                                            <div class="border rounded p-3 mb-3">
                                                <label for="vo-{{ $ma }}" class="form-label fw-semibold">
                                                    {{ $nhom['thuong_hieu'] ?? 'Không rõ thương hiệu' }}
                                                </label>

                                                <div class="text-muted small mb-2">
                                                    Số bình giao:
                                                    <strong>
                                                        {{ $nhom['so_binh'] ?? 0 }}
                                                    </strong>

                                                    <span class="mx-2">|</span>

                                                    Vỏ dự kiến đổi:
                                                    <strong>
                                                        {{ $nhom['so_vo_doi'] ?? 0 }}
                                                    </strong>
                                                </div>

                                                <input type="number" id="vo-{{ $ma }}" name="vo_thuc_nhan[{{ $ma }}]"
                                                    class="form-control js-vo-thuc-nhan" min="0"
                                                    max="{{ (int) ($nhom['so_binh'] ?? 0) }}" step="1"
                                                    value="{{ old('vo_thuc_nhan.' . $ma, $nhom['so_vo_doi'] ?? 0) }}"
                                                    data-du-kien="{{ (int) ($nhom['so_vo_doi'] ?? 0) }}"
                                                    data-muc-coc='@json($nhom["muc_coc"] ?? [])' required>

                                                <div class="form-text">
                                                    Nhập từ 0 đến
                                                    {{ (int) ($nhom['so_binh'] ?? 0) }}
                                                    vỏ thực nhận.
                                                </div>

                                                @error('vo_thuc_nhan.' . $ma)
                                                    <div class="text-danger small mt-2">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="border-top pt-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Tiền cọc dự kiến:</span>
                                            <strong>
                                                {{ number_format($cocDuKien, 0, ',', '.') }} đ
                                            </strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Tiền cọc thực tế:</span>
                                            <strong id="tien-coc-thuc-te">—</strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Chênh lệch tiền cọc:</span>
                                            <strong id="chenh-lech-coc">—</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Tổng tiền sau đối soát --}}
                        <div class="card border mb-4">
                            <div class="card-body">
                                <h5 class="fw-semibold mb-3">
                                    Kết quả đối soát
                                </h5>

                                <div class="d-flex justify-content-between mb-3">
                                    <span>Tổng tiền ban đầu:</span>
                                    <strong>
                                        {{ number_format($tongTienCu, 0, ',', '.') }} đ
                                    </strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Tổng tiền thực tế:</strong>

                                    <strong id="tong-tien-thuc-te" class="text-primary fs-4">
                                        —
                                    </strong>
                                </div>

                                <div id="loi-tinh-coc" class="text-danger small mt-3"></div>
                            </div>
                        </div>

                        {{-- COD --}}
                        @if ($laCod)
                            <div class="card border mb-4">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">
                                        <i class="bi bi-cash-coin me-2"></i>
                                        Xác nhận tiền COD
                                    </h5>

                                    <div class="alert alert-warning">
                                        Chỉ xác nhận số tiền đã thực sự
                                        thu từ khách hàng.
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span>Đã thu trước:</span>
                                        <strong>{{ number_format($daThuTruoc, 0, ',', '.') }} đ</strong>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <strong>Số cần thu:</strong>
                                        <strong id="so-can-thu-cod" class="text-success fs-5">
                                            {{ number_format($soCanThuMacDinh, 0, ',', '.') }} đ
                                        </strong>
                                    </div>

                                    <label for="so_tien_thuc_thu" class="form-label fw-semibold">
                                        Số tiền thực thu (VNĐ)
                                    </label>

                                    <input type="number" id="so_tien_thuc_thu" name="so_tien_thuc_thu" class="form-control" min="0"
                                        step="1" value="{{ old('so_tien_thuc_thu', $soCanThuMacDinh) }}" required>

                                    <div id="trang-thai-doi-soat" class="small mt-2"></div>
                                </div>
                            </div>
                        @endif

                        {{-- Chuyển khoản SePay --}}
                        @if ($laChuyenKhoan)
                            <div class="card border mb-4">
                                <div class="card-body">
                                    <h5 class="fw-semibold mb-3">
                                        <i class="bi bi-bank me-2"></i>
                                        Đối soát chuyển khoản SePay
                                    </h5>

                                    <div class="alert alert-info">
                                        Giao dịch chuyển khoản ban đầu
                                        được giữ nguyên.

                                        Chỉ khoản chênh lệch tiền cọc
                                        mới được thu thêm hoặc hoàn
                                        bằng tiền mặt.
                                    </div>

                                    @if ($donHang->trang_thai_thanh_toan !== 'da_thanh_toan')
                                        <div class="alert alert-danger">
                                            Đơn hàng chưa được xác nhận
                                            thanh toán chuyển khoản.
                                            Không thể hoàn tất giao hàng.
                                        </div>
                                    @endif

                                    <div id="khu-vuc-tien-mat" class="border rounded p-3" hidden>
                                        <div class="fw-semibold mb-2">
                                            <span id="nhan-tien-mat">
                                                Khoản tiền mặt chênh lệch
                                            </span>
                                        </div>

                                        <div id="so-tien-can-doi-soat" class="fs-4 fw-bold text-primary mb-3">
                                            —
                                        </div>

                                        <label for="so_tien_tien_mat" class="form-label">
                                            Số tiền mặt đã thu / hoàn (VNĐ)
                                        </label>

                                        <input type="number" name="so_tien_tien_mat" id="so_tien_tien_mat" class="form-control mb-3"
                                            min="0" step="1" value="{{ old('so_tien_tien_mat') }}">

                                        <div class="form-check">
                                            <input type="checkbox" name="xac_nhan_tien_mat" id="xac_nhan_tien_mat"
                                                class="form-check-input" value="1" @checked(old('xac_nhan_tien_mat'))>

                                            <label for="xac_nhan_tien_mat" class="form-check-label">
                                                Tôi xác nhận đã thực hiện
                                                giao dịch tiền mặt thực tế
                                                với khách hàng.
                                            </label>
                                        </div>

                                        <div id="trang-thai-tien-mat" class="small mt-2"></div>
                                    </div>

                                    <div id="khong-chenh-lech" class="alert alert-success mb-0">
                                        Không phát sinh chênh lệch tiền mặt.
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($thieuMucCoc)
                            <div class="alert alert-danger">
                                Đơn hàng thiếu dữ liệu mức cọc đã chốt.
                                Cần đối chiếu trước khi hoàn thành.
                            </div>
                        @endif

                        <button type="submit" id="btn-hoan-thanh" class="btn btn-success btn-lg" @disabled(
                            $thieuMucCoc ||
                            ($laChuyenKhoan &&
                                $donHang->trang_thai_thanh_toan !== 'da_thanh_toan')
                        )>
                            <i class="bi bi-check-circle me-1"></i>
                            Hoàn thành đơn hàng
                        </button>
                    </form>

                @elseif ($donHang->trang_thai_giao === 'giao_thanh_cong')

                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle me-1"></i>
                        Đơn hàng đã giao thành công.
                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Không có thao tác giao hàng khả dụng.
                    </div>

                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-hoan-thanh');

            if (!form) return;

            const inputsVo = Array.from(
                form.querySelectorAll('.js-vo-thuc-nhan')
            );

            const radios = Array.from(
                form.querySelectorAll('.js-che-do')
            );

            const inputCod = document.getElementById('so_tien_thuc_thu');
            const hienThiSoCanThu = document.getElementById('so-can-thu-cod');
            const inputTienMat = document.getElementById('so_tien_tien_mat');
            const xacNhanTienMat = document.getElementById('xac_nhan_tien_mat');

            const khuVucNhapVo = document.getElementById('khu-vuc-nhap-vo');
            const khuVucTienMat = document.getElementById('khu-vuc-tien-mat');
            const khongChenhLech = document.getElementById('khong-chenh-lech');

            const hienThiCoc = document.getElementById('tien-coc-thuc-te');
            const hienThiChenhLech = document.getElementById('chenh-lech-coc');
            const hienThiTong = document.getElementById('tong-tien-thuc-te');
            const hienThiLoi = document.getElementById('loi-tinh-coc');

            const hienThiTienMat = document.getElementById('so-tien-can-doi-soat');
            const nhanTienMat = document.getElementById('nhan-tien-mat');
            const trangThaiTienMat = document.getElementById('trang-thai-tien-mat');
            const trangThaiCod = document.getElementById('trang-thai-doi-soat');

            const nutHoanThanh = document.getElementById('btn-hoan-thanh');

            const tongTienCu = Number(@json($tongTienCu));
            const cocDuKien = Number(@json($cocDuKien));
            const daThuTruoc = Number(@json($daThuTruoc));

            const chanCoDinh = @json(
                $thieuMucCoc ||
                ($laChuyenKhoan &&
                    $donHang->trang_thai_thanh_toan !== 'da_thanh_toan')
            );

            const dinhDangTien = so =>
                new Intl.NumberFormat('vi-VN', {
                    maximumFractionDigits: 0
                }).format(so) + ' đ';

            let tongTienMoi = null;
            let chenhLech = null;
            let dangGui = false;

            function cheDo() {
                return form.querySelector(
                    'input[name="che_do_doi_soat"]:checked'
                )?.value || '';
            }

            function tinhTien() {
                const laChenhLech = cheDo() === 'chenh_lech';

                if (khuVucNhapVo) {
                    khuVucNhapVo.hidden = !laChenhLech;
                }

                let tongCoc = 0;
                let hopLe = true;

                for (const input of inputsVo) {
                    const soBinh = Number(input.max);
                    const soDuKien = Number(input.dataset.duKien);
                    const soNhap = laChenhLech
                        ? input.value.trim()
                        : String(soDuKien);

                    input.disabled = !laChenhLech;

                    if (
                        !/^\d+$/.test(soNhap) ||
                        !Number.isSafeInteger(Number(soNhap)) ||
                        Number(soNhap) > soBinh
                    ) {
                        hopLe = false;
                        break;
                    }

                    let cacMuc;

                    try {
                        cacMuc = JSON.parse(input.dataset.mucCoc || '[]');
                    } catch (error) {
                        hopLe = false;
                        break;
                    }

                    if (!Array.isArray(cacMuc) || cacMuc.length === 0) {
                        hopLe = false;
                        break;
                    }

                    let tongSoLuong = 0;

                    for (const muc of cacMuc) {
                        const soLuong = Number(muc.so_luong);
                        const tienCoc = Number(muc.tien_coc);

                        if (
                            !Number.isSafeInteger(soLuong) ||
                            soLuong <= 0 ||
                            !Number.isSafeInteger(tienCoc) ||
                            tienCoc < 0
                        ) {
                            hopLe = false;
                            break;
                        }

                        tongSoLuong += soLuong;
                    }

                    if (!hopLe || tongSoLuong !== soBinh) {
                        hopLe = false;
                        break;
                    }

                    const daSapXep = [...cacMuc].sort(
                        (a, b) => Number(b.tien_coc) - Number(a.tien_coc)
                    );

                    let voConDuocDoi = Number(soNhap);

                    for (const muc of daSapXep) {
                        const soLuong = Number(muc.so_luong);
                        const tienCoc = Number(muc.tien_coc);

                        const duocDoi = Math.min(
                            voConDuocDoi,
                            soLuong
                        );

                        voConDuocDoi -= duocDoi;
                        tongCoc += (soLuong - duocDoi) * tienCoc;
                    }
                }

                if (!hopLe || !Number.isSafeInteger(tongCoc)) {
                    tongTienMoi = null;
                    chenhLech = null;

                    if (hienThiLoi) {
                        hienThiLoi.textContent =
                            'Số vỏ hoặc dữ liệu mức cọc không hợp lệ.';
                    }

                    if (hienThiCoc) hienThiCoc.textContent = '—';
                    if (hienThiChenhLech) hienThiChenhLech.textContent = '—';
                    if (hienThiTong) hienThiTong.textContent = '—';
                    if (hienThiSoCanThu) hienThiSoCanThu.textContent = '—';

                    capNhatTrangThai();
                    return;
                }

                chenhLech = tongCoc - cocDuKien;
                tongTienMoi = tongTienCu + chenhLech;

                if (
                    !Number.isSafeInteger(tongTienMoi) ||
                    tongTienMoi < 0
                ) {
                    tongTienMoi = null;
                    chenhLech = null;

                    if (hienThiLoi) {
                        hienThiLoi.textContent =
                            'Tổng tiền sau đối soát không hợp lệ.';
                    }

                    capNhatTrangThai();
                    return;
                }

                if (hienThiCoc) {
                    hienThiCoc.textContent = dinhDangTien(tongCoc);
                }

                if (hienThiChenhLech) {
                    hienThiChenhLech.textContent =
                        (chenhLech > 0 ? '+' : '') +
                        dinhDangTien(chenhLech);
                }

                if (hienThiTong) {
                    hienThiTong.textContent = dinhDangTien(tongTienMoi);
                }

                const soCanThuHienTai = Math.max(0, tongTienMoi - daThuTruoc);
                if (hienThiSoCanThu) {
                    hienThiSoCanThu.textContent = dinhDangTien(soCanThuHienTai);
                }

                if (hienThiLoi) hienThiLoi.textContent = '';

                capNhatTrangThai();
            }

            function capNhatTrangThai() {
                let hopLe = tongTienMoi !== null && !chanCoDinh;

                if (inputCod) {
                    const giaTri = inputCod.value.trim();

                    const tienHopLe =
                        /^\d+$/.test(giaTri) &&
                        Number.isSafeInteger(Number(giaTri)) &&
                        Number(giaTri) >= 0 &&
                        Number(giaTri) <= tongTienMoi;

                    if (!tienHopLe) hopLe = false;

                    if (trangThaiCod) {
                        trangThaiCod.className =
                            'small mt-2 ' +
                            (tienHopLe ? 'text-success' : 'text-danger');

                        trangThaiCod.textContent = tienHopLe
                            ? 'Đã xác nhận số tiền thực thu. Phần chưa thu sẽ ghi công nợ.'
                            : 'Số tiền phải từ 0 đến tổng tiền đơn hàng.';
                    }
                }

                if (inputTienMat && khuVucTienMat) {
                    const canDoiSoat =
                        chenhLech !== null && chenhLech !== 0;

                    khuVucTienMat.hidden = !canDoiSoat;

                    if (khongChenhLech) {
                        khongChenhLech.hidden = canDoiSoat;
                    }

                    inputTienMat.required = canDoiSoat;

                    if (xacNhanTienMat) {
                        xacNhanTienMat.required = canDoiSoat;
                    }

                    if (canDoiSoat) {
                        const soTien = Math.abs(chenhLech);

                        if (nhanTienMat) {
                            nhanTienMat.textContent = chenhLech > 0
                                ? 'Tiền cần thu thêm từ khách'
                                : 'Tiền cần hoàn lại cho khách';
                        }

                        if (hienThiTienMat) {
                            hienThiTienMat.textContent =
                                dinhDangTien(soTien);
                        }

                        const tienNhap = inputTienMat.value.trim();

                        const tienHopLe =
                            /^\d+$/.test(tienNhap) &&
                            Number.isSafeInteger(Number(tienNhap)) &&
                            Number(tienNhap) === soTien;

                        const daXacNhan =
                            xacNhanTienMat && xacNhanTienMat.checked;

                        if (!tienHopLe || !daXacNhan) {
                            hopLe = false;
                        }

                        if (trangThaiTienMat) {
                            trangThaiTienMat.className =
                                'small mt-2 ' +
                                (tienHopLe && daXacNhan
                                    ? 'text-success'
                                    : 'text-danger');

                            trangThaiTienMat.textContent =
                                tienHopLe && daXacNhan
                                    ? 'Khoản tiền mặt đã được đối soát.'
                                    : 'Cần nhập đúng tiền và xác nhận đã thu/hoàn.';
                        }
                    }
                }

                if (nutHoanThanh) {
                    nutHoanThanh.disabled = !hopLe || dangGui;
                }
            }

            radios.forEach(radio => {
                radio.addEventListener('change', tinhTien);
            });

            inputsVo.forEach(input => {
                input.addEventListener('input', tinhTien);
            });

            if (inputCod) {
                inputCod.addEventListener('input', capNhatTrangThai);
            }

            if (inputTienMat) {
                inputTienMat.addEventListener('input', capNhatTrangThai);
            }

            if (xacNhanTienMat) {
                xacNhanTienMat.addEventListener('change', capNhatTrangThai);
            }

            form.addEventListener('submit', function (event) {
                tinhTien();

                if (!nutHoanThanh || nutHoanThanh.disabled) {
                    event.preventDefault();
                    return;
                }

                let thongBao =
                    'Xác nhận đã giao hàng thành công và hoàn tất đối soát?';

                if (inputCod) {
                    thongBao =
                        'Xác nhận đã giao hàng và thực thu ' +
                        dinhDangTien(Number(inputCod.value)) +
                        '? Số còn thiếu sẽ được ghi công nợ.';
                } else if (chenhLech > 0) {
                    thongBao =
                        'Xác nhận đã thu thêm ' +
                        dinhDangTien(chenhLech) + ' tiền mặt?';
                } else if (chenhLech < 0) {
                    thongBao =
                        'Xác nhận đã hoàn lại ' +
                        dinhDangTien(Math.abs(chenhLech)) +
                        ' tiền mặt cho khách?';
                }

                if (!confirm(thongBao)) {
                    event.preventDefault();
                    return;
                }

                dangGui = true;
                nutHoanThanh.disabled = true;
                nutHoanThanh.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>' +
                    'Đang xử lý...';
            });

            tinhTien();
        });
    </script>
@endpush