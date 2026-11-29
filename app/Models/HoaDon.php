<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ChiTietHoaDon;
class HoaDon extends Model
{
    protected $table = 'hoadon';

    protected $fillable = [
        'ma_hoa_don',
        'don_hang_id',
        'nguoi_lap_id',
        'ngay_lap',
        'tong_tien_hang',
        'phi_giao_hang',
        'tong_thanh_toan',
        'anh_hoa_don',
        'ngay_tai_anh',
        'nguoi_tai_anh_id',
        'ghi_chu',
    ];

    protected function casts(): array
    {
        return [
            'ngay_lap' => 'datetime',
            'ngay_tai_anh' => 'datetime',
            'tong_tien_hang' => 'decimal:2',
            'phi_giao_hang' => 'decimal:2',
            'tong_thanh_toan' => 'decimal:2',
        ];
    }

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
            'don_hang_id'
        );
    }

    public function chiTietHoaDons(): HasMany
    {
        return $this->hasMany(
            ChiTietHoaDon::class,
            'hoa_don_id'
        );
    }

    public function nguoiLap(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'nguoi_lap_id'
        );
    }

    public function nguoiTaiAnh(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'nguoi_tai_anh_id'
        );
    }
}
