<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;

use App\Models\User;

use App\Http\Controllers\Auth\DangNhapController;
use App\Http\Controllers\DangKyController;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\ThanhToanController;
use App\Http\Controllers\DatHangController;
use App\Http\Controllers\ChatTuVanController;
use App\Http\Controllers\TinTucController as CongKhaiTinTucController;

use App\Http\Controllers\Admin\TinTucController as AdminTinTucController;
use App\Http\Controllers\Admin\DanhMucTinTucController;
use App\Http\Controllers\Admin\KhuyenMaiController;
use App\Http\Controllers\Admin\QuanLyTrangChuController;
use App\Http\Controllers\Admin\PhiGiaoHangController;
use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\SanPhamController as AdminSanPhamController;
use App\Http\Controllers\Admin\TonKhoController;
use App\Http\Controllers\Admin\QuanLyNguoiDungController;
use App\Http\Controllers\Admin\DoiSoatSePayController;

use App\Http\Controllers\QuanLy\DonHangController;
use App\Http\Controllers\QuanLy\TraHangController;
use App\Http\Controllers\QuanLy\PosController;
use App\Http\Controllers\QuanLy\PosKhachHangController;
use App\Http\Controllers\QuanLy\PosDonHangController;
use App\Http\Controllers\QuanLy\TonKhoVoBinhController;
use App\Http\Controllers\QuanLy\CongNoController;
use App\Http\Controllers\QuanLy\BaoCaoController;
use App\Http\Controllers\QuanLy\ThongKeTruyCapController;
use App\Http\Controllers\QuanLy\DoiSoatGiaoHangController;
use App\Http\Controllers\QuanLy\PhieuNhapController;

use App\Http\Controllers\GiaoHang\DonHangController as GiaoHangDonHangController;
use App\Http\Controllers\KhachHang\DonHangController as KhachHangDonHangController;

/*
|--------------------------------------------------------------------------
| 1. DANG KY VA DANG NHAP
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/dang-ky', [DangKyController::class, 'hienThiForm'])
        ->name('dang-ky');

    Route::post('/dang-ky', [DangKyController::class, 'xuLyDangKy'])
        ->name('xu-ly-dang-ky');

    Route::get('/dang-nhap', [DangNhapController::class, 'hienThiDangNhap'])
        ->name('dang-nhap');

    Route::post('/dang-nhap', [DangNhapController::class, 'xuLyDangNhap'])
        ->name('xu-ly-dang-nhap');
});

Route::post('/dang-xuat', [DangNhapController::class, 'dangXuat'])
    ->middleware('auth')
    ->name('dang-xuat');

/*
|--------------------------------------------------------------------------
| 2. XAC THUC EMAIL
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/email/xac-thuc', function () {

        if (Auth::user()?->hasVerifiedEmail()) {
            return redirect()->route('trang-chu');
        }

        return view('xac-thuc-email');

    })->name('verification.notice');

    Route::post('/email/gui-lai-xac-thuc', function (Request $request) {

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('trang-chu');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with(
            'thanh_cong',
            'Đã gửi lại liên kết xác thực vào email của bạn.'
        );

    })->middleware('throttle:6,1')->name('verification.send');
});

Route::get('/email/xac-thuc/{id}/{hash}', function (Request $request, int $id, string $hash) {

    $user = User::findOrFail($id);

    if (
        !hash_equals(
            (string) $hash,
            sha1($user->getEmailForVerification())
        )
    ) {
        abort(403, 'Liên kết xác thực không hợp lệ.');
    }

    if (!Auth::check() || (int) Auth::id() !== (int) $user->id) {

        Auth::login($user);
        $request->session()->regenerate();
    }

    if (!$user->hasVerifiedEmail()) {

        $user->markEmailAsVerified();
        event(new Verified($user));
    }

    return redirect()
        ->route('trang-chu')
        ->with(
            'thanh_cong',
            'Xác thực email thành công! Tài khoản của bạn đã được kích hoạt.'
        );

})->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

/*
|--------------------------------------------------------------------------
| 3. TRANG CONG KHAI
|--------------------------------------------------------------------------
*/

Route::get('/', [TrangChuController::class, 'index'])
    ->middleware('throttle:session-daily')
    ->name('trang-chu');

Route::view('/gioi-thieu', 'trangchu.gioithieu')
    ->name('gioi-thieu');

