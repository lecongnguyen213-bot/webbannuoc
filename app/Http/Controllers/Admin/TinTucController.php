<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\TinTuc;
use App\Models\DanhMucTinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $q = TinTuc::with('danhMuc');
        if ($request->filled('q'))
            $q->where('tieu_de', 'like', '%' . $request->q . '%');
        if ($request->has('trang_thai') && $request->trang_thai !== '')
            $q->where('trang_thai', $request->trang_thai);
        if ($request->filled('danh_muc'))
            $q->where('danh_muc_tin_tuc_id', $request->danh_muc);
        return view('admin.tintuc.index', ['baiViet' => $q->latest()->paginate(15)->withQueryString(), 'danhMuc' => DanhMucTinTuc::orderBy('thu_tu')->get(), 'tong' => TinTuc::count(), 'hien' => TinTuc::where('trang_thai', 1)->count()]);
    }
    public function create()
    {
        return view('admin.tintuc.form', ['tin' => new TinTuc(), 'danhMuc' => DanhMucTinTuc::orderBy('thu_tu')->get()]);
    }
    private function rules(Request $request, ?TinTuc $tin = null): array
    {
        return ['tieu_de' => ['required', 'string', 'max:255'], 'slug' => ['nullable', 'string', 'max:255', Rule::unique('tintuc', 'slug')->ignore($tin?->id)], 'danh_muc_tin_tuc_id' => ['required', 'exists:danhmuctintuc,id'], 'tom_tat' => ['nullable', 'string', 'max:5000'], 'noi_dung' => ['required', 'string'], 'anh_dai_dien' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'], 'anh_alt' => ['nullable', 'string', 'max:255'], 'ngay_dang' => ['nullable', 'date'], 'meta_title' => ['nullable', 'string', 'max:255'], 'meta_description' => ['nullable', 'string', 'max:320']];
    }
    private function luu(Request $request, TinTuc $tin): void
    {
        $data = $request->validate($this->rules($request, $tin->exists ? $tin : null));
        $slug = Str::slug(($data['slug'] ?? null) ?: $data['tieu_de']);
        if (!$slug)
            $slug = 'tin-tuc';
        if (TinTuc::where('slug', $slug)->when($tin->exists, fn($q) => $q->where('id', '!=', $tin->id))->exists())
            $slug .= '-' . Str::lower(Str::random(6));
        unset($data['anh_dai_dien']);
        $data['slug'] = $slug;
        $data['trang_thai'] = $request->boolean('trang_thai');
        $data['noi_bat'] = $request->boolean('noi_bat');
        $data['ngay_dang'] = $request->input('ngay_dang') ?: ($data['trang_thai'] ? now() : null);
        if (!$tin->exists)
            $data['tac_gia_id'] = auth()->id();
        if ($request->hasFile('anh_dai_dien')) {
            $moi = $request->file('anh_dai_dien')->store('tintuc', 'public');
            if ($tin->anh_dai_dien)
                Storage::disk('public')->delete($tin->anh_dai_dien);
            $data['anh_dai_dien'] = $moi;
        }
        $tin->fill($data)->save();
    }
    public function store(Request $request)
    {
        $this->luu($request, new TinTuc());
        return redirect()->route('quan-ly.tin-tuc.index')->with('success', 'Đã thêm bài viết.');
    }
    public function edit(TinTuc $tin)
    {
        return view('admin.tintuc.form', ['tin' => $tin, 'danhMuc' => DanhMucTinTuc::orderBy('thu_tu')->get()]);
    }
    public function update(Request $request, TinTuc $tin)
    {
        $this->luu($request, $tin);
        return redirect()->route('quan-ly.tin-tuc.index')->with('success', 'Đã cập nhật bài viết.');
    }
    public function toggle(TinTuc $tin)
    {
        $tin->trang_thai = !$tin->trang_thai;
        if ($tin->trang_thai && !$tin->ngay_dang)
            $tin->ngay_dang = now();
        $tin->save();
        return back()->with('success', 'Đã cập nhật trạng thái hiển thị.');
    }
    public function destroy(TinTuc $tin)
    {
        $anh = $tin->anh_dai_dien;
        $tin->delete();
        if ($anh)
            Storage::disk('public')->delete($anh);
        return back()->with('success', 'Đã xóa bài viết.');
    }
}
