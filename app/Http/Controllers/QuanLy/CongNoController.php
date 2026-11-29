<?php

namespace App\Http\Controllers\QuanLy;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\CongNo;
use App\Services\PosDonHangService;
use App\Services\QuanLyCongNoService;
use App\Services\VietQrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Services\ThongBaoCongNoService;
class CongNoController extends Controller
{
    public function create(
        Request $request,
        QuanLyCongNoService $service
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $khachHangId = $request->filled('khach_hang_id')
            ? (int) $request->query('khach_hang_id')
            : null;

        $khachHang = User::whereHas('vaiTro', function ($query) {
            $query->where('ten_vai_tro', 'khach_hang');
        })
            ->orderBy('name')
            ->get(['id', 'name', 'so_dien_thoai']);

        $donHang = $service->danhSachDonDuDieuKien($khachHangId);

        return view('quanly.congno.create', compact(
            'khachHang',
            'donHang',
            'khachHangId'
        ));
    }

    public function store(
        Request $request,
        QuanLyCongNoService $service
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $duLieu = $request->validate([
            'don_hang_id' => [
                'required',
                'integer',
                'exists:donhang,id',
            ],
            'han_thanh_toan' => [
                'required',
                'date',
                'after:now',
            ],
            'ghi_chu' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $id = $service->taoCongNo(
            (int) $duLieu['don_hang_id'],
            (int) Auth::id(),
            $duLieu['han_thanh_toan'],
            $duLieu['ghi_chu'] ?? null
        );
        // Chi thong bao sau khi cong no da duoc duyet.
        if (CongNo::findOrFail($id)->trang_thai === 'dang_no') {
            app(ThongBaoCongNoService::class)->guiKhiPhatSinh((int) $id);
        }
        return redirect()
            ->route('quan-ly.cong-no.show', $id)
            ->with('success', 'Đã tạo công nợ thành công.');
    }
    public function index(Request $request)
    {
        $trangThai = $request->query('trang_thai');
        $tuKhoa = trim((string) $request->query('q', ''));

        $hopLe = [
            'cho_duyet',
            'dang_no',
            'da_thanh_toan',
            'tu_choi',
            'qua_han',
        ];

        $dsCongNo = CongNo::with(['khachHang', 'donHang'])
            ->when(
                in_array($trangThai, $hopLe, true),
                function ($query) use ($trangThai) {
                    if ($trangThai === 'qua_han') {
                        $query->where('trang_thai', 'dang_no')
                            ->where('han_thanh_toan', '<', now());
                    } else {
                        $query->where('trang_thai', $trangThai);
                    }
                }
            )
            ->when($tuKhoa !== '', function ($query) use ($tuKhoa) {
                $query->where(function ($loc) use ($tuKhoa) {
                    $loc->whereHas(
                        'khachHang',
                        fn($q) => $q->where('name', 'like', "%{$tuKhoa}%")
                    )
                        ->orWhereHas(
                            'donHang',
                            fn($q) => $q->where(
                                'ma_don_hang',
                                'like',
                                "%{$tuKhoa}%"
                            )
                        );
                });
            })
            ->orderByRaw(
                "CASE WHEN trang_thai = 'cho_duyet' THEN 0
                 WHEN trang_thai = 'dang_no' THEN 1 ELSE 2 END"
            )
            ->orderBy('han_thanh_toan')
            ->paginate(20)
            ->withQueryString();

        return view(
            'quanly.congno.index',
            compact('dsCongNo', 'trangThai', 'tuKhoa')
        );
    }

    public function show(int $id)
    {
        $congNo = CongNo::with([
            'khachHang',
            'donHang',
            'nguoiDuyet',
        ])->findOrFail($id);

        $giaoDich = DB::table('thanhtoan as tt')
            ->leftJoin('users as u', 'u.id', '=', 'tt.nguoi_xac_nhan_id')
            ->where('tt.don_hang_id', $congNo->don_hang_id)
            ->where('tt.trang_thai', 'thanh_cong')
            ->select(
                'tt.*',
                'u.name as ten_nguoi_xac_nhan'
            )
            ->orderByDesc('tt.id')
            ->get();

        return view(
            'quanly.congno.show',
            compact('congNo', 'giaoDich')
        );
    }

    public function thu(
        Request $request,
        int $id,
        QuanLyCongNoService $service
    ) {
        $duLieu = $request->validate([
            'so_tien' => ['required', 'integer', 'min:1'],
            'ma_yeu_cau' => [
                'required',
                'string',
                'regex:/\A[a-f0-9]{32}\z/D',
            ],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
        ]);

        $service->thu(
            $id,
            (int) Auth::id(),
            (int) $duLieu['so_tien'],
            $duLieu['ma_yeu_cau'],
            $duLieu['ghi_chu'] ?? null
        );

        return back()->with(
            'success',
            'Đã ghi nhận khoản thu công nợ.'
        );
    }

    public function capNhatHan(
        Request $request,
        int $id,
        QuanLyCongNoService $service
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $duLieu = $request->validate([
            'han_thanh_toan' => ['required', 'date'],
        ]);

        $service->capNhatHan(
            $id,
            $duLieu['han_thanh_toan']
        );

        return back()->with(
            'success',
            'Đã cập nhật hạn thanh toán.'
        );
    }

    public function duyet(
        Request $request,
        int $id,
        PosDonHangService $service,
        QuanLyCongNoService $congNoService
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $duLieu = $request->validate([
            'han_thanh_toan' => [
                'required',
                'date',
                'after:now',
            ],
        ]);

        DB::transaction(function () use ($id, $service, $congNoService, $duLieu) {
            $congNo = CongNo::findOrFail($id);

            // 1. Duyet bang nghiep vu POS hien co.
            $service->duyetCongNo(
                (int) $congNo->don_hang_id,
                (int) Auth::id()
            );

            // 2. Cap nhat han sau khi duyet thanh cong.
            $congNoService->capNhatHan(
                $id,
                $duLieu['han_thanh_toan']
            );
        }, 3);

        return back()->with(
            'success',
            'Đã duyệt công nợ và xác định hạn thanh toán.'
        );
    }

    public function tuChoi(
        Request $request,
        int $id,
        PosDonHangService $service
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $duLieu = $request->validate([
            'ly_do' => ['required', 'string', 'max:1000'],
        ]);

        $congNo = CongNo::findOrFail($id);

        $service->tuChoiCongNo(
            (int) $congNo->don_hang_id,
            (int) Auth::id(),
            $duLieu['ly_do']
        );

        return back()->with(
            'success',
            'Đã từ chối yêu cầu công nợ.'
        );
    }

    public function nhacNo(
        Request $request,
        int $id,
        VietQrService $vietQr
    ) {
        abort_unless($request->user()->coVaiTro('admin'), 403);

        $congNo = CongNo::with([
            'khachHang',
            'donHang',
        ])->findOrFail($id);

        if (
            $congNo->trang_thai !== 'dang_no'
            || $congNo->so_tien_con_no <= 0
        ) {
            throw ValidationException::withMessages([
                'cong_no' =>
                    'Khoản nợ đã đóng hoặc chưa được duyệt.',
            ]);
        }

        if (
            !filter_var(
                $congNo->khachHang?->email,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            throw ValidationException::withMessages([
                'email' => 'Khách hàng chưa có email hợp lệ.',
            ]);
        }

        // Gui dung so du no va QR cua don hang.
        $soTien = (int) round($congNo->so_tien_con_no);
        $maDon = $congNo->donHang->ma_don_hang;
        $qr = $vietQr->taoUrl($maDon, $soTien);

        Mail::send(
            'emails.nhac-cong-no',
            compact('congNo', 'soTien', 'qr'),
            function ($mail) use ($congNo, $maDon) {
                $mail->to($congNo->khachHang->email)
                    ->subject(
                        'AquaStore - Nhắc thanh toán công nợ '
                        . $maDon
                    );
            }
        );

        return back()->with(
            'success',
            'Đã gửi email nhắc nợ kèm số tiền và QR thanh toán.'
        );
    }
}
