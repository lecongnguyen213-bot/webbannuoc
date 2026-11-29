<?php

namespace App\Services\VoBinh;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TonKhoVoBinhService
{
    public function bienDong(
        string $thuongHieu,
        string $loai,
        int $soLuong,
        string $maNguon,
        ?int $nguoiThucHienId = null,
        ?string $ghiChu = null
    ): array {
        $thuongHieu = mb_strtolower(
            trim($thuongHieu),
            'UTF-8'
        );
        $maNguon = trim($maNguon);

        $loaiTang = [
            'thu_hoi_khach',
            'nhap_nha_cung_cap',
            'dieu_chinh_tang',
        ];

        $loaiGiam = [
            'xuat_nha_cung_cap',
            'dieu_chinh_giam',
            'giao_khach',
        ];

        if (
            $thuongHieu === '' ||
            mb_strlen($thuongHieu) > 100 ||
            $maNguon === '' ||
            mb_strlen($maNguon) > 191 ||
            $soLuong <= 0 ||
            !in_array($loai, array_merge($loaiTang, $loaiGiam), true)
        ) {
            throw ValidationException::withMessages([
                'vo_binh' => 'Thông tin biến động vỏ không hợp lệ.',
            ]);
        }

        return DB::transaction(function () use ($thuongHieu, $loai, $soLuong, $maNguon, $nguoiThucHienId, $ghiChu, $loaiTang) {
            // Khóa mã nguồn trước để tránh xử lý trùng.
            $daCo = DB::table('lichsutonvobinh')
                ->where('ma_nguon', $maNguon)
                ->first();

            if ($daCo) {
                throw ValidationException::withMessages([
                    'vo_binh' => 'Nghiệp vụ vỏ này đã được ghi nhận.',
                ]);
            }

            // Tạo bản ghi thương hiệu nếu chưa tồn tại.
            DB::table('tonkhovobinh')->insertOrIgnore([
                'thuong_hieu' => $thuongHieu,
                'so_vo_rong' => 0,
                'da_kiem_ke' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $ton = DB::table('tonkhovobinh')
                ->where('thuong_hieu', $thuongHieu)
                ->lockForUpdate()
                ->first();

            if (!$ton) {
                throw ValidationException::withMessages([
                    'vo_binh' => 'Không tìm thấy tồn kho vỏ.',
                ]);
            }

            if (!$ton->da_kiem_ke) {
                throw ValidationException::withMessages([
                    'vo_binh' =>
                        'Cần kiểm kê tồn vỏ đầu kỳ trước khi phát sinh giao dịch.',
                ]);
            }

            // Kiểm tra lại sau khi đã khóa dòng tồn kho.
            if (
                DB::table('lichsutonvobinh')
                    ->where('ma_nguon', $maNguon)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'vo_binh' => 'Nghiệp vụ vỏ này đã được ghi nhận.',
                ]);
            }

            $truoc = (int) $ton->so_vo_rong;

            $sau = in_array($loai, $loaiTang, true)
                ? $truoc + $soLuong
                : $truoc - $soLuong;

            if ($sau < 0 || $sau > 4294967295) {
                throw ValidationException::withMessages([
                    'vo_binh' => 'Số lượng tồn vỏ không hợp lệ.',
                ]);
            }

            DB::table('tonkhovobinh')
                ->where('id', $ton->id)
                ->update([
                    'so_vo_rong' => $sau,
                    'updated_at' => now(),
                ]);

            DB::table('lichsutonvobinh')->insert([
                'ton_kho_vo_binh_id' => $ton->id,
                'loai_bien_dong' => $loai,
                'so_luong' => $soLuong,
                'ton_truoc' => $truoc,
                'ton_sau' => $sau,
                'ma_tham_chieu' => $maNguon,
                'ma_nguon' => $maNguon,
                'nguoi_thuc_hien_id' => $nguoiThucHienId,
                'ghi_chu' => $ghiChu,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'thuong_hieu' => $thuongHieu,
                'ton_truoc' => $truoc,
                'ton_sau' => $sau,
            ];
        }, 3);
    }
}
