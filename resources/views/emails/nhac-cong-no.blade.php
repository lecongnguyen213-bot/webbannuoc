
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông báo công nợ Lê Gia Phát Water</title>
</head>

<body style="margin:0;padding:24px;background:#f3f6fa;
             font-family:Arial,sans-serif;color:#263238;">

    <div style="max-width:620px;margin:auto;background:#fff;
                border-radius:12px;overflow:hidden;">

        <div style="background:#087ac0;color:white;padding:24px;">
            <h2 style="margin:0;">Lê Gia Phát Water</h2>
            <p style="margin:8px 0 0;">
                Thông báo nhắc thanh toán công nợ
            </p>
        </div>

        <div style="padding:28px;">

            <p>
                Kính gửi
                <strong>{{ $congNo->khachHang->name }}</strong>,
            </p>

            <p>
                Lê Gia Phát Water xin thông báo khoản công nợ
                chưa được thanh toán đầy đủ của đơn hàng:
            </p>

            <table style="width:100%;border-collapse:collapse;">
                <tr>
                    <td style="padding:10px;border-bottom:1px solid #eee;">
                        Mã đơn hàng
                    </td>
                    <td style="padding:10px;border-bottom:1px solid #eee;
                               text-align:right;">
                        <strong>
                            {{ $congNo->donHang->ma_don_hang }}
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td style="padding:10px;border-bottom:1px solid #eee;">
                        Tổng phải thu
                    </td>
                    <td style="padding:10px;border-bottom:1px solid #eee;
                               text-align:right;">
                        {{ number_format($congNo->tong_phai_thu, 0, ',', '.') }}đ
                    </td>
                </tr>

                <tr>
                    <td style="padding:10px;border-bottom:1px solid #eee;">
                        Đã thanh toán
                    </td>
                    <td style="padding:10px;border-bottom:1px solid #eee;
                               text-align:right;">
                        {{ number_format($congNo->so_tien_da_tra, 0, ',', '.') }}đ
                    </td>
                </tr>

                <tr>
                    <td style="padding:10px;">
                        Hạn thanh toán
                    </td>
                    <td style="padding:10px;text-align:right;">
                        {{ $congNo->han_thanh_toan
                            ? \Illuminate\Support\Carbon::parse(
                                $congNo->han_thanh_toan
                              )->format('d/m/Y H:i')
                            : 'Chưa xác định' }}
                    </td>
                </tr>
            </table>

            <div style="margin:24px 0;padding:20px;
                        background:#eef7ff;border-radius:10px;
                        text-align:center;">

                <p style="margin:0 0 8px;">
                    SỐ TIỀN CÒN PHẢI THANH TOÁN
                </p>

                <h1 style="color:#d32f2f;margin:0;">
                    {{ number_format($soTien, 0, ',', '.') }}đ
                </h1>
            </div>

            <div style="text-align:center;">
                <p>
                    Quý khách có thể quét mã QR dưới đây
                    để thanh toán khoản công nợ còn lại.
                </p>

                <img src="{{ $qr }}"
                     alt="Mã QR thanh toán công nợ"
                     width="240"
                     height="240"
                     style="max-width:100%;">

                <p style="font-size:13px;color:#666;">
                    Vui lòng kiểm tra số tiền và nội dung
                    chuyển khoản trước khi xác nhận.
                </p>
            </div>

            <p>
                Nếu quý khách đã hoàn tất thanh toán,
                vui lòng bỏ qua thông báo này.
            </p>

            <p>
                Trân trọng,<br>
                <strong>Đội ngũ Lê Gia Phát Water</strong>
            </p>
        </div>

        <div style="background:#f5f7fa;padding:16px;
                    text-align:center;font-size:12px;color:#777;">
            Email thông báo tự động từ hệ thống Lê Gia Phát Water.
        </div>
    </div>
</body>
</html>
