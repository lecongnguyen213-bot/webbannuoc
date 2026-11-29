<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanhMuc extends Model
{
    protected $table = 'danhmuc';

    protected $fillable = [
        'ten_danh_muc',
        'mo_ta',
        'trang_thai',
    ];

    protected function casts(): array
    {
        return [
            'trang_thai' => 'boolean',
        ];
    }

    public function sanPhams(): HasMany
    {
        return $this->hasMany(
            SanPham::class,
            'danh_muc_id'
        );
    }
}