Route::get('/tin-tuc', [CongKhaiTinTucController::class, 'index'])
    ->name('tin-tuc.index');

Route::get('/tin-tuc/{slug}', [CongKhaiTinTucController::class, 'show'])
    ->name('tin-tuc.show');

Route::get('/san-pham', [SanPhamController::class, 'index'])
    ->name('san-pham.index');

Route::get('/san-pham/{id}', [SanPhamController::class, 'show'])
    ->whereNumber('id')
    ->name('san-pham.show');

Route::post('/chat-tu-van-san-pham', [ChatTuVanController::class, 'hoi'])
    ->name('chat-tu-van.hoi');

/*
|--------------------------------------------------------------------------
| 4. GIO HANG
|--------------------------------------------------------------------------
*/

Route::get('/gio-hang', [GioHangController::class, 'index'])
    ->name('gio-hang.index');

Route::post('/gio-hang/them', [GioHangController::class, 'them'])
    ->name('gio-hang.them');

Route::post('/gio-hang/cap-nhat-vo', [GioHangController::class, 'capNhatVoBinh'])
    ->name('gio-hang.cap-nhat-vo');

Route::patch('/gio-hang/{sanPhamId}', [GioHangController::class, 'capNhat'])
    ->name('gio-hang.cap-nhat');

Route::delete('/gio-hang/{sanPhamId}', [GioHangController::class, 'xoa'])
    ->name('gio-hang.xoa');

/*
|--------------------------------------------------------------------------
| 5. THANH TOAN VA DAT HANG
|--------------------------------------------------------------------------
*/

Route::get('/thanh-toan', [ThanhToanController::class, 'index'])
    ->name('thanh-toan.index');

Route::middleware('auth')->group(function () {

    Route::post('/thanh-toan/dat-hang', [DatHangController::class, 'store'])
        ->name('thanh-toan.dat-hang');

    Route::get(
        '/thanh-toan/thanh-cong/{donHangId}',
        [DatHangController::class, 'thanhCong']
    )
        ->whereNumber('donHangId')
        ->name('thanh-toan.thanh-cong');
});

