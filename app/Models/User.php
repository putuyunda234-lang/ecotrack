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
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: satu user punya banyak setoran sampah
    public function setoranSampah()
    {
        return $this->hasMany(SetoranSampah::class);
    }

    // Relasi: satu user punya banyak laporan lingkungan
    public function laporanLingkungan()
    {
        return $this->hasMany(LaporanLingkungan::class);
    }

    // Helper cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
