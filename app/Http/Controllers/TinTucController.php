<?php
namespace App\Http\Controllers;
use App\Models\TinTuc;
use App\Models\DanhMucTinTuc;
use Illuminate\Http\Request;
class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $q = TinTuc::query()->congKhai()->with('danhMuc');
        if ($request->filled('q'))
            $q->where('tieu_de', 'like', '%' . $request->input('q') . '%');
        if ($request->filled('danh_muc'))
            $q->whereHas('danhMuc', fn($d) => $d->where('slug', $request->input('danh_muc')));
        return view('trangchu.tintuc.index', ['baiViet' => $q->orderByDesc('ngay_dang')->paginate(9)->withQueryString(), 'danhMuc' => DanhMucTinTuc::where('trang_thai', 1)->orderBy('thu_tu')->get()]);
    }
    public function show(string $slug)
    {
        $tin = TinTuc::congKhai()->with(['danhMuc', 'tacGia'])->where('slug', $slug)->firstOrFail();
        $tin->increment('luot_xem');
        $lienQuan = TinTuc::congKhai()->where('id', '!=', $tin->id)->where('danh_muc_tin_tuc_id', $tin->danh_muc_tin_tuc_id)->latest('ngay_dang')->limit(4)->get();
        return view('trangchu.tintuc.show', compact('tin', 'lienQuan'));
    }
}