/*
|--------------------------------------------------------------------------
| 6. DON HANG CUA TOI
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:khach_hang,admin,nhan_vien,giao_hang',
])
    ->prefix('don-hang-cua-toi')
    ->name('khach-hang.don-hang.')
    ->group(function () {

        Route::get('/', [KhachHangDonHangController::class, 'index'])
            ->name('index');

        Route::get('/{id}', [KhachHangDonHangController::class, 'show'])
            ->whereNumber('id')
            ->name('show');

        Route::post('/{id}/huy', [KhachHangDonHangController::class, 'huy'])
            ->whereNumber('id')
            ->name('huy');

        Route::get(
            '/{id}/tra-hang',
            [KhachHangDonHangController::class, 'taoYeuCauTraHang']
        )
            ->whereNumber('id')
            ->name('tra-hang.create');

        Route::post(
            '/{id}/tra-hang',
            [KhachHangDonHangController::class, 'luuYeuCauTraHang']
        )
            ->whereNumber('id')
            ->name('tra-hang.store');
    });

/*
|--------------------------------------------------------------------------
| 7. DIEU HUONG KHU VUC QUAN LY
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:admin,nhan_vien,giao_hang',
])
    ->prefix('quan-ly')
    ->name('quan-ly.')
    ->group(function () {

        Route::get('/', function () {

            $nguoiDung = auth()->user();

            if ($nguoiDung?->coVaiTro('admin')) {

                return redirect()->route('quan-ly.bao-cao.index');
            }

            if ($nguoiDung?->coVaiTro('nhan_vien')) {

                return redirect()->route('quan-ly.don-hang.index');
            }

            if ($nguoiDung?->coVaiTro('giao_hang')) {

                return redirect()->route('giao-hang.don-hang.index');
            }

            abort(403, 'Bạn không có quyền truy cập khu vực quản lý.');

        })->name('trang-chu');
    });

/*
|--------------------------------------------------------------------------
| 8. CHUC NANG ADMIN VA NHAN VIEN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:admin,nhan_vien',
])
    ->prefix('quan-ly')
    ->name('quan-ly.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | QUAN LY DON HANG
        |--------------------------------------------------------------------------
        */

        Route::get('/don-hang', [DonHangController::class, 'index'])
            ->name('don-hang.index');

        Route::get('/don-hang/{id}', [DonHangController::class, 'show'])
            ->whereNumber('id')
            ->name('don-hang.show');

        Route::post('/don-hang/{id}/xac-nhan', [DonHangController::class, 'xacNhan'])
            ->whereNumber('id')
            ->name('don-hang.xac-nhan');

        Route::post('/don-hang/{id}/chuan-bi', [DonHangController::class, 'chuanBi'])
            ->whereNumber('id')
            ->name('don-hang.chuan-bi');

        Route::post(
            '/don-hang/{id}/phan-cong-giao',
            [DonHangController::class, 'phanCongGiao']
        )
            ->whereNumber('id')
            ->name('don-hang.phan-cong-giao');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY TRA HANG
        |--------------------------------------------------------------------------
        */

        Route::prefix('tra-hang')
            ->name('tra-hang.')
            ->group(function () {

                Route::get('/', [TraHangController::class, 'index'])
                    ->name('index');

                Route::get('/{id}', [TraHangController::class, 'show'])
                    ->whereNumber('id')
                    ->name('show');

                Route::post('/{id}/duyet', [TraHangController::class, 'duyet'])
                    ->whereNumber('id')
                    ->name('duyet');

                Route::post('/{id}/tu-choi', [TraHangController::class, 'tuChoi'])
                    ->whereNumber('id')
                    ->name('tu-choi');

                Route::post(
                    '/{id}/nhan-hang',
                    [TraHangController::class, 'xacNhanNhanHang']
                )
                    ->whereNumber('id')
                    ->name('nhan-hang');

                Route::post(
                    '/{id}/hoan-tien',
                    [TraHangController::class, 'xacNhanHoanTien']
                )
                    ->whereNumber('id')
                    ->name('hoan-tien');
            });

        /*
        |--------------------------------------------------------------------------
        | QUAN LY NHAP KHO
        |--------------------------------------------------------------------------
        */

        Route::prefix('phieu-nhap')
            ->name('phieu-nhap.')
            ->group(function () {

                Route::get('/', [PhieuNhapController::class, 'index'])
                    ->name('index');

                Route::get('/them', [PhieuNhapController::class, 'create'])
                    ->name('create');

                Route::post('/', [PhieuNhapController::class, 'store'])
                    ->name('store');

                Route::get('/cong-no-vo', [PhieuNhapController::class, 'congNoVo'])
                    ->name('cong-no-vo');

                Route::get('/{id}', [PhieuNhapController::class, 'show'])
                    ->whereNumber('id')
                    ->name('show');

                Route::get('/{id}/sua', [PhieuNhapController::class, 'edit'])
                    ->whereNumber('id')
                    ->name('edit');

                Route::put('/{id}', [PhieuNhapController::class, 'update'])
                    ->whereNumber('id')
                    ->name('update');

                Route::post('/{id}/xac-nhan', [PhieuNhapController::class, 'xacNhan'])
                    ->whereNumber('id')
                    ->name('xac-nhan');

                Route::post('/{id}/huy', [PhieuNhapController::class, 'huy'])
                    ->whereNumber('id')
                    ->name('huy');

                Route::post(
                    '/nha-phan-phoi',
                    [PhieuNhapController::class, 'storeNhaPhanPhoi']
                )
                    ->name('nha-phan-phoi.store');
            });

        /*
        |--------------------------------------------------------------------------
        | QUAN LY TON KHO
        |--------------------------------------------------------------------------
        */

        Route::get('/ton-kho', [TonKhoController::class, 'index'])
            ->name('ton-kho.index');

        Route::get('/ton-kho-vo-binh', [TonKhoVoBinhController::class, 'index'])
            ->name('ton-kho-vo-binh.index');

        Route::post(
            '/ton-kho-vo-binh/kiem-ke',
            [TonKhoVoBinhController::class, 'kiemKe']
        )
            ->middleware('vai_tro:admin')
            ->name('ton-kho-vo-binh.kiem-ke');

        /*
        |--------------------------------------------------------------------------
        | POS BAN HANG
        |--------------------------------------------------------------------------
        */

        Route::get('/pos', [PosController::class, 'index'])
            ->name('pos.index');

        Route::post('/pos/khach-hang', [PosKhachHangController::class, 'luu'])
            ->name('pos.khach-hang.luu');

        Route::post('/pos/don-hang', [PosDonHangController::class, 'luuDon'])
            ->name('pos.don-hang.luu');

        Route::post(
            '/pos/don-hang/{donHangId}/ban-giao',
            [PosDonHangController::class, 'banGiaoHang']
        )
            ->name('pos.don-hang.ban-giao');

        // Chi Admin duoc duyet va tu choi cong no.
    
        Route::middleware('vai_tro:admin')->group(function () {

            Route::post(
                '/pos/don-hang/{donHangId}/duyet-cong-no',
                [PosDonHangController::class, 'duyetCongNo']
            )
                ->name('pos.cong-no.duyet');

            Route::post(
                '/pos/don-hang/{donHangId}/tu-choi-cong-no',
                [PosDonHangController::class, 'tuChoiCongNo']
            )
                ->name('pos.cong-no.tu-choi');
        });
    });

