<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DanhMucTinTuc extends Model
{
    protected $table = 'danhmuctintuc';
    protected $guarded = ['id'];
    protected function casts(): array
    {
        return ['trang_thai' => 'boolean'];
    }
    public function tinTuc()
    {
        return $this->hasMany(TinTuc::class, 'danh_muc_tin_tuc_id');
    }
}
