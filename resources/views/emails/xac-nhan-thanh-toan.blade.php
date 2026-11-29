<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
</head>

<body style="font-family:Arial,sans-serif;color:#243247;line-height:1.6">
    <h2>AquaStore – Xác nhận thanh toán</h2>
    <p>Xin chào {{ $don->ten_nguoi_nhan }},</p>
    <p>Đơn hàng <strong>{{ $don->ma_don_hang }}</strong> đã được xác nhận thanh toán thành công.</p>
    <p>Ngày đặt: {{ $don->ngay_dat }}<br>
        Người nhận: {{ $don->ten_nguoi_nhan }}<br>
        Số điện thoại: {{ $don->so_dien_thoai_nhan }}<br>
        Địa chỉ giao: {{ $don->dia_chi_giao }}<br>
        Phương thức: Chuyển khoản</p>
    <table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;width:100%;border-color:#ddd">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>SL</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($chiTiet as $sp)
                <tr>
                    <td>{{ $sp->ten_san_pham }} @if($sp->la_qua_tang) (Quà tặng) @endif</td>
                    <td>{{ $sp->so_luong }} {{ $sp->don_vi_tinh }}</td>
                    <td>{{ number_format((float) $sp->don_gia, 0, ',', '.') }}đ</td>
                    <td>{{ number_format((float) $sp->thanh_tien, 0, ',', '.') }}đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>Tiền hàng: {{ number_format((float) $don->tong_tien_hang, 0, ',', '.') }}đ<br>
        Phí giao hàng: {{ number_format((float) $don->phi_giao_hang, 0, ',', '.') }}đ<br>
        Tiền cọc vỏ dự kiến: {{ number_format((float) $don->tien_coc_vo_du_kien, 0, ',', '.') }}đ<br>
        Giảm giá: {{ number_format((float) $don->so_tien_giam, 0, ',', '.') }}đ</p>
    <h3>Tổng đã thanh toán: {{ number_format((float) $don->tong_tien, 0, ',', '.') }}đ</h3>
    <p>Trạng thái: <strong>Đã thanh toán</strong></p>
    @if($yeuCau->nguoi_nhan === 'admin')
        <p><strong>Thông tin quản trị:</strong> ID đơn hàng #{{ $don->id }}, ID khách #{{ $don->khach_hang_id }}.</p>
    @endif
    <p>Cảm ơn bạn đã mua hàng tại AquaStore.</p>
    <p style="color:#777;font-size:12px">Đây là email xác nhận đơn hàng, không phải hóa đơn VAT.</p>
</body>

</html>