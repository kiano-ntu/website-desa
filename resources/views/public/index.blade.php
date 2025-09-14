<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Desa - Digitalisasi Dan Promosi Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .carousel-fade {
            transition: opacity 1s ease-in-out;
        }
        .carousel-slide {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .carousel-container {
            position: relative;
            overflow: hidden;
        }
        .carousel-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }
        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .carousel-dot.active {
            background: white;
            transform: scale(1.2);
        }
        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.3);
            color: white;
            border: none;
            padding: 15px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            border-radius: 50%;
        }
        .carousel-arrow:hover {
            background: rgba(0, 0, 0, 0.6);
        }
        .carousel-arrow.prev {
            left: 20px;
        }
        .carousel-arrow.next {
            right: 20px;
        }

         .gallery-carousel {
        position: relative;
        overflow: hidden;
    }
    
    .gallery-slide {
        transition: transform 0.5s ease-in-out;
    }
    
    .gallery-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        padding: 12px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s ease;
        border-radius: 50%;
        z-index: 10;
    }
    
    .gallery-arrow:hover {
        background: rgba(0, 0, 0, 0.8);
    }
    
    .gallery-arrow.prev {
        left: 10px;
    }
    
    .gallery-arrow.next {
        right: 10px;
    }

    .gallery-item {
        transition: transform 0.3s ease;
    }

    .gallery-item:hover {
        transform: scale(1.05);
    }

    /* Lightbox styles */
    .lightbox {
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(5px);
    }

    .lightbox-content {
        max-width: 90vw;
        max-height: 90vh;
        object-fit: contain;
    }

    @media (max-width: 768px) {
        .gallery-arrow {
            padding: 8px;
            font-size: 14px;
        }
    }
    </style>
