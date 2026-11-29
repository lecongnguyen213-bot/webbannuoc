<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\DanhMuc;
class DanhMucController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('q', ''));

        $danhMucs = DB::table('danhmuc as dm')
            ->leftJoin('sanpham as sp', 'sp.danh_muc_id', '=', 'dm.id')
            ->select(
                'dm.id',
                'dm.ten_danh_muc',
                'dm.mo_ta',
                'dm.trang_thai',
                'dm.created_at'
            )
            ->selectRaw('COUNT(sp.id) as so_san_pham')
            ->when($tuKhoa !== '', function ($query) use ($tuKhoa) {
                $query->where('dm.ten_danh_muc', 'like', '%' . $tuKhoa . '%');
            })
            ->groupBy(
                'dm.id',
                'dm.ten_danh_muc',
                'dm.mo_ta',
                'dm.trang_thai',
                'dm.created_at'
            )
            ->orderByDesc('dm.id')
            ->paginate(10)
            ->withQueryString();

        return view('quanly.danhmuc.index', compact('danhMucs', 'tuKhoa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ten_danh_muc' => [
                'required',
                'string',
                'max:150',
                Rule::unique('danhmuc', 'ten_danh_muc'),
            ],
            'mo_ta' => ['nullable', 'string', 'max:500'],
            'trang_thai' => ['required', 'boolean'],
        ]);

        DB::table('danhmuc')->insert([
            'ten_danh_muc' => $data['ten_danh_muc'],
            'mo_ta' => $data['mo_ta'] ?? null,
            'trang_thai' => $data['trang_thai'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('quan-ly.danh-muc.index')
            ->with('success', 'Thêm danh mục thành công.');
    }

    public function update(Request $request, int $id)
    {
        abort_unless(
            DB::table('danhmuc')->where('id', $id)->exists(),
            404
        );

        $data = $request->validate([
            'ten_danh_muc' => [
                'required',
                'string',
                'max:150',
                Rule::unique('danhmuc', 'ten_danh_muc')->ignore($id),
            ],
            'mo_ta' => ['nullable', 'string', 'max:500'],
            'trang_thai' => ['required', 'boolean'],
        ]);

        DB::table('danhmuc')
            ->where('id', $id)
            ->update([
                'ten_danh_muc' => $data['ten_danh_muc'],
                'mo_ta' => $data['mo_ta'] ?? null,
                'trang_thai' => $data['trang_thai'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('quan-ly.danh-muc.index')
            ->with('success', 'Cập nhật danh mục thành công.');
    }

    public function toggle(int $id)
    {
        DB::transaction(function () use ($id) {
            $danhMuc = DB::table('danhmuc')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($danhMuc, 404);

            DB::table('danhmuc')
                ->where('id', $id)
                ->update([
                    'trang_thai' => $danhMuc->trang_thai ? 0 : 1,
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Đã cập nhật trạng thái danh mục.');
    }

    public function destroy(int $id)
    {
        return DB::transaction(function () use ($id) {
            $danhMuc = DB::table('danhmuc')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($danhMuc, 404);

            $coSanPham = DB::table('sanpham')
                ->where('danh_muc_id', $id)
                ->exists();

            if ($coSanPham) {
                return back()->with(
                    'error',
                    'Danh mục đang có sản phẩm. '
                    . 'Vui lòng chuyển sản phẩm sang danh mục khác trước khi xóa.'
                );
            }

            DB::table('danhmuc')->where('id', $id)->delete();

            return redirect()
                ->route('quan-ly.danh-muc.index')
                ->with('success', 'Đã xóa danh mục.');
        });
    }
}
