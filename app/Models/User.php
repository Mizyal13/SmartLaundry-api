<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // Keterangan perubahan:
    // - Tambahkan 'role' ke fillable/hidden/casts sesuai kebutuhan.
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Helper kecil
    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }
}
