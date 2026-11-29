<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SanPham;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SanPhamController extends Controller
{
    // =====================================================
    // 1. DANH SÁCH SẢN PHẨM
    // =====================================================
    public function index(Request $request): View
    {
        $tuKhoa = trim((string) $request->query('q', ''));
        $danhMucId = $request->query('danh_muc_id');
        $trangThai = $request->query('trang_thai');

        $danhMucs = DB::table('danhmuc')
            ->orderBy('ten_danh_muc')
            ->get();

        $sanPhams = SanPham::query()
            ->with('danhMuc')
            ->when($tuKhoa !== '', function ($query) use ($tuKhoa) {
                $query->where(function ($q) use ($tuKhoa) {
                    $q->where('ten_san_pham', 'like', "%{$tuKhoa}%")
                        ->orWhere('ma_san_pham', 'like', "%{$tuKhoa}%")
                        ->orWhere('thuong_hieu', 'like', "%{$tuKhoa}%");
                });
            })
            ->when(
                $danhMucId !== null && $danhMucId !== '',
                fn($query) => $query->where('danh_muc_id', $danhMucId)
            )
            ->when(
                $trangThai !== null && $trangThai !== '',
                fn($query) => $query->where('trang_thai', $trangThai)
            )
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('quanly.sanpham.index', compact(
            'sanPhams',
            'danhMucs',
            'tuKhoa',
            'danhMucId',
            'trangThai'
        ));
    }

    // =====================================================
    // 2. TRANG THÊM SẢN PHẨM
    // =====================================================
    public function create(): View
    {
        $danhMucs = DB::table('danhmuc')
            ->where('trang_thai', 1)
            ->orderBy('ten_danh_muc')
            ->get();

        return view('quanly.sanpham.create', compact('danhMucs'));
    }

    // =====================================================
    // 3. LƯU SẢN PHẨM MỚI
    // =====================================================
    // =====================================================
// 3. LƯU SẢN PHẨM MỚI
// =====================================================
    public function store(Request $request)
    {
        $data = $request->validate([
            'danh_muc_id' => [
                'required',
                'integer',
                Rule::exists('danhmuc', 'id')
                    ->where('trang_thai', 1),
            ],
            'ma_san_pham' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sanpham', 'ma_san_pham'),
            ],
            'ten_san_pham' => ['required', 'string', 'max:255'],
            'thuong_hieu' => ['nullable', 'string', 'max:150'],
            'dung_tich' => ['nullable', 'string', 'max:50'],
            'don_vi_tinh' => ['required', 'string', 'max:50'],
            'so_luong_dong_goi' => ['required', 'integer', 'min:1'],
            'gia_ban' => ['required', 'numeric', 'min:0'],
            'mo_ta' => ['nullable', 'string'],
            'hinh_anh' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'co_vo_binh' => ['required', 'boolean'],
            'tien_coc_vo' => [
                'required_if:co_vo_binh,1',
                'nullable',
                'numeric',
                'min:0',
            ],
            'trang_thai' => ['required', 'boolean'],
        ]);

        // Xử lý tiền cọc vỏ bình
        if ((int) $data['co_vo_binh'] === 0) {
            $data['tien_coc_vo'] = 0;
        } else {
            $data['tien_coc_vo'] = $data['tien_coc_vo'] ?? 0;

            if ((float) $data['tien_coc_vo'] <= 0) {
                return back()
                    ->withErrors([
                        'tien_coc_vo' =>
                            'Sản phẩm có vỏ bình phải có tiền cọc lớn hơn 0.',
                    ])
                    ->withInput();
            }
        }

        // Xử lý ảnh sản phẩm
        unset($data['hinh_anh']);

        $duongDanAnh = null;

        try {
            if ($request->hasFile('hinh_anh')) {
                $duongDanAnh = $request->file('hinh_anh')
                    ->store('sanpham', 'public');

                if ($duongDanAnh === false) {
                    throw new \RuntimeException(
                        'Không thể lưu ảnh sản phẩm.'
                    );
                }
            }

            $data['hinh_anh'] = $duongDanAnh;

            DB::transaction(function () use ($data) {
                // Bước 1: Tạo sản phẩm
                $sanPham = SanPham::create($data);

                // Bước 2: Tạo tồn kho ban đầu
                DB::table('tonkho')->insert([
                    'san_pham_id' => $sanPham->id,
                    'so_luong_ton' => 0,
                    'so_luong_giu' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        } catch (\Throwable $e) {
            // Dọn ảnh mới nếu tạo sản phẩm thất bại
            if ($duongDanAnh !== null) {
                Storage::disk('public')->delete($duongDanAnh);
            }

            Log::error('Lỗi tạo sản phẩm và tồn kho', [
                'ma_san_pham' => $data['ma_san_pham'],
                'loi' => $e->getMessage(),
            ]);

            throw $e;
        }

        return redirect()
            ->route('quan-ly.san-pham.index')
            ->with(
                'success',
                'Thêm sản phẩm thành công. Tồn kho ban đầu là 0.'
            );
    }

    // =====================================================
    // 4. TRANG SỬA SẢN PHẨM
    // =====================================================
    public function edit(int $id): View
    {
        $sanPham = SanPham::findOrFail($id);

        $danhMucs = DB::table('danhmuc')
            ->orderBy('ten_danh_muc')
            ->get();

        return view('quanly.sanpham.edit', compact(
            'sanPham',
            'danhMucs'
        ));
    }

    // =====================================================
    // 5. CẬP NHẬT SẢN PHẨM
    // =====================================================
    public function update(Request $request, int $id)
    {
        $sanPham = SanPham::findOrFail($id);

        $data = $request->validate([
            'danh_muc_id' => [
                'required',
                'integer',
                Rule::exists('danhmuc', 'id'),
            ],
            'ma_san_pham' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sanpham', 'ma_san_pham')
                    ->ignore($sanPham->id),
            ],
            'ten_san_pham' => ['required', 'string', 'max:255'],
            'thuong_hieu' => ['nullable', 'string', 'max:150'],
            'dung_tich' => ['nullable', 'string', 'max:50'],
            'don_vi_tinh' => ['required', 'string', 'max:50'],
            'so_luong_dong_goi' => ['required', 'integer', 'min:1'],
            'gia_ban' => ['required', 'numeric', 'min:0'],
            'mo_ta' => ['nullable', 'string'],
            'hinh_anh' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'co_vo_binh' => ['required', 'boolean'],
            'tien_coc_vo' => [
                'required_if:co_vo_binh,1',
                'nullable',
                'numeric',
                'min:0',
            ],
            'trang_thai' => ['required', 'boolean'],
        ]);

        // Xử lý tiền cọc
        if ((int) $data['co_vo_binh'] === 0) {
            $data['tien_coc_vo'] = 0;
        } else {
            $data['tien_coc_vo'] = $data['tien_coc_vo'] ?? 0;

            if ((float) $data['tien_coc_vo'] <= 0) {
                return back()
                    ->withErrors([
                        'tien_coc_vo' => 'Sản phẩm có vỏ bình phải có tiền cọc lớn hơn 0.',
                    ])
                    ->withInput();
            }
        }

        // Xử lý hình ảnh
        unset($data['hinh_anh']);

        $anhCu = $sanPham->hinh_anh;
        $anhMoi = null;

        if ($request->hasFile('hinh_anh')) {
            $anhMoi = $request->file('hinh_anh')
                ->store('sanpham', 'public');

            $data['hinh_anh'] = $anhMoi;
        }

        try {
            $sanPham->update($data);
        } catch (\Throwable $e) {
            if ($anhMoi !== null) {
                Storage::disk('public')->delete($anhMoi);
            }

            throw $e;
        }

        // Xóa ảnh cũ sau khi cập nhật thành công
        if (
            $anhMoi !== null &&
            $anhCu &&
            $anhCu !== $anhMoi &&
            str_starts_with($anhCu, 'sanpham/')
        ) {
            Storage::disk('public')->delete($anhCu);
        }

        return redirect()
            ->route('quan-ly.san-pham.index')
            ->with('success', 'Cập nhật sản phẩm thành công.');
    }

    // =====================================================
    // 6. ẨN / HIỆN SẢN PHẨM
    // =====================================================
    public function toggle(int $id)
    {
        $sanPham = SanPham::findOrFail($id);

        $sanPham->trang_thai = !$sanPham->trang_thai;
        $sanPham->save();

        return back()->with(
            'success',
            $sanPham->trang_thai
            ? 'Đã mở bán sản phẩm.'
            : 'Đã ngừng bán sản phẩm.'
        );
    }

    // =====================================================
    // 7. XÓA SẢN PHẨM
    // =====================================================
    // =====================================================
// 7. XÓA SẢN PHẨM
// =====================================================
    public function destroy(int $id)
    {
        $anhCu = null;

        try {
            DB::transaction(function () use ($id, &$anhCu) {
                $sanPham = SanPham::query()
                    ->lockForUpdate()
                    ->findOrFail($id);

                // Các bảng nghiệp vụ có tham chiếu sản phẩm
                $bangLienQuan = [
                    'chitietdonhang',
                    'chitietphieunhap',
                    'lichsukho',
                    'soduvobinh',
                    'giaodichvobinh',
                    'chitietyeucautravo',
                ];

                foreach ($bangLienQuan as $tenBang) {
                    $daPhatSinh = DB::table($tenBang)
                        ->where('san_pham_id', $id)
                        ->exists();

                    if ($daPhatSinh) {
                        throw new \DomainException(
                            'Sản phẩm đã phát sinh dữ liệu nghiệp vụ. '
                            . 'Không thể xóa, hãy sử dụng chức năng Ngừng bán.'
                        );
                    }
                }

                // Khóa bản ghi tồn kho để kiểm tra
                $tonKho = DB::table('tonkho')
                    ->where('san_pham_id', $id)
                    ->lockForUpdate()
                    ->first();

                if ($tonKho) {
                    if (
                        (int) $tonKho->so_luong_ton !== 0 ||
                        (int) $tonKho->so_luong_giu !== 0
                    ) {
                        throw new \DomainException(
                            'Không thể xóa sản phẩm còn tồn kho '
                            . 'hoặc đang giữ hàng cho đơn.'
                        );
                    }

                    // Chỉ xóa tồn kho rỗng, chưa có lịch sử
                    DB::table('tonkho')
                        ->where('san_pham_id', $id)
                        ->delete();
                }

                $anhCu = $sanPham->hinh_anh;

                // Xóa sản phẩm sau khi kiểm tra
                $sanPham->delete();
            });

        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Lỗi xóa sản phẩm', [
                'san_pham_id' => $id,
                'loi' => $e->getMessage(),
            ]);

            throw $e;
        }
        // Chỉ xóa ảnh sau khi database đã xử lý thành công
        if (
            $anhCu &&
            str_starts_with($anhCu, 'sanpham/')
        ) {
            Storage::disk('public')->delete($anhCu);
        }
        return redirect()
            ->route('quan-ly.san-pham.index')
            ->with('success', 'Xóa sản phẩm thành công.');
    }
}
