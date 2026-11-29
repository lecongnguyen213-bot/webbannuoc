<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhuyenMai extends Model
{
    protected $table = 'khuyenmai';

    protected $fillable = [
        'ma_khuyen_mai',
        'tieu_de',
        'noi_dung',
        'hinh_anh',
        'loai_khuyen_mai',
        'pham_vi',
        'danh_muc_id',
        'san_pham_id',
        'so_luong_mua',
        'so_luong_tang',
        'phan_tram_giam',
        'san_pham_tang_id',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
    ];

    protected function casts(): array
    {
        return [
            'so_luong_mua' => 'integer',
            'so_luong_tang' => 'integer',
            'phan_tram_giam' => 'decimal:2',
            'ngay_bat_dau' => 'datetime',
            'ngay_ket_thuc' => 'datetime',
            'trang_thai' => 'boolean',
        ];
    }

    // Danh mục được áp dụng khuyến mãi
    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(
            DanhMuc::class,
            'danh_muc_id'
        );
    }

    // Sản phẩm được áp dụng khuyến mãi
    public function sanPham(): BelongsTo
    {
        return $this->belongsTo(
            SanPham::class,
            'san_pham_id'
        );
    }

    // Sản phẩm hoặc phụ kiện được tặng
    public function sanPhamTang(): BelongsTo
    {
        return $this->belongsTo(
            SanPham::class,
            'san_pham_tang_id'
        );
    }
}
