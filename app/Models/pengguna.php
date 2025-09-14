<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← Tambahkan ini!

class Pengguna extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // ← Tambahkan HasApiTokens di sini!

    protected $table = 'pengguna';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Method untuk generate ID otomatis
    public static function generateId()
    {
        $lastUser = self::orderBy('id', 'desc')->first();
        if (!$lastUser) {
            return 'user1';
        }

        $lastNumber = (int) str_replace('user', '', $lastUser->id);
        return 'user' . ($lastNumber + 1);
    }
}
