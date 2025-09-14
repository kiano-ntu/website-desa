<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ProdukUnggulan extends Model
{
    use HasFactory;

    protected $table = 'produk_unggulan';
    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nama_produk',
        'kategori',
        'nomor_kontak',
        'deskripsi',
        'foto',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Generate ID unik untuk produk unggulan
    public static function generateId()
    {
        $lastProduk = self::orderBy('id', 'desc')->first();
        if (!$lastProduk) {
            return 'prd1';
        }
        
        $lastNumber = (int) str_replace('prd', '', $lastProduk->id);
        return 'prd' . ($lastNumber + 1);
    }
    // Accessor untuk URL foto
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return url('uploads/produk/' . $this->foto);
        }
        return null;
    }

    // Scope untuk filter berdasarkan kategori
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('nama_produk', 'LIKE', "%{$keyword}%")
              ->orWhere('kategori', 'LIKE', "%{$keyword}%")
              ->orWhere('deskripsi', 'LIKE', "%{$keyword}%");
        });
    }

    // Scope untuk produk terbaru
    public function scopeLatest($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Method untuk mendapatkan kategori yang tersedia
    public static function getKategori()
    {
        return [
            'makanan' => 'Makanan',
            'minuman' => 'Minuman', 
            'kerajinan' => 'Kerajinan',
            'pertanian' => 'Pertanian',
            'peternakan' => 'Peternakan',
            'perdagangan' => 'Perdagangan',
            'fashion' => 'Fashion & Pakaian',
            'teknologi' => 'Teknologi',
            'lainnya' => 'Lainnya'
        ];
    }

    // Method untuk mendapatkan nama kategori yang lebih readable
    public function getKategoriNamaAttribute()
    {
        $kategori = self::getKategori();
        return $kategori[$this->kategori] ?? ucfirst($this->kategori);
    }
}