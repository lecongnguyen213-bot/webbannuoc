<?php

namespace App\Services\VoBinh;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KiemKeVoBinhService
{
    public function kiemKeDauKy(
        string $thuongHieu,
        int $soVoThucTe,
        int $nguoiThucHienId,
        ?string $ghiChu = null
    ): array {
        $thuongHieu = mb_strtolower(
            trim($thuongHieu),
            'UTF-8'
        );

        if ($thuongHieu === '' || mb_strlen($thuongHieu) > 100) {
            throw ValidationException::withMessages([
                'thuong_hieu' => 'Thương hiệu không hợp lệ.',
            ]);
        }

        if ($soVoThucTe < 0) {
            throw ValidationException::withMessages([
                'so_vo_thuc_te' => 'Số vỏ không được âm.',
            ]);
        }

        return DB::transaction(function () use (
            $thuongHieu,
            $soVoThucTe,
            $nguoiThucHienId,
            $ghiChu
        ) {
            // Chỉ chấp nhận thương hiệu có sản phẩm nước bình.
            $sanPhamHopLe = DB::table('sanpham')
                ->where('co_vo_binh', 1)
                ->whereRaw('LOWER(TRIM(thuong_hieu)) = ?', [
                    $thuongHieu,
                ])
                ->exists();

            if (!$sanPhamHopLe) {
                throw ValidationException::withMessages([
                    'thuong_hieu' =>
                        'Thương hiệu không có sản phẩm nước bình.',
                ]);
            }

            DB::table('tonkhovobinh')->insertOrIgnore([
                'thuong_hieu' => $thuongHieu,
                'so_vo_rong' => 0,
                'da_kiem_ke' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $tonKho = DB::table('tonkhovobinh')
                ->where('thuong_hieu', $thuongHieu)
                ->lockForUpdate()
                ->first();

            if (!$tonKho) {
                throw ValidationException::withMessages([
                    'ton_kho' => 'Không tìm thấy tồn kho vỏ.',
                ]);
            }

            if ($tonKho->da_kiem_ke) {
                throw ValidationException::withMessages([
                    'kiem_ke' =>
                        'Thương hiệu đã kiểm kê đầu kỳ. Không thể kiểm kê lại.',
                ]);
            }

            $maNguon = 'KIEMKE-DAUKY-' . $tonKho->id;

            DB::table('tonkhovobinh')
                ->where('id', $tonKho->id)
                ->update([
                    'so_vo_rong' => $soVoThucTe,
                    'da_kiem_ke' => true,
                    'updated_at' => now(),
                ]);

            DB::table('lichsutonvobinh')->insert([
                'ton_kho_vo_binh_id' => $tonKho->id,
                'loai_bien_dong' => 'kiem_ke_dau_ky',
                'so_luong' => $soVoThucTe,
                'ton_truoc' => 0,
                'ton_sau' => $soVoThucTe,
                'ma_tham_chieu' => $maNguon,
                'ma_nguon' => $maNguon,
                'nguoi_thuc_hien_id' => $nguoiThucHienId,
                'ghi_chu' => $ghiChu ?: 'Kiểm kê tồn vỏ đầu kỳ',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'thuong_hieu' => $thuongHieu,
                'so_vo_rong' => $soVoThucTe,
                'da_kiem_ke' => true,
            ];
        }, 3);
    }
}