</head>
<body class="bg-white">
    <!-- Navigation - Diperkecil -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
              <!-- Logo - Diperkecil -->
                <div class="flex items-center">
                    <div class="text-white p-1 rounded-lg mr-3">
                        <img src="/storage/gambar/Logo.png" alt="Logo Padukuhan Suru" class="h-12 w-12 object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">Website Padukuhan Suru</h1>
                        <p class="text-xs text-gray-600">Digitalisasi Dan Promosi Padukuhan Suru </p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('profil.beranda') }}" class="text-blue-600 font-medium text-sm">Beranda</a>
                    <a href="{{ route('profil.desa') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm">Profil Desa</a>
                    <a href="{{ route('profil.umkm') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm">UMKM</a>
                    <a href="{{ route('profil.produk') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm">Produk</a>
                    <a href="{{ route('profil.galeri') }}" class="text-gray-700 hover:text-blue-600 font-medium text-sm">Galeri</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
                
                <!-- Admin Login -->
                <div class="hidden md:block">
                    <a href="{{ route('admin.login') }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                        <i class="fas fa-user mr-1"></i>Admin
                    </a>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-4">
                <div class="space-y-2">
                    <a href="{{ route('profil.beranda') }}" class="text-gray-700 hover:text-blue-600 font-medium">Beranda</a>
                    <a href="{{ route('profil.desa') }}" class="text-gray-700 hover:text-blue-600 font-medium">Profil Desa</a>
                    <a href="{{ route('profil.umkm') }}" class="text-gray-700 hover:text-blue-600 font-medium">UMKM</a>
                    <a href="{{ route('profil.produk') }}" class="text-blue-600 font-medium">Produk</a>
                    <a href="{{ route('profil.galeri') }}" class="text-gray-700 hover:text-blue-600 font-medium">Galeri</a>
                    <a href="{{ route('admin.login') }}" class="block py-2 text-blue-600 font-medium">
                        <i class="fas fa-user mr-2"></i>Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel Section -->
    <section class="carousel-container relative h-[500px] md:h-[600px]">
        <!-- Slide 1 -->
        <div class="carousel-slide absolute inset-0 opacity-100 carousel-fade bg-gradient-to-r from-blue-600 to-blue-800 z-10">
            <div class="container mx-auto px-4 h-full flex items-center">
                <div class="text-center text-white w-full">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4">
                        Selamat Datang di Padukuhan Suru 
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 text-blue-100">
                        Digitalisasi Dan Promosi Padukuhan Suru 
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('profil.umkm') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                            Lihat UMKM
                        </a>
                        <a href="{{ route('profil.desa') }}" class="border border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                            Profil Desa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-slide absolute inset-0 opacity-0 carousel-fade bg-gradient-to-r from-green-600 to-green-800">
            <div class="container mx-auto px-4 h-full flex items-center">
                <div class="text-center text-white w-full">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4">
                        UMKM Berkembang
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 text-green-100">
                        Mendukung Ekonomi Lokal dan Kreativitas Masyarakat
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('profil.umkm') }}" class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                            Jelajahi UMKM
                        </a>
                        <a href="{{ route('profil.galeri') }}" class="border border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition">
                            Lihat Galeri
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-slide absolute inset-0 opacity-0 carousel-fade bg-gradient-to-r from-purple-600 to-purple-800">
            <div class="container mx-auto px-4 h-full flex items-center">
                <div class="text-center text-white w-full">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4">
                        Produk Unggulan
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 text-purple-100">
                        Kualitas Terbaik dari Tangan Kreatif Masyarakat Desa
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('profil.galeri') }}" class="bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                            Lihat Galeri
                        </a>
                        <a href="{{ route('profil.desa') }}" class="border border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                            Profil Desa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Arrows -->
        <button class="carousel-arrow prev z-20" onclick="prevSlide()">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="carousel-arrow next z-20" onclick="nextSlide()">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Dots Indicator -->
        <div class="carousel-dots z-20">
            <div class="carousel-dot active" onclick="currentSlide(1)"></div>
            <div class="carousel-dot" onclick="currentSlide(2)"></div>
            <div class="carousel-dot" onclick="currentSlide(3)"></div>
        </div>
    </section>

    <!-- Statistik Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-600 mb-2" id="total-umkm">0</div>
                    <div class="text-gray-600">UMKM Terdaftar</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-green-600 mb-2" id="total-produk">0</div>
                    <div class="text-gray-600">Produk Unggulan</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-purple-600 mb-2">24/7</div>
                    <div class="text-gray-600">Akses Informasi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- UMKM Unggulan Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    UMKM Unggulan
                </h2>
                <p class="text-gray-600 text-lg">
                    Produk dan layanan terbaik dari masyarakat desa
                </p>
            </div>
            
            <div id="umkm-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Loading state -->
                <div class="col-span-full text-center py-8">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="mt-4 text-gray-500">Memuat data UMKM...</p>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('profil.umkm') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Lihat Semua UMKM
                </a>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Produk Unggulan
                </h2>
                <p class="text-gray-600 text-lg">
                    Kualitas terbaik dari tangan kreatif masyarakat desa
                </p>
            </div>
            
            <div id="produk-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Loading state -->
                <div class="col-span-full text-center py-8">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto"></div>
                    <p class="mt-4 text-gray-500">Memuat data produk unggulan...</p>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('profil.produk') }}" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- Profil Desa Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Tentang Padukuhan Suru
                    </h2>
                    <p class="text-gray-600 text-lg mb-6">
                        Padukuhan Suru adalah salah satu wilayah di Desa Kemadang, Kapanewon Tanjungsari, 
                        Kabupaten Gunung Kidul yang terletak di daerah perbukitan dengan karakteristik 
                        topografi karst. Meskipun menghadapi tantangan geografis, masyarakat Suru tetap 
                        mempertahankan semangat gotong royong dan kearifan lokal dalam kehidupan sehari-hari.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Daerah perbukitan dengan pemandangan alam yang indah</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Masyarakat yang bermata pencaharian sebagai pedagang di pantai</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Kearifan lokal dan budaya Jawa yang terjaga</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Potensi wisata alam dan ekowisata pegunungan</span>
                        </li>
                    </ul>
                    <a href="{{ route('profil.desa') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Selengkapnya
                    </a>
                </div>
                <div class="bg-gray-100 rounded-lg p-8">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-lg h-64 flex items-center justify-center text-white overflow-hidden">
                        <img src="/storage/gambar/suru.png" alt="Pemandangan Padukuhan Suru" class="w-full h-full object-cover rounded-lg">
                    </div>
                    <div class="text-center mt-4">
                        <p class="text-lg font-semibold text-gray-800">Padukuhan Suru</p>
                        <p class="text-sm text-gray-600">Gunung Kidul, Yogyakarta</p>
                        <p class="text-sm text-gray-600 mt-2">
                            Daerah perbukitan dengan keindahan alam dan kearifan lokal yang terjaga
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-full mb-4">
                    <i class="fas fa-camera text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Galeri Foto Padukuhan Suru
                </h2>
            
            </div>
            
            <!-- Gallery Carousel Container -->
            <div class="gallery-carousel relative bg-gray-50 rounded-2xl p-6">
                <!-- Gallery Grid -->
                <div id="gallery-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Loading state -->
                    <div class="col-span-full text-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
                        <p class="mt-4 text-gray-500">Memuat galeri foto...</p>
                    </div>
                </div>
                
                <!-- Gallery Navigation -->
                <button id="gallery-prev" class="gallery-arrow prev hidden">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button id="gallery-next" class="gallery-arrow next hidden">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="{{ route('profil.galeri') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    <i class="fas fa-images mr-2"></i>
                    Lihat Semua Foto
                </a>
            </div>
        </div>
    </section>

    <div id="photo-lightbox" class="lightbox hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0" onclick="closeLightbox()"></div>
        <div class="relative max-w-full max-h-full p-4">
            <img id="lightbox-image" src="" alt="" class="lightbox-content rounded-lg shadow-2xl">
            <button onclick="closeLightbox()" class="absolute top-6 right-6 text-white bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center hover:bg-opacity-75 transition">
                <i class="fas fa-times"></i>
            </button>
            <div id="lightbox-info" class="absolute bottom-6 left-6 right-6 text-white bg-black bg-opacity-50 rounded-lg p-4">
                <h3 id="lightbox-title" class="font-bold text-lg mb-1"></h3>
                <p id="lightbox-description" class="text-sm opacity-90"></p>
            </div>
            <!-- Navigation arrows -->
            <button id="lightbox-prev" onclick="prevPhoto()" class="absolute left-6 top-1/2 transform -translate-y-1/2 text-white bg-black bg-opacity-50 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-75 transition">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="lightbox-next" onclick="nextPhoto()" class="absolute right-6 top-1/2 transform -translate-y-1/2 text-white bg-black bg-opacity-50 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-75 transition">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Maps Section -->
    <section class="py-16 bg-gradient-to-br from-blue-50 to-indigo-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4">
                    <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Temukan Padukuhan Suru
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Padukuhan Suru terletak di daerah perbukitan yang indah dengan akses yang mudah dijangkau
                </p>
            </div>
            
            <div class="max-w-7xl mx-auto">
                <!-- Main Maps Container -->
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <div class="grid grid-cols-1 xl:grid-cols-5 gap-0">
                        <!-- Maps Area -->
                        <div class="xl:col-span-3 relative">
                            <div class="h-96 xl:h-[500px] relative overflow-hidden">
                                <!-- Google Maps Embed -->
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7900.095273608767!2d110.5628015!3d-8.0966248!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7bb067366ae8c7%3A0xf0e71a50567153f4!2sSuru%2C%20Kemadang%2C%20Tanjungsari%2C%20Gunungkidul%20Regency%2C%20Special%20Region%20of%20Yogyakarta!5e0!3m2!1sen!2sid!4v1752291580207!5m2!1sen!2sid"
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade"
                                    class="w-full h-full">
                                </iframe>
                                
                                <!-- Map Overlay Info -->
                                <div class="absolute top-4 left-4 bg-white rounded-lg shadow-lg p-4 max-w-xs">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm">Padukuhan Suru</h4>
                                            <p class="text-gray-600 text-xs">Gunung Kidul, Yogyakarta</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Floating Action Button -->
                                <div class="absolute bottom-4 right-4">
                                    <button 
                                        onclick="openInGoogleMaps()" 
                                        class="bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-all duration-300 hover:scale-110">
                                        <i class="fas fa-external-link-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Information Panel -->
                        <div class="xl:col-span-2 bg-gradient-to-br from-gray-50 to-white p-8">
                            <div class="h-full flex flex-col justify-between">
                                <!-- Address Section -->
                                <div class="space-y-6">
                                    <div>
                                        <div class="flex items-center mb-4">
                                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-map-marker-alt text-red-600"></i>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-900">Alamat Lengkap</h3>
                                        </div>
                                        <div class="ml-13 space-y-1 text-gray-700">
                                            <p class="font-medium">Padukuhan Suru</p>
                                            <p>Desa Kemadang</p>
                                            <p>Kecamatan Tanjungsari</p>
                                            <p>Kabupaten Gunung Kidul</p>
                                            <p>Daerah Istimewa Yogyakarta</p>
                                            <p class="text-blue-600 font-semibold">55881</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Distance Info -->
                                    <div class="grid grid-cols-1 gap-4">
                                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <i class="fas fa-car text-green-500 mr-3"></i>
                                                    <div>
                                                        <p class="font-medium text-gray-900">Dari Wonosari</p>
                                                        <p class="text-sm text-gray-600">18 km</p>
                                                    </div>
                                                </div>
                                                <span class="text-green-600 font-bold">30 min</span>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <i class="fas fa-route text-blue-500 mr-3"></i>
                                                    <div>
                                                        <p class="font-medium text-gray-900">Dari Yogyakarta</p>
                                                        <p class="text-sm text-gray-600">Via Wonosari</p>
                                                    </div>
                                                </div>
                                                <span class="text-blue-600 font-bold">1 jam 40 Menit</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="space-y-3 mt-6">
                                    <button 
                                        onclick="getDirections()" 
                                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-300 flex items-center justify-center">
                                        <i class="fas fa-directions mr-2"></i>
                                        Petunjuk Arah
                                    </button>
                                    
                                    <button 
                                        onclick="shareLocation()" 
                                        class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-semibold hover:bg-gray-200 transition-colors duration-300 flex items-center justify-center">
                                        <i class="fas fa-share-alt mr-2"></i>
                                        Bagikan Lokasi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Travel Tips -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">Waktu Terbaik</h4>
                        <p class="text-gray-600 text-sm">Berkunjung pada pagi (07:00-09:00) atau sore hari (15:00-17:00) untuk cuaca yang nyaman</p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-mountain text-green-600 text-xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">Medan Jalan</h4>
                        <p class="text-gray-600 text-sm">Jalan pegunungan dengan tanjakan. Pastikan kendaraan dalam kondisi prima dan bahan bakar cukup</p>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-camera text-blue-600 text-xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">Pemandangan</h4>
                        <p class="text-gray-600 text-sm">Nikmati pemandangan perbukitan karst yang indah sepanjang perjalanan menuju lokasi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Website Desa</h3>
                    <p class="text-gray-400 mb-4">
                        Portal digital untuk informasi dan layanan desa yang transparan dan mudah diakses.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Menu Utama</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('profil.desa') }}" class="text-gray-400 hover:text-white">Profil Desa</a></li>
                        <li><a href="{{ route('profil.umkm') }}" class="text-gray-400 hover:text-white">UMKM</a></li>
                        <li><a href="{{ route('profil.produk') }}" class="text-gray-400 hover:text-white">Produk</a></li>
                        <li><a href="{{ route('profil.galeri') }}" class="text-gray-400 hover:text-white">Galeri</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="kontak.html" class="text-gray-400 hover:text-white">-</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Jl. Raya Desa No. 123</p>
                        <p><i class="fas fa-phone mr-2"></i>(021) 1234-5678</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@desa.go.id</p>
                        <p><i class="fas fa-clock mr-2"></i>08:00 - 16:00 WIB</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Website Desa. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Detail Modal -->
    <div id="detail-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-5 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900" id="modal-title">Detail UMKM</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="mt-6">
                    <!-- Loading State -->
                    <div id="modal-loading" class="text-center py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                        <p class="mt-4 text-gray-500">Memuat detail...</p>
                    </div>
                    
                    <!-- Content -->
                    <div id="modal-content" class="hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Image Section -->
                            <div>
                                <div id="modal-image" class="w-full h-80 bg-gray-200 rounded-lg overflow-hidden">
                                    <!-- Image will be loaded here -->
                                </div>
                            </div>
                            
                            <!-- Info Section -->
                            <div>
                                <div class="mb-4">
                                    <span id="modal-kategori" class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full font-medium">
                                        <!-- Category will be loaded here -->
                                    </span>
                                </div>
                                
                                <h2 id="modal-nama" class="text-2xl font-bold text-gray-900 mb-4">
                                    <!-- Name will be loaded here -->
                                </h2>
                                
                                <div class="space-y-3 mb-6" id="modal-info-section">
                                    <div class="flex items-center text-gray-600" id="modal-pemilik-row">
                                        <i class="fas fa-user w-5 h-5 mr-3 text-blue-500"></i>
                                        <span class="font-medium">Pemilik:</span>
                                        <span id="modal-pemilik" class="ml-2"><!-- Owner will be loaded here --></span>
                                    </div>
                                    
                                    <div class="flex items-start text-gray-600" id="modal-alamat-row">
                                        <i class="fas fa-map-marker-alt w-5 h-5 mr-3 mt-1 text-red-500"></i>
                                        <div>
                                            <span class="font-medium">Alamat:</span>
                                            <p id="modal-alamat" class="ml-2 mt-1"><!-- Address will be loaded here --></p>
                                        </div>
                                    </div>
                                    
                                    <div id="modal-telepon-container" class="hidden flex items-center text-gray-600">
                                        <i class="fas fa-phone w-5 h-5 mr-3 text-green-500"></i>
                                        <span class="font-medium">Telepon:</span>
                                        <a id="modal-telepon" href="#" class="ml-2 text-blue-600 hover:text-blue-800">
                                            <!-- Phone will be loaded here -->
                                        </a>
                                    </div>
                                    
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-calendar w-5 h-5 mr-3 text-purple-500"></i>
                                        <span class="font-medium">Terdaftar:</span>
                                        <span id="modal-tanggal" class="ml-2"><!-- Date will be loaded here --></span>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <button id="modal-whatsapp-btn" class="hidden bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                                        <i class="fab fa-whatsapp mr-2"></i>
                                        Hubungi WhatsApp
                                    </button>
                                    
                                    <button id="modal-call-btn" class="hidden bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                                        <i class="fas fa-phone mr-2"></i>
                                        Telepon Langsung
                                    </button>
                                    
                                    <button id="modal-back-btn" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center justify-center">
                                        <i class="fas fa-list mr-2"></i>
                                        Lihat Semua
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Description Section -->
                        <div id="modal-deskripsi-section" class="hidden mt-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-4" id="modal-deskripsi-title">Tentang Usaha</h3>
                                <div id="modal-deskripsi" class="text-gray-700 leading-relaxed">
                                    <!-- Description will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Carousel functionality
        let currentSlideIndex = 1;
        let galleryData = [];
        let currentGalleryPage = 0;
        const photosPerPage = 8;
        let currentPhotoIndex = 0;
        const totalSlides = 3;

        function showSlide(n) {
            const slides = document.querySelectorAll('.carousel-slide');
            const dots = document.querySelectorAll('.carousel-dot');
            
            if (n > totalSlides) currentSlideIndex = 1;
            if (n < 1) currentSlideIndex = totalSlides;
            
            slides.forEach((slide, index) => {
                slide.style.opacity = '0';
                slide.style.zIndex = '1';
                slide.style.pointerEvents = 'none';
                dots[index].classList.remove('active');
            });
            
            slides[currentSlideIndex - 1].style.opacity = '1';
            slides[currentSlideIndex - 1].style.zIndex = '10';
            slides[currentSlideIndex - 1].style.pointerEvents = 'auto'; 
            dots[currentSlideIndex - 1].classList.add('active');
        }

        function nextSlide() {
            currentSlideIndex++;
            showSlide(currentSlideIndex);
        }

        function prevSlide() {
            currentSlideIndex--;
            showSlide(currentSlideIndex);
        }

        function currentSlide(n) {
            currentSlideIndex = n;
            showSlide(currentSlideIndex);
        }

        // Auto slide
        setInterval(() => {
            nextSlide();
        }, 5000);

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Fungsi untuk load UMKM dari database/API
        async function loadUmkm() {
            try {
                console.log('Mencoba mengambil data UMKM dari API...');
                const response = await fetch('/api/public/umkm');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Data UMKM dari API:', data);
                
                if (data.success && data.data) {
                    displayUmkm(data.data.slice(0, 6)); // Tampilkan 6 UMKM di beranda
                    document.getElementById('total-umkm').textContent = data.data.length;
                } else {
                    throw new Error('Format data tidak valid');
                }
            } catch (error) {
                console.error('Error loading UMKM:', error);
                showErrorMessage();
            }
        }

        // Fungsi untuk menampilkan pesan error UMKM
        function showErrorMessage() {
            document.getElementById('umkm-grid').innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg mb-2">Gagal memuat data UMKM</p>
                    <p class="text-gray-400 text-sm">Periksa koneksi database atau API endpoint</p>
                    <button onclick="loadUmkm()" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-redo mr-2"></i>Coba Lagi
                    </button>
                </div>
            `;
        }

        // Fungsi untuk menampilkan daftar UMKM
        function displayUmkm(umkmList) {
            const grid = document.getElementById('umkm-grid');
            
            if (!umkmList || umkmList.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-store text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada UMKM yang terdaftar</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = umkmList.map(umkm => `
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    ${umkm.foto ? 
                        `<img src="/uploads/umkm/${umkm.foto}" alt="${umkm.nama_usaha}" class="w-full h-48 object-cover">` : 
                        `<div class="w-full h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-store text-white text-4xl"></i>
                        </div>`
                    }
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">
                                ${umkm.kategori ? umkm.kategori.charAt(0).toUpperCase() + umkm.kategori.slice(1) : 'Umum'}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-2">${umkm.nama_usaha || 'Nama UMKM'}</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-user mr-2"></i>${umkm.pemilik || 'Pemilik tidak tersedia'}
                        </p>
                        <p class="text-gray-500 text-sm mb-4">
                            ${umkm.deskripsi ? 
                                (umkm.deskripsi.length > 100 ? umkm.deskripsi.substring(0, 100) + '...' : umkm.deskripsi) : 
                                'Deskripsi tidak tersedia'
                            }
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <button onclick="openDetailModal('${umkm.id}', 'umkm')" class="text-blue-600 hover:text-blue-800 font-medium">
                                Lihat Detail →
                            </button>
                            ${umkm.telepon ? 
                                `<a href="tel:${umkm.telepon}" class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-phone"></i>
                                </a>` : ''
                            }
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Fungsi untuk load Produk Unggulan dari database/API
        async function loadProdukUnggulan() {
            try {
                console.log('Mencoba mengambil data produk unggulan dari API...');
                const response = await fetch('/api/public/produk-unggulan');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Data produk unggulan dari API:', data);
                
                if (data.success && data.data) {
                    displayProdukUnggulan(data.data.slice(0, 6)); // Tampilkan 6 produk di beranda
                    // Update statistik jika ada element total-produk
                    const totalProdukElement = document.getElementById('total-produk');
                    if (totalProdukElement) {
                        totalProdukElement.textContent = data.data.length;
                    }
                } else {
                    throw new Error('Format data tidak valid');
                }
            } catch (error) {
                console.error('Error loading produk unggulan:', error);
                showProdukErrorMessage();
            }
        }

        // Fungsi untuk menampilkan pesan error produk unggulan
        function showProdukErrorMessage() {
            document.getElementById('produk-grid').innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg mb-2">Gagal memuat data produk unggulan</p>
                    <p class="text-gray-400 text-sm">Periksa koneksi database atau API endpoint</p>
                    <button onclick="loadProdukUnggulan()" class="mt-4 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-redo mr-2"></i>Coba Lagi
                    </button>
                </div>
            `;
        }

        // Fungsi untuk menampilkan daftar Produk Unggulan (mengikuti pola UMKM)
        function displayProdukUnggulan(produkList) {
            const grid = document.getElementById('produk-grid');
            
            if (!produkList || produkList.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-star text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada produk unggulan yang terdaftar</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = produkList.map(produk => `
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    ${produk.foto ? 
                        `<img src="/uploads/produk/${produk.foto}" alt="${produk.nama_produk}" class="w-full h-48 object-cover">` : 
                        `<div class="w-full h-48 bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-star text-white text-4xl"></i>
                        </div>`
                    }
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-medium">
                                ${produk.kategori ? produk.kategori.charAt(0).toUpperCase() + produk.kategori.slice(1) : 'Umum'}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-2">${produk.nama_produk || 'Nama Produk'}</h3>
                        <p class="text-gray-500 text-sm mb-4">
                            ${produk.deskripsi ? 
                                (produk.deskripsi.length > 100 ? produk.deskripsi.substring(0, 100) + '...' : produk.deskripsi) : 
                                'Deskripsi tidak tersedia'
                            }
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <button onclick="openDetailModal('${produk.id}', 'produk')" class="text-purple-600 hover:text-purple-800 font-medium">
                                Lihat Detail →
                            </button>
                            ${produk.nomor_kontak ? 
                                `<a href="tel:${produk.nomor_kontak}" class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-phone"></i>
                                </a>` : ''
                            }
                        </div>
                    </div>
                </div>
            `).join('');
        }
        async function loadGallery() {
            try {
                console.log('Mencoba mengambil data galeri dari API...');
                const response = await fetch('/api/public/galeri');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Data galeri dari API:', data);
                
                if (data.success && data.data) {
                    galleryData = data.data;
                    displayGallery();
                } else {
                    throw new Error('Format data tidak valid');
                }
            } catch (error) {
                console.error('Error loading gallery:', error);
                showGalleryErrorMessage();
            }
        }

        function displayGallery() {
            const grid = document.getElementById('gallery-grid');
            const prevBtn = document.getElementById('gallery-prev');
            const nextBtn = document.getElementById('gallery-next');
            
            if (!galleryData || galleryData.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-images text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada foto yang tersedia</p>
                    </div>
                `;
                return;
            }

            const startIndex = currentGalleryPage * photosPerPage;
            const endIndex = Math.min(startIndex + photosPerPage, galleryData.length);
            const currentPhotos = galleryData.slice(startIndex, endIndex);

            grid.innerHTML = currentPhotos.map((photo, index) => `
                <div class="gallery-item cursor-pointer group" onclick="openLightbox(${startIndex + index})">
                    <div class="relative overflow-hidden rounded-lg shadow-lg bg-gray-200 aspect-square">
                        ${photo.foto ? 
                            `<img src="/uploads/galeri/${photo.foto}" alt="${photo.judul || 'Foto Galeri'}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">` : 
                            `<div class="w-full h-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center">
                                <i class="fas fa-image text-white text-4xl"></i>
                            </div>`
                        }
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                        </div>
                        ${photo.judul ? 
                            `<div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                                <h4 class="text-white font-medium text-sm">${photo.judul}</h4>
                            </div>` : ''
                        }
                    </div>
                </div>
            `).join('');

            // Show/hide navigation buttons
            if (galleryData.length > photosPerPage) {
                prevBtn.classList.remove('hidden');
                nextBtn.classList.remove('hidden');
                
                // Update button states
                prevBtn.disabled = currentGalleryPage === 0;
                nextBtn.disabled = endIndex >= galleryData.length;
                
                prevBtn.style.opacity = currentGalleryPage === 0 ? '0.5' : '1';
                nextBtn.style.opacity = endIndex >= galleryData.length ? '0.5' : '1';
            } else {
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
            }
        }

        document.getElementById('gallery-prev').addEventListener('click', () => {
            if (currentGalleryPage > 0) {
                currentGalleryPage--;
                displayGallery();
            }
        });

        document.getElementById('gallery-next').addEventListener('click', () => {
            if ((currentGalleryPage + 1) * photosPerPage < galleryData.length) {
                currentGalleryPage++;
                displayGallery();
            }
        })
        
        function openLightbox(photoIndex) {
            currentPhotoIndex = photoIndex;
            const photo = galleryData[photoIndex];
            
            const lightbox = document.getElementById('photo-lightbox');
            const lightboxImage = document.getElementById('lightbox-image');
            const lightboxTitle = document.getElementById('lightbox-title');
            const lightboxDescription = document.getElementById('lightbox-description');
            
            lightboxImage.src = photo.foto ? `/uploads/galeri/${photo.foto}` : '';
            lightboxImage.alt = photo.judul || 'Foto Galeri';
            lightboxTitle.textContent = photo.judul || 'Foto Galeri';
            lightboxDescription.textContent = photo.deskripsi || 'Koleksi foto Padukuhan Suru';
            
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('photo-lightbox').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function prevPhoto() {
            if (currentPhotoIndex > 0) {
                openLightbox(currentPhotoIndex - 1);
            }
        }

        function nextPhoto() {
            if (currentPhotoIndex < galleryData.length - 1) {
                openLightbox(currentPhotoIndex + 1);
            }
        }

        // Keyboard navigation for lightbox
        document.addEventListener('keydown', function(e) {
            const lightbox = document.getElementById('photo-lightbox');
            const modal = document.getElementById('detail-modal');
            
            if (!lightbox.classList.contains('hidden')) {
                switch(e.key) {
                    case 'Escape':
                        closeLightbox();
                        break;
                    case 'ArrowLeft':
                        prevPhoto();
                        break;
                    case 'ArrowRight':
                        nextPhoto();
                        break;
                }
            } else if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        function showGalleryErrorMessage() {
            document.getElementById('gallery-grid').innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg mb-2">Gagal memuat galeri foto</p>
                    <p class="text-gray-400 text-sm">Periksa koneksi database atau API endpoint</p>
                    <button onclick="loadGallery()" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-redo mr-2"></i>Coba Lagi
                    </button>
                </div>
            `;
        }
        

        // Fungsi universal untuk buka modal detail
        async function openDetailModal(itemId, type) {
            const modal = document.getElementById('detail-modal');
            const modalLoading = document.getElementById('modal-loading');
            const modalContent = document.getElementById('modal-content');
            
            // Update modal title berdasarkan type
            const modalTitle = document.getElementById('modal-title');
            modalTitle.textContent = type === 'umkm' ? 'Detail UMKM' : 'Detail Produk Unggulan';
            
            // Update back button
            const backBtn = document.getElementById('modal-back-btn');
            backBtn.innerHTML = `<i class="fas fa-list mr-2"></i>Lihat Semua ${type === 'umkm' ? 'UMKM' : 'Produk'}`;
            backBtn.onclick = () => window.location.href = type === 'umkm' ? 'umkm.html' : 'produk.html';
            
            // Tampilkan modal dan loading
            modal.classList.remove('hidden');
            modalLoading.classList.remove('hidden');
            modalContent.classList.add('hidden');
            
            try {
                console.log(`Mengambil detail ${type} ID:`, itemId);
                const endpoint = type === 'umkm' ? `/api/public/umkm/${itemId}` : `/api/public/produk-unggulan/${itemId}`;
                const response = await fetch(endpoint);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log(`Detail ${type}:`, data);
                
                if (data.success && data.data) {
                    populateModalContent(data.data, type);
                } else {
                    throw new Error(`Data ${type} tidak ditemukan`);
                }
            } catch (error) {
                console.error(`Error loading ${type} detail:`, error);
                showModalError();
            }
        }

        // Fungsi untuk mengisi konten modal
        function populateModalContent(item, type) {
            const modalLoading = document.getElementById('modal-loading');
            const modalContent = document.getElementById('modal-content');
            
            // Update konten modal berdasarkan type
            if (type === 'umkm') {
                document.getElementById('modal-nama').textContent = item.nama_usaha || 'Nama UMKM';
                document.getElementById('modal-pemilik').textContent = item.pemilik || 'Tidak tersedia';
                document.getElementById('modal-alamat').textContent = item.alamat || 'Alamat tidak tersedia';
                
                // Tampilkan field pemilik dan alamat untuk UMKM
                document.getElementById('modal-pemilik-row').style.display = 'flex';
                document.getElementById('modal-alamat-row').style.display = 'flex';
                
                // Handle telepon untuk UMKM
                const teleponContainer = document.getElementById('modal-telepon-container');
                const whatsappBtn = document.getElementById('modal-whatsapp-btn');
                const callBtn = document.getElementById('modal-call-btn');
                
                if (item.telepon) {
                    teleponContainer.classList.remove('hidden');
                    document.getElementById('modal-telepon').textContent = item.telepon;
                    document.getElementById('modal-telepon').href = `tel:${item.telepon}`;
                    
                    whatsappBtn.classList.remove('hidden');
                    whatsappBtn.onclick = () => window.open(`https://wa.me/62${item.telepon.replace(/^0/, '')}`, '_blank');
                    
                    callBtn.classList.remove('hidden');
                    callBtn.onclick = () => window.open(`tel:${item.telepon}`, '_self');
                } else {
                    teleponContainer.classList.add('hidden');
                    whatsappBtn.classList.add('hidden');
                    callBtn.classList.add('hidden');
                }
                
                // Handle image untuk UMKM
                const modalImage = document.getElementById('modal-image');
                if (item.foto) {
                    modalImage.innerHTML = `<img src="/uploads/umkm/${item.foto}" alt="${item.nama_usaha}" class="w-full h-full object-cover">`;
                } else {
                    modalImage.innerHTML = `
                        <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-store text-white text-6xl"></i>
                        </div>
                    `;
                }
                
                document.getElementById('modal-deskripsi-title').textContent = 'Tentang Usaha';
                
            } else if (type === 'produk') {
                document.getElementById('modal-nama').textContent = item.nama_produk || 'Nama Produk';
                
                // Sembunyikan field pemilik dan alamat untuk produk
                document.getElementById('modal-pemilik-row').style.display = 'none';
                document.getElementById('modal-alamat-row').style.display = 'none';
                
                // Handle kontak untuk produk
                const teleponContainer = document.getElementById('modal-telepon-container');
                const whatsappBtn = document.getElementById('modal-whatsapp-btn');
                const callBtn = document.getElementById('modal-call-btn');
                
                if (item.nomor_kontak) {
                    teleponContainer.classList.remove('hidden');
                    document.getElementById('modal-telepon').textContent = item.nomor_kontak;
                    document.getElementById('modal-telepon').href = `tel:${item.nomor_kontak}`;
                    
                    whatsappBtn.classList.remove('hidden');
                    whatsappBtn.onclick = () => window.open(`https://wa.me/62${item.nomor_kontak.replace(/^0/, '')}`, '_blank');
                    
                    callBtn.classList.remove('hidden');
                    callBtn.onclick = () => window.open(`tel:${item.nomor_kontak}`, '_self');
                } else {
                    teleponContainer.classList.add('hidden');
                    whatsappBtn.classList.add('hidden');
                    callBtn.classList.add('hidden');
                }
                
                // Handle image untuk produk
                const modalImage = document.getElementById('modal-image');
                if (item.foto) {
                    modalImage.innerHTML = `<img src="/uploads/produk/${item.foto}" alt="${item.nama_produk}" class="w-full h-full object-cover">`;
                } else {
                    modalImage.innerHTML = `
                        <div class="w-full h-full bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-star text-white text-6xl"></i>
                        </div>
                    `;
                }
                
                document.getElementById('modal-deskripsi-title').textContent = 'Tentang Produk';
            }
            
            // Update kategori
            document.getElementById('modal-kategori').textContent = item.kategori ? 
                item.kategori.charAt(0).toUpperCase() + item.kategori.slice(1) : 'Umum';
            
            // Format tanggal
            if (item.created_at) {
                const date = new Date(item.created_at);
                document.getElementById('modal-tanggal').textContent = date.toLocaleDateString('id-ID');
            } else {
                document.getElementById('modal-tanggal').textContent = 'Tidak tersedia';
            }
            
            // Handle deskripsi
            const deskripsiSection = document.getElementById('modal-deskripsi-section');
            const modalDeskripsi = document.getElementById('modal-deskripsi');
            
            if (item.deskripsi && item.deskripsi.trim()) {
                deskripsiSection.classList.remove('hidden');
                modalDeskripsi.textContent = item.deskripsi;
            } else {
                deskripsiSection.classList.add('hidden');
            }
            
            // Tampilkan konten, sembunyikan loading
            modalLoading.classList.add('hidden');
            modalContent.classList.remove('hidden');
        }

        // Fungsi untuk menampilkan error di modal
        function showModalError() {
            const modalLoading = document.getElementById('modal-loading');
            modalLoading.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg mb-2">Gagal memuat detail</p>
                    <p class="text-gray-400 text-sm mb-4">Periksa koneksi database atau coba lagi</p>
                    <button onclick="closeModal()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        Tutup
                    </button>
                </div>
            `;
        }

        // Fungsi untuk tutup modal
        function closeModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }

        // Event listeners untuk modal
        document.getElementById('close-modal').addEventListener('click', closeModal);
        
        // Tutup modal ketika klik di luar
        document.getElementById('detail-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Load data ketika halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Halaman dimuat, mulai load data...');
            loadUmkm();
            loadProdukUnggulan();
            loadGallery();
        });

        // Refresh data setiap 5 menit untuk data yang selalu up-to-date
        setInterval(() => {
            loadUmkm();
            loadProdukUnggulan();
            loadGallery();
        }, 300000); // 5 menit = 300000ms

        // Maps interaction functions
        function openInGoogleMaps() {
            const url = 'https://www.google.com/maps/place/Suru,+Kemadang,+Kec.+Tanjungsari,+Kabupaten+Gunungkidul,+Daerah+Istimewa+Yogyakarta/@-8.0966141,110.5576409,16z/data=!3m1!4b1!4m6!3m5!1s0x2e7bb067366ae8c7:0xf0e71a50567153f4!8m2!3d-8.0971986!4d110.5625139!16s%2Fg%2F11ghndjrn6?entry=ttu&g_ep=EgoyMDI1MDcwOS4wIKXMDSoASAFQAw%3D%3D';
            window.open(url, '_blank');
        }

        function getDirections() {
            const url = 'https://www.google.com/maps/dir//Padukuhan+Suru+Ngawen+Gunung+Kidul';
            window.open(url, '_blank');
        }

        function shareLocation() {
            if (navigator.share) {
                navigator.share({
                    title: 'Lokasi Padukuhan Suru',
                    text: 'Padukuhan Suru, Kalurahan Kampung, Kapanewon Ngawen, Kabupaten Gunung Kidul',
                    url: window.location.href
                });
            } else {
                // Fallback untuk browser yang tidak support Web Share API
                const textToCopy = 'Padukuhan Suru, Kalurahan Kampung, Kapanewon Ngawen, Kabupaten Gunung Kidul, Daerah Istimewa Yogyakarta 55853';
                
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        alert('Alamat telah disalin ke clipboard!');
                    });
                } else {
                    // Fallback untuk browser lama
                    const textArea = document.createElement('textarea');
                    textArea.value = textToCopy;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    alert('Alamat telah disalin ke clipboard!');
                }
            }
        }
    </script>
</body>
</html>