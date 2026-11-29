<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VaiTro extends Model
{
    protected $table = 'vaitro';

    protected $fillable = [
        'ma_vai_tro',
        'ten_vai_tro',
        'mo_ta',
    ];

    /**
     * Một vai trò có nhiều người dùng.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'vai_tro_id');
    }
}
