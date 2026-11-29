<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\DanhMucTinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class DanhMucTinTucController extends Controller
{
    public function index()
    {
        return view('admin.tintuc.danhmuc', ['danhMuc' => DanhMucTinTuc::withCount('tinTuc')->orderBy('thu_tu')->get()]);
    }
    public function store(Request $request)
    {
        $d = $request->validate(['ten_danh_muc' => 'required|string|max:150', 'slug' => 'nullable|string|max:180|unique:danhmuctintuc,slug', 'mo_ta' => 'nullable|string', 'thu_tu' => 'nullable|integer|min:0']);
        $d['slug'] = Str::slug(($d['slug'] ?? null) ?: $d['ten_danh_muc']);
        if (!$d['slug'] || DanhMucTinTuc::where('slug', $d['slug'])->exists())
            return back()->withErrors(['slug' => 'Đường dẫn danh mục đã tồn tại hoặc không hợp lệ.'])->withInput();
        $d['trang_thai'] = $request->boolean('trang_thai');
        DanhMucTinTuc::create($d);
        return back()->with('success', 'Đã thêm danh mục.');
    }
    public function update(Request $request, DanhMucTinTuc $danhMuc)
    {
        $d = $request->validate(['ten_danh_muc' => 'required|string|max:150', 'slug' => ['nullable', 'string', 'max:180', Rule::unique('danhmuctintuc', 'slug')->ignore($danhMuc->id)], 'mo_ta' => 'nullable|string', 'thu_tu' => 'nullable|integer|min:0']);
        $d['slug'] = Str::slug(($d['slug'] ?? null) ?: $d['ten_danh_muc']);
        if (!$d['slug'] || DanhMucTinTuc::where('slug', $d['slug'])->where('id', '!=', $danhMuc->id)->exists())
            return back()->withErrors(['slug' => 'Đường dẫn không hợp lệ hoặc đã tồn tại.']);
        $d['trang_thai'] = $request->boolean('trang_thai');
        $danhMuc->update($d);
        return back()->with('success', 'Đã sửa danh mục.');
    }
    public function toggle(DanhMucTinTuc $danhMuc)
    {
        $danhMuc->update(['trang_thai' => !$danhMuc->trang_thai]);
        return back()->with('success', 'Đã đổi trạng thái danh mục.');
    }
    public function destroy(DanhMucTinTuc $danhMuc)
    {
        if ($danhMuc->tinTuc()->exists())
            return back()->withErrors(['danh_muc' => 'Danh mục đã có bài viết, không thể xóa.']);
        $danhMuc->delete();
        return back()->with('success', 'Đã xóa danh mục.');
    }
}
