<?php

namespace App\Services;

use App\Services\VoBinh\TonKhoVoBinhService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhieuNhapService
{
    public const GIOI_HAN_KHO = 10000;

    public function __construct(
        private readonly TonKhoVoBinhService $tonKhoVoBinhService
    ) {}

    // Tao phieu nhap kho.

    public function taoPhieuNhap(
        array $data,
        int $nguoiTaoId,
        bool $nhapKhoNgay = false
    ): int {

        return DB::transaction(function () use (
            $data,
            $nguoiTaoId,
            $nhapKhoNgay
        ) {

            $maPhieu = $data['ma_phieu_nhap']
                ?? $this->taoMaPhieuTuDong();

            $phieuId = DB::table('phieunhap')->insertGetId([
                'ma_phieu_nhap' => $maPhieu,

                'nha_cung_cap_id' => (int) $data['nha_cung_cap_id'],

                'nguoi_tao_id' => $nguoiTaoId,

                'ngay_nhap' => $nhapKhoNgay
                    ? ($data['ngay_nhap'] ?? now())
                    : ($data['ngay_nhap'] ?? null),

                'trang_thai' => 'nhap',

                'tong_tien' => 0,

                'ghi_chu' => $data['ghi_chu'] ?? null,

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->dongBoChiTietVaTongTien(
                $phieuId,
                $data['items']
            );

            if ($nhapKhoNgay) {

                try {

                    $this->xacNhanNhapKho(
                        $phieuId,
                        $nguoiTaoId
                    );

                } catch (\DomainException $e) {

                    // Hien loi tai form tao phieu nhap.
                    // Transaction se huy toan bo phieu neu nhap that bai.

                    throw ValidationException::withMessages([
                        'nhap_kho' => $e->getMessage(),
                    ]);
                }
            }

            return $phieuId;

        }, 3);
    }

    // Cap nhat phieu nhap dang o trang thai nhap.

    public function capNhatPhieuNhap(
        int $phieuId,
        array $data,
        int $nguoiThucHienId
    ): void {

        DB::transaction(function () use (
            $phieuId,
            $data
        ) {

            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai !== 'nhap') {

                throw ValidationException::withMessages([
                    'trang_thai' =>
                        'Chỉ có thể chỉnh sửa phiếu nhập đang ở trạng thái nháp.',
                ]);
            }

            DB::table('phieunhap')
                ->where('id', $phieuId)
                ->update([
                    'nha_cung_cap_id' => (int) $data['nha_cung_cap_id'],

                    'ngay_nhap' => $data['ngay_nhap']
                        ?? $phieu->ngay_nhap,

                    'ghi_chu' => $data['ghi_chu'] ?? null,

                    'updated_at' => now(),
                ]);

            $this->dongBoChiTietVaTongTien(
                $phieuId,
                $data['items']
            );

        }, 3);
    }

    // Kiem tra gioi han ton kho.

    private function kiemTraGioiHanNhapKho(
        int $soLuongNhap
    ): void {

        if ($soLuongNhap < 0) {

            throw new \DomainException(
                'Số lượng nhập kho không hợp lệ.'
            );
        }

        // Khong nhap them hang hoa.
        // Van cho phep xu ly phieu tra vo rong.

        if ($soLuongNhap === 0) {
            return;
        }

        // Khoa chung de chan hai phieu nhap dong thoi
        // cung vuot qua gioi han kho.

        $khoaKho = DB::table('khoa_nhap_kho')
            ->where('id', 1)
            ->lockForUpdate()
            ->first();

        if (!$khoaKho) {

            throw new \DomainException(
                'Chưa khởi tạo khóa nhập kho. Vui lòng kiểm tra migration.'
            );
        }

        // Doc va khoa ton kho hien tai.
        // so_luong_giu da nam trong so_luong_ton.

        $tonKho = DB::table('tonkho')
            ->orderBy('id')
            ->lockForUpdate()
            ->get([
                'id',
                'so_luong_ton',
            ]);

        $tongTon = (int) $tonKho->sum('so_luong_ton');

        $sucChuaConLai = max(
            0,
            self::GIOI_HAN_KHO - $tongTon
        );

        $tongSauNhap = $tongTon + $soLuongNhap;

        if ($tongSauNhap > self::GIOI_HAN_KHO) {

            throw new \DomainException(

                'Không thể nhập kho vì vượt giới hạn '
                . number_format(self::GIOI_HAN_KHO, 0, ',', '.')
                . ' sản phẩm. '

                . 'Tồn kho hiện tại: '
                . number_format($tongTon, 0, ',', '.')
                . '. '

                . 'Số lượng muốn nhập: '
                . number_format($soLuongNhap, 0, ',', '.')
                . '. '

                . 'Kho chỉ còn sức chứa: '
                . number_format($sucChuaConLai, 0, ',', '.')
                . ' sản phẩm.'
            );
        }
    }

    // Xac nhan nhap kho.

    public function xacNhanNhapKho(
        int $phieuId,
        int $nguoiThucHienId
    ): void {

        DB::transaction(function () use (
            $phieuId,
            $nguoiThucHienId
        ) {

            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai !== 'nhap') {

                throw new \DomainException(
                    'Phiếu nhập không ở trạng thái chờ nhập kho.'
                );
            }

            $chiTiets = DB::table('chitietphieunhap as ct')
                ->join(
                    'sanpham as sp',
                    'sp.id',
                    '=',
                    'ct.san_pham_id'
                )
                ->where('ct.phieu_nhap_id', $phieuId)
                ->select(
                    'ct.*',
                    'sp.ten_san_pham',
                    'sp.thuong_hieu',
                    'sp.co_vo_binh'
                )
                ->orderBy('ct.san_pham_id')
                ->get();

            if ($chiTiets->isEmpty()) {

                throw new \DomainException(
                    'Phiếu nhập chưa có dòng sản phẩm nào.'
                );
            }

            // Kiem tra so luong truoc khi cap nhat kho.

            foreach ($chiTiets as $ct) {

                if ((int) $ct->so_luong < 0) {

                    throw new \DomainException(
                        'Phiếu nhập có số lượng sản phẩm không hợp lệ.'
                    );
                }
            }

            $tongSoLuongNhap = (int) $chiTiets->sum(
                'so_luong'
            );

            // Kiem tra gioi han 10.000 trong transaction.
            // Neu vuot thi dung toan bo phieu nhap.

            $this->kiemTraGioiHanNhapKho(
                $tongSoLuongNhap
            );

            $tongTien = 0;

            foreach ($chiTiets as $ct) {

                $soLuong = (int) $ct->so_luong;

                $thanhTien = round(
                    $soLuong * (float) $ct->don_gia_nhap,
                    2
                );

                $tongTien += $thanhTien;

                DB::table('tonkho')->insertOrIgnore([
                    'san_pham_id' => $ct->san_pham_id,
                    'so_luong_ton' => 0,
                    'so_luong_giu' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $tonKho = DB::table('tonkho')
                    ->where(
                        'san_pham_id',
                        $ct->san_pham_id
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$tonKho) {

                    throw new \DomainException(
                        'Không tìm thấy tồn kho sản phẩm '
                        . $ct->ten_san_pham
                    );
                }

                $tonTruoc = (int) $tonKho->so_luong_ton;

                $tonSau = $tonTruoc + $soLuong;

                DB::table('tonkho')
                    ->where('id', $tonKho->id)
                    ->update([
                        'so_luong_ton' => $tonSau,
                        'updated_at' => now(),
                    ]);

                // Ghi lich su bien dong kho.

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

                    'ghi_chu' =>
                        'Nhập kho theo phiếu '
                        . $phieu->ma_phieu_nhap,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Xu ly vo binh tra nha cung cap.

                $soVoTra = (int) ($ct->so_vo_tra ?? 0);

                if ((bool) $ct->co_vo_binh && $soVoTra > 0) {

                    $thuongHieu = trim(
                        (string) ($ct->thuong_hieu ?? '')
                    );

                    if ($thuongHieu === '') {

                        throw new \DomainException(

                            'Sản phẩm "'
                            . $ct->ten_san_pham
                            . '" có vỏ bình nhưng thiếu thương hiệu.'
                        );
                    }

                    $this->tonKhoVoBinhService->bienDong(

                        thuongHieu: $thuongHieu,

                        loai: 'xuat_nha_cung_cap',

                        soLuong: $soVoTra,

                        maNguon:
                            'PN:'
                            . $phieu->ma_phieu_nhap
                            . ':SP:'
                            . $ct->san_pham_id
                            . ':VO_TRA',

                        nguoiThucHienId: $nguoiThucHienId,

                        ghiChu:
                            'Trả '
                            . $soVoTra
                            . ' vỏ rỗng theo phiếu nhập '
                            . $phieu->ma_phieu_nhap
                            . ' ('
                            . $ct->ten_san_pham
                            . ')'
                    );
                }
            }

            // Hoan tat phieu nhap.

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

    // Huy phieu nhap.

    public function huyPhieuNhap(
        int $phieuId,
        int $nguoiThucHienId,
        ?string $lyDo = null
    ): void {

        DB::transaction(function () use (
            $phieuId,
            $nguoiThucHienId,
            $lyDo
        ) {

            $phieu = DB::table('phieunhap')
                ->where('id', $phieuId)
                ->lockForUpdate()
                ->first();

            abort_if(!$phieu, 404);

            if ($phieu->trang_thai === 'huy') {

                throw new \DomainException(
                    'Phiếu nhập đã được hủy trước đó.'
                );
            }

            if ($phieu->trang_thai === 'da_nhap') {

                $chiTiets = DB::table('chitietphieunhap as ct')
                    ->join(
                        'sanpham as sp',
                        'sp.id',
                        '=',
                        'ct.san_pham_id'
                    )
                    ->where('ct.phieu_nhap_id', $phieuId)
                    ->select(
                        'ct.*',
                        'sp.ten_san_pham',
                        'sp.thuong_hieu',
                        'sp.co_vo_binh'
                    )
                    ->orderBy('ct.san_pham_id')
                    ->get();

                foreach ($chiTiets as $ct) {

                    $tonKho = DB::table('tonkho')
                        ->where(
                            'san_pham_id',
                            $ct->san_pham_id
                        )
                        ->lockForUpdate()
                        ->first();

                    $tonTruoc = (int) (
                        $tonKho->so_luong_ton ?? 0
                    );

                    $dangGiu = (int) (
                        $tonKho->so_luong_giu ?? 0
                    );

                    $soLuong = (int) $ct->so_luong;

                    $tonSau = $tonTruoc - $soLuong;

                    if (
                        !$tonKho
                        || $tonSau < 0
                        || $tonSau < $dangGiu
                    ) {

                        throw new \DomainException(

                            'Không thể hủy phiếu đã nhập vì tồn kho sản phẩm "'
                            . $ct->ten_san_pham
                            . '" không đủ để hoàn tác.'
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

                        'ghi_chu' =>
                            'Hoàn tác do hủy phiếu nhập '
                            . $phieu->ma_phieu_nhap
                            . ($lyDo ? ': ' . $lyDo : ''),

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $soVoTra = (int) ($ct->so_vo_tra ?? 0);

                    $thuongHieu = trim(
                        (string) ($ct->thuong_hieu ?? '')
                    );

                    if (
                        (bool) $ct->co_vo_binh
                        && $soVoTra > 0
                        && $thuongHieu !== ''
                    ) {

                        // Hoan tac giao dich tra vo.

                        $this->tonKhoVoBinhService->bienDong(

                            thuongHieu: $thuongHieu,

                            loai: 'nhap_nha_cung_cap',

                            soLuong: $soVoTra,

                            maNguon:
                                'HUY_PN:'
                                . $phieu->ma_phieu_nhap
                                . ':SP:'
                                . $ct->san_pham_id
                                . ':VO_TRA',

                            nguoiThucHienId: $nguoiThucHienId,

                            ghiChu:
                                'Hoàn tác '
                                . $soVoTra
                                . ' vỏ do hủy phiếu nhập '
                                . $phieu->ma_phieu_nhap
                        );
                    }
                }
            }

            $ghiChuMoi = trim(

                ($phieu->ghi_chu
                    ? $phieu->ghi_chu . ' | '
                    : '')

                . ($lyDo
                    ? 'Hủy: ' . $lyDo
                    : 'Đã hủy phiếu')
            );

            DB::table('phieunhap')
                ->where('id', $phieuId)
                ->update([
                    'trang_thai' => 'huy',
                    'ghi_chu' => $ghiChuMoi,
                    'updated_at' => now(),
                ]);

        }, 3);
    }

    // Dong bo chi tiet phieu nhap.

    private function dongBoChiTietVaTongTien(
        int $phieuId,
        array $items
    ): void {

        $sanPhamMap = DB::table('sanpham')
            ->whereIn(
                'id',
                array_unique(
                    array_map(
                        fn ($i) => (int) $i['san_pham_id'],
                        $items
                    )
                )
            )
            ->pluck('co_vo_binh', 'id');

        $gopTheoSanPham = [];

        foreach ($items as $item) {

            $spId = (int) $item['san_pham_id'];

            $soLuong = (int) $item['so_luong'];

            $donGia = (float) $item['don_gia_nhap'];

            $coVoBinh = (bool) (
                $sanPhamMap[$spId] ?? false
            );

            $soVoTra = $coVoBinh

                ? max(
                    0,
                    (int) ($item['so_vo_tra'] ?? 0)
                )

                : 0;

            if (!isset($gopTheoSanPham[$spId])) {

                $gopTheoSanPham[$spId] = [
                    'san_pham_id' => $spId,
                    'so_luong' => $soLuong,
                    'so_vo_tra' => $soVoTra,
                    'don_gia_nhap' => $donGia,
                ];

            } else {

                $gopTheoSanPham[$spId]['so_luong']
                    += $soLuong;

                $gopTheoSanPham[$spId]['so_vo_tra']
                    += $soVoTra;

                $gopTheoSanPham[$spId]['don_gia_nhap']
                    = $donGia;
            }
        }

        DB::table('chitietphieunhap')
            ->where('phieu_nhap_id', $phieuId)
            ->delete();

        $tongTien = 0;

        $now = now();

        $rows = [];

        foreach ($gopTheoSanPham as $row) {

            $thanhTien = round(
                $row['so_luong'] * $row['don_gia_nhap'],
                2
            );

            $tongTien += $thanhTien;

            $rows[] = [
                'phieu_nhap_id' => $phieuId,

                'san_pham_id' => $row['san_pham_id'],

                'so_luong' => $row['so_luong'],

                'so_vo_tra' => $row['so_vo_tra'],

                'don_gia_nhap' => round(
                    $row['don_gia_nhap'],
                    2
                ),

                'thanh_tien' => $thanhTien,

                'created_at' => $now,

                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {

            DB::table('chitietphieunhap')
                ->insert($rows);
        }

        DB::table('phieunhap')
            ->where('id', $phieuId)
            ->update([
                'tong_tien' => round($tongTien, 2),
                'updated_at' => $now,
            ]);
    }

    // Tao ma phieu nhap tu dong.

    private function taoMaPhieuTuDong(): string
    {
        do {

            $ma = 'PN-'
                . now()->format('ymd')
                . '-'
                . Str::upper(Str::random(5));

        } while (
            DB::table('phieunhap')
                ->where('ma_phieu_nhap', $ma)
                ->exists()
        );

        return $ma;
    }
}