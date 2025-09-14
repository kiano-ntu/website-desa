<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.index');
});

Route::prefix('profil')->group(function () {
    Route::get('/umkm', function () {
        return view('public.umkm');
    })->name('profil.umkm');

    Route::get('/beranda', function () {
        return view('public.index');
    })->name('profil.beranda');
   
    Route::get('/produk', function () {
        return view('public.produk');
    })->name('profil.produk');

    Route::get('/desa', function () {
        return view('public.profil');
    })->name('profil.desa');
    
    Route::get('/galeri', function () {
        return view('public.galeri');
    })->name('profil.galeri');
});

Route::prefix('admin')->group(function () {
   Route::get('/login', function () {
        return view('public.login');
    })->name('admin.login');
   
    Route::get('/dashboard', function () {
    return view('public.admin-dashboard');
   })->name('admin.dashboard');

   Route::get('/umkm', function () {
    return view('public.admin-umkm');
   })->name('admin.umkm');

   Route::get('/pengguna', function () {
    return view('public.admin-pengguna');
   })->name('admin.pengguna');
   
   Route::get('/produk', function () {
    return view('public.admin-produk');
   })->name('admin.produk');

   Route::get('/galeri', function () {
    return view('public.admin-galeri');
   })->name('admin.galeri');
});



