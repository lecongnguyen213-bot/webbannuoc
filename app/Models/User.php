<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'so_dien_thoai',
    'dia_chi',
    'vai_tro_id',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Quan hệ: một người dùng thuộc một vai trò.
     */
    public function vaitro(): BelongsTo
    {
        return $this->belongsTo(VaiTro::class, 'vai_tro_id');
    }

    /**
     * Kiểm tra người dùng có vai trò được yêu cầu không.
     */
    public function coVaiTro(string $maVaiTro): bool
    {
        return $this->vaitro?->ma_vai_tro === $maVaiTro;
    }

    /**
     * Ép kiểu dữ liệu.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Kiểm tra tài khoản thuộc nhóm khách hàng.
     */
    public function laKhachHang(): bool
    {
        return in_array(
            $this->vaitro?->ma_vai_tro,
            ['khach_hang', 'khach_si'],
            true
        );
    }

    /**
     * Kiểm tra khách hàng mua sỉ.
     */
    public function laKhachSi(): bool
    {
        return $this->coVaiTro('khach_si');
    }
}