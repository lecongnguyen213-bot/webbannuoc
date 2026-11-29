<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class SanPham extends Model
{
    protected $table = 'sanpham';

    protected $fillable = [
        'danh_muc_id',
        'ma_san_pham',
        'ten_san_pham',
        'thuong_hieu',
        'dung_tich',
        'don_vi_tinh',
        'so_luong_dong_goi',
        'gia_ban',
        'mo_ta',
        'hinh_anh',
        'co_vo_binh',
        'tien_coc_vo',
        'trang_thai',
    ];

    protected function casts(): array
    {
        return [
            'gia_ban' => 'decimal:2',
            'tien_coc_vo' => 'decimal:2',
            'co_vo_binh' => 'boolean',
            'trang_thai' => 'boolean',
        ];
    }

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(
            DanhMuc::class,
            'danh_muc_id'
        );
    }
    public function chiTietDonHangs(): HasMany
    {
        return $this->hasMany(
            ChiTietDonHang::class,
            'san_pham_id'
        );
    }

    public function chiTietHoaDons(): HasMany
    {
        return $this->hasMany(
            ChiTietHoaDon::class,
            'san_pham_id'
        );
    }
}
