<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProdukUnggulanController; // Add this import
use App\Http\Controllers\GaleriController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes Publik (tanpa autentikasi)
Route::prefix('public')->group(function () {
    // UMKM Routes
    Route::get('/umkm', [UmkmController::class, 'index']);
    Route::get('/umkm/{id}', [UmkmController::class, 'show']);
    Route::get('/umkm/kategori/{kategori}', [UmkmController::class, 'byKategori']);
    Route::get('/umkm-search', [UmkmController::class, 'search']);
    Route::get('/umkm-kategori', [UmkmController::class, 'kategori']);
    
    // Produk Unggulan Public Routes
    Route::get('/produk-unggulan', [ProdukUnggulanController::class, 'Index']);
    Route::get('/produk-unggulan/{id}', [ProdukUnggulanController::class, 'Show']);
    Route::get('/produk-unggulan/kategori/{kategori}', [ProdukUnggulanController::class, 'Kategori']);
    Route::get('/produk-unggulan-terbaru', [ProdukUnggulanController::class, 'Terbaru']);

    Route::get('/galeri', [GaleriController::class, 'index']);
    Route::get('/galeri/{id}', [GaleriController::class, 'show']);
    Route::get('/galeri/tanggal/{tanggal}', [GaleriController::class, 'byTanggal']);
    Route::get('/galeri/latest/{limit?}', [GaleriController::class, 'latest']);
    Route::get('/galeri/random/{limit?}', [GaleriController::class, 'random']);
    Route::get('/galeri-search', [GaleriController::class, 'search']);
    Route::get('/galeri-periode', [GaleriController::class, 'periode']);
});

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [PenggunaController::class, 'login']);
});

// API Routes untuk Admin Panel (untuk AJAX calls dari frontend)
Route::prefix('api')->group(function () {
    // Produk Unggulan API untuk admin panel
    Route::get('/produk-unggulan/admin', [ProdukUnggulanController::class, 'index']);
    Route::get('/produk-unggulan/{id}', [ProdukUnggulanController::class, 'show']);

     // Galeri API untuk admin panel
    Route::get('/galeri/admin', [GaleriController::class, 'adminIndex']);
    Route::get('/galeri/{id}', [GaleriController::class, 'show']);
    Route::get('/galeri/statistics', [GaleriController::class, 'statistics']);
});

// Routes Admin (dengan autentikasi)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [PenggunaController::class, 'dashboard']);
    
    // Auth Admin
    Route::post('/logout', [PenggunaController::class, 'logout']);
    
    // UMKM Management
    Route::prefix('umkm')->group(function () {
        Route::get('/', [UmkmController::class, 'adminIndex']);
        Route::post('/', [UmkmController::class, 'store']);
        Route::get('/{id}', [UmkmController::class, 'show']);
        Route::post('/{id}', [UmkmController::class, 'update']); 
        Route::delete('/{id}', [UmkmController::class, 'destroy']);
    });

    // Produk Unggulan Management
    Route::prefix('produk-unggulan')->group(function () {
        Route::get('/', [ProdukUnggulanController::class, 'index']);
        Route::post('/', [ProdukUnggulanController::class, 'store']);
        Route::get('/{id}', [ProdukUnggulanController::class, 'show']);
        Route::post('/{id}', [ProdukUnggulanController::class, 'update']); 
        Route::delete('/{id}', [ProdukUnggulanController::class, 'destroy']);
    });
    
      // Galeri Management
    Route::prefix('galeri')->group(function () {
        Route::get('/', [GaleriController::class, 'adminIndex']);
        Route::post('/', [GaleriController::class, 'store']);
        Route::get('/{id}', [GaleriController::class, 'show']);
        Route::post('/{id}', [GaleriController::class, 'update']); 
        Route::delete('/{id}', [GaleriController::class, 'destroy']);
        Route::post('/upload-multiple', [GaleriController::class, 'uploadMultiple']);
        Route::get('/statistics', [GaleriController::class, 'statistics']);
    });

    // Pengguna Management
    Route::prefix('pengguna')->group(function () {
        Route::get('/', [PenggunaController::class, 'index']);
        Route::post('/', [PenggunaController::class, 'store']);
        Route::get('/{id}', [PenggunaController::class, 'show']);
        Route::put('/{id}', [PenggunaController::class, 'update']);
        Route::delete('/{id}', [PenggunaController::class, 'destroy']);
    });
});