/*
|--------------------------------------------------------------------------
| 9. CHUC NANG NHAN VIEN GIAO HANG
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:giao_hang',
])
    ->prefix('giao-hang')
    ->name('giao-hang.')
    ->group(function () {

        Route::get('/don-hang', [GiaoHangDonHangController::class, 'index'])
            ->name('don-hang.index');

        Route::get('/don-hang/{id}', [GiaoHangDonHangController::class, 'show'])
            ->whereNumber('id')
            ->name('don-hang.show');

        Route::post(
            '/don-hang/{id}/bat-dau',
            [GiaoHangDonHangController::class, 'batDau']
        )
            ->whereNumber('id')
            ->name('don-hang.bat-dau');

        Route::post(
            '/don-hang/{id}/hoan-thanh',
            [GiaoHangDonHangController::class, 'hoanThanh']
        )
            ->whereNumber('id')
            ->name('don-hang.hoan-thanh');
    });

/*
|--------------------------------------------------------------------------
| 10. CHUC NANG CHI DANH CHO ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:admin',
])
    ->prefix('quan-ly')
    ->name('quan-ly.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | BAO CAO VA THONG KE
        |--------------------------------------------------------------------------
        */

        Route::get('/bao-cao', [BaoCaoController::class, 'index'])
            ->name('bao-cao.index');

        Route::get('/truy-cap', [ThongKeTruyCapController::class, 'index'])
            ->name('truy-cap.index');

        /*
        |--------------------------------------------------------------------------
        | DOI SOAT SEPAY
        |--------------------------------------------------------------------------
        */

        Route::get('/sepay', [DoiSoatSePayController::class, 'index'])
            ->name('sepay.index');

        Route::get('/sepay/{id}', [DoiSoatSePayController::class, 'show'])
            ->whereNumber('id')
            ->name('sepay.show');

        Route::post(
            '/sepay/{id}/ghi-nhan-cong-no',
            [DoiSoatSePayController::class, 'ghiNhanCongNo']
        )
            ->whereNumber('id')
            ->name('sepay.ghi-nhan-cong-no');

        /*
        |--------------------------------------------------------------------------
        | DOI SOAT GIAO HANG
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doi_soat_giao_hang',
            [DoiSoatGiaoHangController::class, 'index']
        )
            ->name('doi_soat_giao_hang.index');

        Route::get(
            '/doi_soat_giao_hang/{nhan_vien_id}',
            [DoiSoatGiaoHangController::class, 'show']
        )
            ->whereNumber('nhan_vien_id')
            ->name('doi_soat_giao_hang.show');

        Route::post(
            '/doi_soat_giao_hang/{nhan_vien_id}/xac_nhan',
            [DoiSoatGiaoHangController::class, 'xac_nhan']
        )
            ->whereNumber('nhan_vien_id')
            ->name('doi_soat_giao_hang.xac_nhan');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY TAI KHOAN VA NHAN VIEN
        |--------------------------------------------------------------------------
        */

        foreach (['tai-khoan', 'nhan-vien'] as $phanHe) {

            Route::prefix($phanHe)
                ->name($phanHe . '.')
                ->group(function () {

                    Route::get('/', [QuanLyNguoiDungController::class, 'index'])
                        ->name('index');

                    Route::get('/them', [QuanLyNguoiDungController::class, 'create'])
                        ->name('create');

                    Route::post('/', [QuanLyNguoiDungController::class, 'store'])
                        ->name('store');

                    Route::get(
                        '/{nguoiDung}',
                        [QuanLyNguoiDungController::class, 'show']
                    )
                        ->whereNumber('nguoiDung')
                        ->name('show');

                    Route::get(
                        '/{nguoiDung}/sua',
                        [QuanLyNguoiDungController::class, 'edit']
                    )
                        ->whereNumber('nguoiDung')
                        ->name('edit');

                    Route::put(
                        '/{nguoiDung}',
                        [QuanLyNguoiDungController::class, 'update']
                    )
                        ->whereNumber('nguoiDung')
                        ->name('update');

                    Route::delete(
                        '/{nguoiDung}',
                        [QuanLyNguoiDungController::class, 'destroy']
                    )
                        ->whereNumber('nguoiDung')
                        ->name('destroy');
                });
        }

        /*
        |--------------------------------------------------------------------------
        | QUAN LY TIN TUC
        |--------------------------------------------------------------------------
        */

        Route::get('/tin-tuc', [AdminTinTucController::class, 'index'])
            ->name('tin-tuc.index');

        Route::get('/tin-tuc/them', [AdminTinTucController::class, 'create'])
            ->name('tin-tuc.create');

        Route::post('/tin-tuc', [AdminTinTucController::class, 'store'])
            ->name('tin-tuc.store');

        Route::get('/tin-tuc/{tin}/sua', [AdminTinTucController::class, 'edit'])
            ->name('tin-tuc.edit');

        Route::put('/tin-tuc/{tin}', [AdminTinTucController::class, 'update'])
            ->name('tin-tuc.update');

        Route::patch(
            '/tin-tuc/{tin}/trang-thai',
            [AdminTinTucController::class, 'toggle']
        )
            ->name('tin-tuc.toggle');

        Route::delete('/tin-tuc/{tin}', [AdminTinTucController::class, 'destroy'])
            ->name('tin-tuc.destroy');

        /*
        |--------------------------------------------------------------------------
        | DANH MUC TIN TUC
        |--------------------------------------------------------------------------
        */

        Route::get('/danh-muc-tin-tuc', [DanhMucTinTucController::class, 'index'])
            ->name('danh-muc-tin-tuc.index');

        Route::post('/danh-muc-tin-tuc', [DanhMucTinTucController::class, 'store'])
            ->name('danh-muc-tin-tuc.store');

        Route::put(
            '/danh-muc-tin-tuc/{danhMuc}',
            [DanhMucTinTucController::class, 'update']
        )
            ->name('danh-muc-tin-tuc.update');

        Route::patch(
            '/danh-muc-tin-tuc/{danhMuc}/trang-thai',
            [DanhMucTinTucController::class, 'toggle']
        )
            ->name('danh-muc-tin-tuc.toggle');

        Route::delete(
            '/danh-muc-tin-tuc/{danhMuc}',
            [DanhMucTinTucController::class, 'destroy']
        )
            ->name('danh-muc-tin-tuc.destroy');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY DANH MUC SAN PHAM
        |--------------------------------------------------------------------------
        */

        Route::get('/danh-muc', [DanhMucController::class, 'index'])
            ->name('danh-muc.index');

        Route::post('/danh-muc', [DanhMucController::class, 'store'])
            ->name('danh-muc.store');

        Route::put('/danh-muc/{id}', [DanhMucController::class, 'update'])
            ->whereNumber('id')
            ->name('danh-muc.update');

        Route::patch(
            '/danh-muc/{id}/trang-thai',
            [DanhMucController::class, 'toggle']
        )
            ->whereNumber('id')
            ->name('danh-muc.toggle');

        Route::delete('/danh-muc/{id}', [DanhMucController::class, 'destroy'])
            ->whereNumber('id')
            ->name('danh-muc.destroy');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY SAN PHAM
        |--------------------------------------------------------------------------
        */

        Route::get('/san-pham', [AdminSanPhamController::class, 'index'])
            ->name('san-pham.index');

        Route::get('/san-pham/them', [AdminSanPhamController::class, 'create'])
            ->name('san-pham.create');

        Route::post('/san-pham', [AdminSanPhamController::class, 'store'])
            ->name('san-pham.store');

        Route::get('/san-pham/{id}/sua', [AdminSanPhamController::class, 'edit'])
            ->name('san-pham.edit');

        Route::put('/san-pham/{id}', [AdminSanPhamController::class, 'update'])
            ->name('san-pham.update');

        Route::patch(
            '/san-pham/{id}/trang-thai',
            [AdminSanPhamController::class, 'toggle']
        )
            ->name('san-pham.toggle');

        Route::delete('/san-pham/{id}', [AdminSanPhamController::class, 'destroy'])
            ->name('san-pham.destroy');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY TRANG CHU
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/trang-chu/cau-hinh',
            [QuanLyTrangChuController::class, 'index']
        )
            ->name('trang-chu-cau-hinh.index');

        Route::put(
            '/trang-chu/cau-hinh',
            [QuanLyTrangChuController::class, 'update']
        )
            ->name('trang-chu-cau-hinh.update');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY KHUYEN MAI
        |--------------------------------------------------------------------------
        */

        Route::get('/khuyen-mai', [KhuyenMaiController::class, 'index'])
            ->name('khuyen-mai.index');

        Route::get('/khuyen-mai/them', [KhuyenMaiController::class, 'create'])
            ->name('khuyen-mai.create');

        Route::post('/khuyen-mai', [KhuyenMaiController::class, 'store'])
            ->name('khuyen-mai.store');

        Route::get(
            '/khuyen-mai/{khuyenMai}/sua',
            [KhuyenMaiController::class, 'edit']
        )
            ->name('khuyen-mai.edit');

        Route::put(
            '/khuyen-mai/{khuyenMai}',
            [KhuyenMaiController::class, 'update']
        )
            ->name('khuyen-mai.update');

        Route::patch(
            '/khuyen-mai/{khuyenMai}/trang-thai',
            [KhuyenMaiController::class, 'toggle']
        )
            ->name('khuyen-mai.toggle');

        Route::delete(
            '/khuyen-mai/{khuyenMai}',
            [KhuyenMaiController::class, 'destroy']
        )
            ->name('khuyen-mai.destroy');

        /*
        |--------------------------------------------------------------------------
        | QUAN LY PHI GIAO HANG
        |--------------------------------------------------------------------------
        */

        Route::get('/phi-giao-hang', [PhiGiaoHangController::class, 'index'])
            ->name('phi-giao-hang.index');

        Route::post('/phi-giao-hang', [PhiGiaoHangController::class, 'store'])
            ->name('phi-giao-hang.store');

        Route::put(
            '/phi-giao-hang/{khuVuc}',
            [PhiGiaoHangController::class, 'update']
        )
            ->name('phi-giao-hang.update');

        Route::patch(
            '/phi-giao-hang/{khuVuc}/trang-thai',
            [PhiGiaoHangController::class, 'toggle']
        )
            ->name('phi-giao-hang.toggle');
    });

