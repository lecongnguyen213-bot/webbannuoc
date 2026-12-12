<?php

namespace App\Services;

use App\Services\VoBinh\TonKhoVoBinhService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhieuNhapService
{
    public function __construct(
        private readonly TonKhoVoBinhService $tonKhoVoBinhService
    ) {}

    public function taoPhieuNhap(array $data, int $nguoiTaoId, bool $nhapKhoNgay = false): int
    {
        return DB::transaction(function () use ($data, $nguoiTaoId, $nhapKhoNgay) {
            $maPhieu = $data['ma_phieu_nhap'] ?? $this->taoMaPhieuTuDong();

            $phieuId = DB::table('phieunhap')->insertGetId([
                'ma_phieu_nhap' => $maPhieu,
                'nha_cung_cap_id' => (int) $data['nha_cung_cap_id'],
                'nguoi_tao_id' => $nguoiTaoId,
                'ngay_nhap' => $nhapKhoNgay ? ($data['ngay_nhap'] ?? now()) : ($data['ngay_nhap'] ?? null),
                'trang_thai' => 'nhap',
                'tong_tien' => 0,
                'ghi_chu' => $data['ghi_chu'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->dongBoChiTietVaTongTien($phieuId, $data['items']);

            if ($nhapKhoNgay) {
                $this->xacNhanNhapKho($phieuId, $nguoiTaoId);
            }

            return $phieuId;
        }, 3);
    }

    public function capNhatPhieuNhap(int $phieuId, array $data, int $nguoiThucHienId): void
    {
        DB::transaction(function () use ($phieuId, $data) {
            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai !== 'nhap') {
                throw ValidationException::withMessages([
                    'trang_thai' => 'Chỉ có thể chỉnh sửa phiếu nhập đang ở trạng thái nháp.',
                ]);
            }

            DB::table('phieunhap')
                ->where('id', $phieuId)
                ->update([
                    'nha_cung_cap_id' => (int) $data['nha_cung_cap_id'],
                    'ngay_nhap' => $data['ngay_nhap'] ?? $phieu->ngay_nhap,
                    'ghi_chu' => $data['ghi_chu'] ?? null,
                    'updated_at' => now(),
                ]);

            $this->dongBoChiTietVaTongTien($phieuId, $data['items']);
        }, 3);
    }

    public function xacNhanNhapKho(int $phieuId, int $nguoiThucHienId): void
    {
        DB::transaction(function () use ($phieuId, $nguoiThucHienId) {
            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai !== 'nhap') {
                throw new \DomainException('Phiếu nhập không ở trạng thái chờ nhập kho.');
            }

            $chiTiets = DB::table('chitietphieunhap as ct')
                ->join('sanpham as sp', 'sp.id', '=', 'ct.san_pham_id')
                ->where('ct.phieu_nhap_id', $phieuId)
                ->select(
                    'ct.*',
                    'sp.ten_san_pham',
                    'sp.thuong_hieu',
                    'sp.co_vo_binh'
                )
                ->get();

            if ($chiTiets->isEmpty()) {
                throw new \DomainException('Phiếu nhập chưa có dòng sản phẩm nào.');
            }

            $tongTien = 0;

            foreach ($chiTiets as $ct) {
                $soLuong = (int) $ct->so_luong;
                $thanhTien = round($soLuong * (float) $ct->don_gia_nhap, 2);
                $tongTien += $thanhTien;

                DB::table('tonkho')->insertOrIgnore([
                    'san_pham_id' => $ct->san_pham_id,
                    'so_luong_ton' => 0,
                    'so_luong_giu' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $tonKho = DB::table('tonkho')
                    ->where('san_pham_id', $ct->san_pham_id)
                    ->lockForUpdate()
                    ->first();

                $tonTruoc = (int) $tonKho->so_luong_ton;
                $tonSau = $tonTruoc + $soLuong;

                DB::table('tonkho')
                    ->where('id', $tonKho->id)
                    ->update([
                        'so_luong_ton' => $tonSau,
                        'updated_at' => now(),
                    ]);

                DB::table('lichsukho')->insert([
                    'san_pham_id' => $ct->san_pham_id,
                    'nguoi_thuc_hien_id' => $nguoiThucHienId,
                    'loai_bien_dong' => 'nhap_kho',
                    'so_luong' => $soLuong,
                    'ton_truoc' => $tonTruoc,
                    'ton_sau' => $tonSau,
                    'phieu_nhap_id' => $phieu->id,
                    'don_hang_id' => null,
                    'ma_tham_chieu' => $phieu->ma_phieu_nhap,
                    'ghi_chu' => 'Nhập kho theo phiếu ' . $phieu->ma_phieu_nhap,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $soVoTra = (int) ($ct->so_vo_tra ?? 0);
                if ((bool) $ct->co_vo_binh && $soVoTra > 0) {
                    $thuongHieu = trim((string) ($ct->thuong_hieu ?? ''));
                    if ($thuongHieu === '') {
                        throw new \DomainException(
                            'Sản phẩm "' . $ct->ten_san_pham . '" có vỏ bình nhưng thiếu thương hiệu để cập nhật tồn vỏ.'
                        );
                    }

                    // Trả vỏ rỗng cho nhà cung cấp khi nhận hàng bình
                    $this->tonKhoVoBinhService->bienDong(
                        thuongHieu: $thuongHieu,
                        loai: 'xuat_nha_cung_cap',
                        soLuong: $soVoTra,
                        maNguon: 'PN:' . $phieu->ma_phieu_nhap . ':SP:' . $ct->san_pham_id . ':VO_TRA',
                        nguoiThucHienId: $nguoiThucHienId,
                        ghiChu: 'Trả ' . $soVoTra . ' vỏ rỗng theo phiếu nhập ' . $phieu->ma_phieu_nhap . ' (' . $ct->ten_san_pham . ')'
                    );
                }
            }

            DB::table('phieunhap')
                ->where('id', $phieuId)
                ->update([
                    'trang_thai' => 'da_nhap',
                    'ngay_nhap' => $phieu->ngay_nhap ?? now(),
                    'tong_tien' => round($tongTien, 2),
                    'updated_at' => now(),
                ]);
        }, 3);
    }

    public function huyPhieuNhap(int $phieuId, int $nguoiThucHienId, ?string $lyDo = null): void
    {
        DB::transaction(function () use ($phieuId, $nguoiThucHienId, $lyDo) {
            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai === 'huy') {
                throw new \DomainException('Phiếu nhập đã được hủy trước đó.');
            }

            if ($phieu->trang_thai === 'da_nhap') {
                $chiTiets = DB::table('chitietphieunhap as ct')
                    ->join('sanpham as sp', 'sp.id', '=', 'ct.san_pham_id')
                    ->where('ct.phieu_nhap_id', $phieuId)
                    ->select('ct.*', 'sp.ten_san_pham', 'sp.thuong_hieu', 'sp.co_vo_binh')
                    ->get();

                foreach ($chiTiets as $ct) {
                    $tonKho = DB::table('tonkho')
                        ->where('san_pham_id', $ct->san_pham_id)
                        ->lockForUpdate()
                        ->first();

                    $tonTruoc = (int) ($tonKho->so_luong_ton ?? 0);
                    $dangGiu = (int) ($tonKho->so_luong_giu ?? 0);
                    $soLuong = (int) $ct->so_luong;
                    $tonSau = $tonTruoc - $soLuong;

                    if (!$tonKho || $tonSau < 0 || $tonSau < $dangGiu) {
                        throw new \DomainException(
                            'Không thể hủy phiếu đã nhập vì tồn kho sản phẩm "' . $ct->ten_san_pham . '" không đủ để hoàn tác.'
                        );
                    }

                    DB::table('tonkho')
                        ->where('id', $tonKho->id)
                        ->update([
                            'so_luong_ton' => $tonSau,
                            'updated_at' => now(),
                        ]);

                    DB::table('lichsukho')->insert([
                        'san_pham_id' => $ct->san_pham_id,
                        'nguoi_thuc_hien_id' => $nguoiThucHienId,
                        'loai_bien_dong' => 'dieu_chinh_giam',
                        'so_luong' => $soLuong,
                        'ton_truoc' => $tonTruoc,
                        'ton_sau' => $tonSau,
                        'phieu_nhap_id' => $phieu->id,
                        'don_hang_id' => null,
                        'ma_tham_chieu' => $phieu->ma_phieu_nhap,
                        'ghi_chu' => 'Hoàn tác do hủy phiếu nhập ' . $phieu->ma_phieu_nhap . ($lyDo ? ': ' . $lyDo : ''),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $soVoTra = (int) ($ct->so_vo_tra ?? 0);
                    $thuongHieu = trim((string) ($ct->thuong_hieu ?? ''));
                    if ((bool) $ct->co_vo_binh && $soVoTra > 0 && $thuongHieu !== '') {
                        // Hoàn tác biến động trả vỏ khi hủy phiếu đã nhập
                        $this->tonKhoVoBinhService->bienDong(
                            thuongHieu: $thuongHieu,
                            loai: 'nhap_nha_cung_cap',
                            soLuong: $soVoTra,
                            maNguon: 'HUY_PN:' . $phieu->ma_phieu_nhap . ':SP:' . $ct->san_pham_id . ':VO_TRA',
                            nguoiThucHienId: $nguoiThucHienId,
                            ghiChu: 'Hoàn tác ' . $soVoTra . ' vỏ do hủy phiếu nhập ' . $phieu->ma_phieu_nhap
                        );
                    }
                }
            }

            $ghiChuMoi = trim(($phieu->ghi_chu ? $phieu->ghi_chu . ' | ' : '') . ($lyDo ? 'Hủy: ' . $lyDo : 'Đã hủy phiếu'));

            DB::table('phieunhap')
                ->where('id', $phieuId)
                ->update([
                    'trang_thai' => 'huy',
                    'ghi_chu' => $ghiChuMoi,
                    'updated_at' => now(),
                ]);
        }, 3);
    }

    private function dongBoChiTietVaTongTien(int $phieuId, array $items): void
    {
        $sanPhamMap = DB::table('sanpham')
            ->whereIn('id', array_unique(array_map(fn ($i) => (int) $i['san_pham_id'], $items)))
            ->pluck('co_vo_binh', 'id');

        $gopTheoSanPham = [];
        foreach ($items as $item) {
            $spId = (int) $item['san_pham_id'];
            $soLuong = (int) $item['so_luong'];
            $donGia = (float) $item['don_gia_nhap'];
            $coVoBinh = (bool) ($sanPhamMap[$spId] ?? false);
            $soVoTra = $coVoBinh ? max(0, (int) ($item['so_vo_tra'] ?? 0)) : 0;

            if (!isset($gopTheoSanPham[$spId])) {
                $gopTheoSanPham[$spId] = [
                    'san_pham_id' => $spId,
                    'so_luong' => $soLuong,
                    'so_vo_tra' => $soVoTra,
                    'don_gia_nhap' => $donGia,
                ];
            } else {
                $gopTheoSanPham[$spId]['so_luong'] += $soLuong;
                $gopTheoSanPham[$spId]['so_vo_tra'] += $soVoTra;
                $gopTheoSanPham[$spId]['don_gia_nhap'] = $donGia;
            }
        }

        DB::table('chitietphieunhap')->where('phieu_nhap_id', $phieuId)->delete();

        $tongTien = 0;
        $now = now();
        $rows = [];

        foreach ($gopTheoSanPham as $row) {
            $thanhTien = round($row['so_luong'] * $row['don_gia_nhap'], 2);
            $tongTien += $thanhTien;

            $rows[] = [
                'phieu_nhap_id' => $phieuId,
                'san_pham_id' => $row['san_pham_id'],
                'so_luong' => $row['so_luong'],
                'so_vo_tra' => $row['so_vo_tra'],
                'don_gia_nhap' => round($row['don_gia_nhap'], 2),
                'thanh_tien' => $thanhTien,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {
            DB::table('chitietphieunhap')->insert($rows);
        }

        DB::table('phieunhap')
            ->where('id', $phieuId)
            ->update([
                'tong_tien' => round($tongTien, 2),
                'updated_at' => $now,
            ]);
    }

    private function taoMaPhieuTuDong(): string
    {
        do {
            $ma = 'PN-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
        } while (DB::table('phieunhap')->where('ma_phieu_nhap', $ma)->exists());

        return $ma;
    }
}