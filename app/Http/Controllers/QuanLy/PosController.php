<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\SanPham;
use Illuminate\View\View;
use App\Models\User;
class PosController extends Controller
{
    public function index(): View
    {
        $sanPhams = SanPham::query()
            ->where('trang_thai', 1)
            ->orderBy('ten_san_pham')
            ->get();

        $khachHangs = User::query()
            ->whereHas('vaitro', function ($query) {
                $query->whereIn('ma_vai_tro', [
                    'khach_hang',
                    'khach_si',
                ]);
            })
            ->with('vaitro')
            ->orderBy('name')
            ->get();    
        return view('quanly.pos.index', compact(
            'sanPhams',
            'khachHangs'
        ));
    }
}