/*
|--------------------------------------------------------------------------
| 11. QUAN LY CONG NO
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'vai_tro:admin,nhan_vien',
])
    ->prefix('quan-ly/cong-no')
    ->name('quan-ly.cong-no.')
    ->group(function () {

        // Admin va nhan vien duoc xem va thu cong no.
    
        Route::get('/', [CongNoController::class, 'index'])
            ->name('index');

        Route::get('/{id}', [CongNoController::class, 'show'])
            ->whereNumber('id')
            ->name('show');

        Route::post('/{id}/thu', [CongNoController::class, 'thu'])
            ->whereNumber('id')
            ->name('thu');

        // Cac thao tac quan tri chi Admin duoc phep.
    
        Route::middleware('vai_tro:admin')->group(function () {

            Route::post('/{id}/han', [CongNoController::class, 'capNhatHan'])
                ->whereNumber('id')
                ->name('han');

            Route::post('/{id}/duyet', [CongNoController::class, 'duyet'])
                ->whereNumber('id')
                ->name('duyet');

            Route::post('/{id}/tu-choi', [CongNoController::class, 'tuChoi'])
                ->whereNumber('id')
                ->name('tu-choi');

            Route::post('/{id}/nhac-no', [CongNoController::class, 'nhacNo'])
                ->whereNumber('id')
                ->name('nhac-no');

            Route::get('/create', [CongNoController::class, 'create'])
                ->name('create');

            Route::post('/', [CongNoController::class, 'store'])
                ->name('store');
        });
    });