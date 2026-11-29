<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KhuVucGiaoHang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PhiGiaoHangController extends Controller
{
    public function index(Request $request): View
    {
        $trangThai = (string) $request->query('trangthai', '');
        $tuKhoa = trim((string) $request->query('q', ''));
        $hopLe = ['chuaphancong', 'cho_giao', 'dang_giao', 'giao_thanh_cong', 'giao_that_bai'];

        $truyVan = DB::table('donhang as dh')
            ->leftJoin('giaohang as gh', 'gh.don_hang_id', '=', 'dh.id')
            ->leftJoin('users as nv', 'nv.id', '=', 'gh.nhan_vien_giao_id')
            ->where(function ($q) {
                $q->whereIn('dh.trang_thai', ['dang_chuan_bi', 'dang_giao', 'da_giao'])
                    ->orWhereNotNull('gh.id');
            })
            ->select(
                'dh.id',
                'dh.ma_don_hang',
                'dh.ten_nguoi_nhan',
                'dh.so_dien_thoai_nhan',
                'dh.trang_thai as trangthaidon',
                'gh.trang_thai as trangthaigiao',
                'gh.ngay_phan_cong',
                'nv.name as nhanviengiao'
            );

        if ($tuKhoa !== '') {
            $truyVan->where(function ($q) use ($tuKhoa) {
                $q->where('dh.ma_don_hang', 'like', "%{$tuKhoa}%")
                    ->orWhere('dh.ten_nguoi_nhan', 'like', "%{$tuKhoa}%")
                    ->orWhere('nv.name', 'like', "%{$tuKhoa}%");
            });
        }

        if (in_array($trangThai, $hopLe, true)) {
            $trangThai === 'chuaphancong'
                ? $truyVan->whereNull('gh.id')->where('dh.trang_thai', 'dang_chuan_bi')
                : $truyVan->where('gh.trang_thai', $trangThai);
        }

        $donGiao = $truyVan->orderByDesc('dh.id')->paginate(20, ['*'], 'trangdon')->withQueryString();

        return view('admin.phi-giao-hang.index', [
            'donGiao' => $donGiao,
            'trangThai' => $trangThai,
            'tuKhoa' => $tuKhoa,
            'khuVuc' => KhuVucGiaoHang::with('nhanVienGiaoMacDinh')
                ->orderBy('ten_tinh_thanh')
                ->orderBy('ten_phuong_xa')
                ->paginate(20),

            'nhanVienGiao' => User::query()
                ->whereHas(
                    'vaitro',
                    fn($truyVan) =>
                        $truyVan->where('ma_vai_tro', 'giao_hang')
                )
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        KhuVucGiaoHang::create($data);

        return back()->with(
            'thanh_cong',
            'Đã thêm khu vực giao hàng.'
        );
    }

    public function update(
        Request $request,
        KhuVucGiaoHang $khuVuc
    ): RedirectResponse {
        $data = $request->validate(
            $this->rules($khuVuc->id)
        );

        $khuVuc->update($data);

        return back()->with(
            'thanh_cong',
            'Đã cập nhật khu vực giao hàng.'
        );
    }

    public function toggle(
        KhuVucGiaoHang $khuVuc
    ): RedirectResponse {
        $khuVuc->update([
            'trang_thai' => !$khuVuc->trang_thai,
        ]);

        return back()->with(
            'thanh_cong',
            'Đã thay đổi trạng thái hỗ trợ giao hàng.'
        );
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'ma_khu_vuc' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique(
                    'khu_vuc_giao_hang',
                    'ma_khu_vuc'
                )->ignore($ignoreId),
            ],

            'ten_phuong_xa' => [
                'required',
                'string',
                'max:150',
            ],

            'ten_tinh_thanh' => [
                'required',
                'string',
                'max:150',
            ],

            'phi_giao_hang' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'nhanviengiaomacdinhid' => [
                'nullable',
                'integer',

                Rule::exists('users', 'id')
                    ->where(function ($truyVan) {
                        $truyVan->whereIn(
                            'vai_tro_id',
                            function ($vaiTro) {
                                $vaiTro->select('id')
                                    ->from('vaitro')
                                    ->where(
                                        'ma_vai_tro',
                                        'giao_hang'
                                    );
                            }
                        );
                    }),
            ],
        ];
    }
}
