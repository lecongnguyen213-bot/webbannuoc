@extends('layouts.admin')
@section('title', 'Quản lý công nợ')
@section('content')
    <div class="container-fluid py-4">
        <h2 class="mb-4">Quản lý công nợ</h2>
        @if (auth()->user()->coVaiTro('admin'))
            <a href="{{ route('quan-ly.cong-no.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Thêm công nợ
            </a>
        @endif
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5"><input class="form-control" name="q" value="{{ $tuKhoa }}"
                    placeholder="Tên khách hàng hoặc mã đơn"></div>
            <div class="col-md-4"><select name="trang_thai" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    @foreach (['cho_duyet' => 'Chờ duyệt', 'dang_no' => 'Đang nợ', 'qua_han' => 'Quá hạn', 'da_thanh_toan' => 'Đã tất toán', 'tu_choi' => 'Từ chối'] as $ma => $ten)
                        <option value="{{ $ma }}" @selected($trangThai === $ma)>{{ $ten }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-3"><button class="btn btn-primary w-100">Lọc công nợ</button></div>
        </form>
        <div class="card border-0 shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng phải thu</th>
                            <th>Đã thu</th>
                            <th>Còn nợ</th>
                            <th>Hạn thanh toán</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dsCongNo as $no)
                            <tr>
                                <td>{{ $no->donHang?->ma_don_hang }}</td>
                                <td>{{ $no->khachHang?->name }}</td>
                                <td>{{ number_format((float) $no->tong_phai_thu, 0, ',', '.') }}đ</td>
                                <td>{{ number_format($no->so_tien_da_tra, 0, ',', '.') }}đ</td>
                                <td class="fw-bold">{{ number_format($no->so_tien_con_no, 0, ',', '.') }}đ</td>
                                <td>{{ $no->han_thanh_toan?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($no->da_qua_han)<span class="badge bg-danger">Quá hạn</span>
                                    @elseif ($no->trang_thai === 'cho_duyet')<span class="badge bg-warning text-dark">Chờ
                                        duyệt</span>
                                    @elseif ($no->trang_thai === 'dang_no')<span class="badge bg-primary">Đang nợ</span>
                                    @elseif ($no->trang_thai === 'da_thanh_toan')<span class="badge bg-success">Đã tất
                                        toán</span>
                                    @else<span class="badge bg-secondary">Từ chối</span>@endif
                                </td>
                                <td><a href="{{ route('quan-ly.cong-no.show', $no->id) }}"
                                        class="btn btn-outline-primary btn-sm">Chi tiết</a></td>
                            </tr>
                        @empty <tr>
                                <td colspan="8" class="text-center py-4">Không có công nợ phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $dsCongNo->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection