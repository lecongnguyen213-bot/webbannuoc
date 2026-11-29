<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhuVucGiaoHang extends Model
{
    protected $table = 'khu_vuc_giao_hang';

    protected $fillable = [
        'ma_khu_vuc',
        'ten_phuong_xa',
        'ten_tinh_thanh',
        'phi_giao_hang',
        'trang_thai',
        'nhanviengiaomacdinhid',
    ];

    protected $casts = [
        'phi_giao_hang' => 'integer',
        'trang_thai' => 'boolean',
        'nhanviengiaomacdinhid' => 'integer',
    ];

    public function nhanVienGiaoMacDinh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'nhanviengiaomacdinhid'
        );
    }
}
