@extends('layouts.admin')
@section('title', 'Chi tiết công nợ')
@section('content')
    <div class="container-fluid py-4">
        <a href="{{ route('quan-ly.cong-no.index') }}" class="btn btn-outline-secondary mb-3">← Danh sách công nợ</a>
        <h2>Chi tiết công nợ #{{ $congNo->id }}</h2>
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any())
        <div class="alert alert-danger">{{ implode(' | ', $errors->all()) }}</div> @endif
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><strong>Khách hàng:</strong> {{ $congNo->khachHang?->name }}</div>
                    <div class="col-md-4"><strong>Đơn hàng:</strong> {{ $congNo->donHang?->ma_don_hang }}</div>
                    <div class="col-md-4"><strong>Trạng thái:</strong>
                        {{ $congNo->da_qua_han ? 'Quá hạn' : $congNo->trang_thai }}
                    </div>
                    <div class="col-md-4"><strong>Tổng phải thu:</strong>
                        {{ number_format((float) $congNo->tong_phai_thu, 0, ',', '.') }}đ
                    </div>
                    <div class="col-md-4"><strong>Đã thu:</strong>
                        {{ number_format($congNo->so_tien_da_tra, 0, ',', '.') }}đ
                    </div>
                    <div class="col-md-4"><strong>Còn nợ:</strong> <span
                            class="text-danger fw-bold">{{ number_format($congNo->so_tien_con_no, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="col-md-6"><strong>Hạn thanh toán:</strong>
                        {{ $congNo->han_thanh_toan?->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">

                        <strong>Người duyệt:</strong>

                        @if ($congNo->nguoiDuyet)

                            {{ $congNo->nguoiDuyet->name }}

                        @elseif ($congNo->ngay_duyet)

                            Hệ thống tự động

                        @else

                            Chưa duyệt

                        @endif

                    </div>

                    <div class="col-md-6">

                        <strong>Ngày duyệt:</strong>

                        {{ $congNo->ngay_duyet?->format('d/m/Y H:i')
        ?? 'Chưa duyệt' }}

                    </div>
                </div>
            </div>
        </div>
        @if (auth()->user()->coVaiTro('admin') && in_array($congNo->trang_thai, ['cho_duyet', 'dang_no']))
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5>Admin điều chỉnh hạn thanh toán</h5>
                    <form method="POST" action="{{ route('quan-ly.cong-no.han', $congNo->id) }}" class="row g-2">@csrf
                        <div class="col-md-6"><input class="form-control" type="datetime-local" name="han_thanh_toan"
                                value="{{ $congNo->han_thanh_toan?->format('Y-m-d\\TH:i') }}" required></div>
                        <div class="col-md-3"><button class="btn btn-primary">Lưu hạn thanh toán</button></div>
                    </form>
                    @if ($congNo->trang_thai === 'cho_duyet')
                        <form method="POST" action="{{ route('quan-ly.cong-no.duyet', $congNo->id) }}" class="mt-3">@csrf
                            <label class="form-label">Hạn thanh toán khi duyệt</label><input class="form-control mb-2"
                                type="datetime-local" name="han_thanh_toan"
                                value="{{ $congNo->han_thanh_toan?->format('Y-m-d\TH:i') }}" required>
                            <button class="btn btn-success">Duyệt công nợ</button>
                        </form>
                        <form method="POST" action="{{ route('quan-ly.cong-no.tu-choi', $congNo->id) }}" class="mt-3">@csrf
                            <div class="input-group"><input name="ly_do" class="form-control" placeholder="Lý do từ chối"
                                    required><button class="btn btn-outline-danger">Từ chối</button></div>
                        </form>
                    @endif
                </div>
            </div>
        @endif
        @if ($congNo->trang_thai === 'dang_no' && $congNo->so_tien_con_no > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5>Thu tiền công nợ</h5>
                    <p class="text-muted">Chỉ ghi nhận tiền mặt đã thực nhận. Có thể thu từng phần.</p>
                    <form method="POST" action="{{ route('quan-ly.cong-no.thu', $congNo->id) }}" class="row g-2">@csrf
                        <input type="hidden" name="ma_yeu_cau" value="{{ bin2hex(random_bytes(16)) }}">
                        <div class="col-md-4"><input class="form-control" type="number" name="so_tien" min="1"
                                max="{{ (int) $congNo->so_tien_con_no }}" value="{{ (int) $congNo->so_tien_con_no }}" required>
                        </div>
                        <div class="col-md-5"><input class="form-control" name="ghi_chu" placeholder="Ghi chú thu tiền"></div>
                        <div class="col-md-3"><button class="btn btn-success w-100">Xác nhận đã thu</button></div>
                    </form>
                </div>
            </div>
        @endif
        @if (auth()->user()->coVaiTro('admin') && $congNo->trang_thai === 'dang_no' && $congNo->so_tien_con_no > 0)
            <form method="POST" action="{{ route('quan-ly.cong-no.nhac-no', $congNo->id) }}" class="mb-3">@csrf
                <button class="btn btn-outline-primary">Gửi email nhắc nợ và QR thanh toán</button>
            </form>
        @endif
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <h5>Lịch sử thanh toán</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Loại</th>
                            <th>Số tiền</th>
                            <th>Người xác nhận</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($giaoDich as $dong)
                            <tr>
                                <td>{{ $dong->ngay_thanh_toan }}</td>
                                <td>{{ $dong->loai_giao_dich }}</td>
                                <td>{{ number_format($dong->so_tien, 0, ',', '.') }}đ</td>
                                <td>#{{ $dong->ten_nguoi_xac_nhan ?? 'Hệ thống / SePay' }}</td>
                                <td>{{ $dong->ghi_chu }}</td>
                            </tr>
                        @empty <tr>
                            <td colspan="5">Chưa có giao dịch.</td>
                        </tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection