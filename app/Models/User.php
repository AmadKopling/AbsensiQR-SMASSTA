<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Data yang dapat diisi melalui formulir
    protected $fillable = [
        'name',
        'email',
        'username',
        'class_name',
        'password',
    ];

    // Data yang disembunyikan dari output JSON
    protected $hidden = [
        'password',
        'remember_token',
        'qr_token',
        'family_pin',
        'family_pin_encrypted',
    ];

    // Konversi tipe data dan hashing
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Memeriksa akun operator
    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    // Memeriksa akun siswa
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }
}