<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'siswa_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }
}