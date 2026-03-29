<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       // ← tambahkan ini
        'no_hp',      // ← tambahkan ini
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // =========================================
    // Helper method untuk cek role — praktis!
    // =========================================

    // Cek apakah user adalah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Cek apakah user adalah petugas
    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    // Cek apakah user adalah peminjam
    public function isPeminjam(): bool
    {
        return $this->role === 'peminjam';
    }

    // =========================================
    // Relasi ke tabel lain (kita pakai nanti)
    // =========================================
    public function peminjamans()
    {
        return $this->hasMany(\App\Models\Peminjaman::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(\App\Models\ActivityLog::class);
    }
}