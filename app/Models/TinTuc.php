<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TinTuc extends Model
{
    protected $table = 'tintuc';
    protected $guarded = ['id'];
    protected function casts(): array
    {
        return ['trang_thai' => 'boolean', 'noi_bat' => 'boolean', 'ngay_dang' => 'datetime'];
    }
    public function danhMuc()
    {
        return $this->belongsTo(DanhMucTinTuc::class, 'danh_muc_tin_tuc_id');
    }
    public function tacGia()
    {
        return $this->belongsTo(User::class, 'tac_gia_id');
    }
    public function scopeCongKhai($query)
    {
        return $query->where('trang_thai', 1)->whereHas('danhMuc', fn($q) => $q->where('trang_thai', 1))->whereNotNull('ngay_dang')->where('ngay_dang', '<=', now());
    }
}
