<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Services\PhieuNhapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhieuNhapController extends Controller
{
    public function __construct(
        private readonly PhieuNhapService $phieuNhapService
    ) {
    }

    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('q', ''));
        $trangThai = $request->query('trang_thai');
        $nhaCungCapId = $request->query('nha_cung_cap_id');

        if (!in_array($trangThai, ['nhap', 'da_nhap', 'huy'], true)) {
            $trangThai = null;
        }

        if ($nhaCungCapId !== null && $nhaCungCapId !== '' && (!ctype_digit((string) $nhaCungCapId) || (int) $nhaCungCapId < 1)) {
            $nhaCungCapId = null;
        }

        $nhaCungCaps = DB::table('nhacungcap')
            ->orderBy('ten_nha_cung_cap')
            ->get();

        $thongKe = DB::table('phieunhap')
            ->selectRaw('COUNT(*) as tong_phieu')
            ->selectRaw("SUM(CASE WHEN trang_thai = 'nhap' THEN 1 ELSE 0 END) as so_phieu_nhap")
            ->selectRaw("SUM(CASE WHEN trang_thai = 'da_nhap' THEN 1 ELSE 0 END) as so_phieu_da_nhap")
            ->selectRaw("COALESCE(SUM(CASE WHEN trang_thai = 'da_nhap' THEN tong_tien ELSE 0 END), 0) as tong_gia_tri_nhap")
            ->first();

        $query = DB::table('phieunhap as pn')
            ->leftJoin('nhacungcap as ncc', 'ncc.id', '=', 'pn.nha_cung_cap_id')
            ->leftJoin('users as u', 'u.id', '=', 'pn.nguoi_tao_id')
            ->select(
                'pn.*',
                'ncc.ten_nha_cung_cap',
                'ncc.ma_nha_cung_cap',
                'u.name as ten_nguoi_tao'
            );

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('pn.ma_phieu_nhap', 'like', "%{$tuKhoa}%")
                    ->orWhere('ncc.ten_nha_cung_cap', 'like', "%{$tuKhoa}%")
                    ->orWhere('ncc.ma_nha_cung_cap', 'like', "%{$tuKhoa}%");
            });
        }

        if ($trangThai !== null) {
            $query->where('pn.trang_thai', $trangThai);
        }

        if ($nhaCungCapId !== null && $nhaCungCapId !== '') {
            $query->where('pn.nha_cung_cap_id', (int) $nhaCungCapId);
        }

        $phieuNhaps = $query->orderByDesc('pn.id')
            ->paginate(12)
            ->withQueryString();

        return view('quanly.phieunhap.index', compact(
            'phieuNhaps',
            'nhaCungCaps',
            'thongKe',
            'tuKhoa',
            'trangThai',
            'nhaCungCapId'
        ));
    }

    public function create(Request $request)
    {
        $laPhieuThuVo = $request->query('loai') === 'thu_vo';

        $nhaCungCaps = DB::table('nhacungcap')
            ->where('trang_thai', 1)
            ->orderBy('ten_nha_cung_cap')
            ->get();

        $querySanPham = DB::table('sanpham')
            ->select('id', 'ma_san_pham', 'ten_san_pham', 'don_vi_tinh', 'thuong_hieu', 'co_vo_binh')
            ->orderBy('ten_san_pham');

        if ($laPhieuThuVo) {
            $querySanPham->where('co_vo_binh', 1);
        }

        $sanPhams = $querySanPham->get();

        if ($laPhieuThuVo) {
            return view('quanly.phieunhap.thu_vo', compact('nhaCungCaps', 'sanPhams'));
        }

        return view('quanly.phieunhap.create', compact('nhaCungCaps', 'sanPhams'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePhieuNhap($request);
        $nhapKhoNgay = $request->boolean('nhap_kho_ngay');

        try {
            $id = $this->phieuNhapService->taoPhieuNhap($data, (int) Auth::id(), $nhapKhoNgay);

            return redirect()
                ->route('quan-ly.phieu-nhap.show', $id)
                ->with('success', $nhapKhoNgay ? 'Đã tạo và xác nhận thành công.' : 'Đã lưu phiếu nháp.');
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function storeNhaPhanPhoi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ten_nha_cung_cap' => ['required', 'string', 'max:255'],
            'ma_nha_cung_cap' => ['nullable', 'string', 'max:50', 'unique:nhacungcap,ma_nha_cung_cap'],
            'so_dien_thoai' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'dia_chi' => ['nullable', 'string', 'max:500'],
        ]);

        $maNcc = $validated['ma_nha_cung_cap'] ?? '';
        if ($maNcc === '') {
            do {
                $maNcc = 'NCC-' . Str::upper(Str::random(5));
            } while (DB::table('nhacungcap')->where('ma_nha_cung_cap', $maNcc)->exists());
        }

        $id = DB::table('nhacungcap')->insertGetId([
            'ma_nha_cung_cap' => $maNcc,
            'ten_nha_cung_cap' => $validated['ten_nha_cung_cap'],
            'so_dien_thoai' => $validated['so_dien_thoai'] ?? null,
            'email' => $validated['email'] ?? null,
            'dia_chi' => $validated['dia_chi'] ?? null,
            'trang_thai' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'id' => $id,
            'ma_nha_cung_cap' => $maNcc,
            'ten_nha_cung_cap' => $validated['ten_nha_cung_cap'],
        ], 201);
    }

    public function show(int $id)
    {
        $phieuNhap = DB::table('phieunhap as pn')
            ->leftJoin('nhacungcap as ncc', 'ncc.id', '=', 'pn.nha_cung_cap_id')
            ->leftJoin('users as u', 'u.id', '=', 'pn.nguoi_tao_id')
            ->where('pn.id', $id)
            ->select(
                'pn.*',
                'ncc.ma_nha_cung_cap',
                'ncc.ten_nha_cung_cap',
                'ncc.so_dien_thoai as sdt_ncc',
                'ncc.dia_chi as dia_chi_ncc',
                'u.name as ten_nguoi_tao'
            )
            ->first();

        abort_if(!$phieuNhap, 404);

        $chiTiets = DB::table('chitietphieunhap as ct')
            ->join('sanpham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->where('ct.phieu_nhap_id', $id)
            ->select(
                'ct.*',
                'sp.ma_san_pham',
                'sp.ten_san_pham',
                'sp.don_vi_tinh',
                'sp.thuong_hieu',
                'sp.co_vo_binh'
            )
            ->orderBy('ct.id')
            ->get();

        return view('quanly.phieunhap.show', compact('phieuNhap', 'chiTiets'));
    }

    public function edit(int $id)
    {
        $phieuNhap = DB::table('phieunhap')->where('id', $id)->first();
        abort_if(!$phieuNhap, 404);

        if ($phieuNhap->trang_thai !== 'nhap') {
            return redirect()
                ->route('quan-ly.phieu-nhap.show', $id)
                ->with('error', 'Chỉ có thể sửa phiếu nhập đang ở trạng thái nháp.');
        }

        $chiTiets = DB::table('chitietphieunhap')
            ->where('phieu_nhap_id', $id)
            ->orderBy('id')
            ->get();

        $nhaCungCaps = DB::table('nhacungcap')
            ->orderBy('ten_nha_cung_cap')
            ->get();

        $sanPhams = DB::table('sanpham')
            ->select('id', 'ma_san_pham', 'ten_san_pham', 'don_vi_tinh', 'thuong_hieu', 'co_vo_binh')
            ->orderBy('ten_san_pham')
            ->get();

        return view('quanly.phieunhap.edit', compact('phieuNhap', 'chiTiets', 'nhaCungCaps', 'sanPhams'));
    }

    public function update(Request $request, int $id)
    {
        $data = $this->validatePhieuNhap($request);

        try {
            $this->phieuNhapService->capNhatPhieuNhap($id, $data, (int) Auth::id());

            return redirect()
                ->route('quan-ly.phieu-nhap.show', $id)
                ->with('success', 'Đã cập nhật phiếu nhập.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function xacNhan(int $id)
    {
        try {
            $this->phieuNhapService->xacNhanNhapKho($id, (int) Auth::id());

            return back()->with('success', 'Đã xác nhận nhập kho và cập nhật tồn kho sản phẩm / vỏ bình.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function huy(Request $request, int $id)
    {
        $request->validate([
            'ly_do' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->phieuNhapService->huyPhieuNhap($id, (int) Auth::id(), $request->input('ly_do'));

            return back()->with('success', 'Đã hủy phiếu nhập.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function congNoVo(Request $request)
    {
        $nhaCungCapId = $request->query('nha_cung_cap_id');
        $thuongHieu = trim((string) $request->query('thuong_hieu', ''));

        if ($nhaCungCapId !== null && $nhaCungCapId !== '' && (!ctype_digit((string) $nhaCungCapId) || (int) $nhaCungCapId < 1)) {
            $nhaCungCapId = null;
        }

        // 1. Tổng hợp công nợ vỏ theo từng (Nhà phân phối, Thương hiệu) trên các phiếu đã nhập
        $tongNoQuery = DB::table('chitietphieunhap as ct')
            ->join('phieunhap as pn', 'pn.id', '=', 'ct.phieu_nhap_id')
            ->join('sanpham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->leftJoin('nhacungcap as ncc', 'ncc.id', '=', 'pn.nha_cung_cap_id')
            ->where('pn.trang_thai', 'da_nhap')
            ->where('sp.co_vo_binh', 1)
            ->whereNotNull('sp.thuong_hieu')
            ->whereRaw("TRIM(sp.thuong_hieu) <> ''");

        if ($nhaCungCapId !== null && $nhaCungCapId !== '') {
            $tongNoQuery->where('pn.nha_cung_cap_id', (int) $nhaCungCapId);
        }

        if ($thuongHieu !== '') {
            $tongNoQuery->whereRaw('LOWER(TRIM(sp.thuong_hieu)) = ?', [mb_strtolower($thuongHieu, 'UTF-8')]);
        }

        $tongNoTheoNpp = $tongNoQuery
            ->select(
                'pn.nha_cung_cap_id',
                'ncc.ma_nha_cung_cap',
                'ncc.ten_nha_cung_cap',
                'ncc.so_dien_thoai',
                DB::raw('LOWER(TRIM(sp.thuong_hieu)) as thuong_hieu'),
                DB::raw('SUM(ct.so_luong) as tong_vo_nhap'),
                DB::raw('SUM(COALESCE(ct.so_vo_tra, 0)) as tong_vo_tra'),
                DB::raw('SUM(CAST(ct.so_luong AS SIGNED) - CAST(COALESCE(ct.so_vo_tra, 0) AS SIGNED)) as so_vo_no')
            )
            ->groupBy(
                'pn.nha_cung_cap_id',
                'ncc.ma_nha_cung_cap',
                'ncc.ten_nha_cung_cap',
                'ncc.so_dien_thoai',
                DB::raw('LOWER(TRIM(sp.thuong_hieu))')
            )
            ->orderBy('ncc.ten_nha_cung_cap')
            ->orderBy('thuong_hieu')
            ->get();

        // 2. Chi tiết từng hóa đơn/phiếu nhập để tính cấn trừ lũy kế theo thời gian
        $chiTietQuery = DB::table('chitietphieunhap as ct')
            ->join('phieunhap as pn', 'pn.id', '=', 'ct.phieu_nhap_id')
            ->join('sanpham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->leftJoin('nhacungcap as ncc', 'ncc.id', '=', 'pn.nha_cung_cap_id')
            ->where('pn.trang_thai', 'da_nhap')
            ->where('sp.co_vo_binh', 1)
            ->whereNotNull('sp.thuong_hieu')
            ->whereRaw("TRIM(sp.thuong_hieu) <> ''");

        if ($nhaCungCapId !== null && $nhaCungCapId !== '') {
            $chiTietQuery->where('pn.nha_cung_cap_id', (int) $nhaCungCapId);
        }

        if ($thuongHieu !== '') {
            $chiTietQuery->whereRaw('LOWER(TRIM(sp.thuong_hieu)) = ?', [mb_strtolower($thuongHieu, 'UTF-8')]);
        }

        $cacPhieuTangDan = $chiTietQuery
            ->select(
                'pn.id as phieu_nhap_id',
                'pn.ma_phieu_nhap',
                'pn.ngay_nhap',
                'pn.nha_cung_cap_id',
                'ncc.ten_nha_cung_cap',
                DB::raw('LOWER(TRIM(sp.thuong_hieu)) as thuong_hieu'),
                'sp.ten_san_pham',
                'ct.so_luong as so_vo_nhap',
                DB::raw('COALESCE(ct.so_vo_tra, 0) as so_vo_tra')
            )
            ->orderBy('pn.ngay_nhap')
            ->orderBy('pn.id')
            ->orderBy('ct.id')
            ->get();

        $luyKeTheoCap = [];
        $lichSuCanTru = $cacPhieuTangDan->map(function ($dong) use (&$luyKeTheoCap) {
            $key = ($dong->nha_cung_cap_id ?? 0) . '|' . $dong->thuong_hieu;
            $noTruoc = $luyKeTheoCap[$key] ?? 0;
            $bienDong = (int) $dong->so_vo_nhap - (int) $dong->so_vo_tra;
            $noSau = $noTruoc + $bienDong;
            $luyKeTheoCap[$key] = $noSau;

            $dong->no_truoc = $noTruoc;
            $dong->bien_dong_no = $bienDong;
            $dong->no_sau = $noSau;

            return $dong;
        })->reverse()->values();

        $nhaCungCaps = DB::table('nhacungcap')
            ->orderBy('ten_nha_cung_cap')
            ->get();

        $danhSachThuongHieu = DB::table('sanpham')
            ->where('co_vo_binh', 1)
            ->whereNotNull('thuong_hieu')
            ->selectRaw('DISTINCT LOWER(TRIM(thuong_hieu)) as thuong_hieu')
            ->orderBy('thuong_hieu')
            ->pluck('thuong_hieu')
            ->filter()
            ->values();

        return view('quanly.phieunhap.cong_no_vo', compact(
            'tongNoTheoNpp',
            'lichSuCanTru',
            'nhaCungCaps',
            'danhSachThuongHieu',
            'nhaCungCapId',
            'thuongHieu'
        ));
    }

    private function validatePhieuNhap(Request $request): array
    {
        $laPhieuThuVo = $request->boolean('la_phieu_thu_vo');

        $validated = $request->validate([
            'nha_cung_cap_id' => ['required', 'integer', 'exists:nhacungcap,id'],
            'ngay_nhap' => ['nullable', 'date'],
            'ghi_chu' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.san_pham_id' => ['required', 'integer', 'exists:sanpham,id'],
            'items.*.so_luong' => ['required', 'integer', $laPhieuThuVo ? 'min:0' : 'min:0', 'max:1000000'],
            'items.*.so_vo_tra' => ['nullable', 'integer', $laPhieuThuVo ? 'min:1' : 'min:0', 'max:1000000'],
            'items.*.don_gia_nhap' => ['required', 'numeric', 'min:0', 'max:999999999999'],

        ]);

        foreach ($validated['items'] as $idx => $item) {
            $sl = (int) ($item['so_luong'] ?? 0);
            $vo = (int) ($item['so_vo_tra'] ?? 0);

            if ($laPhieuThuVo && $vo < 1) {
                throw ValidationException::withMessages([
                    "items.{$idx}.so_vo_tra" => 'Phiếu thu vỏ cần nhập số lượng vỏ lớn hơn 0.',

                ]);
            }

            if (!$laPhieuThuVo && $sl === 0 && $vo === 0) {
                throw ValidationException::withMessages([
                    "items.{$idx}.so_luong" => 'Cần nhập số lượng hàng hoặc số vỏ trả lớn hơn 0.',
                ]);
            }
            if (!$laPhieuThuVo && $sl >10000) {
                throw ValidationException::withMessages([
                    "items.{$idx}.so_luong" => 'Số lượng tồn kho đã vượt quá giới hạn 10.000',
                ]);
            }
        }

        return $validated;
    }
}