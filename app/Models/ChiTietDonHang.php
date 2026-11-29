<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietDonHang extends Model
{
    protected $table = 'chitietdonhang';

    protected $fillable = [
        'don_hang_id',
        'san_pham_id',
        'ten_san_pham',
        'don_vi_tinh',
        'so_luong',
        'don_gia',
        'thanh_tien',
        'la_qua_tang',
    ];

    protected function casts(): array
    {
        return [
            'so_luong' => 'integer',
            'don_gia' => 'decimal:2',
            'thanh_tien' => 'decimal:2',
            'la_qua_tang' => 'boolean',
        ];
    }

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
            'don_hang_id'
        );
    }

    public function sanPham(): BelongsTo
    {
        return $this->belongsTo(
            SanPham::class,
            'san_pham_id'
        );
    }
}
