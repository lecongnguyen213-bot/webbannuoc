<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CongNo extends Model
{
    protected $table = 'congno';

    protected $fillable = [
        'don_hang_id',
        'khach_hang_id',
        'tong_phai_thu',
        'han_thanh_toan',
        'trang_thai',
        'nguoi_duyet_id',
        'ngay_duyet',
        'ghi_chu',
    ];

    protected function casts(): array
    {
        return [
            'tong_phai_thu' => 'decimal:2',
            'han_thanh_toan' => 'datetime',
            'ngay_duyet' => 'datetime',
        ];
    }

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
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

    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'nguoi_duyet_id'
        );
    }

    public function getSoTienDaTraAttribute(): float
    {
        if ($this->trang_thai === 'tu_choi') {
            return 0;
        }

        return (float) \Illuminate\Support\Facades\DB::table('thanhtoan')
            ->where('don_hang_id', $this->don_hang_id)
            ->where('loai_giao_dich', 'thanh_toan')
            ->where('trang_thai', 'thanh_cong')
            ->sum('so_tien')
            -
            (float) \Illuminate\Support\Facades\DB::table('thanhtoan')
            ->where('don_hang_id', $this->don_hang_id)
            ->where('loai_giao_dich', 'hoan_tien')
            ->where('trang_thai', 'thanh_cong')
            ->sum('so_tien');
    }

    public function getSoTienConNoAttribute(): float
    {
        return max(
            0,
            round(
                (float) $this->tong_phai_thu
                - $this->so_tien_da_tra,
                2
            )
        );
    }

    public function getDaQuaHanAttribute(): bool
    {
        return $this->trang_thai === 'dang_no'
            && $this->so_tien_con_no > 0
            && $this->han_thanh_toan->isPast();
    }
}
