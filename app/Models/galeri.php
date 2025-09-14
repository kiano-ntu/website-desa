<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'judul',
        'deskripsi',
        'foto',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Method untuk generate ID otomatis
    public static function generateId()
    {
        $lastGaleri = self::orderBy('id', 'desc')->first();
        if (!$lastGaleri) {
            return 'GAL1';
        }
        
        $lastNumber = (int) str_replace('GAL', '', $lastGaleri->id);
        return 'GAL' . ($lastNumber + 1);
    }

    // Accessor untuk URL foto lengkap
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('uploads/galeri/' . $this->foto);
        }
        return null;
    }

    // Accessor untuk thumbnail (jika diperlukan)
    public function getThumbnailUrlAttribute()
    {
        if ($this->foto) {
            return asset('uploads/galeri/thumbnails/' . $this->foto);
        }
        return $this->foto_url; // fallback ke foto asli
    }

    // Scope untuk tanggal tertentu
    public function scopeByTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('judul', 'LIKE', "%{$keyword}%")
              ->orWhere('deskripsi', 'LIKE', "%{$keyword}%");
        });
    }

    // Scope untuk foto terbaru
    public function scopeLatest($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Scope untuk foto random
    public function scopeRandom($query, $limit = 6)
    {
        return $query->inRandomOrder()->limit($limit);
    }

    // Method untuk mendapatkan ukuran file foto
    public function getFotoSizeAttribute()
    {
        if ($this->foto && file_exists(public_path('uploads/galeri/' . $this->foto))) {
            $bytes = filesize(public_path('uploads/galeri/' . $this->foto));
            return $this->formatBytes($bytes);
        }
        return null;
    }

    // Helper method untuk format ukuran file
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    // Method untuk mendapatkan dimensi foto
    public function getFotoDimensionsAttribute()
    {
        if ($this->foto && file_exists(public_path('uploads/galeri/' . $this->foto))) {
            $imagePath = public_path('uploads/galeri/' . $this->foto);
            $imageInfo = getimagesize($imagePath);
            
            if ($imageInfo) {
                return [
                    'width' => $imageInfo[0],
                    'height' => $imageInfo[1],
                    'type' => $imageInfo['mime']
                ];
            }
        }
        return null;
    }

    // Method untuk validasi apakah file foto masih ada
    public function fotoExists()
    {
        return $this->foto && file_exists(public_path('uploads/galeri/' . $this->foto));
    }

    // Method untuk hapus file foto dari storage
    public function deleteFoto()
    {
        if ($this->foto && file_exists(public_path('uploads/galeri/' . $this->foto))) {
            unlink(public_path('uploads/galeri/' . $this->foto));
        }

        // Hapus thumbnail jika ada
        if ($this->foto && file_exists(public_path('uploads/galeri/thumbnails/' . $this->foto))) {
            unlink(public_path('uploads/galeri/thumbnails/' . $this->foto));
        }
    }

    // Boot method untuk auto-generate ID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = self::generateId();
            }
        });

        // Auto delete foto saat model dihapus
        static::deleting(function ($model) {
            $model->deleteFoto();
        });
    }

    // Method untuk mendapatkan statistik galeri
    public static function getStatistics()
    {
        return [
            'total_photos' => self::count(),
            'photos_this_month' => self::whereMonth('created_at', date('m'))
                                      ->whereYear('created_at', date('Y'))
                                      ->count(),
            'photos_today' => self::whereDate('created_at', today())->count(),
            'latest_photo' => self::latest('created_at')->first(),
            'oldest_photo' => self::oldest('created_at')->first(),
        ];
    }

    // Method untuk mendapatkan foto sebelum dan sesudah (untuk navigasi)
    public function getPreviousPhoto()
    {
        return self::where('created_at', '<', $this->created_at)
                   ->orderBy('created_at', 'desc')
                   ->first();
    }

    public function getNextPhoto()
    {
        return self::where('created_at', '>', $this->created_at)
                   ->orderBy('created_at', 'asc')
                   ->first();
    }

    // Method untuk format tanggal Indonesia
    public function getFormattedTanggalAttribute()
    {
        return $this->tanggal ? $this->tanggal->format('d F Y') : null;
    }

    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }
}