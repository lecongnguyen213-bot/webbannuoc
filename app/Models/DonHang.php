<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\CongNo;
class DonHang extends Model
{
    protected $table = 'donhang';

    protected $fillable = [
        'ma_don_hang',
        'khach_hang_id',
        'ten_nguoi_nhan',
        'so_dien_thoai_nhan',
        'dia_chi_giao',
        'ngay_dat',
        'trang_thai',
        'phuong_thuc_thanh_toan',
        'trang_thai_thanh_toan',
        'tong_tien_hang',
        'phi_giao_hang',
        'tong_tien',
        'ghi_chu',
        'nhan_vien_xac_nhan_id',
        'ngay_xac_nhan',
        'ngay_giao_thanh_cong',
        'khu_vuc_giao_hang_id',
        'ten_khu_vuc_giao',
        'tien_coc_vo_du_kien',
        'so_tien_giam',
        'vo_doi_du_kien',
    ];

    protected function casts(): array
    {
        return [
            'ngay_dat' => 'datetime',
            'ngay_xac_nhan' => 'datetime',
            'ngay_giao_thanh_cong' => 'datetime',
            'tong_tien_hang' => 'decimal:2',
            'phi_giao_hang' => 'decimal:2',
            'tong_tien' => 'decimal:2',
            'tien_coc_vo_du_kien' => 'decimal:2',
            'so_tien_giam' => 'decimal:2',
            'vo_doi_du_kien' => 'array',
        ];
    }

    public function chiTietDonHangs(): HasMany
    {
        return $this->hasMany(
            ChiTietDonHang::class,
            'don_hang_id'
        );
    }

    public function hoaDon(): HasOne
    {
        return $this->hasOne(
            HoaDon::class,
            'don_hang_id'
        );
    }

    public function khachHang(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'khach_hang_id'
        );
    }

    public function nhanVienXacNhan(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'nhan_vien_xac_nhan_id'
        );
    }
    public function congNo(): HasOne
    {
        return $this->hasOne(
            CongNo::class,
            'don_hang_id'
        );
    }
}
