<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        // --- CÁC CỘT MỚI CHO PHÂN QUYỀN ---
        'role',      // 'admin' hoặc 'staff'
        'is_active', // Trạng thái hoạt động
        'phone',     // Số điện thoại
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // Cast cột này sang boolean cho chuẩn
        ];
    }

    // --- MỐI QUAN HỆ: Một nhân viên có thể xử lý nhiều đơn hàng ---
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // --- HELPER: Hàm kiểm tra nhanh quyền Admin ---
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}