<?php

namespace App\Services\VoBinh;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

        if ($soVoThucTe < 0 || $soVoThucTe > 4294967295) {
            throw ValidationException::withMessages([
                'so_vo_thuc_te' => 'Số vỏ không hợp lệ.',
            ]);
        }

        return DB::transaction(function () use (
            $thuongHieu,
            $soVoThucTe,
            $nguoiThucHienId,
            $ghiChu
        ) {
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

            $lanDau = !(bool) $tonKho->da_kiem_ke;
            $tonTruoc = $lanDau ? 0 : (int) $tonKho->so_vo_rong;
            $tonSau = $soVoThucTe;
            $now = now();

            DB::table('tonkhovobinh')
                ->where('id', $tonKho->id)
                ->update([
                    'so_vo_rong' => $tonSau,
                    'da_kiem_ke' => true,
                    'updated_at' => $now,
                ]);

            if ($lanDau) {
                $loaiBienDong = 'kiem_ke_dau_ky';
                $soLuongChenhLech = $tonSau;
                $ghiChuMacDinh = 'Kiểm kê tồn vỏ đầu kỳ';
                $maNguon = 'KIEMKE-DAUKY-' . $tonKho->id;
            } else {
                $chenhLech = $tonSau - $tonTruoc;
                $loaiBienDong = $chenhLech >= 0
                    ? 'dieu_chinh_tang'
                    : 'dieu_chinh_giam';
                $soLuongChenhLech = abs($chenhLech);
                $ghiChuMacDinh = 'Kiểm kê cập nhật tồn vỏ (' . $tonTruoc . ' -> ' . $tonSau . ')';
                $maNguon = 'KIEMKE-' . $tonKho->id . '-' . $now->format('YmdHis') . '-' . Str::upper(Str::random(4));
            }

            DB::table('lichsutonvobinh')->insert([
                'ton_kho_vo_binh_id' => $tonKho->id,
                'loai_bien_dong' => $loaiBienDong,
                'so_luong' => $soLuongChenhLech,
                'ton_truoc' => $tonTruoc,
                'ton_sau' => $tonSau,
                'ma_tham_chieu' => $maNguon,
                'ma_nguon' => $maNguon,
                'nguoi_thuc_hien_id' => $nguoiThucHienId,
                'ghi_chu' => $ghiChu ?: $ghiChuMacDinh,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return [
                'thuong_hieu' => $thuongHieu,
                'so_vo_rong' => $tonSau,
                'da_kiem_ke' => true,
            ];
        }, 3);
    }
}