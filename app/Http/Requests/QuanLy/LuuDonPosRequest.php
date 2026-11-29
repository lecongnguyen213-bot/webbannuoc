<?php

namespace App\Http\Requests\QuanLy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class LuuDonPosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (
            $this->user()->coVaiTro('admin') ||
            $this->user()->coVaiTro('nhan_vien')
        );
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('ghi_chu') === '') {
            $this->merge(['ghi_chu' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_yeu_cau' => ['required', 'string', 'regex:/\A[a-f0-9]{32}\z/D'],
            'khach_hang_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'san_pham' => ['required', 'array', 'min:1', 'max:100'],
            'san_pham.*' => ['required', 'array:id,so_luong'],
            'san_pham.*.id' => ['required', 'integer', 'distinct', Rule::exists('sanpham', 'id')],
            'san_pham.*.so_luong' => ['required', 'integer', 'min:1', 'max:100000'],
            'vo_khach_tra' => ['sometimes', 'array'],
            'vo_khach_tra.*' => ['required', 'integer', 'min:0', 'max:100000'],
            'so_tien_giam' => ['sometimes', 'integer', 'min:0'],
            'dieukhoandacbiet' => ['sometimes', 'boolean'],
            'lydodexuat' => ['nullable', 'required_if:dieukhoandacbiet,1', 'string', 'max:1000'],
            'tien_khach_thanh_toan' => ['required', 'integer', 'min:0'],
            'phuong_thuc_thanh_toan' => ['required', Rule::in(['cod', 'chuyen_khoan'])],
            'han_cong_no' => ['nullable', 'integer', Rule::in([7, 14, 30])],
            'ghi_chu' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $giamGia = (int) $this->input('so_tien_giam', 0);
            $dacBiet = $this->boolean('dieukhoandacbiet') || $giamGia > 0;

            if (!$dacBiet) {
                return;
            }

            if (trim((string) $this->input('lydodexuat', '')) === '') {
                $validator->errors()->add(
                    'lydodexuat',
                    'Đơn có điều khoản hoặc giá đặc biệt phải có lý do đề xuất.'
                );
            }

            if ((int) $this->input('tien_khach_thanh_toan', 0) !== 0) {
                $validator->errors()->add(
                    'tien_khach_thanh_toan',
                    'Đơn đặc biệt chỉ được thu tiền sau khi Admin duyệt.'
                );
            }
        });
    }

    public function attributes(): array
    {
        return [
            'ma_yeu_cau' => 'mã yêu cầu POS',
            'khach_hang_id' => 'khách hàng',
            'san_pham' => 'giỏ hàng',
            'san_pham.*.id' => 'sản phẩm',
            'san_pham.*.so_luong' => 'số lượng',
            'vo_khach_tra' => 'vỏ khách trả',
            'so_tien_giam' => 'giảm giá',
            'dieukhoandacbiet' => 'điều khoản đặc biệt',
            'lydodexuat' => 'lý do đề xuất',
            'tien_khach_thanh_toan' => 'số tiền thanh toán',
            'phuong_thuc_thanh_toan' => 'phương thức thanh toán',
            'han_cong_no' => 'hạn công nợ',
        ];
    }
}
