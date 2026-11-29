<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuanLyTrangChu extends Model
{
    protected $table = 'quanlytrangchu';

    protected $fillable = [
        'ten_website',
        'logo',
        'banner_cam_ket',
        'hotline',
        'banner_thuong_hieu',
        'email',
        'dia_chi',
        'gioi_thieu_footer',
        'facebook_url',
        'zalo_url',
    ];

    protected function casts(): array
    {
        return [
            'banner_thuong_hieu' => 'array',
        ];
    }
}
