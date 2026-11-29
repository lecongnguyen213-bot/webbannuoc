<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class QuanLyNguoiDungController extends Controller
{
    private function nhanVien(Request $request): bool
    {
        return $request->routeIs('quan-ly.nhan-vien.*');
    }

    private function maNhanSu(): array
    {
        return ['admin', 'nhan_vien', 'giao_hang'];
    }

    private function vaiTroChoPhep(bool $nhanVien)
    {
        $query = VaiTro::query();
        if ($nhanVien) {
            $query->whereIn('ma_vai_tro', $this->maNhanSu());
        }
        return $query->orderBy('ten_vai_tro')->get();
    }

    private function kiemTraNhanVien(User $user, bool $nhanVien): void
    {
        if ($nhanVien && !in_array($user->vaitro?->ma_vai_tro, $this->maNhanSu(), true)) {
            abort(404);
        }
    }

    public function index(Request $request)
    {
        $nhanVien = $this->nhanVien($request);
        $vaiTros = $this->vaiTroChoPhep($nhanVien);
        $query = User::query()->with('vaitro');
        if ($nhanVien) {
            $query->whereHas('vaitro', fn ($q) => $q->whereIn('ma_vai_tro', $this->maNhanSu()));
        }
        $tuKhoa = trim((string) $request->query('q', ''));
        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('name', 'like', '%'.$tuKhoa.'%')
                    ->orWhere('email', 'like', '%'.$tuKhoa.'%');
            });
        }
        $vaiTroId = $request->query('vai_tro_id');
        if ($vaiTroId !== null && $vaiTroId !== '') {
            $query->where('vai_tro_id', $vaiTroId);
        }
        $nguoiDungs = $query->orderByDesc('id')->paginate(15)->withQueryString();
        $tongSo = User::query();
        if ($nhanVien) {
            $tongSo->whereHas('vaitro', fn ($q) => $q->whereIn('ma_vai_tro', $this->maNhanSu()));
        }
        return view('admin.nguoidung.index', [
            'nguoiDungs' => $nguoiDungs,
            'vaiTros' => $vaiTros,
            'nhanVien' => $nhanVien,
            'tongSo' => $tongSo->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.nguoidung.form', [
            'nguoiDung' => null,
            'nhanVien' => $this->nhanVien($request),
            'vaiTros' => $this->vaiTroChoPhep($this->nhanVien($request)),
        ]);
    }

    public function store(Request $request)
    {
        $nhanVien = $this->nhanVien($request);
        $ids = $this->vaiTroChoPhep($nhanVien)->pluck('id')->all();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')],
            'vai_tro_id' => ['required', Rule::in($ids)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        User::create($data);
        return redirect()->route($nhanVien ? 'quan-ly.nhan-vien.index' : 'quan-ly.tai-khoan.index')
            ->with('thanh_cong', 'Đã tạo tài khoản thành công.');
    }

    public function show(Request $request, User $nguoiDung)
    {
        $nguoiDung->load('vaitro');
        $nhanVien = $this->nhanVien($request);
        $this->kiemTraNhanVien($nguoiDung, $nhanVien);
        return view('admin.nguoidung.show', compact('nguoiDung', 'nhanVien'));
    }

    public function edit(Request $request, User $nguoiDung)
    {
        $nguoiDung->load('vaitro');
        $nhanVien = $this->nhanVien($request);
        $this->kiemTraNhanVien($nguoiDung, $nhanVien);
        return view('admin.nguoidung.form', [
            'nguoiDung' => $nguoiDung,
            'nhanVien' => $nhanVien,
            'vaiTros' => $this->vaiTroChoPhep($nhanVien),
        ]);
    }

    public function update(Request $request, User $nguoiDung)
    {
        $nguoiDung->load('vaitro');
        $nhanVien = $this->nhanVien($request);
        $this->kiemTraNhanVien($nguoiDung, $nhanVien);
        $ids = $this->vaiTroChoPhep($nhanVien)->pluck('id')->all();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($nguoiDung->id)],
            'vai_tro_id' => ['required', Rule::in($ids)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($nguoiDung->id === auth()->id() && (int) $data['vai_tro_id'] !== (int) $nguoiDung->vai_tro_id) {
            return back()->withInput()->withErrors(['vai_tro_id' => 'Không thể tự thay đổi vai trò của chính mình.']);
        }
        $nguoiDung->update($data);
        return redirect()->route($nhanVien ? 'quan-ly.nhan-vien.index' : 'quan-ly.tai-khoan.index')
            ->with('thanh_cong', 'Đã cập nhật tài khoản thành công.');
    }

    public function destroy(Request $request, User $nguoiDung)
    {
        $nguoiDung->load('vaitro');
        $nhanVien = $this->nhanVien($request);
        $this->kiemTraNhanVien($nguoiDung, $nhanVien);
        if ($nguoiDung->id === auth()->id()) {
            return back()->with('loi', 'Không thể xóa tài khoản đang đăng nhập.');
        }
        // Chỉ xóa khi không có dữ liệu nghiệp vụ liên kết.
        try {
            DB::transaction(function () use ($nguoiDung) {
                $nguoiDung->delete();
            });
        } catch (QueryException $e) {
            return back()->with('loi', 'Tài khoản có dữ liệu liên quan nên không thể xóa. Hãy giữ lại để bảo toàn lịch sử nghiệp vụ.');
        }
        return redirect()->route($nhanVien ? 'quan-ly.nhan-vien.index' : 'quan-ly.tai-khoan.index')
            ->with('thanh_cong', 'Đã xóa tài khoản.');
    }
}
