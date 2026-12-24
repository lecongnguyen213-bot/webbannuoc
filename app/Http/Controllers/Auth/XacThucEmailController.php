<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DieuHuongTaiKhoanService;
use Throwable;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class XacThucEmailController extends Controller
{
    public function __construct(
        private DieuHuongTaiKhoanService $dieuHuongTaiKhoan
    ) {
    }

    /**
     * Hien thi trang cho xac thuc email.
     */
    public function hienThi(
        Request $request
    ): View|RedirectResponse {
        $nguoiDung = $request->user();

        // Neu da xac thuc thi tiep tuc trang truoc do.
        if ($nguoiDung->hasVerifiedEmail()) {
            return $this->dieuHuongTaiKhoan
                ->sauDangNhap($nguoiDung);
        }

        return view('xac-thuc-email');
    }

    /**
     * Gui lai email xac thuc.
     */
    public function guiLai(
        Request $request
    ): RedirectResponse {
        $nguoiDung = $request->user();

        // Khong gui lai neu email da xac thuc.
        if ($nguoiDung->hasVerifiedEmail()) {
            return $this->dieuHuongTaiKhoan
                ->sauDangNhap($nguoiDung);
        }

        try {
            $nguoiDung->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('verification.notice')
                ->withErrors([
                    'email' => 'Chưa thể gửi email xác thực. Vui lòng thử lại sau.',
                ]);
        }

        return redirect()
            ->route('verification.notice')
            ->with(
                'thanh_cong',
                'Đã gửi lại liên kết xác thực. Vui lòng kiểm tra hộp thư của bạn.'
            );
    }

    /**
     * Xu ly lien ket xac thuc email.
     */
    public function xacThuc(
        Request $request,
        string $id,
        string $hash
    ): View|Response {
        // Kiem tra chu ky va thoi han lien ket.
        if (!$request->hasValidSignature()) {
            return $this->lienKetKhongHopLe();
        }

        $ketQua = DB::transaction(function () use (
            $id,
            $hash
        ) {
            $nguoiDung = User::query()
                ->lockForUpdate()
                ->find($id);

            if (!$nguoiDung) {
                return null;
            }

            // Kiem tra hash email hien tai.
            if (
                !hash_equals(
                    sha1($nguoiDung->getEmailForVerification()),
                    $hash
                )
            ) {
                return null;
            }

            // Kiem tra da xac thuc hay chua.
            $daXacThuc = $nguoiDung->hasVerifiedEmail();

            if (!$daXacThuc) {
                $nguoiDung->markEmailAsVerified();
            }

            return [
                'nguoi_dung' => $nguoiDung,
                'da_xac_thuc' => $daXacThuc,
            ];
        });

        if ($ketQua === null) {
            return $this->lienKetKhongHopLe();
        }

        $nguoiDung = $ketQua['nguoi_dung'];

        // Chi phat su kien khi xac thuc lan dau.
        if (!$ketQua['da_xac_thuc']) {
            event(new Verified($nguoiDung));
        }

        // Khong tu dong dang nhap tai khoan tu link email.
        $taiKhoanDangNhap = $request->user();

        $cungTaiKhoan = $taiKhoanDangNhap
            && (string) $taiKhoanDangNhap->id
                === (string) $nguoiDung->id;

        $thongBao = $ketQua['da_xac_thuc']
            ? 'Địa chỉ email này đã được xác thực trước đó.'
            : 'Xác thực email thành công! Tài khoản của bạn đã được kích hoạt.';

        return view('xac-thuc-email', [
            'ketQua' => 'thanh_cong',
            'thongBaoKetQua' => $thongBao,
            'cungTaiKhoan' => $cungTaiKhoan,
        ]);
    }

    /**
     * Xu ly link khong hop le hoac het han.
     */
    private function lienKetKhongHopLe(): Response
    {
        return response()->view('xac-thuc-email', [
            'ketQua' => 'loi',

            'thongBaoKetQua' =>
                'Liên kết xác thực không hợp lệ hoặc đã hết hạn. Vui lòng yêu cầu gửi lại email xác thực.',
        ], 403);
    }
}