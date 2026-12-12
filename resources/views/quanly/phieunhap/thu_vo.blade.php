@extends('layouts.admin')

@section('title', 'Tạo phiếu thu vỏ bình')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Tạo phiếu thu vỏ bình</h1>
            <div class="text-muted">Lập phiếu trả / thu vỏ rỗng cho nhà phân phối (không nhập thêm hàng, tự cấn trừ công nợ vỏ)</div>
        </div>
        <a href="{{ route('quan-ly.phieu-nhap.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('quan-ly.phieu-nhap.store') }}" id="phieuThuVoForm">
        @csrf
        <input type="hidden" name="la_phieu_thu_vo" value="1">

        <div class="card mb-4">
            <div class="card-header">Thông tin phiếu thu vỏ</div>
            <div class="card-body row g-3">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0">Nhà phân phối <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalNhaPhanPhoi">
                            <i class="bi bi-plus-lg"></i> Nhà phân phối mới
                        </button>
                    </div>
                    <select name="nha_cung_cap_id" id="selectNhaCungCap" class="form-select" required>
                        <option value="">-- Chọn nhà phân phối --</option>
                        @foreach ($nhaCungCaps as $ncc)
                            <option value="{{ $ncc->id }}" @selected(old('nha_cung_cap_id') == $ncc->id)>
                                {{ $ncc->ma_nha_cung_cap }} - {{ $ncc->ten_nha_cung_cap }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ngày thực hiện</label>
                    <input type="datetime-local" name="ngay_nhap" value="{{ old('ngay_nhap', now()->format('Y-m-d\TH:i')) }}" class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="ghi_chu" rows="2" class="form-control">{{ old('ghi_chu', 'Phiếu thu / trả vỏ bình nhà phân phối') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Danh sách vỏ bình trả nhà phân phối</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnThemDong">
                    <i class="bi bi-plus-circle me-1"></i>Thêm dòng vỏ bình
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="bangThuVo">
                        <thead>
                            <tr>
                                <th style="width: 55%">Sản phẩm nước bình</th>
                                <th style="width: 25%">Số lượng vỏ trả <span class="text-danger">*</span></th>
                                <th style="width: 15%">Tổng vỏ dòng</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldItems = old('items', [['san_pham_id' => '', 'so_vo_tra' => 1]]);
                            @endphp
                            @foreach ($oldItems as $i => $item)
                                <tr class="dong-vo">
                                    <td>
                                        <select name="items[{{ $i }}][san_pham_id]" class="form-select" required>
                                            <option value="">-- Chọn sản phẩm nước bình --</option>
                                            @foreach ($sanPhams as $sp)
                                                <option value="{{ $sp->id }}" @selected(($item['san_pham_id'] ?? '') == $sp->id)>
                                                    {{ $sp->ma_san_pham }} - {{ $sp->ten_san_pham }} ({{ $sp->thuong_hieu ?? '—' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="items[{{ $i }}][so_luong]" value="0">
                                        <input type="hidden" name="items[{{ $i }}][don_gia_nhap]" value="0">
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][so_vo_tra]" min="1" value="{{ $item['so_vo_tra'] ?? 1 }}" class="form-control so-vo-tra" required>
                                    </td>
                                    <td class="fw-semibold so-vo-hien-thi">0 vỏ</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-xoa-dong">×</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end align-items-center gap-3">
                <span class="text-muted">Tổng vỏ trả phiếu này:</span>
                <span class="fs-4 fw-bold text-success" id="tongVoHienThi">0 vỏ</span>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="submit" name="nhap_kho_ngay" value="0" class="btn btn-secondary">
                Lưu phiếu nháp
            </button>
            <button type="submit" name="nhap_kho_ngay" value="1" class="btn btn-success">
                Lưu &amp; Xác nhận thu vỏ
            </button>
        </div>
    </form>
</div>

{{-- Modal thêm nhà phân phối mới --}}
<div class="modal fade" id="modalNhaPhanPhoi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formNhaPhanPhoi">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Thêm nhà phân phối mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Tên nhà phân phối <span class="text-danger">*</span></label>
                        <input type="text" name="ten_nha_cung_cap" class="form-control" required placeholder="VD: Lavie Miền Nam, Satori...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mã nhà phân phối</label>
                        <input type="text" name="ma_nha_cung_cap" class="form-control" placeholder="Tự sinh nếu để trống">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" name="dia_chi" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="alert alert-danger d-none mb-0" id="loiNhaPhanPhoi"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary" id="btnLuuNhaPhanPhoi">Lưu nhà phân phối</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.querySelector('#bangThuVo tbody');
    const btnThem = document.getElementById('btnThemDong');
    let index = tbody.querySelectorAll('.dong-vo').length;

    const optionsHtml = `@foreach ($sanPhams as $sp)<option value="{{ $sp->id }}">{{ addslashes($sp->ma_san_pham . ' - ' . $sp->ten_san_pham . ' (' . ($sp->thuong_hieu ?? '—') . ')') }}</option>@endforeach`;

    const tinhLai = () => {
        let tong = 0;
        tbody.querySelectorAll('.dong-vo').forEach(tr => {
            const vo = Math.max(0, parseInt(tr.querySelector('.so-vo-tra')?.value || 0, 10));
            tong += vo;
            tr.querySelector('.so-vo-hien-thi').textContent = vo.toLocaleString('vi-VN') + ' vỏ';
        });
        document.getElementById('tongVoHienThi').textContent = tong.toLocaleString('vi-VN') + ' vỏ';
    };

    btnThem.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.className = 'dong-vo';
        tr.innerHTML = `
            <td>
                <select name="items[${index}][san_pham_id]" class="form-select" required>
                    <option value="">-- Chọn sản phẩm nước bình --</option>${optionsHtml}
                </select>
                <input type="hidden" name="items[${index}][so_luong]" value="0">
                <input type="hidden" name="items[${index}][don_gia_nhap]" value="0">
            </td>
            <td>
                <input type="number" name="items[${index}][so_vo_tra]" min="1" value="1" class="form-control so-vo-tra" required>
            </td>
            <td class="fw-semibold so-vo-hien-thi">1 vỏ</td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger btn-xoa-dong">×</button>
            </td>
        `;
        tbody.appendChild(tr);
        index++;
        tinhLai();
    });

    tbody.addEventListener('input', e => {
        if (e.target.classList.contains('so-vo-tra')) tinhLai();
    });

    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('btn-xoa-dong') && tbody.querySelectorAll('.dong-vo').length > 1) {
            e.target.closest('.dong-vo').remove();
            tinhLai();
        }
    });

    const formNpp = document.getElementById('formNhaPhanPhoi');
    const loiNpp = document.getElementById('loiNhaPhanPhoi');
    const selectNpp = document.getElementById('selectNhaCungCap');
    const modalEl = document.getElementById('modalNhaPhanPhoi');

    formNpp.addEventListener('submit', async (e) => {
        e.preventDefault();
        loiNpp.classList.add('d-none');
        loiNpp.textContent = '';

        const formData = new FormData(formNpp);
        const res = await fetch("{{ route('quan-ly.phieu-nhap.nha-phan-phoi.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await res.json();
        if (!res.ok) {
            loiNpp.textContent = data.message || Object.values(data.errors || {}).flat().join(' ');
            loiNpp.classList.remove('d-none');
            return;
        }

        const opt = new Option(`${data.ma_nha_cung_cap} - ${data.ten_nha_cung_cap}`, data.id, true, true);
        selectNpp.add(opt);
        formNpp.reset();
        bootstrap.Modal.getInstance(modalEl)?.hide();
    });

    tinhLai();
});
</script>
@endpush
@endsection