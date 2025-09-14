<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'nama_usaha',
        'pemilik',
        'alamat',
        'telepon',
        'kategori',
        'deskripsi',
        'foto',
    ];

    // Method untuk generate ID otomatis
    public static function generateId()
    {
        $lastUmkm = self::orderBy('id', 'desc')->first();
        if (!$lastUmkm) {
            return 'umkm1';
        }
        
        $lastNumber = (int) str_replace('umkm', '', $lastUmkm->id);
        return 'umkm' . ($lastNumber + 1);
    }
}