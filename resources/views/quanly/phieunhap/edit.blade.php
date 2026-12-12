@extends('layouts.admin')

@section('title', 'Sửa phiếu nhập ' . $phieuNhap->ma_phieu_nhap)

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Sửa phiếu nhập {{ $phieuNhap->ma_phieu_nhap }}</h1>
            <div class="text-muted">Chỉ áp dụng cho phiếu đang ở trạng thái nháp</div>
        </div>
        <a href="{{ route('quan-ly.phieu-nhap.show', $phieuNhap->id) }}" class="btn btn-outline-secondary">Quay lại</a>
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

    <form method="POST" action="{{ route('quan-ly.phieu-nhap.update', $phieuNhap->id) }}" id="phieuNhapForm">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">Thông tin phiếu nhập</div>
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
                            <option value="{{ $ncc->id }}" @selected(old('nha_cung_cap_id', $phieuNhap->nha_cung_cap_id) == $ncc->id)>
                                {{ $ncc->ma_nha_cung_cap }} - {{ $ncc->ten_nha_cung_cap }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ngày nhập</label>
                    <input type="datetime-local" name="ngay_nhap"
                        value="{{ old('ngay_nhap', $phieuNhap->ngay_nhap ? \Illuminate\Support\Carbon::parse($phieuNhap->ngay_nhap)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                        class="form-control">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="ghi_chu" rows="2" class="form-control">{{ old('ghi_chu', $phieuNhap->ghi_chu) }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Chi tiết hàng hóa nhập</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnThemDong">
                    <i class="bi bi-plus-circle me-1"></i>Thêm dòng sản phẩm
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="bangChiTiet">
                        <thead>
                            <tr>
                                <th style="width: 34%">Sản phẩm</th>
                                <th style="width: 14%">Số lượng</th>
                                <th style="width: 16%">Trả vỏ (nước bình)</th>
                                <th style="width: 18%">Đơn giá nhập</th>
                                <th style="width: 13%">Thành tiền</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $mappedChiTiet = $chiTiets->map(fn ($ct) => [
                                    'san_pham_id' => $ct->san_pham_id,
                                    'so_luong' => $ct->so_luong,
                                    'so_vo_tra' => $ct->so_vo_tra ?? 0,
                                    'don_gia_nhap' => (float) $ct->don_gia_nhap,
                                ])->toArray();
                                $oldItems = old('items', !empty($mappedChiTiet) ? $mappedChiTiet : [['san_pham_id' => '', 'so_luong' => 1, 'so_vo_tra' => 0, 'don_gia_nhap' => 0]]);
                            @endphp
                            @foreach ($oldItems as $i => $item)
                                <tr class="dong-sp">
                                    <td>
                                        <select name="items[{{ $i }}][san_pham_id]" class="form-select select-sp" required>
                                            <option value="" data-vo="0">-- Chọn sản phẩm --</option>
                                            @foreach ($sanPhams as $sp)
                                                <option value="{{ $sp->id }}"
                                                    data-vo="{{ $sp->co_vo_binh ? 1 : 0 }}"
                                                    @selected(($item['san_pham_id'] ?? '') == $sp->id)>
                                                    {{ $sp->ma_san_pham }} - {{ $sp->ten_san_pham }} ({{ $sp->don_vi_tinh }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][so_luong]" min="1" value="{{ $item['so_luong'] ?? 1 }}" class="form-control so-luong" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][so_vo_tra]" min="0" value="{{ $item['so_vo_tra'] ?? 0 }}" class="form-control so-vo-tra">
                                        <small class="text-muted ghi-chu-vo d-block" style="font-size: 12px;"></small>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][don_gia_nhap]" min="0" step="100" value="{{ $item['don_gia_nhap'] ?? 0 }}" class="form-control don-gia" required>
                                    </td>
                                    <td class="fw-semibold thanh-tien">0 đ</td>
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
                <span class="text-muted">Tổng tiền dự kiến:</span>
                <span class="fs-4 fw-bold text-primary" id="tongTienHienThi">0 đ</span>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary">Lưu cập nhật phiếu nhập</button>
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
    const tbody = document.querySelector('#bangChiTiet tbody');
    const btnThem = document.getElementById('btnThemDong');
    let index = tbody.querySelectorAll('.dong-sp').length;

    const optionsHtml = `@foreach ($sanPhams as $sp)<option value="{{ $sp->id }}" data-vo="{{ $sp->co_vo_binh ? 1 : 0 }}">{{ addslashes($sp->ma_san_pham . ' - ' . $sp->ten_san_pham . ' (' . $sp->don_vi_tinh . ')') }}</option>@endforeach`;

    const capNhatDongVo = (tr) => {
        const select = tr.querySelector('.select-sp');
        const inputVo = tr.querySelector('.so-vo-tra');
        const noteVo = tr.querySelector('.ghi-chu-vo');
        const coVo = select?.selectedOptions?.[0]?.dataset?.vo === '1';

        if (!inputVo) return;
        if (coVo) {
            inputVo.disabled = false;
            if (noteVo) noteVo.textContent = 'Áp dụng cho nước bình';
        } else {
            inputVo.value = 0;
            inputVo.disabled = true;
            if (noteVo) noteVo.textContent = 'Không dùng vỏ';
        }
    };

    const tinhLai = () => {
        let tong = 0;
        tbody.querySelectorAll('.dong-sp').forEach(tr => {
            capNhatDongVo(tr);
            const sl = parseFloat(tr.querySelector('.so-luong')?.value || 0);
            const dg = parseFloat(tr.querySelector('.don-gia')?.value || 0);
            const tt = Math.max(0, sl) * Math.max(0, dg);
            tong += tt;
            tr.querySelector('.thanh-tien').textContent = tt.toLocaleString('vi-VN') + ' đ';
        });
        document.getElementById('tongTienHienThi').textContent = tong.toLocaleString('vi-VN') + ' đ';
    };

    btnThem.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.className = 'dong-sp';
        tr.innerHTML = `
            <td><select name="items[${index}][san_pham_id]" class="form-select select-sp" required><option value="" data-vo="0">-- Chọn sản phẩm --</option>${optionsHtml}</select></td>
            <td><input type="number" name="items[${index}][so_luong]" min="1" value="1" class="form-control so-luong" required></td>
            <td><input type="number" name="items[${index}][so_vo_tra]" min="0" value="0" class="form-control so-vo-tra" disabled><small class="text-muted ghi-chu-vo d-block" style="font-size:12px;">Không dùng vỏ</small></td>
            <td><input type="number" name="items[${index}][don_gia_nhap]" min="0" step="100" value="0" class="form-control don-gia" required></td>
            <td class="fw-semibold thanh-tien">0 đ</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger btn-xoa-dong">×</button></td>
        `;
        tbody.appendChild(tr);
        index++;
        tinhLai();
    });

    tbody.addEventListener('change', e => {
        if (e.target.classList.contains('select-sp')) tinhLai();
    });

    tbody.addEventListener('input', e => {
        if (e.target.classList.contains('so-luong') || e.target.classList.contains('don-gia')) tinhLai();
    });

    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('btn-xoa-dong') && tbody.querySelectorAll('.dong-sp').length > 1) {
            e.target.closest('.dong-sp').remove();
            tinhLai();
        }
    });

    // Tạo nhanh nhà phân phối mới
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