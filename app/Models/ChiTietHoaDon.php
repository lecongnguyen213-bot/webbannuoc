<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietHoaDon extends Model
{
    protected $table = 'chitiethoadon';

    protected $fillable = [
        'hoa_don_id',
        'san_pham_id',
        'ten_san_pham',
        'don_vi_tinh',
        'so_luong',
        'don_gia',
        'thanh_tien',
    ];

    protected function casts(): array
    {
        return [
            'so_luong' => 'integer',
            'don_gia' => 'decimal:2',
            'thanh_tien' => 'decimal:2',
        ];
    }

    public function hoaDon(): BelongsTo
    {
        return $this->belongsTo(
            HoaDon::class,
            'hoa_don_id'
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
