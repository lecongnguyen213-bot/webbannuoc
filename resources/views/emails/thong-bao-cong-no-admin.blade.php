
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AquaStore - Thông báo công nợ</title>
</head>
<body style="font-family:Arial,sans-serif;color:#243447;line-height:1.6;background:#f4f7fb;padding:24px">
    <div style="max-width:620px;margin:auto;background:white;padding:28px;border-radius:12px">
        <h2 style="color:#0878b9;margin-top:0">AquaStore - Công nợ mới</h2>

        <p>Hệ thống vừa ghi nhận một khoản công nợ đã được duyệt.</p>

        <table style="width:100%;border-collapse:collapse">
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Khách hàng</td>
                <td>{{ $congNo->khachHang?->name ?? 'Không xác định' }}</td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Mã đơn hàng</td>
                <td>{{ $congNo->donHang?->ma_don_hang }}</td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Tổng phải thu</td>
                <td>{{ number_format((float) $congNo->tong_phai_thu, 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Đã thanh toán</td>
                <td>{{ number_format((float) $congNo->so_tien_da_tra, 0, ',', '.') }}đ</td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">
                    <strong>Còn nợ</strong>
                </td>
                <td>
                    <strong>{{ number_format($soTien, 0, ',', '.') }}đ</strong>
                </td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Hạn thanh toán</td>
                <td>{{ $congNo->han_thanh_toan?->format('d/m/Y H:i') ?? 'Chưa xác định' }}</td>
            </tr>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #eee">Người duyệt</td>
                <td>{{ $congNo->nguoiDuyet?->name ?? 'Hệ thống' }}</td>
            </tr>
        </table>

        <p>Vui lòng theo dõi khoản công nợ trên trang quản trị AquaStore.</p>

        <p>
            <a href="{{ url('/quan-ly/cong-no/' . $congNo->id) }}">
                Xem chi tiết công nợ
            </a>
        </p>

        <p style="color:#6b7280;font-size:12px">
            Email tự động từ hệ thống AquaStore.
        </p>
    </div>
</body>
</html>
