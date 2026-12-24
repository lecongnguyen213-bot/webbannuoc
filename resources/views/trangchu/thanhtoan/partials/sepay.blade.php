@if (!empty($thongTinSePay))

    @php
        $sepay = $thongTinSePay;
    @endphp

    <div class="tc-sepay">

        <h2>Thanh toán chuyển khoản SePay</h2>

        @if ($sepay['tong_yeu_cau'] !== null)

            <div class="tc-row">

                <span>Tổng yêu cầu thanh toán</span>

                <strong>
                    {{ number_format(
                        $sepay['tong_yeu_cau'],
                        0, ',', '.'
                    ) }}đ
                </strong>

            </div>

        @endif

        <div class="tc-row">

            <span>Tổng giao dịch đã nhận</span>

            <strong>
                {{ number_format(
                    $sepay['da_nhan'],
                    0, ',', '.'
                ) }}đ
            </strong>

        </div>

        {{-- Trang thai don da huy --}}
        @if ($sepay['da_huy'])

            <div class="tc-notice tc-error">

                <strong>Đơn hàng đã bị hủy.</strong>

                @if ($sepay['da_nhan'] > 0)

                    <p>
                        Cửa hàng sẽ kiểm tra các giao dịch
                        đã nhận và liên hệ để xử lý.
                        Vui lòng không chuyển khoản thêm.
                    </p>

                @else

                    <p>
                        Không tiếp tục chuyển tiền
                        cho mã đơn hàng này.
                    </p>

                @endif

            </div>

        {{-- Trang thai da thanh toan --}}
        @elseif ($sepay['da_thanh_toan'])

            <div class="tc-notice tc-success tc-giua">

                <div class="tc-dau-check">✓</div>

                <h2>Đã thanh toán thành công</h2>

                <p>
                    Hệ thống đã ghi nhận đủ tiền
                    thanh toán theo yêu cầu.
                </p>

            </div>

        @elseif (
            $sepay['trang_thai_thanh_toan'] === 'hoan_tien'
        )

            <div class="tc-notice tc-info">

                <strong>
                    Đơn hàng đã ghi nhận hoàn tiền.
                </strong>

            </div>

        {{-- Trang thai het han --}}
        @elseif ($sepay['so_giay_con_lai'] <= 0)

            <div class="tc-notice tc-error">

                <strong>
                    Đã hết thời hạn thanh toán.
                </strong>

                <p>
                    Vui lòng không tiếp tục chuyển khoản.
                    Hệ thống sẽ xử lý đơn hết hạn.
                </p>

            </div>

        {{-- Trang thai dang thanh toan --}}
        @elseif ($sepay['co_the_chuyen'])

            <div class="tc-notice tc-info tc-giua">

                <strong id="sp-noi-dung-thoi-gian">
                    Thời gian thanh toán còn lại
                </strong>

                <h2
                    id="sp-dem-nguoc"
                    data-seconds="{{ $sepay['so_giay_con_lai'] }}"
                    style="font-size:32px;color:#dc2626"
                >
                    --:--
                </h2>

            </div>

            <div id="sp-khung-thanh-toan">

                @if ($sepay['da_ap_dung'] > 0)

                    <div class="tc-notice tc-info">
                        <strong>Đã nhận một phần tiền.</strong>

                        <p>
                            Bạn chỉ cần chuyển bổ sung số
                            tiền còn thiếu bên dưới.
                        </p>
                    </div>

                @endif

                <div class="tc-total">

                    <span>Số tiền cần chuyển</span>

                    <strong>
                        {{ number_format(
                            $sepay['con_thieu'],
                            0, ',', '.'
                        ) }}đ
                    </strong>

                </div>

                @if ($sepay['qr'])

                    <div class="tc-qr-area">

                        <img
                            src="{{ $sepay['qr'] }}"
                            alt="Mã VietQR thanh toán số tiền còn thiếu"
                        >

                    </div>

                @else

                    <div class="tc-notice tc-error">
                        {{ $sepay['loi_qr']
                            ?? 'Không thể tạo QR thanh toán.' }}
                    </div>

                @endif

                <div class="tc-transfer-content">

                    <span>Nội dung chuyển khoản</span>

                    <strong>
                        {{ $donSepay->ma_don_hang }}
                    </strong>

                    <button
                        type="button"
                        id="sp-sao-chep"
                        data-ma="{{ $donSepay->ma_don_hang }}"
                        style="margin-left:8px;cursor:pointer"
                    >
                        Sao chép
                    </button>

                </div>

                <p class="tc-muted">
                    Kiểm tra tên người nhận, số tài khoản,
                    nội dung và số tiền trước khi chuyển.
                </p>

                <p class="tc-muted">
                    Nếu ngân hàng đã thông báo chuyển tiền
                    thành công, hãy chờ hệ thống xác nhận.
                    Không chuyển lại chỉ vì trạng thái
                    cập nhật chậm.
                </p>

            </div>

        @else

            <div class="tc-notice tc-info">

                <strong>
                    Thanh toán đang cần kiểm tra.
                </strong>

                <p>
                    {{ $sepay['loi_qr']
                        ?? 'Vui lòng chờ cửa hàng đối soát. Không tiếp tục chuyển khoản.' }}
                </p>

            </div>

        @endif

        {{-- Danh sach tien can doi soat --}}
        @if ($sepay['doi_soat']->isNotEmpty())

            <h3 style="margin-top:20px">
                Thông tin đối soát
            </h3>

            @foreach ($sepay['doi_soat'] as $gd)

                <div class="tc-notice tc-info">

                    <strong>
                        Khoản tiền cần đối soát:
                        {{ number_format(
                            $gd->so_tien_doi_soat,
                            0, ',', '.'
                        ) }}đ
                    </strong>

                    @if ($gd->ket_qua_doi_soat === 'dung')

                        <p style="color:#16803c">
                            Cửa hàng đã xác nhận khoản
                            tiền đối soát hợp lệ.
                        </p>

                        <p>
                            Nhân viên sẽ liên hệ để xử lý.
                            Đây chưa phải xác nhận đã hoàn tiền.
                        </p>

                    @elseif (
                        $gd->ket_qua_doi_soat === 'khong_dung'
                    )

                        <p style="color:#dc2626">
                            Khoản đối soát chưa được xác nhận
                            là hợp lệ. Vui lòng liên hệ
                            cửa hàng để được hỗ trợ.
                        </p>

                    @else

                        <p>
                            Đang chờ quản trị viên kiểm tra
                            và xác nhận.
                        </p>

                    @endif

                </div>

            @endforeach

        @endif

        {{-- Lich su giao dich --}}
        @if ($sepay['giao_dichs']->isNotEmpty())

            <h3 style="margin-top:20px">
                Lịch sử chuyển khoản
            </h3>

            @foreach ($sepay['giao_dichs'] as $gd)

                <div class="tc-row">

                    <span>
                        {{ \Carbon\Carbon::parse(
                            $gd->created_at
                        )->timezone(
                            'Asia/Ho_Chi_Minh'
                        )->format('d/m/Y H:i:s') }}
                    </span>

                    <strong>
                        +{{ number_format(
                            $gd->so_tien,
                            0, ',', '.'
                        ) }}đ
                    </strong>

                </div>

            @endforeach

        @endif

        <a href="{{ url()->current() }}" class="tc-home">
            Cập nhật trạng thái thanh toán
        </a>

    </div>

    @if ($sepay['co_the_chuyen'])

        <script>
            document.addEventListener(
                'DOMContentLoaded',
                function () {

                    const dongHo = document.getElementById(
                        'sp-dem-nguoc'
                    );

                    const khungThanhToan =
                        document.getElementById(
                            'sp-khung-thanh-toan'
                        );

                    const btnSaoChep =
                        document.getElementById(
                            'sp-sao-chep'
                        );

                    if (!dongHo) {
                        return;
                    }

                    const han = Date.now()
                        + Number(dongHo.dataset.seconds) * 1000;

                    let daHetHan = false;

                    function capNhatDongHo() {

                        const conLai = Math.max(
                            0,
                            Math.ceil(
                                (han - Date.now()) / 1000
                            )
                        );

                        const phut = String(
                            Math.floor(conLai / 60)
                        ).padStart(2, '0');

                        const giay = String(
                            conLai % 60
                        ).padStart(2, '0');

                        dongHo.textContent =
                            phut + ':' + giay;

                        if (conLai <= 0 && !daHetHan) {

                            daHetHan = true;

                            if (khungThanhToan) {
                                khungThanhToan.hidden = true;
                            }

                            dongHo.textContent = 'Hết hạn';

                            setTimeout(function () {
                                window.location.reload();
                            }, 1500);

                        }
                    }

                    capNhatDongHo();

                    setInterval(
                        capNhatDongHo,
                        1000
                    );

                    // Cap nhat lai giao dich moi.
                    setInterval(function () {

                        if (
                            !daHetHan
                            && document.visibilityState
                                === 'visible'
                        ) {
                            window.location.reload();
                        }

                    }, 10000);

                    if (btnSaoChep) {

                        btnSaoChep.addEventListener(
                            'click',
                            async function () {

                                try {

                                    await navigator.clipboard
                                        .writeText(
                                            btnSaoChep.dataset.ma
                                        );

                                    btnSaoChep.textContent =
                                        'Đã sao chép';

                                } catch (error) {

                                    btnSaoChep.textContent =
                                        'Vui lòng sao chép mã bằng tay';
                                }

                            }
                        );
                    }

                }
            );
        </script>

    @endif

@endif