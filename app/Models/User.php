<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable //membuat model inni bisa di pakai sistem login laravel
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', //artinya password akan otomatis di hash saat disimpan ke database
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin'; //artinya jika role user adalah admin maka akan mengembalikan nilai true, jika bukan maka akan mengembalikan nilai false
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiModel::class, 'user_id', 'id');//relasi ke transaksi, artinya satu user bisa memiliki banyak transaksi, dan relasi ini menggunakan foreign key user_id pada tabel transaksi yang merujuk ke primary key id pada tabel users.
    }
}
